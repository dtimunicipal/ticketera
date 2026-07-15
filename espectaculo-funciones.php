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
    <div class="row align-items-center row-titulo-alto img-titulo img-titulo-bg-opera">
        <div class="col-12">
            <div class="ps-1 ps-md-5 offset-md-1">
                <h4 class="color-txt-blanco text-uppercase"><span class="span-titulo-funciones mt-5">Ópera</span></h4>
                <h1 class="color-txt-blanco titulo-funciones text-uppercase">Madama Butterfly</h1>
            </div>
        </div>
    </div>
</div>
<!--FIN TITULO-->

<!--FECHAS FUNCIONES -->

<div class="container mt-3">
    <div class="row align-items-center color-border-opera-1 color-border-sombra" style="height:120px;">
        <div class="col p-2 text-center text-uppercase">
            Selecciona una fecha
        </div>
    </div>
    <div class="row mt-3">
        <div class="col">
            <button type="button" class="btn"><a href="espectaculos.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
        </div>
    </div>
</div>


<div class="container mt-3 px-md-5 py-4 color-border-sombra">
    <div class="table-responsive">
        <table class="table table-hover tabla-funciones-fecha small">
            <tbody>
                <tr>
                    <td class="align-middle w-25"><span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br>Jueves 3 de julio 18:00 hrs.<br>Sala Principal</td>
                    <td class="align-middle w-25 text-center"><span class="text-uppercase estado-ultimas-entradas fw-bold d-md-none">Últimas entradas<br></span>Desde $8.000<br>hasta $250.000</td>
                    <td class="align-middle w-25 text-center d-none d-md-table-cell"><span class="text-uppercase estado-ultimas-entradas fw-bold">Últimas entradas</span></td>
                    <td class="align-middle w-25 text-center"><a href="espectaculo-funcion-evento.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="d-none d-lg-inline-block">Seleccionar </span> <i class="bi bi-chevron-right"></i></a></td>
                </tr>
                <tr>
                    <td class="align-middle w-25"><span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br>Jueves 3 de julio 18:00 hrs.<br>Sala Principal</td>
                    <td class="align-middle w-25 text-center"><span class="text-uppercase estado-agotada fw-bold d-md-none">Agotada<br></span>Desde $8.000<br>hasta $250.000</td>
                    <td class="align-middle w-25 text-center d-none d-md-table-cell"><span class="text-uppercase estado-agotada fw-bold">Agotada</span></td>
                    <td class="align-middle w-25 text-center"><a href="espectaculo-funcion-evento.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase disabled"><span class="d-none d-lg-inline-block">Seleccionar </span> <i class="bi bi-chevron-right"></i></a></td>
                </tr>
                <tr>
                    <td class="align-middle w-25"><span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br>Jueves 3 de julio 18:00 hrs.<br>Sala Arrau</td>
                    <td class="align-middle w-25 text-center"><span class="text-uppercase estado-nueva-funcion fw-bold d-md-none">Nueva función<br></span>Desde $8.000<br>hasta $250.000</td>
                    <td class="align-middle w-25 text-center d-none d-md-table-cell"><span class="text-uppercase estado-nueva-funcion fw-bold">Nueva función</span></td>
                    <td class="align-middle w-25 text-center"><a href="espectaculo-funcion-evento-sin-numerar.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="d-none d-lg-inline-block">Seleccionar </span> <i class="bi bi-chevron-right"></i></a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<!--FIN FECHAS FUNCIONES -->
  
<!-- FOOTER -->
<?php include('footer.php');?>
<!-- FIN FOOTER -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>