<?php
session_start();
require 'config/db.php';
require 'classes/ItineraryManager.php';

header('Content-Type: application/json');

$itineraryManager = new ItineraryManager($pdo);
$itineraryManager->clear(session_id());

echo json_encode(['success' => true]);