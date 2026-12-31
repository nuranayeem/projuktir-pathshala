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
    const full = Object.fromEntries(names.map((name) => [name, content[name] ?? defaults[id][name]]));

    // Saved before EPS: the numbers of bKash, Nagad and Rocket, which the checkout does not have any more
    if (id === 'checkoutPage' && !full.paymentMethods.some((method) => method.id === 'eps')) {
        full.paymentMethods = defaults[id].paymentMethods;
    }
    // Saved with EPS, but before bKash had its own place
    if (id === 'checkoutPage' && !full.paymentMethods.some((method) => method.id === 'bkash')) {
        const place = defaults[id].paymentMethods.findIndex((method) => method.id === 'bkash');
        full.paymentMethods = full.paymentMethods.toSpliced(place, 0, defaults[id].paymentMethods[place]);
    }
    // Saved while the online and offline courses were also sold as videos, for less
    if (id === 'batches') full.recorded = { name: full.recorded.name };
    return full;
}
