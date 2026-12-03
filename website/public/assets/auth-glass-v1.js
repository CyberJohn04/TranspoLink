(() => {
    'use strict';
    document.querySelectorAll('[data-password-target]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordTarget);
            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(reveal));
            const suffix = input.name === 'password_confirmation' ? 'confirm password' : 'password';
            button.setAttribute('aria-label', `${reveal ? 'Hide' : 'Show'} ${suffix}`);
        });
    });
    const form = document.getElementById('auth-form');
    const submit = form.querySelector('[type="submit"]');
    const label = submit.querySelector('[data-button-label]');
    const originalLabel = label.textContent;
   form.addEventListener('submit', () => {
    form.setAttribute('aria-busy', 'true');
});
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        label.textContent = originalLabel;
        form.removeAttribute('aria-busy');
    });
})();
