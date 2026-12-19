import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { LanguageProvider } from './context/LanguageContext';
import ScrollToPlace from './layout/ScrollToPlace/ScrollToPlace';
import TopTicker from './layout/TopTicker/TopTicker';
import Header from './layout/Header/Header';
import HomePage from './pages/HomePage';
import CoursesPage from './pages/CoursesPage';
import Footer from './layout/Footer/Footer';
import FloatingSocial from './layout/FloatingSocial/FloatingSocial';
import BackToTop from './layout/BackToTop/BackToTop';

export default function App() {
    return (
        <BrowserRouter>
            <LanguageProvider>
                <ScrollToPlace />
                <TopTicker />
                <Header />

                <main>
                    {/* One line for each page */}
                    <Routes>
                        <Route path="/" element={<HomePage />} />
                        <Route path="/courses" element={<CoursesPage />} />
                        <Route path="*" element={<Navigate to="/" replace />} />
                    </Routes>
                </main>

                <Footer />
                <FloatingSocial />
                <BackToTop />
            </LanguageProvider>
        </BrowserRouter>
    );
}
