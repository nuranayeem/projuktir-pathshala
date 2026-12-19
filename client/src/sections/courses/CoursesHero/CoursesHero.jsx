import { useLanguage } from '../../../context/LanguageContext';
import { coursesPage } from '../../../content/coursesPage';
import PageHero from '../../../components/PageHero/PageHero';
import SearchBox from '../../../components/SearchBox/SearchBox';
import './CoursesHero.css';

export default function CoursesHero({ browser }) {
    const { t } = useLanguage();
    const { hero } = coursesPage;

    function scrollToCourses() {
        document.getElementById('course-browser').scrollIntoView({ behavior: 'smooth' });
    }

    return (
        <PageHero
            pageName={t(hero.pageName)}
            title={t(hero.title)}
            titleHighlight={t(hero.titleHighlight)}
            text={t(hero.text)}
        >
            {/* The courses below change while typing */}
            <div className="courses-hero-search">
                <SearchBox
                    placeholder={t(hero.searchPlaceholder)}
                    buttonText={t(hero.searchButton)}
                    query={browser.filters.query}
                    onQueryChange={(query) => browser.changeFilters({ query })}
                    onSearch={scrollToCourses}
                />
            </div>

            <div className="courses-hero-badges">
                {hero.badges.map((badge) => (
                    <span key={badge.icon}>
                        <i className={badge.icon}></i> {t(badge.text)}
                    </span>
                ))}
            </div>
        </PageHero>
    );
}
