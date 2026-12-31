/* The application of a new teacher: resources/views/site/teacher-application.blade.php. Sent without leaving the page,
   so the chosen files stay when something is wrong. The server checks everything again */
(() => {
    const form = document.getElementById('teacher-form');
    const button = form.querySelector('button[type=submit]');
    const progress = form.querySelector('.progress');
    const problem = form.querySelector('[data-problem]');
    const video = document.getElementById('file_video');
    const MB = 1024 * 1024;
    const MOST_SECONDS = 40; // "30 seconds", but nobody stops exactly there
    let sentVideo = null; // the file the server already has

    const show = (element, isShown) => element && (element.hidden = !isShown);
    const place = (field) => form.querySelector(`[data-error="${CSS.escape(field)}"]`);
    const inputOf = (field) => place(field)?.parentElement.querySelector('input, select, textarea');

    function setError(field, text = '') {
        if (!place(field)) return false;
        place(field).textContent = text;
        inputOf(field)?.classList.toggle('is-invalid', Boolean(text));
        return true;
    }

    function showErrors(errors) {
        const other = [];
        for (const [field, texts] of Object.entries(errors)) {
            if (!setError(field, [texts].flat()[0])) other.push([texts].flat()[0]);
        }
        problem.textContent = other[0] || 'Please check the fields marked in red.';
        show(problem, true);
        const first = form.querySelector('.is-invalid');
        first?.scrollIntoView({ block: 'center', behavior: 'smooth' });
        first?.focus({ preventScroll: true });
    }

    // NID or passport, utility bill or bank statement
    function arrange() {
        const idType = form.elements.id_type.value;
        for (const element of form.querySelectorAll('[data-for]')) show(element, element.dataset.for === idType);
        const proof = form.elements.address_type?.value;
        for (const element of form.querySelectorAll('[data-proof]')) show(element, element.dataset.proof === proof);
    }

    // The camera of a phone makes pictures of 5 to 12 MB
    async function shrink(file) {
        if (!file.type.startsWith('image/') || file.size < 1.5 * MB) return file;
        try {
            const picture = await createImageBitmap(file, { imageOrientation: 'from-image' });
            const scale = Math.min(1, 2200 / Math.max(picture.width, picture.height));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(picture.width * scale);
            canvas.height = Math.round(picture.height * scale);
            const context = canvas.getContext('2d');
            context.fillStyle = '#fff';
            context.fillRect(0, 0, canvas.width, canvas.height);
            context.drawImage(picture, 0, 0, canvas.width, canvas.height);
            const small = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.88));
            return small && small.size < file.size ? new File([small], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }) : file;
        } catch {
            return file;
        }
    }

    // null when this browser cannot read the video. The team sees it anyway
    function secondsOf(file) {
        return new Promise((resolve) => {
            const player = document.createElement('video');
            const end = (seconds) => {
                URL.revokeObjectURL(player.src);
                resolve(Number.isFinite(seconds) ? seconds : null);
            };
            player.preload = 'metadata';
            player.onloadedmetadata = () => end(player.duration);
            player.onerror = () => end(NaN);
            setTimeout(() => end(NaN), 5000);
            player.src = URL.createObjectURL(file);
        });
    }

    async function videoProblem(file) {
        const most = Number(form.dataset.mostVideoMb);
        if (file.size > most * MB) return `This video is ${Math.ceil(file.size / MB)} MB. At most ${most} MB: please record it in a lower quality (720p).`;
        const seconds = await secondsOf(file);
        return seconds > MOST_SECONDS ? `This video is ${Math.round(seconds)} seconds long. Please make one of about 30 seconds.` : '';
    }

    function send(address, data, text) {
        return new Promise((resolve, reject) => {
            const request = new XMLHttpRequest();
            request.open('POST', address);
            request.setRequestHeader('Accept', 'application/json');
            request.setRequestHeader('X-CSRF-TOKEN', form.elements._token.value);
            request.upload.onprogress = ({ loaded, total }) => {
                const percent = Math.round((loaded / total) * 100);
                progress.firstElementChild.style.width = `${percent}%`;
                button.textContent = percent < 100 ? `${text} ${percent}%` : 'Please wait…';
            };
            request.onerror = () => reject(new Error('No connection. Please try again.'));
            request.onload = () => {
                let answer = {};
                try { answer = JSON.parse(request.responseText); } catch { /* not from our code */ }
                if (request.status < 300 && answer.ok) return resolve();
                if (request.status === 422 && answer.errors) return reject(Object.assign(new Error(), { errors: answer.errors }));
                reject(new Error({
                    401: 'Please sign in again.', 403: 'This form is closed now. Please open the page again.',
                    413: 'The files are too big together. Please choose smaller ones.', 419: 'The page was open for too long. Please open it again.',
                }[request.status] || 'Something went wrong. Please try again.'));
            };
            request.send(data);
        });
    }

    video?.addEventListener('change', async () => {
        const file = video.files[0];
        const text = file ? await videoProblem(file) : '';
        if (file === video.files[0]) setError('video', text);
    });
    form.addEventListener('change', (event) => {
        arrange();
        const field = event.target.parentElement.querySelector('[data-error]')?.dataset.error;
        if (field && field !== 'video') setError(field);
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        for (const element of form.querySelectorAll('[data-error]')) setError(element.dataset.error);
        show(problem, false);
        button.disabled = true;
        button.textContent = 'Please wait…';
        try {
            const data = new FormData(form);
            const errors = {};
            for (const input of form.querySelectorAll('input[type=file][name]')) {
                data.delete(input.name);
                if (!input.files[0] || input.closest('[hidden]')) continue;
                const file = await shrink(input.files[0]);
                if (file.size > form.dataset.mostMb * MB) errors[input.closest('[data-file]').querySelector('[data-error]').dataset.error] = `At most ${form.dataset.mostMb} MB.`;
                data.append(input.name, file, file.name);
            }
            const film = video?.files[0];
            const text = film ? await videoProblem(film) : '';
            if (text) errors.video = text;
            if (Object.keys(errors).length) throw Object.assign(new Error(), { errors });

            show(progress, true);
            if (film && film !== sentVideo) {
                const videoData = new FormData();
                videoData.append('video', film, film.name);
                await send(form.dataset.videoAddress, videoData, 'Sending the video…');
                sentVideo = film;
            }
            await send(form.action, data, 'Sending…');
            location.reload();
        } catch (error) {
            if (error.errors) showErrors(error.errors);
            else {
                problem.textContent = error.message;
                show(problem, true);
            }
            show(progress, false);
            button.disabled = false;
            button.textContent = 'Send for review';
        }
    });

    arrange();
})();
