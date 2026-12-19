/* What the browser gets from a document: "id" in place of "_id" */
export function toPlain({ _id, __v, ...fields }) {
    return { id: _id, ...fields };
}
