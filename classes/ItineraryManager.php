<?php
class ItineraryManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // check session row exists
    private function ensureSession(string $sessionId): void {
        $sql = "INSERT IGNORE INTO itinerary_session (session_id) VALUES (?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId]);
    }

    // add a place to this visitor's plan
    public function addPlace(string $sessionId, int $placeId): void {
        $this->ensureSession($sessionId);

        $sql = "SELECT COALESCE(MAX(order_index), 0) + 1 AS next_order
                FROM itinerary_item WHERE session_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId]);
        $nextOrder = $stmt->fetch(PDO::FETCH_ASSOC)['next_order'];

        $sql = "INSERT INTO itinerary_item (session_id, place_id, order_index) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId, $placeId, $nextOrder]);
    }

    // remove a place from this visitor's plan
    public function removePlace(string $sessionId, int $placeId): void {
        $sql = "DELETE FROM itinerary_item WHERE session_id = ? AND place_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId, $placeId]);
    }

    // check whether a place is already in the plan
    public function isInPlan(string $sessionId, int $placeId): bool {
        $sql = "SELECT COUNT(*) FROM itinerary_item WHERE session_id = ? AND place_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$sessionId, $placeId]);
        return $stmt->fetchColumn() > 0;
    }
}