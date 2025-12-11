<?php

class Participacion extends Model {

    protected $table = "participacion";

    public function create($data) {
        $sql = "INSERT INTO participacion (id_persona, id_huerta, estado)
                VALUES (:id_persona, :id_huerta, 1)";
        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':id_persona' => $data['id_persona'],
            ':id_huerta' => $data['id_huerta']
        ]);
    }

    public function updateRecord($id, $data) {
        $sql = "UPDATE participacion SET 
                id_persona=:id_persona,
                id_huerta=:id_huerta
                WHERE id=:id";

        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':id_persona' => $data['id_persona'],
            ':id_huerta' => $data['id_huerta'],
            ':id' => $id
        ]);
    }

    public function delete($id) {
        return $this->db()->prepare("UPDATE participacion SET estado=0 WHERE id=?")->execute([$id]);
    }

    public function forceDelete($id) {
        return $this->db()->prepare("DELETE FROM participacion WHERE id=?")->execute([$id]);
    }
}
