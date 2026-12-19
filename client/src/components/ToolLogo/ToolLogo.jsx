import { toolLogos } from '../../content/sections';

/* Logo of a tool such as "Photoshop". A tool without a logo gets a common icon. */
export default function ToolLogo({ name }) {
    const logo = toolLogos.find((item) => item.name === name);

    if (!logo) {
        return <i className="fa-solid fa-screwdriver-wrench"></i>;
    }
    return <img src={logo.image} alt="" loading="lazy" />;
}
