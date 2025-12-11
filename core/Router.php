<?php
class Router {

    private $routes = [
        'GET' => [],
        'POST' => [],
    ];

    // Registrar ruta GET
    public function get($route, $action) {
        $this->routes['GET'][$route] = $action;
    }

    // Registrar ruta POST
    public function post($route, $action) {
        $this->routes['POST'][$route] = $action;
    }

    // Ejecutar el router
    public function dispatch() {

        // Obtener URI real
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Base del proyecto
        $base = '/HuertasUrbanas/public';  
        $uri = '/' . trim(str_replace($base, '', $uri), '/');

        // Si queda vacío → cargar landing page
        if ($uri === '/' || $uri === '') {
            $uri = '/home';
        }

        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes[$method] as $route => $action) {

            // Convertir parámetros {id}
            $pattern = preg_replace('/\{[a-zA-Z_]+\}/', '([0-9]+)', $route);

            if (preg_match('#^'.$pattern.'$#', $uri, $matches)) {
                array_shift($matches);

                list($controllerName, $actionName) = explode('@', $action);

                $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
                if (!file_exists($controllerFile)) {
                    http_response_code(500);
                    die("Error: Controlador '$controllerName' no encontrado.");
                }

                require_once $controllerFile;

                if (!class_exists($controllerName)) {
                    http_response_code(500);
                    die("Error: Clase '$controllerName' no existe.");
                }

                $controllerObj = new $controllerName;

                if (!method_exists($controllerObj, $actionName)) {
                    http_response_code(500);
                    die("Error: Método '$actionName' no existe.");
                }

                return call_user_func_array([$controllerObj, $actionName], $matches);
            }
        }

        http_response_code(404);
        echo "404 - Página no encontrada";
    }
}
