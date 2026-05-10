<?php
session_start();

if (!isset($_SESSION['usuario']) || strtolower($_SESSION['usuario']['rol']) !== 'usuario') {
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

$total_prestamos = 0;
$total_activos = 0;
$total_devueltos = 0;
$total_vencidos = 0;
$prestamos = [];

try {
   
    $stmt = $db->prepare("SELECT COUNT(*) FROM prestamo WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $total_prestamos = $stmt->fetchColumn();

    $stmt = $db->prepare("SELECT COUNT(*) FROM prestamo WHERE id_usuario = ? AND estado = 'Activo'");
    $stmt->execute([$id_usuario]);
    $total_activos = $stmt->fetchColumn();

    $stmt = $db->prepare("SELECT COUNT(*) FROM prestamo WHERE id_usuario = ? AND estado = 'Devuelto'");
    $stmt->execute([$id_usuario]);
    $total_devueltos = $stmt->fetchColumn();

    $stmt = $db->prepare("SELECT COUNT(*) FROM prestamo WHERE id_usuario = ? AND estado = 'Vencido'");
    $stmt->execute([$id_usuario]);
    $total_vencidos = $stmt->fetchColumn();

    /* LISTADO DE PRÉSTAMOS DEL USUARIO */
    if (!empty($busqueda)) {
        $sql = "SELECT 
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
                AND (
                    l.titulo LIKE ?
                    OR l.categoria LIKE ?
                    OR a.nombre LIKE ?
                    OR p.estado LIKE ?
                    OR p.fecha_prestamo LIKE ?
                    OR p.idprestamo LIKE ?
                )
                ORDER BY p.idprestamo DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $id_usuario,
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
                ORDER BY p.idprestamo DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$id_usuario]);
    }

    $prestamos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $error = "Error al cargar tus préstamos: " . $e->getMessage();
}

$titulo = "Mis Préstamos";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 bg-[#f7f1e8] min-h-screen space-y-6">

    
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#6C4523] via-[#4a2b16] to-[#2b1609] text-white shadow-2xl">

        <div class="absolute right-0 top-0 w-72 h-72 bg-white opacity-10 rounded-full translate-x-24 -translate-y-24"></div>
        <div class="absolute right-32 bottom-0 w-40 h-40 bg-[#c4a882] opacity-20 rounded-full translate-y-16"></div>

        <div class="relative p-10">

            <h1 class="text-4xl font-black leading-tight">
                Mis Préstamos
            </h1>

            
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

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
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>

            <p class="text-sm text-gray-500">Vencidos</p>
            <h3 class="text-4xl font-black text-red-600 mt-2">
                <?= $total_vencidos ?>
            </h3>
        </div>

    </div>

   
    






   
    <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">

        <div class="bg-[#6C4523] text-white px-6 py-4">
            <h3 class="text-xl font-bold">Detalle de mis préstamos</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-[#f4eee5] text-[#3b2412]">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-bold">#</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Libro</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Autor</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Categoría</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Año</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Fecha préstamo</th>
                        <th class="px-6 py-3 text-left text-sm font-bold">Estado</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    <?php foreach ($prestamos as $prestamo): ?>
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
                                <?= htmlspecialchars($prestamo['año_publicacion'] ?? 'Sin año') ?>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <?= htmlspecialchars($prestamo['fecha_prestamo']) ?>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <?php if ($prestamo['estado'] == 'Activo'): ?>
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                        Activo
                                    </span>
                                <?php elseif ($prestamo['estado'] == 'Devuelto'): ?>
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">
                                        Devuelto
                                    </span>
                                <?php elseif ($prestamo['estado'] == 'Vencido'): ?>
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                                        Vencido
                                    </span>
                                <?php else: ?>
                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">
                                        <?= htmlspecialchars($prestamo['estado']) ?>
                                    </span>
                                <?php endif; ?>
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

   
    <div class="bg-gradient-to-r from-[#3b2412] to-[#6C4523] rounded-[2rem] shadow-2xl p-8 text-white">

        <div class="flex flex-col md:flex-row gap-5 items-center justify-between">

            <div>
                <h2 class="text-2xl font-black">
                    Recuerda cuidar tus libros prestados
                </h2>

                <p class="text-white/80 mt-2 max-w-3xl">
                    Los libros son recursos compartidos. Devolverlos a tiempo permite que otros beneficiarios también puedan disfrutar de la lectura y el aprendizaje.
                </p>
            </div>

            <div class="w-16 h-16 rounded-3xl bg-white/15 flex items-center justify-center text-3xl">
                <i class="fas fa-book-open"></i>
            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>