<?php
require 'auth_check.php';
require '../classes/PlaceRepository.php';
require '../classes/CategoryRepository.php';

$placeRepo = new PlaceRepository($pdo);
$categoryRepo = new CategoryRepository($pdo);
$categories = $categoryRepo->getAll();
$validCategoryIds = array_column($categories, 'category_id');

$placeId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $placeId > 0;

$form = [
    'category_id' => '', 'name' => '', 'latitude' => '', 'longitude' => '',
    'distance_km' => '', 'description' => '', 'opening_hours' => '',
    'travel_tips' => '', 'status' => 'active'
];

if ($isEdit) {
    $existing = $placeRepo->getByIdForAdmin($placeId);
    if ($existing === null) {
        header('Location: dashboard.php');
        exit;
    }
    foreach ($form as $key => $value) {
        $form[$key] = $existing[$key] ?? '';
    }
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $value) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    if ($form['name'] === '') {
        $errors[] = 'Place name is required.';
    }
    if (!in_array($form['category_id'], $validCategoryIds)) {
        $errors[] = 'Please choose a category.';
    }
    if ($form['description'] === '') {
        $errors[] = 'Description is required.';
    }
    if (!is_numeric($form['latitude']) || $form['latitude'] < -90 || $form['latitude'] > 90) {
        $errors[] = 'Latitude must be a number between -90 and 90.';
    }
    if (!is_numeric($form['longitude']) || $form['longitude'] < -180 || $form['longitude'] > 180) {
        $errors[] = 'Longitude must be a number between -180 and 180.';
    }
    if (!is_numeric($form['distance_km']) || $form['distance_km'] < 0) {
        $errors[] = 'Distance must be a number (km), 0 or more.';
    }
    if (strlen($form['name']) > 100 || strlen($form['opening_hours']) > 100 || strlen($form['travel_tips']) > 255) {
        $errors[] = 'A text field is too long.';
    }
    if ($form['status'] !== 'active' && $form['status'] !== 'inactive') {
        $errors[] = 'Invalid status.';
    }

    if (empty($errors)) {
        $data = [
            'category_id'   => (int) $form['category_id'],
            'name'          => $form['name'],
            'latitude'      => $form['latitude'],
            'longitude'     => $form['longitude'],
            'distance_km'   => $form['distance_km'],
            'description'   => $form['description'],
            'opening_hours' => $form['opening_hours'] !== '' ? $form['opening_hours'] : null,
            'travel_tips'   => $form['travel_tips'] !== '' ? $form['travel_tips'] : null,
            'status'        => $form['status']
        ];

        if ($isEdit) {
            $placeRepo->update($placeId, $data);
        } else {
            $placeRepo->create($data);
        }
        header('Location: dashboard.php?msg=saved');
        exit;
    }
}

require '../includes/admin_header.php';
?>

<main class="container admin-box">
    <h1><?php echo $isEdit ? 'Edit Place' : 'Add New Place'; ?></h1>

    <?php if (!empty($errors)): ?>
        <div class="error-msg">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="place-form">
        <label>Place name</label>
        <input type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($form['name']); ?>">

        <label>Category</label>
        <select name="category_id">
            <option value="">-- choose --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['category_id']; ?>"
                    <?php echo ($form['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Latitude</label>
        <input type="text" name="latitude" value="<?php echo htmlspecialchars($form['latitude']); ?>">

        <label>Longitude</label>
        <input type="text" name="longitude" value="<?php echo htmlspecialchars($form['longitude']); ?>">

        <label>Distance from Negombo (km)</label>
        <input type="text" name="distance_km" value="<?php echo htmlspecialchars($form['distance_km']); ?>">

        <label>Description</label>
        <textarea name="description" rows="4"><?php echo htmlspecialchars($form['description']); ?></textarea>

        <label>Opening hours (optional)</label>
        <input type="text" name="opening_hours" maxlength="100" value="<?php echo htmlspecialchars($form['opening_hours']); ?>">

        <label>Travel tips (optional)</label>
        <input type="text" name="travel_tips" maxlength="255" value="<?php echo htmlspecialchars($form['travel_tips']); ?>">

        <label>Status</label>
        <select name="status">
            <option value="active" <?php echo $form['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $form['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>

        <button type="submit" class="plan-btn">Save Place</button>
    </form>
</main>

<?php require '../includes/admin_footer.php'; ?>