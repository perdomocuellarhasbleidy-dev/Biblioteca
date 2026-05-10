<?php
$rol = strtolower($_SESSION['usuario']['rol'] ?? '');
$id_rol = $_SESSION['usuario']['id_rol'] ?? null;
$nombreCompleto = $_SESSION['usuario']['nombre'] ?? 'Usuario';
$titulo = $titulo ?? 'Dashboard';

$current_page = basename($_SERVER['PHP_SELF']);

$esBibliotecario = ($rol === 'bibliotecario' || $id_rol == 1);
$esUsuario = ($rol === 'usuario' || $rol === 'beneficiario' || $id_rol == 2);
?>

<style>
  .sidebar {
    width: 220px;
    min-height: 100vh;
    background: #3b2412;
    display: flex;
    flex-direction: column;
    font-family: 'Lato', sans-serif;
    flex-shrink: 0;
  }

  .sidebar-header {
    padding: 1.5rem 1.2rem 1.2rem;
    border-bottom: 1px solid rgba(255,255,255,.1);
  }

  .sidebar-header .sub {
    font-size: .7rem;
    color: #c4a882;
    letter-spacing: .1em;
    margin-bottom: .2rem;
  }

  .sidebar-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 900;
    color: #f5e6d0;
    line-height: 1.2;
  }

  .sidebar nav {
    padding: 1rem 0;
    flex: 1;
  }

  .sidebar nav a {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .65rem 1.2rem;
    color: #e0c9b0;
    text-decoration: none;
    font-size: .85rem;
    transition: background .2s, color .2s;
  }

  .sidebar nav a i {
    width: 18px;
    text-align: center;
    font-size: .9rem;
    opacity: .85;
  }

  .sidebar nav a:hover,
  .sidebar nav a.active {
    background: rgba(255,255,255,.08);
    color: #fff;
  }

  .sidebar nav a.active {
    border-left: 3px solid #c4a882;
  }

  .sidebar-footer {
    border-top: 1px solid rgba(255,255,255,.1);
    padding: .5rem 0 1rem;
  }

  .sidebar-footer a {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .65rem 1.2rem;
    color: #e07070;
    text-decoration: none;
    font-size: .85rem;
    transition: background .2s;
  }

  .sidebar-footer a:hover {
    background: rgba(255,255,255,.06);
    color: #ff9999;
  }

  .main-header {
    height: 64px;
    background: #6C4523;
    color: #f5e6d0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,.2);
  }

  .main-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 700;
  }

  .main-header .user-info {
    display: flex;
    align-items: center;
    gap: .8rem;
  }

  .user-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #f5e6d0;
    font-size: 1rem;
  }

  .user-name {
    font-size: .82rem;
    color: #f5e6d0;
    text-align: right;
  }

  .user-name strong {
    display: block;
    font-size: .88rem;
  }

  .main-content {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .main-section {
    padding: 2rem;
    flex: 1;
    background: #faf6f2;
    min-height: 60vh;
  }

  @media print {
    .sidebar,
    .main-header,
    .sidebar-footer,
    .print-hidden,
    .print\:hidden {
      display: none !important;
    }

    .main-content {
      display: block !important;
      width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    .main-section {
      display: block !important;
      width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
      background: white !important;
      min-height: auto !important;
    }

    body {
      background: white !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    table {
      width: 100% !important;
      font-size: 12px !important;
      border-collapse: collapse !important;
    }

    th,
    td {
      padding: 6px !important;
    }

    .shadow,
    .shadow-lg,
    .shadow-xl,
    .shadow-2xl {
      box-shadow: none !important;
    }

    .rounded-2xl,
    .rounded-3xl,
    .rounded-xl,
    .rounded-lg {
      border-radius: 0 !important;
    }
  }
</style>

<aside class="sidebar print-hidden">

  <div class="sidebar-header">
    <div class="sub">Biblioteca</div>
    <h2>Humberto<br>Montealegre<br>Sanchez</h2>
  </div>

  <nav>
    <?php if ($esBibliotecario): ?>

      <a href="inicio.php" class="<?= $current_page == 'inicio.php' ? 'active' : '' ?>">
        <i class="fas fa-house"></i> Inicio
      </a>

      <a href="beneficiario.php" class="<?= $current_page == 'beneficiario.php' ? 'active' : '' ?>">
        <i class="fas fa-users"></i> Beneficiarios
      </a>

      <a href="libros.php" class="<?= $current_page == 'libros.php' ? 'active' : '' ?>">
        <i class="fas fa-book"></i> Libros
      </a>

      <a href="prestamos.php" class="<?= $current_page == 'prestamos.php' ? 'active' : '' ?>">
        <i class="fas fa-hand-holding-heart"></i> Préstamos
      </a>

      <a href="devoluciones.php" class="<?= $current_page == 'devoluciones.php' ? 'active' : '' ?>">
        <i class="fas fa-undo-alt"></i> Devolución
      </a>

      <a href="multas.php" class="<?= $current_page == 'multas.php' ? 'active' : '' ?>">
        <i class="fas fa-file-invoice-dollar"></i> Multa
      </a>

      <a href="reporte_general.php" class="<?= ($current_page == 'reporte_general.php' || $current_page == 'reporte.php') ? 'active' : '' ?>">
        <i class="fas fa-chart-line"></i> Reporte
      </a>

      <a href="../../controllers/AuthController.php?accion=logout">
      <i class="fas fa-power-off"></i> Cerrar Sesión
      </a>

    <?php endif; ?>

    <?php if ($esUsuario): ?>

      <a href="inicio_usuario.php" class="<?= $current_page == 'inicio_usuario.php' ? 'active' : '' ?>">
        <i class="fas fa-house"></i> Inicio
      </a>

      <a href="catalogo_libros.php" class="<?= $current_page == 'catalogo_libros.php' ? 'active' : '' ?>">
        <i class="fas fa-book-open"></i> Catálogo de Libros
      </a>

      <a href="mis_prestamos.php" class="<?= $current_page == 'mis_prestamos.php' ? 'active' : '' ?>">
        <i class="fas fa-hand-holding-heart"></i> Mis Préstamos
      </a>

      <a href="mis_multas.php" class="<?= $current_page == 'mis_multas.php' ? 'active' : '' ?>">
        <i class="fas fa-file-invoice-dollar"></i> Mis Multas
      </a>

      <a href="mis_reportes.php" class="<?= $current_page == 'mis_reportes.php' ? 'active' : '' ?>">
        <i class="fas fa-chart-line"></i> Mis Reportes
      </a>

      <a href="../../controllers/AuthController.php?accion=logout">
      <i class="fas fa-power-off"></i> Cerrar Sesión
    </a>

    <?php endif; ?>
  </nav>

  

</aside>

<div class="main-content">

  <header class="main-header print-hidden">
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <div class="user-info">
      <div class="user-name">
        <strong><?= htmlspecialchars(ucfirst($rol)) ?></strong>
        <?= htmlspecialchars($nombreCompleto) ?>
      </div>

      <div class="user-avatar">
        <i class="fas fa-user"></i>
      </div>
    </div>
  </header>

  <div class="main-section">