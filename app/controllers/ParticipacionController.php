<?php

class ParticipacionController extends Controller {

    public function index() {
        $participaciones = (new Participacion())->getAll();
        $huertas = (new Huerta())->getAll();
        $personas = (new Persona())->getAll();

        $this->view('participacion/index', compact('participaciones', 'huertas', 'personas'));
    }

    public function create() {
        $huertas = (new Huerta())->getAll();
        $personas = (new Persona())->getAll();

        $this->view('participacion/create', compact('huertas', 'personas'));
    }

    public function store() {
        (new Participacion())->create([
            'id_huerta' => $_POST['id_huerta'],
            'id_persona' => $_POST['id_persona']
        ]);

        Session::setFlash('success', 'Registro creado');
        $this->redirect(APP_URL . '/participacion');
    }

    public function edit($id) {
        $p = (new Participacion())->findById($id);
        $huertas = (new Huerta())->getAll();
        $personas = (new Persona())->getAll();

        $this->view('participacion/edit', compact('p', 'huertas', 'personas'));
    }

    public function update($id) {
        (new Participacion())->updateRecord($id, [
            'id_huerta' => $_POST['id_huerta'],
            'id_persona' => $_POST['id_persona']
        ]);

        Session::setFlash('success', 'Registro actualizado');
        $this->redirect(APP_URL . '/participacion');
    }

    public function destroy($id) {
        (new Participacion())->delete($id);
        Session::setFlash('success', 'Registro eliminado');
        $this->redirect(APP_URL . '/participacion');
    }
}
