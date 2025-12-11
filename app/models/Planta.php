<?php
class Planta extends Model {
    protected $table = "planta";

    // MÉTODO PARA OBTENER TODAS LAS PLANTAS ACTIVAS
    public function getAll() {
        $stmt = $this->db()->prepare("SELECT * FROM planta WHERE estado = 1 ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // MÉTODO PARA BUSCAR POR ID
    public function findById($id) {
        $stmt = $this->db()->prepare("SELECT * FROM planta WHERE id = ? AND estado = 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // MÉTODO PARA CREAR
    public function create($data) {
        $sql = "INSERT INTO planta (nombre, tipo_ciclo, estado)
                VALUES (:nombre, :tipo_ciclo, 1)";
        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':nombre' => htmlspecialchars($data['nombre']),
            ':tipo_ciclo' => $data['tipo_ciclo']
        ]);
    }

    // MÉTODO PARA ACTUALIZAR
    public function updateRecord($id, $data) {
        $sql = "UPDATE planta SET nombre=:nombre, tipo_ciclo=:tipo_ciclo WHERE id=:id";
        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':nombre' => htmlspecialchars($data['nombre']),
            ':tipo_ciclo' => $data['tipo_ciclo'],
            ':id' => $id
        ]);
    }

    // ELIMINACIÓN LÓGICA
    public function delete($id) {
        $stmt = $this->db()->prepare("UPDATE planta SET estado=0 WHERE id=?");
        return $stmt->execute([$id]);
    }

    // ELIMINACIÓN FÍSICA
    public function forceDelete($id) {
        $stmt = $this->db()->prepare("DELETE FROM planta WHERE id=?");
        return $stmt->execute([$id]);
    }
}