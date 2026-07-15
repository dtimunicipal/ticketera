<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Espectáculos - Ticketera Municipal de Santiago</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="./css/tms.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="./js/tms.js"></script>
</head>
<body>
<!-- HEADER -->
<?php include('header.php');?>
<!-- FIN HEADER -->  

<!--TITULO -->
<div class="container-fluid">
  <div class="row align-items-center img-titulo img-bg-tms-1">
    <div class="col-12 p-4">

        <div class="ps-2 ps-md-5 offset-md-1">
                <h4 class="color-txt-blanco text-uppercase"><span class="span-titulo-funciones mt-5">Programación</span></h4>
                <h1 class="color-txt-blanco titulo-funciones text-uppercase">Temporada 2026</h1>
        </div>

        <div class="container">
          <div class="row color-bg-blanco sombra g-3 mt-3" style="margin-bottom: -50px">
              <div class="col-sm-6 text-start">
                  <span class="text-uppercase">Categoría de espectáculo</span>
                  <select class="form-select selectborder0 mb-3" id="categoria">
                      <option selected="">Seleccione</option>
                      <option value="1">Ópera</option>
                      <option value="2">Ballet</option>
                      <option value="3">Conciertos</option>
                  </select>
              </div>
              <div class="col-sm text-start">
                  <span class="text-uppercase">Rango de fechas</span>
                  <input type="date" class="form-control selectborder0">
              </div>
              <div class="col-sm text-start">
                  <span class="text-uppercase">Sala</span>
                  <select class="form-select mb-3 selectborder0" id="sala">
                      <option selected="">Seleccione</option>
                      <option value="1">One</option>
                      <option value="2">Two</option>
                      <option value="3">Three</option>
                  </select>
              </div>
          </div>
        </div>

    </div>
  </div>
</div>
<!--FIN TITULO-->









<div class="container p-2 overflow-auto">

<!-- TARJETAS -->
  <div class="row mt-5">

    <div class="col-sm-12 col-md-6 col-lg-3 g-3">
      <div class="card border-0 p-2 sombra h-100">
        <div class="card-header card_home card.img-cover" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
        </div>
        <div class="card-body">
            <h6 class="text-uppercase">Espectáculos</h6>
            <span class="color-txt-opera-2">
                <hr class="w-50" style="border:0.15em solid; opacity:1">
                <p>Categoría</p>
            </span>
          <p class="card-text">Desde el XX-XX-XXXX al XX-XX-XXXX</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="espectaculo-funciones.php" role="button" class="btn btn-outline-dark text-uppercase">Ver más <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-6 col-lg-3 g-3">
      <div class="card border-0 p-2 sombra h-100">
        <div class="card-header card_home card.img-cover" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
        </div>
        <div class="card-body">
            <h6 class="text-uppercase">Espectáculos</h6>
            <span class="color-txt-ballet-2">
                <hr class="w-50" style="border:0.15em solid; opacity:1">
                <p>Categoría</p>
            </span>
          <p class="card-text">Desde el XX-XX-XXXX al XX-XX-XXXX</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="espectaculo-funciones.php" role="button" class="btn btn-outline-dark text-uppercase">Ver más <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-6 col-lg-3 g-3">
      <div class="card border-0 p-2 sombra h-100">
        <div class="card-header card_home card.img-cover" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
        </div>
        <div class="card-body">
            <h6 class="text-uppercase">Espectáculos</h6>
            <span class="color-txt-concierto-2">
                <hr class="w-50" style="border:0.15em solid; opacity:1">
                <p>Categoría</p>
            </span>
          <p class="card-text">Desde el XX-XX-XXXX al XX-XX-XXXX</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="#" role="button" class="btn btn-outline-dark text-uppercase">Ver más <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-6 col-lg-3 g-3">
      <div class="card border-0 p-2 sombra h-100">
        <div class="card-header card_home card.img-cover" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
        </div>
        <div class="card-body">
            <h6 class="text-uppercase">Espectáculos</h6>
            <span class="color-txt-pianista-2">
                <hr class="w-50" style="border:0.15em solid; opacity:1">
                <p>Categoría</p>
            </span>
          <p class="card-text">Desde el XX-XX-XXXX al XX-XX-XXXX</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="#" role="button" class="btn btn-outline-dark text-uppercase">Ver más <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-6 col-lg-3 g-3">
      <div class="card border-0 p-2 sombra h-100">
        <div class="card-header card_home card.img-cover" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
        </div>
        <div class="card-body">
            <h6 class="text-uppercase">Espectáculos</h6>
            <span class="color-txt-opera-2">
                <hr class="w-50" style="border:0.15em solid; opacity:1">
                <p>Categoría</p>
            </span>
          <p class="card-text">Desde el XX-XX-XXXX al XX-XX-XXXX</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="#" role="button" class="btn btn-outline-dark text-uppercase">Ver más <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-6 col-lg-3 g-3">
      <div class="card border-0 p-2 sombra h-100">
        <div class="card-header card_home card.img-cover" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
        </div>
        <div class="card-body">
            <h6 class="text-uppercase">Espectáculos</h6>
            <span class="color-txt-ballet-2">
                <hr class="w-50" style="border:0.15em solid; opacity:1">
                <p>Categoría</p>
            </span>
          <p class="card-text">Desde el XX-XX-XXXX al XX-XX-XXXX</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="#" role="button" class="btn btn-outline-dark text-uppercase">Ver más <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-6 col-lg-3 g-3">
      <div class="card border-0 p-2 sombra h-100">
        <div class="card-header card_home card.img-cover" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
        </div>
        <div class="card-body">
            <h6 class="text-uppercase">Espectáculos</h6>
            <span class="color-txt-concierto-2">
                <hr class="w-50" style="border:0.15em solid; opacity:1">
                <p>Categoría</p>
            </span>
          <p class="card-text">Desde el XX-XX-XXXX al XX-XX-XXXX</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="#" role="button" class="btn btn-outline-dark text-uppercase">Ver más <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-6 col-lg-3 g-3">
      <div class="card border-0 p-2 sombra h-100">
        <div class="card-header card_home card.img-cover" style="background-image: url('./img/T25_Home_foto-Espectaculos.jpg')">
        </div>
        <div class="card-body">
            <h6 class="text-uppercase">Espectáculos</h6>
            <span class="color-txt-pianista-2">
                <hr class="w-50" style="border:0.15em solid; opacity:1">
                <p>Categoría</p>
            </span>
          <p class="card-text">Desde el XX-XX-XXXX al XX-XX-XXXX</p>
        </div>
        <div class="card-footer border-0 mb-1">
          <a href="#" role="button" class="btn btn-outline-dark text-uppercase">Ver más <i class="bi bi-chevron-right"></i></a>
        </div>
      </div>
    </div>


  </div>
  <div class="row text-center mt-5">
    <div class="col-12">
        <a href="#" role="button" class="btn btn-ancho btn-outline-dark text-uppercase">Cargar más <i class="bi bi-chevron-right"></i></a>
    </div>
  </div>
  <!-- FIN TARJETAS -->
</div>

<!-- FOOTER -->
<?php include('footer.php');?>
<!-- FIN FOOTER -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>    
</body>
</html>