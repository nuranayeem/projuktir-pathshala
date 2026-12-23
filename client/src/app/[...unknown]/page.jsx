import { notFound } from 'next/navigation';

/* An address that is not a page of the website shows the 404 page (app/not-found.jsx) */
export default function Page() {
    notFound();
}
