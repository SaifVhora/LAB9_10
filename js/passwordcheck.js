// js/passwordcheck.js
// Real-time check: Password and Confirm Password must match

document.addEventListener('DOMContentLoaded', function () {
    const password        = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const feedback        = document.getElementById('password-match');
    const submitBtn       = document.getElementById('submit-btn');

    function checkMatch() {
        if (confirmPassword.value === '') {
            feedback.textContent = '';
            submitBtn.disabled = false;
            return;
        }
        if (password.value === confirmPassword.value) {
            feedback.textContent = '✔ Passwords match';
            feedback.style.color = 'green';
            submitBtn.disabled = false;
        } else {
            feedback.textContent = '✘ Passwords do not match';
            feedback.style.color = 'red';
            submitBtn.disabled = true;
        }
    }

    password.addEventListener('input', checkMatch);
    confirmPassword.addEventListener('input', checkMatch);
});
