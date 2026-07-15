<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Visitas guiadas - Ticketera Municipal de Santiago</title>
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
    <div class="row align-items-center row-titulo-alto img-titulo img-titulo-visitas-guiadas">
        <div class="col-12">
            <div class="ps-1 ps-md-5 offset-md-1">
                <!-- <h4 class="color-txt-blanco text-uppercase"><span class="span-titulo-funciones mt-5"></span></h4> -->
                <h1 class="color-txt-blanco titulo-funciones mt-5 text-uppercase">Visitas guiadas</h1>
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

<div class="container mt-3 px-md-5 py-4">
    <div class="row align-items-center justify-content-start py-3">
        <div class="col-12 m-auto my-2 text-center">
            <h4 class="text-uppercase">Descubre el arte y la historia del Teatro Municipal de Santiago</h4>
            <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellendus eveniet corporis facere vitae blanditiis, quasi dolores recusandae cum quo, neque pariatur autem, cumque qui non iusto odio quibusdam veritatis minima!.</p>
        </div>
    </div>
</div>

<div class="container mt-3 mx-auto">

    <div class="row justify-content-center">
        <div class="col-12 col-sm-4 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos card.img-cover" style="background-image: url('./img/T25_Home_foto-Abonos.jpg');height:300px">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Visita guiada general</span>
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="visitas-guiadas-fechas.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-4 g-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos card.img-cover" style="background-image: url('./img/T25_Home_foto-Abonos.jpg');height:300px">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Visita guiada nocturna<br>Noche de misterios en el Municipal</span>
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="visitas-guiadas-fechas.php" role="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <!-- <div class="col-12 col-sm-4 g-2">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos card.img-cover" style="background-image: url('./img/T25_Home_foto-Abonos.jpg');height:300px">
                    <div class="position-absolute bottom-0 card-texto-imagen ps-2">
                        <span class="text-uppercase fw-bold">Abono Mixto<br> Temporada 2025</span>
                        <hr class="w-50" style="border:0.15em solid #fff; opacity:1">
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-2">
                    <a href="abonos.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase">Ver detalles <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div> -->

    </div>

</div>
  
<!-- FOOTER -->
<?php include('footer.php');?>
<!-- FIN FOOTER -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>    
</body>
</html>