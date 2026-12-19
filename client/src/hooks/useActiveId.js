import { useEffect, useState } from 'react';

/* Which of these blocks is on the screen now? Gives its id.

   ids  ids of the blocks, from top to bottom
   top  a block is active when it is higher on the screen than this number of pixels */
export function useActiveId(ids, top) {
    const [activeId, setActiveId] = useState(ids[0]);

    useEffect(() => {
        function findActiveBlock() {
            const passed = ids.filter((id) => document.getElementById(id).getBoundingClientRect().top < top);
            setActiveId(passed.at(-1) || ids[0]);
        }

        findActiveBlock();
        window.addEventListener('scroll', findActiveBlock, { passive: true });
        return () => window.removeEventListener('scroll', findActiveBlock);
    }, []);

    return activeId;
}
