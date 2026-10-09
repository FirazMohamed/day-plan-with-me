<?php
session_start();
require 'config/db.php';
require 'classes/ItineraryManager.php';

$itineraryManager = new ItineraryManager($pdo);
$items = $itineraryManager->getItems(session_id());

// distance from each stop to the next one
$legs = [];
for ($i = 0; $i < count($items) - 1; $i++) {
    $legs[] = $itineraryManager->calculateDistance(
        $items[$i]['latitude'], $items[$i]['longitude'],
        $items[$i + 1]['latitude'], $items[$i + 1]['longitude']
    );
}

require 'includes/header.php';
?>

<main class="container">
    <h1>My Day Plan</h1>

    <?php if (empty($items)): ?>
        <p class="no-results">Your plan is empty. <a href="index.php">Browse places</a> to get started.</p>
    <?php else: ?>
        <ol class="itinerary-list">
            <?php foreach ($items as $index => $item): ?>
                <li class="itinerary-item">
                    <span class="itinerary-order"><?php echo $index + 1; ?></span>
                    <div class="itinerary-details">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p class="category"><?php echo htmlspecialchars($item['category_name']); ?></p>
                    </div>
                    <button class="remove-btn" data-place-id="<?php echo $item['place_id']; ?>">Remove</button>
                </li>
                <?php if (isset($legs[$index])): ?>
                    <li class="itinerary-leg">&darr; <?php echo $legs[$index]; ?> km to next stop</li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>

        <button id="clearPlanBtn" class="clear-btn">Clear Plan</button>
    <?php endif; ?>
</main>

<script src="assets/js/itinerary.js"></script>
<?php require 'includes/footer.php'; ?>