<?php

require_once __DIR__ . '/Session.php';

class Controller {

    public function __construct() {
        // Inicia la sesión automáticamente
        // Session::start() se encarga de esto
        // Se asegura que $_SESSION esté disponible en todas las vistas
        // Aunque no tengamos método start público, podemos modificar Session
    }

    protected function view($path, $data = []) {
        extract($data);
        require_once __DIR__ . '/../app/views/' . $path . '.php';
    }

    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
}
