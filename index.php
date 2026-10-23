<?php
require 'config/db.php';
require 'classes/PlaceRepository.php';
require 'classes/CategoryRepository.php';

$placeRepo = new PlaceRepository($pdo);
$categoryRepo = new CategoryRepository($pdo);

$places = $placeRepo->getAll();
$categories = $categoryRepo->getAll();

require 'includes/header.php';
?>

<div id="wizardOverlay" class="wizard-overlay" style="display:none;">
    <div class="wizard-box">
        <div id="wizardStep1" class="wizard-step">
            <h2>Welcome to Day Plan With Me</h2>
            <p>Let's find places around Negombo that match what you enjoy.</p>
            <button id="wizardStartBtn" class="wizard-btn">Get Started</button>
            <a href="#" id="wizardSkip1" class="wizard-skip">Skip</a>
        </div>

        <div id="wizardStep2" class="wizard-step" style="display:none;">
            <h2>What are you interested in?</h2>
            <div class="wizard-categories">
                <?php foreach ($categories as $cat): ?>
                    <label class="filter-checkbox">
                        <input type="checkbox" class="wizard-category" value="<?php echo $cat['category_id']; ?>">
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <button id="wizardShowBtn" class="wizard-btn">Show My Places</button>
            <a href="#" id="wizardSkip2" class="wizard-skip">Skip</a>
        </div>
    </div>
</div>

<main class="container">
    <h1>Discover Negombo in a Day</h1>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search places by name..." autocomplete="off">
        <div id="searchResults" class="search-results"></div>
    </div>

    <div class="filter-bar">
        <strong>Filter by category:</strong>
        <?php foreach ($categories as $cat): ?>
            <label class="filter-checkbox">
                <input type="checkbox" class="category-filter" value="<?php echo $cat['category_id']; ?>">
                <?php echo htmlspecialchars($cat['category_name']); ?>
            </label>
        <?php endforeach; ?>
    </div>

    <div class="view-toggle">
        <button id="listViewBtn" class="toggle-btn active">List View</button>
        <button id="mapViewBtn" class="toggle-btn">Map View</button>
    </div>

    <p class="result-count" id="resultCount"><?php echo count($places); ?> places found</p>

    <div class="place-list" id="placeList">
        <?php if (empty($places)): ?>
            <p class="no-results">No places found.</p>
        <?php else: ?>
            <?php foreach ($places as $place): ?>
                <div class="place-card">
                    <a href="place.php?id=<?php echo $place['place_id']; ?>" class="place-card-link">
                        <img src="assets/images/place-<?php echo $place['place_id']; ?>.jpg"
                        alt="<?php echo htmlspecialchars($place['name']); ?>"
                        class="place-photo" loading="lazy" onerror="this.style.display='none'">
                        <h3><?php echo htmlspecialchars($place['name']); ?></h3>
                        <p class="category"><?php echo htmlspecialchars($place['category_name']); ?></p>
                        <p class="distance"><?php echo htmlspecialchars($place['distance_km']); ?> km away</p>
                    </a>
                    <label class="plan-checkbox">
                        <input type="checkbox" class="itinerary-checkbox" data-place-id="<?php echo $place['place_id']; ?>">
                        Add to plan
                    </label>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="mapView" style="display:none;">
        <div id="map"></div>
    </div>

</main>

<script src="assets/js/main.js"></script>
<script src="assets/js/wizard.js"></script>
<script src="assets/js/search.js"></script>

<?php require 'includes/footer.php'; ?>