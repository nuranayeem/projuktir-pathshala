/* The messages of the website: the list on the left, the chosen one with its answers on the right
   resources/views/site/website/messages.blade.php */
(() => {
    const find = (name, place = document) => place.querySelector(`[data-${name}]`);
    const bangla = document.querySelector('[data-site-language]').dataset.siteLanguage === 'bn';
    let isChanged = false; // something is written that is not saved
    let isSending = false;

    /* Too many or too big: said before the upload, so nothing that was written is lost */
    const checkFiles = (form) => {
        const kept = [...form.querySelectorAll('[name="keep[]"]:checked')].map((input) => Number(input.dataset.size));
        const sizes = [...kept, ...[...form.querySelector('[type="file"]').files].map(({ size }) => size)];
        const total = sizes.reduce((sum, size) => sum + size, 0);
        const isTooMuch = sizes.length > Number(form.dataset.mostFiles) || total > Number(form.dataset.mostSize);
        find('file-problem', form).textContent = isTooMuch ? form.dataset.tooMuch : '';
        return !isTooMuch;
    };

    const mayLeave = () =>
        !isChanged ||
        confirm(bangla ? 'উত্তরটি সেভ করা হয়নি। তবু অন্য মেসেজে যাবেন?' : 'Your reply is not saved. Leave it anyway?');

    /* Another message: only this part of the page is new, and the list stays where it was scrolled to */
    async function open(address) {
        const place = find('list').scrollTop;
        find('open').classList.add('is-loading');
        try {
            const response = await fetch(address);
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const messages = find('messages', page);
            if (!response.ok || !find('open', messages)) throw new Error('Not the page of a message');
            find('messages').replaceWith(messages);
            history.pushState(null, '', address);
        } catch {
            location.assign(address); // the browser shows what is wrong
            return;
        }
        isChanged = false;
        find('list').scrollTop = place;
        find('open').scrollTop = 0;
        if (getComputedStyle(find('list')).display === 'none') find('open').scrollIntoView();

        // One less to read. The number in the menu is outside of this part
        const count = document.querySelector('.sidebar-menu [data-unread]');
        if (count) {
            const left = Number(find('messages').dataset.unreadAll ?? count.dataset.unread);
            count.textContent = left > 99 ? '99+' : left;
            count.hidden = left === 0;
        }
    }

    document.addEventListener('click', (event) => {
        const link = event.target.closest('.site-mail');
        if (link && !event.ctrlKey && !event.metaKey && !event.shiftKey && !isSending) {
            event.preventDefault();
            if (mayLeave()) open(link.href);
        }

        // An empty or old time only matters for "Schedule": the browser would stop the other buttons too
        const button = event.target.closest('[data-answer] [name="action"]');
        if (button) {
            const time = button.form.elements.send_at;
            time.required = button.value === 'schedule';
            time.disabled = !time.required;
            setTimeout(() => (time.disabled = false));
        }
    });

    document.addEventListener('input', (event) => {
        if (event.target.closest('[data-answer]')) isChanged = true;
    });
    document.addEventListener('change', (event) => {
        const form = event.target.closest('[data-answer]');
        if (form) checkFiles(form);
    });
    // Enter in a field saves nothing and sends nothing
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && event.target.matches('[data-answer] input')) event.preventDefault();
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (form.dataset.ask && !confirm(form.dataset.ask)) return event.preventDefault();
        if (!form.matches('[data-answer]')) return;
        if (isSending || !checkFiles(form)) return event.preventDefault();
        isSending = true;
        isChanged = false;
        form.classList.add('is-sending');
    });
    window.addEventListener('beforeunload', (event) => {
        if (isChanged) event.preventDefault();
    });
    window.addEventListener('popstate', () => location.reload());
    // Back from the next page
    window.addEventListener('pageshow', () => {
        isSending = false;
        find('answer')?.classList.remove('is-sending');
    });

    find('list')?.querySelector('.is-open')?.scrollIntoView({ block: 'nearest' });
})();
