<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Login - Ticketera Municipal de Santiago</title>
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
                <h1 class="color-txt-blanco titulo-funciones mt-5 text-uppercase">Iniciar sesión</h1>
            </div>
        </div>
    </div>
</div>
<!--FIN TITULO-->


<!--LOGIN-->
<div class="container mt-5 pb-2 color-border-sombra">
     <div class="row">
        <div class="col-12 p-2 text-center">
            <h4 class="text-uppercase mt-2">Iniciar sesión</h4>

            <div class="form-check form-check-inline m-3">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="login-email" value="email">
                <label class="form-check-label" for="login-email">Correo electrónico</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="login-rut" value="rut">
                <label class="form-check-label" for="login-rut">RUT</label>
            </div>

            <div class="mx-auto input-group m-3 w-50">
                <input type="text" name="" id="" class="form-control" placeholder="Correo electrónico">
            </div>
            <div class="mx-auto input-group m-3 w-50">
                <input type="password" name="" id="" class="form-control" placeholder="Contraseña">
            </div>
            <a href="#" class="link-dark small">¿Olvidaste tu contraseña?</a>
            <br>
            <button type="submit" class="btn btn-dark m-3 text-uppercase">Iniciar sesión</button>
            <br><a href="usuario-perfil.php">(perfil)</a>
        </div>

        <div class="col-12 p-2 text-center">
            <div class="col-6 mx-auto"><hr></div>
            <h5 class="text-uppercase">Cliente nuevo</h5>
            <p>Registrate para comprar entradas y/o abonos,<br> o para inscribirte en nuestras actividades gratuitas</p>
            <br>
            <a href="usuario-registro.php" class="btn btn-sm btn-dark m-3 text-uppercase">Registrarme</a>
        </div>
    
    </div>

</div>   
<!--FIN LOGIN-->


<!--RECUPERA CONTRASEÑA-->
<div class="container mt-5 pb-2 color-border-sombra">
     <div class="row">
        <div class="col-12 p-2 text-center">
            <h4 class="text-uppercase mt-2">Recuperar contraseña</h4>

            <div class="form-check form-check-inline m-3">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="login-email" value="email">
                <label class="form-check-label" for="login-email">Correo electrónico</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="login-rut" value="rut">
                <label class="form-check-label" for="login-rut">RUT</label>
            </div>

            <div class="mx-auto input-group m-3 w-50">
                <input type="text" name="" id="" class="form-control" placeholder="Correo electrónico">
            </div>

            <button type="submit" class="btn btn-dark m-3 text-uppercase" data-bs-toggle="modal" data-bs-target="#mensajerecuperacontrasena">Recuperar contraseña</button>
        </div>
    
    </div>

</div>   
<!--FIN RECUPERA CONTRASEÑA-->


<!--VENTANA EMERGENTE RECUPERA CONTRASEÑA-->
<div class="modal fade" id="mensajerecuperacontrasena" tabindex="-1" aria-labelledby="borrar butaca" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered my-2">
        <div class="modal-content rounded-0 p-2">
            <div class="modal-header border-0">
                <h6 class="text-uppercase modal-title w-100 text-center" id="agregar butaca">Recuperación de Contraseña</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-check-lg fs-1 text-success"></i>
                <p>Hemos enviado una contraseña provisoria a tu e-mail.</p>


                <i class="bi bi-x-lg fs-1 text-danger"></i>
                <p>El RUT o e-mail ingresado no está registrado en municipal.cl <br>Si el problema persiste, contáctanos a atencionclientes@municipal.cl</p>
            </div>
            <div class="modal-footer border-0 m-auto">
                <button type="button" class="btn btn-sm btn-outline-dark text-uppercase ms-4" data-bs-dismiss="modal">Aceptar</button>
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