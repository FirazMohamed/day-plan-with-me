<?php
class AdminAuth {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function login(string $username, string $password): bool {
        $sql = "SELECT admin_id, password_hash FROM administrator WHERE username = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['last_activity'] = time();
            return true;
        }
        return false;
    }

    public function isLoggedIn(): bool {
        if (!isset($_SESSION['admin_id'])) {
            return false;
        }

        if (time() - $_SESSION['last_activity'] > 20 * 60) {
            $this->logout();
            return false;
        }
        $_SESSION['last_activity'] = time();
        return true;
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
    }
}