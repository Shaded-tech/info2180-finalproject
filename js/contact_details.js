document.addEventListener('submit', async function (e) {

    const form = e.target;

    if (!form.matches('form[data-contact-form]')) {
        return;
    }

    e.preventDefault();

    const content = document.getElementById('content');
    const error = document.getElementById('contact-error');

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form)
        });

        if (!response.ok) {
            throw new Error(await response.text());
        }

        content.innerHTML = await response.text();

    } catch (err) {
        if (error) {
            error.textContent = err.message;
            error.hidden = false;
        }
    }
});