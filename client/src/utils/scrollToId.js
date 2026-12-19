/* For links such as <a href="#comments" onClick={scrollToId}>: moves slowly to the block */
export function scrollToId(event) {
    event.preventDefault();
    const id = event.currentTarget.getAttribute('href').slice(1);
    document.getElementById(id).scrollIntoView({ behavior: 'smooth' });
}
