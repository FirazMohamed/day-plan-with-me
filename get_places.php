<?php
require 'config/db.php';
require 'classes/PlaceRepository.php';

header('Content-Type: application/json');

$placeRepo = new PlaceRepository($pdo);

$categoryIds = [];
if (!empty($_GET['categories'])) {
    $categoryIds = array_map('intval', explode(',', $_GET['categories']));
}

$places = $placeRepo->getByCategory($categoryIds);

echo json_encode($places);