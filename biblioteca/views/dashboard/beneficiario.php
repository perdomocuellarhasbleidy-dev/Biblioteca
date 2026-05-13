<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'bibliotecario') {
    header("Location: ../usuarios/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$db = $database->conectar();

$registro_exitoso = isset($_GET['registrado']);
$eliminado_exitoso = isset($_GET['eliminado']);
$actualizado_exitoso = isset($_GET['actualizado']);
$error = "";


if (isset($_GET['eliminar'])) {
    $id_usuario = $_GET['eliminar'];

    try {
        $sql = "DELETE FROM usuario WHERE id_usuario = ? AND id_rol = 2";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id_usuario]);

        header("Location: beneficiario.php?eliminado=1");
        exit;

    } catch (PDOException $e) {
        $error = "No se pudo eliminar el beneficiario. Puede estar relacionado con préstamos o registros del sistema.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $documento = trim($_POST['documento'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contraseña = trim($_POST['contraseña'] ?? '');

    if (empty($nombre) || empty($documento) || empty($telefono) || empty($email) || empty($contraseña)) {
        $error = "Por favor, complete todos los campos.";
    } else {
        try {
            $sql = "INSERT INTO usuario 
                    (nombre, documento, telefono, email, contraseña, id_rol) 
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $db->prepare($sql);

            $stmt->execute([
                $nombre,
                $documento,
                $telefono,
                $email,
                password_hash($contraseña, PASSWORD_DEFAULT),
                2
            ]);

            header("Location: beneficiario.php?registrado=1");
            exit;

        } catch (PDOException $e) {
            $error = "Error al registrar el beneficiario: " . $e->getMessage();
        }
    }
}


$busqueda = trim($_GET['buscar'] ?? '');

try {
    if (!empty($busqueda)) {
        $sql = "SELECT id_usuario, nombre, documento, telefono, email, id_rol 
                FROM usuario 
                WHERE id_rol = 2 
                AND (
                    nombre LIKE ? 
                    OR documento LIKE ? 
                    OR telefono LIKE ? 
                    OR email LIKE ?
                )
                ORDER BY nombre";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            "%$busqueda%",
            "%$busqueda%",
            "%$busqueda%",
            "%$busqueda%"
        ]);

    } else {
        $sql = "SELECT id_usuario, nombre, documento, telefono, email, id_rol 
                FROM usuario 
                WHERE id_rol = 2 
                ORDER BY nombre";

        $stmt = $db->query($sql);
    }

    $beneficiarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $beneficiarios = [];
    $error = "Error al recuperar los beneficiarios: " . $e->getMessage();
}

$total_beneficiarios = count($beneficiarios);

$titulo = "Gestión de Beneficiarios";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 space-y-6 bg-[#f7f1e8] min-h-screen">

    <div class="bg-gradient-to-r from-[#6C4523] to-[#3b2412] text-white p-8 rounded-3xl shadow-lg">
        <h2 class="text-3xl font-bold">Gestión de Beneficiarios</h2>
        
    </div>

    
    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($registro_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Beneficiario registrado con éxito!
        </div>
    <?php endif; ?>

    <?php if ($eliminado_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Beneficiario eliminado con éxito!
        </div>
    <?php endif; ?>

    <?php if ($actualizado_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Beneficiario actualizado con éxito!
        </div>
    <?php endif; ?>

    
    <div class="bg-white p-5 rounded-2xl shadow border border-gray-200">
        <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">

            <div class="bg-[#f7f1e8] rounded-xl p-4 w-full lg:w-60">
                <p class="text-sm text-gray-600">Beneficiarios encontrados</p>
                <h3 class="text-3xl font-bold text-[#6C4523]">
                    <?= $total_beneficiarios ?>
                </h3>
            </div>

            <form method="GET" class="flex flex-col md:flex-row gap-3 w-full">
                <input 
                    type="text" 
                    name="buscar"
                    value="<?= htmlspecialchars($busqueda) ?>"
                    class="border rounded-lg p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]" 
                    placeholder="Buscar por nombre, documento, teléfono o correo..."
                >

                <button 
                    type="submit"
                    class="bg-[#6C4523] text-white rounded-lg p-3 px-6 hover:bg-[#3b2412] transition">
                    Buscar
                </button>

                <button 
                    type="button"
                    id="openModal" 
                    class="bg-[#6C4523] text-white rounded-lg p-3 px-6 whitespace-nowrap hover:bg-[#3b2412] transition">
                    + Nuevo Beneficiario
                </button>
            </form>

        </div>
    </div>

    
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-lg">
            <thead class="bg-[#6C4523] text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold">#</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Nombre</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Documento</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Teléfono</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Correo</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Rol</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Acciones</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">
                <?php foreach ($beneficiarios as $beneficiario): ?>
                    <tr class="border-t border-gray-100 hover:bg-[#f7f7f7]">
                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($beneficiario['id_usuario']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($beneficiario['nombre']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($beneficiario['documento']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($beneficiario['telefono']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($beneficiario['email']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= $beneficiario['id_rol'] == 2 ? 'Beneficiario' : 'Otro Rol' ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <a href="editar_beneficiario.php?id=<?= $beneficiario['id_usuario'] ?>" 
                               class="bg-blue-500 text-white rounded-full py-2 px-4 hover:bg-blue-600 transition-all duration-200 ease-in-out">
                               <i class="fas fa-pencil-alt"></i> Editar
                            </a>

                            <a href="#" 
                               onclick="confirmarEliminar(<?= $beneficiario['id_usuario'] ?>)"
                               class="bg-red-500 text-white rounded-full py-2 px-4 hover:bg-red-600 ml-4 transition-all duration-200 ease-in-out">
                               <i class="fas fa-trash-alt"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($beneficiarios)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No hay beneficiarios registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<div id="myModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">

    <div class="bg-[#f4eee5] w-[760px] max-w-[95%] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

        <div class="px-8 py-6 border-b border-[#8d8476]">
            <h3 class="text-2xl text-[#7a5432]">
                Agregar <span class="font-bold text-[#3b2412]">Beneficiario</span>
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
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
            </div>

            <div class="mb-5">
                <label for="contraseña" class="block text-xs font-bold text-[#6C4523] mb-2">
                    Contraseña
                </label>

                <div class="relative">
                    <input 
                        type="password" 
                        id="contraseña" 
                        name="contraseña" 
                        class="w-full border border-gray-300 rounded-sm p-2 pr-10 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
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
                <button 
                    type="button" 
                    id="closeModal"
                    class="text-xs font-bold text-[#7a5432] bg-white px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                    Cancelar
                </button>

                <button 
                    type="submit"
                    class="text-xs font-bold text-white bg-[#5a351c] px-8 py-2 rounded-sm hover:bg-[#3b2412] transition">
                    Guardar Beneficiario
                </button>
            </div>

        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const openModalButton = document.getElementById('openModal');
    const closeModalButton = document.getElementById('closeModal');
    const modal = document.getElementById('myModal');

    openModalButton.addEventListener('click', () => {
        modal.classList.remove('hidden');
    });

    closeModalButton.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    function mostrarContrasena() {
        const input = document.getElementById('contraseña');

        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    }

    function confirmarEliminar(id) {
        Swal.fire({
            title: '¿Eliminar beneficiario?',
            text: 'Esta acción eliminará el beneficiario del sistema.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#6C4523',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            background: '#f4eee5',
            color: '#3b2412',
            customClass: {
                popup: 'rounded-2xl shadow-xl',
                confirmButton: 'rounded-lg',
                cancelButton: 'rounded-lg'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'beneficiario.php?eliminar=' + id;
            }
        });
    }

</script>