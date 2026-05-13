<?php

class Libro {
    private $conn;
    private $tabla = 'libro';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT l.*, a.nombre AS autor 
                  FROM {$this->tabla} l 
                  LEFT JOIN autor a ON l.idautor = a.idautor 
                  ORDER BY l.titulo ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $query = "SELECT l.*, a.nombre AS autor 
                  FROM {$this->tabla} l 
                  LEFT JOIN autor a ON l.idautor = a.idautor 
                  WHERE l.idlibro = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($datos) {
        $query = "INSERT INTO {$this->tabla} (titulo, idautor, categoria, stock, imagen) 
                  VALUES (:titulo, :idautor, :categoria, :stock, :imagen)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':titulo', $datos['titulo']);
        $stmt->bindParam(':idautor', $datos['idautor']);
        $stmt->bindParam(':categoria', $datos['categoria']);
        $stmt->bindParam(':stock', $datos['stock']);
        $stmt->bindParam(':imagen', $datos['imagen']);
        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $query = "UPDATE {$this->tabla} 
                  SET titulo = :titulo, idautor = :idautor, categoria = :categoria, stock = :stock, imagen = :imagen 
                  WHERE idlibro = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':titulo', $datos['titulo']);
        $stmt->bindParam(':idautor', $datos['idautor']);
        $stmt->bindParam(':categoria', $datos['categoria']);
        $stmt->bindParam(':stock', $datos['stock']);
        $stmt->bindParam(':imagen', $datos['imagen']);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $query = "DELETE FROM {$this->tabla} WHERE idlibro = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
