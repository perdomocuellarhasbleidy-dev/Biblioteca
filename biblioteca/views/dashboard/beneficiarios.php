<?php
session_start();
require_once "../config/database.php";

$titulo = "Panel de Beneficiarios";


$stmt = $pdo->query("SELECT * FROM usuario WHERE id_rol = 2 ORDER BY id_usuario DESC");
$beneficiarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($beneficiarios);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Beneficiarios</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body style="display:flex;">

<!-- SIDEBAR -->
<?php include "../includes/sidebar.php"; ?>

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
  <td><?= $b['id_usuario'] ?></td>
  <td><?= $b['nombre'] ?></td>
  <td><?= $b['documento'] ?></td>
  <td><?= $b['telefono'] ?></td>
  <td><?= $b['email'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</main>

</body>
</html>