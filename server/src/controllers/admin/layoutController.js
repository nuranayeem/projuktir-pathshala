import { messages } from '../../constants/messages.js';
import { hideablePlaces, layout } from '../../content/layout.js';
import { getSection } from '../../content/sections.js';
import { Place } from '../../models/Place.js';
import { Section } from '../../models/Section.js';
import { ApiError } from '../../utils/ApiError.js';

const FILE = /^(\/(?!\/)|https?:\/\/)/;
const STATUSES = ['live', 'hidden', 'deleted'];

/* GET /api/admin/layout: the header, all pages with their sections and the footer, in their order */
export async function getLayout(request, response) {
    const [places, sections] = await Promise.all([
        Place.find().lean(),
        Section.find().select('updatedAt').lean(),
    ]);
    const saved = new Map(places.map((place) => [place._id, place]));
    const times = new Map(sections.map(({ _id, updatedAt }) => [_id, updatedAt]));

    const groups = layout.map(({ title, parts, ...group }) => {
        const shownParts = parts.map((part) => {
            if (part.list) return part;
            const place = saved.get(`${group.id}.${part.id}`);
            return {
                ...part,
                status: place?.status || 'live',
                changedAt: getLatest([times.get(part.id), place?.updatedAt]),
            };
        });
        const place = saved.get(group.id);
        const titleTime = title && times.get(title.split('.')[0]);

        return {
            ...group,
            canHide: Boolean(group.canHide),
            hasSeo: Boolean(title),
            status: place?.status || 'live',
            changedAt: getLatest([place?.updatedAt, titleTime, ...shownParts.map((part) => part.changedAt)]),
            parts: shownParts,
        };
    });
    response.json({ groups });
}

/* PUT /api/admin/layout/home.hero  { status }: "live", "hidden", or "deleted" (it can come back) */
export async function saveStatus(request, response) {
    const { id: place } = request.params;
    const status = request.body?.status;

    if (!hideablePlaces.includes(place)) throw new ApiError(404, messages.notFound);
    if (!STATUSES.includes(status)) throw new ApiError(400, messages.wrongFields, { status: messages.choose });

    const saved = await savePlace(request, place, { status });
    response.json({ place, status: saved.status, changedAt: saved.updatedAt });
}

/* GET /api/admin/seo/about */
export async function getSeo(request, response) {
    response.json(await readSeo(findPage(request.params.id)));
}

/* PUT /api/admin/seo/about  { title, description, image }: what Google and Facebook show.
   The title stays in its section, so the browser tab always has the same one */
export async function saveSeo(request, response) {
    const page = findPage(request.params.id);
    const { title, description, image = '' } = request.body || {};
    const errors = {};

    checkText(errors, 'title', title, 150, true);
    checkText(errors, 'description', description, 400, page.id === 'home');
    if (typeof image !== 'string' || (image && !FILE.test(image))) errors.image = messages.wrongFile;
    if (Object.keys(errors).length > 0) throw new ApiError(400, messages.wrongFields, errors);

    const newTitle = clean(title);
    const newDescription = clean(description);
    const [sectionId, field] = page.title.split('.');
    await saveSection(request, sectionId, field ? { ...(await getSection(sectionId)), [field]: newTitle } : newTitle);

    if (page.id === 'home') await saveSection(request, 'siteDescription', newDescription);
    const hasDescription = page.id !== 'home' && newDescription.bn !== '';
    await savePlace(request, page.id, {
        description: hasDescription ? newDescription : undefined,
        image: image || undefined,
    });
    response.json(await readSeo(page));
}

function findPage(id) {
    const page = layout.find((group) => group.id === id && group.title);
    if (!page) throw new ApiError(404, messages.notFound);
    return page;
}

async function readSeo({ id, path, title }) {
    const [sectionId, field] = title.split('.');
    const [section, place] = await Promise.all([getSection(sectionId), Place.findById(id).lean()]);
    const description = id === 'home' ? await getSection('siteDescription') : place?.description;

    return {
        page: id,
        path,
        title: field ? section[field] : section,
        description: description || { bn: '', en: '' },
        image: place?.image || '',
        needsDescription: id === 'home',
    };
}

/* Both languages, or none when the text is optional */
function checkText(errors, name, text, longest, isNeeded) {
    const values = ['bn', 'en'].map((language) => text?.[language]);

    if (values.some((value) => typeof value !== 'string')) {
        errors[name] = messages.wrongKind;
        return;
    }
    const isEmpty = values.every((value) => value.trim() === '');
    ['bn', 'en'].forEach((language, index) => {
        const value = values[index].trim();
        if (value === '' && (isNeeded || !isEmpty)) errors[`${name}.${language}`] = messages.empty;
        if (value.length > longest) errors[`${name}.${language}`] = messages.tooLong;
    });
}

function clean({ bn, en }) {
    return { bn: bn.trim(), en: en.trim() };
}

/* An undefined value takes the field away */
function savePlace(request, id, values) {
    const entries = Object.entries(values);
    const set = Object.fromEntries(entries.filter(([, value]) => value !== undefined));
    const unset = Object.fromEntries(entries.filter(([, value]) => value === undefined).map(([name]) => [name, 1]));

    return Place.findByIdAndUpdate(
        id,
        { $set: { ...set, changedBy: request.user?._id }, $unset: unset },
        { upsert: true, returnDocument: 'after', runValidators: true }
    );
}

function saveSection(request, id, content) {
    return Section.findByIdAndUpdate(id, { $set: { content, changedBy: request.user?._id } }, { upsert: true });
}

function getLatest(times) {
    const known = times.filter(Boolean).map((time) => new Date(time).getTime());
    return known.length > 0 ? new Date(Math.max(...known)) : null; // null: never changed
}
