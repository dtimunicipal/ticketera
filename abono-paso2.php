<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Abonos paso 2 - Ticketera Municipal de Santiago</title>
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
            <div class="m-auto"><div class="col m-auto step-circle step-activo">2</div><span class="txt-circle">SELECCIÓN DE ÁREA</span></div>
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
    <div class="row align-items-center color-border-opera-1 color-border-sombra" style="height:120px;">
        <div class="col p-2 text-center">
            <h6 class="text-uppercase color-txt-opera-2"> seleccionado la serie Ó2</h6>
            <p>Elige una ubicación</p>
        </div>
    </div>
</div>


<!--ESCRITORIO SALA-->
<div class="container text-center mt-3 pb-2 color-border-sombra d-none d-lg-block">
    <div class="row mx-3 pt-4">
        <hr>
            <h1>Paso 1</h1>
        <hr>

        <!--CENTRAL PASO 1-->
        <div class="col-sm-12 col-lg-12">
            <div class="row">
                <div class="col-lg-6 col-sm-6 text-start">
                    <button type="button" class="btn"><a href="abono-paso1.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
                </div>
                <div class="col-lg-6 col-sm-6 text-end">
                    <a href="#" role="button" class="btn btn-dark text-uppercase" data-bs-toggle="offcanvas" data-bs-target="#carrocompras">Carro de compras</a>
                </div>
            </div>
            
            <div class="row align-items-center mt-2">
                <div class="col-sm-6 col-10 col-lg-10 offset-md-1">
                    <p class="pb-4"><strong>Selecciona un bloque</strong> para elegir tus asientos. <br>Los asientos no se reservan hasta que no se añadan al carro de compra.</p>
                    <div class="row">
                        <div class="col-4">
                            <a href="#" role="button" class="btn btn-sm btn-outline btn-platea text-uppercase">Platea</a>
                            <p class="btn-span-precios">Desde $</p>
                        </div>
                        <div class="col-4">
                            <a href="#" role="button" class="btn btn-sm btn-outline btn-primer-piso  text-uppercase">Primer piso</a>
                            <p class="btn-span-precios">Desde $</p>
                        </div>
                        <div class="col-4">
                            <a href="#" role="button" class="btn btn-sm btn-outline btn-segundo-piso  text-uppercase">Segundo piso</a>
                            <p class="btn-span-precios">Desde $</p>
                        </div>
                        <div class="col-4">
                            <a href="#" role="button" class="btn btn-sm btn-outline btn-tercer-piso  text-uppercase">Tercer piso</a>
                            <p class="btn-span-precios">Desde $</p>
                        </div>
                        <div class="col-4">
                            <a href="#" role="button" class="btn btn-sm btn-outline btn-anfiteatro  text-uppercase">Anfiteatro</a>
                            <p class="btn-span-precios">Desde $</p>
                        </div>
                        <div class="col-4">
                            <a href="#" role="button" class="btn btn-sm btn-outline btn-galeria  text-uppercase">Galerías</a>
                            <p class="btn-span-precios">Desde $</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 align-items-center">
                            <a href="#" role="button" class="btn btn-outline btn-foso text-uppercase">Foso</a>
                            <p class="btn-span-precios">Desde $</p>
                        </div>
                    </div>
                    <div class="row">
                         <!--SALA-->
                        <div class="col-12 align-items-center border-top">
                            <img src="img/sala-principal/T25_ Mapa_Opera-Ballet-ConciertoV2.3.svg" usemap="#image-map">

                            <map name="image-map">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Anfiteatro 4to piso" title="Anfiteatro 4to piso" href="Anfiteatro" coords="265,71,323,69,326,49,335,38,488,38,499,48,502,69,557,71,568,81,567,93,556,102,268,102,259,96,256,82" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Galería 4to piso" title="Galería 4to piso" href="Galería" coords="70,144,180,85,194,88,201,102,199,114,86,173,71,170,64,160" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Galería 4to piso" title="Galería 4to piso" href="Galería" coords="646,87,760,145,762,159,757,169,744,173,632,115,626,104,635,88" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Tercer piso" title="Tercer piso" href="Tercer piso" coords="92,210,97,197,212,135,239,129,265,126,560,126,598,132,629,144,722,195,731,207,730,245,602,163,577,154,525,147,320,147,274,148,241,156,218,168,95,246" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Segundo piso" title="Segundo piso" href="Segundo piso" coords="94,311,98,299,232,194,264,182,307,175,533,177,566,181,594,194,728,299,733,311,734,348,586,219,563,208,518,199,328,198,277,204,242,216,94,349" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Primer piso" title="Primer piso" href="Primer piso" coords="93,439,98,427,263,248,279,240,308,232,379,232,383,240,383,249,377,251,325,249,296,256,272,269,254,291,94,481" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Primer piso" title="Primer piso" href="Primer piso" coords="446,233,524,234,548,240,565,252,730,433,732,480,560,276,534,257,505,252,447,250,442,243" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Platea" title="Platea" href="Platea" coords="232,375,287,300,312,284,345,276,389,271,399,281,391,379,385,388,240,387,230,385" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Platea" title="Platea" href="Platea" coords="435,275,467,274,491,277,520,286,537,296,601,379,594,386,444,388,436,382,429,283" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Platea" title="Platea" href="Platea" coords="209,406,384,406,390,416,385,486,378,493,156,493,151,483" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Platea" title="Platea" href="Platea" coords="439,414,447,406,616,408,624,410,677,482,671,492,450,493,443,486" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Foso" title="Foso" href="Foso" coords="259,528,363,531,367,540,360,545,260,543,255,538" shape="poly">
                                <area data-bs-toggle="modal" data-bs-target="#agregaButaca" alt="Foso" title="Foso" href="Foso" coords="465,530,571,531,575,539,566,546,467,544,461,538" shape="poly">
                            </map>
                        </div>
                        <!--FIN SALA-->
                    </div>
                </div>
            </div>

        </div>
        <!--FIN PASO 1-->

        <!--CENTRAL PASO 2-->
        <div class="col-12 align-items-center">
            <hr>
            <h1>Paso 2</h1>
            <hr>
            <div class="row">
                <div class="col-lg-6 col-sm-6 text-start">
                    <button type="button" class="btn"><a href="abono-paso1.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
                </div>
                <div class="col-lg-6 col-sm-6 text-end">
                    <a href="#" role="button" class="btn btn-dark text-uppercase" data-bs-toggle="offcanvas" data-bs-target="#carrocompras">Carro de compras</a>
                </div>
            </div>
            <div class="row align-items-center mt-2">
                <div class="col-sm-6 col-10 col-lg-10 offset-md-1">
                    <p class="pb-4"><strong>Selecciona tu butaca</strong> en el siguiente mapa de ubicación.</p>
                     <img src="img/sala-principal/Sala-Principal-platea.svg" style="width: 20%;">
                     <hr width="50%" class="mx-auto">
                </div>
                <div class="col-sm-6 col-10 col-lg-10 offset-md-1">
                    <div class="col-12" style="width: 800px; height:400px">
                         <img src="">
                    </div>
                    <p>
                        <span class="fs-6 text fw-bold">Simbología de butacas</span><br>
                        <span class="fs-6 text">&#9711;</span> Vista completa
                        <span class="fs-6 text">&#9681;</span> Vista parcial
                        <span class="fs-4 text">&#9684;</span> Sin visión
                    </p>
                </div>
            </div>
        </div>
        <!--FIN PASO 2-->
    </div>
</div>
<!--FIN ESCRITORIO-->

<!--VENTANA EMERGENTE AGREGA BUTACA-->
<div class="modal fade" id="agregaButaca" tabindex="-1" aria-labelledby="agregar butaca" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered my-2">
        <div class="modal-content rounded-0 p-2">
        <div class="modal-header border-0">
            <h6 class="text-uppercase modal-title w-100 text-center" id="agregar butaca">Confirmación de butaca</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center">
            <img src="img/sala-principal/palco20-piso1-5.jpg" class="rounded-0 mx-auto d-block w-100" alt="Vista previa"><br>
            <p>Has seleccionado la butaca:<br><strong>p-19 piso 1</strong></p>
            <h5 class="bg-light">$ 35.000</h5>
            <p>¿Tienes un descuento o código promocional?</p>
            <select class="form-select mb-3 selectborder0 mx-auto w-75" id="descuento">
                <option selected="">Selecciona un descuento</option>
                <option value="1">Descuento mes de septiembre (x)</option>
                <option value="2">Descuento abonado</option>
                <option value="3">Tengo un código promocional</option>
            </select>
            <p>30% de descuento en menores de 12 años.</p>
            <p>Este descuento se aplicará en tu carro de compra y al momento de realizar tu compra.</p>
        </div>
        <div class="modal-footer border-0 m-auto">
            <button type="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase me-4" data-bs-dismiss="modal">Cerrar</button>
            <button type="button" class="btn btn-ancho btn-sm btn-dark text-uppercase ms-4">Agregar</button>
        </div>
        </div>
    </div>
</div>

<!--VENTANA EMERGENTE ELIMINA BUTACA-->
<div class="modal fade" id="borrarButaca" tabindex="-1" aria-labelledby="borrar butaca" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered my-2">
        <div class="modal-content rounded-0 p-2">
            <div class="modal-header border-0">
                <h6 class="text-uppercase modal-title w-100 text-center" id="agregar butaca">Eliminar butaca</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5>¿Estás seguro(a) de eliminar esta butaca?</h5>
            </div>
            <div class="modal-footer border-0 m-auto">
                <button type="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase me-4" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-ancho btn-sm btn-outline-dark text-uppercase ms-4">Eliminar</button>
            </div>
        </div>
    </div>
</div>


<!--CARRO COMPRAS-->
<div class="offcanvas offcanvas-end" tabindex="-1" id="carrocompras" aria-labelledby="offcanvasRightLabel">
    <div class="row ms-0">
        <div class="col ps-3 py-2 text-center color-txt-blanco color-bg-tiempo-carro-compras">
        <span class="text-uppercase">Tienes X productos activos</span><br>
        <span><i class="bi bi-clock"></i> 04:45 minutos para finalizar tu compra</span><br>
        </div>
    </div>
    <div class="offcanvas-header">
        <h6 class="offcanvas-title text-uppercase text-center" id="offcanvasRightLabel">Carro de compras</h6>        
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    
    <div class="offcanvas-body ps-2 small">
        
        <!--ITEM CARRO-->
        <div class="col border-1 m-2 color-border-sombra p-2">  
            <div class="bg-grey py-2 ps-3">
                <h6 class="text-uppercase">Madama Butterfly</h6>
                Platea p-19 piso 1 <br>Jueves 3 julio 18:00 hrs. <br>Sala Principal
            </div>
            <div class="row m-0 mt-2 mb-2 color-bg-carro-compra-valor color-txt-negro">
                <div class="col-lg-6 col-sm-6">
                    <span style="padding-left:4px">Valor:</span>
                </div>
                <div class="col-lg-6 col-sm-6 text-end">
                    <span>$175.000</span>
                </div>
            </div>
            <a href="#" role="button" class="btn btn-sm link-danger" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i> Eliminar</a>
        </div>

        <div class="col border-1 m-2 color-border-sombra p-2">  
            <div class="bg-grey py-2 ps-3">
                <h6 class="text-uppercase">Madama Butterfly</h6>
                Platea p-19 piso 1 <br>Jueves 3 julio 18:00 hrs. <br>Sala Principal
            </div>
            <div class="row m-0 mt-2 mb-2 color-bg-carro-compra-valor color-txt-negro">
                <div class="col-lg-6 col-sm-6">
                    <span style="padding-left:4px">Valor:</span>
                </div>
                <div class="col-lg-6 col-sm-6 text-end">
                    <span>$175.000</span>
                </div>
            </div>
            <a href="#" role="button" class="btn btn-sm link-danger" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i> Eliminar</a>
        </div>

        <div class="col border-1 m-2 color-border-sombra p-2">  
            <div class="bg-grey py-2 ps-3">
                <h6 class="text-uppercase">Madama Butterfly</h6>
                Platea p-19 piso 1 <br>Jueves 3 julio 18:00 hrs. <br>Sala Principal
            </div>
            <div class="row m-0 mt-2 mb-2 color-bg-carro-compra-valor color-txt-negro">
                <div class="col-lg-6 col-sm-6">
                    <span style="padding-left:4px">Valor:</span>
                </div>
                <div class="col-lg-6 col-sm-6 text-end">
                    <span>$175.000</span>
                </div>
            </div>
            <a href="#" role="button" class="btn btn-sm link-danger" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i> Eliminar</a>
        </div>

        <div class="col border-1 m-2 color-border-sombra p-2">  
            <div class="bg-grey py-2 ps-3">
                <h6 class="text-uppercase">Madama Butterfly</h6>
                Platea p-19 piso 1 <br>Jueves 3 julio 18:00 hrs. <br>Sala Principal
            </div>
            <div class="row m-0 mt-2 mb-2 color-bg-carro-compra-valor color-txt-negro">
                <div class="col-lg-6 col-sm-6">
                    <span style="padding-left:4px">Valor:</span>
                </div>
                <div class="col-lg-6 col-sm-6 text-end">
                    <span>$175.000</span>
                </div>
            </div>
            <a href="#" role="button" class="btn btn-sm link-danger" data-bs-toggle="modal" data-bs-target="#borrarButaca"><i class="bi bi-trash3 warning"></i> Eliminar</a>
        </div>

        <!--FIN ITEM CARRO -->
    </div>

    <!--DETALLE CARRO-->
    <div class="sticky-div position-sticky bottom-0 m-2 p-3">
        <div class="col border-bottom pb-2">
            <span>Número de entradas: 6</span>  
            <div class="row color-txt-negro">
                <div class="col-lg-6 col-sm-6 text-start">
                    <span>Descuentos:</span>
                </div>
                <div class="col-lg-6 col-sm-6 text-end pe-3">
                    <span>$20.000</span>
                </div>
            </div>
            <div class="row color-txt-negro">
                <div class="col-lg-6 col-sm-6 text-start">
                    <span><strong>Subtotal:</strong></span>
                </div>
                <div class="col-lg-6 col-sm-6 text-end pe-3">
                    <span><strong>$350.000</strong></span>
                </div>
            </div>
        </div>
        <div class="col pt-3">  
            <div class="row">
                <div class="col-12 d-inline text-center">
                    <span class="pe-3"><a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase">Vaciar Carro <i class="bi bi-chevron-right"></i></a></span>
                    <span class="ps-3"><a href="espectaculo-funcion-evento-resumen.php" role="button" class="btn btn-sm btn-outline-dark text-uppercase">Ir a pagar <i class="bi bi-chevron-right"></i></a></span>
                </div>
            </div>
        </div>
    </div>
    <!--FIN DETALLE CARRO-->

</div>

<!--FIN CARRO COMPRAS-->



<!-- FOOTER -->
<?php include('footer.php');?>
<!-- FIN FOOTER -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>    

</body>
</html>