import { messages } from '../constants/messages.js';

/* New items with a new "id" can be added to these lists. In the other lists the design needs
   exactly the ids of defaults.js */
const OPEN_LISTS = [
    'courseCategories',
    'categoryDetails',
    'blogCategories',
    'legalPages',
    'checkoutPage.paymentMethods',
];

/* The design has a fixed number of places for these lists */
const FIXED_LENGTH = [
    'seminars.tableHeadings',
    'learningApp.phones',
    'aboutUs.photos',
    'aboutUs.badges',
    'signUpForm.passwordStrength',
];

/* The same two rules for one section, for the form of the dashboard: { openLists, fixedLists } */
export function getListRules(sectionId) {
    const find = (paths) =>
        paths
            .map((path) => path.split('.'))
            .filter(([id]) => id === sectionId)
            .map(([, ...rest]) => rest.join('.'));
    return { openLists: find(OPEN_LISTS), fixedLists: find(FIXED_LENGTH) };
}

const LINK = /^(\/(?!\/)|#|https?:\/\/|tel:|mailto:)/;
const FILE = /^(\/(?!\/)|https?:\/\/)/;
const IS_FILE = /^(\/|https?:).*\.(png|jpe?g|webp|gif|svg|mp4|webm)$/i;
const ICON = /^fa-(solid|regular|brands) fa-[a-z0-9-]+$/;
const HEX = /^#[0-9a-f]{6}$/i;
const DAY = /^\d{4}-\d{2}-\d{2}/;
const ID = /^[a-z0-9]+(-[a-z0-9]+)*$/;

/* Compares new content with the first content of the section, so a wrong value can not break the
   website. Gives { 'cards.0.title': message }, or {} when everything is right. */
export function checkContent(sectionId, content, firstContent) {
    const errors = {};

    /* samples: everything the first content has at this place */
    function check(value, samples, path) {
        const kind = getKind(value);
        const sameKind = samples.filter((sample) => getKind(sample) === kind);

        if (sameKind.length === 0) errors[path || 'content'] = messages.wrongKind;
        else if (kind === 'list') checkList(value, sameKind, path);
        else if (kind === 'object') checkObject(value, sameKind, path);
        else if (kind === 'text') checkText(value, sameKind, path);
    }

    function checkList(list, samples, path) {
        const fullPath = [sectionId, path].filter(Boolean).join('.');
        const items = samples.flat();

        if (list.length === 0) errors[path || 'content'] = messages.emptyList;
        if (FIXED_LENGTH.includes(fullPath) && list.length !== samples[0].length) {
            errors[path] = messages.fixedLength;
        }
        list.forEach((item, index) => check(item, items, join(path, index)));

        const key = ['id', 'code'].find((name) => items[0]?.[name] !== undefined);
        if (key) checkIds(list, items, key, path, OPEN_LISTS.includes(fullPath));
    }

    function checkIds(list, items, key, path, isOpen) {
        const ids = list.map((item) => item?.[key]);
        const firstIds = new Set(items.map((item) => item[key]));
        const isRight = isOpen
            ? ids.every((id) => ID.test(id))
            : ids.length === firstIds.size && ids.every((id) => firstIds.has(id));

        if (!isRight || new Set(ids).size !== ids.length) {
            errors[path || 'content'] = isOpen ? messages.wrongIds : messages.fixedIds;
        }
    }

    function checkObject(object, samples, path) {
        const names = new Set(samples.flatMap(Object.keys));

        for (const name of Object.keys(object)) {
            if (!names.has(name)) errors[join(path, name)] = messages.unknownField;
        }
        for (const name of names) {
            const values = samples.filter((sample) => name in sample).map((sample) => sample[name]);

            if (Object.hasOwn(object, name)) check(object[name], values, join(path, name));
            else if (values.length === samples.length) errors[join(path, name)] = messages.empty;
        }
    }

    /* Links, pictures, icons, colours and dates. Every other text is free */
    function checkText(text, samples, path) {
        const name = path.split('.').at(-1);
        const all = (pattern) => samples.every((sample) => pattern.test(sample));

        if (/color$/i.test(name)) {
            const isRight = all(HEX) ? HEX.test(text) : samples.includes(text);
            if (!isRight) errors[path] = messages.wrongColor;
        } else if (all(ICON)) {
            if (!ICON.test(text)) errors[path] = messages.wrongIcon;
        } else if (all(IS_FILE)) {
            if (!FILE.test(text)) errors[path] = messages.wrongFile;
        } else if (all(LINK)) {
            if (!LINK.test(text)) errors[path] = messages.wrongLink;
        } else if (all(DAY)) {
            if (!DAY.test(text) || Number.isNaN(Date.parse(text))) errors[path] = messages.wrongDate;
        }
    }

    check(content, [firstContent], '');
    return errors;
}

function join(path, name) {
    return path === '' ? String(name) : `${path}.${name}`;
}

function getKind(value) {
    if (Array.isArray(value)) return 'list';
    if (typeof value === 'string') return 'text';
    if (typeof value === 'number') return 'number';
    if (typeof value === 'boolean') return 'yes or no';
    if (value === null || typeof value !== 'object') return 'nothing';

    const names = Object.keys(value).sort().join();
    const isTwoLanguages = names === 'bn,en' && typeof value.bn === 'string' && typeof value.en === 'string';
    return isTwoLanguages ? 'two languages' : 'object';
}
