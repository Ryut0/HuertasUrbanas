<?php

class User extends Model {

    protected $table = "usuarios";

    public function findByEmail($email) {
        $stmt = $this->db()->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO usuarios (nombre, email, password, id_rol, estado)
                VALUES (:nombre, :email, :password, :id_rol, 1)";

        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            ':nombre' => htmlspecialchars($data['nombre']),
            ':email' => htmlspecialchars($data['email']),
            ':password' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':id_rol' => $data['id_rol']
        ]);
    }
}
