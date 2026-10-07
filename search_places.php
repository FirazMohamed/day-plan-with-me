<?php
require 'config/db.php';
require 'classes/PlaceRepository.php';

header('Content-Type: application/json');

$term = trim($_GET['q'] ?? '');

if (strlen($term) < 2) {
    echo json_encode([]);
    exit;
}

$placeRepo = new PlaceRepository($pdo);
echo json_encode($placeRepo->search($term));