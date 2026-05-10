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
$actualizado_exitoso = false;

// Validar que venga el ID del libro
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: libros.php");
    exit;
}

$idlibro = $_GET['id'];


try {
    $stmtAutores = $db->query("SELECT idautor, nombre FROM autor ORDER BY nombre");
    $autores = $stmtAutores->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $autores = [];
    $error = "Error al cargar los autores: " . $e->getMessage();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $titulo_libro = trim($_POST['titulo'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $anio_publicacion = trim($_POST['anio_publicacion'] ?? '');
    $idautor = trim($_POST['idautor'] ?? '');
    $consultar_libro = trim($_POST['consultar_libro'] ?? '');

    if (empty($titulo_libro) || empty($categoria) || empty($anio_publicacion) || empty($idautor)) {
        $error = "Por favor, complete todos los campos obligatorios.";
    } else {
        try {
            $sql = "UPDATE libro 
                    SET idautor = ?, 
                        titulo = ?, 
                        categoria = ?, 
                        `año_publicacion` = ?, 
                        consultar_libro = ?
                    WHERE idlibro = ?";

            $stmt = $db->prepare($sql);

            $stmt->execute([
                $idautor,
                $titulo_libro,
                $categoria,
                $anio_publicacion,
                $consultar_libro,
                $idlibro
            ]);

            $actualizado_exitoso = true;

        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "No se pudo actualizar el libro porque el autor seleccionado no existe.";
            } else {
                $error = "Error al actualizar el libro: " . $e->getMessage();
            }
        }
    }
}


try {
    $sql = "SELECT 
                idlibro,
                idautor,
                titulo,
                categoria,
                `año_publicacion`,
                consultar_libro
            FROM libro
            WHERE idlibro = ?";

    $stmt = $db->prepare($sql);
    $stmt->execute([$idlibro]);
    $libro = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$libro) {
        header("Location: libros.php");
        exit;
    }

} catch (Exception $e) {
    $error = "Error al cargar el libro: " . $e->getMessage();
}

$titulo = "Editar Libro";

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="p-6 bg-[#f7f1e8] min-h-screen">

    <div class="max-w-4xl mx-auto">

        <div class="bg-gradient-to-r from-[#3b2412] via-[#6C4523] to-[#9b6a3c] text-white p-8 rounded-3xl shadow-xl mb-8">
            <h2 class="text-4xl font-bold">Editar Libro</h2>
            <p class="mt-2 text-sm opacity-90">
                Modifica la información del libro seleccionado.
            </p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-500 text-white p-4 rounded-xl shadow mb-6">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($actualizado_exitoso): ?>
            <div class="bg-green-600 text-white p-4 rounded-xl shadow mb-6">
                ¡Libro actualizado con éxito!
            </div>
        <?php endif; ?>

        <div class="bg-[#f4eee5] rounded-sm shadow-2xl border-t-4 border-[#003b4a]">

            <div class="px-8 py-6 border-b border-[#8d8476]">
                <h3 class="text-2xl text-[#7a5432]">
                    Editar <span class="font-bold text-[#3b2412]">Libro</span>
                </h3>
            </div>

            <form method="POST" class="px-8 py-7">

                <div class="mb-5">
                    <label for="titulo" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Título
                    </label>
                    <input 
                        type="text" 
                        id="titulo" 
                        name="titulo" 
                        value="<?= htmlspecialchars($libro['titulo']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-5">
                    <div>
                        <label for="categoria" class="block text-xs font-bold text-[#6C4523] mb-2">
                            Categoría
                        </label>
                        <input 
                            type="text" 
                            id="categoria" 
                            name="categoria" 
                            value="<?= htmlspecialchars($libro['categoria']) ?>"
                            class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                            required
                        >
                    </div>

                    <div>
                        <label for="anio_publicacion" class="block text-xs font-bold text-[#6C4523] mb-2">
                            Año publicación
                        </label>
                        <input 
                            type="number" 
                            id="anio_publicacion" 
                            name="anio_publicacion" 
                            value="<?= htmlspecialchars($libro['año_publicacion']) ?>"
                            class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                            min="0"
                            max="2026"
                            required
                        >
                    </div>
                </div>

                <div class="mb-5">
                    <label for="idautor" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Autor
                    </label>

                    <select 
                        id="idautor" 
                        name="idautor" 
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        required
                    >
                        <option value="">Seleccione un autor</option>

                        <?php foreach ($autores as $autor): ?>
                            <option 
                                value="<?= htmlspecialchars($autor['idautor']) ?>"
                                <?= $autor['idautor'] == $libro['idautor'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($autor['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-5">
                    <label for="consultar_libro" class="block text-xs font-bold text-[#6C4523] mb-2">
                        Consultar libro
                    </label>
                    <input 
                        type="text" 
                        id="consultar_libro" 
                        name="consultar_libro" 
                        value="<?= htmlspecialchars($libro['consultar_libro']) ?>"
                        class="w-full border border-gray-300 rounded-sm p-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#6C4523]"
                        placeholder="Ejemplo: Estante A1"
                    >
                </div>

                <div class="flex justify-end gap-5 mt-10">
                    <a 
                        href="libros.php"
                        class="text-xs font-bold text-[#7a5432] bg-white px-5 py-2 rounded-sm hover:bg-gray-200 transition">
                        Cancelar
                    </a>

                    <button 
                        type="submit"
                        class="text-xs font-bold text-white bg-[#5a351c] px-8 py-2 rounded-sm hover:bg-[#3b2412] transition"
                    >
                        Actualizar Libro
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>