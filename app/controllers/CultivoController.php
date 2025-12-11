<?php

class CultivoController extends Controller {

    public function index() {
        $cultivos = (new Cultivo())->getAll();
        $plantas = (new Planta())->getAll();
        $parcelas = (new Parcela())->getAll();

        $this->view('cultivos/index', compact('cultivos', 'plantas', 'parcelas'));
    }

    public function create() {
        $plantas = (new Planta())->getAll();
        $parcelas = (new Parcela())->getAll();
        $this->view('cultivos/create', compact('plantas', 'parcelas'));
    }

    public function store() {
        $model = new Cultivo();

        $model->create([
            'id_parcela' => $_POST['id_parcela'],
            'id_planta' => $_POST['id_planta'],
            'fecha_siembra' => $_POST['fecha_siembra']
        ]);

        Session::setFlash('success', 'Cultivo creado');
        $this->redirect(APP_URL . '/cultivos');
    }

    public function edit($id) {
        $cultivo = (new Cultivo())->findById($id);
        $plantas = (new Planta())->getAll();
        $parcelas = (new Parcela())->getAll();
        $this->view('cultivos/edit', compact('cultivo', 'plantas', 'parcelas'));
    }

    public function update($id) {
        (new Cultivo())->updateRecord($id, [
            'id_parcela' => $_POST['id_parcela'],
            'id_planta' => $_POST['id_planta'],
            'fecha_siembra' => $_POST['fecha_siembra']
        ]);

        Session::setFlash('success', 'Cultivo actualizado');
        $this->redirect(APP_URL . '/cultivos');
    }

    public function destroy($id) {
        (new Cultivo())->delete($id);
        Session::setFlash('success', 'Cultivo eliminado');
        $this->redirect(APP_URL . '/cultivos');
    }
}
