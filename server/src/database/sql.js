import { quote } from './tables.js';

const COMPARE = { $gt: '>', $gte: '>=', $lt: '<', $lte: '<=' };

/* { role: 'teacher', status: { $in: ['active'] } } becomes { sql: 'WHERE …', values: ['teacher', 'active'] } */
export function makeWhere(table, filter = {}) {
    const values = [];
    const sql = joinRules(table, filter, values);
    return { sql: sql && `WHERE ${sql}`, values };
}

function joinRules(table, filter, values) {
    return Object.entries(filter)
        .flatMap(([field, rule]) => {
            if (field === '$and' || field === '$or') {
                const parts = rule.map((part) => `(${joinRules(table, part, values) || 'TRUE'})`);
                return [`(${parts.join(field === '$and' ? ' AND ' : ' OR ')})`];
            }
            const rules = isRules(rule) ? Object.entries(rule) : [['$eq', rule]];
            return rules.map(([name, value]) => makeRule(table, field, name, value, values));
        })
        .join(' AND ');
}

function isRules(rule) {
    return rule?.constructor === Object && Object.keys(rule).some((name) => name.startsWith('$'));
}

function makeRule(table, field, name, value, values) {
    // 'items.courseId': one of the items has it
    const [first, second, ...others] = field.split('.');
    if (second && others.length === 0 && name === '$eq' && table.columns.get(first)?.isJson) {
        values.push(JSON.stringify({ [second]: value }));
        return `JSON_CONTAINS(${quote(first)}, ?)`;
    }

    const column = table.columns.get(field);
    if (!column || column.isJson) throw new Error(`Can not search in "${field}" of ${table.name}`);

    const add = (item) => values.push(column.write(item)) && '?';
    if (name === '$eq') return value == null ? `${quote(field)} IS NULL` : `${quote(field)} = ${add(value)}`;
    if (name === '$ne') {
        return value == null ? `${quote(field)} IS NOT NULL` : `NOT (${quote(field)} <=> ${add(value)})`;
    }
    if (name === '$in' && value.every((item) => item != null)) {
        return value.length > 0 ? `${quote(field)} IN (${value.map(add).join(', ')})` : 'FALSE';
    }
    if (Object.hasOwn(COMPARE, name) && value != null) return `${quote(field)} ${COMPARE[name]} ${add(value)}`;
    throw new Error(`Unknown filter for "${field}" of ${table.name}: ${name}`);
}

/* Always the same order: "_id" decides between equal ones */
export function makeOrder(table, sort) {
    const entries = sort instanceof Map ? [...sort] : Object.entries(sort ?? {});
    if (!entries.some(([field]) => field === '_id')) entries.push(['_id', 1]);

    const parts = entries.map(([field, way]) => {
        if (!table.columns.has(field)) throw new Error(`Can not sort ${table.name} by "${field}"`);
        return `${quote(field)} ${Number(way) === -1 ? 'DESC' : 'ASC'}`;
    });
    return `ORDER BY ${parts.join(', ')}`;
}

/* { name: 1 } only these columns, { passwordHash: 0 } all others */
export function makeColumns(table, projection) {
    const entries = Object.entries(projection ?? {});
    const isOnly = entries.some(([field, shown]) => field !== '_id' && shown) || projection?._id === 1;
    const names = [...table.columns.keys()].filter((field) => {
        const shown = projection?.[field];
        if (field === '_id') return shown !== 0;
        return isOnly ? Boolean(shown) : shown !== 0;
    });
    return names.map(quote).join(', ');
}
