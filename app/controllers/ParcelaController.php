<?php

require_once __DIR__ . '/../models/Parcela.php';
require_once __DIR__ . '/../models/Huerta.php'; 

class ParcelaController extends Controller {

    public function index() {
        $parcelas = (new Parcela())->getAll();
        $huertas = (new Huerta())->getAll();
        $this->view('parcelas/index', compact('parcelas', 'huertas'));
    }

    public function create() {
        $huertas = (new Huerta())->getAll();
        $this->view('parcelas/create', compact('huertas'));
    }

    public function store() {
        $nombre = trim($_POST['nombre']);
        $id_huerta = $_POST['id_huerta'];

        if ($nombre == '') {
            Session::setFlash('error', 'El nombre es obligatorio');
            $this->redirect(APP_URL . '/parcelas/create');
        }

        (new Parcela())->create([
            'nombre' => $nombre,
            'id_huerta' => $id_huerta
        ]);

        Session::setFlash('success', 'Parcela creada');
        $this->redirect(APP_URL . '/parcelas');
    }

    public function edit($id) {
        $parcela = (new Parcela())->findById($id);
        $huertas = (new Huerta())->getAll();
        $this->view('parcelas/edit', compact('parcela', 'huertas'));
    }

    public function update($id) {
        $nombre = trim($_POST['nombre']);
        $id_huerta = $_POST['id_huerta'];

        (new Parcela())->updateRecord($id, [
            'nombre' => $nombre,
            'id_huerta' => $id_huerta
        ]);

        Session::setFlash('success', 'Parcela actualizada');
        $this->redirect(APP_URL . '/parcelas');
    }

    public function destroy($id) {
        (new Parcela())->delete($id);
        Session::setFlash('success', 'Parcela eliminada');
        $this->redirect(APP_URL . '/parcelas');
    }
}
