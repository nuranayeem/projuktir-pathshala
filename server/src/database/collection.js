import { isDeepStrictEqual } from 'node:util';
import mongoose from 'mongoose';
import { makeColumns, makeOrder, makeWhere } from './sql.js';
import { quote, toDocument, toRow } from './tables.js';

const DUPLICATE = 'ER_DUP_ENTRY';
const DEADLOCK = 'ER_LOCK_DEADLOCK';
const TRIES = 5;

/* What Mongoose asks a collection of MongoDB, answered by a table of MySQL */
export class MysqlCollection {
    constructor(pool, table) {
        this.pool = pool;
        this.table = table;
    }

    /* Mongoose reads the answer with toArray() */
    find(filter, options) {
        return { toArray: () => this.#select(this.pool, filter, options) };
    }

    async findOne(filter, options) {
        const [document] = await this.#select(this.pool, filter, { ...options, limit: 1 });
        return document ?? null;
    }

    async countDocuments(filter) {
        const { sql, values } = makeWhere(this.table, filter);
        const [[{ total }]] = await this.pool.query(`SELECT COUNT(*) AS total FROM ${this.#name} ${sql}`, values);
        return Number(total);
    }

    async distinct(field, filter) {
        const { read, isJson } = this.table.columns.get(field) ?? {};
        if (!read || isJson) throw new Error(`Can not list "${field}" of ${this.table.name}`);

        const { sql, values } = makeWhere(this.table, { $and: [filter ?? {}, { [field]: { $ne: null } }] });
        const column = quote(field);
        const [rows] = await this.pool.query(`SELECT DISTINCT ${column} AS value FROM ${this.#name} ${sql}`, values);
        return rows.map(({ value }) => read(value));
    }

    async insertOne(document) {
        await this.#insert(this.pool, document);
        return { acknowledged: true, insertedId: document._id };
    }

    /* All of them or none */
    async insertMany(documents) {
        await this.#together(async (line) => {
            for (const document of documents) await this.#insert(line, document);
        });
        const insertedIds = Object.fromEntries(documents.map(({ _id }, place) => [place, _id]));
        return { acknowledged: true, insertedCount: documents.length, insertedIds };
    }

    async updateOne(filter, update, options = {}) {
        const { before, after } = await this.#together((line) => this.#change(line, filter, update, options));
        const isNew = !before && Boolean(after);
        return {
            acknowledged: true,
            matchedCount: before ? 1 : 0,
            modifiedCount: before ? 1 : 0,
            upsertedCount: isNew ? 1 : 0,
            upsertedId: isNew ? after._id : null,
        };
    }

    async findOneAndUpdate(filter, update, options = {}) {
        const { before, after } = await this.#together((line) => this.#change(line, filter, update, options));
        const isAfter = options.returnDocument === 'after' || options.returnOriginal === false;
        const document = isAfter ? after : before;
        return document ? this.#project(document, options.projection) : null;
    }

    async bulkWrite(operations) {
        if (!operations.every((operation) => operation.updateOne)) throw new Error('bulkWrite: only updateOne');
        const changes = await this.#together(async (line) => {
            const done = [];
            for (const { updateOne } of operations) {
                done.push(await this.#change(line, updateOne.filter, updateOne.update, updateOne));
            }
            return done;
        });
        return { ok: 1, matchedCount: changes.filter(({ before }) => before).length };
    }

    async deleteOne(filter) {
        return this.#delete(filter, 'LIMIT 1');
    }

    async deleteMany(filter) {
        return this.#delete(filter, '');
    }

    get #name() {
        return quote(this.table.name);
    }

    async #select(line, filter, { projection, sort, skip, limit } = {}, ending = '') {
        const { sql, values } = makeWhere(this.table, filter);
        const range = limit || skip ? `LIMIT ${Number(limit) || 1e9} OFFSET ${Number(skip) || 0}` : '';
        const columns = makeColumns(this.table, projection);
        const [rows] = await line.query(
            `SELECT ${columns} FROM ${this.#name} ${sql} ${makeOrder(this.table, sort)} ${range} ${ending}`,
            values
        );
        return rows.map((row) => toDocument(this.table, row));
    }

    async #insert(line, document) {
        if (document._id == null && this.table.makesId) document._id = new mongoose.Types.ObjectId();
        const row = toRow(this.table, document);
        const columns = [...row.keys()].map(quote).join(', ');
        await this.#ask(line, `INSERT INTO ${this.#name} (${columns}) VALUES (?)`, [[...row.values()]]);
    }

    /* The row is locked while it changes, so two visitors never overwrite each other */
    async #change(line, filter, update, { upsert, sort }) {
        const [before] = await this.#select(line, filter, { sort, limit: 1 }, 'FOR UPDATE');

        if (!before) {
            if (!upsert) return {};
            const start = applyUpdate(readEqual(filter), { $set: update.$setOnInsert ?? {} });
            const after = applyUpdate(start, update);
            await this.#insert(line, after);
            return { after };
        }
        const after = applyUpdate(before, update);
        const row = toRow(this.table, after);
        const changes = [...row.keys()].map((column) => `${quote(column)} = ?`).join(', ');
        await this.#ask(line, `UPDATE ${this.#name} SET ${changes} WHERE \`_id\` = ?`, [
            ...row.values(),
            this.table.columns.get('_id').write(before._id),
        ]);
        return { before, after };
    }

    async #delete(filter, ending) {
        const { sql, values } = makeWhere(this.table, filter);
        const [{ affectedRows }] = await this.pool.query(`DELETE FROM ${this.#name} ${sql} ${ending}`, values);
        return { acknowledged: true, deletedCount: affectedRows };
    }

    /* The work happens completely or not at all. Two visitors at the same moment can stop each other
       (a deadlock, or both add the same row): then it starts again */
    async #together(work, triesLeft = TRIES) {
        const line = await this.pool.getConnection();
        try {
            await line.query('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
            await line.beginTransaction();
            const result = await work(line);
            await line.commit();
            return result;
        } catch (error) {
            await line.rollback().catch(() => {}); // the connection is broken: MySQL does it by itself
            const isWorthAgain = error.cause?.code === DUPLICATE ? triesLeft === TRIES : error.code === DEADLOCK;
            if (!isWorthAgain || triesLeft === 0) throw error;
        } finally {
            line.release();
        }
        return this.#together(work, triesLeft - 1);
    }

    /* The website knows the error of MongoDB for "this email is already there": code 11000 and keyPattern */
    async #ask(line, sql, values) {
        try {
            return await line.query(sql, values);
        } catch (error) {
            if (error.code !== DUPLICATE) throw error;
            const name = error.sqlMessage.match(/for key '(?:[^']*\.)?([^'.]+)'$/)?.[1];
            const fields = this.table.indexes.find((index) => index.name === name)?.fields ?? ['_id'];
            throw Object.assign(new Error(`${this.table.name}: ${fields.join(', ')} is already there`, { cause: error }), {
                code: 11000,
                keyPattern: Object.fromEntries(fields.map((field) => [field, 1])),
            });
        }
    }

    #project(document, projection) {
        const hidden = Object.entries(projection ?? {}).filter(([, shown]) => !shown);
        if (hidden.length !== Object.keys(projection ?? {}).length) throw new Error('Only fields to leave out');
        const copy = { ...document };
        for (const [field] of hidden) delete copy[field];
        return copy;
    }
}

/* The fields of a filter that a new document gets: { email: 'a@b.com' } */
function readEqual(filter) {
    const document = {};
    for (const [field, rule] of Object.entries(filter)) {
        const value = rule?.constructor === Object && '$eq' in rule ? rule.$eq : rule;
        if (field.startsWith('$') || field.includes('.')) throw new Error(`upsert: unknown filter "${field}"`);
        document[field] = value;
    }
    return document;
}

const UPDATES = {
    $set: (document, field, value) => (document[field] = value),
    $unset: (document, field) => delete document[field],
    $inc: (document, field, value) => (document[field] = (document[field] ?? 0) + value),
    $addToSet(document, field, value) {
        const list = document[field] ?? [];
        document[field] = list.some((item) => isDeepStrictEqual(item, value)) ? list : [...list, value];
    },
    $pull(document, field, value) {
        document[field] = (document[field] ?? []).filter((item) => !isDeepStrictEqual(item, value));
    },
};

function applyUpdate(document, update) {
    const result = { ...document };
    for (const [name, fields] of Object.entries(update)) {
        if (name === '$setOnInsert') continue; // only for a new document, see #change
        if (!Object.hasOwn(UPDATES, name)) throw new Error(`Unknown update: ${name}`);
        for (const [field, value] of Object.entries(fields)) {
            if (field.includes('.')) throw new Error(`Only whole fields can change, not "${field}"`);
            UPDATES[name](result, field, value);
        }
    }
    return result;
}
