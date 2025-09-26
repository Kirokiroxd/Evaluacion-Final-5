<?php

class HistorialTurno extends Model {

    public function registrar($id_turno, $accion, $descripcion = null) {
        $stmt = $this->db->prepare("INSERT INTO historial_turnos (id_turno, accion, descripcion)
                                    VALUES (?, ?, ?)");
        $stmt->execute([$id_turno, $accion, $descripcion]);
    }

    /**
     * Lista historial con filtros opcionales.
     * $f = [
     *   'rol_profesional' => 'profesor' | 'psicologo', // filtra por "local" vía rol del profesional
     *   'id_usuario'      => (int),                    // filtra por profesional específico
     *   'fecha_desde'     => 'YYYY-MM-DD',
     *   'fecha_hasta'     => 'YYYY-MM-DD',
     * ]
     */
    public function listar(array $f = []) {
        $sql = "SELECT 
                    h.*,
                    t.fecha, 
                    t.hora, 
                    t.estado AS estado_turno,
                    u.id     AS id_profesional,
                    u.nombre AS profesional, 
                    u.rol    AS rol_profesional,
                    c.nombre AS cliente
                FROM historial_turnos h
                JOIN turnos   t ON t.id = h.id_turno
                JOIN usuarios u ON u.id = t.id_usuario
                JOIN clientes c ON c.id = t.id_cliente
                WHERE 1=1";
        $params = [];

        // Filtro por 'local' usando rol del profesional
        if (!empty($f['rol_profesional'])) {
            $sql .= " AND u.rol = ?";
            $params[] = $f['rol_profesional'];
        }

        // Filtro por profesional específico
        if (!empty($f['id_usuario'])) {
            $sql .= " AND u.id = ?";
            $params[] = (int)$f['id_usuario'];
        }

        // Rango de fechas del evento de historial (si tu columna se llama distinto, ajústalo)
        if (!empty($f['fecha_desde'])) {
            $sql .= " AND h.fecha >= ?";
            $params[] = $f['fecha_desde'];
        }
        if (!empty($f['fecha_hasta'])) {
            $sql .= " AND h.fecha <= ?";
            $params[] = $f['fecha_hasta'];
        }

        $sql .= " ORDER BY h.fecha DESC, h.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Alias para compatibilidad con lo que ya tenías
    public function all() {
        return $this->listar();
    }
}
