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

async function initUsersList() {
    const table = document.getElementById('users-table');
    const messageBox = document.getElementById('message');
    if (!table) return;

    const tbody = table.querySelector('tbody');

    try {
        const res = await fetch('api/list_users.php');
        const data = await res.json();

        if (!data.success) {
            messageBox.style.color = 'red';
            messageBox.textContent = data.errors.join(' ');
            return;
        }

        tbody.innerHTML = ''; // clear old rows

        data.users.forEach((user) => {
            const row = document.createElement('tr');
            const cells = [
                user.firstname + ' ' + user.lastname,
                user.email,
                user.role,
                user.created_at,
            ];

            cells.forEach((text) => {
                const td = document.createElement('td');
                td.textContent = text;   // plain text, so stored data can't run as HTML
                row.appendChild(td);
            });

            tbody.appendChild(row);
        });
    } catch (err) {
        console.error(err);
        messageBox.style.color = 'red';
        messageBox.textContent = 'Could not load users. Please try again.';
    }
}

initUsersList();