import { courseCategories } from '../content/sections';
import { courses } from '../content/siteData';
import { findCategory, findType } from './courses';

/* Finds courses for the search box. Small spelling mistakes are allowed,
   so "grafic" still finds "Graphic Design".

   Every word gets a score: 1 = the same, 0.9 = inside a longer word,
   0.5 to 0.85 = a spelling mistake, 0 = not found. */
const LOWEST_SCORE = 0.45;
const EXACT_SCORE = 0.9;

/* "UI/UX  Design!" becomes ["ui", "ux", "design"] */
export function splitWords(text) {
    return String(text)
        .toLowerCase()
        .normalize('NFC')
        .replace(/[^\p{L}\p{N}\p{M}]+/gu, ' ')
        .trim()
        .split(' ')
        .filter(Boolean);
}

/* How many letters must change to turn one word into the other.
   Two swapped letters ("desgin") count as one mistake. */
function countMistakes(lettersA, lettersB) {
    const table = [];

    for (let i = 0; i <= lettersA.length; i++) {
        table.push([]);

        for (let j = 0; j <= lettersB.length; j++) {
            if (i === 0 || j === 0) {
                table[i][j] = i + j;
                continue;
            }

            const isSame = lettersA[i - 1] === lettersB[j - 1];
            table[i][j] = Math.min(
                table[i - 1][j] + 1,
                table[i][j - 1] + 1,
                table[i - 1][j - 1] + (isSame ? 0 : 1)
            );

            const isSwapped =
                i > 1 && j > 1 && lettersA[i - 1] === lettersB[j - 2] && lettersA[i - 2] === lettersB[j - 1];
            if (isSwapped) {
                table[i][j] = Math.min(table[i][j], table[i - 2][j - 2] + 1);
            }
        }
    }

    return table[lettersA.length][lettersB.length];
}

/* Longer words may have more mistakes */
function allowedMistakes(length) {
    if (length <= 2) return 0;
    if (length <= 4) return 1;
    if (length <= 7) return 2;
    return 3;
}

/* The best score of one typed word among all the words of a course */
function scoreWord(typedWord, words) {
    const typed = Array.from(typedWord);
    const allowed = allowedMistakes(typed.length);
    let best = 0;

    for (const word of words) {
        if (word.startsWith(typedWord)) {
            return 1;
        }

        if (typed.length >= 3 && word.includes(typedWord)) {
            best = Math.max(best, 0.9);
            continue;
        }

        if (allowed === 0) continue;

        // Compare with the whole word and with its beginning (the visitor may still be typing)
        const letters = Array.from(word);
        const mistakes = Math.min(
            countMistakes(typed, letters),
            countMistakes(typed, letters.slice(0, typed.length)) + (letters.length > typed.length ? 0.5 : 0),
            countMistakes(typed, letters.slice(0, typed.length + 1)) + 0.5
        );

        if (mistakes <= allowed) {
            best = Math.max(best, 0.85 - 0.35 * (mistakes / allowed));
        }
    }

    return best;
}

/* All the words a course can be found by */
function getCourseWords(course) {
    const category = findCategory(course.category);
    const type = findType(course.type);

    return splitWords(
        [
            course.title,
            category.name.bn,
            category.name.en,
            type.name.bn,
            type.name.en,
            course.mentor.bn,
            course.mentor.en,
            course.searchWords,
        ].join(' ')
    );
}

function scoreCourse(course, typedWords) {
    const words = getCourseWords(course);
    const scores = typedWords.map((typedWord) => scoreWord(typedWord, words));
    const foundCount = scores.filter((score) => score > 0).length;

    // At least half of the typed words must be found
    if (foundCount === 0 || foundCount < Math.ceil(typedWords.length / 2)) {
        return 0;
    }

    const total = scores.reduce((sum, score) => sum + score, 0);
    return total / typedWords.length;
}

function findCategories(typedWords) {
    if (typedWords.length === 0) return [];

    return courseCategories
        .filter((category) => {
            const words = splitWords(category.name.bn + ' ' + category.name.en);
            return typedWords.every((typedWord) => scoreWord(typedWord, words) >= 0.6);
        })
        .slice(0, 3);
}

/* result: "popular" (nothing typed), "found", "similar" (spelling mistake) or "nothing" */
export function searchCourses(query) {
    const typedWords = splitWords(query);
    const popularCourses = [...courses].sort((a, b) => b.students - a.students);

    if (query.trim() === '') {
        return { result: 'popular', courses: popularCourses, categories: [] };
    }

    const categories = findCategories(typedWords);
    const scored = popularCourses
        .map((course) => ({ course, score: scoreCourse(course, typedWords) }))
        .filter((item) => item.score >= LOWEST_SCORE)
        .sort((a, b) => b.score - a.score);
    const exact = scored.filter((item) => item.score >= EXACT_SCORE);

    if (exact.length > 0) {
        return { result: 'found', courses: exact.map((item) => item.course), categories };
    }
    if (scored.length > 0) {
        return { result: 'similar', courses: scored.map((item) => item.course), categories };
    }
    return { result: 'nothing', courses: popularCourses, categories };
}

/* Does the typed text fit this course? Used by the all courses page. */
export function matchesSearch(course, query) {
    const typedText = query.trim().toLowerCase();
    if (typedText === '') return true;

    const category = findCategory(course.category);
    const type = findType(course.type);
    const courseText = [
        course.title,
        category.name.bn,
        category.name.en,
        course.mentor.bn,
        course.mentor.en,
        type.name.bn,
        type.name.en,
    ]
        .join(' ')
        .toLowerCase();

    return courseText.includes(typedText) || scoreCourse(course, splitWords(query)) >= LOWEST_SCORE;
}
