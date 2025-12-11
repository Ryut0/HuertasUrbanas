    <?php

    class Session {

        private static function start() {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
        }

        public static function setFlash($key, $message) {
            self::start();
            $_SESSION['flash'][$key] = $message;
        }

        public static function getFlash($key) {
            self::start();
            if (isset($_SESSION['flash'][$key])) {
                $msg = $_SESSION['flash'][$key];
                unset($_SESSION['flash'][$key]);
                return $msg;
            }
            return null;
        }
    }
