import NativeConnection from 'mongoose/lib/drivers/node-mongodb-native/connection.js';
import mysql from 'mysql2/promise';
import { MysqlCollection } from './collection.js';
import { createTable, describeTable } from './tables.js';

const WAIT_FOR = 5000; // milliseconds, then "the database is not available"

/* Opens MySQL where Mongoose would open MongoDB: mongoose.connect('mysql://user:password@host/database') */
export class MysqlConnection extends NativeConnection {
    async createClient(address) {
        this.readyState = 2; // connecting
        this._connectionString = address;

        const pool = mysql.createPool({
            uri: address,
            charset: 'utf8mb4_bin',
            connectTimeout: WAIT_FOR,
            connectionLimit: 8, // a shared hosting allows only a few
            enableKeepAlive: true,
            dateStrings: true, // tables.js reads and writes the dates, always in UTC
        });
        // A too long text is an error, never cut off. Not every hosting has this by itself
        pool.pool.on('connection', (line) => line.query("SET SESSION sql_mode = 'STRICT_ALL_TABLES'"));

        const tables = new Map();
        try {
            for (const { collection, schema } of Object.values(this.models)) {
                const table = describeTable(collection.name, schema);
                await createTable(pool, table);
                tables.set(table.name, table);
            }
        } catch (error) {
            await pool.end();
            throw error;
        }

        this.client = pool;
        this.name = decodeURIComponent(new URL(address).pathname.slice(1));
        this.db = {
            databaseName: this.name,
            collection: (name) => new MysqlCollection(pool, tables.get(name)),
            admin: () => ({ ping: () => pool.query('SELECT 1') }),
        };
        this.onOpen();
        for (const collection of Object.values(this.collections)) collection.onOpen();
        return this;
    }

    async doClose() {
        await this.client?.end();
        this.client = null;
    }
}
