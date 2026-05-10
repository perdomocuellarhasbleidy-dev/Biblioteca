<?php
session_start();

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->conectar();

/* ============================================================
   CERRAR SESIÓN
============================================================ */
if (isset($_GET['accion']) && $_GET['accion'] === 'logout') {
    session_destroy();
    header("Location: ../views/usuarios/login.php");
    exit;
}

/* ============================================================
   VALIDAR LOGIN
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $documento = trim($_POST['documento'] ?? '');
    $password  = trim($_POST['password'] ?? '');

    if (empty($documento) || empty($password)) {
        $_SESSION['alert'] = [
            'icon'  => 'warning',
            'title' => 'Campos incompletos',
            'text'  => 'Ingrese documento y contraseña'
        ];

        header("Location: ../views/usuarios/login.php");
        exit;
    }

    try {

        /*
            No usamos JOIN con rol porque en tu base de datos
            el error decía que no existía r.nombre.
            Entonces trabajamos directamente con id_rol.
        */
        $sql = "SELECT 
                    id_usuario,
                    nombre,
                    documento,
                    telefono,
                    email,
                    contraseña,
                    id_rol
                FROM usuario
                WHERE documento = ?
                LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute([$documento]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            $_SESSION['alert'] = [
                'icon'  => 'error',
                'title' => 'Usuario no encontrado',
                'text'  => 'El documento ingresado no está registrado'
            ];

            header("Location: ../views/usuarios/login.php");
            exit;
        }

        /* ============================================================
           VALIDAR CONTRASEÑA
           Sirve para:
           1. Contraseñas nuevas con password_hash()
           2. Contraseñas viejas guardadas como texto normal
        ============================================================ */
        $claveGuardada = $usuario['contraseña'];
        $passwordCorrecta = false;

        // Caso 1: contraseña encriptada
        if (password_verify($password, $claveGuardada)) {
            $passwordCorrecta = true;
        }

        // Caso 2: contraseña guardada como texto normal
        if ($password === $claveGuardada) {
            $passwordCorrecta = true;

            // Convertir automáticamente a contraseña segura
            $nuevoHash = password_hash($password, PASSWORD_DEFAULT);

            $sqlUpdate = "UPDATE usuario 
                          SET contraseña = ? 
                          WHERE id_usuario = ?";

            $stmtUpdate = $db->prepare($sqlUpdate);
            $stmtUpdate->execute([
                $nuevoHash,
                $usuario['id_usuario']
            ]);
        }

        if (!$passwordCorrecta) {
            $_SESSION['alert'] = [
                'icon'  => 'error',
                'title' => 'Contraseña incorrecta',
                'text'  => 'Verifique su contraseña e intente nuevamente'
            ];

            header("Location: ../views/usuarios/login.php");
            exit;
        }

        /* ============================================================
           DEFINIR ROL SEGÚN id_rol
           id_rol = 1 -> bibliotecario
           id_rol = 2 -> usuario / beneficiario
        ============================================================ */
        if ($usuario['id_rol'] == 1) {
            $rol = 'bibliotecario';
        } elseif ($usuario['id_rol'] == 2) {
            $rol = 'usuario';
        } else {
            $_SESSION['alert'] = [
                'icon'  => 'error',
                'title' => 'Rol no válido',
                'text'  => 'El usuario no tiene un rol permitido'
            ];

            header("Location: ../views/usuarios/login.php");
            exit;
        }

        /* ============================================================
           GUARDAR SESIÓN
        ============================================================ */
        $_SESSION['usuario'] = [
            'id_usuario' => $usuario['id_usuario'],
            'nombre'     => $usuario['nombre'],
            'documento'  => $usuario['documento'],
            'telefono'   => $usuario['telefono'],
            'email'      => $usuario['email'],
            'id_rol'     => $usuario['id_rol'],
            'rol'        => $rol
        ];

        if ($rol === 'bibliotecario') {
            header("Location: ../views/dashboard/inicio.php");
            exit;
        }

        if ($rol === 'usuario') {
            header("Location: ../views/dashboard/inicio_usuario.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['alert'] = [
            'icon'  => 'error',
            'title' => 'Error del sistema',
            'text'  => 'No se pudo iniciar sesión: ' . $e->getMessage()
        ];

        header("Location: ../views/usuarios/login.php");
        exit;
    }

} else {
    header("Location: ../views/usuarios/login.php");
    exit;
}
?>