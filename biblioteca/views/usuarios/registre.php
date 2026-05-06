<?php
session_start();
$alert = $_SESSION['alert'] ?? null;
unset($_SESSION['alert']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear cuenta</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    body {
        background-color: #f5f5f5;
    }
</style>

</head>

<body class="flex items-center justify-center min-h-screen">

<div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-8">

    <h2 class="text-2xl font-bold text-center text-[#5a3e2b]">Crear cuenta</h2>
    <p class="text-center text-[#5a3e2b] text-sm mb-6">
        completa el formulario para registrarte
    </p>

    <form action="../../controllers/usuarioController.php" method="POST" class="space-y-4">

        <div>
            <label class="text-sm font-semibold text-[#5a3e2b]">Nombre completo</label>
            <input type="text" name="nombre" required
                placeholder="Tu nombre"
                class="w-full p-2 border border-gray-300 rounded-md mt-1 focus:outline-none focus:ring-2 focus:ring-[#5a3e2b]">
        </div>

        <div>
            <label class="text-sm font-semibold text-[#5a3e2b]">Documento</label>
            <input type="text" name="documento" required
                placeholder="Numero de documento"
                class="w-full p-2 border border-gray-300 rounded-md mt-1 focus:ring-2 focus:ring-[#5a3e2b]">
        </div>

        <div>
            <label class="text-sm font-semibold text-[#5a3e2b]">Telefono</label>
            <input type="text" name="telefono" required
                placeholder="3000000000"
                class="w-full p-2 border border-gray-300 rounded-md mt-1 focus:ring-2 focus:ring-[#5a3e2b]">
        </div>

        <div>
            <label class="text-sm font-semibold text-[#5a3e2b]">Correo electronico</label>
            <input type="email" name="email" required
                placeholder="correo@gmail.com"
                class="w-full p-2 border border-gray-300 rounded-md mt-1 focus:ring-2 focus:ring-[#5a3e2b]">
        </div>

        <div>
            <label class="text-sm font-semibold text-[#5a3e2b]">Contraseña</label>
            <input type="password" name="password" required
                placeholder="Minimo 6 caracteres"
                class="w-full p-2 border border-gray-300 rounded-md mt-1 focus:ring-2 focus:ring-[#5a3e2b]">
        </div>

        <div>
            <label class="text-sm font-semibold text-[#5a3e2b]">Confirmar contraseña</label>
            <input type="password" name="confirmar_password" required
                placeholder="Repite tu contraseña"
                class="w-full p-2 border border-gray-300 rounded-md mt-1 focus:ring-2 focus:ring-[#5a3e2b]">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" required>
            <label class="text-sm text-[#5a3e2b]">Acepto terminos y condiciones</label>
        </div>

        <button type="submit"
            class="w-full bg-[#5a3e2b] text-white p-2 rounded-md font-semibold hover:bg-[#3e2a1d] transition">
            Registrarme
        </button>

        <p class="text-center text-sm text-[#5a3e2b]">
            ¿Ya tienes cuenta?
            <a href="iniciar_sesion.php" class="font-bold underline">
                Iniciar Sesion
            </a>
        </p>

    </form>

</div>

<?php if ($alert): ?>
<script>
Swal.fire({
    icon: '<?= $alert['icon'] ?>',
    title: '<?= $alert['title'] ?>',
    text: '<?= $alert['text'] ?>'
});
</script>
<?php endif; ?>

</body>
</html>