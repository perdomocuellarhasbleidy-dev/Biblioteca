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
    $idmulta = $_GET['eliminar'];

    try {
        $sql = "DELETE FROM multa WHERE idmulta = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$idmulta]);

        header("Location: multas.php?eliminado=1");
        exit;

    } catch (PDOException $e) {
        $error = "No se pudo eliminar la multa. Puede estar relacionada con otros registros.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $accion = $_POST['accion'] ?? '';
    $idmulta = $_POST['idmulta'] ?? '';
    $idprestamo = trim($_POST['idprestamo'] ?? '');
    $motivo = trim($_POST['motivo'] ?? '');
    $fecha = trim($_POST['fecha'] ?? '');
    $valor = trim($_POST['valor'] ?? '');

    if (empty($idprestamo) || empty($motivo) || empty($fecha) || empty($valor)) {
        $error = "Por favor, complete todos los campos.";
    } else {
        try {
            if ($accion == 'editar') {

                $sql = "UPDATE multa 
                        SET idprestamo = ?, 
                            motivo = ?, 
                            fecha = ?, 
                            valor = ?
                        WHERE idmulta = ?";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    $idprestamo,
                    $motivo,
                    $fecha,
                    $valor,
                    $idmulta
                ]);

                header("Location: multas.php?actualizado=1");
                exit;

            } else {

                $sql = "INSERT INTO multa 
                        (idprestamo, motivo, fecha, valor) 
                        VALUES (?, ?, ?, ?)";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    $idprestamo,
                    $motivo,
                    $fecha,
                    $valor
                ]);

                header("Location: multas.php?registrado=1");
                exit;
            }

        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "No se pudo guardar la multa. Verifique que el préstamo seleccionado exista.";
            } else {
                $error = "Error al guardar la multa: " . $e->getMessage();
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


$multa_editar = null;

if (isset($_GET['editar'])) {
    try {
        $sql = "SELECT 
                    idmulta,
                    idprestamo,
                    motivo,
                    fecha,
                    valor
                FROM multa
                WHERE idmulta = ?";

        $stmt = $db->prepare($sql);
        $stmt->execute([$_GET['editar']]);

        $multa_editar = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$multa_editar) {
            header("Location: multas.php");
            exit;
        }

    } catch (Exception $e) {
        $error = "Error al cargar la multa para editar: " . $e->getMessage();
    }
}


$busqueda = trim($_GET['buscar'] ?? '');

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
                    u.nombre AS beneficiario,
                    u.documento
                FROM multa m
                LEFT JOIN prestamo p ON m.idprestamo = p.idprestamo
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
                WHERE m.motivo LIKE ?
                   OR m.fecha LIKE ?
                   OR m.valor LIKE ?
                   OR m.idmulta LIKE ?
                   OR m.idprestamo LIKE ?
                   OR l.titulo LIKE ?
                   OR u.nombre LIKE ?
                   OR u.documento LIKE ?
                ORDER BY m.idmulta DESC";

        $stmt = $db->prepare($sql);

        $stmt->execute([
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
                    u.nombre AS beneficiario,
                    u.documento
                FROM multa m
                LEFT JOIN prestamo p ON m.idprestamo = p.idprestamo
                LEFT JOIN libro l ON p.idlibro = l.idlibro
                LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
                ORDER BY m.idmulta DESC";

        $stmt = $db->query($sql);
    }

    $multas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $multas = [];
    $error = "Error al recuperar las multas: " . $e->getMessage();
}

$total_multas = count($multas);

$titulo = "Gestión de Multas";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 space-y-6 bg-[#f7f1e8] min-h-screen">

  
    <div class="bg-gradient-to-r from-[#6C4523] to-[#3b2412] text-white p-8 rounded-3xl shadow-lg">
        <h2 class="text-3xl font-bold">Gestión de Multas</h2>
        
    </div>

  
    <?php if (!empty($error)): ?>
        <div class="bg-red-500 text-white p-4 rounded-lg">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($registro_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Multa registrada con éxito!
        </div>
    <?php endif; ?>

    <?php if ($actualizado_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Multa actualizada con éxito!
        </div>
    <?php endif; ?>

    <?php if ($eliminado_exitoso): ?>
        <div class="bg-green-500 text-white p-4 rounded-lg">
            ¡Multa eliminada con éxito!
        </div>
    <?php endif; ?>

   
    <div class="bg-white p-5 rounded-2xl shadow border border-gray-200">
        <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">

            <div class="bg-[#f7f1e8] rounded-xl p-4 w-full lg:w-60">
                <p class="text-sm text-gray-600">Multas encontradas</p>
                <h3 class="text-3xl font-bold text-[#6C4523]">
                    <?= $total_multas ?>
                </h3>
            </div>

            <form method="GET" class="flex flex-col md:flex-row gap-3 w-full">
                <input 
                    type="text" 
                    name="buscar"
                    value="<?= htmlspecialchars($busqueda) ?>"
                    class="border rounded-lg p-3 w-full focus:outline-none focus:ring-2 focus:ring-[#6C4523]" 
                    placeholder="Buscar por préstamo, libro, beneficiario, documento, motivo o valor..."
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
                    + Nueva Multa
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
                    <th class="px-6 py-4 text-left text-sm font-semibold">Motivo</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Fecha</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Valor</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold">Acciones</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">
                <?php foreach ($multas as $multa): ?>
                    <tr class="border-t border-gray-100 hover:bg-[#f7f7f7]">
                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($multa['idmulta']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($multa['idprestamo']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= !empty($multa['libro']) ? htmlspecialchars($multa['libro']) : 'Sin libro' ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= !empty($multa['beneficiario']) ? htmlspecialchars($multa['beneficiario']) : 'Sin beneficiario' ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($multa['documento'] ?? 'Sin documento') ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($multa['motivo']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <?= htmlspecialchars($multa['fecha']) ?>
                        </td>

                        <td class="px-6 py-4 text-sm font-bold text-[#6C4523]">
                            $<?= number_format($multa['valor'], 2, ',', '.') ?>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <div class="flex items-center justify-center gap-2">
                                <a href="multas.php?editar=<?= $multa['idmulta'] ?>" 
                                   class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center hover:bg-blue-600 transition-all duration-200 ease-in-out"
                                   title="Editar">
                                   <i class="fas fa-pencil-alt"></i>
                                </a>

                                <a href="#" 
                                   onclick="confirmarEliminar(<?= $multa['idmulta'] ?>)"
                                   class="w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-all duration-200 ease-in-out"
                                   title="Eliminar">
                                   <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($multas)): ?>
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                            No hay multas registradas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<div id="myModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">

    <div class="bg-[#f4eee5] w-[820px] max-w-[95%] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

        <div class="px-8 py-5 border-b border-[#8d8476]">
            <h3 class="text-2xl text-[#7a5432]">
                Generar <span class="font-bold text-[#3b2412]">Multa</span>
            </h3>
        </div>

        <form method="POST" class="px-4 py-4">

            <input type="hidden" name="accion" value="agregar">

            <div class="border border-[#9b8c80] rounded-md overflow-hidden bg-[#fff7f7]">

                <div class="border-b border-[#c8b8ad] px-5 py-2">
                    <p class="text-sm font-bold text-[#5a351c]">
                        Informacion de la Multa
                    </p>
                </div>

                <div class="px-5 py-4 border-b border-[#c8b8ad]">

                    <label for="idprestamo" class="block text-sm font-bold text-[#5a351c] mb-2">
                        Seleccione el préstamo
                    </label>

                    <select 
                        id="idprestamo" 
                        name="idprestamo" 
                        onchange="cargarInfoMulta(this)"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                        <option value="">Seleccione un préstamo</option>

                        <?php foreach ($prestamos_select as $prestamo): ?>
                            <option 
                                value="<?= htmlspecialchars($prestamo['idprestamo']) ?>"
                                data-libro="<?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro') ?>"
                                data-beneficiario="<?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario') ?>"
                                data-documento="<?= htmlspecialchars($prestamo['documento'] ?? 'Sin documento') ?>"
                            >
                                #<?= htmlspecialchars($prestamo['idprestamo']) ?> -
                                <?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro') ?> /
                                <?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <div class="mt-4 text-[#5a351c] text-lg leading-7">
                        <p>
                            Libro : 
                            <span class="font-bold" id="infoLibro">Seleccione un préstamo</span>
                        </p>

                        <p>
                            Beneficiario: 
                            <span class="font-bold" id="infoBeneficiario">---</span>
                        </p>

                        <p>
                            Documento: 
                            <span class="font-bold" id="infoDocumento">---</span>
                        </p>
                    </div>
                </div>

                <div class="px-5 py-4">

                    <div class="mb-4">
                        <label for="motivo" class="block text-lg text-[#5a351c] mb-1">
                            Motivo de la Multa :
                        </label>

                        <select 
                            id="motivo" 
                            name="motivo" 
                            class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                            required
                        >
                            <option value="">Seleccione un motivo</option>
                            <option value="Retraso">Retraso</option>
                            <option value="Devolución tardía">Devolución tardía</option>
                            <option value="Libro dañado">Libro dañado</option>
                            <option value="Libro perdido">Libro perdido</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label for="fecha" class="block text-lg text-[#5a351c] mb-1">
                                Fecha de la Multa :
                            </label>

                            <input 
                                type="date" 
                                id="fecha" 
                                name="fecha" 
                                class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                                required
                            >
                        </div>

                        <div>
                            <label for="dias_retraso" class="block text-lg text-[#5a351c] mb-1">
                                Dias de Retraso :
                            </label>

                            <input 
                                type="text" 
                                id="dias_retraso" 
                                class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                                placeholder="Ejemplo: 1 mes"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="valor" class="block text-lg text-[#5a351c] mb-1">
                            Valor :
                        </label>

                        <input 
                            type="number" 
                            id="valor" 
                            name="valor" 
                            step="0.01"
                            min="0"
                            class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                            placeholder="Ejemplo: 100000"
                            required
                        >
                    </div>

                </div>
            </div>

            <div class="flex justify-end gap-8 mt-4 mb-1">
                <button 
                    type="button" 
                    id="closeModal"
                    class="text-xs font-bold text-[#7a5432] bg-transparent px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                    Cancelar
                </button>

                <button 
                    type="submit"
                    class="text-xs font-bold text-white bg-[#5a351c] px-8 py-2 rounded-sm hover:bg-[#3b2412] transition">
                    Generar Multa
                </button>
            </div>

        </form>
    </div>
</div>


<?php if ($multa_editar): ?>
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">

    <div class="bg-[#f4eee5] w-[760px] max-w-[95%] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

        <div class="px-8 py-6 border-b border-[#8d8476]">
            <h3 class="text-2xl text-[#7a5432]">
                Editar <span class="font-bold text-[#3b2412]">Multa</span>
            </h3>
        </div>

        <form method="POST" class="px-8 py-7">

            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="idmulta" value="<?= htmlspecialchars($multa_editar['idmulta']) ?>">

            <div class="mb-5">
                <label for="editar_idprestamo" class="block text-xs font-bold text-[#6C4523] mb-2">
                    Préstamo
                </label>

                <select 
                    id="editar_idprestamo" 
                    name="idprestamo" 
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
                    <option value="">Seleccione un préstamo</option>

                    <?php foreach ($prestamos_select as $prestamo): ?>
                        <option 
                            value="<?= htmlspecialchars($prestamo['idprestamo']) ?>"
                            <?= $prestamo['idprestamo'] == $multa_editar['idprestamo'] ? 'selected' : '' ?>
                        >
                            #<?= htmlspecialchars($prestamo['idprestamo']) ?> -
                            <?= htmlspecialchars($prestamo['libro'] ?? 'Sin libro') ?> /
                            <?= htmlspecialchars($prestamo['beneficiario'] ?? 'Sin beneficiario') ?> -
                            <?= htmlspecialchars($prestamo['documento'] ?? 'Sin documento') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-5">
                <label for="editar_motivo" class="block text-xs font-bold text-[#6C4523] mb-2">
                    Motivo
                </label>

                <select 
                    id="editar_motivo" 
                    name="motivo" 
                    class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                    required
                >
                    <option value="">Seleccione un motivo</option>
                    <option value="Retraso" <?= $multa_editar['motivo'] == 'Retraso' ? 'selected' : '' ?>>Retraso</option>
                    <option value="Devolución tardía" <?= $multa_editar['motivo'] == 'Devolución tardía' ? 'selected' : '' ?>>Devolución tardía</option>
                    <option value="Libro dañado" <?= $multa_editar['motivo'] == 'Libro dañado' ? 'selected' : '' ?>>Libro dañado</option>
                    <option value="Libro perdido" <?= $multa_editar['motivo'] == 'Libro perdido' ? 'selected' : '' ?>>Libro perdido</option>
                    <option value="Otro" <?= $multa_editar['motivo'] == 'Otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-5">
                <div>
                    <label for="editar_fecha" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Fecha
                    </label>
                    <input 
                        type="date" 
                        id="editar_fecha" 
                        name="fecha" 
                        value="<?= htmlspecialchars($multa_editar['fecha']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                </div>

                <div>
                    <label for="editar_valor" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Valor
                    </label>
                    <input 
                        type="number" 
                        id="editar_valor" 
                        name="valor" 
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($multa_editar['valor']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                </div>
            </div>

            <div class="flex justify-end gap-5 mt-20">
                <a 
                    href="multas.php"
                    class="text-xs font-bold text-[#7a5432] bg-white px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                    Cancelar
                </a>

                <button 
                    type="submit"
                    class="text-xs font-bold text-white bg-[#5a351c] px-8 py-2 rounded-sm hover:bg-[#3b2412] transition">
                    Actualizar Multa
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

    function cargarInfoMulta(select) {
        const option = select.options[select.selectedIndex];

        document.getElementById('infoLibro').textContent = option.getAttribute('data-libro') || 'Seleccione un préstamo';
        document.getElementById('infoBeneficiario').textContent = option.getAttribute('data-beneficiario') || '---';
        document.getElementById('infoDocumento').textContent = option.getAttribute('data-documento') || '---';
    }

    function confirmarEliminar(id) {
        Swal.fire({
            title: '¿Eliminar multa?',
            text: 'Esta acción eliminará la multa del sistema.',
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
                window.location.href = 'multas.php?eliminar=' + id;
            }
        });
    }
</script>