<?php

class AdminController extends Controller {

    public function __construct() {
        parent::__construct();
        Auth::requireRole(['admin']);
    }

    public function index() {
        $userCount = $this->db->query("SELECT COUNT(*) AS total FROM usuarios")->fetch()['total'];
        $activosCount = $this->db->query("SELECT COUNT(*) AS total FROM usuarios WHERE activo = 1")->fetch()['total'];
        $turnosPend = $this->db->query("SELECT COUNT(*) AS total FROM turnos WHERE estado = 'pendiente'")->fetch()['total'];

        $this->view('admin/dashboard', compact('userCount', 'activosCount', 'turnosPend'));
    }
}
