<?php
require_once APP_PATH . '/models/Turno.php';
require_once APP_PATH . '/models/Cliente.php';
require_once APP_PATH . '/models/HistorialTurno.php';

class TurnoController extends Controller {
    private $turnoModel;
    private $clienteModel;
    private $histModel;

    public function __construct() {
        parent::__construct();
        Auth::requireRole(['admin','profesor','psicologo']);
        $this->turnoModel = new Turno($this->db);
        $this->clienteModel = new Cliente($this->db);
        $this->histModel = new HistorialTurno($this->db);
    }

    public function index() {
        // Auto-transiciones antes de pintar la vista
$trans = $this->turnoModel->autoTransitionOverdue(function($id, $nuevoEstado, $msg) {
    // Usamos el HistorialTurnoModel que ya tienes
    $this->histModel->registrar($id, $nuevoEstado, $msg);
});

    $u = Auth::user();

    // Filtros desde la querystring (?fecha_desde=...&...)
    $filtros = [
        'fecha_desde' => $_GET['fecha_desde'] ?? null,
        'fecha_hasta' => $_GET['fecha_hasta'] ?? null,
        'estado'      => $_GET['estado'] ?? null,
        'id_usuario'  => $_GET['id_usuario'] ?? null,
        'cliente'     => $_GET['cliente'] ?? null,
    ];

    // Si no es admin, fuerza filtro por su propio usuario
    if ($u['rol'] !== 'admin') {
        $filtros['id_usuario'] = $u['id'];
    }

    // Si no hay ningún filtro activo y el usuario es admin, trae todo
    $hayFiltros = array_filter($filtros, fn($v) => !empty($v));
    if (!$hayFiltros && $u['rol'] === 'admin') {
        $turnos = $this->turnoModel->getAll();
    } else {
        $turnos = $this->turnoModel->filtrar($filtros);
    }

    // Para el select de profesionales
    require_once APP_PATH . '/models/Usuario.php';
    $usuarioModel = new Usuario($this->db);
    $profesionales = array_filter($usuarioModel->all(), fn($row) => in_array($row['rol'], ['profesor','psicologo','admin']));

    $this->view('turnos/index', [
        'turnos' => $turnos,
        'f' => $filtros,
        'profesionales' => $profesionales
    ]);
}


    public function store() {
    $u = Auth::user();

    // Determina el profesional del turno: del form (si admin) o el propio usuario
    $id_usuario = ($_POST['id_usuario'] ?? $u['id']) ?: $u['id'];

    // Obtén el rol del profesional
    require_once APP_PATH . '/models/Usuario.php';
    $usuarioModel = new Usuario($this->db);
    $pro = $usuarioModel->find($id_usuario); // asume que tienes find(); si no, crea uno
    $rolProfesional = $pro['rol'] ?? $u['rol']; // fallback al rol del logueado

    $clienteData = [
        'nombre' => $_POST['cliente_nombre'],
        'documento' => $_POST['cliente_documento'] ?? null,
        'telefono' => $_POST['cliente_telefono'] ?? null,
        'email' => $_POST['cliente_email'] ?? null,
    ];
    $id_cliente = $this->clienteModel->getOrCreate($clienteData);

    $fecha = $_POST['fecha'];
    $hora  = $_POST['hora'];
    $obs   = $_POST['observacion'] ?? null;

    // Valida regla de negocio por rol
    [$ok,$err] = isAllowedSlotByRole($rolProfesional, $fecha, $hora);
    if (!$ok) {
        $error = $err;
        // vuelve al form con el error
        return $this->view('turnos/create', compact('error'));
    }

    try {
        $id_turno = $this->turnoModel->create([
            'id_usuario' => $id_usuario,
            'id_cliente' => $id_cliente,
            'fecha' => $fecha,
            'hora'  => $hora,
            'observacion' => $obs
        ]);
        $this->histModel->registrar($id_turno, 'creado', 'Turno creado');
        $this->redirect('turnos');
    } catch (PDOException $e) {
        $error = "No se pudo guardar el turno. ¿Horario ocupado? Detalle: " . $e->getMessage();
        $this->view('turnos/create', compact('error'));
    }
}


    public function edit($id) {
        $turno = $this->turnoModel->find($id);
        if (!$turno) return $this->redirect('turnos');
        $cliente = $this->clienteModel->find($turno['id_cliente']);
        $this->view('turnos/edit', compact('turno','cliente'));
    }

    public function update($id) {
    $turno = $this->turnoModel->find($id);
    if (!$turno) return $this->redirect('turnos');

    // Profesional del turno (no lo cambias en tu update, así que usa el existente)
    require_once APP_PATH . '/models/Usuario.php';
    $usuarioModel = new Usuario($this->db);
    $pro = $usuarioModel->find($turno['id_usuario']);
    $rolProfesional = $pro['rol'] ?? 'profesor';

    $clienteData = [
        'nombre' => $_POST['cliente_nombre'],
        'documento' => $_POST['cliente_documento'] ?? null,
        'telefono' => $_POST['cliente_telefono'] ?? null,
        'email' => $_POST['cliente_email'] ?? null,
    ];
    $this->clienteModel->updateCliente($turno['id_cliente'], $clienteData);

    $fecha = $_POST['fecha'];
    $hora  = $_POST['hora'];
    $obs   = $_POST['observacion'] ?? null;

    // Valida reglas por rol
    [$ok,$err] = isAllowedSlotByRole($rolProfesional, $fecha, $hora);
    if (!$ok) {
        $error = $err;
        $cliente = $this->clienteModel->find($turno['id_cliente']);
        return $this->view('turnos/edit', compact('turno','cliente','error'));
    }

    try {
        $this->turnoModel->updateTurno($id, [
            'id_usuario' => $turno['id_usuario'],
            'id_cliente' => $turno['id_cliente'],
            'fecha' => $fecha,
            'hora'  => $hora,
            'observacion' => $obs
        ]);
        $this->histModel->registrar($id, 'modificado', 'Turno modificado');
        $this->redirect('turnos');
    } catch (PDOException $e) {
        $error = "No se pudo actualizar el turno. Detalle: " . $e->getMessage();
        $cliente = $this->clienteModel->find($turno['id_cliente']);
        $this->view('turnos/edit', compact('turno','cliente','error'));
    }
}


    public function cambiarEstado($id) {
        $turno = $this->turnoModel->find($id);
        if (!$turno) return $this->redirect('turnos');

        $nuevo = $_POST['estado'] ?? 'pendiente';
        $this->turnoModel->updateEstado($id, $nuevo);
        $this->histModel->registrar($id, $nuevo === 'cancelado' ? 'cancelado' : 'confirmado', "El estado fue cambiado a: {$nuevo}");
        $this->redirect('turnos');
    }

    public function destroy($id) {
    $turno = $this->turnoModel->find($id);
    if ($turno) {
        $this->turnoModel->updateEstado($id, 'cancelado');
        $this->histModel->registrar($id, 'cancelado', 'Turno cancelado');
    }
    $_SESSION['flash_ok'] = 'Turno cancelado';
    $this->redirect('turnos');
}

    public function create() {
       // Si quieres que sólo los admin puedan elegir profesional, carga la lista.
      require_once APP_PATH . '/models/Usuario.php';
      $usuarioModel = new Usuario($this->db);
      $profesionales = array_filter(
         $usuarioModel->all(),
        fn($row) => in_array($row['rol'], ['profesor','psicologo','admin'])
       );

         // Muestra el form de creación
       $this->view('turnos/create', [
        'profesionales' => $profesionales,
        'error' => null
         ]);
   }
   public function agenda() {
    // Auto-transiciones antes de pintar la vista
$trans = $this->turnoModel->autoTransitionOverdue(function($id, $nuevoEstado, $msg) {
    // Usamos el HistorialTurnoModel que ya tienes
    $this->histModel->registrar($id, $nuevoEstado, $msg);
});

    $u = Auth::user();

    // Semana base: ?start=YYYY-MM-DD (cualquier día dentro de la semana)
    $start = $_GET['start'] ?? date('Y-m-d');

    // Normaliza a LUNES de esa semana
    $ts = strtotime($start);
    $dow = (int)date('N', $ts); // 1..7
    $monday = date('Y-m-d', strtotime("-" . ($dow-1) . " days", $ts));
    $sunday = date('Y-m-d', strtotime("+6 days", strtotime($monday)));

    // Filtros opcionales en agenda: estado, profesional, cliente
    $filtros = [
        'fecha_desde' => $monday,
        'fecha_hasta' => $sunday,
        'estado'      => $_GET['estado'] ?? null,
        'id_usuario'  => $_GET['id_usuario'] ?? null,
        'cliente'     => $_GET['cliente'] ?? null,
    ];
    if ($u['rol'] !== 'admin') {
        $filtros['id_usuario'] = $u['id']; // no admins solo ven su agenda
    }

    // Trae turnos de la semana con tus joins (usa tu método filtrar)
    $turnos = $this->turnoModel->filtrar($filtros);

    // Construye slots de 30 minutos según los datos (con defaults 08:00–18:00)
    $min = '08:00'; $max = '18:00';
    foreach ($turnos as $t) {
        $h = substr($t['hora'], 0, 5);
        if ($h < $min) $min = $h;
        if ($h > $max) $max = $h;
    }
    // extiende una hora a cada lado para aire
    $minTs = strtotime($min) - 3600;
    $maxTs = strtotime($max) + 3600;

   $slots = [];
    for ($t=$minTs; $t <= $maxTs; $t += 3600) { // 3600 segundos = 1 hora
    $slots[] = date('H:i', $t);
    }


    // Mapa [HH:MM][dow] = array de turnos
    $agenda = [];
    foreach ($turnos as $t) {
        $dow = (int)date('N', strtotime($t['fecha'])); // 1..7
        $hhmm = substr($t['hora'], 0, 5);
        $agenda[$hhmm][$dow][] = $t;
    }

    // Profesionales para filtro
    require_once APP_PATH . '/models/Usuario.php';
    $usuarioModel = new Usuario($this->db);
    $profesionales = array_filter($usuarioModel->all(), fn($row) => in_array($row['rol'], ['profesor','psicologo','admin']));

    $this->view('turnos/agenda', [
        'monday'        => $monday,
        'sunday'        => $sunday,
        'slots'         => $slots,
        'agenda'        => $agenda,
        'f'             => $filtros,
        'profesionales' => $profesionales
    ]);
}


}