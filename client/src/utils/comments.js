/* A number made from a text: the same text always gives the same number */
function textToNumber(text) {
    return [...text].reduce((sum, letter) => (sum * 31 + letter.codePointAt(0)) >>> 0, 0);
}

/* Everybody keeps the same colour behind the first letter of the name */
export function getNameColor(name) {
    const colors = ['#0f5fb4', '#e3242b', '#22a861', '#f57c00', '#7b5cff', '#1ba3e0', '#c2185b'];
    return colors[textToNumber(name) % colors.length];
}
