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
            <button type="button" class="btn"><a href="index.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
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

<div class="container mx-auto">

    <div class="row justify-content-center">
        <div class="col-12 col-sm-6 gx-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos card.img-cover" >
                    <div class="position-absolute bottom-0  ps-4">
                        <h4 class="text-uppercase fw-bold">Donación personal</h4>
                        <hr class="w-50" style="border:0.15em solid #000; opacity:1">
                        <p>Para que más personas y futuras generaciones puedan seguir disfrutando las artes escénicas y el patrimonio vivo del Municipal de Santiago.<br>&nbsp;</p>
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-4">
                    <a href="donaciones-personal.php" role="button" class="btn btn-ancho btn-sm btn-dark text-uppercase">Hacer mi aporte <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 gx-4">
            <div class="card border-0 sombra mt-2">
                <div class="card-header-abonos card_abonos card.img-cover" >
                    <div class="position-absolute bottom-0  ps-4">
                        <h4 class="text-uppercase fw-bold">Donar como empresa</h4>
                        <hr class="w-50" style="border:0.15em solid #000; opacity:1">
                        <p>Empresas comprometidas con el arte y la cultura pueden contribuir con la misión del Municipal. Completa tus datos y nos contactaremos para coordinar la donación.</p>
                    </div>
                </div>
                <div class="card-footer border-0 my-2 ps-4">
                    <a href="#" role="button" class="btn btn-ancho btn-sm btn-dark text-uppercase" data-bs-toggle="modal" data-bs-target="#contactoempresa">Quiero que me contacten <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 my-4">
            <img src="img/juntos_mas_municipal.png" class="col-12">
        </div>
    </div>

</div>



<!--VENTANA EMERGENTE CONTACTO EMPRESA-->
<div class="modal fade" id="contactoempresa" tabindex="-1" aria-labelledby="agregar butaca" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered my-2">
        <div class="modal-content rounded-0 p-2">
        <div class="modal-header border-0">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center">
            <h6 class="text-uppercase modal-title w-100 text-center" id="agregar butaca">Ingresa tus datos para donar como empresa</h6><br>
            <p>También puedes escribirnos a <a href="mailto:donaciones@municipal.cl?Subject=Quiero%20donar%20como%20empresa">donaciones@municipal.cl</a> y nos contactaremos contigo a la brevedad.</p>
            <div class="row">
                <div class="col-sm-12 col-md-6 g-4">
                    <label for="rut" class="form-label">RUT</label>
                    <input type="text" class="form-control" id="rut" placeholder="70222333-K">
                </div>
                <div class="col-sm-12 col-md-6 g-4">
                    <label for="nombreempresa" class="form-label">Nombre de la Empresa</label>
                    <input type="text" class="form-control" id="nombreempresa" placeholder="Nombre de la empresa">
                </div>
                <div class="col-sm-12 col-md-6 g-4">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" placeholder="Nombre">
                </div>
                <div class="col-sm-12 col-md-6 g-4">
                    <label for="apellidos" class="form-label">Apellidos</label>
                    <input type="text" class="form-control" id="apellidos" placeholder="Apellidos">
                </div>
                <div class="col-sm-12 col-md-6 g-4">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="text" class="form-control" id="correo" placeholder="mi@correo.com">
                </div>
                <div class="col-sm-12 col-md-6 g-4">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" placeholder="+56912341234">
                </div>
            </div>
        </div>
        <div class="modal-footer border-0 m-auto">
            <button type="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase me-4" data-bs-dismiss="modal">Cerrar</button>
            <button type="button" class="btn btn-ancho btn-sm btn-dark text-uppercase ms-4">Enviar</button>
        </div>
        <div class="col-12 mx-auto text-center my-5">
            <i class="bi bi-check2-circle fs-1 text-success"></i>
            <h6>¡Muchas gracias!</h6>
            <p>Hemos recepcionado tus datos. En los próximos días nos contactaremos contigo.</p>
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