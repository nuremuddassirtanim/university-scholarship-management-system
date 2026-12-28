const form = document.getElementById('login-form');
const studentTab = document.getElementById('type-student');
const employeeTab = document.getElementById('type-employee');
const loginId = document.getElementById('login_id');
const loginIdLabel = document.getElementById('login-id-label');
const loginIdHint = document.getElementById('login-id-hint');
const password = document.getElementById('password');
const errorBox = document.getElementById('form-error');

// Students log in with an AIUB ID(XX-XXXXX-X), employees with a username.
function showSelectedType() {
    loginIdLabel.textContent = studentTab.checked ? 'AIUB student ID' : 'Username';
    loginIdHint.hidden = !studentTab.checked;
}

function changeType() {
    showSelectedType();
    loginId.value = '';
    password.value = '';
    errorBox.textContent = '';
}

studentTab.addEventListener('change', changeType);
employeeTab.addEventListener('change', changeType);
showSelectedType();

// Check the fields in the browser before the form goes to the server.
form.addEventListener('submit', function (event) {
    const id = loginId.value.trim();
    let message = '';
    let field = null;

    if (id === '') {
        message = studentTab.checked ? 'Enter your AIUB student ID.' : 'Enter your username.';
        field = loginId;
    } else if (studentTab.checked && !/^\d{2}-\d{5}-\d$/.test(id)) {
        message = 'Student ID must look like 22-12345-1.';
        field = loginId;
    } else if (password.value === '') {
        message = 'Enter your password.';
        field = password;
    }

    if (field !== null) {
        event.preventDefault(); // stop the form from being sent
        errorBox.textContent = message;
        field.focus();
    }
});
