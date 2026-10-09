document.addEventListener('DOMContentLoaded', function () {
    const removeButtons = document.querySelectorAll('.remove-btn');
    const clearBtn = document.getElementById('clearPlanBtn');

    removeButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            fetch('update_plan.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'place_id=' + encodeURIComponent(btn.dataset.placeId) + '&action=remove'
            })
            .then(function (response) { return response.json(); })
            .then(function () { location.reload(); });
        });
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            if (!confirm('Remove all places from your day plan?')) {
                return;
            }
            fetch('clear_plan.php', { method: 'POST' })
                .then(function (response) { return response.json(); })
                .then(function () { location.reload(); });
        });
    }
});