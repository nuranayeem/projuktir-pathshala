/* The pages to sign in: show a password, how strong a new one is, and no second click on the button */
document.querySelectorAll('[data-show-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = button.parentElement.querySelector('input');
        const isShown = input.type === 'text';
        input.type = isShown ? 'password' : 'text';
        button.firstElementChild.className = isShown ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
    });
});

document.querySelectorAll('[data-strength]').forEach((meter) => {
    const input = document.getElementById(meter.dataset.for);
    const names = JSON.parse(meter.dataset.strength);
    input.addEventListener('input', () => {
        const { value } = input;
        let level = 0;
        if (value) {
            const tests = [value.length >= 8, /[a-z]/.test(value) && /[A-Z]/.test(value), /\d/.test(value), /[^\w\s]/.test(value)];
            level = Math.max(1, value.length < 8 ? 1 : tests.filter(Boolean).length);
        }
        meter.className = `password-strength level-${level}`;
        meter.querySelector('span').textContent = names[level - 1] ?? '';
    });
});

// The form is sent first: a button that is off would not stop it. After "back" the button works again
document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
        setTimeout(() => form.querySelectorAll('[type="submit"]').forEach((button) => (button.disabled = true)));
    });
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('[type="submit"]').forEach((button) => (button.disabled = false));
});
