import { toolLogos } from '../../content/toolLogos';

/* Logo of a tool such as "Photoshop". A tool without a logo gets a common icon. */
export default function ToolLogo({ name }) {
    if (!toolLogos[name]) {
        return <i className="fa-solid fa-screwdriver-wrench"></i>;
    }
    return <img src={`/images/tools/${toolLogos[name]}.svg`} alt="" loading="lazy" />;
}
