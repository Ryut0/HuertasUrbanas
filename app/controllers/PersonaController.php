<?php

class PersonaController extends Controller {

    public function index() {
        $personas = (new Persona())->getAll();
        $this->view('personas/index', compact('personas'));
    }

    public function create() {
        $this->view('personas/create');
    }

    public function store() {
        $nombre = trim($_POST['nombre']);

        (new Persona())->create(['nombre' => $nombre]);

        Session::setFlash('success', 'Persona agregada');
        $this->redirect(APP_URL . '/personas');
    }

    public function edit($id) {
        $persona = (new Persona())->findById($id);
        $this->view('personas/edit', compact('persona'));
    }

    public function update($id) {
        (new Persona())->updateRecord($id, [
            'nombre' => $_POST['nombre']
        ]);

        Session::setFlash('success', 'Persona actualizada');
        $this->redirect(APP_URL . '/personas');
    }

    public function destroy($id) {
        (new Persona())->delete($id);
        Session::setFlash('success', 'Persona eliminada');
        $this->redirect(APP_URL . '/personas');
    }
}
