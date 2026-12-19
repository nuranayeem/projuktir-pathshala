import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { courses } from '../../../content/siteData';
import { newCourses } from '../../../content/home/newCourses';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import CourseCard from '../../../components/CourseCard/CourseCard';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';
import './NewCourses.css';

const newestFirst = [...courses].sort((a, b) => b.addedOrder - a.addedOrder);

/* The courses of one tab */
function getTabCourses(tab) {
    if (tab.category) {
        return newestFirst.filter((course) => course.category === tab.category);
    }
    if (tab.titleWord) {
        return newestFirst.filter((course) => course.title.includes(tab.titleWord));
    }
    return newestFirst.slice(0, newCourses.coursesInFirstTab);
}

export default function NewCourses() {
    const { t } = useLanguage();
    const [activeTab, setActiveTab] = useState(0);
    const visibleCourses = getTabCourses(newCourses.tabs[activeTab]);

    return (
        <Section>
            <Container>
                <div className="new-courses-box">
                    <SectionTitle title={t(newCourses.title)} text={t(newCourses.text)} onDark />

                    <div className="course-tabs" role="tablist">
                        {newCourses.tabs.map((tab, index) => (
                            <button
                                key={index}
                                type="button"
                                role="tab"
                                aria-selected={index === activeTab}
                                className={index === activeTab ? 'course-tab active' : 'course-tab'}
                                onClick={() => setActiveTab(index)}
                            >
                                <i className={tab.icon}></i>
                                {t(tab.text)}
                            </button>
                        ))}
                    </div>

                    {/* The key makes the cards fade in again when the tab changes */}
                    <div key={activeTab} className="new-courses-grid">
                        {visibleCourses.map((course, index) => (
                            <CourseCard key={course.id} course={course} order={index} />
                        ))}
                    </div>

                    <ButtonRow>
                        <Button link={newCourses.button.link} color="white" icon="fa-solid fa-arrow-right">
                            {t(newCourses.button.text)}
                        </Button>
                    </ButtonRow>
                </div>
            </Container>
        </Section>
    );
}
