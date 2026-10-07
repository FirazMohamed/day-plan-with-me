document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');

    searchInput.addEventListener('input', function () {
        const term = searchInput.value.trim();

        if (term.length < 2) {
            searchResults.innerHTML = '';
            searchResults.style.display = 'none';
            return;
        }

        fetch('search_places.php?q=' + encodeURIComponent(term))
            .then(function (response) { return response.json(); })
            .then(function (results) { renderSuggestions(results); });
    });

    function renderSuggestions(results) {
        if (results.length === 0) {
            searchResults.innerHTML = '<p class="no-suggestions">No matches found.</p>';
            searchResults.style.display = 'block';
            return;
        }

        let html = '';
        results.forEach(function (place) {
            html += '<a href="place.php?id=' + place.place_id + '" class="suggestion-item">';
            html += escapeHtml(place.name) + ' <span>(' + escapeHtml(place.category_name) + ')</span>';
            html += '</a>';
        });
        searchResults.innerHTML = html;
        searchResults.style.display = 'block';
    }

    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});