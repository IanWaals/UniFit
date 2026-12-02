// js/password-toggle.js
// Adds a Show/Hide button to the password field. Without JavaScript the button stays hidden.

const passwordInput = document.getElementById('password');
const toggle = document.getElementById('password-toggle');

if (passwordInput && toggle) {
    toggle.hidden = false;

    toggle.addEventListener('click', () => {
        const show = passwordInput.type === 'password';
        passwordInput.type = show ? 'text' : 'password';
        toggle.textContent = show ? 'Hide' : 'Show';
        toggle.setAttribute('aria-pressed', String(show));
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        passwordInput.focus();
    });

    // Always send the field back as a password field, so the browser doesn't treat it as plain text.
    passwordInput.form?.addEventListener('submit', () => {
        passwordInput.type = 'password';
    });
}
