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

$tipo = $_GET['tipo'] ?? 'resumen';
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';

function consultarTodo($db, $sql, $params = []) {
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function consultarUno($db, $sql, $params = []) {
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function activo($actual, $tipo) {
    return $actual === $tipo
        ? 'bg-[#3b2412] text-white'
        : 'bg-white text-[#6C4523] border border-[#6C4523] hover:bg-[#f4eee5]';
}


$filtroPrestamo = "";
$filtroDevolucion = "";
$filtroMulta = "";

$paramsPrestamo = [];
$paramsDevolucion = [];
$paramsMulta = [];

if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $filtroPrestamo = "WHERE p.fecha_prestamo BETWEEN ? AND ?";
    $paramsPrestamo = [$fecha_inicio, $fecha_fin];

    $filtroDevolucion = "WHERE d.fecha_devolucion BETWEEN ? AND ?";
    $paramsDevolucion = [$fecha_inicio, $fecha_fin];

    $filtroMulta = "WHERE m.fecha BETWEEN ? AND ?";
    $paramsMulta = [$fecha_inicio, $fecha_fin];
}


try {
    $total_beneficiarios = consultarUno($db, "SELECT COUNT(*) FROM usuario WHERE id_rol = 2");
    $total_libros = consultarUno($db, "SELECT COUNT(*) FROM libro");

    $total_prestamos = consultarUno(
        $db,
        "SELECT COUNT(*) FROM prestamo p $filtroPrestamo",
        $paramsPrestamo
    );

    $total_devoluciones = consultarUno(
        $db,
        "SELECT COUNT(*) FROM devolucion d $filtroDevolucion",
        $paramsDevolucion
    );

    $total_multas = consultarUno(
        $db,
        "SELECT COUNT(*) FROM multa m $filtroMulta",
        $paramsMulta
    );

    $valor_total_multas = consultarUno(
        $db,
        "SELECT COALESCE(SUM(m.valor), 0) FROM multa m $filtroMulta",
        $paramsMulta
    );

} catch (Exception $e) {
    $error = "Error al cargar estadísticas: " . $e->getMessage();

    $total_beneficiarios = 0;
    $total_libros = 0;
    $total_prestamos = 0;
    $total_devoluciones = 0;
    $total_multas = 0;
    $valor_total_multas = 0;
}


$prestamos = [];
$devoluciones = [];
$multas = [];
$libros = [];
$beneficiarios = [];

try {
    if ($tipo === 'prestamos' || $tipo === 'resumen') {
        $prestamos = consultarTodo(
            $db,
            "SELECT 
                p.idprestamo,
                p.fecha_prestamo,
                p.estado,
                l.titulo AS libro,
                u.nombre AS beneficiario,
                u.documento
            FROM prestamo p
            LEFT JOIN libro l ON p.idlibro = l.idlibro
            LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
            $filtroPrestamo
            ORDER BY p.idprestamo DESC",
            $paramsPrestamo
        );
    }

    if ($tipo === 'devoluciones' || $tipo === 'resumen') {
        $devoluciones = consultarTodo(
            $db,
            "SELECT 
                d.iddevolucion,
                d.idprestamo,
                d.fecha_devolucion,
                d.estado,
                l.titulo AS libro,
                u.nombre AS beneficiario,
                u.documento
            FROM devolucion d
            LEFT JOIN libro l ON d.idlibro = l.idlibro
            LEFT JOIN usuario u ON d.id_usuario = u.id_usuario
            $filtroDevolucion
            ORDER BY d.iddevolucion DESC",
            $paramsDevolucion
        );
    }

    if ($tipo === 'multas' || $tipo === 'resumen') {
        $multas = consultarTodo(
            $db,
            "SELECT 
                m.idmulta,
                m.idprestamo,
                m.motivo,
                m.fecha,
                m.valor,
                l.titulo AS libro,
                u.nombre AS beneficiario,
                u.documento
            FROM multa m
            LEFT JOIN prestamo p ON m.idprestamo = p.idprestamo
            LEFT JOIN libro l ON p.idlibro = l.idlibro
            LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
            $filtroMulta
            ORDER BY m.idmulta DESC",
            $paramsMulta
        );
    }

    if ($tipo === 'libros' || $tipo === 'resumen') {
        $libros = consultarTodo(
            $db,
            "SELECT 
                l.idlibro,
                l.titulo,
                l.categoria,
                l.`año_publicacion`,
                a.nombre AS autor
            FROM libro l
            LEFT JOIN autor a ON l.idautor = a.idautor
            ORDER BY l.titulo"
        );
    }

    if ($tipo === 'beneficiarios' || $tipo === 'resumen') {
        $beneficiarios = consultarTodo(
            $db,
            "SELECT 
                id_usuario,
                nombre,
                documento,
                telefono,
                email
            FROM usuario
            WHERE id_rol = 2
            ORDER BY nombre"
        );
    }

} catch (Exception $e) {
    $error = "Error al cargar reportes: " . $e->getMessage();
}

$titulo = "Reportes";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 space-y-6 bg-[#f7f1e8] min-h-screen">

    <!-- ENCABEZADO -->
    <div class="bg-gradient-to-r from-[#6C4523] to-[#3b2412] text-white p-8 rounded-3xl shadow-lg print:hidden">
        <h2 class="text-3xl font-bold">Reportes </h2>
        
    </div>

    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg print:hidden">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

   
    <div class="bg-white p-6 rounded-2xl shadow border border-gray-200 print:hidden">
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
                    class="border rounded-lg p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]"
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
                    class="border rounded-lg p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]"
                >
            </div>

            <button 
                type="submit"
                class="bg-[#6C4523] text-white rounded-lg p-3 hover:bg-[#3b2412] transition">
                Filtrar
            </button>

           

            <button 
                type="button"
                onclick="window.print()"
                class="bg-[#3b2412] text-white rounded-lg p-3 hover:bg-black transition">
                Imprimir
            </button>

        </form>
    </div>

  
    <div class="bg-white p-5 rounded-2xl shadow border border-gray-200 print:hidden">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">

            <a href="reporte_general.php?tipo=resumen" 
               class="<?= activo($tipo, 'resumen') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Resumen
            </a>

            <a href="reporte_general.php?tipo=prestamos" 
               class="<?= activo($tipo, 'prestamos') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Préstamos
            </a>

            <a href="reporte_general.php?tipo=devoluciones" 
               class="<?= activo($tipo, 'devoluciones') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Devoluciones
            </a>

            <a href="reporte_general.php?tipo=multas" 
               class="<?= activo($tipo, 'multas') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Multas
            </a>

            <a href="reporte_general.php?tipo=libros" 
               class="<?= activo($tipo, 'libros') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Libros
            </a>

            <a href="reporte_general.php?tipo=beneficiarios" 
               class="<?= activo($tipo, 'beneficiarios') ?> text-center rounded-xl px-4 py-3 font-bold transition">
                Beneficiarios
            </a>

        </div>
    </div>

   
    <div class="hidden print:block text-center mb-6">
        <h1 class="text-3xl font-bold">Reporte de Biblioteca</h1>
        <p>Tipo de reporte: <?= ucfirst(htmlspecialchars($tipo)) ?></p>

        <?php if (!empty($fecha_inicio) && !empty($fecha_fin)): ?>
            <p>
                Desde <?= htmlspecialchars($fecha_inicio) ?> hasta <?= htmlspecialchars($fecha_fin) ?>
            </p>
        <?php endif; ?>
    </div>

  
    <?php if ($tipo === 'resumen'): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-5">

            <div class="bg-white rounded-2xl shadow p-5 border border-gray-200">
                <p class="text-sm text-gray-500">Beneficiarios</p>
                <h3 class="text-3xl font-bold text-[#6C4523] mt-2">
                    <?= $total_beneficiarios ?>
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 border border-gray-200">
                <p class="text-sm text-gray-500">Libros</p>
                <h3 class="text-3xl font-bold text-[#6C4523] mt-2">
                    <?= $total_libros ?>
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 border border-gray-200">
                <p class="text-sm text-gray-500">Préstamos</p>
                <h3 class="text-3xl font-bold text-[#6C4523] mt-2">
                    <?= $total_prestamos ?>
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 border border-gray-200">
                <p class="text-sm text-gray-500">Devoluciones</p>
                <h3 class="text-3xl font-bold text-[#6C4523] mt-2">
                    <?= $total_devoluciones ?>
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 border border-gray-200">
                <p class="text-sm text-gray-500">Multas</p>
                <h3 class="text-3xl font-bold text-[#6C4523] mt-2">
                    <?= $total_multas ?>
                </h3>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 border border-gray-200">
                <p class="text-sm text-gray-500">Valor Multas</p>
                <h3 class="text-2xl font-bold text-[#6C4523] mt-2">
                    $<?= number_format($valor_total_multas, 2, ',', '.') ?>
                </h3>
            </div>

        </div>
    <?php endif; ?>

   
    <?php if ($tipo === 'prestamos'): ?>
        <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">
            <div class="bg-[#6C4523] text-white px-6 py-4">
                <h3 class="text-xl font-bold">Reporte de Préstamos</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#f4eee5] text-[#3b2412]">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm">#</th>
                            <th class="px-6 py-3 text-left text-sm">Libro</th>
                            <th class="px-6 py-3 text-left text-sm">Beneficiario</th>
                            <th class="px-6 py-3 text-left text-sm">Documento</th>
                            <th class="px-6 py-3 text-left text-sm">Fecha</th>
                            <th class="px-6 py-3 text-left text-sm">Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($prestamos as $prestamo): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($prestamo['idprestamo']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($prestamo['documento'] ?? 'Sin documento') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($prestamo['fecha_prestamo']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($prestamo['estado']) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($prestamos)): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    No hay préstamos registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($tipo === 'devoluciones'): ?>
        <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">
            <div class="bg-[#6C4523] text-white px-6 py-4">
                <h3 class="text-xl font-bold">Reporte de Devoluciones</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#f4eee5] text-[#3b2412]">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm">#</th>
                            <th class="px-6 py-3 text-left text-sm">Préstamo</th>
                            <th class="px-6 py-3 text-left text-sm">Libro</th>
                            <th class="px-6 py-3 text-left text-sm">Beneficiario</th>
                            <th class="px-6 py-3 text-left text-sm">Documento</th>
                            <th class="px-6 py-3 text-left text-sm">Fecha Devolución</th>
                            <th class="px-6 py-3 text-left text-sm">Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($devoluciones as $devolucion): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($devolucion['iddevolucion']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($devolucion['idprestamo']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($devolucion['libro'] ?? 'Sin libro') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($devolucion['beneficiario'] ?? 'Sin beneficiario') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($devolucion['documento'] ?? 'Sin documento') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($devolucion['fecha_devolucion']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($devolucion['estado']) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($devoluciones)): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                    No hay devoluciones registradas.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($tipo === 'multas'): ?>
        <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">
            <div class="bg-[#6C4523] text-white px-6 py-4">
                <h3 class="text-xl font-bold">Reporte de Multas</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#f4eee5] text-[#3b2412]">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm">#</th>
                            <th class="px-6 py-3 text-left text-sm">Préstamo</th>
                            <th class="px-6 py-3 text-left text-sm">Libro</th>
                            <th class="px-6 py-3 text-left text-sm">Beneficiario</th>
                            <th class="px-6 py-3 text-left text-sm">Documento</th>
                            <th class="px-6 py-3 text-left text-sm">Motivo</th>
                            <th class="px-6 py-3 text-left text-sm">Fecha</th>
                            <th class="px-6 py-3 text-left text-sm">Valor</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($multas as $multa): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($multa['idmulta']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($multa['idprestamo']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($multa['libro'] ?? 'Sin libro') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($multa['beneficiario'] ?? 'Sin beneficiario') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($multa['documento'] ?? 'Sin documento') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($multa['motivo']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($multa['fecha']) ?></td>
                                <td class="px-6 py-3 text-sm font-bold text-[#6C4523]">
                                    $<?= number_format($multa['valor'], 2, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($multas)): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                    No hay multas registradas.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

  
    <?php if ($tipo === 'libros'): ?>
        <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">
            <div class="bg-[#6C4523] text-white px-6 py-4">
                <h3 class="text-xl font-bold">Reporte de Libros</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#f4eee5] text-[#3b2412]">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm">#</th>
                            <th class="px-6 py-3 text-left text-sm">Título</th>
                            <th class="px-6 py-3 text-left text-sm">Autor</th>
                            <th class="px-6 py-3 text-left text-sm">Categoría</th>
                            <th class="px-6 py-3 text-left text-sm">Año</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($libros as $libro): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($libro['idlibro']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($libro['titulo']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($libro['autor'] ?? 'Sin autor') ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($libro['categoria']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($libro['año_publicacion']) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($libros)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    No hay libros registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

  
    <?php if ($tipo === 'beneficiarios'): ?>
        <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">
            <div class="bg-[#6C4523] text-white px-6 py-4">
                <h3 class="text-xl font-bold">Reporte de Beneficiarios</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#f4eee5] text-[#3b2412]">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm">#</th>
                            <th class="px-6 py-3 text-left text-sm">Nombre</th>
                            <th class="px-6 py-3 text-left text-sm">Documento</th>
                            <th class="px-6 py-3 text-left text-sm">Teléfono</th>
                            <th class="px-6 py-3 text-left text-sm">Correo</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($beneficiarios as $beneficiario): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($beneficiario['id_usuario']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($beneficiario['nombre']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($beneficiario['documento']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($beneficiario['telefono']) ?></td>
                                <td class="px-6 py-3 text-sm"><?= htmlspecialchars($beneficiario['email']) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($beneficiarios)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    No hay beneficiarios registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>