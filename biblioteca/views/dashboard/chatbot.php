<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../usuarios/login.php");
    exit();
}

$titulo = "Bot de Ayuda";

$respuesta = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pregunta = strtolower(trim($_POST["pregunta"]));

    if (strpos($pregunta, "libro") !== false || strpos($pregunta, "catálogo") !== false || strpos($pregunta, "catalogo") !== false) {
        $respuesta = "Puedes consultar los libros disponibles en el módulo Catálogo de Libros. Allí puedes ver la información de los libros registrados en el sistema.";
    } elseif (strpos($pregunta, "prestamo") !== false || strpos($pregunta, "préstamo") !== false) {
        $respuesta = "Para solicitar un préstamo, debes ingresar al catálogo de libros y buscar el libro que deseas. Luego puedes usar la opción de solicitar préstamo.";
    } elseif (strpos($pregunta, "multa") !== false) {
        $respuesta = "Las multas se pueden consultar en el módulo Mis Multas si eres beneficiario. Si eres bibliotecario, puedes revisar y registrar multas desde el módulo Multa.";
    } elseif (strpos($pregunta, "devolucion") !== false || strpos($pregunta, "devolución") !== false) {
        $respuesta = "Las devoluciones son registradas por el bibliotecario cuando el beneficiario entrega el libro prestado.";
    } elseif (strpos($pregunta, "reporte") !== false || strpos($pregunta, "reportes") !== false) {
        $respuesta = "Los reportes permiten revisar la información general del sistema, como préstamos, beneficiarios, libros, devoluciones y multas.";
    } elseif (strpos($pregunta, "beneficiario") !== false || strpos($pregunta, "usuario") !== false) {
        $respuesta = "El módulo de beneficiarios permite registrar, buscar, editar y eliminar las personas que usan la biblioteca.";
    } elseif (strpos($pregunta, "hola") !== false || strpos($pregunta, "buenas") !== false) {
        $respuesta = "Hola, soy el bot de ayuda del sistema de biblioteca. Puedes preguntarme sobre libros, préstamos, multas, devoluciones o reportes.";
    } else {
        $respuesta = "No entendí muy bien tu pregunta. Puedes preguntarme sobre libros, préstamos, multas, devoluciones, beneficiarios o reportes.";
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<style>
    .bot-container {
        max-width: 850px;
        margin: 0 auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.10);
        overflow: hidden;
        border: 1px solid #eadfd4;
    }

    .bot-header {
        background: linear-gradient(135deg, #6C4523, #3b2412);
        color: #f5e6d0;
        padding: 25px;
        text-align: center;
    }

    .bot-header h2 {
        margin: 0;
        font-size: 28px;
        font-family: 'Playfair Display', serif;
    }

    .bot-header p {
        margin-top: 8px;
        font-size: 15px;
        color: #e8d2ba;
    }

    .bot-body {
        padding: 30px;
        background: #faf6f2;
    }

    .bot-card {
        background: #fff;
        padding: 22px;
        border-radius: 15px;
        border-left: 5px solid #6C4523;
        margin-bottom: 22px;
    }

    .bot-card h3 {
        margin-bottom: 12px;
        color: #3b2412;
    }

    .bot-sugerencias {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 12px;
        margin-top: 15px;
    }

    .bot-sugerencias div {
        background: #f3e8dd;
        padding: 12px;
        border-radius: 10px;
        font-size: 14px;
        color: #3b2412;
    }

    .bot-form label {
        display: block;
        margin-bottom: 10px;
        font-weight: bold;
        color: #3b2412;
    }

    .bot-form textarea {
        width: 100%;
        height: 95px;
        border: 1px solid #d6c3b0;
        border-radius: 12px;
        padding: 14px;
        font-size: 15px;
        resize: none;
        outline: none;
        background: #fff;
    }

    .bot-form textarea:focus {
        border-color: #6C4523;
        box-shadow: 0 0 0 3px rgba(108,69,35,0.12);
    }

    .bot-form button {
        margin-top: 14px;
        background: #3b2412;
        color: white;
        border: none;
        padding: 13px 22px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 15px;
        font-weight: bold;
    }

    .bot-form button:hover {
        background: #6C4523;
    }

    .bot-respuesta {
        margin-top: 25px;
        background: #fff7ec;
        border-left: 5px solid #c4a882;
        padding: 18px;
        border-radius: 12px;
        color: #3b2412;
    }

    .bot-respuesta strong {
        display: block;
        margin-bottom: 8px;
    }
</style>

<div class="bot-container">
    <div class="bot-header">
        <h2>Bot de Ayuda</h2>
        <p>Este bot te orienta sobre el uso del sistema de biblioteca.</p>
    </div>

    <div class="bot-body">

        <div class="bot-card">
            <h3>¿Sobre qué puedes preguntar?</h3>
            <p>Este bot responde preguntas básicas sobre los módulos principales del sistema.</p>

            <div class="bot-sugerencias">
                <div>¿Cómo consulto los libros?</div>
                <div>¿Cómo solicito un préstamo?</div>
                <div>¿Dónde veo mis multas?</div>
                <div>¿Para qué sirven los reportes?</div>
            </div>
        </div>

        <form method="POST" class="bot-form">
            <label>Escribe tu pregunta:</label>
            <textarea name="pregunta" placeholder="Ejemplo: ¿Cómo solicito un préstamo?" required></textarea>
            <button type="submit">
                <i class="fas fa-paper-plane"></i> Preguntar
            </button>
        </form>

        <?php if (!empty($respuesta)) { ?>
            <div class="bot-respuesta">
                <strong>Bot de ayuda:</strong>
                <?php echo htmlspecialchars($respuesta); ?>
            </div>
        <?php } ?>

    </div>
</div>

<?php include '../layouts/footer.php'; ?>