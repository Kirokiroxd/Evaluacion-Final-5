<?php
require_once APP_PATH . '/models/Usuario.php';

class AuthController extends Controller {

    public function login() {
        if (Auth::check()) {
            $u = Auth::user();
            return $this->redirect($u['rol'] === 'admin' ? 'admin' : 'turnos');
        }
        $this->view('auth/login');
    }

    public function doLogin() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (Auth::attempt($email, $password, $this->db)) {
            $u = Auth::user();
            return $this->redirect($u['rol'] === 'admin' ? 'admin' : 'turnos');
        }

        $error = "Credenciales inválidas o usuario inactivo.";
        $this->view('auth/login', compact('error'));
    }

    public function logout() {
        Auth::logout();
        $this->redirect('login');
    }
}
