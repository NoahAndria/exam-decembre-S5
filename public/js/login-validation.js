function verifyIfMail(input) {
    const valid = input.value !== '' && !input.validity.typeMismatch;
    input.setCustomValidity(valid ? '' : 'Enter a valid email address.');
    return valid;
}

function verifyPassword(input) {
    const valid = input.value.length > 0;
    input.setCustomValidity(valid ? '' : 'Enter your password.');
    return valid;
}

const loginForm = document.getElementById('login-form');
const mailInput = loginForm.elements.email;
const passwordInput = loginForm.elements.password;

loginForm.noValidate = true;
mailInput.addEventListener('input', () => verifyIfMail(mailInput));
passwordInput.addEventListener('input', () => verifyPassword(passwordInput));
loginForm.addEventListener('submit', (event) => {
    const validMail = verifyIfMail(mailInput);
    const validPassword = verifyPassword(passwordInput);
    if (!validMail || !validPassword) {
        event.preventDefault();
        loginForm.reportValidity();
    }
});
