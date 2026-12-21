const form = document.getElementById('contact-form');
const messageBox = document.getElementById('message');
const assignedSelect = document.getElementById('assigned_to');

// Fill the "Assigned To" dropdown
async function loadUsers() {
  try {
    const response = await fetch('api/get_users_for_dropdown.php');
    const users = await response.json();

    assignedSelect.innerHTML = '';
    users.forEach(user => {
      const option = document.createElement('option');
      option.value = user.id;
      option.textContent = user.firstname + ' ' + user.lastname;
      assignedSelect.appendChild(option);
    });
  } catch (err) {
    messageBox.textContent = 'Could not load users.';
  }
}

loadUsers();
// Show a message (success or errors) without reloading
function showMessage(lines, isSuccess) {
  messageBox.innerHTML = '';
  messageBox.style.color = isSuccess ? 'green' : 'red';

  lines.forEach(line => {
    const p = document.createElement('p');
    p.textContent = line;   // textContent keeps injected HTML from running
    messageBox.appendChild(p);
  });
}

form.addEventListener('submit', async function (event) {
  event.preventDefault();   // stop the page from reloading

  const formData = new FormData(form);

  try {
    const response = await fetch('api/add_contact.php', {
      method: 'POST',
      body: formData
    });
    const result = await response.json();

    if (result.success) {
      showMessage([result.message], true);
      form.reset();
    } else {
      showMessage(result.errors || ['Something went wrong.'], false);
    }
  } catch (err) {
    showMessage(['Could not reach the server. Please try again.'], false);
  }
});