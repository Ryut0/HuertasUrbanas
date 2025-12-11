<?php

class Huerta extends Model {

    protected $table = "huerta";

    public function create($data) {
        $sql = "INSERT INTO huerta (nombre, ubicacion, estado) VALUES (:nombre, :ubicacion, 1)";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([
            ':nombre' => htmlspecialchars($data['nombre']),
            ':ubicacion' => htmlspecialchars($data['ubicacion'])
        ]);
    }

    public function updateRecord($id, $data) {
        $sql = "UPDATE huerta SET nombre=:nombre, ubicacion=:ubicacion WHERE id=:id";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([
            ':nombre' => htmlspecialchars($data['nombre']),
            ':ubicacion' => htmlspecialchars($data['ubicacion']),
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db()->prepare("UPDATE huerta SET estado = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function forceDelete($id) {
        $stmt = $this->db()->prepare("DELETE FROM huerta WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
