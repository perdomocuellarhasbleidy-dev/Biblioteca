<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/usuario.php';

class AuthController {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../views/usuarios/login.php");
            exit;
        }

        $documento = trim($_POST['documento'] ?? '');
        $password  = trim($_POST['password']  ?? '');

       
        if (empty($documento) || empty($password)) {
            $_SESSION['alert'] = [
                'icon'  => 'warning',
                'title' => 'Campos incompletos',
                'text'  => 'Debe ingresar documento y contraseña'
            ];
            header("Location: ../views/usuarios/login.php");
            exit;
        }

        $database = new Database();
        $db       = $database->conectar();

        $usuarioModel = new Usuario($db);
        $usuario      = $usuarioModel->obtenerPorDocumento($documento);

        
        if (!$usuario) {
            $_SESSION['alert'] = [
                'icon'  => 'error',
                'title' => 'Usuario no encontrado',
                'text'  => 'El documento no está registrado'
            ];
            header("Location: ../views/usuarios/login.php");
            exit;
        }

        
        $passwordValida = password_verify($password, $usuario['contraseña'])
                       || $password === $usuario['contraseña'];

        if (!$passwordValida) {
            $_SESSION['alert'] = [
                'icon'  => 'error',
                'title' => 'Contraseña incorrecta',
                'text'  => 'Verifique sus credenciales'
            ];
            header("Location: ../views/usuarios/login.php");
            exit;
        }

        
        session_regenerate_id(true);

        $_SESSION['usuario'] = [
    'id_usuario' => $usuario['id_usuario'],
    'nombre'     => $usuario['nombre'],
    'email'      => $usuario['email'],
    'id_rol'     => $usuario['id_rol'],
    'rol'        => strtolower($usuario['rol']) 
];
        
        switch ($usuario['id_rol']) {
            case 1:
                header("Location: ../views/dashboard/bibliotecario.php");
                exit;

            case 2:
                header("Location: ../views/dashboard/beneficiario.php");
                exit;

            default:
                $_SESSION['alert'] = [
                    'icon'  => 'error',
                    'title' => 'Rol no válido',
                    'text'  => 'No se pudo determinar el acceso del usuario'
                ];
                header("Location: ../views/usuarios/login.php");
                exit;
        }
    }

   
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: ../views/usuarios/login.php");
        exit;
    }
}

$controller = new AuthController();
$accion     = $_GET['accion'] ?? 'login';

if ($accion === 'logout') {
    $controller->logout();
} else {
    $controller->login();
}
?>