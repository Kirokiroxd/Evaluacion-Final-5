<?php

class Cliente extends Model {

    public function getOrCreate($data) {
        if (!empty($data['documento'])) {
            $stmt = $this->db->prepare("SELECT id FROM clientes WHERE documento = ? LIMIT 1");
            $stmt->execute([$data['documento']]);
            $c = $stmt->fetch();
            if ($c) return $c['id'];
        }
        if (!empty($data['email'])) {
            $stmt = $this->db->prepare("SELECT id FROM clientes WHERE email = ? LIMIT 1");
            $stmt->execute([$data['email']]);
            $c = $stmt->fetch();
            if ($c) return $c['id'];
        }
        $stmt = $this->db->prepare("INSERT INTO clientes (nombre, documento, telefono, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data['nombre'], $data['documento'], $data['telefono'], $data['email']]);
        return $this->db->lastInsertId();
    }

    public function updateCliente($id, $data) {
        $stmt = $this->db->prepare("UPDATE clientes SET nombre=?, documento=?, telefono=?, email=? WHERE id=?");
        $stmt->execute([$data['nombre'], $data['documento'], $data['telefono'], $data['email'], $id]);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
