document.addEventListener('change', function (e) {
    if (!e.target.classList.contains('itinerary-checkbox')) {
        return;
    }

    const checkbox = e.target;
    const action = checkbox.checked ? 'add' : 'remove';

    fetch('update_plan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'place_id=' + encodeURIComponent(checkbox.dataset.placeId) + '&action=' + action
    })
    .then(function (response) { return response.json(); })
    .then(function (result) {
        if (!result.success) {
            if (result.reason === 'limit_reached') {
                alert('Your day plan is full (maximum 8 places). Remove one before adding another.');
            }
            checkbox.checked = !checkbox.checked;
            return;
        }
        document.getElementById('planBadge').textContent = result.count;
    });
});