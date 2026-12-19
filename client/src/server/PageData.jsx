import { loadPageData } from './pageInfo';

/* The details of a page for Google (schema.org), see pageInfo.js */
export default async function PageData({ getInfo, params }) {
    const data = await loadPageData(getInfo, params);
    if (!data) return null;

    return (
        <script
            type="application/ld+json"
            dangerouslySetInnerHTML={{ __html: JSON.stringify(data).replaceAll('<', '\\u003c') }}
        />
    );
}
