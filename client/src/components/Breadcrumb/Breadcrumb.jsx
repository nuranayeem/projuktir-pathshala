import { Fragment } from 'react';
import { useLanguage } from '../../context/LanguageContext';
import { homeLinkText } from '../../content/sections';
import SmartLink from '../SmartLink/SmartLink';
import './Breadcrumb.css';

/* Home > All courses > Web development

   links     pages between Home and this page: [{ text, link }] (optional)
   pageName  this page
   onLight   for a white or light background */
export default function Breadcrumb({ links = [], pageName, onLight = false }) {
    const { t } = useLanguage();

    return (
        <nav className={onLight ? 'breadcrumb on-light' : 'breadcrumb'} aria-label="breadcrumb">
            <SmartLink link="/">
                <i className="fa-solid fa-house"></i> {t(homeLinkText)}
            </SmartLink>
            <i className="fa-solid fa-chevron-right"></i>

            {links.map((item) => (
                <Fragment key={item.link}>
                    <SmartLink link={item.link}>{item.text}</SmartLink>
                    <i className="fa-solid fa-chevron-right"></i>
                </Fragment>
            ))}

            <span>{pageName}</span>
        </nav>
    );
}
