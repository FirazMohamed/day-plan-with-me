<?php
class PlaceRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        $sql = "SELECT p.place_id, p.name, p.latitude, p.longitude, p.distance_km, p.description,
                       p.opening_hours, p.verified_date, c.category_name
                FROM place p
                JOIN category c ON p.category_id = c.category_id
                WHERE p.status = 'active'
                ORDER BY p.distance_km ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getByCategory(array $categoryIds): array {
        if (empty($categoryIds)) {
            return $this->getAll();
        }

        
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));

        $sql = "SELECT p.place_id, p.name, p.latitude, p.longitude, p.distance_km, p.description,
                       p.opening_hours, p.verified_date, c.category_name
                FROM place p
                JOIN category c ON p.category_id = c.category_id
                WHERE p.status = 'active' AND p.category_id IN ($placeholders)
                ORDER BY p.distance_km ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($categoryIds);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $placeId): ?array {
        $sql = "SELECT p.place_id, p.name, p.latitude, p.longitude, p.distance_km,
                   p.description, p.opening_hours, p.travel_tips, c.category_name
            FROM place p
            JOIN category c ON p.category_id = c.category_id
            WHERE p.place_id = ? AND p.status = 'active'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$placeId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function search(string $term): array {
        $sql = "SELECT p.place_id, p.name, c.category_name
                FROM place p
                JOIN category c ON p.category_id = c.category_id
                WHERE p.status = 'active' AND p.name LIKE ?
                ORDER BY p.name ASC
                LIMIT 10";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['%' . $term . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}