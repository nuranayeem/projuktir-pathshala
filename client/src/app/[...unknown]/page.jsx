import { redirect } from 'next/navigation';

/* An address that is not a page of the website goes to the home page */
export default function Page() {
    redirect('/');
}
