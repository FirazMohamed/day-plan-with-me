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
    <img src="assets/images/place-<?php echo $place['place_id']; ?>.jpg"
     alt="<?php echo htmlspecialchars($place['name']); ?>"
     class="detail-photo" onerror="this.style.display='none'">

    <p><strong>Distance:</strong> <?php echo htmlspecialchars($place['distance_km']); ?> km from Negombo</p>
    <p><strong>Opening hours:</strong> <?php echo htmlspecialchars($place['opening_hours'] ?? 'Not specified'); ?></p>

    <?php
        $verified = $place['verified_date'];
        $isStale = ($verified === null || strtotime($verified) < strtotime('-6 months'));
    ?>
        <p><strong>Last verified:</strong> <?php echo $verified !== null ? htmlspecialchars($verified) : 'Not yet verified'; ?></p>
    <?php if ($isStale): ?>
        <p class="stale-warning">Caution: this information has not been checked in the last 6 months. Please confirm opening hours before you travel.</p>
    <?php endif; ?>
    
    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($place['description'])); ?></p>

    <?php if (!empty($place['travel_tips'])): ?>
        <p><strong>Travel tips:</strong><br><?php echo nl2br(htmlspecialchars($place['travel_tips'])); ?></p>
    <?php endif; ?>

    <label class="plan-checkbox">
        <input type="checkbox" class="itinerary-checkbox"
               data-place-id="<?php echo $placeId; ?>"
               <?php echo $isAdded ? 'checked' : ''; ?>>
        Add to My Day Plan
    </label>
</main>

<?php require 'includes/footer.php'; ?>