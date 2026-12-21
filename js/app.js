const content = document.getElementById('content');

function loadPage(url) {
    fetch(url)
        .then(res => {
            if (!res.ok) throw new Error();
            return res.text();
        })
        .then(html => {
            content.innerHTML = html;
            if (typeof initUsersList === 'function') {
                initUsersList();
            }
        })
        .catch(() => {
            content.innerHTML = '<p class="error">Unable to load this page.</p>';
        });
}

document.addEventListener('click', function (e) {
    const link = e.target.closest('a.load');
    if (link) {
        e.preventDefault();
        loadPage(link.getAttribute('href'));
    }
});

loadPage('dashboard.php');
