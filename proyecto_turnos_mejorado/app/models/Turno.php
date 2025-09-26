<?php

class Turno extends Model {

    public function getAllForUser($id_usuario) {
        $stmt = $this->db->prepare("SELECT t.*, c.nombre AS cliente, u.nombre AS profesional
                                    FROM turnos t
                                    JOIN clientes c ON c.id = t.id_cliente
                                    JOIN usuarios u ON u.id = t.id_usuario
                                    WHERE t.id_usuario = ?
                                    ORDER BY t.fecha DESC, t.hora DESC");
        $stmt->execute([$id_usuario]);
        return $stmt->fetchAll();
    }

    public function getAll() {
        $sql = "SELECT t.*, c.nombre AS cliente, u.nombre AS profesional
                FROM turnos t
                JOIN clientes c ON c.id = t.id_cliente
                JOIN usuarios u ON u.id = t.id_usuario
                ORDER BY t.fecha DESC, t.hora DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM turnos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO turnos (id_usuario, id_cliente, fecha, hora, estado, observacion)
                                    VALUES (?, ?, ?, ?, 'pendiente', ?)");
        $stmt->execute([
            $data['id_usuario'], $data['id_cliente'],
            $data['fecha'], $data['hora'], $data['observacion']
        ]);
        return $this->db->lastInsertId();
    }

    public function updateTurno($id, $data) {
        $stmt = $this->db->prepare("UPDATE turnos SET id_usuario=?, id_cliente=?, fecha=?, hora=?, observacion=? WHERE id=?");
        $stmt->execute([
            $data['id_usuario'], $data['id_cliente'],
            $data['fecha'], $data['hora'], $data['observacion'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM turnos WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function updateEstado($id, $estado) {
        $stmt = $this->db->prepare("UPDATE turnos SET estado = ? WHERE id = ?");
        $stmt->execute([$estado, $id]);
    }
    public function filtrar(array $f = []) {
    $sql = "SELECT t.*, c.nombre AS cliente, u.nombre AS profesional
            FROM turnos t
            JOIN clientes c ON c.id = t.id_cliente
            JOIN usuarios u ON u.id = t.id_usuario
            WHERE 1=1";
    $params = [];

    if (!empty($f['fecha_desde'])) {
        $sql .= " AND t.fecha >= ?";
        $params[] = $f['fecha_desde'];
    }
    if (!empty($f['fecha_hasta'])) {
        $sql .= " AND t.fecha <= ?";
        $params[] = $f['fecha_hasta'];
    }
    if (!empty($f['estado'])) {
        $sql .= " AND t.estado = ?";
        $params[] = $f['estado'];
    }
    if (!empty($f['id_usuario'])) {
        $sql .= " AND t.id_usuario = ?";
        $params[] = (int)$f['id_usuario'];
    }
    if (!empty($f['cliente'])) {
        // Busca por nombre, email o documento
        $sql .= " AND (c.nombre LIKE ? OR c.email LIKE ? OR c.documento LIKE ?)";
        $like = '%' . $f['cliente'] . '%';
        array_push($params, $like, $like, $like);
    }

    $sql .= " ORDER BY t.fecha DESC, t.hora DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
public function autoTransitionOverdue(callable $onHistory) : array {
    // Busca turnos vencidos hace 15 min en estados pendientes/confirmados
    $sql = "SELECT id, estado FROM turnos
            WHERE estado IN ('pendiente','confirmado')
              AND TIMESTAMP(fecha, hora) <= (NOW() - INTERVAL 15 MINUTE)";
    $rows = $this->db->query($sql)->fetchAll();

    $cPend = 0; $cConf = 0;

    foreach ($rows as $r) {
        $id = (int)$r['id'];
        if ($r['estado'] === 'pendiente') {
            // => CANCELADO
            $stmt = $this->db->prepare("UPDATE turnos SET estado='cancelado' WHERE id=?");
            $stmt->execute([$id]);
            // callback para registrar historial
            $onHistory($id, 'cancelado', 'Auto: turno pendiente vencido (>15 min) ⇒ cancelado');
            $cPend++;
        } elseif ($r['estado'] === 'confirmado') {
            // => COMPLETADO
            $stmt = $this->db->prepare("UPDATE turnos SET estado='completado' WHERE id=?");
            $stmt->execute([$id]);
            $onHistory($id, 'completado', 'Auto: turno confirmado vencido (>15 min) ⇒ completado');
            $cConf++;
        }
    }
    return ['pendiente_cancelado' => $cPend, 'confirmado_completado' => $cConf];
}


}
