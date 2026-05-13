<?php

class Prestamo {
    private $conn;
    private $tabla = 'prestamo';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar($busqueda = '') {
        $sql = "SELECT 
                    p.idprestamo,
                    p.idlibro,
                    p.id_usuario,
                    p.fecha_prestamo,
                    p.estado,
                    l.titulo AS libro,
                    l.categoria,
                    a.nombre AS autor,
                    u.nombre AS beneficiario,
                    u.documento,
                    u.email
                FROM {$this->tabla} p
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN autor a ON l.idautor = a.idautor
                LEFT JOIN usuario u ON p.id_usuario = u.id_usuario";
        
        if (!empty($busqueda)) {
            $sql .= " WHERE l.titulo LIKE :busqueda
                       OR a.nombre LIKE :busqueda
                       OR u.nombre LIKE :busqueda
                       OR u.documento LIKE :busqueda
                       OR p.estado LIKE :busqueda
                       OR p.fecha_prestamo LIKE :busqueda
                       OR p.idprestamo LIKE :busqueda";
        }

        $sql .= " ORDER BY 
                    CASE 
                        WHEN p.estado = 'Pendiente' THEN 1
                        WHEN p.estado = 'Activo' THEN 2
                        WHEN p.estado = 'Vencido' THEN 3
                        WHEN p.estado = 'Devuelto' THEN 4
                        WHEN p.estado = 'Rechazado' THEN 5
                        ELSE 6
                    END,
                    p.idprestamo DESC";

        $stmt = $this->conn->prepare($sql);
        if (!empty($busqueda)) {
            $busquedaParam = "%$busqueda%";
            $stmt->bindParam(':busqueda', $busquedaParam);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($idlibro, $id_usuario, $fecha_prestamo, $estado = 'Activo') {
        $sql = "INSERT INTO {$this->tabla} (idlibro, id_usuario, fecha_prestamo, estado) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idlibro, $id_usuario, $fecha_prestamo, $estado]);
    }

    public function cambiarEstado($idprestamo, $nuevoEstado) {
        $sql = "UPDATE {$this->tabla} SET estado = ? WHERE idprestamo = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nuevoEstado, $idprestamo]);
    }

    public function eliminar($idprestamo) {
        $sql = "DELETE FROM {$this->tabla} WHERE idprestamo = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idprestamo]);
    }

    public function verificarLibroOcupado($idlibro) {
        $sql = "SELECT COUNT(*) FROM {$this->tabla} WHERE idlibro = ? AND estado IN ('Activo', 'Vencido', 'Pendiente')";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idlibro]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
