<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/multa.php';
require_once __DIR__ . '/../models/prestamo.php';

class MultaController {
    private $db;
    private $multaModel;
    private $prestamoModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conectar();
        $this->multaModel = new Multa($this->db);
        $this->prestamoModel = new Prestamo($this->db);
    }

    public function index($busqueda = '') {
        return $this->multaModel->listar($busqueda);
    }

    public function getPrestamosSelect() {
        // Obtenemos préstamos con info extendida para el select de multas
        $sql = "SELECT p.idprestamo, l.titulo AS libro, u.nombre AS beneficiario, u.documento 
                FROM prestamo p 
                LEFT JOIN libro l ON p.idlibro = l.idlibro 
                LEFT JOIN usuario u ON p.id_usuario = u.id_usuario 
                ORDER BY p.idprestamo DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerMulta($id) {
        return $this->multaModel->obtenerPorId($id);
    }

    public function manejarAccion($post, $get) {
        $error = "";

        // Acción: Eliminar
        if (isset($get['eliminar'])) {
            $id = $get['eliminar'];
            if ($this->multaModel->eliminar($id)) {
                header("Location: multas.php?eliminado=1");
                exit;
            }
            $error = "No se pudo eliminar la multa.";
        }

        // Acción: Agregar o Editar
        if (isset($post['accion'])) {
            $idprestamo = $post['idprestamo'] ?? '';
            $motivo = $post['motivo'] ?? '';
            $fecha = $post['fecha'] ?? '';
            $valor = $post['valor'] ?? '';
            $idmulta = $post['idmulta'] ?? '';

            if (empty($idprestamo) || empty($motivo) || empty($fecha) || empty($valor)) {
                $error = "Por favor, complete todos los campos.";
            } else {
                if ($post['accion'] === 'editar') {
                    if ($this->multaModel->actualizar($idmulta, $idprestamo, $motivo, $fecha, $valor)) {
                        header("Location: multas.php?actualizado=1");
                        exit;
                    }
                } else {
                    if ($this->multaModel->crear($idprestamo, $motivo, $fecha, $valor)) {
                        header("Location: multas.php?registrado=1");
                        exit;
                    }
                }
                $error = "Error al procesar la multa.";
            }
        }

        return $error;
    }
}
?>
