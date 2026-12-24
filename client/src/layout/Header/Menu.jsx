import { useState } from 'react';
import { useLocation } from '../../router/router';
import { useLanguage } from '../../context/LanguageContext';
import { menuItems } from '../../content/sections';
import { isLinkShown } from '../../utils/places';
import SmartLink from '../../components/SmartLink/SmartLink';
import './Menu.css';

const TABLET_WIDTH = 1024;

/* Desktop: a row of links, the submenus open on hover.
   Tablets and phones: a side panel, the submenus open with a tap. */
export default function Menu({ isOpen, onClose }) {
    const { t } = useLanguage();
    const { pathname } = useLocation(); // address of the open page, for example /courses
    const [openSubmenus, setOpenSubmenus] = useState([]); // numbers of the open submenus

    // Without the pages that are hidden in the dashboard
    const items = menuItems
        .filter((item) => isLinkShown(item.link))
        .map((item) => {
            const submenu = item.submenu?.filter((subItem) => isLinkShown(subItem.link));
            return submenu?.length > 0 ? { ...item, submenu } : { ...item, submenu: undefined };
        });

    function toggleSubmenu(event, index) {
        if (window.innerWidth > TABLET_WIDTH) return;

        event.preventDefault();
        if (openSubmenus.includes(index)) {
            setOpenSubmenus(openSubmenus.filter((item) => item !== index));
        } else {
            setOpenSubmenus([...openSubmenus, index]);
        }
    }

    // Opening a page closes the side panel
    function handleLinkClick(link) {
        if (link !== '#') {
            onClose();
        }
    }

    // /courses is also blue on the page of one course, /courses/3
    function isOpenPage(link) {
        return pathname === link || (link !== '/' && pathname.startsWith(`${link}/`));
    }

    function getItemClass(item, index) {
        const classes = [];
        if (isOpenPage(item.link)) classes.push('active');
        if (item.submenu) classes.push('has-submenu');
        if (openSubmenus.includes(index)) classes.push('open');
        return classes.join(' ');
    }

    return (
        <nav className={isOpen ? 'menu open' : 'menu'}>
            <ul>
                {items.map((item, index) => (
                    <li key={index} className={getItemClass(item, index)}>
                        {item.submenu ? (
                            <>
                                <SmartLink link={item.link} onClick={(event) => toggleSubmenu(event, index)}>
                                    {t(item.text)}
                                    <i className="fa-solid fa-chevron-down"></i>
                                </SmartLink>

                                <ul className="submenu">
                                    {item.submenu.map((subItem, subIndex) => (
                                        <li key={subIndex}>
                                            <SmartLink
                                                link={subItem.link}
                                                className={subItem.link === pathname ? 'current' : ''}
                                                onClick={() => handleLinkClick(subItem.link)}
                                            >
                                                {subItem.icon && <i className={subItem.icon}></i>}{' '}
                                                {t(subItem.text)}
                                            </SmartLink>
                                        </li>
                                    ))}
                                </ul>
                            </>
                        ) : (
                            <SmartLink link={item.link} onClick={() => handleLinkClick(item.link)}>
                                {t(item.text)}
                            </SmartLink>
                        )}
                    </li>
                ))}
            </ul>
        </nav>
    );
}
