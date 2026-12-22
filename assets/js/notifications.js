document.addEventListener('click', function (event) {
    const link = event.target.closest('[data-notification-id]');
    if (!link) return;
    event.preventDefault();

    const dropdown = link.closest('[data-notification-read-url]');
    const endpoint = dropdown ? dropdown.getAttribute('data-notification-read-url') : '';
    const targetUrl = link.getAttribute('href');
    if (!endpoint) return;

    fetch(endpoint, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'notificacion_id=' + encodeURIComponent(link.getAttribute('data-notification-id'))
    })
        .then(function (response) { return response.json(); })
        .then(function (data) {
            if (!data.success) return;
            const counter = document.querySelector('#alertsDropdown .badge-counter');
            if (counter) {
                const currentCount = parseInt(counter.textContent, 10);
                if (currentCount > 1) counter.textContent = currentCount - 1;
                else counter.remove();
            }
            if (targetUrl && targetUrl !== '#') window.location.href = targetUrl;
        })
        .catch(function () {
            if (targetUrl && targetUrl !== '#') window.location.href = targetUrl;
        });
});
