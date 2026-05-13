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

$error = "";
$exito = "";

$busqueda = trim($_GET['buscar'] ?? '');
$filtro_disponibilidad = trim($_GET['disponibilidad'] ?? '');

$libros = [];
$total_libros = 0;
$total_disponibles = 0;
$total_prestados = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['solicitar_prestamo'])) {

    $idlibro = trim($_POST['idlibro'] ?? '');
    $fecha_prestamo = trim($_POST['fecha_prestamo'] ?? date('Y-m-d'));

    if (empty($idlibro)) {
        $error = "No se pudo identificar el libro seleccionado.";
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

                $sqlDuplicado = "SELECT COUNT(*) 
                                 FROM prestamo 
                                 WHERE idlibro = ? 
                                 AND id_usuario = ? 
                                 AND estado = 'Pendiente'";

                $stmtDuplicado = $db->prepare($sqlDuplicado);
                $stmtDuplicado->execute([$idlibro, $id_usuario]);
                $solicitudDuplicada = $stmtDuplicado->fetchColumn();

                if ($solicitudDuplicada > 0) {
                    $error = "Ya tienes una solicitud pendiente para este libro.";
                } else {

                    $sqlInsertar = "INSERT INTO prestamo 
                                    (idlibro, id_usuario, fecha_prestamo, estado) 
                                    VALUES (?, ?, ?, 'Pendiente')";

                    $stmtInsertar = $db->prepare($sqlInsertar);
                    $stmtInsertar->execute([
                        $idlibro,
                        $id_usuario,
                        $fecha_prestamo
                    ]);

                    header("Location: catalogo_libros.php?solicitado=1");
                    exit;
                }
            }

        } catch (PDOException $e) {
            $error = "Error al solicitar el préstamo: " . $e->getMessage();
        }
    }
}

if (isset($_GET['solicitado'])) {
    $exito = "¡Solicitud enviada con éxito! El bibliotecario debe revisar y aceptar tu préstamo.";
}

try {
    $sql = "SELECT 
                l.idlibro,
                l.idautor,
                l.titulo,
                l.categoria,
                l.`año_publicacion`,
                l.consultar_libro,
                a.nombre AS autor,

                (
                    SELECT COUNT(*) 
                    FROM prestamo p 
                    WHERE p.idlibro = l.idlibro
                    AND p.estado IN ('Activo', 'Vencido', 'Pendiente')
                ) AS prestamos_activos,

                (
                    SELECT COUNT(*) 
                    FROM prestamo p2
                    WHERE p2.idlibro = l.idlibro
                    AND p2.id_usuario = ?
                    AND p2.estado = 'Pendiente'
                ) AS solicitud_mia,

                (
                    SELECT p3.estado
                    FROM prestamo p3
                    WHERE p3.idlibro = l.idlibro
                    AND p3.id_usuario = ?
                    ORDER BY p3.idprestamo DESC
                    LIMIT 1
                ) AS ultimo_estado_mio

            FROM libro l
            LEFT JOIN autor a ON l.idautor = a.idautor";

    $condiciones = [];
    $params = [$id_usuario, $id_usuario];

    if (!empty($busqueda)) {
        $condiciones[] = "(
            l.titulo LIKE ?
            OR l.categoria LIKE ?
            OR l.`año_publicacion` LIKE ?
            OR l.consultar_libro LIKE ?
            OR a.nombre LIKE ?
        )";

        $params[] = "%$busqueda%";
        $params[] = "%$busqueda%";
        $params[] = "%$busqueda%";
        $params[] = "%$busqueda%";
        $params[] = "%$busqueda%";
    }

    if ($filtro_disponibilidad === 'disponible') {
        $condiciones[] = "(
            SELECT COUNT(*) 
            FROM prestamo p 
            WHERE p.idlibro = l.idlibro
            AND p.estado IN ('Activo', 'Vencido', 'Pendiente')
        ) = 0";
    }

    if ($filtro_disponibilidad === 'prestado') {
        $condiciones[] = "(
            SELECT COUNT(*) 
            FROM prestamo p 
            WHERE p.idlibro = l.idlibro
            AND p.estado IN ('Activo', 'Vencido', 'Pendiente')
        ) > 0";
    }

    if (!empty($condiciones)) {
        $sql .= " WHERE " . implode(" AND ", $condiciones);
    }

    $sql .= " ORDER BY l.titulo ASC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    $libros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total_libros = count($libros);

    foreach ($libros as $libro) {
        if ((int)$libro['prestamos_activos'] > 0) {
            $total_prestados++;
        } else {
            $total_disponibles++;
        }
    }

} catch (Exception $e) {
    $error = "Error al cargar el catálogo de libros: " . $e->getMessage();
}

$titulo = "Catálogo de Libros";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 bg-[#f7f1e8] min-h-screen space-y-6">

    
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#6C4523] via-[#4a2b16] to-[#2b1609] text-white shadow-2xl">

        <div class="absolute right-0 top-0 w-72 h-72 bg-white opacity-10 rounded-full translate-x-24 -translate-y-24"></div>
        <div class="absolute right-32 bottom-0 w-40 h-40 bg-[#c4a882] opacity-20 rounded-full translate-y-16"></div>

        <div class="relative p-10">
            <h1 class="text-4xl font-black leading-tight">
                Catálogo de Libros
            </h1>

           
        </div>
    </div>

   
    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($exito)): ?>
        <div class="bg-green-600 text-white p-4 rounded-lg">
            <?= htmlspecialchars($exito) ?>
        </div>
    <?php endif; ?>

   
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-[#f4eee5] text-[#6C4523] flex items-center justify-center mb-4">
                <i class="fas fa-book text-xl"></i>
            </div>

            <p class="text-sm text-gray-500">Libros encontrados</p>
            <h3 class="text-4xl font-black text-[#6C4523] mt-2">
                <?= $total_libros ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-green-100 text-green-700 flex items-center justify-center mb-4">
                <i class="fas fa-check-circle text-xl"></i>
            </div>

            <p class="text-sm text-gray-500">Disponibles</p>
            <h3 class="text-4xl font-black text-green-600 mt-2">
                <?= $total_disponibles ?>
            </h3>
        </div>

        <div class="bg-white rounded-3xl shadow p-6 border border-gray-200">
            <div class="w-12 h-12 rounded-2xl bg-yellow-100 text-yellow-700 flex items-center justify-center mb-4">
                <i class="fas fa-clock text-xl"></i>
            </div>

            <p class="text-sm text-gray-500">Prestados / pendientes</p>
            <h3 class="text-4xl font-black text-yellow-600 mt-2">
                <?= $total_prestados ?>
            </h3>
        </div>

    </div>

    
    <div class="bg-white p-6 rounded-3xl shadow border border-gray-200">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <div class="md:col-span-2">
                <input 
                    type="text" 
                    name="buscar"
                    value="<?= htmlspecialchars($busqueda) ?>"
                    class="border border-gray-300 rounded-xl p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]" 
                    placeholder="Buscar por título, autor, categoría, año o ubicación..."
                >
            </div>

            

            <div class="flex gap-3">
                <button 
                    type="submit"
                    class="bg-[#6C4523] text-white rounded-xl px-6 py-3 hover:bg-[#3b2412] transition w-full">
                    Buscar
                </button>

               
            </div>

        </form>
    </div>

    
    <div>
        <h2 class="text-2xl font-black text-[#3b2412] mb-5">
            Libros del catálogo
        </h2>

        <?php if (empty($libros)): ?>
            <div class="bg-white rounded-3xl p-10 text-center shadow text-gray-500">
                No se encontraron libros con esos filtros.
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            <?php foreach ($libros as $libro): ?>

                <?php
                    $ocupado = ((int)$libro['prestamos_activos'] > 0);
                    $solicitudMia = ((int)$libro['solicitud_mia'] > 0);
                    $ultimoEstadoMio = $libro['ultimo_estado_mio'] ?? '';

                    if ($solicitudMia) {
                        $estadoTexto = 'Solicitud pendiente';
                        $estadoClase = 'bg-yellow-100 text-yellow-700';
                        $mensajeEstado = 'Ya solicitaste este libro. Espera la aprobación del bibliotecario.';
                        $mensajeClase = 'bg-yellow-50 text-yellow-700';
                    } elseif ($ultimoEstadoMio === 'Activo') {
                        $estadoTexto = 'Solicitud aceptada';
                        $estadoClase = 'bg-green-100 text-green-700';
                        $mensajeEstado = 'Tu solicitud fue aceptada. Este préstamo ya se encuentra activo.';
                        $mensajeClase = 'bg-green-50 text-green-700';
                    } elseif ($ultimoEstadoMio === 'Rechazado') {
                        $estadoTexto = 'Solicitud rechazada';
                        $estadoClase = 'bg-red-100 text-red-700';
                        $mensajeEstado = 'Tu solicitud fue rechazada por el bibliotecario.';
                        $mensajeClase = 'bg-red-50 text-red-700';
                    } elseif ($ocupado) {
                        $estadoTexto = 'No disponible';
                        $estadoClase = 'bg-red-100 text-red-700';
                        $mensajeEstado = 'Este libro no está disponible actualmente.';
                        $mensajeClase = 'bg-red-50 text-red-700';
                    } else {
                        $estadoTexto = 'Disponible';
                        $estadoClase = 'bg-green-100 text-green-700';
                        $mensajeEstado = 'Este libro está disponible para solicitar préstamo.';
                        $mensajeClase = 'bg-green-50 text-green-700';
                    }
                ?>

                <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-[#e5d8c8] hover:shadow-2xl transition">

                    <!-- CABECERA DEL LIBRO -->
                    <div class="bg-gradient-to-br from-[#3b2412] to-[#8a5a32] text-white p-6 min-h-44 relative">

                        <span class="absolute top-5 right-5 <?= $estadoClase ?> px-3 py-1 rounded-full text-xs font-bold">
                            <?= $estadoTexto ?>
                        </span>

                        <p class="text-xs uppercase tracking-widest opacity-80 pr-24">
                            <?= htmlspecialchars($libro['categoria'] ?? 'Sin categoría') ?>
                        </p>

                        <h3 class="text-2xl font-black mt-3 leading-tight pr-4">
                            <?= htmlspecialchars($libro['titulo']) ?>
                        </h3>

                    </div>

                    <!-- CUERPO -->
                    <div class="p-6 space-y-4">

                        <div>
                            <p class="text-xs text-gray-500 uppercase">Autor</p>
                            <p class="font-semibold text-[#3b2412]">
                                <?= !empty($libro['autor']) ? htmlspecialchars($libro['autor']) : 'Sin autor registrado' ?>
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">

                            <div class="bg-[#f7f1e8] rounded-2xl p-4">
                                <p class="text-xs text-gray-500">Año</p>
                                <p class="font-bold text-[#6C4523]">
                                    <?= htmlspecialchars($libro['año_publicacion'] ?? 'Sin año') ?>
                                </p>
                            </div>

                            <div class="bg-[#f7f1e8] rounded-2xl p-4">
                                <p class="text-xs text-gray-500">Estado</p>
                                <p class="font-bold">
                                    <?= htmlspecialchars($estadoTexto) ?>
                                </p>
                            </div>

                        </div>

                        <div class="bg-gray-50 rounded-2xl p-4">
                            <p class="text-xs text-gray-500">Ubicación / Consulta</p>
                            <p class="text-sm text-gray-700">
                                <?= !empty($libro['consultar_libro'])
                                    ? htmlspecialchars($libro['consultar_libro'])
                                    : 'Sin información registrada' ?>
                            </p>
                        </div>

                        <div class="<?= $mensajeClase ?> rounded-2xl p-4">
                            <p class="text-sm font-semibold">
                                <?= htmlspecialchars($mensajeEstado) ?>
                            </p>
                        </div>

                        <?php if (!$ocupado && !$solicitudMia): ?>
                            <button 
                                type="button"
                                onclick="abrirModalSolicitud(
                                    '<?= htmlspecialchars($libro['idlibro'], ENT_QUOTES) ?>',
                                    '<?= htmlspecialchars($libro['titulo'], ENT_QUOTES) ?>'
                                )"
                                class="w-full bg-[#6C4523] text-white rounded-2xl px-5 py-3 font-bold hover:bg-[#3b2412] transition">
                                <?= $ultimoEstadoMio === 'Rechazado' ? 'Solicitar nuevamente' : 'Solicitar préstamo' ?>
                            </button>
                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>
    </div>

  
    <div class="bg-gradient-to-r from-[#3b2412] to-[#6C4523] rounded-[2rem] shadow-2xl p-8 text-white">

        <div class="flex flex-col md:flex-row gap-5 items-center justify-between">

            <div>
                <h2 class="text-2xl font-black">
                    Cada libro es una nueva posibilidad
                </h2>

                <p class="text-white/80 mt-2 max-w-3xl">
                    Explora el catálogo, solicita un libro disponible y revisa si tu solicitud fue aceptada o rechazada.
                </p>
            </div>

            <div class="w-16 h-16 rounded-3xl bg-white/15 flex items-center justify-center text-3xl">
                <i class="fas fa-book-open"></i>
            </div>

        </div>

    </div>

</div>


<div id="modalSolicitud" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">

    <div class="bg-[#f4eee5] w-[780px] max-w-[95%] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

        <div class="px-8 py-6 border-b border-[#8d8476]">
            <h3 class="text-2xl text-[#7a5432]">
                Solicitar <span class="font-bold text-[#3b2412]">prestamo de Libro</span>
            </h3>
        </div>

        <form method="POST" class="px-8 py-7">

            <input type="hidden" name="solicitar_prestamo" value="1">

            <div class="grid grid-cols-1 gap-6">

                <div class="grid grid-cols-1 md:grid-cols-[150px_1fr] gap-4 items-center">
                    <label class="text-[#6C4523] font-bold">
                        Libro:
                    </label>

                    <select 
                        name="idlibro"
                        id="modal_idlibro"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                        <option value="">Seleccionar Libro</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-[150px_1fr] gap-4 items-center">
                    <label class="text-[#6C4523] font-bold">
                        Beneficiario:
                    </label>

                    <select 
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        disabled
                    >
                        <option>
                            <?= htmlspecialchars($nombreUsuario) ?><?= !empty($documentoUsuario) ? ' - ' . htmlspecialchars($documentoUsuario) : '' ?>
                        </option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-[150px_1fr] gap-4 items-center">
                    <label class="text-[#6C4523] font-bold">
                        Fecha Prestamo:
                    </label>

                    <input 
                        type="date"
                        name="fecha_prestamo"
                        id="fecha_prestamo"
                        value="<?= date('Y-m-d') ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                </div>

                <div class="grid grid-cols-1 md:grid-cols-[150px_1fr] gap-4 items-center">
                    <label class="text-[#6C4523] font-bold">
                        Fecha Devolucion:
                    </label>

                    <input 
                        type="date"
                        id="fecha_devolucion"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        readonly
                    >
                </div>

            </div>

            <div class="flex justify-end gap-5 mt-10">
                <button 
                    type="button" 
                    onclick="cerrarModalSolicitud()"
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<script>
function calcularFechaDevolucion() {
    const fechaPrestamo = document.getElementById('fecha_prestamo').value;
    const fechaDevolucion = document.getElementById('fecha_devolucion');

    if (!fechaPrestamo) {
        fechaDevolucion.value = '';
        return;
    }

    const fecha = new Date(fechaPrestamo + 'T00:00:00');
    fecha.setDate(fecha.getDate() + 30);

    const year = fecha.getFullYear();
    const month = String(fecha.getMonth() + 1).padStart(2, '0');
    const day = String(fecha.getDate()).padStart(2, '0');

    fechaDevolucion.value = `${year}-${month}-${day}`;
}

function abrirModalSolicitud(idlibro, titulo) {
    const selectLibro = document.getElementById('modal_idlibro');

    selectLibro.innerHTML = '';

    const opcion = document.createElement('option');
    opcion.value = idlibro;
    opcion.textContent = titulo;
    opcion.selected = true;

    selectLibro.appendChild(opcion);

    document.getElementById('fecha_prestamo').value = new Date().toISOString().split('T')[0];
    calcularFechaDevolucion();

    document.getElementById('modalSolicitud').classList.remove('hidden');
}

function cerrarModalSolicitud() {
    document.getElementById('modalSolicitud').classList.add('hidden');
}

const modalSolicitud = document.getElementById('modalSolicitud');

if (modalSolicitud) {
    modalSolicitud.addEventListener('click', function(e) {
        if (e.target === modalSolicitud) {
            cerrarModalSolicitud();
        }
    });
}

const fechaPrestamoInput = document.getElementById('fecha_prestamo');

if (fechaPrestamoInput) {
    fechaPrestamoInput.addEventListener('change', calcularFechaDevolucion);
}

calcularFechaDevolucion();

</script>