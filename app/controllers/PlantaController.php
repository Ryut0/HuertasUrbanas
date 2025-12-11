    <?php

    class PlantaController extends Controller {

        public function index() {
            $plantas = (new Planta())->getAll();
            $this->view('plantas/index', compact('plantas'));
        }

        public function create() {
            $this->view('plantas/create');
        }

        public function store() {
            $nombre = trim($_POST['nombre']);
            $tipo = $_POST['tipo_ciclo'];

            if ($nombre == '') {
                Session::setFlash('error', 'El nombre es obligatorio');
                $this->redirect(APP_URL . '/plantas/create');
            }

            (new Planta())->create([
                'nombre' => $nombre,
                'tipo_ciclo' => $tipo
            ]);

            Session::setFlash('success', 'Planta creada');
            $this->redirect(APP_URL . '/plantas');
        }

        public function edit($id) {
            $planta = (new Planta())->findById($id);
            $this->view('plantas/edit', compact('planta'));
        }

        public function update($id) {
            $nombre = trim($_POST['nombre']);
            $tipo = $_POST['tipo_ciclo'];

            (new Planta())->updateRecord($id, [
                'nombre' => $nombre,
                'tipo_ciclo' => $tipo
            ]);

            Session::setFlash('success', 'Planta actualizada');
            $this->redirect(APP_URL . '/plantas');
        }

        public function destroy($id) {
            (new Planta())->delete($id);
            Session::setFlash('success', 'Planta eliminada');
            $this->redirect(APP_URL . '/plantas');
        }
    }
