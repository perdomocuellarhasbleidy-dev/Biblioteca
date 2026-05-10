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

$total_prestamos = 0;
$total_prestamos_activos = 0;
$total_devoluciones = 0;
$total_multas = 0;
$valor_total_multas = 0;

try {
    $stmt = $db->prepare("SELECT COUNT(*) FROM prestamo WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $total_prestamos = $stmt->fetchColumn();

    $stmt = $db->prepare("SELECT COUNT(*) FROM prestamo WHERE id_usuario = ? AND estado = 'Activo'");
    $stmt->execute([$id_usuario]);
    $total_prestamos_activos = $stmt->fetchColumn();

    $stmt = $db->prepare("SELECT COUNT(*) FROM devolucion WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $total_devoluciones = $stmt->fetchColumn();

    $stmt = $db->prepare("
        SELECT COUNT(*) 
        FROM multa m
        INNER JOIN prestamo p ON m.idprestamo = p.idprestamo
        WHERE p.id_usuario = ?
    ");
    $stmt->execute([$id_usuario]);
    $total_multas = $stmt->fetchColumn();

    $stmt = $db->prepare("
        SELECT COALESCE(SUM(m.valor), 0)
        FROM multa m
        INNER JOIN prestamo p ON m.idprestamo = p.idprestamo
        WHERE p.id_usuario = ?
    ");
    $stmt->execute([$id_usuario]);
    $valor_total_multas = $stmt->fetchColumn();

} catch (Exception $e) {
    $error = "Error al cargar el panel del beneficiario: " . $e->getMessage();
}

$titulo = "Panel Beneficiario";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 bg-[#f7f1e8] min-h-screen">

    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

   
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#6C4523] via-[#4a2b16] to-[#2b1609] text-white shadow-2xl mb-8">

        <div class="absolute right-0 top-0 w-72 h-72 bg-white opacity-10 rounded-full translate-x-24 -translate-y-24"></div>
        <div class="absolute right-32 bottom-0 w-40 h-40 bg-[#c4a882] opacity-20 rounded-full translate-y-16"></div>

        <div class="relative p-10 md:p-12">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-8">

                <div>
                    <p class="text-sm uppercase tracking-[0.25em] text-[#e6c9a8] mb-3">
                        Biblioteca Humberto Montealegre Sánchez
                    </p>

                    <h1 class="text-4xl md:text-5xl font-black leading-tight">
                        Hola, <?= htmlspecialchars($nombreUsuario) ?>
                    </h1>

                    <p class="mt-4 text-white/80 text-lg max-w-2xl">
                        Bienvenido a tu panel personal. Este espacio resume tu actividad dentro de la biblioteca y te acompaña en tu camino lector.
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-6 border border-white/20 min-w-[230px]">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center text-3xl">
                            <i class="fas fa-user-graduate"></i>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-5 mb-8">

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
            <p class="text-sm text-gray-500">Préstamos activos</p>
            <h3 class="text-4xl font-black text-green-600 mt-2">
                <?= $total_prestamos_activos ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                <i class="fas fa-undo-alt text-xl"></i>
            </div>
            <p class="text-sm text-gray-500">Devoluciones</p>
            <h3 class="text-4xl font-black text-blue-600 mt-2">
                <?= $total_devoluciones ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center mb-4">
                <i class="fas fa-file-invoice-dollar text-xl"></i>
            </div>
            <p class="text-sm text-gray-500">Multas</p>
            <h3 class="text-4xl font-black text-red-600 mt-2">
                <?= $total_multas ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-[#f4eee5] text-[#6C4523] flex items-center justify-center mb-4">
                <i class="fas fa-coins text-xl"></i>
            </div>
            <p class="text-sm text-gray-500">Valor multas</p>
            <h3 class="text-3xl font-black text-[#6C4523] mt-2">
                $<?= number_format($valor_total_multas, 2, ',', '.') ?>
            </h3>
        </div>

    </div>

  
    <div class="bg-white rounded-[2rem] shadow border border-gray-200 overflow-hidden mb-8">

        <div class="grid grid-cols-1 lg:grid-cols-2">

            
            <div class="p-10 flex flex-col justify-center">

                <p class="text-sm uppercase tracking-[0.25em] text-[#9b806e] mb-3">
                    Nuestra biblioteca
                </p>

                <h2 class="text-4xl font-black text-[#3b2412] leading-tight mb-5">
                    Un espacio para leer, imaginar y aprender
                </h2>

                <p class="text-gray-600 text-lg leading-relaxed mb-5">
                    
                </p>

                <p class="text-gray-600 text-lg leading-relaxed">
                    

                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div class="bg-[#f7f1e8] rounded-3xl p-5">
                        <div class="w-12 h-12 rounded-2xl bg-white text-[#6C4523] flex items-center justify-center mb-4 shadow">
                            <i class="fas fa-book-open text-xl"></i>
                        </div>
                        <h3 class="font-black text-[#3b2412] mb-2">
                            Lectura
                        </h3>
                        <p class="text-sm text-gray-600">
                            Un camino para descubrir historias y nuevos conocimientos.
                        </p>
                    </div>

                    <div class="bg-[#f7f1e8] rounded-3xl p-5">
                        <div class="w-12 h-12 rounded-2xl bg-white text-[#6C4523] flex items-center justify-center mb-4 shadow">
                            <i class="fas fa-lightbulb text-xl"></i>
                        </div>
                        <h3 class="font-black text-[#3b2412] mb-2">
                            Ideas
                        </h3>
                        <p class="text-sm text-gray-600">
                            Un espacio para pensar, preguntar y aprender.
                        </p>
                    </div>

                    <div class="bg-[#f7f1e8] rounded-3xl p-5">
                        <div class="w-12 h-12 rounded-2xl bg-white text-[#6C4523] flex items-center justify-center mb-4 shadow">
                            <i class="fas fa-seedling text-xl"></i>
                        </div>
                        <h3 class="font-black text-[#3b2412] mb-2">
                            Crecimiento
                        </h3>
                        <p class="text-sm text-gray-600">
                            Cada libro ayuda a fortalecer la formación personal.
                        </p>
                    </div>

                </div>
            </div>

            
            <div class="relative min-h-[420px] bg-[#3b2412] overflow-hidden">

                <img 
                    src="../../img/biblioteca.jpg" 
                    alt="Biblioteca"
                    class="w-full h-full object-cover opacity-90"
                >

                <div class="absolute inset-0 bg-gradient-to-t from-[#3b2412]/80 via-transparent to-transparent"></div>

                <div class="absolute bottom-8 left-8 right-8 text-white">
                    <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center mb-4">
                        <i class="fas fa-feather-alt text-2xl"></i>
                    </div>

                    <h3 class="text-2xl font-black">
                        Leer también es construir futuro
                    </h3>

                    <p class="text-white/80 mt-2 text-sm">
                        Cada página abre una posibilidad para aprender algo nuevo.
                    </p>
                </div>

            </div>

        </div>

    </div>

    <!-- FRASE FINAL -->
    <div class="bg-gradient-to-r from-[#3b2412] to-[#6C4523] rounded-[2rem] shadow-2xl p-10 text-center text-white">

        <div class="mx-auto w-16 h-16 rounded-full bg-white/15 flex items-center justify-center mb-5">
            <i class="fas fa-book-open text-2xl"></i>
        </div>

        <h2 class="text-3xl font-black">
            “Un lector vive mil vidas antes de morir.”
        </h2>

        <p class="text-white/80 mt-4 text-lg">
            Sigue explorando, aprendiendo y disfrutando de tu experiencia en la biblioteca.
        </p>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>