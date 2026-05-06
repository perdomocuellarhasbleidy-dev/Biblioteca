<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

$database = new Database();
$db       = $database->conectar();
$usuarioModel = new Usuario($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre             = trim($_POST['nombre']             ?? '');
    $documento          = trim($_POST['documento']          ?? '');
    $telefono           = trim($_POST['telefono']           ?? '');
    $email              = trim($_POST['email']              ?? '');
    $password           = trim($_POST['password']           ?? '');
    $confirmar_password = trim($_POST['confirmar_password'] ?? '');

    if (empty($nombre) || empty($documento) || empty($email) || empty($password)) {
        $_SESSION['alert'] = [
            'icon'  => 'warning',
            'title' => 'Campos incompletos',
            'text'  => 'Todos los campos son obligatorios'
        ];
        header("Location: ../views/usuarios/registre.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['alert'] = [
            'icon'  => 'error',
            'title' => 'Correo inválido',
            'text'  => 'Ingrese un correo electrónico válido'
        ];
        header("Location: ../views/usuarios/registre.php");
        exit;
    }

    if (strlen($password) < 6) {
        $_SESSION['alert'] = [
            'icon'  => 'warning',
            'title' => 'Contraseña muy corta',
            'text'  => 'La contraseña debe tener mínimo 6 caracteres'
        ];
        header("Location: ../views/usuarios/registre.php");
        exit;
    }

    if ($password !== $confirmar_password) {
        $_SESSION['alert'] = [
            'icon'  => 'warning',
            'title' => 'Contraseñas no coinciden',
            'text'  => 'Verifique que ambas contraseñas sean iguales'
        ];
        header("Location: ../views/usuarios/registre.php");
        exit;
    }

    if ($usuarioModel->existeEmail($email)) {
        $_SESSION['alert'] = [
            'icon'  => 'error',
            'title' => 'Correo ya registrado',
            'text'  => 'Este correo ya tiene una cuenta asociada'
        ];
        header("Location: ../views/usuarios/registre.php");
        exit;
    }

    if ($usuarioModel->existeDocumento($documento)) {
        $_SESSION['alert'] = [
            'icon'  => 'error',
            'title' => 'Documento ya registrado',
            'text'  => 'Este documento ya tiene una cuenta asociada'
        ];
        header("Location: ../views/usuarios/registre.php");
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $resultado    = $usuarioModel->registrar($nombre, $documento, $telefono, $email, $passwordHash);

    if ($resultado) {
        $_SESSION['alert'] = [
            'icon'  => 'success',
            'title' => '¡Cuenta creada!',
            'text'  => 'Tu cuenta fue creada exitosamente. Inicia sesión.'
        ];
        header("Location: ../views/usuarios/login.php");
        exit;
    } else {
        $_SESSION['alert'] = [
            'icon'  => 'error',
            'title' => 'Error al registrar',
            'text'  => 'Ocurrió un error. Intente de nuevo.'
        ];
        header("Location: ../views/usuarios/registre.php");
        exit;
    }

} else {
    header("Location: ../views/usuarios/registre.php");
    exit;
}
?>