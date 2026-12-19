import { sampleSeminarTitle } from '../content/sections';
import { seminars } from '../content/siteData';

export function findSeminar(id) {
    return seminars.find((seminar) => seminar.id === id);
}

export function seminarLink(seminar) {
    return `/seminars/${seminar.id}`;
}

/* Nobody can register any more when the seminar has started. now: Date.now() */
export function isSeminarOver(seminar, now = Date.now()) {
    return new Date(seminar.date) <= now;
}

/* The next free seminar of a course. A course without one in the list
   gets a sample seminar a few days from now: it has no id and no page. now: Date.now() */
export function getCourseSeminar(course, now = Date.now()) {
    const seminar = seminars.find((item) => item.courseId === course.id);

    if (seminar && !isSeminarOver(seminar, now)) {
        return seminar;
    }

    const date = new Date(now);
    date.setDate(date.getDate() + 3 + (course.id % 5));
    date.setHours(19, 0, 0, 0);

    return {
        venue: course.id % 2 ? 'online' : 'offline',
        date,
        seats: 100,
        seatsLeft: 20 + (course.id % 30),
        title: sampleSeminarTitle,
    };
}
