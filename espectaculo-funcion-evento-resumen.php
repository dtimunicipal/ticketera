<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Carro compras - Ticketera Municipal de Santiago</title>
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
            <div class="m-auto"><div class="col-4 m-auto step-circle">3</div><span class="txt-circle">COMPRA EXITOSA/ERROR</span></div>
        </div>
    </div>
</div>
<!--FIN TITULO-->

<div class="container mt-5">
    <div class="row align-items-center color-border-opera-1 color-border-sombra text-center pt-4" style="height:120px;">
        <h5 class="text-uppercase">Resumen de tu compra</h5>
        <p>Has seleccionado los siguientes productos</p>
    </div>
</div>


<div class="container my-3 pb-2 color-border-sombra">
    <div class="row m-3 pt-4">
        <div class="row mb-2">
            <div class="col-12 text-start">
                <a href="espectaculo-funcion-evento.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a>
            </div>
        </div>

        <div class="container px-md-5">
            <!-- <table class="table w-75 m-auto mb-5 table-borderless">
                <tbody>
                    <tr>
                        <td class="align-middle w-25 p-0" rowspan="4"><img src="img/sala-principal/palco20-piso1-5.jpg" style="width: 240px; height:240px" class="m-0 p-0" alt="butaca"></td>
                        <td class="ps-3">
                            <span class="text-uppercase small">Espectáculos</span>
                            <h6 class="text-uppercase">Noche británica the dreams + bodies of division</h6>
                            <hr class="hr-resumen-compras">
                            <span class="span-texto-small">miércoles 30 de abril del 2025<br>18:00 hrs.</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-3 bg-dark color-txt-blanco">Platea p-19 piso 1 sala Principal 
                            <a href="#" role="button" class="btn btn-sm btn-danger float-end" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-3 color-bg-carro-compra-descuento small">Descuento <span class="float-end">$ 25.000</span></td>
                    </tr>
                    <tr>
                        <td class="ps-3 color-bg-carro-compra-valor small">Valor: <span class="float-end">$ 175.000</span></td>
                    </tr>
                </tbody>
            </table> -->
            
            <div class="container">

                <!--ITEMS CARRO-->
                <div class="row mb-5">
                    <div class="offset-lg-2 col-lg-2 col-sm-2 d-none d-lg-block">
                        <img src="img/sala-principal/palco20-piso1-5.jpg" style="width: 180px; height:180px" class="m-0 p-0 float-end" alt="butaca">
                    </div>
                        <div class="col-sm-12 col-lg-6 my-auto">
                            <span class="text-uppercase small">Espectáculos</span>
                            <h6 class="text-uppercase">Noche británica the dreams + bodies of division</h6>
                            <hr class="hr-resumen-compras color-bg-opera-2">
                            <div class="mb-2"><span class="span-texto-small">miércoles 30 de abril del 2025, 18:00 hrs.</span></div>
                            <div class="row pe-lg-5">
                                <div class="col-12 bg-dark color-txt-blanco py-1">
                                    Platea p-19 piso 1 sala Principal
                                    <a href="#" role="button" class="btn btn-sm btn-danger float-end" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i></a>
                                </div>
                                <div class="col-12 color-bg-carro-compra-descuento mt-1">
                                   Descuento<span class="float-end">$ 25.000</span>
                                </div>
                                <div class="col-12 color-bg-carro-compra-valor mt-1">
                                    Valor: <span class="float-end">$ 175.000</span>
                                </div>
                            </div>
                        </div>
                </div>

                <div class="row mb-5">
                    <div class="offset-lg-2 col-lg-2 col-sm-2 d-none d-lg-block">
                        <img src="img/sala-principal/palco20-piso1-5.jpg" style="width: 180px; height:180px" class="m-0 p-0 float-end" alt="butaca">
                    </div>
                        <div class="col-sm-12 col-lg-6 my-auto">
                            <span class="text-uppercase small">Espectáculos</span>
                            <h6 class="text-uppercase">Noche británica the dreams + bodies of division</h6>
                            <hr class="hr-resumen-compras color-bg-ballet-2">
                            <div class="mb-2"><span class="span-texto-small">miércoles 30 de abril del 2025, 18:00 hrs.</span></div>
                            
                            <div class="row pe-lg-5">
                                <div class="col-12 bg-dark color-txt-blanco py-1">
                                    Platea p-19 piso 1 sala Principal
                                    <a href="#" role="button" class="btn btn-sm btn-danger float-end" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i></a>
                                </div>
                                <div class="col-12 color-bg-carro-compra-descuento mt-1">
                                    Descuento <span class="float-end">$ 25.000</span>
                                </div>
                                <div class="col-12 color-bg-carro-compra-valor mt-1">
                                    Valor: <span class="float-end">$ 175.000</span>
                                </div>
                            </div>
                        </div>
                </div>

                <div class="row mb-5">
                    <div class="offset-lg-2 col-lg-2 col-sm-2 d-none d-lg-block">
                        <img src="img/sala-principal/palco20-piso1-5.jpg" style="width: 180px; height:180px" class="m-0 p-0 float-end" alt="butaca">
                    </div>
                        <div class="col-sm-12 col-lg-6 my-auto">
                            <span class="text-uppercase small">Espectáculos</span>
                            <h6 class="text-uppercase">Noche británica the dreams + bodies of division</h6>
                            <hr class="hr-resumen-compras color-bg-concierto-2">
                            <div class="mb-2"><span class="span-texto-small">miércoles 30 de abril del 2025, 18:00 hrs.</span></div>
                            
                            <div class="row pe-lg-5">
                                <div class="col-12 bg-dark color-txt-blanco py-1">
                                    Platea p-19 piso 1 sala Principal
                                    <a href="#" role="button" class="btn btn-sm btn-danger float-end" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i></a>
                                </div>
                                <div class="col-12 color-bg-carro-compra-descuento mt-1">
                                    Descuento <span class="float-end">$ 25.000</span>
                                </div>
                                <div class="col-12 color-bg-carro-compra-valor mt-1">
                                    Valor: <span class="float-end">$ 175.000</span>
                                </div>
                            </div>
                        </div>
                </div>

                <div class="row mb-5">
                    <div class="offset-lg-2 col-lg-2 col-sm-2 d-none d-lg-block">
                        <img src="img/sala-principal/palco20-piso1-5.jpg" style="width: 180px; height:180px" class="m-0 p-0 float-end" alt="butaca">
                    </div>
                        <div class="col-sm-12 col-lg-6 my-auto">
                            <span class="text-uppercase small">Visitas guiadas</span>
                            <h6 class="text-uppercase">Visita guiada nocturna: noche de misterios</h6>
                            <hr class="hr-resumen-compras color-bg-teatro-1">
                            <div class="mb-4"></div>
                            <div class="row pe-lg-5">
                                <div class="col-12 bg-dark color-txt-blanco pb-1 pt-2">
                                    jueves 2 de abril del 2025, 18:00 hrs.
                                    <input class="ms-5" type="number" value="1" min="0" max="30" step="1"/>
                                    <a href="#" role="button" class="btn btn-sm btn-danger float-end" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i></a>
                                </div>
                                <div class="col-12 color-bg-carro-compra-descuento mt-1">
                                    Descuento <span class="float-end">$ 5.000</span>
                                </div>
                                <div class="col-12 color-bg-carro-compra-valor mt-1">
                                    Valor: <span class="float-end">$ 75.000</span>
                                </div>
                            </div>
                        </div>
                </div>
                <!--FIN ITEMS CARRO -->
                
            </div>
              
        </div>
    </div>
</div>
<!--CODIGO PROMOCIONAL-->
<div class="container color-border-sombra mb-2">
    <div class="row align-items-center justify-content-start py-3">
        <div class="col-sm-6 col-md-6 m-auto my-2 text-center">
            <h6 class="text-uppercase">Código promocional</h6>
            <p>Para validar el descuento ingresa el código promocional.</p>
            <div class="input-group w-75 m-auto">
                <input type="text" class="form-control rounded-0" placeholder="Ingresa tu código" aria-label="Recipient’s username" aria-describedby="button-addon2">
                <button class="btn btn-outline-dark" type="button" id="button-addon2">Aplicar</button>
            </div>
            <span class="text-success small"><i class="bi bi-check2"></i> Su código ha sido validado correctamente.</span>
            <br>
            <span class="text-danger small"><i class="bi bi-x"></i> Ingresa nuevamente el código.</span>
        </div>
    </div>
</div>

<div class="container color-border-sombra">
    <div class="row align-items-center justify-content-start py-2">
        <div class="col-sm-6 col-md-6 m-auto my-2 text-center">
            <h6 class="text-uppercase">Gift Card</h6>
            <p>Para validar el descuento ingresa el código de tu tarjeta.</p>
            <div class="input-group w-75 m-auto">
                <input type="text" class="form-control rounded-0" placeholder="Ingresa tu código" aria-label="Recipient’s username" aria-describedby="button-addon2">
                <button class="btn btn-outline-dark" type="button" id="button-addon2">Aplicar</button>
            </div>
            <span class="text-success small"><i class="bi bi-check2"></i> La giftcard ingresada tiene un saldo disponible de $30.000 y ha sido ingresada con éxito.</span>
            <br>
            <span class="text-danger small"><i class="bi bi-x"></i> Ingresa nuevamente el código.</span>
        </div>
    </div>
</div>

<!--MEDIOS DE PAGO-->

<div class="container mt-3 pb-2 color-border-sombra">
    <div class="row align-items-center justify-content-start py-3">
        <div class="col-sm-6 col-md-6 m-auto my-2 text-center">
            <h5>Medios de pago</h5>
        </div>
        
        <div class="col-12 m-auto my-2 text-center">
            <div class="col-sm-8 col-md-6 m-auto mt-4 p-4 form-check sombra">
                <label for="mercadopago">
                    <img src='img/mercado-pago.png' alt='' class="img-tipo-pago"/>
                    <input type="radio" name="medioPago" id="mercadopago" value="Mercado Pago">
                </label>
            </div>

            <div class="col-sm-8 col-md-6 m-auto mt-4 p-4 form-check sombra">
                <label for="webpay">
                    <img src='img/webpay-plus.png' alt='' class="img-tipo-pago"/>
                    <input type="radio" name="medioPago" id="webpay" value="Webpay">
                </label>
            </div>

            <div class="col-sm-8 col-md-6 m-auto mt-4 p-4 form-check sombra">
                <label for="otro">
                    <img src='img/webpay-plus.png' alt='' class="img-tipo-pago"/>
                    <input type="radio" name="medioPago" id="otro" value="Otro">
                </label>
            </div>
            <div class="clearfix my-5"></div>


            <div class="row">
                <div class="col-sm-12 col-md-6 offset-md-3 color-bg-carro-compra-descuento my-1 text-uppercase py-2">
                    <span class="float-start px-2">Código promocional</span><span class="float-end px-2">- $ 30.000</span>
                </div>
                <div class="col-sm-12 col-md-6 offset-md-3 color-bg-carro-compra-descuento my-1 text-uppercase py-2">
                     <span class="float-start px-2">Gift Card</span><span class="float-end px-2">- $ 30.000</span>
                </div>
                <div class="col-sm-12 col-md-6 offset-md-3 color-bg-carro-compra-descuento my-1 text-uppercase py-2">
                    <span class="float-start px-2">Descuento <i class="bi bi-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Si compraste con algún descuento etario, recuerda que se solicitará cédula de identidad al momento de ingresar al Teatro para acreditar edad."></i></span><span class="float-end px-2">- $ 75.000</span>
                </div>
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




<!--VENTANA EMERGENTE ELIMINA BUTACA-->
<div class="modal fade" id="borrarButaca" tabindex="-1" aria-labelledby="borrar butaca" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered my-2">
        <div class="modal-content rounded-0 p-2">
            <div class="modal-header border-0">
                <h6 class="text-uppercase modal-title w-100 text-center" id="agregar butaca">Eliminar ítem</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <h5>¿Estás seguro(a) de eliminar este?</h5>
            </div>
            <div class="modal-footer border-0 m-auto">
                <button type="button" class="btn btn-sm btn-outline-dark text-uppercase me-4" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-sm btn-outline-dark text-uppercase ms-4">Eliminar</button>
            </div>
        </div>
    </div>
</div>


<!--VENTANA EMERGENTE CONFIRMA COMPRA TERMINOS Y CONDICIONES-->
<div class="modal fade" id="terminosCondiciones" tabindex="-1" aria-labelledby="Términos y condiciones" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-0 p-4">
            <div class="modal-header border-0">
                <h6 class="text-uppercase modal-title w-100 text-center" id="terminosCondiciones">Confirmación de compra</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Antes de finalizar su compra, le pedimos que lea y acepte nuestros <strong>Términos y Condiciones de Venta.</strong></p>
                <p>Al hacer clic en <i>aceptar y finalizar compra</i>, declara que:</p>
                <ul class="mb-4">
                    <li class="mb-2">Ha leído, entendido y aceptado los <strong>Términos y Condiciones de Venta</strong>, disponibles en el siguiente enlace: <a href="http://municipal.cl/municipal/terminos-y-condiciones" target="_blank">Términos y Condiciones.</a></li>
                    <li class="mb-2">Está al tanto de la ubicación y visibilidad de la(s) butaca(s) seleccionada(s), incluyendo aquellas que puedan tener visibilidad parcial o nula.</li>
                    <li class="mb-2">Es el titular de la compra y está consciente de los detalles de su compra.</li>
                </ul>

                <div class="row mt-4 pt-3 text-center border-top">
                    <h6 class="text-uppercase pb-3">Recomendaciones</h6>
                    <div class="col-4 small"><img src="img/programa-tu-visita.png" style="max-width: 40%"><br>Programa tu visita con anticipación</div>
                    <div class="col-4 small"><img src="img/descarga-tus-ticket.png" style="max-width: 40%"><br>Descarga tu(s) ticket(s)</div>
                    <div class="col-4 small"><img src="img/identifica-tu-puerta.png" style="max-width: 40%"><br>Identifica tu puerta de acceso</div>
                </div>
                <div class="color-bg-terminos-condiciones m-2 p-2">
                    <input class="form-check-input input-checkbox-terminos-condiciones" type="checkbox" value="" id="aceptaTerminos">
                    <label for="aceptaTerminos" class="label-terminos-condiciones small">He leído y aceptado los <strong>Términos y Condiciones de Venta</strong>, y confirmo que conozco/acepto la visibilidad de ubicación de la(s) butaca(s) seleccionada(s).</label>
                </div>
            </div>
            <div class="modal-footer border-0 m-auto">
                <button type="button" class="btn btn-sm btn-outline-dark text-uppercase" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btnFinalizaCompra" class="btn btn-sm btn-outline-dark text-uppercase" onclick="location.href='espectaculo-funcion-evento-finaliza.php'" disabled>Finalizar compra <i class="bi bi-chevron-right"></i></button>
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