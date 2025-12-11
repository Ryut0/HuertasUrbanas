<?php

class Auth {

    public static function attempt($email, $password) {
        $email = trim(strtolower($email));

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            return false;
        }

        $stored = $user['password'];

        // ------------------------------------------
        // 1. SI es SHA256 (64 chars hex)
        // ------------------------------------------
        if (strlen($stored) === 64 && ctype_xdigit($stored)) {

            $hashedInput = hash('sha256', $password);

            if ($hashedInput !== $stored) {
                return false;
            }

        // ------------------------------------------
        // 2. SI es bcrypt ($2y$...)
        // ------------------------------------------
        } elseif (str_starts_with($stored, '$2y$')) {

            if (!password_verify($password, $stored)) {
                return false;
            }

        // ------------------------------------------
        // 3. Contraseña sin hash (no recomendable)
        // ------------------------------------------
        } else {

            if ($stored !== $password) {
                return false;
            }
        }

        unset($user['password']);
        $_SESSION['user'] = $user;

        return true;
    }

    public static function check() {
        return isset($_SESSION['user']);
    }

    public static function user() {
        return $_SESSION['user'] ?? null;
    }

    public static function logout() {
        unset($_SESSION['user']);
    }

    public static function isAdmin() {
        return (self::check() && $_SESSION['user']['id_rol'] == 1);
    }
}
    