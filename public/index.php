<?php
/* ============================================================
   AUTOLOADER
   ============================================================ */
spl_autoload_register(function ($className) {

    // Normaliza el nombre (evita namespaces tipo App\Controllers)
    $className = str_replace('\\', '/', $className);

    // Buscar modelos
    $modelPath = __DIR__ . '/../app/models/' . $className . '.php';
    if (file_exists($modelPath)) {
        require_once $modelPath;
        return;
    }

    // Buscar controladores
    $controllerPath = __DIR__ . '/../app/controllers/' . $className . '.php';
    if (file_exists($controllerPath)) {
        require_once $controllerPath;
        return;
    }

    // Buscar core
    $corePath = __DIR__ . '/../core/' . $className . '.php';
    if (file_exists($corePath)) {
        require_once $corePath;
        return;
    }
});

/* ============================================================
   IMPORTAR ARCHIVOS DEL CORE
   ============================================================ */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/Auth.php';

/* ============================================================
   INICIALIZAR ROUTER
   ============================================================ */
$router = new Router();

/* ============================================================
   PROCESAR URL
   ============================================================ */
$url = $_GET['url'] ?? '';

if ($url === '') {
    header("Location: " . APP_URL . "/" . DEFAULT_CONTROLLER);
    exit;
}

/* ============================================================
   RUTAS
   ============================================================ */

/* ---------- AUTH ---------- */
$router->get('/login', 'AuthController@login');
$router->post('/login/authenticate', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout');

/* ---------- DASHBOARD ---------- */
$router->get('/dashboard', 'DashboardController@index');

/* ---------- HUERTAS ---------- */
$router->get('/huertas', 'HuertaController@index');
$router->get('/huertas/create', 'HuertaController@create');
$router->post('/huertas/store', 'HuertaController@store');
$router->get('/huertas/edit/{id}', 'HuertaController@edit');
$router->post('/huertas/update/{id}', 'HuertaController@update');
$router->get('/huertas/delete/{id}', 'HuertaController@destroy');

/* ---------- PARCELAS ---------- */
$router->get('/parcelas', 'ParcelaController@index');
$router->get('/parcelas/create', 'ParcelaController@create');
$router->post('/parcelas/store', 'ParcelaController@store');
$router->get('/parcelas/edit/{id}', 'ParcelaController@edit');
$router->post('/parcelas/update/{id}', 'ParcelaController@update');
$router->get('/parcelas/delete/{id}', 'ParcelaController@destroy');

/* ---------- PLANTAS ---------- */
$router->get('/plantas', 'PlantaController@index');
$router->get('/plantas/create', 'PlantaController@create');
$router->post('/plantas/store', 'PlantaController@store');
$router->get('/plantas/edit/{id}', 'PlantaController@edit');
$router->post('/plantas/update/{id}', 'PlantaController@update');
$router->get('/plantas/delete/{id}', 'PlantaController@destroy');

/* ---------- CULTIVOS ---------- */
$router->get('/cultivos', 'CultivoController@index');
$router->get('/cultivos/create', 'CultivoController@create');
$router->post('/cultivos/store', 'CultivoController@store');
$router->get('/cultivos/edit/{id}', 'CultivoController@edit');
$router->post('/cultivos/update/{id}', 'CultivoController@update');
$router->get('/cultivos/delete/{id}', 'CultivoController@destroy');

/* ---------- PERSONAS ---------- */
$router->get('/personas', 'PersonaController@index');
$router->get('/personas/create', 'PersonaController@create');
$router->post('/personas/store', 'PersonaController@store');
$router->get('/personas/edit/{id}', 'PersonaController@edit');
$router->post('/personas/update/{id}', 'PersonaController@update');
$router->get('/personas/delete/{id}', 'PersonaController@destroy');

/* ---------- PARTICIPACIÓN ---------- */
$router->get('/participacion', 'ParticipacionController@index');
$router->get('/participacion/create', 'ParticipacionController@create');
$router->post('/participacion/store', 'ParticipacionController@store');
$router->get('/participacion/edit/{id}', 'ParticipacionController@edit');
$router->post('/participacion/update/{id}', 'ParticipacionController@update');
$router->get('/participacion/delete/{id}', 'ParticipacionController@destroy');



$router->get('/', 'HomeController@index');
$router->get('/inicio', 'HomeController@index');


/* ============================================================
   EJECUTAR
   ============================================================ */
$router->dispatch();
