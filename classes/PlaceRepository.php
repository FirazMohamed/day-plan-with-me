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
                   p.description, p.opening_hours, p.travel_tips, p.verified_date, c.category_name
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

    public function getAllForAdmin(): array {
        $sql = "SELECT p.place_id, p.name, p.distance_km, p.opening_hours, p.verified_date, p.status, c.category_name
                FROM place p
                JOIN category c ON p.category_id = c.category_id
                ORDER BY p.place_id ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getByIdForAdmin(int $placeId): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM place WHERE place_id = ?");
        $stmt->execute([$placeId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    
    public function create(array $data): bool {
        $sql = "INSERT INTO place (category_id, name, latitude, longitude, distance_km,
                                   description, opening_hours, travel_tips, status, verified_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['category_id'], $data['name'], $data['latitude'], $data['longitude'],
            $data['distance_km'], $data['description'], $data['opening_hours'],
            $data['travel_tips'], $data['status']
        ]);
    }


    public function update(int $placeId, array $data): bool {
        $sql = "UPDATE place SET category_id = ?, name = ?, latitude = ?, longitude = ?,
                                 distance_km = ?, description = ?, opening_hours = ?,
                                 travel_tips = ?, status = ?, verified_date = CURDATE()
                WHERE place_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['category_id'], $data['name'], $data['latitude'], $data['longitude'],
            $data['distance_km'], $data['description'], $data['opening_hours'],
            $data['travel_tips'], $data['status'], $placeId
        ]);
    }

    public function delete(int $placeId): bool {
        $stmt = $this->pdo->prepare("UPDATE place SET status = 'inactive' WHERE place_id = ?");
        return $stmt->execute([$placeId]);
    }
}