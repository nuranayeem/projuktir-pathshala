import { sampleSeminarTitle } from '../content/courseDetails/courseSeminars';
import { seminars } from '../content/siteData';

export function findSeminar(id) {
    return seminars.find((seminar) => seminar.id === id);
}

export function seminarLink(seminar) {
    return `/seminars/${seminar.id}`;
}

/* Nobody can register any more when the seminar has started */
export function isSeminarOver(seminar) {
    return new Date(seminar.date) <= Date.now();
}

/* The next free seminar of a course. A course without one in the list
   gets a sample seminar a few days from now: it has no id and no page. */
export function getCourseSeminar(course) {
    const seminar = seminars.find((item) => item.courseId === course.id);

    if (seminar && !isSeminarOver(seminar)) {
        return seminar;
    }

    const date = new Date();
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
