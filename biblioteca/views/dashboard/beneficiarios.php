<?php
require_once "../../controllers/BeneficiarioController.php";

$controller = new BeneficiarioController();
$beneficiarios = $controller->index();
$total = count($beneficiarios);

$titulo = "Panel de Beneficiarios";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $titulo ?></title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>

<body style="display:flex;">

<!-- SIDEBAR -->
<?php include "../../includes/sidebar.php"; ?>

<!-- CONTENIDO -->
<main style="flex:1; padding:20px;">

    <h1>📋 Beneficiarios registrados</h1>

    <p>Total: <?= $total ?></p>

    <table border="1" width="100%" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Documento</th>
            <th>Teléfono</th>
            <th>Email</th>
        </tr>

        <?php foreach ($beneficiarios as $b): ?>
        <tr>
            <td><?= htmlspecialchars($b['id_usuario']) ?></td>
            <td><?= htmlspecialchars($b['nombre']) ?></td>
            <td><?= htmlspecialchars($b['documento']) ?></td>
            <td><?= htmlspecialchars($b['telefono']) ?></td>
            <td><?= htmlspecialchars($b['email']) ?></td>
        </tr>
        <?php endforeach; ?>

        <?php if (empty($beneficiarios)): ?>
        <tr>
            <td colspan="5" style="text-align:center;">No hay beneficiarios registrados.</td>
        </tr>
        <?php endif; ?>
    </table>

</main>

</body>
</html>