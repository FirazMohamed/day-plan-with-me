<?php
class ItineraryManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    private function ensureSession(string $sessionId): void {
        $sql = "INSERT IGNORE INTO itinerary_session (session_id) VALUES (?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId]);
    }

    public function countItems(string $sessionId): int {
        $sql = "SELECT COUNT(*) FROM itinerary_item WHERE session_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId]);
        return (int) $stmt->fetchColumn();
    }

    public function isInPlan(string $sessionId, int $placeId): bool {
        $sql = "SELECT COUNT(*) FROM itinerary_item WHERE session_id = ? AND place_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId, $placeId]);
        return $stmt->fetchColumn() > 0;
    }

    // returns false when the plan already has 8 places
    public function addPlace(string $sessionId, int $placeId): bool {
        if ($this->countItems($sessionId) >= 8) {
            return false;
        }

        // stops duplicate rows
        if ($this->isInPlan($sessionId, $placeId)) {
            return true;
        }

        $this->ensureSession($sessionId);

        $sql = "SELECT COALESCE(MAX(order_index), 0) + 1 AS next_order
                FROM itinerary_item WHERE session_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId]);
        $nextOrder = $stmt->fetch(PDO::FETCH_ASSOC)['next_order'];

        $sql = "INSERT INTO itinerary_item (session_id, place_id, order_index) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId, $placeId, $nextOrder]);
        return true;
    }

    
    public function removePlace(string $sessionId, int $placeId): void {
        $sql = "DELETE FROM itinerary_item WHERE session_id = ? AND place_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId, $placeId]);
    }

    public function getItems(string $sessionId): array {
        $sql = "SELECT ii.place_id, ii.order_index, p.name, p.latitude, p.longitude,
                       p.distance_km, c.category_name
                FROM itinerary_item ii
                JOIN place p ON ii.place_id = p.place_id
                JOIN category c ON p.category_id = c.category_id
                WHERE ii.session_id = ?
                ORDER BY ii.order_index ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function clear(string $sessionId): void {
        $sql = "DELETE FROM itinerary_item WHERE session_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId]);
    }

    // Haversine formula, straight-line distance in km between two points
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }
}