/* The words of ?search=…, ready for $regex. Every word has to be somewhere in the item: "rahim marketing" finds
   the marketing course of Rahim. ০১৭… and +88017… are saved as 017… */
export function readWords(search) {
    if (typeof search !== 'string') return [];
    return search
        .slice(0, 100)
        .replace(/[০-৯]/g, (digit) => '০১২৩৪৫৬৭৮৯'.indexOf(digit))
        .split(/\s+/)
        .map((word) => word.replace(/^#/, '').replace(/^\+?88(?=01)/, ''))
        .filter(Boolean)
        .map((word) => word.replace(/[\\^$.*+?()[\]{}|]/g, '\\$&'));
}
