/* Work with the same key waits for the one before: two clicks at the same moment are not two orders.

   await oneAtATime(user.id, () => saveOrder()); */
const last = new Map();

export async function oneAtATime(key, work) {
    const before = last.get(key) ?? Promise.resolve();
    const now = before.catch(() => {}).then(work);
    last.set(key, now);
    try {
        return await now;
    } finally {
        if (last.get(key) === now) last.delete(key);
    }
}
