import './Stars.css';

/* Five stars for a rating, for example 4.7 = four full stars and one half */
export default function Stars({ rating }) {
    function starIcon(star) {
        if (rating >= star) return 'fa-solid fa-star';
        if (rating >= star - 0.5) return 'fa-solid fa-star-half-stroke';
        return 'fa-regular fa-star';
    }

    return (
        <span className="stars">
            {[1, 2, 3, 4, 5].map((star) => (
                <i key={star} className={starIcon(star)}></i>
            ))}
        </span>
    );
}
