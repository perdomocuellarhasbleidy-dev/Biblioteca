<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/prestamo.php';
require_once __DIR__ . '/../models/libro.php';
require_once __DIR__ . '/../models/usuario.php';

class PrestamoController {
    private $db;
    private $prestamoModel;
    private $libroModel;
    private $usuarioModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conectar();
        $this->prestamoModel = new Prestamo($this->db);
        $this->libroModel = new Libro($this->db);
        $this->usuarioModel = new Usuario($this->db);
    }

    public function index($busqueda = '') {
        return $this->prestamoModel->listar($busqueda);
    }

    public function getLibrosDisponibles() {
        // En un MVC puro esto podría estar en LibroController, pero para simplicidad lo usamos aquí
        $sql = "SELECT l.idlibro, l.titulo, a.nombre AS autor 
                FROM libro l 
                LEFT JOIN autor a ON l.idautor = a.idautor 
                WHERE NOT EXISTS (
                    SELECT 1 FROM prestamo p 
                    WHERE p.idlibro = l.idlibro AND p.estado IN ('Activo', 'Vencido', 'Pendiente')
                ) ORDER BY l.titulo ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBeneficiarios() {
        return $this->usuarioModel->listarBeneficiarios();
    }

    public function manejarAccion($post, $get) {
        $error = "";
        
        // Acción: Confirmar
        if (isset($post['accion']) && $post['accion'] === 'confirmar') {
            $id = $post['idprestamo'] ?? '';
            if ($this->prestamoModel->cambiarEstado($id, 'Activo')) {
                header("Location: prestamos.php?confirmado=1");
                exit;
            }
            $error = "Error al confirmar el préstamo.";
        }

        // Acción: Rechazar
        if (isset($post['accion']) && $post['accion'] === 'rechazar') {
            $id = $post['idprestamo'] ?? '';
            if ($this->prestamoModel->cambiarEstado($id, 'Rechazado')) {
                header("Location: prestamos.php?rechazado=1");
                exit;
            }
            $error = "Error al rechazar el préstamo.";
        }

        // Acción: Eliminar
        if (isset($get['eliminar'])) {
            $id = $get['eliminar'];
            try {
                if ($this->prestamoModel->eliminar($id)) {
                    header("Location: prestamos.php?eliminado=1");
                    exit;
                }
            } catch (Exception $e) {
                $error = "No se pudo eliminar el préstamo. Puede tener registros relacionados.";
            }
        }

        // Acción: Agregar
        if (isset($post['accion']) && $post['accion'] === 'agregar') {
            $idlibro = $post['idlibro'] ?? '';
            $id_usuario = $post['id_usuario'] ?? '';
            $fecha = $post['fecha_prestamo'] ?? '';
            $estado = $post['estado'] ?? 'Activo';

            if (empty($idlibro) || empty($id_usuario) || empty($fecha)) {
                $error = "Por favor complete todos los campos.";
            } else {
                if ($this->prestamoModel->verificarLibroOcupado($idlibro)) {
                    $error = "Este libro ya se encuentra prestado o pendiente.";
                } else {
                    if ($this->prestamoModel->crear($idlibro, $id_usuario, $fecha, $estado)) {
                        header("Location: prestamos.php?registrado=1");
                        exit;
                    }
                    $error = "Error al registrar el préstamo.";
                }
            }
        }

        return $error;
    }
}
?>
