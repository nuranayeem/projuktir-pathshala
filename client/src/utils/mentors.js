import { mentors } from '../content/siteData';

export function findMentor(id) {
    return mentors.find((mentor) => mentor.id === id);
}

export function mentorLink(mentor) {
    return `/mentors/${mentor.id}`;
}
