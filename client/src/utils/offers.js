import { seasonalOffers } from '../content/offersPage';

const COMING_OFFERS = 6; // how many running and coming offers the page shows
const ENDED_OFFERS = 3; // and how many that ended last

/* '2026-12-31' at the end of the day in Bangladesh */
function getPeriod(startDay, endDay) {
    return {
        start: new Date(`${startDay}T00:00:00+06:00`),
        end: new Date(`${endDay}T23:59:59+06:00`),
    };
}

/* Every time the offer runs: last year, this year and next year */
function getPeriods(offer, now) {
    if (offer.dates) {
        return offer.dates.map((period) => getPeriod(period.start, period.end));
    }

    const { start, end } = offer.everyYear;
    const thisYear = now.getFullYear();

    return [thisYear - 1, thisYear, thisYear + 1].map((year) => {
        const endYear = end < start ? year + 1 : year; // 28 December to 5 January
        return getPeriod(`${year}-${start}`, `${endYear}-${end}`);
    });
}

/* The offers for the page, with what is happening to them at this moment:
   [{ offer, status, start, end }]

   First the running ones ("live"), then the coming ones ("soon"),
   then the ones that ended last ("ended"). */
export function getCurrentOffers(now) {
    const offers = seasonalOffers.map((offer) => {
        const periods = getPeriods(offer, now);

        return {
            offer,
            running: periods.find((period) => period.start <= now && now <= period.end),
            next: periods.filter((period) => period.start > now).sort((a, b) => a.start - b.start)[0],
            last: periods.filter((period) => period.end < now).sort((a, b) => b.end - a.end)[0],
        };
    });

    const ended = offers
        .filter((item) => !item.running && item.last)
        .sort((a, b) => b.last.end - a.last.end)
        .slice(0, ENDED_OFFERS);

    const live = offers
        .filter((item) => item.running)
        .sort((a, b) => a.running.end - b.running.end)
        .map((item) => ({ offer: item.offer, status: 'live', ...item.running }));

    const soon = offers
        .filter((item) => !item.running && item.next && !ended.includes(item))
        .sort((a, b) => a.next.start - b.next.start)
        .map((item) => ({ offer: item.offer, status: 'soon', ...item.next }));

    return [
        ...[...live, ...soon].slice(0, COMING_OFFERS),
        ...ended.map((item) => ({ offer: item.offer, status: 'ended', ...item.last })),
    ];
}
