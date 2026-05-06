<?php
session_start();
require_once("../../config/database.php"); // Incluir la clase Database

// Crear la instancia de la clase Database
$database = new Database();
$pdo = $database->conectar();

// Obtener los beneficiarios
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
</head>
<body style="display:flex;">


<?php include "../layouts/sidebar.php"; ?>


<main style="flex:1; padding:20px;">
    <h1> Beneficiarios registrados</h1>
    <p>Total de beneficiarios: <?= $total ?></p>

  
    <button id="nuevoBeneficiarioBtn">Nuevo Beneficiario</button>

   
    <div id="formNuevoBeneficiario" style="display:none;">
        <h2>Registrar Nuevo Beneficiario</h2>
        <form id="formBeneficiario">
            <input type="text" id="nombre" name="nombre" placeholder="Nombre" required><br>
            <input type="text" id="documento" name="documento" placeholder="Documento" required><br>
            <input type="text" id="telefono" name="telefono" placeholder="Teléfono" required><br>
            <input type="email" id="email" name="email" placeholder="Correo" required><br>
            <button type="submit">Registrar</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
           
            <?php foreach ($beneficiarios as $b): ?>
            <tr>
                <td><?= $b['id_usuario'] ?></td>
                <td><?= $b['nombre'] ?></td>
                <td><?= $b['documento'] ?></td>
                <td><?= $b['telefono'] ?></td>
                <td><?= $b['email'] ?></td>
                <td>
                    <button>Edit</button>
                    <button class="delete">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<script>
$(document).ready(function() {
    
    $("#nuevoBeneficiarioBtn").click(function() {
        $("#formNuevoBeneficiario").toggle(); 
    });

   
    $("#formBeneficiario").submit(function(event) {
        event.preventDefault(); 

        var nombre = $("#nombre").val();
        var documento = $("#documento").val();
        var telefono = $("#telefono").val();
        var email = $("#email").val();

        $.ajax({
            url: 'insertar_beneficiario.php', 
            type: 'POST',
            data: {
                nombre: nombre,
                documento: documento,
                telefono: telefono,
                email: email
            },
            success: function(response) {
                if (response === 'success') {
                    alert('Beneficiario registrado correctamente!');
                    location.reload(); 
                } else {
                    alert('Error al registrar el beneficiario.');
                }
            }
        });
    });
});
</script>

</body>
</html>