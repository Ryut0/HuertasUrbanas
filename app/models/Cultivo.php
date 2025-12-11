<?php

class Cultivo extends Model {

    protected $table = "cultivo";

    public function create($data) {
        $sql = "INSERT INTO cultivo (id_parcela, id_planta, fecha_siembra, estado)
                VALUES (:id_parcela, :id_planta, :fecha_siembra, 1)";
        
        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':id_parcela' => $data['id_parcela'],
            ':id_planta' => $data['id_planta'],
            ':fecha_siembra' => $data['fecha_siembra']
        ]);
    }

    public function updateRecord($id, $data) {
        $sql = "UPDATE cultivo SET 
                id_parcela=:id_parcela, 
                id_planta=:id_planta, 
                fecha_siembra=:fecha_siembra
                WHERE id=:id";

        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':id_parcela' => $data['id_parcela'],
            ':id_planta' => $data['id_planta'],
            ':fecha_siembra' => $data['fecha_siembra'],
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db()->prepare("UPDATE cultivo SET estado=0 WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function forceDelete($id) {
        $stmt = $this->db()->prepare("DELETE FROM cultivo WHERE id=?");
        return $stmt->execute([$id]);
    }
}
