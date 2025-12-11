<?php
require_once __DIR__ . '/../models/Huerta.php';
class HuertaController extends Controller {

    public function index() {
        $model = new Huerta();
        $data = $model->getAll();
        $this->view('huertas/index', ['huertas' => $data]);
    }

    public function create() {
        $this->view('huertas/create');
    }

    public function store() {
        $nombre = trim($_POST['nombre']);
        $ubicacion = trim($_POST['ubicacion']);

        if ($nombre == '') {
            Session::setFlash('error', 'El nombre es obligatorio');
            $this->redirect(APP_URL . '/huertas/create');
        }

        $model = new Huerta();
        $model->create([
            'nombre' => $nombre,
            'ubicacion' => $ubicacion
        ]);

        Session::setFlash('success', 'Huerta creada con éxito');
        $this->redirect(APP_URL . '/huertas');
    }

    public function edit($id) {
        $model = new Huerta();
        $huerta = $model->findById($id);

        $this->view('huertas/edit', ['huerta' => $huerta]);
    }

    public function update($id) {
        $nombre = trim($_POST['nombre']);
        $ubicacion = trim($_POST['ubicacion']);

        if ($nombre == '') {
            Session::setFlash('error', 'El nombre es obligatorio');
            $this->redirect(APP_URL . "/huertas/edit/$id");
        }

        $model = new Huerta();
        $model->updateRecord($id, [
            'nombre' => $nombre,
            'ubicacion' => $ubicacion
        ]);

        Session::setFlash('success', 'Huerta actualizada');
        $this->redirect(APP_URL . '/huertas');
    }

    public function destroy($id) {
        $model = new Huerta();
        $model->delete($id);

        Session::setFlash('success', 'Huerta eliminada');
        $this->redirect(APP_URL . '/huertas');
    }
}
