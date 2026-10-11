<?php
class AdminAuth {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function login(string $username, string $password): string {
        $sql = "SELECT admin_id, password_hash, failed_attempts,
                       (locked_until IS NOT NULL AND locked_until > NOW()) AS is_locked
                FROM administrator WHERE username = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);


        if (!$admin) {
            return 'invalid';
        }

        if ($admin['is_locked']) {
            return 'locked';
        }

        if (password_verify($password, $admin['password_hash'])) {
            $sql = "UPDATE administrator SET failed_attempts = 0, locked_until = NULL WHERE admin_id = ?";
            $this->pdo->prepare($sql)->execute([$admin['admin_id']]);

            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['last_activity'] = time();
            return 'ok';
        }


        $attempts = $admin['failed_attempts'] + 1;

        if ($attempts >= 5) {
            $sql = "UPDATE administrator
                    SET failed_attempts = 0, locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                    WHERE admin_id = ?";
            $this->pdo->prepare($sql)->execute([$admin['admin_id']]);
            return 'locked';
        }

        $sql = "UPDATE administrator SET failed_attempts = ? WHERE admin_id = ?";
        $this->pdo->prepare($sql)->execute([$attempts, $admin['admin_id']]);
        return 'invalid';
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