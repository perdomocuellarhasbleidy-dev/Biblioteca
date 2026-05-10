<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'bibliotecario') {
    header("Location: ../usuarios/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$db = $database->conectar();

$error = "";

/* VALIDAR ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: beneficiario.php");
    exit;
}

$id_usuario = $_GET['id'];

/* ACTUALIZAR BENEFICIARIO */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $documento = trim($_POST['documento'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contraseña = trim($_POST['contraseña'] ?? '');

    if (empty($nombre) || empty($documento) || empty($telefono) || empty($email)) {
        $error = "Por favor, complete los campos obligatorios.";
    } else {
        try {

            if (!empty($contraseña)) {
                $sql = "UPDATE usuario 
                        SET nombre = ?, 
                            documento = ?, 
                            telefono = ?, 
                            email = ?, 
                            contraseña = ?
                        WHERE id_usuario = ? AND id_rol = 2";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    $nombre,
                    $documento,
                    $telefono,
                    $email,
                    password_hash($contraseña, PASSWORD_DEFAULT),
                    $id_usuario
                ]);

            } else {
                $sql = "UPDATE usuario 
                        SET nombre = ?, 
                            documento = ?, 
                            telefono = ?, 
                            email = ?
                        WHERE id_usuario = ? AND id_rol = 2";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    $nombre,
                    $documento,
                    $telefono,
                    $email,
                    $id_usuario
                ]);
            }

            header("Location: beneficiario.php?actualizado=1");
            exit;

        } catch (PDOException $e) {
            $error = "Error al actualizar el beneficiario: " . $e->getMessage();
        }
    }
}

/* TRAER DATOS DEL BENEFICIARIO */
try {
    $sql = "SELECT id_usuario, nombre, documento, telefono, email, id_rol
            FROM usuario
            WHERE id_usuario = ? AND id_rol = 2";

    $stmt = $db->prepare($sql);
    $stmt->execute([$id_usuario]);

    $beneficiario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$beneficiario) {
        header("Location: beneficiario.php");
        exit;
    }

} catch (Exception $e) {
    $error = "Error al cargar el beneficiario: " . $e->getMessage();
}

$titulo = "Editar Beneficiario";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 bg-[#f7f1e8] min-h-screen">

    <div class="max-w-4xl mx-auto">

        <div class="bg-gradient-to-r from-[#6C4523] to-[#3b2412] text-white p-8 rounded-3xl shadow-lg mb-8">
            <h2 class="text-3xl font-bold">Editar Beneficiario</h2>
            <p class="mt-2 text-sm opacity-80">
                Modifica la información del beneficiario seleccionado.
            </p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="bg-[#f4eee5] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

            <div class="px-8 py-6 border-b border-[#8d8476]">
                <h3 class="text-2xl text-[#7a5432]">
                    Editar <span class="font-bold text-[#3b2412]">Beneficiario</span>
                </h3>
            </div>

            <form method="POST" class="px-8 py-7">

                <div class="mb-5">
                    <label for="nombre" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Nombre completo
                    </label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre" 
                        value="<?= htmlspecialchars($beneficiario['nombre']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-5">
                    <div>
                        <label for="documento" class="block text-xs font-bold text-[#6C4523] mb-2">
                            Documento
                        </label>
                        <input 
                            type="text" 
                            id="documento" 
                            name="documento" 
                            value="<?= htmlspecialchars($beneficiario['documento']) ?>"
                            class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                            required
                        >
                    </div>

                    <div>
                        <label for="telefono" class="block text-xs font-bold text-[#6C4523] mb-2">
                            Teléfono
                        </label>
                        <input 
                            type="text" 
                            id="telefono" 
                            name="telefono" 
                            value="<?= htmlspecialchars($beneficiario['telefono']) ?>"
                            class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                            required
                        >
                    </div>
                </div>

                <div class="mb-5">
                    <label for="email" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Correo Electrónico
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?= htmlspecialchars($beneficiario['email']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                </div>

                <div class="mb-5">
                    <label for="contraseña" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Nueva contraseña
                    </label>

                    <div class="relative">
                        <input 
                            type="password" 
                            id="contraseña" 
                            name="contraseña" 
                            class="w-full border border-gray-300 rounded-sm p-2 pr-10 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                            placeholder="Déjala vacía si no deseas cambiarla"
                        >

                        <button 
                            type="button" 
                            onclick="mostrarContrasena()"
                            class="absolute right-3 top-2 text-gray-600 hover:text-black">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="flex justify-end gap-5 mt-20">
                    <a 
                        href="beneficiario.php"
                        class="text-xs font-bold text-[#7a5432] bg-white px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                        Cancelar
                    </a>

                    <button 
                        type="submit"
                        class="text-xs font-bold text-white bg-[#5a351c] px-8 py-2 rounded-sm hover:bg-[#3b2412] transition">
                        Actualizar Beneficiario
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<script>
    function mostrarContrasena() {
        const input = document.getElementById('contraseña');

        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    }
</script>