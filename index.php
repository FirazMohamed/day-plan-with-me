<?php
require 'config/db.php';
require 'classes/PlaceRepository.php';

$placeRepo = new PlaceRepository($pdo);
$places = $placeRepo->getAll();

require 'includes/header.php';
?>

<main class="container">
    <h1>Discover Negombo in a Day</h1>
    <p class="result-count"><?php echo count($places); ?> places found</p>

    <?php if (empty($places)): ?>
        <p class="no-results">No places found.</p>
    <?php else: ?>
        <div class="place-list">
            <?php foreach ($places as $place): ?>
                <div class="place-card">
                    <h3><?php echo htmlspecialchars($place['name']); ?></h3>
                    <p class="category"><?php echo htmlspecialchars($place['category_name']); ?></p>
                    <p class="distance"><?php echo htmlspecialchars($place['distance_km']); ?> km away</p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require 'includes/footer.php'; ?>