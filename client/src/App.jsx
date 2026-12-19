import { LanguageProvider } from './context/LanguageContext';
import TopTicker from './layout/TopTicker/TopTicker';
import Header from './layout/Header/Header';
import HomePage from './pages/HomePage';
import Footer from './layout/Footer/Footer';
import FloatingSocial from './layout/FloatingSocial/FloatingSocial';
import BackToTop from './layout/BackToTop/BackToTop';

export default function App() {
    return (
        <LanguageProvider>
            <TopTicker />
            <Header />

            <main>
                <HomePage />
            </main>

            <Footer />
            <FloatingSocial />
            <BackToTop />
        </LanguageProvider>
    );
}
