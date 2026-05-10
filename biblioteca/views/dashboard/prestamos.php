<?php
session_start();

if (!isset($_SESSION['usuario']) || strtolower($_SESSION['usuario']['rol']) !== 'bibliotecario') {
    header("Location: ../usuarios/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$db = $database->conectar();

$error = "";
$busqueda = trim($_GET['buscar'] ?? '');

$registro_exitoso = isset($_GET['registrado']);
$confirmado_exitoso = isset($_GET['confirmado']);
$rechazado_exitoso = isset($_GET['rechazado']);
$eliminado_exitoso = isset($_GET['eliminado']);

$prestamos = [];
$libros = [];
$beneficiarios = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'confirmar') {
    $idprestamo = $_POST['idprestamo'] ?? '';

    if (!empty($idprestamo)) {
        try {
            $sql = "UPDATE prestamo 
                    SET estado = 'Activo' 
                    WHERE idprestamo = ?";

            $stmt = $db->prepare($sql);
            $stmt->execute([$idprestamo]);

            header("Location: prestamos.php?confirmado=1");
            exit;

        } catch (PDOException $e) {
            $error = "Error al confirmar el préstamo: " . $e->getMessage();
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'rechazar') {
    $idprestamo = $_POST['idprestamo'] ?? '';

    if (!empty($idprestamo)) {
        try {
            $sql = "UPDATE prestamo 
                    SET estado = 'Rechazado' 
                    WHERE idprestamo = ?";

            $stmt = $db->prepare($sql);
            $stmt->execute([$idprestamo]);

            header("Location: prestamos.php?rechazado=1");
            exit;

        } catch (PDOException $e) {
            $error = "Error al rechazar el préstamo: " . $e->getMessage();
        }
    }
}


if (isset($_GET['eliminar'])) {
    $idprestamo = $_GET['eliminar'];

    try {
        $sql = "DELETE FROM prestamo WHERE idprestamo = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$idprestamo]);

        header("Location: prestamos.php?eliminado=1");
        exit;

    } catch (PDOException $e) {
        $error = "No se pudo eliminar el préstamo. Puede estar relacionado con devoluciones o multas.";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'agregar') {

    $idlibro = trim($_POST['idlibro'] ?? '');
    $id_usuario = trim($_POST['id_usuario'] ?? '');
    $fecha_prestamo = trim($_POST['fecha_prestamo'] ?? '');
    $estado = trim($_POST['estado'] ?? 'Activo');

    if (empty($idlibro) || empty($id_usuario) || empty($fecha_prestamo)) {
        $error = "Por favor complete todos los campos.";
    } else {
        try {
            $sqlVerificar = "SELECT COUNT(*) 
                             FROM prestamo 
                             WHERE idlibro = ? 
                             AND estado IN ('Activo', 'Vencido', 'Pendiente')";

            $stmtVerificar = $db->prepare($sqlVerificar);
            $stmtVerificar->execute([$idlibro]);
            $libroOcupado = $stmtVerificar->fetchColumn();

            if ($libroOcupado > 0) {
                $error = "Este libro ya se encuentra prestado o tiene una solicitud pendiente.";
            } else {
                $sql = "INSERT INTO prestamo 
                        (idlibro, id_usuario, fecha_prestamo, estado) 
                        VALUES (?, ?, ?, ?)";

                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $idlibro,
                    $id_usuario,
                    $fecha_prestamo,
                    $estado
                ]);

                header("Location: prestamos.php?registrado=1");
                exit;
            }

        } catch (PDOException $e) {
            $error = "Error al registrar el préstamo: " . $e->getMessage();
        }
    }
}


try {
    $sqlLibros = "SELECT 
                    l.idlibro,
                    l.titulo,
                    a.nombre AS autor
                  FROM libro l
                  LEFT JOIN autor a ON l.idautor = a.idautor
                  WHERE NOT EXISTS (
                      SELECT 1 
                      FROM prestamo p 
                      WHERE p.idlibro = l.idlibro 
                      AND p.estado IN ('Activo', 'Vencido', 'Pendiente')
                  )
                  ORDER BY l.titulo ASC";

    $stmtLibros = $db->query($sqlLibros);
    $libros = $stmtLibros->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $libros = [];
}


try {
    $sqlBeneficiarios = "SELECT 
                            id_usuario,
                            nombre,
                            documento
                         FROM usuario
                         WHERE id_rol = 2
                         ORDER BY nombre ASC";

    $stmtBeneficiarios = $db->query($sqlBeneficiarios);
    $beneficiarios = $stmtBeneficiarios->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $beneficiarios = [];
}

try {
    if (!empty($busqueda)) {
        $sql = "SELECT 
                    p.idprestamo,
                    p.idlibro,
                    p.id_usuario,
                    p.fecha_prestamo,
                    p.estado,
                    l.titulo AS libro,
                    l.categoria,
                    a.nombre AS autor,
                    u.nombre AS beneficiario,
                    u.documento,
                    u.email
                FROM prestamo p
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN autor a ON l.idautor = a.idautor
                LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
                WHERE l.titulo LIKE ?
                   OR a.nombre LIKE ?
                   OR u.nombre LIKE ?
                   OR u.documento LIKE ?
                   OR p.estado LIKE ?
                   OR p.fecha_prestamo LIKE ?
                   OR p.idprestamo LIKE ?
                ORDER BY 
                    CASE 
                        WHEN p.estado = 'Pendiente' THEN 1
                        WHEN p.estado = 'Activo' THEN 2
                        WHEN p.estado = 'Vencido' THEN 3
                        WHEN p.estado = 'Devuelto' THEN 4
                        WHEN p.estado = 'Rechazado' THEN 5
                        ELSE 6
                    END,
                    p.idprestamo DESC";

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
                    p.idprestamo,
                    p.idlibro,
                    p.id_usuario,
                    p.fecha_prestamo,
                    p.estado,
                    l.titulo AS libro,
                    l.categoria,
                    a.nombre AS autor,
                    u.nombre AS beneficiario,
                    u.documento,
                    u.email
                FROM prestamo p
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN autor a ON l.idautor = a.idautor
                LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
                ORDER BY 
                    CASE 
                        WHEN p.estado = 'Pendiente' THEN 1
                        WHEN p.estado = 'Activo' THEN 2
                        WHEN p.estado = 'Vencido' THEN 3
                        WHEN p.estado = 'Devuelto' THEN 4
                        WHEN p.estado = 'Rechazado' THEN 5
                        ELSE 6
                    END,
                    p.idprestamo DESC";

        $stmt = $db->query($sql);
    }

    $prestamos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $prestamos = [];
    $error = "Error al cargar los préstamos: " . $e->getMessage();
}


$total_prestamos = count($prestamos);
$total_pendientes = 0;
$total_activos = 0;
$total_devueltos = 0;
$total_rechazados = 0;

foreach ($prestamos as $prestamo) {
    if ($prestamo['estado'] === 'Pendiente') {
        $total_pendientes++;
    }

    if ($prestamo['estado'] === 'Activo') {
        $total_activos++;
    }

    if ($prestamo['estado'] === 'Devuelto') {
        $total_devueltos++;
    }

    if ($prestamo['estado'] === 'Rechazado') {
        $total_rechazados++;
    }
}

$titulo = "Gestión de Préstamos";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 bg-[#f7f1e8] min-h-screen space-y-6">

   
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#6C4523] via-[#4a2b16] to-[#2b1609] text-white shadow-2xl">
        <div class="absolute right-0 top-0 w-72 h-72 bg-white opacity-10 rounded-full translate-x-24 -translate-y-24"></div>

        <div class="relative p-10">
            <h1 class="text-4xl font-black leading-tight">
                Gestión de Préstamos
            </h1>

           
        </div>
    </div>

   
    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($registro_exitoso): ?>
        <div class="bg-green-600 text-white p-4 rounded-lg">
            ¡Préstamo registrado con éxito!
        </div>
    <?php endif; ?>

    <?php if ($confirmado_exitoso): ?>
        <div class="bg-green-600 text-white p-4 rounded-lg">
            ¡Préstamo confirmado con éxito!
        </div>
    <?php endif; ?>

    <?php if ($rechazado_exitoso): ?>
        <div class="bg-red-600 text-white p-4 rounded-lg">
            ¡Préstamo rechazado !
        </div>
    <?php endif; ?>

    <?php if ($eliminado_exitoso): ?>
        <div class="bg-green-600 text-white p-4 rounded-lg">
            ¡Préstamo eliminado con éxito!
        </div>
    <?php endif; ?>

   
    <div class="grid grid-cols-1 md:grid-cols-5 gap-5">

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-[#f4eee5] text-[#6C4523] flex items-center justify-center mb-4">
                <i class="fas fa-book-reader text-xl"></i>
            </div>
            <p class="text-sm text-gray-500">Total préstamos</p>
            <h3 class="text-4xl font-black text-[#6C4523] mt-2">
                <?= $total_prestamos ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-green-100 text-green-700 flex items-center justify-center mb-4">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <p class="text-sm text-gray-500">Activos</p>
            <h3 class="text-4xl font-black text-green-600 mt-2">
                <?= $total_activos ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                <i class="fas fa-undo-alt text-xl"></i>
            </div>
            <p class="text-sm text-gray-500">Devueltos</p>
            <h3 class="text-4xl font-black text-blue-600 mt-2">
                <?= $total_devueltos ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center mb-4">
                <i class="fas fa-times-circle text-xl"></i>
            </div>
            <p class="text-sm text-gray-500">Rechazados</p>
            <h3 class="text-4xl font-black text-red-600 mt-2">
                <?= $total_rechazados ?>
            </h3>
        </div>

    </div>

   
    <div class="bg-white p-6 rounded-3xl shadow border border-gray-200">
        <form method="GET" class="flex flex-col md:flex-row gap-3">

            <input 
                type="text" 
                name="buscar"
                value="<?= htmlspecialchars($busqueda) ?>"
                class="border border-gray-300 rounded-xl p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]" 
                placeholder="Buscar por libro, beneficiario, documento, estado o fecha..."
            >

            <button 
                type="submit"
                class="bg-[#6C4523] text-white rounded-xl px-6 py-3 hover:bg-[#3b2412] transition">
                Buscar
            </button>

        
        </form>
    </div>

   
    <div class="bg-white rounded-3xl shadow border border-gray-200 overflow-hidden">

        <div class="bg-[#6C4523] text-white px-6 py-4">
            <h3 class="text-xl font-bold">Listado de préstamos</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-[#f4eee5] text-[#3b2412]">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-bold">#</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Libro</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Beneficiario</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Documento</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Fecha préstamo</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Fecha devolución</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Estado</th>
                        <th class="px-6 py-3 text-center text-sm font-bold">Acciones</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    <?php foreach ($prestamos as $prestamo): ?>

                        <?php
                            $fechaDevolucion = !empty($prestamo['fecha_prestamo'])
                                ? date('Y-m-d', strtotime($prestamo['fecha_prestamo'] . ' +30 days'))
                                : 'Sin fecha';

                            if ($prestamo['estado'] === 'Pendiente') {
                                $estadoClase = 'bg-yellow-100 text-yellow-700';
                            } elseif ($prestamo['estado'] === 'Activo') {
                                $estadoClase = 'bg-green-100 text-green-700';
                            } elseif ($prestamo['estado'] === 'Devuelto') {
                                $estadoClase = 'bg-blue-100 text-blue-700';
                            } elseif ($prestamo['estado'] === 'Vencido') {
                                $estadoClase = 'bg-red-100 text-red-700';
                            } elseif ($prestamo['estado'] === 'Rechazado') {
                                $estadoClase = 'bg-red-100 text-red-700';
                            } else {
                                $estadoClase = 'bg-gray-100 text-gray-700';
                            }
                        ?>

                        <tr class="border-t hover:bg-[#f7f7f7]">

                            <td class="px-6 py-4 text-sm">
                                <?= htmlspecialchars($prestamo['idprestamo']) ?>
                            </td>

                            <td class="px-6 py-4 text-sm font-bold text-[#3b2412]">
                                <?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro') ?>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario') ?>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <?= htmlspecialchars($prestamo['documento'] ?? 'Sin documento') ?>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <?= htmlspecialchars($prestamo['fecha_prestamo']) ?>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <?= htmlspecialchars($fechaDevolucion) ?>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <span class="<?= $estadoClase ?> px-3 py-1 rounded-full text-xs font-bold">
                                    <?= htmlspecialchars($prestamo['estado']) ?>
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center justify-center gap-2">

                                    <?php if ($prestamo['estado'] === 'Pendiente'): ?>

                                        <button 
                                            type="button"
                                            onclick="abrirModalConfirmar(
                                                '<?= htmlspecialchars($prestamo['idprestamo'], ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($prestamo['documento'] ?? 'Sin documento', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($prestamo['fecha_prestamo'], ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($fechaDevolucion, ENT_QUOTES) ?>'
                                            )"
                                            class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition"
                                            title="Confirmar préstamo">
                                            <i class="fas fa-check"></i>
                                        </button>

                                        <button 
                                            type="button"
                                            onclick="abrirModalRechazar(
                                                '<?= htmlspecialchars($prestamo['idprestamo'], ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($prestamo['documento'] ?? 'Sin documento', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($prestamo['fecha_prestamo'], ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($fechaDevolucion, ENT_QUOTES) ?>'
                                            )"
                                            class="w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition"
                                            title="Rechazar préstamo">
                                            <i class="fas fa-times"></i>
                                        </button>

                                    <?php endif; ?>

                                    <a href="#" 
                                       onclick="confirmarEliminar(<?= $prestamo['idprestamo'] ?>)"
                                       class="w-10 h-10 bg-gray-600 text-white rounded-full flex items-center justify-center hover:bg-gray-700 transition"
                                       title="Eliminar">
                                       <i class="fas fa-trash-alt"></i>
                                    </a>

                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($prestamos)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                No hay préstamos registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<div id="myModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">

    <div class="bg-[#f4eee5] w-[760px] max-w-[95%] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

        <div class="px-8 py-6 border-b border-[#8d8476]">
            <h3 class="text-2xl text-[#7a5432]">
                Solicitar <span class="font-bold text-[#3b2412]">préstamo de Libro</span>
            </h3>
        </div>

        <form method="POST" class="px-8 py-7">

            <input type="hidden" name="accion" value="agregar">

            <div class="mb-5">
                <label class="block text-sm font-bold text-[#6C4523] mb-2">
                    Libro:
                </label>

                <select 
                    name="idlibro"
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
                    <option value="">Seleccionar Libro</option>
                    <?php foreach ($libros as $libro): ?>
                        <option value="<?= htmlspecialchars($libro['idlibro']) ?>">
                            <?= htmlspecialchars($libro['titulo']) ?> 
                            <?= !empty($libro['autor']) ? ' - ' . htmlspecialchars($libro['autor']) : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-[#6C4523] mb-2">
                    Beneficiario:
                </label>

                <select 
                    name="id_usuario"
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
                    <option value="">Seleccionar Beneficiario</option>
                    <?php foreach ($beneficiarios as $beneficiario): ?>
                        <option value="<?= htmlspecialchars($beneficiario['id_usuario']) ?>">
                            <?= htmlspecialchars($beneficiario['nombre']) ?> - <?= htmlspecialchars($beneficiario['documento']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-[#6C4523] mb-2">
                    Fecha Préstamo:
                </label>

                <input 
                    type="date"
                    name="fecha_prestamo"
                    value="<?= date('Y-m-d') ?>"
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-[#6C4523] mb-2">
                    Estado:
                </label>

                <select 
                    name="estado"
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
                    <option value="Activo">Activo</option>
                    <option value="Pendiente">Pendiente</option>
                </select>
            </div>

            <div class="flex justify-end gap-5 mt-10">
                <button 
                    type="button" 
                    id="closeModal"
                    class="text-xs font-bold text-[#7a5432] bg-white px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                    Cancelar
                </button>

                <button 
                    type="submit"
                    class="text-xs font-bold text-white bg-[#5a351c] px-8 py-2 rounded-sm hover:bg-[#3b2412] transition">
                    Solicitar Préstamo
                </button>
            </div>

        </form>
    </div>
</div>


<div id="modalConfirmar" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">

    <div class="bg-[#f4eee5] w-[760px] max-w-[95%] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

        <div class="px-8 py-6 border-b border-[#8d8476]">
            <h3 class="text-2xl text-[#7a5432]">
                Confirmar <span class="font-bold text-[#3b2412]">prestamo de Libro</span>
            </h3>
        </div>

        <form method="POST">

            <input type="hidden" name="accion" value="confirmar">
            <input type="hidden" name="idprestamo" id="confirmar_idprestamo">

            <div class="px-8 py-6 text-[#6C4523] text-lg leading-8">

                <p>
                    libro: 
                    <span class="font-bold text-[#3b2412]" id="confirmar_libro"></span>
                </p>

                <p>
                    Beneficiario: 
                    <span class="font-bold text-[#3b2412]" id="confirmar_beneficiario"></span>
                </p>

                <p>
                    Documento: 
                    <span class="font-bold text-[#3b2412]" id="confirmar_documento"></span>
                </p>

                <p>
                    Fecha prestamo: 
                    <span class="font-bold text-[#3b2412]" id="confirmar_fecha_prestamo"></span>
                </p>

                <p>
                    Fecha devolucion: 
                    <span class="font-bold text-[#3b2412]" id="confirmar_fecha_devolucion"></span>
                </p>

                <p>
                    Estado: 
                    <span class="font-bold text-[#3b2412]">Bueno</span>
                </p>

            </div>

            <div class="border-t border-[#8d8476] px-8 py-4 text-[#6C4523]">
                ¿Estás seguro que deseas confirmar el prestamo de este libro?
            </div>

            <div class="border-t border-[#8d8476] px-8 py-5 flex justify-end gap-5">
                <button 
                    type="button" 
                    onclick="cerrarModalConfirmar()"
                    class="text-xs font-bold text-[#7a5432] bg-white px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                    Cancelar
                </button>

                <button 
                    type="submit"
                    class="text-xs font-bold text-white bg-[#5a351c] px-8 py-2 rounded-sm hover:bg-[#3b2412] transition">
                    Confirmar Prestamo
                </button>
            </div>

        </form>
    </div>
</div>


<div id="modalRechazar" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">

    <div class="bg-[#f4eee5] w-[760px] max-w-[95%] rounded-sm shadow-2xl border-t-4 border-red-700">

        <div class="px-8 py-6 border-b border-[#8d8476]">
            <h3 class="text-2xl text-[#7a5432]">
                Rechazar <span class="font-bold text-[#3b2412]">prestamo de Libro</span>
            </h3>
        </div>

        <form method="POST">

            <input type="hidden" name="accion" value="rechazar">
            <input type="hidden" name="idprestamo" id="rechazar_idprestamo">

            <div class="px-8 py-6 text-[#6C4523] text-lg leading-8">

                <p>
                    libro: 
                    <span class="font-bold text-[#3b2412]" id="rechazar_libro"></span>
                </p>

                <p>
                    Beneficiario: 
                    <span class="font-bold text-[#3b2412]" id="rechazar_beneficiario"></span>
                </p>

                <p>
                    Documento: 
                    <span class="font-bold text-[#3b2412]" id="rechazar_documento"></span>
                </p>

                <p>
                    Fecha prestamo: 
                    <span class="font-bold text-[#3b2412]" id="rechazar_fecha_prestamo"></span>
                </p>

                <p>
                    Fecha devolucion: 
                    <span class="font-bold text-[#3b2412]" id="rechazar_fecha_devolucion"></span>
                </p>

                <p>
                    Estado: 
                    <span class="font-bold text-red-700">Rechazado</span>
                </p>

            </div>

            <div class="border-t border-[#8d8476] px-8 py-4 text-[#6C4523]">
                ¿Estás seguro que deseas rechazar el prestamo de este libro?
            </div>

            <div class="border-t border-[#8d8476] px-8 py-5 flex justify-end gap-5">
                <button 
                    type="button" 
                    onclick="cerrarModalRechazar()"
                    class="text-xs font-bold text-[#7a5432] bg-white px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                    Cancelar
                </button>

                <button 
                    type="submit"
                    class="text-xs font-bold text-white bg-red-700 px-8 py-2 rounded-sm hover:bg-red-800 transition">
                    Rechazar Prestamo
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

if (openModalButton && closeModalButton && modal) {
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
}

function abrirModalConfirmar(idprestamo, libro, beneficiario, documento, fechaPrestamo, fechaDevolucion) {
    document.getElementById('confirmar_idprestamo').value = idprestamo;
    document.getElementById('confirmar_libro').textContent = libro;
    document.getElementById('confirmar_beneficiario').textContent = beneficiario;
    document.getElementById('confirmar_documento').textContent = documento;
    document.getElementById('confirmar_fecha_prestamo').textContent = fechaPrestamo;
    document.getElementById('confirmar_fecha_devolucion').textContent = fechaDevolucion;

    document.getElementById('modalConfirmar').classList.remove('hidden');
}

function cerrarModalConfirmar() {
    document.getElementById('modalConfirmar').classList.add('hidden');
}

const modalConfirmar = document.getElementById('modalConfirmar');

if (modalConfirmar) {
    modalConfirmar.addEventListener('click', function(e) {
        if (e.target === modalConfirmar) {
            cerrarModalConfirmar();
        }
    });
}

function abrirModalRechazar(idprestamo, libro, beneficiario, documento, fechaPrestamo, fechaDevolucion) {
    document.getElementById('rechazar_idprestamo').value = idprestamo;
    document.getElementById('rechazar_libro').textContent = libro;
    document.getElementById('rechazar_beneficiario').textContent = beneficiario;
    document.getElementById('rechazar_documento').textContent = documento;
    document.getElementById('rechazar_fecha_prestamo').textContent = fechaPrestamo;
    document.getElementById('rechazar_fecha_devolucion').textContent = fechaDevolucion;

    document.getElementById('modalRechazar').classList.remove('hidden');
}

function cerrarModalRechazar() {
    document.getElementById('modalRechazar').classList.add('hidden');
}

const modalRechazar = document.getElementById('modalRechazar');

if (modalRechazar) {
    modalRechazar.addEventListener('click', function(e) {
        if (e.target === modalRechazar) {
            cerrarModalRechazar();
        }
    });
}

function confirmarEliminar(id) {
    Swal.fire({
        title: '¿Eliminar préstamo?',
        text: 'Esta acción eliminará el préstamo del sistema.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#6C4523',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        background: '#f4eee5',
        color: '#3b2412'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'prestamos.php?eliminar=' + id;
        }
    });
}
</script>