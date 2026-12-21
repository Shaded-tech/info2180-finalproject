function showUserMessage(messageBox, text, type) {
    if (!messageBox) return;
    if (!text) {
        messageBox.textContent = '';
        messageBox.className = '';
        messageBox.hidden = true;
        return;
    }
    messageBox.textContent = text;
    messageBox.className = type;
    messageBox.hidden = false;
}

document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (!form.matches('#new-user-form')) return;

    e.preventDefault();
    const messageBox = document.getElementById('message');
    showUserMessage(messageBox, '', '');

    try {
        const res = await fetch('api/add_users.php', {
            method: 'POST',
            body: new FormData(form),
        });
        const data = await res.json();

        if (data.success) {
            showUserMessage(messageBox, data.message, 'success');
            form.reset();
        } else {
            const errors = Array.isArray(data.errors) ? data.errors.join(' ') : 'Could not add user.';
            showUserMessage(messageBox, errors, 'error');
        }
    } catch (err) {
        showUserMessage(messageBox, 'Something went wrong. Please try again.', 'error');
    }
});

async function initUsersList() {
    const table = document.getElementById('users-table');
    const messageBox = document.getElementById('message');
    if (!table) return;

    const tbody = table.querySelector('tbody');
    showUserMessage(messageBox, '', '');

    try {
        const res = await fetch('api/list_users.php');
        const data = await res.json();

        if (!data.success) {
            const errors = Array.isArray(data.errors) ? data.errors.join(' ') : 'Could not load users.';
            showUserMessage(messageBox, errors, 'error');
            return;
        }

        tbody.innerHTML = '';

        if (data.users.length === 0) {
            const row = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = 4;
            td.textContent = 'No users found.';
            row.appendChild(td);
            tbody.appendChild(row);
            return;
        }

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
                td.textContent = text;
                row.appendChild(td);
            });

            tbody.appendChild(row);
        });
    } catch (err) {
        showUserMessage(messageBox, 'Could not load users. Please try again.', 'error');
    }
}

initUsersList();
