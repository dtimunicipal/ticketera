<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Abonos paso 1 - Ticketera Municipal de Santiago</title>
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
                <h1 class="color-txt-blanco titulo-funciones text-uppercase mt-5">Gran Abono Ópera</h1>
            </div>
        </div>
    </div>
    <div class="row m-auto w-50 d-none d-lg-block overlay-div position-relative">
        <div class="step-container d-flex justify-content-between">
            <!-- <div class="m-auto"><div class="col-4 m-auto step-circle">1</div><span class="txt-circle">SELECCIÓN DE ÁREA</span></div> -->
            <div class="m-auto"><div class="col m-auto step-circle step-activo">1</div><span class="txt-circle">SELECCIÓN DE SERIE</span></div>
            <div class="m-auto"><div class="col m-auto step-circle">2</div><span class="txt-circle">SELECCIÓN DE ÁREA</span></div>
            <div class="m-auto"><div class="col m-auto step-circle">3</div><span class="txt-circle">SELECCIÓN DE BUTACAS</span></div>
            <div class="m-auto"><div class="col m-auto step-circle">4</div><span class="txt-circle">RESUMEN DE LA COMPRA</span></div>
            <div class="m-auto"><div class="col m-auto step-circle">5</div><span class="txt-circle">COMPRA EXITOSA</span></div>
        </div>
    </div>
</div>
<!--FIN TITULO-->

<!--FECHAS SALA -->
<!-- <div class="clear-fix mt-5 d-none d-lg-block">&nbsp;</div> -->
<div class="container mt-5">

    <div class="row mt-3">
        <div class="col">
            <button type="button" class="btn"><a href="abonos.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
        </div>
    </div>

    <div class="row align-items-center">
        <div class="col-12 p-2 text-center text-uppercase">
            <h5 class="fst-italic">El tradicional abono anual de Ópera</h5>
            <h4 class="color-txt-opera-2">Madama Butterfly &middot; La Traviata &middot; Werther &middot; Salomé</h4>
        </div>
        <div class="col-12 p-2 text-center">
            <h6 class="text-uppercase">35% de descuento</h6>
            <p>Asiste a todas las óperas de la temporada, manteniendo tu butaca fija y accediendo a beneficios exclusivos durante el año.</p>
        </div>
    </div>

    <div class="row text-center mt-5 pb-2">
        <div class="col-sm-10 col-md-12">
            <div class="table-responsive">
                <!-- OPERA -->
                <table class="table table-sm table-hover">
                    <tbody class="align-middle">
                        <tr class="text-uppercase border-top color-border-opera-top">
                            <td rowspan="7" class="color-bg-opera-2 color-txt-blanco "><span class="vertical-text fw-bold d-none d-md-table-cell">Abono Ópera</span></td>
                            <td><span class="vertical-text color-txt-opera-2">Serie &nbsp;</span></td>
                            <th><span class="color-txt-opera-2">Madama Butterfly</span></th>
                            <th><span class="color-txt-opera-2">La Traviata</span></th>
                            <th><span class="color-txt-opera-2">Werther</span></th>
                            <th><span class="color-txt-opera-2">Salomé</span></th>
                            <th><span class="color-txt-opera-2"></span></th>
                        </tr>
                        <tr>
                            <td class="color-bg-opera-1">Ó1</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-opera-1">Ó2</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-opera-1">Ó3</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-opera-1">Ó4</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-opera-1">Ó5</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-opera-1">Ó6</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                    </tbody>
                </table>

                <!-- BALLET -->
                <table class="table table-sm table-hover">
                    <tbody class="align-middle">
                        <tr class="text-uppercase border-top color-border-ballet-top">
                            <td rowspan="7" class="color-bg-ballet-2 color-txt-blanco"><span class="vertical-text fw-bold d-none d-md-table-cell">Abono Ballet</span></td>
                            <td><span class="vertical-text color-txt-opera-2">Serie &nbsp;</span></td>
                            <th><span class="color-txt-ballet-2">Ballet</span></th>
                            <th><span class="color-txt-ballet-2">Ballet</span></th>
                            <th><span class="color-txt-ballet-2">Ballet</span></th>
                            <th><span class="color-txt-ballet-2">Ballet</span></th>
                            <th><span class="color-txt-ballet-2">Ballet</span></th>
                            <th><span class="color-txt-ballet-2"></span></th>
                        </tr>
                        <tr>
                            <td class="color-bg-ballet-1">B1</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-ballet-1">B2</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-ballet-1">B3</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-ballet-1">B4</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-ballet-1">B5</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-ballet-1">B6</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                    </tbody>
                </table>

                <!-- CONCIERTOS -->
                <table class="table table-sm table-hover">
                    <tbody class="align-middle">
                        <tr class="text-uppercase border-top color-border-concierto-top">
                            <td rowspan="7" class="color-bg-concierto-2 color-txt-blanco"><span class="vertical-text fw-bold d-none d-md-table-cell">Abono Concierto</span></td>
                            <td><span class="vertical-text color-txt-opera-2">Serie &nbsp;</span></td>
                            <th><span class="color-txt-concierto-2">Concierto</span></th>
                            <th><span class="color-txt-concierto-2">Concierto</span></th>
                            <th><span class="color-txt-concierto-2">Concierto</span></th>
                            <th><span class="color-txt-concierto-2">Concierto</span></th>
                            <th><span class="color-txt-concierto-2">Concierto</span></th>
                            <th><span class="color-txt-concierto-2">Concierto</span></th>
                            <th><span class="color-txt-concierto-2">Concierto</span></th>
                            <th><span class="color-txt-concierto-2">Concierto</span></th>
                            <th><span class="color-txt-concierto-2"></span></th>
                        </tr>
                        <tr>
                            <td class="color-bg-concierto-1">C1</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-concierto-1">C2</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-concierto-1">C3</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-concierto-1">C4</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                    </tbody>
                </table>


                <!-- PIANISTAS -->
                <table class="table table-sm table-hover">
                    <tbody class="align-middle">
                        <tr class="text-uppercase border-top color-border-pianista-top">
                            <td rowspan="7" class="color-bg-pianista-2 color-txt-blanco"><span class="vertical-text fw-bold d-none d-md-table-cell">Abono Pianistas</span></td>
                            <td><span class="vertical-text color-txt-opera-2">Serie &nbsp;</span></td>
                            <th><span class="color-txt-pianista-2">Concierto</span></th>
                            <th><span class="color-txt-pianista-2">Concierto</span></th>
                            <th><span class="color-txt-pianista-2">Concierto</span></th>
                            <th><span class="color-txt-pianista-2">Concierto</span></th>
                            <th><span class="color-txt-pianista-2">Concierto</span></th>
                            <th><span class="color-txt-pianista-2">Concierto</span></th>
                            <th><span class="color-txt-pianista-2">Concierto</span></th>
                            <th><span class="color-txt-pianista-2">Concierto</span></th>
                            <th><span class="color-txt-pianista-2"></span></th>
                        </tr>
                        <tr>
                            <td class="color-bg-pianista-1">P1</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-pianista-1">P2</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-pianista-1">P3</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                        <tr>
                            <td class="color-bg-pianista-1">P4</td>
                            <td class="small">lunes 7 julio<br>18:00 hrs.</td>
                            <td class="small">jueves 21 agosto<br>18:00 hrs.</td>
                            <td class="small">martes 7 octubre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td class="small">viernes 21 noviembre<br>18:00 hrs.</td>
                            <td><a href="abono-paso2.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase"><span class="small d-none d-lg-inline-block">Comprar</span> <i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
        <div class="row mt-3 small">
            <p>La Corporación de la Ilustre Municipalidad de Santiago, se reserva el derecho a modificar salas, elencos, horarios, aforos y obras por razones de fuerza mayor.</p>
        </div>
    </div>
</div>


<!-- FOOTER -->
<?php include('footer.php');?>
<!-- FIN FOOTER -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>    

</body>
</html>