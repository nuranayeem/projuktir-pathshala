/* Where a visit comes from, for the email after signing in: { ip, place, device } */

const BROWSERS = [
    [/Edg(e|A|iOS)?\//, 'Edge'],
    [/OPR\/|Opera/, 'Opera'],
    [/SamsungBrowser\//, 'Samsung Internet'],
    [/Firefox\/|FxiOS\//, 'Firefox'],
    [/Chrome\/|CriOS\//, 'Chrome'],
    [/Safari\//, 'Safari'],
];
const SYSTEMS = [
    [/Android/, 'Android'],
    [/iPhone/, 'iPhone'],
    [/iPad/, 'iPad'],
    [/Windows/, 'Windows'],
    [/Mac OS X/, 'Mac'],
    [/Linux|CrOS/, 'Linux'],
];
const countries = new Intl.DisplayNames(['en'], { type: 'region' });

export function readVisit(request) {
    const agent = request.get('User-Agent') ?? '';
    const find = (list) => list.find(([pattern]) => pattern.test(agent))?.[1];

    return {
        ip: request.ip ?? '',
        place: readPlace(request),
        device: [find(BROWSERS), find(SYSTEMS)].filter(Boolean).join(', '),
    };
}

/* Cloudflare stands before our server and tells the country and the city. Empty on our own computer */
function readPlace(request) {
    const code = request.get('CF-IPCountry') ?? '';
    const isCountry = /^[A-Z]{2}$/.test(code) && code !== 'XX'; // XX: not known
    const city = Buffer.from(request.get('CF-IPCity') ?? '', 'latin1').toString('utf8').slice(0, 60);
    return [city, isCountry && countries.of(code)].filter(Boolean).join(', ');
}

/* The dashboard sends the same email when somebody signs in there. It only sees our server, so the
   website tells it where the visitor is: dashboard/app/Site/SignInEmail.php */
export function tellVisit(request) {
    for (const [name, value] of Object.entries(readVisit(request))) {
        request.headers[`x-visitor-${name}`] = encodeURIComponent(value);
    }
}
