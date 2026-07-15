<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Perfil - Ticketera Municipal de Santiago</title>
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
                <h1 class="color-txt-blanco titulo-funciones mt-5 text-uppercase">Mi perfil</h1>
            </div>
        </div>
    </div>
</div>
<!--FIN TITULO-->


<!--LOGIN-->
<div class="container mt-5 py-2 color-border-sombra">
  
    <div class="row mx-1 pt-4">
        <!--IZQUIERDA FUNCIONES-->
        <div class="col-lg-2 col-sm-2 overflow-auto">
            <!--LATERAL DESKTOP -->
            <div class="d-none d-lg-block pt-5"  style="max-height:600px">
                <a href="usuario-perfil.php" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis datos <i class="bi bi-chevron-right"></i></a><br>
                <a href="#" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis Compras <i class="bi bi-chevron-right"></i></a><br>
                <a href="#" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis Abonos <i class="bi bi-chevron-right"></i></a><br>
                <a href="#" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis Gift Cards <i class="bi bi-chevron-right"></i></a><br>
                <a href="#" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis Visitas Guiadas <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
        
        <!--CENTRAL-->
        <div class="col-sm-12 col-lg-10">
            <div class="row">
                <div class="col-lg-12 col-sm-12 text-end">
                    <!--MOBILE -->
                    <div class="col-sm-12 d-block d-lg-none my-2">
                        <select class="form-select">
                            <option selected>Seleccione</option>
                            <option value="1">Mis Datos</option>
                            <option value="2">Mis Compras</option>
                            <option value="3">Mis Abonos</option>
                            <option value="3">Mis Gift Cards</option>
                            <option value="3">Mis Visitas Guiadas</option>
                        </select>
                    </div>
                </div>
            </div>

            <!--DATOS PERSONALES-->
            <div class="row">
                <div class="col-sm-12 col-md-9 g-4">
                    <h3 class="text-uppercase">Año 2026</h3>
                </div>
                <div class="col-sm-12 col-md-3 g-4 ">
                  <select class="form-select mb-3 selectborder0" id="anio">
                      <option selected="">Filtrar por año</option>
                      <option value="2026">2026</option>
                      <option value="2025">2025</option>
                      <option value="2024">2024</option>
                  </select>
                </div>
            </div>

            <div class="row">
                <div class="table-responsive">
                    <h6 class="text-uppercase">Vigentes</h6>
                    <table class="table table-hover small">
                        <tbody>
                            <tr>
                                <td class="align-middle"><span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span></td>
                                <td class="align-middle">Jueves 3 de julio 18:00 hrs.</td>
                                <td class="align-middle">Palco 15 - 4 Piso 1. Sala Principal</td>
                                <td class="align-middle text-center"><a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="d-none d-lg-inline-block">e-ticket </span> <i class="bi bi-chevron-right"></i></a></td>
                            </tr>
                            <tr>
                                <td class="align-middle"><span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span></td>
                                <td class="align-middle">Jueves 3 de julio 18:00 hrs.</td>
                                <td class="align-middle">Palco 15 - 4 Piso 1. Sala Principal</td>
                                <td class="align-middle text-center"><a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="d-none d-lg-inline-block">e-ticket </span> <i class="bi bi-chevron-right"></i></a></td>
                            </tr>
                            <tr>
                                <td class="align-middle"><span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span></td>
                                <td class="align-middle">Jueves 3 de julio 18:00 hrs.</td>
                                <td class="align-middle">Palco 15 - 4 Piso 1. Sala Principal</td>
                                <td class="align-middle text-center"><a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="d-none d-lg-inline-block">e-ticket </span> <i class="bi bi-chevron-right"></i></a></td>
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive mt-3">
                    <h6 class="text-uppercase">No Vigentes</h6>
                    <table class="table table-hover small">
                        <tbody>
                            <tr>
                                <td class="align-middle"><span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span></td>
                                <td class="align-middle">Jueves 3 de julio 18:00 hrs.</td>
                                <td class="align-middle">Palco 15 - 4 Piso 1. Sala Principal</td>
                            </tr>
                            <tr>
                                <td class="align-middle"><span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span></td>
                                <td class="align-middle">Jueves 3 de julio 18:00 hrs.</td>
                                <td class="align-middle">Palco 15 - 4 Piso 1. Sala Principal</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
  </div>

</div>   
<!--FIN LOGIN-->


<!-- FOOTER -->
<?php include('footer.php');?>
<!-- FIN FOOTER -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>    
</body>
</html>