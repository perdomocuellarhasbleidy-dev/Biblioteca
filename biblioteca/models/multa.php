<?php

class Multa {
    private $conn;
    private $tabla = 'multa';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar($busqueda = '') {
        $sql = "SELECT 
                    m.idmulta,
                    m.idprestamo,
                    m.motivo,
                    m.fecha,
                    m.valor,
                    p.fecha_prestamo,
                    p.estado AS estado_prestamo,
                    l.titulo AS libro,
                    u.nombre AS beneficiario,
                    u.documento
                FROM {$this->tabla} m
                LEFT JOIN prestamo p ON m.idprestamo = p.idprestamo
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN usuario u ON p.id_usuario = u.id_usuario";
        
        if (!empty($busqueda)) {
            $sql .= " WHERE m.motivo LIKE :busqueda
                       OR m.fecha LIKE :busqueda
                       OR m.valor LIKE :busqueda
                       OR m.idmulta LIKE :busqueda
                       OR m.idprestamo LIKE :busqueda
                       OR l.titulo LIKE :busqueda
                       OR u.nombre LIKE :busqueda
                       OR u.documento LIKE :busqueda";
        }

        $sql .= " ORDER BY m.idmulta DESC";

        $stmt = $this->conn->prepare($sql);
        if (!empty($busqueda)) {
            $busquedaParam = "%$busqueda%";
            $stmt->bindParam(':busqueda', $busquedaParam);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM {$this->tabla} WHERE idmulta = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($idprestamo, $motivo, $fecha, $valor) {
        $sql = "INSERT INTO {$this->tabla} (idprestamo, motivo, fecha, valor) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idprestamo, $motivo, $fecha, $valor]);
    }

    public function actualizar($idmulta, $idprestamo, $motivo, $fecha, $valor) {
        $sql = "UPDATE {$this->tabla} SET idprestamo = ?, motivo = ?, fecha = ?, valor = ? WHERE idmulta = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idprestamo, $motivo, $fecha, $valor, $idmulta]);
    }

    public function eliminar($idmulta) {
        $sql = "DELETE FROM {$this->tabla} WHERE idmulta = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idmulta]);
    }
}
?>
