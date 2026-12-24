import { createHash } from 'node:crypto';
import mongoose from 'mongoose';

const { ObjectId } = mongoose.Types;

/* How each type of Mongoose is kept in MySQL. All others (lists, texts in two languages …) are JSON.
   LONGTEXT and not JSON: the JSON of MySQL changes the order of the fields, and MariaDB has none */
const TYPES = {
    Number: { sql: 'DOUBLE', write: Number, read: Number },
    Boolean: { sql: 'BOOLEAN', write: Number, read: Boolean },
    ObjectId: { sql: 'CHAR(24)', write: String, read: (value) => new ObjectId(value) },
    Date: {
        sql: 'DATETIME(3)', // UTC
        write: (value) => new Date(value).toISOString().slice(0, 23).replace('T', ' '),
        read: (value) => new Date(`${value.replace(' ', 'T')}Z`),
    },
    String: { sql: 'TEXT', write: String, read: String },
    Json: { sql: 'LONGTEXT', write: (value) => JSON.stringify(value), read: JSON.parse },
};
const SHORT_TEXT = 'VARCHAR(255)'; // MySQL can not search quickly in TEXT

/* { name, columns, indexes } of a model */
export function describeTable(name, schema) {
    const indexes = schema.indexes().map(([keys, { unique = false, partialFilterExpression: onlyWhen }], place) => {
        const fields = Object.keys(keys);
        const isSimple = !onlyWhen && fields.every((field) => schema.path(field) && !field.includes('.'));
        // Not simple: a secret number of the values is unique, in a column of its own
        return { name: `index_${place + 1}`, fields, unique, onlyWhen, column: isSimple ? null : `key_${place + 1}` };
    });
    const searched = new Set(['_id', ...indexes.flatMap(({ fields }) => fields)]);

    const columns = new Map();
    schema.eachPath((field, { instance }) => {
        const type = TYPES[instance] ?? TYPES.Json;
        const sql = instance === 'String' && searched.has(field) ? SHORT_TEXT : type.sql;
        columns.set(field, { ...type, sql, isJson: type === TYPES.Json });
    });
    return { name, columns, indexes, makesId: schema.path('_id').instance === 'ObjectId' };
}

/* Makes the table when it is not there, and adds the columns of new fields. It never deletes anything */
export async function createTable(pool, { name, columns, indexes }) {
    const wanted = new Map([...columns].map(([field, { sql }]) => [field, sql]));
    for (const { column } of indexes) if (column) wanted.set(column, 'CHAR(64)');

    const lines = [
        ...[...wanted].map(([column, sql]) => `${quote(column)} ${sql}${column === '_id' ? ' NOT NULL' : ' NULL'}`),
        'PRIMARY KEY (`_id`)',
        ...indexes.map(
            ({ name: index, fields, unique, column }) =>
                `${unique ? 'UNIQUE ' : ''}KEY ${quote(index)} (${(column ? [column] : fields).map(quote).join(', ')})`
        ),
    ];
    await pool.query(
        `CREATE TABLE IF NOT EXISTS ${quote(name)} (\n${lines.join(',\n')}\n)
         ENGINE=InnoDB ROW_FORMAT=DYNAMIC DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin`
    );

    const [found] = await pool.query(`SHOW COLUMNS FROM ${quote(name)}`);
    const known = new Set(found.map(({ Field }) => Field));
    for (const [column, sql] of wanted) {
        if (!known.has(column)) await pool.query(`ALTER TABLE ${quote(name)} ADD COLUMN ${quote(column)} ${sql} NULL`);
    }
}

/* A document becomes a row: Map of column and value */
export function toRow({ name, columns, indexes }, document) {
    const unknown = Object.keys(document).find((field) => document[field] !== undefined && !columns.has(field));
    if (unknown) throw new Error(`The table ${name} has no column "${unknown}"`);

    const row = new Map();
    for (const [field, { write }] of columns) row.set(field, document[field] == null ? null : write(document[field]));
    for (const { column, fields, onlyWhen } of indexes) {
        if (column) row.set(column, matches(document, onlyWhen) ? makeKey(document, fields) : null);
    }
    return row;
}

/* A row becomes a document. An empty column is a field that is not there */
export function toDocument({ columns }, row) {
    const document = {};
    for (const [field, value] of Object.entries(row)) {
        if (value !== null && columns.has(field)) document[field] = columns.get(field).read(value);
    }
    return document;
}

export function quote(name) {
    return `\`${name.replaceAll('`', '``')}\``;
}

function makeKey(document, fields) {
    const values = fields.map((field) => readPath(document, field) ?? null);
    return createHash('sha256').update(JSON.stringify(values)).digest('hex');
}

/* Only what the indexes of the models use: { field: { $exists: true }, other: { $in: [...] } } */
function matches(document, filter = {}) {
    return Object.entries(filter).every(([field, rule]) => {
        const value = readPath(document, field);
        if (rule.$exists === true) return value != null;
        if (Array.isArray(rule.$in)) return rule.$in.includes(value);
        throw new Error(`An index has an unknown rule: ${JSON.stringify(rule)}`);
    });
}

function readPath(document, path) {
    return path.split('.').reduce((value, name) => value?.[name], document);
}
