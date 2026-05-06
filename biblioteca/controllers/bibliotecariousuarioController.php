<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/usuario.php';


if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'Bibliotecario') {
    header("Location: ../views/usuarios/login.php");
    exit;
}

class BibliotecarioUsuarioController {
    private $usuarioModel;

    public function __construct() {
        $database = new Database();
        $db = $database->conectar();
        $this->usuarioModel = new Usuario($db);
    }

   
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../views/dashboard/bibliotecario.php");
            exit;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $documento = trim($_POST['documento'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $id_rol = $_POST['id_rol'] ?? 2;

        if (empty($nombre) || empty($documento) || empty($password)) {
            $this->alert('warning', 'Campos incompletos', 'Complete los campos obligatorios');
            header("Location: ../views/dashboard/bibliotecaario.php");
            exit;
        }

        if ($this->usuarioModel->existeCorreo($email)) {
            $this->alert('error', 'Error', 'El correo ya existe');
            header("Location: ../views/dashboard/bibliotecario.php");
            exit;
        }

        $datos = [
            'nombre' => $nombre,
            'documento' => $documento,
            'telefono' => $telefono,
            'email' => $email,
            'contraseña' => $password,
            'id_rol' => $id_rol
        ];

        $ok = $this->usuarioModel->registrar($datos);

        $this->alert(
            $ok ? 'success' : 'error',
            $ok ? 'Éxito' : 'Error',
            $ok ? 'Usuario creado correctamente' : 'No se pudo crear'
        );

        header("Location: ../views/dashboard/bibliotecario.php");
        exit;
    }

   
    public function editar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../views/dashboard/bibliotecaario.php");
            exit;
        }

        $id = $_POST['id_usuario'] ?? null;

        if (!$id) {
            $this->alert('error', 'Error', 'ID inválido');
            header("Location: ../views/dashboard/bibliotecario.php");
            exit;
        }

        $datos = [
            'nombre' => trim($_POST['nombre']),
            'documento' => trim($_POST['documento']),
            'telefono' => trim($_POST['telefono']),
            'id_rol' => $_POST['id_rol']
        ];

        if (!empty($_POST['password'])) {
            $datos['contraseña'] = $_POST['password'];
        }

        $ok = $this->usuarioModel->actualizar($id, $datos);

        $this->alert(
            $ok ? 'success' : 'error',
            'Resultado',
            $ok ? 'Actualizado correctamente' : 'Error al actualizar'
        );

        header("Location: ../views/dashboard/bibliotecario.php");
        exit;
    }

    public function eliminar() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $this->alert('error', 'Error', 'ID inválido');
            header("Location: ../views/dashboard/bibliotecario.php");
            exit;
        }

        $ok = $this->usuarioModel->eliminar($id);

        $this->alert(
            $ok ? 'success' : 'error',
            'Resultado',
            $ok ? 'Usuario eliminado' : 'Error al eliminar'
        );

        header("Location: ../views/dashboard/bibliotecario.php");
        exit;
    }

    private function alert($icon, $title, $text) {
        $_SESSION['alert'] = compact('icon', 'title', 'text');
    }
}


$controller = new BibliotecarioUsuarioController();
$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'crear':
        $controller->crear();
        break;
    case 'editar':
        $controller->editar();
        break;
    case 'eliminar':
        $controller->eliminar();
        break;
    default:
        header("Location: ../views/dashboard/bibliotecario.php");
        exit;
}
?>