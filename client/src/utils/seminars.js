import { courseSeminars, sampleSeminarTitle } from '../content/courseDetails/courseSeminars';

/* The next free seminar of a course.
   A course without one in the list gets a sample seminar a few days from now. */
export function getCourseSeminar(course) {
    const seminar = courseSeminars.find((item) => item.course === course.id);

    if (seminar && new Date(seminar.date) > Date.now()) {
        return seminar;
    }

    const date = new Date();
    date.setDate(date.getDate() + 3 + (course.id % 5));
    date.setHours(19, 0, 0, 0);

    return {
        course: course.id,
        venue: course.id % 2 ? 'online' : 'offline',
        date,
        seats: 100,
        seatsLeft: 20 + (course.id % 30),
        title: sampleSeminarTitle,
    };
}
