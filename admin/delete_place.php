<?php
require 'auth_check.php';
require '../classes/PlaceRepository.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $placeId = (int) ($_POST['place_id'] ?? 0);
    if ($placeId > 0) {
        $placeRepo = new PlaceRepository($pdo);
        $placeRepo->delete($placeId);
    }
}

header('Location: dashboard.php?msg=deleted');
exit;