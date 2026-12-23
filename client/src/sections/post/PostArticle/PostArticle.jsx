import { Fragment } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { commentText, blogPage, postPage } from '../../../content/sections';
import { categoryLink, findAuthor, findPostCategory } from '../../../utils/blog';
import { getDateText } from '../../../utils/dates';
import { scrollToId } from '../../../utils/scrollToId';
import SmartLink from '../../../components/SmartLink/SmartLink';
import TickList from '../../../components/TickList/TickList';
import './PostArticle.css';

export default function PostArticle({ post, commentCount }) {
    const { t, toDigits } = useLanguage();
    const author = findAuthor(post);
    const category = findPostCategory(post.category);
    const tipsAfter = Math.min(1, post.parts.length - 1);

    return (
        <article>
            <header className="post-title">
                <h1>{t(post.title)}</h1>
            </header>
            <figure className="post-photo">
                <img src={post.image} alt={t(post.title)} />
            </figure>

            <div className="post-details">
                <span className="post-author">
                    <img src={author.image} alt="" />
                    {t(author.name)}
                </span>
                <span>
                    <i className="fa-regular fa-calendar"></i> {t(getDateText(post.date))}
                </span>
                <span>
                    <i className="fa-regular fa-clock"></i> {toDigits(post.minutes)} {t(blogPage.minutes)}
                </span>
                <a href="#comments" className="post-details-comments" onClick={scrollToId}>
                    <i className="fa-regular fa-comments"></i>{' '}
                    {commentCount === undefined ? '…' : toDigits(commentCount)}
                    {t(commentText.count)}
                </a>
                <SmartLink link={categoryLink(category.id)} className="post-details-category">
                    <i className={category.icon}></i> {t(category.name)}
                </SmartLink>
            </div>

            <div className="post-text">
                <p className="post-lead">{t(post.intro)}</p>

                {post.parts.map((part, index) => (
                    <Fragment key={index}>
                        <h2 id={`part-${index + 1}`}>{t(part.title)}</h2>
                        <p>{t(part.text)}</p>

                        {/* The box with key points comes after the second part */}
                        {index === tipsAfter && post.tips.length > 0 && (
                            <div className="key-points">
                                <h4>
                                    <i className="fa-solid fa-lightbulb"></i> {t(postPage.keyPoints)}
                                </h4>
                                <TickList color="blue">
                                    {post.tips.map((tip, tipIndex) => (
                                        <li key={tipIndex}>{t(tip)}</li>
                                    ))}
                                </TickList>
                            </div>
                        )}
                    </Fragment>
                ))}

                {post.quote && (
                    <blockquote>
                        <i className="fa-solid fa-quote-left"></i>
                        {t(post.quote)}
                    </blockquote>
                )}
                {post.ending && <p>{t(post.ending)}</p>}
            </div>
        </article>
    );
}
