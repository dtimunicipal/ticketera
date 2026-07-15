<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Ticketera Municipal de Santiago</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="icon" href="img/favicon-32x32.png" type="image/x-icon">
<link rel="stylesheet" href="./css/tms.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="./js/tms.js"></script>
</head>
<body>
<!-- HEADER -->
<?php include('header.php');?>
<!-- FIN HEADER -->  
 <div class="container">
  
  <!-- <div class="row mt-3">
    <h1 class="text-uppercase">Ticketera</h1><h2 class="text-uppercase">Teatro Municipal de Santiago</h2>
  </div>
   -->
  <!-- CAROUSEL-->
  <div id="carouselExampleIndicators" class="carousel slide mt-1" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="./img/T25_Banner_ticketera_Temporada-desktop.jpg" alt="Temporada 2025" class="d-block img-fluid w-100">
        <!-- <div class="carousel-caption d-none d-md-block">
          <h3>Título 1</h3>
          <p>Párrafo 1</p>
        </div> -->
      </div>
      <div class="carousel-item">
        <img src="./img/T25_Banner_ticketera_abono-desktop.jpg" alt="Abonos" class="d-block img-fluid w-100">
        <!-- <div class="carousel-caption d-none d-md-block">
          <h3>Título 2</h3>
          <p>Párrafo 2</p>
        </div> -->
      </div>
      <div class="carousel-item">
        <img src="./img/T25_Banner_ticketera_VG-desktop.jpg" alt="Visitas guiadas" class="d-block img-fluid w-100">
        <!-- <div class="carousel-caption d-none d-md-block">
          <h3>Título 3</h3>
          <p>Párrafo 3</p>
        </div> -->
      </div>
    </div>
  
    <button class="carousel-control-prev d-none d-md-inline" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next d-none d-md-inline" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <!-- FIN CAROUSEL-->
   
  <!-- 3 TARJETAS -->
  <div class="row mt-3">

    <div class="col-12 col-md-4 g-4">
      <div class="card border-0 sombra h-100">
        <div class="card-header card_home" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
          <div class="position-absolute bottom-0 card-texto-imagen">
            <h4 class="text-uppercase">Espectáculos</h4>
            <p>Programación 2025</p>
            <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
          </div>
        </div>
        <div class="card-body">
          <p class="card-text">Ópera, ballet, conciertos, teatro y otros espectáculos para vivir esta temporada en el Municipal.</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="espectaculos.php" role="button" class="btn btn-ancho btn-outline-dark text-uppercase">Comprar entradas <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4 g-4">
      <div class="card border-0 sombra h-100">
        <div class="card-header card_home" style="background-image: url('./img/T25_Home_foto-Abonos.jpg')">
          <div class="position-absolute bottom-0 card-texto-imagen">
            <h4 class="text-uppercase">Abonos</h4>
            <p>Vive el municipal todo el año</p>
            <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
          </div>
        </div>
        <div class="card-body">
          <p class="card-text">Asegura una butaca y disfruta ópera, ballet, conciertos a un precio preferente con beneficios únicos.</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="abonos.php" role="button" class="btn btn-ancho btn-outline-dark text-uppercase">Comprar abonos <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4 g-4">
      <div class="card border-0 sombra h-100">
        <div class="card-header card_home" style="background-image: url('./img/T25_Home_foto-VG.jpg')">
          <div class="position-absolute bottom-0 card-texto-imagen">
            <h4 class="text-uppercase">Visitas guiadas</h4>
            <p>Recorre un teatro vivo y patrimonial</p>
            <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
          </div>
        </div>
        <div class="card-body">
          <p class="card-text">Descubre el arte y la historia del teatro con más trayectos del país.</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="visitas-guiadas.php" role="button" class="btn btn-ancho btn-outline-dark text-uppercase ">Comprar entradas <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>
  
  </div>
  <!-- FIN 3 TARJETAS -->

  <!-- 2 TARJETAS -->
  <div class="row">

    <div class="col-12 col-md-6 g-4">
      <div class="card border-0 sombra h-100">
        <img src="./img/T25_Home_foto-Donaciones.jpg" alt="Donaciones" class="home-card-img">
        <div class="card-body">
          <h4 class="card-title text-uppercase">Donaciones</h4>
          <a href="#" role="button" class="btn btn-ancho btn-outline-dark text-uppercase">Hacer mi aporte <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 g-4">
      <div class="card border-0 sombra h-100">
        <img src="./img/T25_Home_foto-Gift_cards.jpg" alt="Gift Cards" class="home-card-img">
        <div class="card-body">
          <h4 class="card-title text-uppercase">Gift cards</h4>
          <a href="#" role="button" class="btn btn-ancho btn-outline-dark text-uppercase">Regalar cultura <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

  </div>
  <!-- FIN 2 TARJETAS -->


  <!-- FOOTER -->
  <?php include('footer.php');?>
  <!-- FIN FOOTER -->
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>    
</body>
</html>