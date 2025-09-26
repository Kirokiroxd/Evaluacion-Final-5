<?php
require_once APP_PATH . '/models/HistorialTurno.php';

class HistorialTurnoController extends Controller {
    private $histModel;

    public function __construct() {
        parent::__construct();
        Auth::requireRole(['admin','profesor','psicologo']);
        $this->histModel = new HistorialTurno($this->db);
    }

   public function index() {
    $u = Auth::user();
    $f = [
        'fecha_desde' => $_GET['fecha_desde'] ?? null,
        'fecha_hasta' => $_GET['fecha_hasta'] ?? null,
    ];
    if ($u['rol'] !== 'admin') {
        $f['rol_profesional'] = $u['rol']; // 'profesor' o 'psicologo'
    }

    $historial = $this->histModel->listar($f);

    $this->view('historial/index', [
        'historial' => $historial,  // <- nombre que espera la vista
        'f' => $f
    ]);
}


}
