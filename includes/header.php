<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'classes/ItineraryManager.php';

$badgeManager = new ItineraryManager($pdo);
$planCount = $badgeManager->countItems(session_id());
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day Plan With Me</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">Day Plan With Me</a>
        <a href="itinerary.php" class="plan-link">My Day Plan (<span id="planBadge"><?php echo $planCount; ?></span>)</a>
    </nav>