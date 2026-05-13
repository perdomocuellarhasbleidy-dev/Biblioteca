<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'bibliotecario') {
    header("Location: ../usuarios/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$db = $database->conectar();


try {
    $totalBeneficiarios = $db->query("SELECT COUNT(*) FROM usuario WHERE id_rol = 2")->fetchColumn();
} catch (Exception $e) {
    $totalBeneficiarios = 0;
}

try {
    $totalLibros = $db->query("SELECT COUNT(*) FROM libro")->fetchColumn();
} catch (Exception $e) {
    $totalLibros = 0;
}

try {
    $totalPrestamos = $db->query("SELECT COUNT(*) FROM prestamo")->fetchColumn();
} catch (Exception $e) {
    $totalPrestamos = 0;
}

try {
    $totalMultas = $db->query("SELECT COUNT(*) FROM multa")->fetchColumn();
} catch (Exception $e) {
    $totalMultas = 0;
}

$actividad = [];
try {
    $stmt = $db->query("
        SELECT u.nombre, l.titulo
        FROM prestamo p
        JOIN usuario u ON p.id_usuario = u.id_usuario
        JOIN libro l ON p.id_libro = l.id_libro
        ORDER BY p.id_prestamo DESC
        LIMIT 5
    ");
    $actividad = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $actividad = [];
}

$titulo = "Panel Bibliotecario";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6">

    
    <div class="bg-gradient-to-r from-[#6C4523] to-[#3b2412] text-white p-8 rounded-3xl shadow-lg mb-8">
        <h2 class="text-3xl font-bold">Bienvenido</h2>
        <p class="mt-2 text-sm opacity-80">
            Panel de control de la biblioteca Humberto Montealegre Sánchez.
        </p>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-5 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">Beneficiarios</p>
            <h3 class="text-3xl font-bold text-[#6C4523]">
                <?= $totalBeneficiarios ?>
            </h3>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">Libros</p>
            <h3 class="text-3xl font-bold text-blue-600">
                <?= $totalLibros ?>
            </h3>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">Préstamos</p>
            <h3 class="text-3xl font-bold text-green-600">
                <?= $totalPrestamos ?>
            </h3>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">Multas</p>
            <h3 class="text-3xl font-bold text-red-500">
                <?= $totalMultas ?>
            </h3>
        </div>

    </div>

    <?php if ($totalMultas > 0): ?>
    <div class="bg-red-50 border border-red-200 p-5 rounded-2xl mb-8">
        <strong class="text-red-700"> Atención:</strong>
        <span class="text-red-600 text-sm">
            Hay <?= $totalMultas ?> multas registradas.
        </span>
    </div>
    <?php endif; ?>

   

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
