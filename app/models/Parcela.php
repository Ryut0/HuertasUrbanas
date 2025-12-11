<?php

class Parcela extends Model {

    protected $table = "parcela";

    public function create($data) {
        $sql = "INSERT INTO parcela (id_huerta, nombre, estado) 
                VALUES (:id_huerta, :nombre, 1)";
        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':id_huerta' => $data['id_huerta'],
            ':nombre' => htmlspecialchars($data['nombre'])
        ]);
    }

    public function updateRecord($id, $data) {
        $sql = "UPDATE parcela SET id_huerta=:id_huerta, nombre=:nombre WHERE id=:id";
        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':id_huerta' => $data['id_huerta'],
            ':nombre' => htmlspecialchars($data['nombre']),
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db()->prepare("UPDATE parcela SET estado=0 WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function forceDelete($id) {
        $stmt = $this->db()->prepare("DELETE FROM parcela WHERE id=?");
        return $stmt->execute([$id]);
    }
}
