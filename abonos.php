<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Abonos - Ticketera Municipal de Santiago</title>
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
    <div class="row align-items-center row-titulo-alto img-titulo img-titulo-bg-opera">
        <div class="col-12 ">
            <div class="ps-1 ps-md-5 offset-0 offset-md-1">
                <!-- <h4 class="color-txt-blanco text-uppercase"><span class="span-titulo-funciones mt-5">Temporada 2026</span></h4> -->
                <h1 class="color-txt-blanco titulo-funciones text-uppercase">Abonos</h1>
            </div>
        </div>
    </div>
</div>
<!--FIN TITULO-->


<div class="container mt-3">
    <div class="row mt-3">
        <div class="col">
            <button type="button" class="btn"><a href="index.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
        </div>
    </div>
</div>

<div class="container mt-3 px-md-5 py-4 color-border-sombra">
    <div class="row align-items-center justify-content-start py-3">
        <div class="col-12 m-auto my-2 text-center">
            <h4 class="text-uppercase">Abónate y vivel el Municipal</h4>
            <p>Un abono es más que un paquete de entradas, es un pase a las artes escénicas y al patrimonio del Teatro Municipal de Santiago con precios especiales y beneficios únicos.</p>
        </div>
        <div class="col-12 my-2 text-center">
            <h6 class="text-uppercase">¿Qué tipos de grandes abonos existen?</h6>
                
            <div class="row mt-4 mx-auto g-4">
                <div class="col-12 col-sm-6 col-lg-3 fw-bold">
                    <span class="text-uppercase color-txt-opera-2 border-bottom"> Abono Ópera </span><br>
                    <span class="small">Cuatro títulos al año<br>Serie Ó</span><hr class="color-txt-opera-2 w-25 mx-auto m-1" style="border:0.15em solid; opacity:1">
                    <span class="color-txt-opera-2"> 35%<br>de descuento </span>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 fw-bold">
                    <span class="text-uppercase color-txt-ballet-2 border-bottom"> Abono Ballet </span><br>
                    <span class="small">Cinco títulos al año<br>Serie B</span><hr class="color-txt-ballet-2 w-25 mx-auto m-1" style="border:0.15em solid; opacity:1">
                    <span class="color-txt-ballet-2"> 20%<br>de descuento </span>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 fw-bold">
                    <span class="text-uppercase color-txt-concierto-2 border-bottom"> Abono Conciertos </span><br>
                    <span class="small">Ocho títulos al año<br>Serie C</span><hr class="color-txt-concierto-2 w-25 mx-auto m-1" style="border:0.15em solid; opacity:1">
                    <span class="color-txt-concierto-2"> 20%<br>de descuento </span>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 fw-bold">
                    <span class="text-uppercase color-txt-pianista-2 border-bottom"> Abono Pianistas </span><br>
                    <span class="small">Cinco títulos al año<br>Serie P</span><hr class="color-txt-pianista-2 w-25 mx-auto m-1" style="border:0.15em solid; opacity:1">
                    <span class="color-txt-pianista-2"> 20%<br>de descuento </span>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-6 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos" style="background-image: url('./img/Abono-opera.jpg')">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Gran Abono Ópera</span><br>Temporada 2025
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="abono-paso1.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos" style="background-image: url('./img/Abono-ballet.jpg')">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Gran Abono Ballet</span><br>Temporada 2025
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="abonos.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-sm-6 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos" style="background-image: url('./img/Abono-concierto.jpg')">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Gran Abono Conciertos</span><br>Temporada 2025
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="abonos.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos" style="background-image: url('./img/Abono-pianista.jpg')">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Gran Abono Pianistas</span><br>Temporada 2025
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="abonos.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-sm-4 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos" style="background-image: url('./img/Abono-flexible.jpg');height:300px">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Abono Flexible<br> Temporada 2025</span>
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="abonos.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-4 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos" style="background-image: url('./img/Abonos-trimestral.jpg');height:300px">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Abono Trimestral<br> Temporada 2025</span>
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="abonos.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-4 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos" style="background-image: url('./img/Abono-mixto.jpg');height:300px">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Abono Mixto<br> Temporada 2025</span>
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="abonos.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

    </div>

</div>
  
<!-- FOOTER -->
<?php include('footer.php');?>
<!-- FIN FOOTER -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>    
</body>
</html>