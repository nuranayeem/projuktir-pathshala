'use client';

import { fillSiteData } from '../../content/siteData';
import { isShown } from '../../utils/places';
import { BrowserProvider } from '../../context/BrowserContext';
import { LanguageProvider } from '../../context/LanguageContext';
import { AccountProvider } from '../../context/AccountContext';
import { CartProvider } from '../../context/CartContext';
import { LocationProvider } from '../../router/router';
import '../../components/SignedInOnly/SignedInOnly';
import ScrollToPlace from '../ScrollToPlace/ScrollToPlace';
import TopTicker from '../TopTicker/TopTicker';
import Header from '../Header/Header';

/* Every page comes with the website, as one whole, so the styles of all pages are always there
   and in the same order: some pages use the styles of another one (MentorProfile uses MentorCard.css).
   The pages are shown by the files in src/app. */
import '../../views/HomePage';
import '../../views/CoursesPage';
import '../../views/CourseDetailsPage';
import '../../views/OffersPage';
import '../../views/AboutPage';
import '../../views/ContactPage';
import '../../views/BlogPage';
import '../../views/PostPage';
import '../../views/MentorsPage';
import '../../views/MentorPage';
import '../../views/ReviewsPage';
import '../../views/StoriesPage';
import '../../views/LegalPage';
import '../../views/SeminarPage';
import '../../views/CartPage';
import '../../views/CheckoutPage';
import '../../views/OrdersPage';
import '../../views/SignInPage';
import '../../views/DashboardPage';
import '../../views/NotFoundPage';

import Footer from '../Footer/Footer';
import FloatingSocial from '../FloatingSocial/FloatingSocial';
import BackToTop from '../BackToTop/BackToTop';

/* Everything around the pages: the header, the footer …

   data     the content from the server (GET /api/content)
   user     who is signed in, or null
   saved    what the browser keeps for the visitor, from its cookies
   now      the time of the visit
   popup    a page that opens over this page (the seminars), or nothing */
export default function Website({ data, user, saved, now, popup, children }) {
    fillSiteData(data); // first the content, then the pages that need it

    return (
        <BrowserProvider cookies={saved} now={now}>
            <LocationProvider>
                <LanguageProvider>
                    <AccountProvider startUser={user}>
                        <CartProvider>
                            <ScrollToPlace />
                            {isShown('header.tickerItems') && <TopTicker />}
                            <Header />

                            <main>
                                {children}
                                {popup}
                            </main>

                            {isShown('footer.footer') && <Footer />}
                            {isShown('footer.socialLinks') && <FloatingSocial />}
                            <BackToTop />
                        </CartProvider>
                    </AccountProvider>
                </LanguageProvider>
            </LocationProvider>
        </BrowserProvider>
    );
}
