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
    <div class="row align-items-center row-titulo-alto img-titulo img-titulo-donaciones">
        <div class="col-12">
            <div class="ps-1 ps-md-5 offset-md-1">
                <!-- <h4 class="color-txt-blanco text-uppercase"><span class="span-titulo-funciones mt-5"></span></h4> -->
                <h1 class="color-txt-blanco titulo-funciones mt-5 text-uppercase">Donaciones</h1>
            </div>
        </div>
    </div>
</div>
<!--FIN TITULO-->


<div class="container mt-3">
    <div class="row mt-3">
        <div class="col">
            <button type="button" class="btn"><a href="donaciones.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
        </div>
    </div>
    <div class="row align-items-center color-border-opera-1 color-border-sombra" style="height:120px;">
        <div class="col p-2 text-center">
            <strong>Bienvenido/a {Nombre} </strong>
        </div>
    </div>
</div>

<div class="container mt-3 px-md-5 py-2">
    <div class="row align-items-center justify-content-start py-3">
        <div class="col-12 m-auto my-2 text-center">
            <h4 class="text-uppercase">Juntos más municipal</h4>
            <p>Súmate a nuestra comunidad por las artes escénicas y el patrimonio vivo del Teatro Municipal de Santiago. Tu aporte será una manera de impulsar su continuidad como un espacio de creación, formación y encuentro, y de apoyar la labor de difusión del arte y la cultura a todo Chile.</p>
        </div>
    </div>
</div>

<!-- <div class="container mx-auto">

    <div class="row justify-content-center">
        <div class="col-10 col-sm-5 gx-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos card.img-cover" >
                    <div class="position-absolute bottom-0  ps-4">
                        <h4 class="text-uppercase fw-bold">Donación personal</h4>
                        <hr class="w-50" style="border:0.15em solid #000; opacity:1">
                        <p>Para que más personas y futuras generaciones puedan seguir disfrutando las artes escénicas y el patrimonio vivo del Municipal de Santiago.<br>&nbsp;</p>
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-4">
                    <a href="#" role="button" class="btn btn-ancho btn-sm btn-dark text-uppercase">Hacer mi aporte <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-10 col-sm-5 gx-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos card.img-cover" >
                    <div class="position-absolute bottom-0  ps-4">
                        <h4 class="text-uppercase fw-bold">Donar como empresa</h4>
                        <hr class="w-50" style="border:0.15em solid #000; opacity:1">
                        <p>Empresas comprometidas con el arte y la cultura pueden contribuir con la misión del Municipal. Completa tus datos y nos contactaremos para coordinar la donación.</p>
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-4">
                    <a href="#" role="button" class="btn btn-ancho btn-sm btn-dark text-uppercase">Quiero que me contacten <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        

        <div class="col-10 my-4">
            <img src="img/juntos_mas_municipal.png" class="col-12">
        </div>
    </div>

</div> -->

<div class="container mt-3 px-4 pb-2 color-border-sombra">
    <div class="row align-items-center py-3">
        <div class="col-sm-6 col-md-6 m-auto my-2 text-center text-uppercase">
            <h5>¿Cómo quires donar?</h5>
        </div>
        
        <div class="row justify-content-center">

            <div class="card-montodonacion sombra">
                <input type="radio" name="donacion" id="radio1">
                <label for="radio1" class="fs-4 mx-auto">$ 1.000</label>
            </div>
            <div class="card-montodonacion sombra">
                <input type="radio" name="donacion" id="radio2">
                <label for="radio2" class="fs-4 mx-auto">$ 5.000</label>
            </div>
            <div class="card-montodonacion sombra">
                <input type="radio" name="donacion" id="radio3">
                <label for="radio3" class="fs-4 mx-auto">$ 10.000</label>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="card-montodonacion sombra">
                <input type="radio" name="donacion" id="radio4">
                <label for="radio4" class="fs-4 mx-auto">$ 15.000</label>
            </div>

            <div class="card-montodonacionotro sombra">
                <input type="radio" name="donacion" id="radio5">
                <label for="radio4" class="fs-4 mx-auto">Otro monto:</label>
                <input type="number" min="15000" max="1000000" step="5000" id="otromonto" class="selectborder0 w-50" oninput="this.value = this.value.replace(/\D/g, '');" disabled>
            </div>

        </div>
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-9 col-lg-8 color-bg-terminos-condiciones form-check m-4 p-4 ">
                <input class="form-check-input mx-2" type="checkbox" value="" id="aceptaterminosdonaciones">
                <label for="aceptaTerminos" class="label-terminos-condiciones ">Aceptado los <strong>Términos y Condiciones de Venta</strong>.</label>
                <br>
                <input class="form-check-input mx-2" type="checkbox" value="" id="donacionanonima">
                <label for="aceptaTerminos" class="label-terminos-condiciones ">Quiero que mi donación sea anónima. <i class="bi bi-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Información."></i></label>
            </div>
        </div>
    </div>

    <div class="row align-items-center justify-content-start py-4">
        <div class="col-sm-6 col-md-6 m-auto my-2 text-center">
            <h5>Medios de pago</h5>
        </div>
        
        <div class="col-12 m-auto my-2 text-center">

            <div class="col-sm-8 col-md-6 m-auto mt-4 p-4 form-check sombra">
                <label for="webpay">
                    <img src='img/webpay-plus.png' alt='' class="img-tipo-pago"/>
                    <input type="radio" name="medioPago" id="webpay" value="Webpay" disabled>
                </label>
            </div>
            
            <div class="col-sm-8 col-md-6 m-auto mt-4 p-4 form-check sombra">
                <label for="mercadopago">
                    <img src='img/mercado-pago.png' alt='' class="img-tipo-pago"/>
                    <input type="radio" name="medioPago" id="mercadopago" value="Mercado Pago" disabled>
                </label>
            </div>

            <div class="clearfix my-5"></div>
                <div class="row">
                    <div class="col-sm-12 col-md-6 offset-md-3 bg-dark color-txt-blanco my-1 text-uppercase py-2">
                        <span class="float-start px-2">Total a pagar</span><span class="float-end px-2">$ 450.000</span>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 offset-md-3 small">
                    <div class="row">
                        <div class="col-sm-12 col-md-8 text-start">
                        </div>
                        <div class="col-sm-12 col-md-4 p-0">
                            <button type="button" id="btnIrAlPago" class="btn btn-ancho btn-outline-dark float-end m-2" data-bs-toggle="modal" data-bs-target="#terminosCondiciones" disabled>Ir a pagar <i class="bi bi-chevron-right"></i></button>
                        </div>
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