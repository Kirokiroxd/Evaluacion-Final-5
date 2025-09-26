<?php

class Usuario extends Model {

    public function all() {
        return $this->db->query("SELECT * FROM usuarios ORDER BY id DESC")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO usuarios (nombre, email, password, rol, id_local, activo)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'], $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['rol'], $data['id_local'], $data['activo']
        ]);
    }

    public function updateUser($id, $data) {
        if (!empty($data['password'])) {
            $sql = "UPDATE usuarios SET nombre=?, email=?, password=?, rol=?, id_local=?, activo=? WHERE id=?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $data['nombre'], $data['email'], password_hash($data['password'], PASSWORD_BCRYPT),
                $data['rol'], $data['id_local'], $data['activo'], $id
            ]);
        } else {
            $sql = "UPDATE usuarios SET nombre=?, email=?, rol=?, id_local=?, activo=? WHERE id=?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $data['nombre'], $data['email'],
                $data['rol'], $data['id_local'], $data['activo'], $id
            ]);
        }
    }

    public function toggleActivo($id) {
        $u = $this->find($id);
        $nuevo = $u['activo'] ? 0 : 1;
        $stmt = $this->db->prepare("UPDATE usuarios SET activo = ? WHERE id = ?");
        return $stmt->execute([$nuevo, $id]);
    }
}
