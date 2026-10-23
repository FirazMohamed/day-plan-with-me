document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.category-filter');
    const placeList = document.getElementById('placeList');
    const resultCount = document.getElementById('resultCount');
    const listViewBtn = document.getElementById('listViewBtn');
    const mapViewBtn = document.getElementById('mapViewBtn');
    const placeListDiv = document.getElementById('placeList');
    const mapViewDiv = document.getElementById('mapView');

    let map = null;
    let markersLayer = null;

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updatePlaces);
    });

    listViewBtn.addEventListener('click', function () {
        placeListDiv.style.display = 'grid';
        mapViewDiv.style.display = 'none';
        listViewBtn.classList.add('active');
        mapViewBtn.classList.remove('active');
    });

    mapViewBtn.addEventListener('click', function () {
        placeListDiv.style.display = 'none';
        mapViewDiv.style.display = 'block';
        mapViewBtn.classList.add('active');
        listViewBtn.classList.remove('active');

        if (map === null) {
            initMap();
        }

        map.invalidateSize();
        loadMarkers();
    });

    function updatePlaces() {
        const query = getQuery();

        fetch('get_places.php' + query)
            .then(function (response) { return response.json(); })
            .then(function (places) {
                renderList(places);
                if (map !== null) {
                    renderMarkers(places);
                }
            });
    }

    function getQuery() {
        const selected = [];
        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) selected.push(checkbox.value);
        });
        return selected.length > 0 ? '?categories=' + selected.join(',') : '';
    }

    function loadMarkers() {
        fetch('get_places.php' + getQuery())
            .then(function (response) { return response.json(); })
            .then(function (places) { renderMarkers(places); });
    }

    function renderList(places) {
        resultCount.textContent = places.length + ' places found';

        if (places.length === 0) {
            placeList.innerHTML = '<p class="no-results">No places found.</p>';
            return;
        }

        let html = '';
            places.forEach(function (place) {
            html += '<div class="place-card">';
            html += '<a href="place.php?id=' + place.place_id + '" class="place-card-link">';
            
            html += '<img src="assets/images/place-' + place.place_id + '.jpg" alt="' + escapeHtml(place.name) + '" class="place-photo" loading="lazy" onerror="this.style.display=\'none\'">';
            
            html += '<h3>' + escapeHtml(place.name) + '</h3>';
            html += '<p class="category">' + escapeHtml(place.category_name) + '</p>';
            html += '<p class="distance">' + escapeHtml(place.distance_km) + ' km away</p>';
            html += '</a>';
            html += '<label class="plan-checkbox"><input type="checkbox" class="itinerary-checkbox" data-place-id="' + place.place_id + '"> Add to plan</label>';
            html += '</div>';
        });
        placeList.innerHTML = html;
    }

    function initMap() {
        map = L.map('map').setView([7.2202, 79.8522], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        markersLayer = L.layerGroup().addTo(map);
    }

    function renderMarkers(places) {
        markersLayer.clearLayers();

        places.forEach(function (place) {
            const marker = L.marker([place.latitude, place.longitude]);

            const popupHtml =
                '<strong>' + escapeHtml(place.name) + '</strong><br>' +
                escapeHtml(place.category_name) + '<br>' +
                escapeHtml(place.distance_km) + ' km away<br>' +
                '<label><input type="checkbox" class="itinerary-checkbox" data-place-id="' + place.place_id + '"> Add to plan</label>';

            marker.bindPopup(popupHtml);
            markersLayer.addLayer(marker);
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML.replace(/"/g, '&quot;');
    }
});