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
$actualizado_exitoso = isset($_GET['actualizado']);
$eliminado_exitoso = isset($_GET['eliminado']);
$error = "";

if (isset($_GET['eliminar'])) {
    $iddevolucion = $_GET['eliminar'];

    try {
        $sql = "DELETE FROM devolucion WHERE iddevolucion = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$iddevolucion]);

        header("Location: devoluciones.php?eliminado=1");
        exit;

    } catch (PDOException $e) {
        $error = "No se pudo eliminar la devolución. Puede estar relacionada con otros registros.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $accion = $_POST['accion'] ?? '';
    $iddevolucion = $_POST['iddevolucion'] ?? '';
    $idprestamo = trim($_POST['idprestamo'] ?? '');
    $idlibro = trim($_POST['idlibro'] ?? '');
    $id_usuario = trim($_POST['id_usuario'] ?? '');
    $fecha_devolucion = trim($_POST['fecha_devolucion'] ?? '');
    $estado = trim($_POST['estado'] ?? '');

    if (empty($idprestamo) || empty($idlibro) || empty($id_usuario) || empty($fecha_devolucion) || empty($estado)) {
        $error = "Por favor, complete todos los campos.";
    } else {
        try {
            if ($accion == 'editar') {

                $sql = "UPDATE devolucion 
                        SET idlibro = ?, 
                            fecha_devolucion = ?, 
                            estado = ?, 
                            id_usuario = ?, 
                            idprestamo = ?
                        WHERE iddevolucion = ?";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    $idlibro,
                    $fecha_devolucion,
                    $estado,
                    $id_usuario,
                    $idprestamo,
                    $iddevolucion
                ]);

                if ($estado == 'Devuelto') {
                    $sqlPrestamo = "UPDATE prestamo SET estado = 'Devuelto' WHERE idprestamo = ?";
                    $stmtPrestamo = $db->prepare($sqlPrestamo);
                    $stmtPrestamo->execute([$idprestamo]);
                }

                header("Location: devoluciones.php?actualizado=1");
                exit;

            } else {

                $sql = "INSERT INTO devolucion 
                        (idlibro, fecha_devolucion, estado, id_usuario, idprestamo) 
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    $idlibro,
                    $fecha_devolucion,
                    $estado,
                    $id_usuario,
                    $idprestamo
                ]);

                if ($estado == 'Devuelto') {
                    $sqlPrestamo = "UPDATE prestamo SET estado = 'Devuelto' WHERE idprestamo = ?";
                    $stmtPrestamo = $db->prepare($sqlPrestamo);
                    $stmtPrestamo->execute([$idprestamo]);
                }

                header("Location: devoluciones.php?registrado=1");
                exit;
            }

        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "No se pudo guardar la devolución. Verifique que el préstamo, libro y beneficiario existan.";
            } else {
                $error = "Error al guardar la devolución: " . $e->getMessage();
            }
        }
    }
}

try {
    $sqlPrestamos = "SELECT 
                        p.idprestamo,
                        p.idlibro,
                        p.id_usuario,
                        p.fecha_prestamo,
                        p.estado,
                        l.titulo AS libro,
                        u.nombre AS beneficiario,
                        u.documento
                    FROM prestamo p
                    LEFT JOIN libro l ON p.idlibro = l.idlibro
                    LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
                    ORDER BY p.idprestamo DESC";

    $stmtPrestamos = $db->query($sqlPrestamos);
    $prestamos_select = $stmtPrestamos->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $prestamos_select = [];
    $error = "Error al cargar los préstamos: " . $e->getMessage();
}


$devolucion_editar = null;

if (isset($_GET['editar'])) {
    try {
        $sql = "SELECT 
                    iddevolucion,
                    idlibro,
                    fecha_devolucion,
                    estado,
                    id_usuario,
                    idprestamo
                FROM devolucion
                WHERE iddevolucion = ?";

        $stmt = $db->prepare($sql);
        $stmt->execute([$_GET['editar']]);

        $devolucion_editar = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$devolucion_editar) {
            header("Location: devoluciones.php");
            exit;
        }

    } catch (Exception $e) {
        $error = "Error al cargar la devolución para editar: " . $e->getMessage();
    }
}

$busqueda = trim($_GET['buscar'] ?? '');

try {
    if (!empty($busqueda)) {
        $sql = "SELECT 
                    d.iddevolucion,
                    d.idlibro,
                    d.fecha_devolucion,
                    d.estado,
                    d.id_usuario,
                    d.idprestamo,
                    l.titulo AS libro,
                    u.nombre AS beneficiario,
                    u.documento,
                    p.fecha_prestamo
                FROM devolucion d
                LEFT JOIN libro l ON d.idlibro = l.idlibro
                LEFT JOIN usuario u ON d.id_usuario = u.id_usuario
                LEFT JOIN prestamo p ON d.idprestamo = p.idprestamo
                WHERE l.titulo LIKE ?
                   OR u.nombre LIKE ?
                   OR u.documento LIKE ?
                   OR d.estado LIKE ?
                   OR d.fecha_devolucion LIKE ?
                   OR d.iddevolucion LIKE ?
                   OR d.idprestamo LIKE ?
                ORDER BY d.iddevolucion DESC";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            "%$busqueda%",
            "%$busqueda%",
            "%$busqueda%",
            "%$busqueda%",
            "%$busqueda%",
            "%$busqueda%",
            "%$busqueda%"
        ]);

    } else {
        $sql = "SELECT 
                    d.iddevolucion,
                    d.idlibro,
                    d.fecha_devolucion,
                    d.estado,
                    d.id_usuario,
                    d.idprestamo,
                    l.titulo AS libro,
                    u.nombre AS beneficiario,
                    u.documento,
                    p.fecha_prestamo
                FROM devolucion d
                LEFT JOIN libro l ON d.idlibro = l.idlibro
                LEFT JOIN usuario u ON d.id_usuario = u.id_usuario
                LEFT JOIN prestamo p ON d.idprestamo = p.idprestamo
                ORDER BY d.iddevolucion DESC";

        $stmt = $db->query($sql);
    }

    $devoluciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $devoluciones = [];
    $error = "Error al recuperar las devoluciones: " . $e->getMessage();
}

$total_devoluciones = count($devoluciones);

$titulo = "Gestión de Devoluciones";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 space-y-6 bg-[#f7f1e8] min-h-screen">

  
    <div class="bg-gradient-to-r from-[#6C4523] to-[#3b2412] text-white p-8 rounded-3xl shadow-lg">
        <h2 class="text-3xl font-bold">Gestión de Devoluciones</h2>
       
    </div>

   
    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($registro_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Devolución registrada con éxito!
        </div>
    <?php endif; ?>

    <?php if ($actualizado_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Devolución actualizada con éxito!
        </div>
    <?php endif; ?>

    <?php if ($eliminado_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Devolución eliminada con éxito!
        </div>
    <?php endif; ?>

   
    <div class="bg-white p-5 rounded-2xl shadow border border-gray-200">
        <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">

            <div class="bg-[#f7f1e8] rounded-xl p-4 w-full lg:w-60">
                <p class="text-sm text-gray-600">Devoluciones encontradas</p>
                <h3 class="text-3xl font-bold text-[#6C4523]">
                    <?= $total_devoluciones ?>
                </h3>
            </div>

            <form method="GET" class="flex flex-col md:flex-row gap-3 w-full">
                <input 
                    type="text" 
                    name="buscar"
                    value="<?= htmlspecialchars($busqueda) ?>"
                    class="border rounded-lg p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]" 
                    placeholder="Buscar por libro, beneficiario, documento, fecha o estado..."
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
                    + Nueva Devolución
                </button>
            </form>

        </div>
    </div>

   
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-lg">
            <thead class="bg-[#6C4523] text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold">#</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Préstamo</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Libro</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Beneficiario</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Documento</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Fecha Préstamo</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Fecha Devolución</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Estado</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold">Acciones</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">
                <?php foreach ($devoluciones as $devolucion): ?>
                    <tr class="border-t border-gray-100 hover:bg-[#f7f7f7]">
                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($devolucion['iddevolucion']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($devolucion['idprestamo']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= !empty($devolucion['libro']) ? htmlspecialchars($devolucion['libro']) : 'Libro ID: ' . htmlspecialchars($devolucion['idlibro']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= !empty($devolucion['beneficiario']) ? htmlspecialchars($devolucion['beneficiario']) : 'Usuario ID: ' . htmlspecialchars($devolucion['id_usuario']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($devolucion['documento'] ?? 'Sin documento') ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($devolucion['fecha_prestamo'] ?? 'Sin fecha') ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($devolucion['fecha_devolucion']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?php if ($devolucion['estado'] == 'Devuelto'): ?>
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                    Devuelto
                                </span>
                            <?php elseif ($devolucion['estado'] == 'Pendiente'): ?>
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                                    Pendiente
                                </span>
                            <?php elseif ($devolucion['estado'] == 'Atrasado'): ?>
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                                    Atrasado
                                </span>
                            <?php else: ?>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">
                                    <?= htmlspecialchars($devolucion['estado']) ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <div class="flex items-center justify-center gap-2">
                                <a href="devoluciones.php?editar=<?= $devolucion['iddevolucion'] ?>" 
                                   class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center hover:bg-blue-600 transition-all duration-200 ease-in-out"
                                   title="Editar">
                                   <i class="fas fa-pencil-alt"></i>
                                </a>

                                <a href="#" 
                                   onclick="confirmarEliminar(<?= $devolucion['iddevolucion'] ?>)"
                                   class="w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-all duration-200 ease-in-out"
                                   title="Eliminar">
                                   <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($devoluciones)): ?>
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                            No hay devoluciones registradas.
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
                Agregar <span class="font-bold text-[#3b2412]">Devolución</span>
            </h3>
        </div>

        <form method="POST" class="px-8 py-7">

            <input type="hidden" name="accion" value="agregar">

            <div class="mb-5">
                <label for="idprestamo" class="block text-xs font-bold text-[#6C4523] mb-2">
                    Préstamo
                </label>

                <select 
                    id="idprestamo" 
                    name="idprestamo" 
                    onchange="cargarDatosPrestamo(this)"
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
                    <option value="">Seleccione un préstamo</option>

                    <?php foreach ($prestamos_select as $prestamo): ?>
                        <option 
                            value="<?= htmlspecialchars($prestamo['idprestamo']) ?>"
                            data-libro="<?= htmlspecialchars($prestamo['idlibro']) ?>"
                            data-usuario="<?= htmlspecialchars($prestamo['id_usuario']) ?>"
                        >
                            #<?= htmlspecialchars($prestamo['idprestamo']) ?> -
                            <?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro') ?> /
                            <?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario') ?> -
                            <?= htmlspecialchars($prestamo['documento'] ?? 'Sin documento') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-5">
                <div>
                    <label for="idlibro" class="block text-xs font-bold text-[#6C4523] mb-2">
                        ID Libro
                    </label>
                    <input 
                        type="number" 
                        id="idlibro" 
                        name="idlibro" 
                        class="w-full border border-gray-300 rounded-sm p-2 bg-gray-100 focus:outline-none"
                        readonly
                        required
                    >
                </div>

                <div>
                    <label for="id_usuario" class="block text-xs font-bold text-[#6C4523] mb-2">
                        ID Beneficiario
                    </label>
                    <input 
                        type="number" 
                        id="id_usuario" 
                        name="id_usuario" 
                        class="w-full border border-gray-300 rounded-sm p-2 bg-gray-100 focus:outline-none"
                        readonly
                        required
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-5">
                <div>
                    <label for="fecha_devolucion" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Fecha devolución
                    </label>
                    <input 
                        type="date" 
                        id="fecha_devolucion" 
                        name="fecha_devolucion" 
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                </div>

                <div>
                    <label for="estado" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Estado
                    </label>

                    <select 
                        id="estado" 
                        name="estado" 
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                        <option value="">Seleccione un estado</option>
                        <option value="Devuelto">Devuelto</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Atrasado">Atrasado</option>
                    </select>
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
                    Guardar Devolución
                </button>
            </div>

        </form>
    </div>
</div>


<?php if ($devolucion_editar): ?>
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">

    <div class="bg-[#f4eee5] w-[760px] max-w-[95%] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

        <div class="px-8 py-6 border-b border-[#8d8476]">
            <h3 class="text-2xl text-[#7a5432]">
                Editar <span class="font-bold text-[#3b2412]">Devolución</span>
            </h3>
        </div>

        <form method="POST" class="px-8 py-7">

            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="iddevolucion" value="<?= htmlspecialchars($devolucion_editar['iddevolucion']) ?>">

            <div class="mb-5">
                <label for="editar_idprestamo" class="block text-xs font-bold text-[#6C4523] mb-2">
                    Préstamo
                </label>

                <select 
                    id="editar_idprestamo" 
                    name="idprestamo" 
                    onchange="cargarDatosPrestamoEditar(this)"
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
                    <option value="">Seleccione un préstamo</option>

                    <?php foreach ($prestamos_select as $prestamo): ?>
                        <option 
                            value="<?= htmlspecialchars($prestamo['idprestamo']) ?>"
                            data-libro="<?= htmlspecialchars($prestamo['idlibro']) ?>"
                            data-usuario="<?= htmlspecialchars($prestamo['id_usuario']) ?>"
                            <?= $prestamo['idprestamo'] == $devolucion_editar['idprestamo'] ? 'selected' : '' ?>
                        >
                            #<?= htmlspecialchars($prestamo['idprestamo']) ?> -
                            <?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro') ?> /
                            <?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario') ?> -
                            <?= htmlspecialchars($prestamo['documento'] ?? 'Sin documento') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-5">
                <div>
                    <label for="editar_idlibro" class="block text-xs font-bold text-[#6C4523] mb-2">
                        ID Libro
                    </label>
                    <input 
                        type="number" 
                        id="editar_idlibro" 
                        name="idlibro" 
                        value="<?= htmlspecialchars($devolucion_editar['idlibro']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-gray-100 focus:outline-none"
                        readonly
                        required
                    >
                </div>

                <div>
                    <label for="editar_id_usuario" class="block text-xs font-bold text-[#6C4523] mb-2">
                        ID Beneficiario
                    </label>
                    <input 
                        type="number" 
                        id="editar_id_usuario" 
                        name="id_usuario" 
                        value="<?= htmlspecialchars($devolucion_editar['id_usuario']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-gray-100 focus:outline-none"
                        readonly
                        required
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-5">
                <div>
                    <label for="editar_fecha_devolucion" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Fecha devolución
                    </label>
                    <input 
                        type="date" 
                        id="editar_fecha_devolucion" 
                        name="fecha_devolucion" 
                        value="<?= htmlspecialchars($devolucion_editar['fecha_devolucion']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                </div>

                <div>
                    <label for="editar_estado" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Estado
                    </label>

                    <select 
                        id="editar_estado" 
                        name="estado" 
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                        <option value="">Seleccione un estado</option>
                        <option value="Devuelto" <?= $devolucion_editar['estado'] == 'Devuelto' ? 'selected' : '' ?>>Devuelto</option>
                        <option value="Pendiente" <?= $devolucion_editar['estado'] == 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                        <option value="Atrasado" <?= $devolucion_editar['estado'] == 'Atrasado' ? 'selected' : '' ?>>Atrasado</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-5 mt-20">
                <a 
                    href="devoluciones.php"
                    class="text-xs font-bold text-[#7a5432] bg-white px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                    Cancelar
                </a>

                <button 
                    type="submit"
                    class="text-xs font-bold text-white bg-[#5a351c] px-8 py-2 rounded-sm hover:bg-[#3b2412] transition">
                    Actualizar Devolución
                </button>
            </div>

        </form>
    </div>
</div>
<?php endif; ?>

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

    function cargarDatosPrestamo(select) {
        const option = select.options[select.selectedIndex];

        document.getElementById('idlibro').value = option.getAttribute('data-libro') || '';
        document.getElementById('id_usuario').value = option.getAttribute('data-usuario') || '';
    }

    function cargarDatosPrestamoEditar(select) {
        const option = select.options[select.selectedIndex];

        document.getElementById('editar_idlibro').value = option.getAttribute('data-libro') || '';
        document.getElementById('editar_id_usuario').value = option.getAttribute('data-usuario') || '';
    }

    function confirmarEliminar(id) {
        Swal.fire({
            title: '¿Eliminar devolución?',
            text: 'Esta acción eliminará la devolución del sistema.',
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
                window.location.href = 'devoluciones.php?eliminar=' + id;
            }
        });
    }
</script>