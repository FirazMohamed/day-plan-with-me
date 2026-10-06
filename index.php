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

<main class="container">
    <h1>Discover Negombo in a Day</h1>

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
                <a href="place.php?id=<?php echo $place['place_id']; ?>" class="place-card-link">
                    <div class="place-card">
                        <h3><?php echo htmlspecialchars($place['name']); ?></h3>
                        <p class="category"><?php echo htmlspecialchars($place['category_name']); ?></p>
                        <p class="distance"><?php echo htmlspecialchars($place['distance_km']); ?> km away</p>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="mapView" style="display:none;">
        <div id="map"></div>
    </div>

</main>

<script src="assets/js/main.js"></script>
<?php require 'includes/footer.php'; ?>