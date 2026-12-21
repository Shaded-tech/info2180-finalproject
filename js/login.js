document.getElementById('login-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const message = document.getElementById('message');

    fetch('api/login.php', { method: 'POST', body: new FormData(this) })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'home.php';
            } else {
                message.innerHTML = '<p class="error"></p>';
                message.firstChild.textContent = data.message;
            }
        })
        .catch(() => {
            message.innerHTML = '<p class="error">Something went wrong. Try again.</p>';
        });
});
