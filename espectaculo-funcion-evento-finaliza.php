<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Carro de compras finalizado - Ticketera Municipal de Santiago</title>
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
    <div class="row align-items-center row-titulo-alto img-titulo img-titulo-bg-carro-compra">
        <div class="col-12 text-center">
            <div class="ps-1">
                <!-- <h4 class="color-txt-blanco text-uppercase"><span class="span-titulo-funciones mt-5">Temporada 2026</span></h4> -->
                <h1 class="color-txt-blanco titulo-funciones text-uppercase mt-5">Carro de compras</h1>
            </div>
        </div>
    </div>
    <div class="row m-auto w-50 d-none d-lg-block overlay-div position-relative">
        <div class="step-container d-flex justify-content-between ">
            <!-- <div class="m-auto"><div class="col-4 m-auto step-circle">1</div><span class="txt-circle">SELECCIÓN DE ÁREA</span></div> -->
            <div class="m-auto"><div class="col-4 m-auto step-circle step-activo">1</div><span class="txt-circle">SELECCIÓN DE BUTACAS</span></div>
            <div class="m-auto"><div class="col-4 m-auto step-circle step-activo">2</div><span class="txt-circle">RESUMEN DE LA COMPRA</span></div>
            <div class="m-auto"><div class="col-4 m-auto step-circle step-activo">3</div><span class="txt-circle">COMPRA EXITOSA/ERROR</span></div>
        </div>
    </div>
</div>
<!--FIN TITULO-->

<div class="container my-4 pb-3 color-border-sombra">
    <!--ERROR COMPRA-->
    <div class="row m-5 pt-5 text-center">
            <div class="col-12 my-1">
                <h4 class="mt-3 text-uppercase">Lo sentimos</h4>
                <p class="my-3 fw-semibold">No hemos podido completar tu compra.</p>
            </div>
            <div class="col-6 mt-2">
                <a href="#" role="button" class="btn btn-ancho btn-outline-dark text-uppercase float-end">Ir a espectáculos</a>
            </div>
            <div class="col-6 mt-2">
                <a href="#" role="button" class="btn btn-ancho btn-outline-dark text-uppercase float-start">Volver a inicio</a>
            </div>
    </div>
    <!--FIN ERROR COMPRA-->

    <!-- COMPRA EXITOSA -->
        <div class="row m-3 pt-4 text-center">
            <h4 class="mt-3 text-uppercase">Muchas gracias por tu compra</h4>
            <p class="my-3 fw-semibold">Recibirás tu(s) e-ticket(s) en tu correo electrónico durante los próximos minutos.</p>
            <div class="col-6 small my-3 pt-2 color-txt-gris">
                <img src="img/reloj.png" alt="reloj" class="mx-auto d-block" style="width: 50px;">
                Este proceso podría tardar entre 5 y 10 minutos
            </div>
            <div class="col-6 small my-3 pt-2 color-txt-gris">
                <img src="img/sobre.png" alt="sobre" class="mx-auto d-block" style="width: 50px;">
                Si no ha llegado, revisa tu casilla de spam
            </div>
            <div class="col-12 my-4 py-2">
                <button type="button" class="btn btn-ancho btn-dark btn-lg text-uppercase">Descargar aquí <i class="bi bi-download"></i></button>
            </div>
            <div class="col-12 py-2">
                <p class="fw-semibold text-decoration-underline">Todas tus compras (ticket) están disponibles en tu perfil</p>
                <p class="fw-semibold">Tu ejecutiva comercial es Brenda Ribal</p>
            </div>
        </div>
        <div class="row m-auto w-75 text-center border-bottom">
            <div class="col-md-3 pb-2 small fw-semibold">N° Orden<br><span class="color-txt-gris fw-normal">680543</span></div>
            <div class="col-md-3 pb-2 small fw-semibold">Monto<br><span class="color-txt-gris fw-normal">$ 45.000</span></div>
            <div class="col-md-3 pb-2 small fw-semibold">Método de pago<br><span class="color-txt-gris fw-normal">Tarjeta de Crédito</span></div>
            <div class="col-md-3 pb-2 small fw-semibold">Fecha Transacción<br><span class="color-txt-gris fw-normal">07-07-2025 15:23</span></div>
        </div>
        <div class="row m-auto w-75 text-center pb-5">
            <div class="col-md-3 pt-2 small fw-semibold">Cód. Autorización<br><span class="color-txt-gris fw-normal">3826782</span></div>
            <div class="col-md-3 pt-2 small fw-semibold">Tipo de pago<br><span class="color-txt-gris fw-normal">VN</span></div>
            <div class="col-md-3 pt-2 small fw-semibold">N° de cuotas<br><span class="color-txt-gris fw-normal">0</span></div>
            <div class="col-md-3 pt-2 small fw-semibold">Términos y Condiciones<br><span class="color-txt-gris fw-normal">Más información</span></div>
        </div>
        <div class="row m-auto text-center border-top border-bottom py-2">
            <div class="col-12 pt-2 fw-semibold">Si tienes dudas o problemas con tus entradas, contáctanos a <span class="text-decoration-underline">atencionclientes@municipal.cl</span></div>
        </div>
</div>

<!--TARJETAS-->
<!-- <div class="container py-1 g-sm-0">
  <div class="row mt-2">
        <div class="col">
            <div class="color-border-sombra">
                <div class="px-3 py-5 text-bg-dark align-items-center">
                    <h6 class="text-uppercase">¿Esta es tu primera vez en el teatro?</h6>
                    <hr class="w-25" style="border:0.15em solid; opacity:1">
                </div>
                <a href="#" type="button" class="btn btn-ancho btn-sm btn-outline-dark m-3 text-uppercase">Más información <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
        <div class="col">
            <div class="color-border-sombra">
                <div class="px-3 py-5 text-bg-dark align-items-center">
                    <h6 class="text-uppercase">Vive el Municipal como nunca antes</h6>
                    <hr class="w-25" style="border:0.15em solid; opacity:1">
                </div>
                <a href="#" type="button" class="btn btn-ancho btn-sm btn-outline-dark m-3 text-uppercase">Ver video <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
  </div>
</div> -->


<!-- FOOTER -->
<?php include('footer.php');?>
<!-- FIN FOOTER -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>    

</body>
</html>