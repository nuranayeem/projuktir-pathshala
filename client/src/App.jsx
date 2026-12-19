import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { LanguageProvider } from './context/LanguageContext';
import { AccountProvider } from './context/AccountContext';
import ScrollToPlace from './layout/ScrollToPlace/ScrollToPlace';
import TopTicker from './layout/TopTicker/TopTicker';
import Header from './layout/Header/Header';
import HomePage from './pages/HomePage';
import CoursesPage from './pages/CoursesPage';
import CourseDetailsPage from './pages/CourseDetailsPage';
import OffersPage from './pages/OffersPage';
import AboutPage from './pages/AboutPage';
import ContactPage from './pages/ContactPage';
import BlogPage from './pages/BlogPage';
import PostPage from './pages/PostPage';
import MentorsPage from './pages/MentorsPage';
import MentorPage from './pages/MentorPage';
import ReviewsPage from './pages/ReviewsPage';
import StoriesPage from './pages/StoriesPage';
import LegalPage from './pages/LegalPage';
import SignInPage from './pages/SignInPage';
import Footer from './layout/Footer/Footer';
import FloatingSocial from './layout/FloatingSocial/FloatingSocial';
import BackToTop from './layout/BackToTop/BackToTop';

/* user: who was signed in when the website opened, or null */
export default function App({ user }) {
    return (
        <BrowserRouter>
            <LanguageProvider>
                <AccountProvider startUser={user}>
                    <ScrollToPlace />
                    <TopTicker />
                    <Header />

                    <main>
                        {/* One line for each page */}
                        <Routes>
                            <Route path="/" element={<HomePage />} />
                            <Route path="/courses" element={<CoursesPage />} />
                            <Route path="/courses/:id" element={<CourseDetailsPage />} />
                            <Route path="/offers" element={<OffersPage />} />
                            <Route path="/about" element={<AboutPage />} />
                            <Route path="/contact" element={<ContactPage />} />
                            <Route path="/blog" element={<BlogPage />} />
                            <Route path="/blog/:id" element={<PostPage />} />
                            <Route path="/mentors" element={<MentorsPage />} />
                            <Route path="/mentors/:id" element={<MentorPage />} />
                            <Route path="/reviews" element={<ReviewsPage />} />
                            <Route path="/success-stories" element={<StoriesPage />} />
                            <Route path="/legal/:id" element={<LegalPage />} />
                            <Route path="/sign-in" element={<SignInPage />} />
                            <Route path="*" element={<Navigate to="/" replace />} />
                        </Routes>
                    </main>

                    <Footer />
                    <FloatingSocial />
                    <BackToTop />
                </AccountProvider>
            </LanguageProvider>
        </BrowserRouter>
    );
}
