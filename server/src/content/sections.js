import { Section } from '../models/Section.js';
import * as defaults from './defaults.js';

export const sectionIds = Object.keys(defaults);

export function getFirstContent(id) {
    return defaults[id];
}

/* All sections: what the dashboard saved, and the first content for the others */
export async function getSections() {
    const saved = await Section.find().lean();
    const sections = { ...defaults };

    for (const { _id, content } of saved) {
        if (sectionIds.includes(_id)) sections[_id] = addMissingFields(_id, content);
    }
    return sections;
}

export async function getSection(id) {
    const saved = await Section.findById(id).lean();
    return saved ? addMissingFields(id, saved.content) : defaults[id];
}

/* A new version of the website can have a new field that the saved content does not know yet, and it can
   be without an old one */
function addMissingFields(id, content) {
    if (Array.isArray(content)) return content;
    const names = Object.keys(defaults[id]);
    return Object.fromEntries(names.map((name) => [name, content[name] ?? defaults[id][name]]));
}
