<?php
require_once "../../controllers/LibroController.php";

$controller = new LibroController();


if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'bibliotecario') {
    header("Location: ../usuarios/login.php");
    exit;
}

$controller->manejarAccion($_POST);

$buscar = trim($_GET['buscar'] ?? '');
$categoriaFiltro = trim($_GET['categoria'] ?? '');

$libros = $controller->index($buscar, $categoriaFiltro);
$categorias = $controller->getCategorias();
$autores = $controller->getAutores();
$totalLibros = count($libros);

$libroEditar = null;
if (isset($_GET['editar'])) {
    $libroEditar = $controller->obtenerLibro($_GET['editar']);
}

function limpiar($dato) {
    return htmlspecialchars($dato ?? '', ENT_QUOTES, 'UTF-8');
}

$mensaje = $_SESSION['mensaje_libro'] ?? '';
$tipoMensaje = $_SESSION['tipo_mensaje_libro'] ?? 'success';
unset($_SESSION['mensaje_libro'], $_SESSION['tipo_mensaje_libro']);

$titulo = "Libros";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>


<style>
    .modal-libro-fondo {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal-libro-fondo.activo {
        display: flex;
    }

    .modal-libro-contenedor {
        width: 100%;
        max-width: 950px;
        background: #f3ede4;
        border: 3px solid #164c61;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.28);
        font-family: Georgia, 'Times New Roman', serif;
    }

    .modal-libro-header {
        padding: 34px 38px;
        border-bottom: 2px solid #9b9288;
        background: #f3ede4;
    }

    .modal-libro-header h3 {
        margin: 0;
        color: #6C4523;
        font-size: 30px;
        font-weight: 400;
    }

    .modal-libro-header h3 span {
        color: #3b2412;
        font-weight: 800;
    }

    .modal-libro-form {
        padding: 36px 38px 28px;
        background: #f3ede4;
    }

    .campo-completo {
        width: 100%;
        margin-bottom: 24px;
    }

    .fila-campos {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        margin-bottom: 24px;
    }

    .campo label,
    .campo-completo label {
        display: block;
        margin-bottom: 8px;
        color: #5a4638;
        font-size: 14px;
        font-weight: 800;
    }

    .campo input,
    .campo-completo input,
    .campo-completo select {
        width: 100%;
        height: 36px;
        border: 1px solid #b9b2aa;
        background: #ffffff;
        border-radius: 3px;
        padding: 6px 10px;
        font-size: 15px;
        outline: none;
        font-family: Arial, sans-serif;
    }

    .campo input:focus,
    .campo-completo input:focus,
    .campo-completo select:focus {
        border-color: #6C4523;
        box-shadow: 0 0 0 2px rgba(108, 69, 35, 0.15);
    }

    .acciones-modal-libro {
        display: flex;
        justify-content: flex-end;
        gap: 28px;
        margin-top: 46px;
        padding-right: 60px;
    }

    .btn-cancelar-libro {
        background: #fbf7f2;
        color: #6C4523;
        padding: 8px 18px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-guardar-libro {
        background: #5a3216;
        color: #ffffff;
        padding: 8px 28px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 800;
        border: none;
        cursor: pointer;
    }

    .btn-guardar-libro:hover {
        background: #3b2412;
    }

    .btn-cancelar-libro:hover {
        background: #eee3d8;
    }

    @media (max-width: 768px) {
        .modal-libro-contenedor {
            max-width: 96%;
        }

        .fila-campos {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .acciones-modal-libro {
            padding-right: 0;
            justify-content: center;
        }
    }
</style>

<div class="p-6 space-y-6">

    <div class="bg-gradient-to-r from-[#6C4523] to-[#3b2412] text-white p-8 rounded-3xl shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold">Catálogo de Libros</h2>
            
        </div>

        <button 
            type="button"
            onclick="abrirModalLibro()"
            class="bg-white text-[#3b2412] px-5 py-3 rounded-2xl font-bold shadow hover:bg-[#f3e7d8] transition"
        >
            + Añadir libro
        </button>
    </div>

    <?php if ($mensaje !== ''): ?>
        <?php
            $claseMensaje = 'bg-green-50 border-green-200 text-green-700';

            if ($tipoMensaje === 'danger') {
                $claseMensaje = 'bg-red-50 border-red-200 text-red-700';
            }

            if ($tipoMensaje === 'warning') {
                $claseMensaje = 'bg-yellow-50 border-yellow-200 text-yellow-700';
            }
        ?>

        <div class="<?= $claseMensaje ?> border p-4 rounded-2xl text-sm font-semibold">
            <?= limpiar($mensaje) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white p-5 rounded-2xl shadow">

        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="md:col-span-2">
                <input 
                    type="text"
                    name="buscar"
                    value="<?= limpiar($buscar) ?>"
                    placeholder="Buscar por título, autor, categoría o año..."
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#6C4523]"
                >
            </div>

            <div>
                <select 
                    name="categoria"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#6C4523]"
                >
                    <option value="">Todas las categorías</option>

                    <?php foreach ($categorias as $cat): ?>
                        <option 
                            value="<?= limpiar($cat['categoria']) ?>"
                            <?= $categoriaFiltro === $cat['categoria'] ? 'selected' : '' ?>
                        >
                            <?= limpiar($cat['categoria']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex gap-2">
                <button 
                    type="submit"
                    class="bg-[#3b2412] text-white px-5 py-3 rounded-xl font-semibold hover:bg-[#6C4523] transition w-full"
                >
                    Buscar
                </button>

                
            </div>

        </form>

        <p class="text-sm text-gray-500 mt-4">
            Se encontraron <?= $totalLibros ?> libro(s) en el catálogo.
        </p>

    </div>

    <?php if ($totalLibros > 0): ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            <?php foreach ($libros as $libro): ?>

                <?php
                    $ocupado = intval($libro['ocupado']) > 0;
                    $estadoTexto = $ocupado ? "Prestado" : "Disponible";
                    $estadoClase = $ocupado ? "bg-red-100 text-red-700" : "bg-green-100 text-green-700";

                    $anio = $libro['anio_publicacion'];

                    if ($anio === null || $anio === '' || $anio === '0000') {
                        $anio = "No registrado";
                    }
                ?>

                <div class="bg-white rounded-3xl shadow overflow-hidden hover:shadow-xl transition border border-gray-100">

                    <div class="h-40 bg-gradient-to-br from-[#3b2412] via-[#6C4523] to-[#b98552] relative flex items-center justify-center">

                        <span class="absolute top-4 left-4 bg-white text-[#3b2412] text-xs font-bold px-3 py-1 rounded-full">
                            <?= limpiar($libro['categoria']) ?>
                        </span>

                        <span class="absolute top-4 right-4 <?= $estadoClase ?> text-xs font-bold px-3 py-1 rounded-full">
                            <?= $estadoTexto ?>
                        </span>

                        <div class="w-20 h-28 border-4 border-white rounded-xl flex items-center justify-center shadow-lg bg-white/10">
                            <span class="text-5xl">📖</span>
                        </div>

                    </div>

                    <div class="p-5 space-y-3">

                        <h3 class="text-xl font-bold text-[#3b2412] leading-tight">
                            <?= limpiar($libro['titulo']) ?>
                        </h3>

                        <div class="text-sm text-gray-600 space-y-1">

                            <p>
                                <span class="font-semibold text-gray-800">Autor:</span>
                                <?= limpiar($libro['autor']) ?>
                            </p>

                            <p>
                                <span class="font-semibold text-gray-800">Id autor:</span>
                                <?= limpiar($libro['idautor']) ?>
                            </p>

                            <p>
                                <span class="font-semibold text-gray-800">Nacionalidad:</span>
                                <?= limpiar($libro['nacionalidad']) ?>
                            </p>

                            <p>
                                <span class="font-semibold text-gray-800">Año:</span>
                                <?= limpiar($anio) ?>
                            </p>

                            <p>
                                <span class="font-semibold text-gray-800">Código:</span>
                                LIB-<?= limpiar($libro['idlibro']) ?>
                            </p>

                        </div>

                        <div class="pt-3 grid grid-cols-2 gap-2">

                            <a 
                                href="libro.php?editar=<?= limpiar($libro['idlibro']) ?>"
                                class="text-center bg-[#3b2412] text-white py-2 rounded-xl text-sm font-semibold hover:bg-[#6C4523] transition"
                            >
                                Editar
                            </a>

                            <?php if (!$ocupado): ?>
                                <a 
                                    href="prestamos.php?idlibro=<?= limpiar($libro['idlibro']) ?>"
                                    class="text-center bg-[#e8d8c8] text-[#3b2412] py-2 rounded-xl text-sm font-semibold hover:bg-[#d8c0a4] transition"
                                >
                                    Prestar
                                </a>
                            <?php else: ?>
                                <button 
                                    disabled
                                    class="bg-gray-200 text-gray-500 py-2 rounded-xl text-sm font-semibold cursor-not-allowed"
                                >
                                    Ocupado
                                </button>
                            <?php endif; ?>

                        </div>

                        <form 
                            method="POST"
                            onsubmit="return confirm('¿Seguro que deseas eliminar este libro?');"
                        >
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="idlibro" value="<?= limpiar($libro['idlibro']) ?>">

                            <button 
                                type="submit"
                                class="w-full bg-red-50 text-red-600 py-2 rounded-xl text-sm font-semibold hover:bg-red-100 transition"
                            >
                                Eliminar
                            </button>
                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="bg-white p-8 rounded-2xl shadow text-center">
            <h3 class="text-2xl font-bold text-[#3b2412]">No se encontraron libros</h3>
            <p class="text-gray-500 mt-2">
                Intenta buscar con otro título, autor, categoría o año.
            </p>
        </div>

    <?php endif; ?>

</div>

<div 
    id="modalLibro"
    class="modal-libro-fondo <?= $libroEditar ? 'activo' : '' ?>"
>
    <div class="modal-libro-contenedor">

        <div class="modal-libro-header">
            <h3>
                <?= $libroEditar ? 'Editar' : 'Agregar' ?>
                <span>Libro</span>
            </h3>
        </div>

        <form method="POST" class="modal-libro-form">

            <input 
                type="hidden"
                name="accion"
                value="<?= $libroEditar ? 'actualizar' : 'guardar' ?>"
            >

            <?php if ($libroEditar): ?>
                <input 
                    type="hidden"
                    name="idlibro"
                    value="<?= limpiar($libroEditar['idlibro']) ?>"
                >
            <?php endif; ?>

            <div class="campo-completo">
                <label>Título</label>
                <input 
                    type="text"
                    name="titulo"
                    maxlength="50"
                    required
                    value="<?= limpiar($libroEditar['titulo'] ?? '') ?>"
                >
            </div>

            <div class="fila-campos">
                <div class="campo">
                    <label>Categoría</label>
                    <input 
                        type="text"
                        name="categoria"
                        maxlength="30"
                        required
                        value="<?= limpiar($libroEditar['categoria'] ?? '') ?>"
                    >
                </div>

                <div class="campo">
                    <label>Año publicación</label>
                    <input 
                        type="number"
                        name="anio_publicacion"
                        min="1000"
                        max="2099"
                        value="<?= limpiar($libroEditar['anio_publicacion'] ?? '') ?>"
                    >
                </div>
            </div>

            <div class="campo-completo">
                <label>Id autor</label>
                <select name="idautor" required>
                    <option value="">Seleccione un autor</option>

                    <?php foreach ($autores as $autor): ?>
                        <option 
                            value="<?= limpiar($autor['idautor']) ?>"
                            <?= isset($libroEditar['idautor']) && $libroEditar['idautor'] == $autor['idautor'] ? 'selected' : '' ?>
                        >
                            <?= limpiar($autor['idautor']) ?> - <?= limpiar($autor['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="acciones-modal-libro">
                <a href="libro.php" class="btn-cancelar-libro">
                    Cancelar
                </a>

                <button type="submit" class="btn-guardar-libro">
                    <?= $libroEditar ? 'Actualizar Libro' : 'Guardar Libro' ?>
                </button>
            </div>

        </form>

    </div>
</div>

<script>
function abrirModalLibro() {
    document.getElementById('modalLibro').classList.add('activo');
}

const modalLibro = document.getElementById('modalLibro');

modalLibro.addEventListener('click', function(e) {
    if (e.target.id === 'modalLibro') {
        window.location.href = 'libro.php';
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>