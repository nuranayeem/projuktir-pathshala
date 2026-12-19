import { useEffect, useLayoutEffect, useRef, useState } from 'react';
import './Carousel.css';

/* Cards that slide left and right in an endless loop.

   <Carousel className="review-carousel" seconds={5} previousText="Previous" nextText="Next">
       {cards}
   </Carousel>

   seconds     time between two slides
   alwaysLoop  keep sliding even when all the cards fit on the screen (optional)

   How many cards are seen at once is set in CSS with --cards-visible.

   How the loop works: the cards are put on the page three times in a row.
   We start at the middle copy. When a slide ends in the first or last copy,
   we jump to the same card in the middle copy, and nobody can see the jump. */
export default function Carousel({
    className,
    seconds,
    alwaysLoop = false,
    previousText,
    nextText,
    children,
}) {
    const count = children.length;
    const carouselRef = useRef(null);
    const trackRef = useRef(null);
    const touchStart = useRef(0);

    const [position, setPosition] = useState(count); // number of the first card on the screen
    const [isSliding, setIsSliding] = useState(false);
    const [isPaused, setIsPaused] = useState(false);
    const [cardStep, setCardStep] = useState(0); // width of one card and its gap, in pixels
    const [cardsVisible, setCardsVisible] = useState(1);

    const isLooping = alwaysLoop || count > cardsVisible;

    // Measure the cards now, and again every time the width of the page changes
    useLayoutEffect(() => {
        function measure() {
            const styles = getComputedStyle(carouselRef.current);
            setCardsVisible(Number(styles.getPropertyValue('--cards-visible')));

            if (isLooping) {
                const [firstCopy, secondCopy] = trackRef.current.children;
                const firstLeft = firstCopy.firstElementChild.getBoundingClientRect().left;
                const secondLeft = secondCopy.firstElementChild.getBoundingClientRect().left;
                setCardStep((secondLeft - firstLeft) / count);
            }
        }

        measure();
        const observer = new ResizeObserver(measure);
        observer.observe(carouselRef.current);
        return () => observer.disconnect();
    }, [isLooping, count]);

    function slide(direction) {
        if (isSliding) return;
        setIsSliding(true);
        setPosition(position + direction);
    }

    function handleSlideEnd(event) {
        if (event.target !== trackRef.current) return;
        setIsSliding(false);
        setPosition(count + (position % count)); // back to the middle copy
    }

    // Slide by itself, but not while the mouse or the keyboard is on the carousel
    useEffect(() => {
        if (!isLooping || isPaused) return;

        const timer = setInterval(() => {
            if (!document.hidden) slide(1);
        }, seconds * 1000);
        return () => clearInterval(timer);
    }, [isLooping, isPaused, isSliding, position]);

    // Swipe with a finger
    function handleTouchStart(event) {
        touchStart.current = event.touches[0].clientX;
    }

    function handleTouchEnd(event) {
        const distance = event.changedTouches[0].clientX - touchStart.current;
        if (Math.abs(distance) > 40) {
            slide(distance < 0 ? 1 : -1);
        }
    }

    // All the cards fit on the screen: no arrows, no sliding
    if (!isLooping) {
        return (
            <div ref={carouselRef} className={`carousel static ${className}`}>
                <div className="carousel-viewport">
                    <div className="carousel-track">{children}</div>
                </div>
            </div>
        );
    }

    return (
        <div
            ref={carouselRef}
            className={`carousel ${className}`}
            onMouseEnter={() => setIsPaused(true)}
            onMouseLeave={() => setIsPaused(false)}
            onFocus={() => setIsPaused(true)}
            onBlur={() => setIsPaused(false)}
        >
            <button
                type="button"
                className="carousel-arrow"
                aria-label={previousText}
                onClick={() => slide(-1)}
            >
                <i className="fa-solid fa-arrow-left"></i>
            </button>

            <div className="carousel-viewport">
                <div
                    ref={trackRef}
                    className={isSliding ? 'carousel-track sliding' : 'carousel-track'}
                    style={{ transform: `translateX(${-position * cardStep}px)` }}
                    onTransitionEnd={handleSlideEnd}
                    onTouchStart={handleTouchStart}
                    onTouchEnd={handleTouchEnd}
                >
                    <div className="carousel-copy" aria-hidden="true">
                        {children}
                    </div>
                    <div className="carousel-copy">{children}</div>
                    <div className="carousel-copy" aria-hidden="true">
                        {children}
                    </div>
                </div>
            </div>

            <button type="button" className="carousel-arrow" aria-label={nextText} onClick={() => slide(1)}>
                <i className="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    );
}
