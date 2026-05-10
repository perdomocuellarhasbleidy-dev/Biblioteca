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

$error = "";
$busqueda = trim($_GET['buscar'] ?? '');

$multas = [];
$total_multas = 0;
$total_valor = 0;

try {
    if (!empty($busqueda)) {
        $sql = "SELECT 
                    m.idmulta,
                    m.idprestamo,
                    m.motivo,
                    m.fecha,
                    m.valor,
                    p.fecha_prestamo,
                    p.estado AS estado_prestamo,
                    l.titulo AS libro,
                    l.categoria,
                    a.nombre AS autor
                FROM multa m
                INNER JOIN prestamo p ON m.idprestamo = p.idprestamo
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN autor a ON l.idautor = a.idautor
                WHERE p.id_usuario = ?
                AND (
                    l.titulo LIKE ?
                    OR l.categoria LIKE ?
                    OR a.nombre LIKE ?
                    OR m.motivo LIKE ?
                    OR m.fecha LIKE ?
                    OR m.valor LIKE ?
                    OR p.estado LIKE ?
                    OR m.idmulta LIKE ?
                    OR m.idprestamo LIKE ?
                )
                ORDER BY m.idmulta DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $id_usuario,
            "%$busqueda%",
            "%$busqueda%",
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
                    m.idmulta,
                    m.idprestamo,
                    m.motivo,
                    m.fecha,
                    m.valor,
                    p.fecha_prestamo,
                    p.estado AS estado_prestamo,
                    l.titulo AS libro,
                    l.categoria,
                    a.nombre AS autor
                FROM multa m
                INNER JOIN prestamo p ON m.idprestamo = p.idprestamo
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN autor a ON l.idautor = a.idautor
                WHERE p.id_usuario = ?
                ORDER BY m.idmulta DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$id_usuario]);
    }

    $multas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($multas as $multa) {
        $total_multas++;
        $total_valor += (float)($multa['valor'] ?? 0);
    }

} catch (Exception $e) {
    $error = "Error al cargar tus multas: " . $e->getMessage();
}

$titulo = "Mis Multas";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 bg-[#f7f1e8] min-h-screen space-y-6">

  
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#6C4523] via-[#4a2b16] to-[#2b1609] text-white shadow-2xl">

        <div class="absolute right-0 top-0 w-72 h-72 bg-white opacity-10 rounded-full translate-x-24 -translate-y-24"></div>
        <div class="absolute right-32 bottom-0 w-40 h-40 bg-[#c4a882] opacity-20 rounded-full translate-y-16"></div>

        <div class="relative p-10">
            <h1 class="text-4xl font-black leading-tight">
                Mis Multas
            </h1>

           
        </div>
    </div>

   
    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

   
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-[#f4eee5] text-[#6C4523] flex items-center justify-center mb-4">
                <i class="fas fa-file-invoice-dollar text-xl"></i>
            </div>

            <p class="text-sm text-gray-500">Total multas</p>
            <h3 class="text-4xl font-black text-[#6C4523] mt-2">
                <?= $total_multas ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center mb-4">
                <i class="fas fa-coins text-xl"></i>
            </div>

            <p class="text-sm text-gray-500">Valor total</p>
            <h3 class="text-3xl font-black text-red-600 mt-2">
                $<?= number_format($total_valor, 2, ',', '.') ?>
            </h3>
        </div>

    </div>

    

   
    <div class="bg-white rounded-3xl shadow border border-gray-200 overflow-hidden">

        <div class="bg-[#6C4523] text-white px-6 py-4">
            <h3 class="text-xl font-bold">Detalle de mis multas</h3>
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
                        <th class="px-6 py-3 text-left text-sm font-bold">Estado préstamo</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    <?php foreach ($multas as $multa): ?>

                        <?php
                            $estadoPrestamo = $multa['estado_prestamo'] ?? 'Sin estado';

                            if ($estadoPrestamo === 'Activo') {
                                $estadoClase = 'bg-green-100 text-green-700';
                            } elseif ($estadoPrestamo === 'Devuelto') {
                                $estadoClase = 'bg-blue-100 text-blue-700';
                            } elseif ($estadoPrestamo === 'Vencido') {
                                $estadoClase = 'bg-red-100 text-red-700';
                            } elseif ($estadoPrestamo === 'Pendiente') {
                                $estadoClase = 'bg-yellow-100 text-yellow-700';
                            } elseif ($estadoPrestamo === 'Rechazado') {
                                $estadoClase = 'bg-red-100 text-red-700';
                            } else {
                                $estadoClase = 'bg-gray-100 text-gray-700';
                            }
                        ?>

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

                            <td class="px-6 py-4 text-sm">
                                <span class="<?= $estadoClase ?> px-3 py-1 rounded-full text-xs font-bold">
                                    <?= htmlspecialchars($estadoPrestamo) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($multas)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                No tienes multas registradas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

   
    <div class="bg-gradient-to-r from-[#3b2412] to-[#6C4523] rounded-[2rem] shadow-2xl p-8 text-white">

        <div class="flex flex-col md:flex-row gap-5 items-center justify-between">

            <div>
                <h2 class="text-2xl font-black">
                    Recuerda devolver tus libros a tiempo
                </h2>

                <p class="text-white/80 mt-2 max-w-3xl">
                    Si aparece una multa en tu cuenta, revisa el motivo y solicita información al bibliotecario.
                </p>
            </div>

            <div class="w-16 h-16 rounded-3xl bg-white/15 flex items-center justify-center text-3xl">
                <i class="fas fa-book-open"></i>
            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>