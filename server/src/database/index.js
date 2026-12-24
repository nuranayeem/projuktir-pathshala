import mongoose from 'mongoose';
import { MysqlConnection } from './connection.js';
import nativeDriver from 'mongoose/lib/drivers/node-mongodb-native/index.js';

/* The database is MySQL. Mongoose still describes and checks the data (src/models), only its lowest
   layer is ours:

   connection.js   opens MySQL
   tables.js       a model becomes a table: one column for each field, lists and texts in two languages as JSON
   sql.js          { status: 'pending' } becomes WHERE `status` = ?
   collection.js   find, insert, update and delete

   Models import "model" and "Schema" from here, so this always comes first. A new kind of filter or
   update stops with a clear error until sql.js or collection.js knows it. */
mongoose.set({ autoCreate: false, autoIndex: false }); // connection.js makes the tables
mongoose.setDriver({ ...nativeDriver, Connection: MysqlConnection });

export const { Schema } = mongoose;
export const model = mongoose.model.bind(mongoose);
export default mongoose;
