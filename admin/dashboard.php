<?php
require 'auth_check.php';
require '../classes/PlaceRepository.php';

$placeRepo = new PlaceRepository($pdo);
$places = $placeRepo->getAllForAdmin();

$message = '';
if (($_GET['msg'] ?? '') === 'saved') {
    $message = 'Place saved.';
} elseif (($_GET['msg'] ?? '') === 'deleted') {
    $message = 'Place deleted.';
}

require '../includes/admin_header.php';
?>

<main class="container">
    <h1>Manage Places</h1>

    <?php if ($message !== ''): ?>
        <p class="success-msg"><?php echo $message; ?></p>
    <?php endif; ?>

    <a href="place_form.php" class="plan-btn admin-add">+ Add New Place</a>

    <table class="admin-table">
        <tr>
            <th>No.</th><th>Name</th><th>Category</th><th>Distance</th>
            <th>Opening hours</th><th>Last verified</th><th>Status</th><th>Actions</th>
        </tr>
        <?php foreach ($places as $place): ?>
            <?php
                $v = $place['verified_date'];
                $stale = ($v === null || strtotime($v) < strtotime('-6 months'));
            ?>
            <tr>
                <td><?php echo $place['place_id']; ?></td>
                <td><?php echo htmlspecialchars($place['name']); ?></td>
                <td><?php echo htmlspecialchars($place['category_name']); ?></td>
                <td><?php echo htmlspecialchars($place['distance_km']); ?> km</td>
                <td><?php echo htmlspecialchars($place['opening_hours'] ?? ''); ?></td>
                <td>
                    <?php echo $v !== null ? htmlspecialchars($v) : 'never'; ?>
                    <?php if ($stale): ?><span class="stale-flag">needs checking</span><?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($place['status']); ?></td>
                <td>
                    <a href="place_form.php?id=<?php echo $place['place_id']; ?>">Edit</a>
                    <?php if ($place['status'] === 'active'): ?>
                        <form method="post" action="delete_place.php" class="inline-form"
                              onsubmit="return confirm('Delete this place?');">
                            <input type="hidden" name="place_id" value="<?php echo $place['place_id']; ?>">
                            <button type="submit" class="remove-btn">Delete</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</main>

<?php require '../includes/admin_footer.php'; ?>