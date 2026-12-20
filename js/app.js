const content = document.getElementById('content');

function loadPage(url) {
    fetch(url)
        .then(res => {
            if (!res.ok) throw new Error();
            return res.text();
        })
        .then(html => {
            content.innerHTML = html;
        })
        .catch(() => {
            content.innerHTML =
                '<p class="error">Unable to load this page.</p>';
        });
}

document.addEventListener('click', function (e) {
    const link = e.target.closest('a.load');

    if (link) {
        e.preventDefault();
        loadPage(link.getAttribute('href'));
    }
});

// Handle contact actions without reloading the website
document.addEventListener('submit', async function (e) {

    const form = e.target;

    if (!form.matches('form[data-contact-form]')) {
        return;
    }

    e.preventDefault();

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

loadPage('dashboard.php');