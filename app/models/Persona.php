<?php

class Persona extends Model {

    protected $table = "persona";

    public function create($data) {
        $sql = "INSERT INTO persona (nombre, estado) VALUES (:nombre, 1)";
        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':nombre' => htmlspecialchars($data['nombre'])
        ]);
    }

    public function updateRecord($id, $data) {
        $sql = "UPDATE persona SET nombre=:nombre WHERE id=:id";
        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':nombre' => htmlspecialchars($data['nombre']),
            ':id' => $id
        ]);
    }

    public function delete($id) {
        return $this->db()->prepare("UPDATE persona SET estado=0 WHERE id=?")->execute([$id]);
    }

    public function forceDelete($id) {
        return $this->db()->prepare("DELETE FROM persona WHERE id=?")->execute([$id]);
    }
}
