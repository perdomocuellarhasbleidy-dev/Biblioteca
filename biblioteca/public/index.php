<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca HMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --dark: #6C4523;
      --brown: #6C4523;
      --accent: #8b4e35;
      --cream: #ffffff;
      --muted: #7a6358;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Lato', sans-serif; background: var(--cream); color: var(--dark); }

    
    nav {
      position: sticky; top: 0; z-index: 100;
      background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,.07);
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 2rem; height: 64px;
    }
    .logo { display: flex; align-items: center; gap: .6rem; text-decoration: none; }
    .logo-icon {
      width: 38px; height: 38px; border-radius: 8px;
      background: var(--dark); color: #fff;
      display: flex; align-items: center; justify-content: center;
    }
    .logo-text { font-family: 'Playfair Display', serif; font-size: .95rem; color: var(--dark); }
    .logo-sub { font-size: .62rem; color: var(--muted); letter-spacing: .06em; }
    nav ul { list-style: none; display: flex; gap: 1.8rem; align-items: center; }
    nav a { text-decoration: none; font-size: .85rem; font-weight: 700; color: var(--accent); transition: color .2s; }
    nav a:hover { color: var(--dark); }
    .btn-nav {
      background: var(--dark); color: #fff !important;
      padding: .4rem 1.1rem; border-radius: 6px;
    }

    
    .hero { position: relative; height: 480px; overflow: hidden; color: #fff; }
    .hero img {
      position: absolute; inset: 0;
      width: 100%; height: 100%; object-fit: cover;
      filter: brightness(.4) sepia(.35);
    }
    .hero-text {
      position: absolute; inset: 0; z-index: 5;
      display: flex; flex-direction: column; justify-content: center;
      padding: 0 3rem; max-width: 640px;
    }
    .hero-text h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.8rem, 4.5vw, 3rem);
      font-weight: 900; line-height: 1.15;
      margin-bottom: .9rem;
      text-shadow: 0 2px 12px rgba(0,0,0,.4);
    }
    .hero-text p {
      font-size: .9rem; font-weight: 300; line-height: 1.7;
      margin-bottom: 1.5rem; max-width: 420px;
      text-shadow: 0 1px 6px rgba(0,0,0,.3);
    }
    .btn-hero {
      display: inline-block; border: 2px solid #fff; color: #fff;
      padding: .5rem 1.6rem; border-radius: 6px; font-size: .85rem;
      font-weight: 700; letter-spacing: .05em; text-decoration: none;
      width: fit-content; transition: background .2s, color .2s;
    }
    .btn-hero:hover { background: #fff; color: var(--dark); }

    
    .nosotros { padding: 5rem 1.5rem; text-align: center; }
    .label { font-size: .78rem; letter-spacing: .14em; color: var(--accent); font-style: italic; margin-bottom: .5rem; }
    .nosotros h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 3.5vw, 2.4rem); font-weight: 900;
      margin-bottom: .8rem;
    }
    .nosotros .desc { color: var(--muted); font-size: .85rem; max-width: 480px; margin: 0 auto 2.5rem; line-height: 1.8; }
    .cards {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 1.4rem; max-width: 780px; margin: 0 auto;
    }
    .card {
      background: #f0e8e0; border-radius: 12px; padding: 1.8rem 1.6rem;
      text-align: left; transition: transform .25s, box-shadow .25s;
    }
    .card:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(60,30,10,.1); }
    .card-icon {
      width: 44px; height: 44px; background: var(--accent); border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-size: 1rem; margin-bottom: 1rem;
    }
    .card h3 { font-family: 'Playfair Display', serif; font-size: 1rem; margin-bottom: .5rem; }
    .card p { color: var(--muted); font-size: .8rem; line-height: 1.7; }

  
    .img-strip {
      display: grid; grid-template-columns: 1fr 1fr 1fr;
      height: 240px; overflow: hidden;
    }
    .img-strip img { width: 100%; height: 100%; object-fit: cover; filter: brightness(.75) sepia(.2); }

   
    .objetivos { background: #f2ebe2; padding: 4.5rem 1.5rem; text-align: center; }
    .objetivos h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.5rem, 3vw, 2rem); font-weight: 900; margin-bottom: .5rem;
    }
    .divider { width: 52px; height: 3px; background: var(--accent); margin: 0 auto 2.5rem; border-radius: 2px; }
    .obj-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 840px; margin: 0 auto; }
    .obj { text-align: center; padding: .5rem 1rem; }
    .obj-icon {
      width: 62px; height: 62px; border-radius: 50%; background: var(--dark);
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-size: 1.3rem; margin: 0 auto 1rem;
    }
    .obj h3 { font-family: 'Playfair Display', serif; font-size: .95rem; margin-bottom: .4rem; }
    .obj p { color: var(--muted); font-size: .8rem; line-height: 1.7; }

    
    footer { background: var(--dark); color: #c4a882; padding: 3rem 1.5rem 0; }
    .footer-inner {
      max-width: 920px; margin: 0 auto;
      display: grid; grid-template-columns: 1.4fr 1fr 1fr;
      gap: 2rem; padding-bottom: 2.2rem;
    }
    .fbrand h4 { font-family: 'Playfair Display', serif; color: #f5e6d0; font-size: .95rem; margin-bottom: .6rem; line-height: 1.4; }
    .fbrand p { font-size: .78rem; line-height: 1.7; }
    .fcol h4 { font-family: 'Playfair Display', serif; color: #f5e6d0; font-size: .82rem; letter-spacing: .05em; margin-bottom: .8rem; }
    .fcol ul { list-style: none; }
    .fcol ul li { margin-bottom: .4rem; }
    .fcol a { color: #c4a882; text-decoration: none; font-size: .78rem; transition: color .2s; }
    .fcol a:hover { color: #f5e6d0; }
    .fcol p { font-size: .78rem; margin-bottom: .4rem; display: flex; align-items: center; gap: .4rem; }
    .social { display: flex; gap: .6rem; margin-top: .9rem; }
    .social a {
      width: 32px; height: 32px; border-radius: 7px;
      background: rgba(255,255,255,.1); color: #c4a882;
      display: flex; align-items: center; justify-content: center;
      font-size: .9rem; text-decoration: none; transition: background .2s, color .2s;
    }
    .social a:hover { background: var(--accent); color: #fff; }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,.1);
      padding: 1.2rem 0; text-align: center;
      font-size: .7rem; color: #a07850;
    }

    @media (max-width: 700px) {
      nav ul { display: none; }
      .cards, .obj-grid, .footer-inner, .img-strip { grid-template-columns: 1fr; }
      .slide-text { padding: 0 1.4rem; }
    }
  </style>
</head>
<body>


<nav>
  <a href="#inicio" class="logo">
    <div class="logo-icon"><i class="fas fa-book-open"></i></div>
    <div>
      <div class="logo-text">Biblioteca</div>
      <div class="logo-sub">HMS</div>
    </div>
  </a>
  <ul>
    <li><a href="#inicio">Inicio</a></li>
    <li><a href="#nosotros">Nosotros</a></li>
    <li><a href="#contacto">Contacto</a></li>

  </ul>
</nav>


<section id="inicio" class="hero">
  <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=80" alt="Biblioteca">
  <div class="hero-text">
    <h1>Biblioteca Humberto Montealegre Sanchez</h1>
    <p>Administra libros, beneficiarios, préstamos, reservas y devoluciones desde una sola plataforma.</p>
    <a href="../views/usuarios/login.php" class="btn-hero">Ingresar</a>
  </div>
</section>


<section id="nosotros" class="nosotros">
  <p class="label">Nosotros</p>
  <h2>Biblioteca con organización y estilo</h2>
  <p class="desc">Creamos una experiencia para facilitar el acceso al conocimiento y mejorar la administración de todos los procesos bibliotecarios.</p>
  <div class="cards">
    <div class="card">
      <div class="card-icon"><i class="fas fa-bullseye"></i></div>
      <h3>Nuestra Misión</h3>
      <p>Facilitar la gestión bibliotecaria mediante una plataforma tecnológica intuitiva, segura y eficiente para toda la comunidad.</p>
    </div>
    <div class="card">
      <div class="card-icon"><i class="fas fa-eye"></i></div>
      <h3>Nuestra Visión</h3>
      <p>Ser una biblioteca renovadora, reconocida por integrar tecnología, organización y servicio de calidad para impulsar la lectura.</p>
    </div>
  </div>
</section>


<footer id="contacto">
  <div class="footer-inner">
    <div class="fbrand">
      <h4>Biblioteca Humberto<br>Montealegre Sanchez</h4>
      <p>Tecnología, organización y conocimiento reunidos para una mejor gestión bibliotecaria.</p>
    </div>
    <div class="fcol">
      <h4>Enlaces Rápidos</h4>
      <ul>
        <li><a href="#inicio">Inicio</a></li>
        <li><a href="#nosotros">Nosotros</a></li>
      </ul>
    </div>
    <div class="fcol">
      <h4>Contacto</h4>
      <p><i class="fas fa-envelope"></i> bibliotecaHumbertoM@gmail.com</p>
      <p><i class="fas fa-phone"></i> +57 3124225678</p>
      <div class="social">
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-facebook"></i></a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">&copy; 2026 Sistema de Biblioteca. Todos los derechos reservados.</div>
</footer>



</body>
</html>