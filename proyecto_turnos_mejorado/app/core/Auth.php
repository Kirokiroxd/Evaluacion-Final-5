<?php

class Auth {
    public static function user() { return $_SESSION['user'] ?? null; }
    public static function check() { return isset($_SESSION['user']); }

    public static function attempt($email, $password, PDO $db) {
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || !$user['activo']) return false;
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            return true;
        }
        return false;
    }

    public static function logout() { unset($_SESSION['user']); }

    public static function requireRole(array $roles = []) {
        $u = self::user();
        if (!$u || (!empty($roles) && !in_array($u['rol'], $roles))) {
            header("Location: " . BASE_URL . "login");
            exit;
        }
    }
}
