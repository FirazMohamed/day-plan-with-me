document.addEventListener('DOMContentLoaded', function () {
    const planBtn = document.getElementById('planBtn');

    planBtn.addEventListener('click', function () {
        const placeId = planBtn.dataset.placeId;
        const isAdded = planBtn.dataset.added === '1';
        const action = isAdded ? 'remove' : 'add';

        fetch('update_plan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'place_id=' + encodeURIComponent(placeId) + '&action=' + action
        })
        .then(function (response) { return response.json(); })
        .then(function (result) {
            if (!result.success) return;

            if (action === 'add') {
                planBtn.textContent = 'Added to My Day Plan';
                planBtn.classList.add('added');
                planBtn.dataset.added = '1';
            } else {
                planBtn.textContent = 'Add to My Day Plan';
                planBtn.classList.remove('added');
                planBtn.dataset.added = '0';
            }
        });
    });
});