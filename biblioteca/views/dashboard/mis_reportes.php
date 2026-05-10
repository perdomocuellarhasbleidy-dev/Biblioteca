<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../usuarios/login.php");
    exit;
}

$rol = strtolower($_SESSION['usuario']['rol'] ?? '');
$id_rol = $_SESSION['usuario']['id_rol'] ?? null;

if ($rol !== 'usuario' && $rol !== 'beneficiario' && $id_rol != 2) {
    header("Location: ../usuarios/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$db = $database->conectar();

$id_usuario = $_SESSION['usuario']['id_usuario'] ?? null;
$nombreUsuario = $_SESSION['usuario']['nombre'] ?? 'Beneficiario';
$documentoUsuario = $_SESSION['usuario']['documento'] ?? '';
$telefonoUsuario = $_SESSION['usuario']['telefono'] ?? '';
$emailUsuario = $_SESSION['usuario']['email'] ?? '';

$error = "";

$tipo = $_GET['tipo'] ?? 'resumen';
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';

$prestamos = [];
$multas = [];

$total_prestamos = 0;
$total_pendientes = 0;
$total_activos = 0;
$total_devueltos = 0;
$total_rechazados = 0;
$total_vencidos = 0;

$total_multas = 0;
$valor_total_multas = 0;

function activoReporte($tipoActual, $tipoBoton) {
    return $tipoActual === $tipoBoton
        ? 'bg-[#3b2412] text-white'
        : 'bg-white text-[#6C4523] border border-[#6C4523] hover:bg-[#f4eee5]';
}

function estadoClase($estado) {
    if ($estado === 'Pendiente') {
        return 'bg-yellow-100 text-yellow-700';
    }

    if ($estado === 'Activo') {
        return 'bg-green-100 text-green-700';
    }

    if ($estado === 'Devuelto') {
        return 'bg-blue-100 text-blue-700';
    }

    if ($estado === 'Rechazado') {
        return 'bg-red-100 text-red-700';
    }

    if ($estado === 'Vencido') {
        return 'bg-red-100 text-red-700';
    }

    return 'bg-gray-100 text-gray-700';
}

$filtroPrestamos = "";
$paramsPrestamos = [$id_usuario];

$filtroMultas = "";
$paramsMultas = [$id_usuario];

if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $filtroPrestamos = "AND p.fecha_prestamo BETWEEN ? AND ?";
    $paramsPrestamos[] = $fecha_inicio;
    $paramsPrestamos[] = $fecha_fin;

    $filtroMultas = "AND m.fecha BETWEEN ? AND ?";
    $paramsMultas[] = $fecha_inicio;
    $paramsMultas[] = $fecha_fin;
}

try {
    $sqlPrestamos = "SELECT 
                        p.idprestamo,
                        p.idlibro,
                        p.fecha_prestamo,
                        p.estado,
                        l.titulo AS libro,
                        l.categoria,
                        l.`año_publicacion`,
                        a.nombre AS autor
                    FROM prestamo p
                    LEFT JOIN libro l ON p.idlibro = l.idlibro
                    LEFT JOIN autor a ON l.idautor = a.idautor
                    WHERE p.id_usuario = ?
                    $filtroPrestamos
                    ORDER BY p.idprestamo DESC";

    $stmt = $db->prepare($sqlPrestamos);
    $stmt->execute($paramsPrestamos);
    $prestamos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($prestamos as $prestamo) {
        $total_prestamos++;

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

        if ($prestamo['estado'] === 'Vencido') {
            $total_vencidos++;
        }
    }

} catch (Exception $e) {
    $error = "Error al cargar tus préstamos: " . $e->getMessage();
}

try {
    $sqlMultas = "SELECT 
                    m.idmulta,
                    m.idprestamo,
                    m.motivo,
                    m.fecha,
                    m.valor,
                    p.fecha_prestamo,
                    p.estado AS estado_prestamo,
                    l.titulo AS libro,
                    a.nombre AS autor
                FROM multa m
                INNER JOIN prestamo p ON m.idprestamo = p.idprestamo
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN autor a ON l.idautor = a.idautor
                WHERE p.id_usuario = ?
                $filtroMultas
                ORDER BY m.idmulta DESC";

    $stmt = $db->prepare($sqlMultas);
    $stmt->execute($paramsMultas);
    $multas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($multas as $multa) {
        $total_multas++;
        $valor_total_multas += (float)($multa['valor'] ?? 0);
    }

} catch (Exception $e) {
    $error = "Error al cargar tus multas: " . $e->getMessage();
}

$titulo = "Mis Reportes";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<style>
@media print {
    .no-print,
    .sidebar,
    .main-header,
    .print-hidden {
        display: none !important;
    }

    body {
        background: white !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .main-section {
        padding: 0 !important;
        background: white !important;
    }

    .reporte-contenido {
        padding: 0 !important;
        background: white !important;
    }

    .print-card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        border-radius: 0 !important;
    }

    table {
        width: 100% !important;
        font-size: 12px !important;
        border-collapse: collapse !important;
    }

    th, td {
        padding: 6px !important;
        border: 1px solid #ddd !important;
    }
}
</style>

<div class="p-6 bg-[#f7f1e8] min-h-screen space-y-6 reporte-contenido">

    
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#6C4523] via-[#4a2b16] to-[#2b1609] text-white shadow-2xl no-print">

        <div class="absolute right-0 top-0 w-72 h-72 bg-white opacity-10 rounded-full translate-x-24 -translate-y-24"></div>
        <div class="absolute right-32 bottom-0 w-40 h-40 bg-[#c4a882] opacity-20 rounded-full translate-y-16"></div>

        <div class="relative p-10">
            <p class="text-sm uppercase tracking-[0.25em] text-[#e6c9a8] mb-3">
                Reporte personal
            </p>

            <h1 class="text-4xl font-black leading-tight">
                Mis Reportes
            </h1>

            
        </div>
    </div>

   
    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg no-print">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    
    <div class="bg-white p-5 rounded-3xl shadow border border-gray-200 no-print">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <a href="mis_reportes.php?tipo=resumen"
               class="<?= activoReporte($tipo, 'resumen') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Resumen
            </a>

            <a href="mis_reportes.php?tipo=prestamos"
               class="<?= activoReporte($tipo, 'prestamos') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Préstamos
            </a>

            <a href="mis_reportes.php?tipo=multas"
               class="<?= activoReporte($tipo, 'multas') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Multas
            </a>

        </div>
    </div>

    <!-- FILTROS -->
    <div class="bg-white p-6 rounded-3xl shadow border border-gray-200 no-print">

        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

            <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipo) ?>">

            <div>
                <label class="block text-sm font-bold text-[#6C4523] mb-2">
                    Fecha inicio
                </label>

                <input 
                    type="date" 
                    name="fecha_inicio"
                    value="<?= htmlspecialchars($fecha_inicio) ?>"
                    class="border border-gray-300 rounded-xl p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]"
                >
            </div>

            <div>
                <label class="block text-sm font-bold text-[#6C4523] mb-2">
                    Fecha fin
                </label>

                <input 
                    type="date" 
                    name="fecha_fin"
                    value="<?= htmlspecialchars($fecha_fin) ?>"
                    class="border border-gray-300 rounded-xl p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]"
                >
            </div>

            

            
            <button 
                type="button"
                onclick="window.print()"
                class="bg-[#3b2412] text-white rounded-xl px-6 py-3 hover:bg-black transition">
                Imprimir
            </button>

        </form>
    </div>

   
    <div class="bg-white rounded-3xl shadow border border-gray-200 overflow-hidden print-card">

        <div class="bg-[#6C4523] text-white px-6 py-4">
            <h2 class="text-2xl font-black">
                Reporte Individual de Biblioteca
            </h2>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-[#3b2412]">

            <p>
                <strong>Beneficiario:</strong>
                <?= htmlspecialchars($nombreUsuario) ?>
            </p>

            <p>
                <strong>Documento:</strong>
                <?= htmlspecialchars($documentoUsuario ?: 'Sin documento') ?>
            </p>

            <p>
                <strong>Teléfono:</strong>
                <?= htmlspecialchars($telefonoUsuario ?: 'Sin teléfono') ?>
            </p>

            <p>
                <strong>Correo:</strong>
                <?= htmlspecialchars($emailUsuario ?: 'Sin correo') ?>
            </p>

            <p>
                <strong>Tipo de reporte:</strong>
                <?= htmlspecialchars(ucfirst($tipo)) ?>
            </p>

            <p>
                <strong>Fecha de generación:</strong>
                <?= date('Y-m-d') ?>
            </p>

            <?php if (!empty($fecha_inicio) && !empty($fecha_fin)): ?>
                <p class="md:col-span-2">
                    <strong>Periodo consultado:</strong>
                    <?= htmlspecialchars($fecha_inicio) ?> hasta <?= htmlspecialchars($fecha_fin) ?>
                </p>
            <?php endif; ?>

        </div>

    </div>

    
    <?php if ($tipo === 'resumen'): ?>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

            <div class="bg-white rounded-3xl shadow p-6 border border-gray-200 print-card">
                <div class="w-12 h-12 rounded-2xl bg-[#f4eee5] text-[#6C4523] flex items-center justify-center mb-4 no-print">
                    <i class="fas fa-book-reader text-xl"></i>
                </div>

                <p class="text-sm text-gray-500">Total préstamos</p>
                <h3 class="text-4xl font-black text-[#6C4523] mt-2">
                    <?= $total_prestamos ?>
                </h3>
            </div>

            <div class="bg-white rounded-3xl shadow p-6 border border-gray-200 print-card">
                <div class="w-12 h-12 rounded-2xl bg-yellow-100 text-yellow-700 flex items-center justify-center mb-4 no-print">
                    <i class="fas fa-clock text-xl"></i>
                </div>

                <p class="text-sm text-gray-500">Pendientes</p>
                <h3 class="text-4xl font-black text-yellow-600 mt-2">
                    <?= $total_pendientes ?>
                </h3>
            </div>

            <div class="bg-white rounded-3xl shadow p-6 border border-gray-200 print-card">
                <div class="w-12 h-12 rounded-2xl bg-green-100 text-green-700 flex items-center justify-center mb-4 no-print">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>

                <p class="text-sm text-gray-500">Aceptados / Activos</p>
                <h3 class="text-4xl font-black text-green-600 mt-2">
                    <?= $total_activos ?>
                </h3>
            </div>

            <div class="bg-white rounded-3xl shadow p-6 border border-gray-200 print-card">
                <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center mb-4 no-print">
                    <i class="fas fa-times-circle text-xl"></i>
                </div>

                <p class="text-sm text-gray-500">Rechazados</p>
                <h3 class="text-4xl font-black text-red-600 mt-2">
                    <?= $total_rechazados ?>
                </h3>
            </div>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

            <div class="bg-white rounded-3xl shadow p-6 border border-gray-200 print-card">
                <p class="text-sm text-gray-500">Devueltos</p>
                <h3 class="text-4xl font-black text-blue-600 mt-2">
                    <?= $total_devueltos ?>
                </h3>
            </div>

            <div class="bg-white rounded-3xl shadow p-6 border border-gray-200 print-card">
                <p class="text-sm text-gray-500">Vencidos</p>
                <h3 class="text-4xl font-black text-red-600 mt-2">
                    <?= $total_vencidos ?>
                </h3>
            </div>

            <div class="bg-white rounded-3xl shadow p-6 border border-gray-200 print-card">
                <p class="text-sm text-gray-500">Total multas</p>
                <h3 class="text-4xl font-black text-red-600 mt-2">
                    <?= $total_multas ?>
                </h3>
            </div>

            <div class="bg-white rounded-3xl shadow p-6 border border-gray-200 print-card">
                <p class="text-sm text-gray-500">Valor multas</p>
                <h3 class="text-3xl font-black text-[#6C4523] mt-2">
                    $<?= number_format($valor_total_multas, 2, ',', '.') ?>
                </h3>
            </div>

        </div>

    <?php endif; ?>

  
    <?php if ($tipo === 'prestamos' || $tipo === 'resumen'): ?>

        <div class="bg-white rounded-3xl shadow border border-gray-200 overflow-hidden print-card">

            <div class="bg-[#6C4523] text-white px-6 py-4">
                <h3 class="text-xl font-bold">
                    <?= $tipo === 'resumen' ? 'Detalle de Préstamos' : 'Reporte de Préstamos' ?>
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#f4eee5] text-[#3b2412]">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-bold">#</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Libro</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Autor</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Categoría</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Fecha préstamo</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Fecha devolución</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Estado</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        <?php foreach ($prestamos as $prestamo): ?>

                            <?php
                                $fechaDevolucion = !empty($prestamo['fecha_prestamo'])
                                    ? date('Y-m-d', strtotime($prestamo['fecha_prestamo'] . ' +30 days'))
                                    : 'Sin fecha';

                                $estado = $prestamo['estado'] ?? 'Sin estado';
                                $claseEstado = estadoClase($estado);
                            ?>

                            <tr class="border-t hover:bg-[#f7f7f7]">

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($prestamo['idprestamo']) ?>
                                </td>

                                <td class="px-6 py-4 text-sm font-bold text-[#3b2412]">
                                    <?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro') ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($prestamo['autor'] ?? 'Sin autor') ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($prestamo['categoria'] ?? 'Sin categoría') ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($prestamo['fecha_prestamo'] ?? 'Sin fecha') ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($fechaDevolucion) ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <span class="<?= $claseEstado ?> px-3 py-1 rounded-full text-xs font-bold">
                                        <?= htmlspecialchars($estado) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($prestamos)): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    No tienes préstamos registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    <?php endif; ?>

   
    <?php if ($tipo === 'multas' || $tipo === 'resumen'): ?>

        <div class="bg-white rounded-3xl shadow border border-gray-200 overflow-hidden print-card">

            <div class="bg-[#6C4523] text-white px-6 py-4">
                <h3 class="text-xl font-bold">
                    <?= $tipo === 'resumen' ? 'Detalle de Multas' : 'Reporte de Multas' ?>
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#f4eee5] text-[#3b2412]">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-bold"># Multa</th>
                            <th class="px-6 py-3 text-left text-sm font-bold"># Préstamo</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Libro</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Autor</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Motivo</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Fecha multa</th>
                            <th class="px-6 py-3 text-left text-sm font-bold">Valor</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        <?php foreach ($multas as $multa): ?>

                            <tr class="border-t hover:bg-[#f7f7f7]">

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($multa['idmulta']) ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($multa['idprestamo']) ?>
                                </td>

                                <td class="px-6 py-4 text-sm font-bold text-[#3b2412]">
                                    <?= htmlspecialchars($multa['libro'] ?? 'Sin libro') ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($multa['autor'] ?? 'Sin autor') ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($multa['motivo'] ?? 'Sin motivo') ?>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <?= htmlspecialchars($multa['fecha'] ?? 'Sin fecha') ?>
                                </td>

                                <td class="px-6 py-4 text-sm font-black text-red-600">
                                    $<?= number_format((float)($multa['valor'] ?? 0), 2, ',', '.') ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($multas)): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    No tienes multas registradas.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    <?php endif; ?>

    
    <div class="bg-gradient-to-r from-[#3b2412] to-[#6C4523] rounded-[2rem] shadow-2xl p-8 text-white no-print">

        <div class="flex flex-col md:flex-row gap-5 items-center justify-between">

            <div>
                <h2 class="text-2xl font-black">
                    Tu historial de biblioteca
                </h2>

                <p class="text-white/80 mt-2 max-w-3xl">
                    Este reporte resume tu actividad personal dentro de la biblioteca: solicitudes, préstamos aceptados, rechazados, devoluciones y multas.
                </p>
            </div>

            <div class="w-16 h-16 rounded-3xl bg-white/15 flex items-center justify-center text-3xl">
                <i class="fas fa-chart-line"></i>
            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>