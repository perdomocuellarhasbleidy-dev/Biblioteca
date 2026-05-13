<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/libro.php';

class LibroController {
    private $db;
    private $libroModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conectar();
        $this->libroModel = new Libro($this->db);
    }

    public function index($buscar = '', $categoriaFiltro = '') {
        // Adaptamos la lógica de búsqueda compleja de la vista original
        $condiciones = [];
        $parametros = [];

        if ($buscar !== '') {
            $condiciones[] = "(l.titulo LIKE :buscar OR l.categoria LIKE :buscar OR a.nombre LIKE :buscar OR CAST(l.`año_publicacion` AS CHAR) LIKE :buscar)";
            $parametros[':buscar'] = "%$buscar%";
        }

        if ($categoriaFiltro !== '') {
            $condiciones[] = "l.categoria = :categoria";
            $parametros[':categoria'] = $categoriaFiltro;
        }

        $where = count($condiciones) > 0 ? "WHERE " . implode(" AND ", $condiciones) : "";

        $sql = "SELECT l.idlibro, l.idautor, l.titulo, l.categoria, l.`año_publicacion` AS anio_publicacion, a.nombre AS autor, a.nacionalidad,
                (SELECT COUNT(*) FROM prestamo p WHERE p.idlibro = l.idlibro AND LOWER(p.estado) IN ('activo', 'vencido', 'prestado')) AS ocupado
                FROM libro l INNER JOIN autor a ON l.idautor = a.idautor $where ORDER BY l.idlibro DESC";

        $stmt = $this->db->prepare($sql);
        foreach ($parametros as $clave => $valor) {
            $stmt->bindValue($clave, $valor);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategorias() {
        $sql = "SELECT DISTINCT categoria FROM libro WHERE categoria IS NOT NULL AND categoria != '' ORDER BY categoria ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAutores() {
        $sql = "SELECT idautor, nombre, nacionalidad FROM autor ORDER BY idautor ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerLibro($id) {
        $sql = "SELECT idlibro, idautor, titulo, categoria, `año_publicacion` AS anio_publicacion FROM libro WHERE idlibro = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function manejarAccion($post) {
        if (!isset($post['accion'])) return;

        $accion = $post['accion'];

        if ($accion === 'guardar' || $accion === 'actualizar') {
            $idlibro = intval($post['idlibro'] ?? 0);
            $titulo = trim($post['titulo'] ?? '');
            $categoria = trim($post['categoria'] ?? '');
            $anio = trim($post['anio_publicacion'] ?? '');
            $idautor = intval($post['idautor'] ?? 0);

            if ($titulo === '' || $categoria === '' || $idautor <= 0) {
                $_SESSION['mensaje_libro'] = "Debes completar los campos obligatorios.";
                $_SESSION['tipo_mensaje_libro'] = "warning";
                header("Location: libro.php"); exit;
            }

            if ($anio === '') $anio = null;

            try {
                if ($accion === 'guardar') {
                    $stmt = $this->db->prepare("INSERT INTO libro (idautor, titulo, categoria, `año_publicacion`) VALUES (:idautor, :titulo, :categoria, :anio)");
                } else {
                    $stmt = $this->db->prepare("UPDATE libro SET idautor = :idautor, titulo = :titulo, categoria = :categoria, `año_publicacion` = :anio WHERE idlibro = :idlibro");
                    $stmt->bindValue(':idlibro', $idlibro, PDO::PARAM_INT);
                }
                $stmt->bindValue(':idautor', $idautor, PDO::PARAM_INT);
                $stmt->bindValue(':titulo', $titulo);
                $stmt->bindValue(':categoria', $categoria);
                $stmt->bindValue(':anio', $anio);
                $stmt->execute();

                $_SESSION['mensaje_libro'] = ($accion === 'guardar' ? "Libro guardado" : "Libro actualizado") . " correctamente.";
                $_SESSION['tipo_mensaje_libro'] = "success";
            } catch (Exception $e) {
                $_SESSION['mensaje_libro'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje_libro'] = "danger";
            }
            header("Location: libro.php"); exit;
        }

        if ($accion === 'eliminar') {
            $idlibro = intval($post['idlibro'] ?? 0);
            try {
                $stmt = $this->db->prepare("DELETE FROM libro WHERE idlibro = :idlibro");
                $stmt->bindValue(':idlibro', $idlibro, PDO::PARAM_INT);
                $stmt->execute();
                $_SESSION['mensaje_libro'] = "Libro eliminado correctamente.";
                $_SESSION['tipo_mensaje_libro'] = "success";
            } catch (Exception $e) {
                $_SESSION['mensaje_libro'] = "Error al eliminar: " . $e->getMessage();
                $_SESSION['tipo_mensaje_libro'] = "danger";
            }
            header("Location: libro.php"); exit;
        }
    }
}
?>
