<?php

class DashboardController extends Controller {

    public function index() {

        if (!Auth::check()) {
            $this->redirect(APP_URL . '/login');
        }

        $huertas = (new Huerta())->getAll();
        $parcelas = (new Parcela())->getAll();
        $plantas = (new Planta())->getAll();
        $personas = (new Persona())->getAll();

        $this->view('dashboard/index', [
            'huertas' => $huertas,
            'parcelas' => $parcelas,
            'plantas' => $plantas,
            'personas' => $personas
        ]);
    }
}
