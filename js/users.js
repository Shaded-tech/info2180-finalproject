function initNewUserForm() {
    const form = document.getElementById('new-user-form');
    const messageBox = document.getElementById('message');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault(); // stop the browser from reloading the page
        messageBox.textContent = '';

        try {
            const res = await fetch('api/add_users.php', {
                method: 'POST',
                body: new FormData(form),
            });
            const data = await res.json();

            if (data.success) {
                messageBox.textContent = data.message;
                messageBox.style.color = 'green';
                form.reset();
            } else {
                messageBox.style.color = 'red';
                messageBox.textContent = data.errors.join(' ');
            }
        } catch (err) {
            messageBox.style.color = 'red';
            messageBox.textContent = 'Something went wrong. Please try again.';
        }
    });
}

initNewUserForm();