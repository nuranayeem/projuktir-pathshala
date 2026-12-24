import { messages } from '../../constants/messages.js';
import { catalog } from '../../content/catalog.js';
import { checkContent, getListRules } from '../../content/checkContent.js';
import { getFirstContent, getSection, sectionIds } from '../../content/sections.js';
import { Course } from '../../models/Course.js';
import { Post } from '../../models/Post.js';
import { Section } from '../../models/Section.js';
import { ApiError } from '../../utils/ApiError.js';

/* For addresses with the id of a section */
export function checkSection(request, response, next) {
    if (!sectionIds.includes(request.params.id)) throw new ApiError(404, messages.notFound);
    next();
}

/* GET /api/admin/sections: the pages with their sections, for the menu of the dashboard */
export async function getSectionList(request, response) {
    const changed = await Section.find().select('updatedAt').lean();
    const times = new Map(changed.map((section) => [section._id, section.updatedAt]));

    const pages = catalog.map((page) => ({
        ...page,
        sections: page.sections.map((section) => ({
            ...section,
            changedAt: times.get(section.id) || null, // null: still the first content
        })),
    }));
    response.json({ pages });
}

/* GET /api/admin/sections/hero. openLists: new ids are allowed, fixedLists: always the same length */
export async function getOneSection(request, response) {
    const { id } = request.params;
    response.json({
        id,
        content: await getSection(id),
        firstContent: getFirstContent(id),
        ...getListRules(id),
    });
}

/* PUT /api/admin/sections/hero  { content }: the whole section, not only what changed */
export async function saveSection(request, response) {
    const { id } = request.params;
    const content = request.body?.content;

    const errors = checkContent(id, content, getFirstContent(id));
    if (Object.keys(errors).length > 0) throw new ApiError(400, messages.wrongFields, errors);
    await checkCategories(id, content);

    await Section.findByIdAndUpdate(
        id,
        { $set: { content, changedBy: request.user?._id } },
        { upsert: true }
    );
    response.json({ id, content });
}

/* DELETE /api/admin/sections/hero: the first content comes back */
export async function resetSection(request, response) {
    const { id } = request.params;
    const content = getFirstContent(id);

    await checkCategories(id, content);
    await Section.deleteOne({ _id: id });
    response.json({ id, content });
}

/* A category can not go away while a course or a post uses it */
async function checkCategories(id, content) {
    if (id === 'courseCategories') {
        const details = await getSection('categoryDetails');
        checkHasAll(content, await Course.distinct('category'), messages.inUse);
        checkHasAll(details, getIds(content), messages.needsDetails);
    }
    if (id === 'categoryDetails') {
        checkHasAll(content, getIds(await getSection('courseCategories')), messages.inUse);
    }
    if (id === 'blogCategories') {
        checkHasAll(content, await Post.distinct('category'), messages.inUse);
    }
}

/* fields of the answer: the ids with the problem */
function checkHasAll(list, neededIds, message) {
    const ids = getIds(list);
    const missing = neededIds.filter((id) => !ids.includes(id));

    if (missing.length > 0) {
        throw new ApiError(409, message, Object.fromEntries(missing.map((id) => [id, message])));
    }
}

function getIds(list) {
    return list.map((item) => item.id);
}
