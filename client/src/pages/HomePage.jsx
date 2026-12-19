import Hero from '../sections/home/Hero/Hero';
import AboutUs from '../sections/home/AboutUs/AboutUs';
import Numbers from '../sections/home/Numbers/Numbers';
import WinterOffer from '../sections/home/WinterOffer/WinterOffer';
import CourseFeatures from '../sections/home/CourseFeatures/CourseFeatures';
import Categories from '../sections/home/Categories/Categories';
import Seminars from '../sections/home/Seminars/Seminars';
import NewCourses from '../sections/home/NewCourses/NewCourses';
import SuccessStories from '../sections/home/SuccessStories/SuccessStories';
import LearningApp from '../sections/home/LearningApp/LearningApp';
import Reviews from '../sections/home/Reviews/Reviews';
import Mentors from '../sections/home/Mentors/Mentors';
import Approvals from '../sections/home/Approvals/Approvals';
import WhoCanJoin from '../sections/home/WhoCanJoin/WhoCanJoin';
import CareerPaths from '../sections/home/CareerPaths/CareerPaths';
import Partners from '../sections/home/Partners/Partners';
import NewSkills from '../sections/home/NewSkills/NewSkills';
import LiveClass from '../sections/home/LiveClass/LiveClass';
import Faq from '../sections/home/Faq/Faq';
import CallToAction from '../sections/home/CallToAction/CallToAction';
import SisterConcerns from '../sections/home/SisterConcerns/SisterConcerns';
import PaymentMethods from '../sections/home/PaymentMethods/PaymentMethods';
import LatestBlog from '../sections/home/LatestBlog/LatestBlog';

/* The home page from top to bottom.
   To move a section, move its line. To hide a section, remove its line. */
export default function HomePage() {
    return (
        <>
            <Hero />
            <AboutUs />
            <Numbers />
            <WinterOffer />
            <CourseFeatures />
            <Categories />
            <Seminars />
            <NewCourses />
            <SuccessStories />
            <LearningApp />
            <Reviews />
            <Mentors />
            <Approvals />
            <WhoCanJoin />
            <CareerPaths />
            <Partners />
            <NewSkills />
            <LiveClass />
            <Faq />
            <CallToAction />
            <SisterConcerns />
            <PaymentMethods />
            <LatestBlog />
        </>
    );
}
