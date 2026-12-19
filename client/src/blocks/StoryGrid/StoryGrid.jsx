import { useState } from 'react';
import StoryCard from './StoryCard';
import StoryVideo from './StoryVideo';
import './StoryGrid.css';

/* Cards of success stories. A click plays the video in a popup. */
export default function StoryGrid({ stories }) {
    const [openStory, setOpenStory] = useState(null); // the story in the popup

    return (
        <>
            <div className="story-grid">
                {stories.map((story, index) => (
                    <StoryCard key={index} story={story} onClick={() => setOpenStory(story)} />
                ))}
            </div>

            {openStory && <StoryVideo story={openStory} onClose={() => setOpenStory(null)} />}
        </>
    );
}
