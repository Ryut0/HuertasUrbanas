<?php

class AuthController extends Controller {

    public function login() {
        $this->view('auth/login');
    }

    public function authenticate() {

        $email = $_POST['email'] ?? '';
        $pass = $_POST['password'] ?? '';

        if (Auth::attempt($email, $pass)) {

            Session::setFlash('success', 'Bienvenido de nuevo');
            $this->redirect(APP_URL . '/dashboard');  // CORRECTO

        } else {

            Session::setFlash('error', 'Credenciales incorrectas');
            $this->redirect(APP_URL . '/login');
        }
    }

    public function logout() {
        Auth::logout();
        $this->redirect(APP_URL . '/login');
    }
}
