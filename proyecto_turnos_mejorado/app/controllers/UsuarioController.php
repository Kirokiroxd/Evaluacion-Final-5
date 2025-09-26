<?php
require_once APP_PATH . '/models/Usuario.php';

class UsuarioController extends Controller {
    private $model;

    public function __construct() {
        parent::__construct();
        Auth::requireRole(['admin']);
        $this->model = new Usuario($this->db);
    }

    public function index() {
        $usuarios = $this->model->all();
        $this->view('usuarios/index', compact('usuarios'));
    }

    public function create() {
        $this->view('usuarios/create');
    }

    public function store() {
        $data = [
            'nombre' => $_POST['nombre'],
            'email'  => $_POST['email'],
            'password' => $_POST['password'],
            'rol'    => $_POST['rol'],
            'id_local' => $_POST['id_local'],
            'activo' => isset($_POST['activo']) ? 1 : 0
        ];
        $this->model->create($data);
        $this->redirect('usuarios');
    }

    public function edit($id) {
        $usuario = $this->model->find($id);
        $this->view('usuarios/edit', compact('usuario'));
    }

    public function update($id) {
        $data = [
            'nombre' => $_POST['nombre'],
            'email'  => $_POST['email'],
            'rol'    => $_POST['rol'],
            'id_local' => $_POST['id_local'],
            'activo' => isset($_POST['activo']) ? 1 : 0
        ];
        if (!empty($_POST['password'])) $data['password'] = $_POST['password'];

        $this->model->updateUser($id, $data);
        $this->redirect('usuarios');
    }

    public function toggleActivo($id) {
        $this->model->toggleActivo($id);
        $this->redirect('usuarios');
    }
}
