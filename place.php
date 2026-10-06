<?php
session_start();
require 'config/db.php';
require 'classes/PlaceRepository.php';
require 'classes/ItineraryManager.php';

$placeId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$placeRepo = new PlaceRepository($pdo);
$place = $placeRepo->getById($placeId);

if ($place === null) {
    http_response_code(404);
    die('Place not found.');
}

$itineraryManager = new ItineraryManager($pdo);
$isAdded = $itineraryManager->isInPlan(session_id(), $placeId);

require 'includes/header.php';
?>

<main class="container">
    <a href="index.php" class="back-link">&larr; Back to all places</a>

    <h1><?php echo htmlspecialchars($place['name']); ?></h1>
    <p class="category-badge"><?php echo htmlspecialchars($place['category_name']); ?></p>

    <p><strong>Distance:</strong> <?php echo htmlspecialchars($place['distance_km']); ?> km from Negombo</p>
    <p><strong>Opening hours:</strong> <?php echo htmlspecialchars($place['opening_hours'] ?? 'Not specified'); ?></p>
    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($place['description'])); ?></p>

    <?php if (!empty($place['travel_tips'])): ?>
        <p><strong>Travel tips:</strong><br><?php echo nl2br(htmlspecialchars($place['travel_tips'])); ?></p>
    <?php endif; ?>

    <button id="planBtn"
            class="plan-btn <?php echo $isAdded ? 'added' : ''; ?>"
            data-place-id="<?php echo $placeId; ?>"
            data-added="<?php echo $isAdded ? '1' : '0'; ?>">
        <?php echo $isAdded ? 'Added to My Day Plan' : 'Add to My Day Plan'; ?>
    </button>
</main>

<script src="assets/js/place-detail.js"></script>
<?php require 'includes/footer.php'; ?>