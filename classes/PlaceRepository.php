<?php
class PlaceRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        $sql = "SELECT p.place_id, p.name, p.distance_km, p.description,
                       p.opening_hours, p.verified_date, c.category_name
                FROM place p
                JOIN category c ON p.category_id = c.category_id
                WHERE p.status = 'active'
                ORDER BY p.distance_km ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}