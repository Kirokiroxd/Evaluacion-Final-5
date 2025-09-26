<?php
session_start();
define('BASE_PATH', dirname(__DIR__, 2));
define('APP_PATH', BASE_PATH . '/app');
require_once APP_PATH . '/config/bootstrap.php';

$turnoModel = new Turno(Database::getInstance()->getConnection());

$method = $_SERVER['REQUEST_METHOD'];
header('Content-Type: application/json');

switch ($method) {
   case 'GET':
    // /api/turnos.php?estado=...&id_usuario=...&cliente=...&fecha_desde=YYYY-MM-DD&fecha_hasta=YYYY-MM-DD
    if (isset($_GET['id'])) {
        $t = $turnoModel->find($_GET['id']);
        echo json_encode($t ?: []);
        break;
    }
    $filtros = [
        'fecha_desde' => $_GET['fecha_desde'] ?? null,
        'fecha_hasta' => $_GET['fecha_hasta'] ?? null,
        'estado'      => $_GET['estado'] ?? null,
        'id_usuario'  => $_GET['id_usuario'] ?? null,
        'cliente'     => $_GET['cliente'] ?? null,
    ];
    // Si no hay filtros, devuelve todos (comportamiento actual)
    $hayFiltros = array_filter($filtros, fn($v) => !empty($v));
    if (!$hayFiltros) {
        echo json_encode($turnoModel->getAll());
    } else {
        echo json_encode($turnoModel->filtrar($filtros));
    }
    break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;
        try {
            $id = $turnoModel->create($data);
            echo json_encode(['ok' => true, 'id' => $id]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no soportado']);
}
