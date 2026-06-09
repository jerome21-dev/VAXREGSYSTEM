function togglePassword1() {
    const passwordField = document.getElementById('newPassword');
    const toggleBtn = document.getElementById('togglePassword1');
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleBtn.textContent = '🙈';
    } else {
        passwordField.type = 'password';
        toggleBtn.textContent = '👁️';
    }
}

function togglePassword2() {
    const confirmField = document.getElementById('confirmPassword');
    const toggleBtn = document.getElementById('togglePassword2');
    if (confirmField.type === 'password') {
        confirmField.type = 'text';
        toggleBtn.textContent = '🙈';
    } else {
        confirmField.type = 'password';
        toggleBtn.textContent = '👁️';
    }
}

document.getElementById('resetForm').addEventListener('submit', function(e) {
    const password = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    if (password !== confirmPassword) {
        e.preventDefault();
        Swal.fire('Error', 'Passwords do not match!', 'error');
    } else if (password.length < 6) {
        e.preventDefault();
        Swal.fire('Error', 'Password must be at least 6 characters.', 'error');
    }
});

