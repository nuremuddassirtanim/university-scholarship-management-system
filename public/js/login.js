const form = document.getElementById('login-form');
const studentTab = document.getElementById('type-student');
const employeeTab = document.getElementById('type-employee');
const loginId = document.getElementById('login_id');
const loginIdLabel = document.getElementById('login-id-label');
const password = document.getElementById('password');
const loginIdError = document.getElementById('login-id-error');
const passwordError = document.getElementById('password-error');
const formError = document.getElementById('form-error');

// Students log in with an AIUB ID(XX-XXXXX-X), employees with a username.
function showSelectedType() {
    loginIdLabel.textContent = studentTab.checked ? 'AIUB student ID' : 'Username';
    loginId.placeholder = studentTab.checked ? '22-12345-1' : 'farhana@aiub.edu';
}

function changeType() {
    showSelectedType();
    loginId.value = '';
    password.value = '';
    loginIdError.textContent = '';
    passwordError.textContent = '';
    formError.textContent = '';
}

studentTab.addEventListener('change', changeType);
employeeTab.addEventListener('change', changeType);
showSelectedType();

// Each check returns an error message, or '' if the value is fine.
function checkLoginId() {
    const id = loginId.value.trim();

    if (id === '') {
        return studentTab.checked ? 'Enter your AIUB student ID.' : 'Enter your username.';
    }
    if (studentTab.checked && !/^\d{2}-\d{5}-\d$/.test(id)) {
        return 'Student ID must look like 22-12345-1.';
    }
    if (employeeTab.checked && !/^[a-z0-9._-]+@aiub\.edu$/i.test(id)) {
        return 'Username must look like farhana@aiub.edu.';
    }
    return '';
}

function checkPassword() {
    const strong = /^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9\s]).{8,}$/;

    if (password.value === '') return 'Enter your password.';
    return strong.test(password.value) ? '' : 'Use 8 or more characters with an uppercase letter, a lowercase letter, a number and a special character.';
}

// Check both fields in the browser before the form goes to the server.
form.addEventListener('submit', function (event) {
    loginIdError.textContent = checkLoginId();
    passwordError.textContent = checkPassword();
    formError.textContent = '';

    if (loginIdError.textContent !== '') {
        event.preventDefault(); // stop the form from being sent
        loginId.focus();
    } else if (passwordError.textContent !== '') {
        event.preventDefault();
        password.focus();
    }
});

// Show the error as soon as the user leaves a box.
loginId.addEventListener('blur', function () {
    loginIdError.textContent = checkLoginId();
});

password.addEventListener('blur', function () {
    passwordError.textContent = checkPassword();
});

// Once an error is showing, update it while the user fixes the field.
loginId.addEventListener('input', function () {
    if (loginIdError.textContent !== '') loginIdError.textContent = checkLoginId();
});

password.addEventListener('input', function () {
    if (passwordError.textContent !== '') passwordError.textContent = checkPassword();
});
