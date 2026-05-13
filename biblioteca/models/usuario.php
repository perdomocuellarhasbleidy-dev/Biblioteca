<?php

class Usuario {

    private $conn;
    private $tabla = 'usuario';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerPorDocumento($documento) {
        $query = "SELECT u.id_usuario,
                         u.nombre,
                         u.documento,
                         u.email,
                         u.`contraseña`,
                         u.id_rol,
                         r.descripcion AS rol
                  FROM {$this->tabla} u
                  INNER JOIN rol r ON u.id_rol = r.id_rol
                  WHERE u.documento = :documento
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':documento', $documento, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function existeEmail($email) {
        $query = "SELECT id_usuario FROM {$this->tabla}
                  WHERE email = :email LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function existeDocumento($documento) {
        $query = "SELECT id_usuario FROM {$this->tabla}
                  WHERE documento = :documento LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(':documento', $documento, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function registrar($nombre, $documento, $telefono, $email, $passwordHash) {
        $query = "INSERT INTO {$this->tabla}
                    (nombre, documento, telefono, email, `contraseña`, id_rol)
                  VALUES
                    (:nombre, :documento, :telefono, :email, :contrasena, :id_rol)";

        $id_rol = 2;

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre',     $nombre,       PDO::PARAM_STR);
        $stmt->bindParam(':documento',  $documento,    PDO::PARAM_STR);
        $stmt->bindParam(':telefono',   $telefono,     PDO::PARAM_STR);
        $stmt->bindParam(':email',      $email,        PDO::PARAM_STR);
        $stmt->bindParam(':contrasena', $passwordHash, PDO::PARAM_STR);
        $stmt->bindParam(':id_rol',     $id_rol,       PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function listarBeneficiarios() {
        $query = "SELECT * FROM {$this->tabla} WHERE id_rol = 2 ORDER BY id_usuario DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>