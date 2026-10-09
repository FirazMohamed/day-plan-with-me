<?php
session_start();
require 'config/db.php';
require 'classes/ItineraryManager.php';

header('Content-Type: application/json');

$placeId = isset($_POST['place_id']) ? (int) $_POST['place_id'] : 0;
$action = $_POST['action'] ?? '';

$itineraryManager = new ItineraryManager($pdo);
$sessionId = session_id();

if ($placeId > 0 && $action === 'add') {
    if ($itineraryManager->addPlace($sessionId, $placeId)) {
        echo json_encode(['success' => true, 'count' => $itineraryManager->countItems($sessionId)]);
    } else {
        echo json_encode(['success' => false, 'reason' => 'limit_reached']);
    }
} elseif ($placeId > 0 && $action === 'remove') {
    $itineraryManager->removePlace($sessionId, $placeId);
    echo json_encode(['success' => true, 'count' => $itineraryManager->countItems($sessionId)]);
} else {
    echo json_encode(['success' => false]);
}