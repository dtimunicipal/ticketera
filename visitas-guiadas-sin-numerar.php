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
    <div class="row m-auto w-50 d-none d-lg-block overlay-div position-relative">
        <div class="step-container d-flex justify-content-between ">
            <!-- <div class="m-auto"><div class="col-4 m-auto step-circle">1</div><span class="txt-circle">SELECCIÓN DE ÁREA</span></div> -->
            <div class="m-auto"><div class="col-4 m-auto step-circle step-activo">1</div><span class="txt-circle">SELECCIÓN</span></div>
            <div class="m-auto"><div class="col-4 m-auto step-circle">2</div><span class="txt-circle">RESUMEN DE LA COMPRA</span></div>
            <div class="m-auto"><div class="col-4 m-auto step-circle">3</div><span class="txt-circle">COMPRA EXITOSA</span></div>
        </div>
    </div>
</div>
<!--FIN TITULO-->


<!--ESCRITORIO SALA-->
<div class="container text-center mt-5 pb-2 color-border-sombra d-none d-lg-block">
    <div class="row mx-1 pt-4">
        <!--IZQUIERDA FUNCIONES-->
        <div class="col-lg-2 col-sm-2 overflow-auto border-end" style="min-height:500px; max-height:1150px">

            <div class="sticky-div position-sticky top-0 m-0 color-bg-blanco py-2">
                <div class="col">
                    <h6 class="mb-3 text-start text-uppercase">Fechas Disponibles</h6>
                </div>
            </div>
                <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span style="font-size:0.8em"> 3 de julio 18:00 hrs.</span><br>
                    <!-- <span class="text-uppercase estado-ultimas-entradas fw-bold">Últimas entradas</span><br> -->
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>

                <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span style="font-size:0.8em"> 6 de julio 11:00 hrs.</span><br>
                    <!-- <span class="text-uppercase estado-ultimas-entradas fw-bold">Últimas entradas</span><br> -->
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>
        </div>
        
        <!--CENTRAL-->
        <div class="col-sm-10 col-lg-10">
            <div class="row">
                <div class="col-lg-6 col-sm-6 text-start">
                    <button type="button" class="btn"><a href="visitas-guiadas-fechas.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
                </div>
                <div class="col-lg-6 col-sm-6 text-end">
                    <a href="#" role="button" class="btn btn-dark text-uppercase" data-bs-toggle="offcanvas" data-bs-target="#carrocompras">Carro de compras</a>
                </div>
            </div>
            
            <div class="row align-items-center mt-2">
                <div class="col-sm-6 col-10 col-lg-10 offset-md-1">
                    <h5 class="pb-4 text-uppercase color-txt-familiar-2">Grandes historias del Municipal</h5>
                    <p>Un recorrido por los principales salones de este Monumento Nacional, que repasa los hitos más significativos de su trayectoria cultural y sociopolítica, entre otros personajes históricos, símbolos y anécdotas que revelan sus detalles arquitectónicos y vestigios. Acompañado por un guía, podrás conocer cada mes un contenido diferente, con el fin de recordar las principales efemérides del Teatro Municipal de Santiago.</p>
                    <div class="table-responsive mb-1 w-75 mx-auto">
                        <table class="table text-start small">
                            <tbody>
                                <tr>
                                    <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Día y horario</td>
                                    <td class="align-middle w-25">3 de julio 18:00 hrs</td>
                                </tr>
                                <tr>
                                    <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Incluye</td>
                                    <td class="align-middle w-25">Guía / Salones principales</td>
                                </tr>
                                <tr>
                                    <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Idioma</td>
                                    <td class="align-middle w-25">Español</td>
                                </tr>
                                <tr>
                                    <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Tipo público</td>
                                    <td class="align-middle w-25">Todo espectador +7</td>
                                </tr>
                                <tr>
                                    <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Duración</td>
                                    <td class="align-middle w-25">50 minutos</td>
                                </tr>
                                <tr>
                                    <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Cupos disponibles</td>
                                    <td class="align-middle w-25">40 por visita</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row mb-4 ">
                        <div class="col-12">
                            <div class="p-1">Colabora</div>
                        </div>
                        <div class="col g-4">
                            <div class="p-3 color-bg-familiar-1"> imagen </div>
                        </div>
                        <div class="col g-4">
                            <div class="p-3 color-bg-familiar-2"> imagen </div>
                        </div>
                        <div class="col g-4">
                            <div class="p-3 color-bg-familiar-3"> imagen </div>
                        </div>
                        <a href="#" class="mt-4"><img src="img/T25_Home_foto-Gift_cards.jpg" class="img-fluid mx-auto d-block" alt="..."></a> 
                    </div>
                    <div class="row border-top p-4">
                        <div class="col-12 my-2">
                            Has seleccionado la fecha del <span class="fw-semibold fst-italic">jueves 3 de julio de 2025 18:00 horas.</span>
                        </div>
                        <div class="col-4 my-2">
                            <label for="precio">Precio</label>
                            <select class="form-select mb-3 selectborder0 mx-auto" id="precio">
                                <option selected="">Selecciona</option>
                                <option value="1">$ 8.000</option>
                                <option value="2">$ 12.000</option>
                                <option value="3">$ 25.000</option>
                            </select>
                        </div>
                        <div class="col-4 my-2">
                            
                            <div class="mb-3 mx-auto">
                                <label for="customQuantityInput" class="form-label">Entradas</label>
                                <div class="input-group w-75 mx-auto">
                                    <button class="btn btn-outline-secondary" type="button" id="decrementButton">-</button>
                                    <input type="number" class="form-control  text-center" id="customQuantityInput" min="0" max="10" value="0">
                                    <button class="btn btn-outline-secondary" type="button" id="incrementButton">+</button>
                                </div>
                                <script>
                                    /*AJUSTA CANTIDAD DE ENTRADAS EN ENTRADAS SIN NUMERAR */
                                    const input = document.getElementById('customQuantityInput');
                                    const decrementButton = document.getElementById('decrementButton');
                                    const incrementButton = document.getElementById('incrementButton');

                                    decrementButton.addEventListener('click', () => {
                                        let currentValue = parseInt(input.value);
                                        if (currentValue > parseInt(input.min)) {
                                            input.value = currentValue - 1;
                                        }
                                    });

                                    incrementButton.addEventListener('click', () => {
                                        let currentValue = parseInt(input.value);
                                        if (currentValue < parseInt(input.max)) {
                                            input.value = currentValue + 1;
                                        }
                                    });    
                                </script>
                            </div>
                        
                        </div>

                        <div class="col-4 m-auto text-end mb-4">
                            <button type="button" class="btn btn-ancho btn-outline-dark text-uppercase" data-bs-toggle="modal" data-bs-target="#agregaButaca">Agregar al carro</button>
                        </div>
                        <div class="col-12 mx-auto my-3 text-end">
                            <a href="espectaculo-funcion-evento.php" role="button" class="btn btn-ancho btn-dark text-uppercase">Comprar <i class="bi bi-chevron-right"></i></a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>   
<!--FIN ESCRITORIO-->

<!--MOBILE-->
<div class="container text-center mt-5 pb-2 d-block d-lg-none">
    <div class="row">
        <div class="col-6 text-start">
            <button type="button" class="btn"><a href="visitas-guiadas-fechas.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
        </div>
        <div class="col-6 text-end">
            <a href="#" role="button" class="btn btn-dark text-uppercase" data-bs-toggle="offcanvas" data-bs-target="#carrocompras"><i class="bi bi-cart"></i> </a>
        </div>
    </div>

    <div class="col-12 mt-4">
        <h5 class="pb-4 text-uppercase color-txt-familiar-2">Grandes historias del Municipal</h5>
        <p>Un recorrido por los principales salones de este Monumento Nacional, que repasa los hitos más significativos de su trayectoria cultural y sociopolítica, entre otros personajes históricos, símbolos y anécdotas que revelan sus detalles arquitectónicos y vestigios. Acompañado por un guía, podrás conocer cada mes un contenido diferente, con el fin de recordar las principales efemérides del Teatro Municipal de Santiago.</p>
        <div class="table-responsive mb-1 mx-auto">
            <table class="table text-start small">
                <tbody>
                    <tr>
                        <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Día y horario</td>
                        <td class="align-middle w-25">3 de julio 18:00 hrs</td>
                    </tr>
                    <tr>
                        <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Incluye</td>
                        <td class="align-middle w-25">Guía / Salones principales</td>
                    </tr>
                    <tr>
                        <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Idioma</td>
                        <td class="align-middle w-25">Español</td>
                    </tr>
                    <tr>
                        <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Tipo público</td>
                        <td class="align-middle w-25">Todo espectador +7</td>
                    </tr>
                    <tr>
                        <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Duración</td>
                        <td class="align-middle w-25">50 minutos</td>
                    </tr>
                    <tr>
                        <td class="align-middle color-bg-terminos-condiciones w-25 text-uppercase">Cupos disponibles</td>
                        <td class="align-middle w-25">40 por visita</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="row mb-4">
            <div class="col-12">
                <div class="p-1">Colabora</div>
            </div>
            <div class="col-12 col p-1">
                <div class="p-3 color-bg-familiar-1"> imagen </div>
            </div>
            <div class="col-12 col p-1">
                <div class="p-3 color-bg-familiar-2"> imagen </div>
            </div>
            <div class="col-12 col p-1">
                <div class="p-3 color-bg-familiar-3"> imagen </div>
            </div>
        </div>
        <div class="row border-top p-4">
            <div class="col-12 my-2">
                Has seleccionado la fecha del <span class="fw-semibold fst-italic">jueves 3 de julio de 2025 18:00 horas.</span>
            </div>
            <div class="col-12 my-2">
                <select class="form-select mb-3 selectborder0 mx-auto" id="precio">
                    <option selected="">Selecciona un precio</option>
                    <option value="1">$ 8.000</option>
                    <option value="2">$ 12.000</option>
                    <option value="3">$ 25.000</option>
                </select>
            </div>
            <div class="col-12 my-2">
                
                <div class="mb-3 mx-auto">
                    <label for="customQuantityInputmb" class="form-label">Entradas</label>
                    <select class="form-select mb-3 selectborder0 mx-auto" id="cantidad">
                        <option selected="">Selecciona</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>
                </div>
            
            </div>

            <div class="col-12 mx-auto my-3">
                <button type="button" class="btn btn-sm btn-outline-dark text-uppercase" data-bs-toggle="modal" data-bs-target="#agregaButaca">Agregar al carro</button>
            </div>
            <div class="col-12 mx-auto my-3">
                <a href="espectaculo-funcion-evento-resumen.php" role="button" class="btn btn-dark text-uppercase">Comprar <i class="bi bi-chevron-right"></i></a>
            </div>

            <a href="#" class="m-0 p-0"><img src="img/T25_Home_foto-Gift_cards.jpg" class="img-fluid mx-auto d-block" alt="..."></a>

        </div>

        <div class="col-12 my-2">
                <span class="fw-semibold">Fechas disponibles</span>
            </div>
            <div class="col-12 my-2">
                <select class="form-select mb-3 selectborder0 mx-auto" id="precio">
                    <option selected="">Seleccione</option>
                    <option value="1">3 de julio 18:00 hrs.</option>
                    <option value="2">6 de julio 18:00 hrs.</option>
                    <option value="3">9 de julio 18:00 hrs.</option>
                </select>
            </div>
    </div>
</div>
<!--FIN MOBILE-->

<div class="col-12 align-items-center">

<!--VENTANA EMERGENTE AGREGA BUTACA-->
<div class="modal fade" id="agregaButaca" tabindex="-1" aria-labelledby="agregar butaca" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered my-2">
        <div class="modal-content rounded-0 p-2">
        <div class="modal-header border-0">
            <h6 class="text-uppercase modal-title w-100 text-center" id="agregar butaca">Confirmación de butaca</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center">
            <!-- <img src="img/sala-principal/palco20-piso1-5.jpg" class="rounded-0 mx-auto d-block w-100" alt="Vista previa"><br>
            <p>Has seleccionado la butaca:<br><strong>p-19 piso 1</strong></p> -->
            <h5 class="bg-light">$ 8.000</h5>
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
                    <button type="button" class="btn btn-sm btn-outline-dark text-uppercase me-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-sm btn-outline-dark text-uppercase ms-4">Eliminar</button>
                </div>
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
                <h6 class="text-uppercase">El concierto de las mariposas</h6>
                Sin numerar <br>Jueves 3 julio 18:00 hrs. <br>Sala Arrau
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
                    <span class="ps-3"><a href="espectaculo-funcion-evento-resumen.php" role="button" class="btn btn-sm btn-dark text-uppercase">Ir a pagar <i class="bi bi-chevron-right"></i></a></span>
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