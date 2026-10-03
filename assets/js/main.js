document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.category-filter');
    const placeList = document.getElementById('placeList');
    const resultCount = document.getElementById('resultCount');

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updatePlaceList);
    });

    function updatePlaceList() {
        const selected = [];
        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) {
                selected.push(checkbox.value);
            }
        });

        const query = selected.length > 0 ? '?categories=' + selected.join(',') : '';

        fetch('get_places.php' + query)
            .then(function (response) { return response.json(); })
            .then(function (places) { renderPlaces(places); });
    }

    function renderPlaces(places) {
        resultCount.textContent = places.length + ' places found';

        if (places.length === 0) {
            placeList.innerHTML = '<p class="no-results">No places found.</p>';
            return;
        }

        let html = '';
        places.forEach(function (place) {
            html += '<div class="place-card">';
            html += '<h3>' + escapeHtml(place.name) + '</h3>';
            html += '<p class="category">' + escapeHtml(place.category_name) + '</p>';
            html += '<p class="distance">' + escapeHtml(place.distance_km) + ' km away</p>';
            html += '</div>';
        });
        placeList.innerHTML = html;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});