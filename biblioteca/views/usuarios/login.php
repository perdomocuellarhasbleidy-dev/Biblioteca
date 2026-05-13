<?php 
session_start(); 

$alert = $_SESSION['alert'] ?? null; 
unset($_SESSION['alert']); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca HMS | Iniciar Sesión</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }

        .title-font {
            font-family: 'Playfair Display', serif;
        }

        input:focus {
            outline: none;
            border-color: #6C4523;
            box-shadow: 0 0 0 2px rgba(108, 69, 35, 0.2);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[480px]">

        <!-- LADO IZQUIERDO -->
        <div class="md:w-1/2 flex flex-col justify-between p-10" style="background-color: #6C4523;">

            <div>
                <h1 class="title-font text-white text-4xl font-extrabold leading-tight">
                    Biblioteca<br>
                    Humberto<br>
                    Montealegre<br>
                    Sanchez
                </h1>

                <p class="text-white/80 text-sm mt-5 leading-relaxed max-w-xs">
                    En esta biblioteca, cada libro es una puerta y cada página un viaje sin límites.
                </p>
            </div>

            <div class="flex items-center gap-3 mt-10">
                <div class="bg-white/20 p-3 rounded-lg">
                    <i class="fas fa-user-shield text-white text-xl"></i>
                </div>

                <p class="text-white/70 text-xs italic">
                    Acceso seguro con cifrado de datos institucionales.
                </p>
            </div>

        </div>

        <!-- LADO DERECHO -->
        <div class="md:w-1/2 flex flex-col justify-center px-10 py-12 bg-white">

            <h2 class="title-font text-3xl font-bold text-gray-900 mb-1">
                Bienvenido
            </h2>

            <p class="text-gray-400 text-sm mb-8">
                Ingresa tus credenciales para continuar.
            </p>

            <form action="../../controllers/AuthController.php" method="POST" class="space-y-5">

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-2">
                        Documento
                    </label>

                    <input
                        type="text"
                        name="documento"
                        required
                        placeholder="1080182566"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-2">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm"
                    >
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full text-white font-bold py-3 rounded-lg text-sm transition-all"
                        style="background-color:#3b2510;"
                        onmouseover="this.style.backgroundColor='#2a1a0a'"
                        onmouseout="this.style.backgroundColor='#3b2510'"
                    >
                        Iniciar Sesión
                    </button>
                </div>

            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    ¿No tienes cuenta?

                    <a href="registre.php" class="font-bold hover:underline ml-1" style="color:#6C4523;">
                        Regístrate aquí
                    </a>
                </p>
            </div>

        </div>

    </div>

    <?php if ($alert): ?>
        <script>
            Swal.fire({
                icon: <?= json_encode($alert['icon'] ?? 'info') ?>,
                title: <?= json_encode($alert['title'] ?? '') ?>,
                text: <?= json_encode($alert['text'] ?? '') ?>,
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#6C4523'
            }).then(() => {
                <?php if (!empty($alert['redirect'])): ?>
                    window.location.href = <?= json_encode($alert['redirect']) ?>;
                <?php endif; ?>
            });
        </script>
    <?php endif; ?>

</body>
</html>