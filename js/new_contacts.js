function showContactMessage(messageBox, lines, isSuccess) {
    if (!messageBox) return;
    if (!lines || lines.length === 0) {
        messageBox.innerHTML = '';
        messageBox.className = '';
        messageBox.hidden = true;
        return;
    }

    messageBox.innerHTML = '';
    messageBox.className = isSuccess ? 'success' : 'error';
    messageBox.hidden = false;

    lines.forEach((line) => {
        const p = document.createElement('p');
        p.textContent = line;
        messageBox.appendChild(p);
    });
}

async function initNewContactForm() {
    const assignedSelect = document.getElementById('assigned_to');
    const messageBox = document.getElementById('message');
    if (!assignedSelect) return;

    showContactMessage(messageBox, [], true);

    try {
        const response = await fetch('api/get_users_for_dropdown.php');
        const data = await response.json();

        if (!response.ok || !Array.isArray(data)) {
            const errors = Array.isArray(data.errors) ? data.errors : ['Could not load users.'];
            showContactMessage(messageBox, errors, false);
            return;
        }

        assignedSelect.innerHTML = '';
        data.forEach((user) => {
            const option = document.createElement('option');
            option.value = user.id;
            option.textContent = user.firstname + ' ' + user.lastname;
            assignedSelect.appendChild(option);
        });
    } catch (err) {
        showContactMessage(messageBox, ['Could not load users.'], false);
    }
}

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!form.matches('#contact-form')) return;

    event.preventDefault();
    const messageBox = document.getElementById('message');
    showContactMessage(messageBox, [], true);

    try {
        const response = await fetch('api/add_contact.php', {
            method: 'POST',
            body: new FormData(form),
        });
        const result = await response.json();

        if (result.success) {
            showContactMessage(messageBox, [result.message], true);
            form.reset();
        } else {
            showContactMessage(messageBox, result.errors || ['Something went wrong.'], false);
        }
    } catch (err) {
        showContactMessage(messageBox, ['Could not reach the server. Please try again.'], false);
    }
});

initNewContactForm();


initNewContactForm();