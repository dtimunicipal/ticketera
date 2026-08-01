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
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/imageMapResize/1.0.10/imageMapResize.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/image-map-resizer/1.0.10/js/imageMapResizer.min.js"></script>
</head>
<body>
<!-- HEADER -->
<?php include('header.php');?>
<!-- FIN HEADER -->  

<!--TITULO-->
<div class="container-fluid ">
    <div class="row align-items-center row-titulo-alto img-titulo img-titulo-bg-opera">
        <div class="col-12">
            <div class="ps-5 offset-md-1">
                <h4 class="color-txt-blanco text-uppercase"><span class="span-titulo-funciones mt-5">Ópera</span></h4>
                <h1 class="color-txt-blanco titulo-funciones text-uppercase">Madama Butterfly</h1>
            </div>
        </div>
    </div>
    <div class="row m-auto w-50 overlay-div position-relative d-none d-lg-block">
        <div class="step-container d-flex justify-content-between ">
            <div class="m-auto"><div class="col-4 m-auto step-circle step-activo">1</div><span class="txt-circle">SELECCIÓN DE BUTACAS</span></div>
            <div class="m-auto"><div class="col-4 m-auto step-circle">2</div><span class="txt-circle">RESUMEN DE LA COMPRA</span></div>
            <div class="m-auto"><div class="col-4 m-auto step-circle">3</div><span class="txt-circle">COMPRA EXITOSA/ERROR</span></div>
        </div>
    </div>
    <!-- MOBILE -->
    <div class="container d-block d-lg-none">
        <div class="row " style="height:80px;">
            <div class="col text-center text-uppercase step-container">
                <div class="m-auto">
                    <div class="m-auto step-circle">1/3</div>
                    <span class="txt-circle fw-bold">Selecciona tu ubicación</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!--FIN TITULO-->


<!--FECHAS SALA -->
<div class="container mt-3 d-none d-lg-block">
    <div class="row align-items-center color-border-opera-1 color-border-sombra" style="height:120px;">
        <div class="col p-2 text-center text-uppercase">
            Selecciona un área
        </div>
    </div>
</div>
<div class="container mt-3 d-block d-lg-none">
    <div class="row mt-3">
        <div class="col-6 text-start">
            <button type="button" class="btn"><a href="espectaculo-funciones.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
        </div>
        <div class="col-6 text-end">
            <a href="#" role="button" class="btn btn-dark text-uppercase" data-bs-toggle="offcanvas" data-bs-target="#carrocompras"><i class="bi bi-cart"></i> </a>
        </div>
    </div>
</div>


<!--ESCRITORIO SALA-->
<div class="container text-center mt-3 pb-2 color-border-sombra d-none d-lg-block">
    <div class="row mx-1 pt-4">
        <!--IZQUIERDA FUNCIONES-->
        <div class="col-lg-2 col-sm-2 overflow-auto border-end" style="max-height:900px">

            <div class="sticky-div position-sticky top-0 m-0 color-bg-blanco py-2">
                <div class="col">
                    <h6 class="mb-3 text-start text-uppercase">Funciones</h6>
                </div>
            </div>
                <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span class="text-uppercase color-txt-opera-2 fw-bold">Noche británica the dreams + bodies of division</span><br><span style="font-size:0.8em"> 3 de julio 18:00 hrs.</span><br>
                    <span class="text-uppercase estado-ultimas-entradas fw-bold">Últimas entradas</span><br>
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>

                <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br><span style="font-size:0.8em"> 3 de julio 18:00 hrs.</span><br>
                    <span class="text-uppercase estado-nueva-funcion fw-bold">Nueva función</span><br>
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>

                <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br><span style="font-size:0.8em"> 3 de julio 18:00 hrs.</span><br>
                    <span class="text-uppercase estado-ultimas-entradas fw-bold">Últimas entradas</span><br>
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>

                <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br><span style="font-size:0.8em"> 3 de julio 18:00 hrs.</span><br>
                    <span class="text-uppercase estado-nueva-funcion fw-bold">Nueva función</span><br>
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>

                <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br><span style="font-size:0.8em"> 3 de julio 18:00 hrs.</span><br>
                    <span class="text-uppercase estado-ultimas-entradas fw-bold">Últimas entradas</span><br>
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>

                <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br><span style="font-size:0.8em"> 3 de julio 18:00 hrs.</span><br>
                    <span class="text-uppercase estado-nueva-funcion fw-bold">Nueva función</span><br>
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>

                 <div class="text-start border-bottom my-3 me-4 pb-3">
                    <span class="text-uppercase color-txt-opera-2 fw-bold">Madama Butterfly</span><br><span style="font-size:0.8em"> 3 de julio 18:00 hrs.</span><br>
                    <span class="text-uppercase estado-nueva-funcion fw-bold">Nueva función</span><br>
                    <a href="#" role="button" class="btn btn-sm btn-outline-dark text-uppercase mt-3">Seleccionar <i class="bi bi-chevron-right"></i></a>
                </div>
        </div>
        
        <!--CENTRAL-->
        <div class="col-sm-10 col-lg-10">
            <div class="row">
                
                <div class="col-lg-6 col-sm-6 text-start">
                    <button type="button" class="btn"><a href="espectaculo-funciones.php" class="btn-volver link-dark"><i class="bi bi-chevron-left"></i> volver</a></button>
                </div>
                <div class="col-lg-6 col-sm-6 text-end">
                    <a href="#" role="button" class="btn btn-dark text-uppercase" data-bs-toggle="offcanvas" data-bs-target="#carrocompras">Carro de compras</a>
                </div>
            </div>

            <!-- PASO 1-->
            <hr>
                <h1>Paso 1</h1>
            <hr>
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
                            <a href="#" role="button" class="btn btn-sm btn-outline btn-foso text-uppercase">Foso</a>
                            <p class="btn-span-precios">Desde $</p>
                        </div>
                    </div>
                    <div class="row">
                         <!--SALA-->
                        <div class="col-12 align-items-center border-top">
                            <img src="img/sala-principal/T25_ Mapa_Opera-Ballet-ConciertoV2.3.svg" usemap="#image-map" class="img-fluid">

                            <!-- <map name="image-map">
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
                            </map> -->
                        </div>
                        <!--FIN SALA-->

                    </div>
                </div>
            </div>
            <!-- PASO 2-->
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
                        <div class="col-12" >
							<p>Puedes arrastar con el mouse y hacer zoom con la rueda de desplazamiento.</p>
							<!--ANFITEATRO 4TO PISO-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 30 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-8" >
											<stop offset="50%" stop-color="#adacacff" />
											<stop offset="0%" stop-color="#938953" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="380" y="10" class="t2" text-anchor="middle" alignment-baseline="middle">Anfiteatro (4° Piso)</text>
									</g>
									<g id="anfiteatro">
										<text x="620" y="51" class="t2" text-anchor="middle" alignment-baseline="middle">H</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="50" fill="url('#vista-parcial-precio-6')" id="h-21"/>
											<text id="txt-h-21" x="580" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="50" fill="url('#vista-parcial-precio-6')" id="h-19"/>
											<text id="txt-h-19" x="560" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="50" fill="url('#vista-parcial-precio-6')" id="h-17"/>
											<text id="txt-h-17" x="540" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="50" fill="url('#vista-parcial-precio-6')" id="h-15"/>
											<text id="txt-h-15" x="520" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="50" fill="url('#vista-parcial-precio-6')" id="h-13"/>
											<text id="txt-h-13" x="500" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="480" cy="50" fill="url('#vista-parcial-precio-6')" id="h-11"/>
											<text id="txt-h-11" x="480" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="50" fill="url('#vista-parcial-precio-6')" id="h-9"/>
											<text id="txt-h-9" x="460" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="50" fill="url('#vista-parcial-precio-6')" id="h-7"/>
											<text id="txt-h-7" x="440" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="50" fill="url('#vista-parcial-precio-6')" id="h-5"/>
											<text id="txt-h-5" x="420" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="50" fill="url('#vista-parcial-precio-6')" id="h-3"/>
											<text id="txt-h-3" x="400" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="50" fill="url('#vista-parcial-precio-6')" id="h-1"/>
											<text id="txt-h-1" x="380" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="50" fill="url('#vista-parcial-precio-6')" id="h-2"/>
											<text id="txt-h-2" x="360" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="50" fill="url('#vista-parcial-precio-6')" id="h-4"/>
											<text id="txt-h-4" x="340" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="50" fill="url('#vista-parcial-precio-6')" id="h-6"/>
											<text id="txt-h-6" x="320" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="50" fill="url('#vista-parcial-precio-6')" id="h-8"/>
											<text id="txt-h-8" x="300" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="50" fill="url('#vista-parcial-precio-6')" id="h-10"/>
											<text id="txt-h-10" x="280" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="50" fill="url('#vista-parcial-precio-6')" id="h-12"/>
											<text id="txt-h-12" x="260" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="50" fill="url('#vista-parcial-precio-6')" id="h-14"/>
											<text id="txt-h-14" x="240" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="50" fill="url('#vista-parcial-precio-6')" id="h-16"/>
											<text id="txt-h-16" x="220" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="50" fill="url('#vista-parcial-precio-6')" id="h-18"/>
											<text id="txt-h-18" x="200" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="50" fill="url('#vista-parcial-precio-6')" id="h-20"/>
											<text id="txt-h-20" x="180" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="50" fill="url('#vista-parcial-precio-6')" id="h-22"/>
											<text id="txt-h-22" x="160" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<text x="120" y="51" class="t2" text-anchor="middle" alignment-baseline="middle">H</text>

										<text x="620" y="71" class="t2" text-anchor="middle" alignment-baseline="middle">G</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="70" fill="url('#vista-parcial-precio-6')" id="g-17"/>
											<text id="txt-g-17" x="540" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="70" fill="url('#vista-parcial-precio-6')" id="g-15"/>
											<text id="txt-g-15" x="520" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="70" fill="url('#vista-parcial-precio-5')" id="g-13"/>
											<text id="txt-g-13" x="500" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="480" cy="70" fill="url('#vista-parcial-precio-5')" id="g-11"/>
											<text id="txt-g-11" x="480" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="70" fill="url('#vista-parcial-precio-5')" id="g-9"/>
											<text id="txt-g-9" x="460" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="70" fill="url('#vista-parcial-precio-5')" id="g-7"/>
											<text id="txt-g-7" x="440" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="70" fill="url('#vista-parcial-precio-5')" id="g-5"/>
											<text id="txt-g-5" x="420" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="70" class="precio-4" id="g-3"/>
											<text id="txt-g-3" x="400" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="70" class="precio-4" id="g-1"/>
											<text id="txt-g-1" x="380" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="70" class="precio-4" id="g-2"/>
											<text id="txt-g-2" x="360" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="70" class="precio-4" id="g-4"/>
											<text id="txt-g-4" x="340" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="70" fill="url('#vista-parcial-precio-5')" id="g-6"/>
											<text id="txt-g-6" x="320" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="70" fill="url('#vista-parcial-precio-5')" id="g-8"/>
											<text id="txt-g-8" x="300" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="70" fill="url('#vista-parcial-precio-5')" id="g-10"/>
											<text id="txt-g-10" x="280" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="70" fill="url('#vista-parcial-precio-5')" id="g-12"/>
											<text id="txt-g-12" x="260" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="70" fill="url('#vista-parcial-precio-5')" id="g-14"/>
											<text id="txt-g-14" x="240" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="70" fill="url('#vista-parcial-precio-6')" id="g-16"/>
											<text id="txt-g-16" x="220" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="70" fill="url('#vista-parcial-precio-6')" id="g-18"/>
											<text id="txt-g-18" x="200" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<text x="120" y="71" class="t2" text-anchor="middle" alignment-baseline="middle">G</text>

										<text x="620" y="91" class="t2" text-anchor="middle" alignment-baseline="middle">F</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="90" fill="url('#vista-parcial-precio-6')" id="f-23"/>
											<text id="txt-f-23" x="600" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="90" fill="url('#vista-parcial-precio-6')" id="f-21"/>
											<text id="txt-f-21" x="580" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="90" fill="url('#vista-parcial-precio-5')" id="f-19"/>
											<text id="txt-f-19" x="560" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="90" fill="url('#vista-parcial-precio-5')" id="f-17"/>
											<text id="txt-f-17" x="540" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="90" fill="url('#vista-parcial-precio-5')" id="f-15"/>
											<text id="txt-f-15" x="520" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="90" fill="url('#vista-parcial-precio-5')" id="f-13"/>
											<text id="txt-f-13" x="500" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="480" cy="90" class="precio-4" id="f-11"/>
											<text id="txt-f-11" x="480" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="90" class="precio-4" id="f-9"/>
											<text id="txt-f-9" x="460" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="90" class="precio-4" id="f-7"/>
											<text id="txt-f-7" x="440" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="90" class="precio-4" id="f-5"/>
											<text id="txt-f-5" x="420" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="90" class="precio-4" id="f-3"/>
											<text id="txt-f-3" x="400" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="90" class="precio-4" id="f-1"/>
											<text id="txt-f-1" x="380" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="90" class="precio-4" id="f-2"/>
											<text id="txt-f-2" x="360" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="90" class="precio-4" id="f-4"/>
											<text id="txt-f-4" x="340" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="90" class="precio-4" id="f-6"/>
											<text id="txt-f-6" x="320" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="90" class="precio-4" id="f-8"/>
											<text id="txt-f-8" x="300" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="90" class="precio-4" id="f-10"/>
											<text id="txt-f-10" x="280" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="90" class="precio-4" id="f-12"/>
											<text id="txt-f-12" x="260" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="90" fill="url('#vista-parcial-precio-5')" id="f-14"/>
											<text id="txt-f-14" x="240" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="90" fill="url('#vista-parcial-precio-5')" id="f-16"/>
											<text id="txt-f-16" x="220" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="90" fill="url('#vista-parcial-precio-5')" id="f-18"/>
											<text id="txt-f-18" x="200" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="90" fill="url('#vista-parcial-precio-5')" id="f-20"/>
											<text id="txt-f-20" x="180" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="90" fill="url('#vista-parcial-precio-6')" id="f-22"/>
											<text id="txt-f-22" x="160" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="90" fill="url('#vista-parcial-precio-6')" id="f-24"/>
											<text id="txt-f-24" x="140" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<text x="120" y="91" class="t2" text-anchor="middle" alignment-baseline="middle">F</text>

										<text x="620" y="111" class="t2" text-anchor="middle" alignment-baseline="middle">E</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="110" fill="url('#vista-parcial-precio-6')" id="e-23"/>
											<text id="txt-e-23" x="600" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="110" fill="url('#vista-parcial-precio-5')" id="e-21"/>
											<text id="txt-e-21" x="580" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="110" fill="url('#vista-parcial-precio-5')" id="e-19"/>
											<text id="txt-e-19" x="560" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="110" class="precio-4" id="e-17"/>
											<text id="txt-e-17" x="540" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="110" class="precio-4" id="e-15"/>
											<text id="txt-e-15" x="520" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="110" class="precio-4" id="e-13"/>
											<text id="txt-e-13" x="500" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="480" cy="110" class="precio-4" id="e-11"/>
											<text id="txt-e-11" x="480" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="110" class="precio-4" id="e-9"/>
											<text id="txt-e-9" x="460" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="110" class="precio-4" id="e-7"/>
											<text id="txt-e-7" x="440" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="110" class="precio-4" id="e-5"/>
											<text id="txt-e-5" x="420" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="110" class="precio-4" id="e-3"/>
											<text id="txt-e-3" x="400" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="110" class="precio-4" id="e-1"/>
											<text id="txt-e-1" x="380" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="110" class="precio-4" id="e-2"/>
											<text id="txt-e-2" x="360" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="110" class="precio-4" id="e-4"/>
											<text id="txt-e-4" x="340" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="110" class="precio-4" id="e-6"/>
											<text id="txt-e-6" x="320" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="110" class="precio-4" id="e-8"/>
											<text id="txt-e-8" x="300" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="110" class="precio-4" id="e-10"/>
											<text id="txt-e-10" x="280" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="110" class="precio-4" id="e-12"/>
											<text id="txt-e-12" x="260" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="110" class="precio-4" id="e-14"/>
											<text id="txt-e-14" x="240" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="110" class="precio-4" id="e-16"/>
											<text id="txt-e-16" x="220" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="110" class="precio-4" id="e-18"/>
											<text id="txt-e-18" x="200" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="110" fill="url('#vista-parcial-precio-5')" id="e-20"/>
											<text id="txt-e-20" x="180" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="110" fill="url('#vista-parcial-precio-6')" id="e-22"/>
											<text id="txt-e-22" x="160" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="110" fill="url('#vista-parcial-precio-6')" id="e-24"/>
											<text id="txt-e-24" x="140" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<text x="120" y="111" class="t2" text-anchor="middle" alignment-baseline="middle">E</text>

										<text x="620" y="131" class="t2" text-anchor="middle" alignment-baseline="middle">D</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="710" cy="130" fill="url('#vista-parcial-precio-5')" id="d-31"/>
											<text id="txt-d-31" x="710" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="692" cy="130" class="precio-4" id="d-29"/>
											<text id="txt-d-29" x="692" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="674" cy="130" class="precio-4" id="d-27"/>
											<text id="txt-d-27" x="674" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="656" cy="130" class="precio-4" id="d-25"/>
											<text id="txt-d-25" x="656" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="130" fill="url('#vista-parcial-precio-6')" id="d-23"/>
											<text id="txt-d-23" x="600" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="130" fill="url('#vista-parcial-precio-5')" id="d-21"/>
											<text id="txt-d-21" x="580" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="130" class="precio-4" id="d-19"/>
											<text id="txt-d-19" x="560" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="130" class="precio-4" id="d-17"/>
											<text id="txt-d-17" x="540" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="130" class="precio-4" id="d-15"/>
											<text id="txt-d-15" x="520" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="130" class="precio-4" id="d-13"/>
											<text id="txt-d-13" x="500" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="480" cy="130" class="precio-4" id="d-11"/>
											<text id="txt-d-11" x="480" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="130" class="precio-4" id="d-9"/>
											<text id="txt-d-9" x="460" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="130" class="precio-4" id="d-7"/>
											<text id="txt-d-7" x="440" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="130" class="precio-4" id="d-5"/>
											<text id="txt-d-5" x="420" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="130" class="precio-4" id="d-3"/>
											<text id="txt-d-3" x="400" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="130" class="precio-4" id="d-1"/>
											<text id="txt-d-1" x="380" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="130" class="precio-4" id="d-2"/>
											<text id="txt-d-2" x="360" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="130" class="precio-4" id="d-4"/>
											<text id="txt-d-4" x="340" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="130" class="precio-4" id="d-6"/>
											<text id="txt-d-6" x="320" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="130" class="precio-4" id="d-8"/>
											<text id="txt-d-8" x="300" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="130" class="precio-4" id="d-10"/>
											<text id="txt-d-10" x="280" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="130" class="precio-4" id="d-12"/>
											<text id="txt-d-12" x="260" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="130" class="precio-4" id="d-14"/>
											<text id="txt-d-14" x="240" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="130" class="precio-4" id="d-16"/>
											<text id="txt-d-16" x="220" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="130" class="precio-4" id="d-18"/>
											<text id="txt-d-18" x="200" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="130" class="precio-4" id="d-20"/>
											<text id="txt-d-20" x="180" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="130" fill="url('#vista-parcial-precio-5')" id="d-22"/>
											<text id="txt-d-22" x="160" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="130" fill="url('#vista-parcial-precio-6')" id="d-24"/>
											<text id="txt-d-24" x="140" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="80" cy="130" class="precio-4" id="d-26"/>
											<text id="txt-d-26" x="80" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="62" cy="130" class="precio-4" id="d-28"/>
											<text id="txt-d-28" x="62" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="44" cy="130" class="precio-4" id="d-30"/>
											<text id="txt-d-30" x="44" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="26" cy="130" fill="url('#vista-parcial-precio-5')" id="d-32"/>
											<text id="txt-d-32" x="26" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
										</a>
										<text x="120" y="131" class="t2" text-anchor="middle" alignment-baseline="middle">D</text>


										<text x="620" y="151" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="721" y="142" class="precio-7" id="c-33"/>
											<text id="txt-c-33" x="728" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">33</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="710" cy="150" fill="url('#vista-parcial-precio-5')" id="c-31"/>
											<text id="txt-c-31" x="710" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="692" cy="150" class="precio-4" id="c-29"/>
											<text id="txt-c-29" x="692" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="674" cy="150" class="precio-4" id="c-27"/>
											<text id="txt-c-27" x="674" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="656" cy="150" class="precio-4" id="c-25"/>
											<text id="txt-c-25" x="656" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="150" fill="url('#vista-parcial-precio-5')" id="c-23"/>
											<text id="txt-c-23" x="600" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="150" fill="url('#vista-parcial-precio-5')" id="c-21"/>
											<text id="txt-c-21" x="580" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="150" class="precio-4" id="c-19"/>
											<text id="txt-c-19" x="560" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="150" class="precio-4" id="c-17"/>
											<text id="txt-c-17" x="540" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="150" class="precio-4" id="c-15"/>
											<text id="txt-c-15" x="520" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="150" class="precio-4" id="c-13"/>
											<text id="txt-c-13" x="500" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="480" cy="150" class="precio-4" id="c-11"/>
											<text id="txt-c-11" x="480" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="150" class="precio-4" id="c-9"/>
											<text id="txt-c-9" x="460" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="150" class="precio-4" id="c-7"/>
											<text id="txt-c-7" x="440" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="150" class="precio-4" id="c-5"/>
											<text id="txt-c-5" x="420" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="150" class="precio-4" id="c-3"/>
											<text id="txt-c-3" x="400" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="150" class="precio-4" id="c-1"/>
											<text id="txt-c-1" x="380" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="150" class="precio-4" id="c-2"/>
											<text id="txt-c-2" x="360" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="150" class="precio-4" id="c-4"/>
											<text id="txt-c-4" x="340" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="150" class="precio-4" id="c-6"/>
											<text id="txt-c-6" x="320" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="150" class="precio-4" id="c-8"/>
											<text id="txt-c-8" x="300" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="150" class="precio-4" id="c-10"/>
											<text id="txt-c-10" x="280" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="150" class="precio-4" id="c-12"/>
											<text id="txt-c-12" x="260" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="150" class="precio-4" id="c-14"/>
											<text id="txt-c-14" x="240" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="150" class="precio-4" id="c-16"/>
											<text id="txt-c-16" x="220" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="150" class="precio-4" id="c-18"/>
											<text id="txt-c-18" x="200" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="150" class="precio-4" id="c-20"/>
											<text id="txt-c-20" x="180" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="150" fill="url('#vista-parcial-precio-5')" id="c-22"/>
											<text id="txt-c-22" x="160" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="150" fill="url('#vista-parcial-precio-5')" id="c-24"/>
											<text id="txt-c-24" x="140" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="80" cy="150" class="precio-4" id="c-26"/>
											<text id="txt-c-26" x="80" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="62" cy="150" class="precio-4" id="c-28"/>
											<text id="txt-c-28" x="62" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="44" cy="150" class="precio-4" id="c-30"/>
											<text id="txt-c-30" x="44" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="26" cy="150" fill="url('#vista-parcial-precio-5')" id="c-32"/>
											<text id="txt-c-32" x="26" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="1" y="142" class="precio-7" id="c-34"/>
											<text id="txt-c-34" x="8" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">34</text>
										</a>
										<text x="120" y="151" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>

										<text x="620" y="181" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="710" cy="180" class="precio-7" id="b-31"/>
											<text id="txt-b-31" x="710" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="692" cy="180" class="precio-7" id="b-29"/>
											<text id="txt-b-29" x="692" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="674" cy="180" class="precio-7" id="b-27"/>
											<text id="txt-b-27" x="674" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="656" cy="180" class="precio-7" id="b-25"/>
											<text id="txt-b-25" x="656" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="638" cy="180" class="precio-7" id="b-23"/>
											<text id="txt-b-23" x="638" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="180" class="precio-7" id="b-21"/>
											<text id="txt-b-21" x="600" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="180" class="precio-7" id="b-19"/>
											<text id="txt-b-19" x="580" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="180" class="precio-7" id="b-17"/>
											<text id="txt-b-17" x="560" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="180" class="precio-7" id="b-15"/>
											<text id="txt-b-15" x="540" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="180" class="precio-7" id="b-13"/>
											<text id="txt-b-13" x="500" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="480" cy="180" class="precio-7" id="b-11"/>
											<text id="txt-b-11" x="480" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="180" class="precio-7" id="b-9"/>
											<text id="txt-b-9" x="460" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="180" class="precio-7" id="b-7"/>
											<text id="txt-b-7" x="440" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="180" class="precio-7" id="b-5"/>
											<text id="txt-b-5" x="420" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="180" class="precio-7" id="b-3"/>
											<text id="txt-b-3" x="400" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="180" class="precio-7" id="b-1"/>
											<text id="txt-b-1" x="380" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="180" class="precio-7" id="b-2"/>
											<text id="txt-b-2" x="360" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="180" class="precio-7" id="b-4"/>
											<text id="txt-b-4" x="340" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="180" class="precio-7" id="b-6"/>
											<text id="txt-b-6" x="320" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="180" class="precio-7" id="b-8"/>
											<text id="txt-b-8" x="300" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="180" class="precio-7" id="b-10"/>
											<text id="txt-b-10" x="280" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="180" class="precio-7" id="b-12"/>
											<text id="txt-b-12" x="260" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="180" class="precio-7" id="b-14"/>
											<text id="txt-b-14" x="240" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="180" class="precio-7" id="b-16"/>
											<text id="txt-b-16" x="200" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="180" class="precio-7" id="b-18"/>
											<text id="txt-b-18" x="180" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="180" class="precio-7" id="b-20"/>
											<text id="txt-b-20" x="160" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="180" class="precio-7" id="b-22"/>
											<text id="txt-b-22" x="140" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="102" cy="180" class="precio-7" id="b-24"/>
											<text id="txt-b-24" x="102" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="84" cy="180" class="precio-7" id="b-26"/>
											<text id="txt-b-26" x="84" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="66" cy="180" class="precio-7" id="b-28"/>
											<text id="txt-b-28" x="66" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="48" cy="180" class="precio-7" id="b-30"/>
											<text id="txt-b-30" x="48" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="30" cy="180" class="precio-7" id="b-32"/>
											<text id="txt-b-32" x="30" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
										</a>
										<text x="120" y="181" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>


										<text x="620" y="201" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="692" cy="200" class="precio-7" id="a-25"/>
											<text id="txt-a-25" x="692" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="674" cy="200" class="precio-7" id="a-23"/>
											<text id="txt-a-23" x="674" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="656" cy="200" class="precio-7" id="a-21"/>
											<text id="txt-a-21" x="656" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="638" cy="200" class="precio-7" id="a-19"/>
											<text id="txt-a-19" x="638" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="200" class="precio-7" id="a-17"/>
											<text id="txt-a-17" x="560" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="200" class="precio-7" id="a-15"/>
											<text id="txt-a-15" x="540" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="200" class="precio-7" id="a-13"/>
											<text id="txt-a-13" x="500" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="480" cy="200" class="precio-7" id="a-11"/>
											<text id="txt-a-11" x="480" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="200" class="precio-7" id="a-9"/>
											<text id="txt-a-9" x="460" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="200" class="precio-7" id="a-7"/>
											<text id="txt-a-7" x="440" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="200" class="precio-7" id="a-5"/>
											<text id="txt-a-5" x="420" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="200" class="precio-7" id="a-3"/>
											<text id="txt-a-3" x="400" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="200" class="precio-7" id="a-1"/>
											<text id="txt-a-1" x="380" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="200" class="precio-7" id="a-2"/>
											<text id="txt-a-2" x="360" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="200" class="precio-7" id="a-4"/>
											<text id="txt-a-4" x="340" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="200" class="precio-7" id="a-6"/>
											<text id="txt-a-6" x="320" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="200" class="precio-7" id="a-8"/>
											<text id="txt-a-8" x="300" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="200" class="precio-7" id="a-10"/>
											<text id="txt-a-10" x="280" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="200" class="precio-7" id="a-12"/>
											<text id="txt-a-12" x="260" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="200" class="precio-7" id="a-14"/>
											<text id="txt-a-14" x="240" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="200" class="precio-7" id="a-16"/>
											<text id="txt-a-16" x="200" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="200" class="precio-7" id="a-18"/>
											<text id="txt-a-18" x="180" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="102" cy="200" class="precio-7" id="a-20"/>
											<text id="txt-a-20" x="102" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="84" cy="200" class="precio-7" id="a-22"/>
											<text id="txt-a-22" x="84" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="66" cy="200" class="precio-7" id="a-24"/>
											<text id="txt-a-24" x="66" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="48" cy="200" class="precio-7" id="a-26"/>
											<text id="txt-a-26" x="48" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<text x="120" y="201" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>

									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--GALERIAS 4TO PISO -->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 30 800 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-8" >
											<stop offset="50%" stop-color="#adacacff" />
											<stop offset="0%" stop-color="#938953" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">GALERÍAS (4° Piso)</text>
										<text x="315" y="10" class="t3" transform="rotate(0 40,40)" alignment-baseline="middle">UBICACIONES SIN NUMERAR</text>
										<text x="290" y="30" class="t3" transform="rotate(0 40,40)" alignment-baseline="middle">(INGRESO POR ORDEN DE LLEGADA)</text>
									</g>
									<g id="galeria-izq">
										<text x="140" y="100" class="t3" transform="rotate(0 40,40)" alignment-baseline="middle">GALERÍA IZQUIERDA</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="28" y="195" class="precio-8" id="g-izq-1"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="46" y="192" class="precio-8" id="g-izq-2"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="64" y="189" class="precio-8" id="g-izq-3"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="82" y="186" class="precio-8" id="g-izq-4"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="100" y="183" class="precio-8" id="g-izq-5"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="118" y="180" class="precio-8" id="g-izq-6"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="136" y="177" class="precio-8" id="g-izq-7"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="154" y="174" class="precio-8" id="g-izq-8"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="172" y="171" class="precio-8" id="g-izq-9"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="175" fill="url('#vista-parcial-precio-8')" id="g-izq-10"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="172" fill="url('#vista-parcial-precio-8')" id="g-izq-11"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="169" fill="url('#vista-parcial-precio-8')" id="g-izq-12"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="166" fill="url('#vista-parcial-precio-8')" id="g-izq-13"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="163" fill="url('#vista-parcial-precio-8')" id="g-izq-14"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="160" fill="url('#vista-parcial-precio-8')" id="g-izq-15"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="157" fill="url('#vista-parcial-precio-8')" id="g-izq-16"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="154" fill="url('#vista-parcial-precio-8')" id="g-izq-17"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="151" fill="url('#vista-parcial-precio-8')" id="g-izq-18"/>
										</a>


										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="28" y="215" class="precio-8" id="g-izq-19"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="46" y="212" class="precio-8" id="g-izq-20"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="64" y="209" class="precio-8" id="g-izq-21"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="82" y="206" class="precio-8" id="g-izq-22"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="100" y="203" class="precio-8" id="g-izq-23"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="118" y="200" class="precio-8" id="g-izq-24"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="136" y="197" class="precio-8" id="g-izq-25"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="154" y="194" class="precio-8" id="g-izq-26"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="172" y="191" class="precio-8" id="g-izq-27"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="195" fill="url('#vista-parcial-precio-8')" id="g-izq-28"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="191" fill="url('#vista-parcial-precio-8')" id="g-izq-29"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="188" fill="url('#vista-parcial-precio-8')" id="g-izq-30"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="185" fill="url('#vista-parcial-precio-8')" id="g-izq-31"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="182" fill="url('#vista-parcial-precio-8')" id="g-izq-32"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="178" fill="url('#vista-parcial-precio-8')" id="g-izq-33"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="175" fill="url('#vista-parcial-precio-8')" id="g-izq-34"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="172" fill="url('#vista-parcial-precio-8')" id="g-izq-35"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="169" fill="url('#vista-parcial-precio-8')" id="g-izq-36"/>
										</a>
										

										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">	
											<rect width="15" height="15" x="8" y="238" class="precio-8" id="g-izq-37"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="28" y="235" class="precio-8" id="g-izq-38"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="46" y="232" class="precio-8" id="g-izq-39"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="64" y="229" class="precio-8" id="g-izq-40"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="82" y="226" class="precio-8" id="g-izq-41"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="100" y="223" class="precio-8" id="g-izq-42"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="118" y="220" class="precio-8" id="g-izq-43"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="136" y="217" class="precio-8" id="g-izq-44"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="154" y="214" class="precio-8" id="g-izq-45"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="172" y="211" class="precio-8" id="g-izq-46"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="215" fill="url('#vista-parcial-precio-8')" id="g-izq-47"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="211" fill="url('#vista-parcial-precio-8')" id="g-izq-48"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="208" fill="url('#vista-parcial-precio-8')" id="g-izq-49"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="205" fill="url('#vista-parcial-precio-8')" id="g-izq-50"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="202" fill="url('#vista-parcial-precio-8')" id="g-izq-51"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="198" fill="url('#vista-parcial-precio-8')" id="g-izq-52"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="195" fill="url('#vista-parcial-precio-8')" id="g-izq-53"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="192" fill="url('#vista-parcial-precio-8')" id="g-izq-54"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="189" fill="url('#vista-parcial-precio-8')" id="g-izq-55"/>
										</a>										
									</g>
									<g id="galeria-der">
										<text x="560" y="100" class="t3" transform="rotate(0 40,40)" alignment-baseline="middle">GALERÍA DERECHA</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="766" y="195" class="precio-8" id="g-der-1"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="748" y="192" class="precio-8" id="g-der-2"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="730" y="189" class="precio-8" id="g-der-3"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="712" y="186" class="precio-8" id="g-der-4"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="694" y="183" class="precio-8" id="g-der-5"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="676" y="180" class="precio-8" id="g-der-6"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="658" y="177" class="precio-8" id="g-der-7"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="640" y="174" class="precio-8" id="g-der-8"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="622" y="171" class="precio-8" id="g-der-9"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="612" cy="175" fill="url('#vista-parcial-precio-8')" id="g-der-10"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="592" cy="172" fill="url('#vista-parcial-precio-8')" id="g-der-11"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="572" cy="169" fill="url('#vista-parcial-precio-8')" id="g-der-12"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="552" cy="166" fill="url('#vista-parcial-precio-8')" id="g-der-13"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="532" cy="163" fill="url('#vista-parcial-precio-8')" id="g-der-14"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="512" cy="160" fill="url('#vista-parcial-precio-8')" id="g-der-15"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="492" cy="157" fill="url('#vista-parcial-precio-8')" id="g-der-16"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="472" cy="154" fill="url('#vista-parcial-precio-8')" id="g-der-17"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="452" cy="151" fill="url('#vista-parcial-precio-8')" id="g-der-18"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="766" y="215" class="precio-8" id="g-der-19"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="748" y="212" class="precio-8" id="g-der-20"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="730" y="209" class="precio-8" id="g-der-21"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="712" y="206" class="precio-8" id="g-der-22"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="694" y="203" class="precio-8" id="g-der-23"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="676" y="200" class="precio-8" id="g-der-24"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="658" y="197" class="precio-8" id="g-der-25"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="640" y="194" class="precio-8" id="g-der-26"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="622" y="191" class="precio-8" id="g-der-27"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="612" cy="195" fill="url('#vista-parcial-precio-8')" id="g-der-28"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="592" cy="191" fill="url('#vista-parcial-precio-8')" id="g-der-29"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="572" cy="188" fill="url('#vista-parcial-precio-8')" id="g-der-30"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="552" cy="185" fill="url('#vista-parcial-precio-8')" id="g-der-31"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="532" cy="182" fill="url('#vista-parcial-precio-8')" id="g-der-32"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="512" cy="179" fill="url('#vista-parcial-precio-8')" id="g-der-33"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="492" cy="176" fill="url('#vista-parcial-precio-8')" id="g-der-34"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="472" cy="173" fill="url('#vista-parcial-precio-8')" id="g-der-35"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="452" cy="170" fill="url('#vista-parcial-precio-8')" id="g-der-36"/>
										</a>
										
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="784" y="238" class="precio-8" id="g-der-37"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="766" y="235" class="precio-8" id="g-der-38"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="748" y="232" class="precio-8" id="g-der-39"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="730" y="229" class="precio-8" id="g-der-40"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="712" y="226" class="precio-8" id="g-der-41"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="694" y="223" class="precio-8" id="g-der-42"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="676" y="220" class="precio-8" id="g-der-43"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="658" y="217" class="precio-8" id="g-der-44"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="640" y="214" class="precio-8" id="g-der-45"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="15" height="15" x="622" y="211" class="precio-8" id="g-der-46"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="612" cy="215" fill="url('#vista-parcial-precio-8')" id="g-der-47"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="592" cy="211" fill="url('#vista-parcial-precio-8')" id="g-der-48"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="572" cy="208" fill="url('#vista-parcial-precio-8')" id="g-der-49"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="552" cy="205" fill="url('#vista-parcial-precio-8')" id="g-der-50"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="532" cy="202" fill="url('#vista-parcial-precio-8')" id="g-der-51"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="512" cy="198" fill="url('#vista-parcial-precio-8')" id="g-der-52"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="492" cy="195" fill="url('#vista-parcial-precio-8')" id="g-der-53"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="472" cy="192" fill="url('#vista-parcial-precio-8')" id="g-der-54"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="452" cy="189" fill="url('#vista-parcial-precio-8')" id="g-der-55"/>
										</a>							
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="750" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="800" y1="480" x2="750" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--3 PISO CENTRAL-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">BALCON 3° Piso</text>
										<text x="346" y="0" class="t3" alignment-baseline="middle">(FRONTAL)</text>
									</g>
									<g id="balcon-frontal">
										<text x="626" y="71" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="716" cy="70" class="precio-7" id="c-15"/>
												<text id="txt-c-15" x="716" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="699" cy="70" class="precio-7" id="c-13"/>
												<text id="txt-c-13" x="699" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="682" cy="70" class="precio-7" id="c-11"/>
												<text id="txt-c-11" x="682" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="665" cy="70" class="precio-7" id="c-9"/>
												<text id="txt-c-9" x="665" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="590" cy="70" class="precio-7" id="c-7"/>
												<text id="txt-c-7" x="590" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="570" cy="70" class="precio-7" id="c-5"/>
												<text id="txt-c-5" x="570" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="550" cy="70" class="precio-7" id="c-3"/>
												<text id="txt-c-3" x="550" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="530" cy="70" class="precio-7" id="c-1"/>
												<text id="txt-c-1" x="530" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="210" cy="70" class="precio-7" id="c-2"/>
												<text id="txt-c-2" x="210" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="190" cy="70" class="precio-7" id="c-4"/>
												<text id="txt-c-4" x="190" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="170" cy="70" class="precio-7" id="c-6"/>
												<text id="txt-c-6" x="170" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="150" cy="70" class="precio-7" id="c-8"/>
												<text id="txt-c-8" x="150" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="85" cy="70" class="precio-7" id="c-10"/>
												<text id="txt-c-10" x="85" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="68" cy="70" class="precio-7" id="c-12"/>
												<text id="txt-c-12" x="68" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="51" cy="70" class="precio-7" id="c-14"/>
												<text id="txt-c-14" x="51" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="34" cy="70" class="precio-7" id="c-16"/>
												<text id="txt-c-16" x="34" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
											</a>
										<text x="124" y="71" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>

										<text x="626" y="91" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="733" cy="90" class="precio-7" id="b-37"/>
												<text id="txt-b-37" x="733" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">37</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="716" cy="90" class="precio-7" id="b-35"/>
												<text id="txt-b-35" x="716" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">35</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="699" cy="90" class="precio-7" id="b-33"/>
												<text id="txt-b-33" x="699" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">33</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="682" cy="90" class="precio-7" id="b-31"/>
												<text id="txt-b-31" x="682" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="665" cy="90" class="precio-7" id="b-29"/>
												<text id="txt-b-29" x="665" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="648" cy="90" class="precio-7" id="b-27"/>
												<text id="txt-b-27" x="648" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="610" cy="90" class="precio-6" id="b-25"/>
												<text id="txt-b-25" x="610" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="590" cy="90" class="precio-6" id="b-23"/>
												<text id="txt-b-23" x="590" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="570" cy="90" class="precio-6" id="b-21"/>
												<text id="txt-b-21" x="570" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="550" cy="90" class="precio-6" id="b-19"/>
												<text id="txt-b-19" x="550" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="530" cy="90" class="precio-6" id="b-17"/>
												<text id="txt-b-17" x="530" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="510" cy="90" class="precio-6" id="b-15"/>
												<text id="txt-b-15" x="510" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="490" cy="90" class="precio-6" id="b-13"/>
												<text id="txt-b-13" x="490" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="470" cy="90" class="precio-6" id="b-11"/>
												<text id="txt-b-11" x="470" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="450" cy="90" class="precio-6" id="b-9"/>
												<text id="txt-b-9" x="450" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="430" cy="90" class="precio-6" id="b-7"/>
												<text id="txt-b-7" x="430" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="410" cy="90" class="precio-6" id="b-5"/>
												<text id="txt-b-5" x="410" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="390" cy="90" class="precio-6" id="b-3"/>
												<text id="txt-b-3" x="390" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="370" cy="90" class="precio-6" id="b-1"/>
												<text id="txt-b-1" x="370" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="350" cy="90" class="precio-6" id="b-2"/>
												<text id="txt-b-2" x="350" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="330" cy="90" class="precio-6" id="b-4"/>
												<text id="txt-b-4" x="330" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="310" cy="90" class="precio-6" id="b-6"/>
												<text id="txt-b-6" x="310" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="290" cy="90" class="precio-6" id="b-8"/>
												<text id="txt-b-8" x="290" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="270" cy="90" class="precio-6" id="b-10"/>
												<text id="txt-b-10" x="270" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="250" cy="90" class="precio-6" id="b-12"/>
												<text id="txt-b-12" x="250" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="230" cy="90" class="precio-6" id="b-14"/>
												<text id="txt-b-14" x="230" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="210" cy="90" class="precio-6" id="b-16"/>
												<text id="txt-b-16" x="210" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="190" cy="90" class="precio-6" id="b-18"/>
												<text id="txt-b-18" x="190" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="170" cy="90" class="precio-6" id="b-20"/>
												<text id="txt-b-20" x="170" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="150" cy="90" class="precio-6" id="b-22"/>
												<text id="txt-b-22" x="150" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="102" cy="90" class="precio-7" id="b-24"/>
												<text id="txt-b-24" x="102" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="85" cy="90" class="precio-7" id="b-26"/>
												<text id="txt-b-26" x="85" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="68" cy="90" class="precio-7" id="b-28"/>
												<text id="txt-b-28" x="68" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="51" cy="90" class="precio-7" id="b-30"/>
												<text id="txt-b-30" x="51" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="34" cy="90" class="precio-7" id="b-32"/>
												<text id="txt-b-32" x="34" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="17" cy="90" class="precio-7" id="b-34"/>
												<text id="txt-b-34" x="17" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">34</text>
											</a>
										<text x="124" y="91" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>

										<text x="626" y="111" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="742" cy="110" class="precio-6" id="a-35"/>
												<text id="txt-a-35" x="742" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">35</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="725" cy="110" class="precio-6" id="a-33"/>
												<text id="txt-a-33" x="725" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">33</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="708" cy="110" class="precio-6" id="a-31"/>
												<text id="txt-a-31" x="708" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="691" cy="110" class="precio-6" id="a-29"/>
												<text id="txt-a-29" x="691" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="674" cy="110" class="precio-6" id="a-27"/>
												<text id="txt-a-27" x="674" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="657" cy="110" class="precio-6" id="a-25"/>
												<text id="txt-a-25" x="657" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="640" cy="110" class="precio-6" id="a-23"/>
												<text id="txt-a-23" x="640" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="580" cy="110" class="precio-6" id="a-21"/>
												<text id="txt-a-21" x="580" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="560" cy="110" class="precio-6" id="a-19"/>
												<text id="txt-a-19" x="560" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="540" cy="110" class="precio-6" id="a-17"/>
												<text id="txt-a-17" x="540" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="520" cy="110" class="precio-6" id="a-15"/>
												<text id="txt-a-15" x="520" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="500" cy="110" class="precio-6" id="a-13"/>
												<text id="txt-a-13" x="500" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="480" cy="110" class="precio-6" id="a-11"/>
												<text id="txt-a-11" x="480" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="460" cy="110" class="precio-6" id="a-9"/>
												<text id="txt-a-9" x="460" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="420" cy="110" class="precio-6" id="a-7"/>
												<text id="txt-a-7" x="420" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="400" cy="110" class="precio-6" id="a-5"/>
												<text id="txt-a-5" x="400" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="380" cy="110" class="precio-6" id="a-3"/>
												<text id="txt-a-3" x="380" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="360" cy="110" class="precio-6" id="a-1"/>
												<text id="txt-a-1" x="360" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="340" cy="110" class="precio-6" id="a-2"/>
												<text id="txt-a-2" x="340" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="320" cy="110" class="precio-6" id="a-4"/>
												<text id="txt-a-4" x="320" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="300" cy="110" class="precio-6" id="a-6"/>
												<text id="txt-a-6" x="300" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="260" cy="110" class="precio-6" id="a-8"/>
												<text id="txt-a-8" x="260" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="240" cy="110" class="precio-6" id="a-10"/>
												<text id="txt-a-10" x="240" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="220" cy="110" class="precio-6" id="a-12"/>
												<text id="txt-a-12" x="220" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="200" cy="110" class="precio-6" id="a-14"/>
												<text id="txt-a-14" x="200" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="180" cy="110" class="precio-6" id="a-16"/>
												<text id="txt-a-16" x="180" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="160" cy="110" class="precio-6" id="a-18"/>
												<text id="txt-a-18" x="160" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="140" cy="110" class="precio-6" id="a-20"/>
												<text id="txt-a-20" x="140" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="110" cy="110" class="precio-6" id="a-22"/>
												<text id="txt-a-22" x="110" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="93" cy="110" class="precio-6" id="a-24"/>
												<text id="txt-a-24" x="93" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="76" cy="110" class="precio-6" id="a-26"/>
												<text id="txt-a-26" x="76" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="59" cy="110" class="precio-6" id="a-28"/>
												<text id="txt-a-28" x="59" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="42" cy="110" class="precio-6" id="a-30"/>
												<text id="txt-a-30" x="42" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="25" cy="110" class="precio-6" id="a-32"/>
												<text id="txt-a-32" x="25" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="8" cy="110" class="precio-6" id="a-34"/>
												<text id="txt-a-34" x="8" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">34</text>
											</a>
										<text x="124" y="111" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>
											
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--3 PISO IZQUIERDO-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">BALCON 3° Piso</text>
										<text x="346" y="0" class="t3" alignment-baseline="middle">(IZQUIERDA)</text>
									</g>
									<g id="balcon-izq">
										<text id="txt" x="507" y="101" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="110" cy="360" fill="url('#vista-parcial-precio-5')" id="a-86"/>
												<text id="txt-a-86" x="110" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">86</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="125" cy="350" fill="url('#vista-parcial-precio-5')" id="a-84"/>
												<text id="txt-a-84" x="125" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">84</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="140" cy="340" fill="url('#vista-parcial-precio-5')" id="a-82"/>
												<text id="txt-a-82" x="140" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">82</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="155" cy="330" fill="url('#vista-parcial-precio-5')" id="a-80"/>
												<text id="txt-a-80" x="155" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">80</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="170" cy="320" fill="url('#vista-parcial-precio-5')" id="a-78"/>
												<text id="txt-a-78" x="170" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">78</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="185" cy="310" fill="url('#vista-parcial-precio-6')" id="a-76"/>
												<text id="txt-a-76" x="185" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">76</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="200" cy="300" fill="url('#vista-parcial-precio-6')" id="a-74"/>
												<text id="txt-a-74" x="200" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">74</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="215" cy="290" fill="url('#vista-parcial-precio-6')" id="a-72"/>
												<text id="txt-a-72" x="215" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">72</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="230" cy="280" fill="url('#vista-parcial-precio-6')" id="a-70"/>
												<text id="txt-a-70" x="230" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">70</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="245" cy="270" fill="url('#vista-parcial-precio-6')" id="a-68"/>
												<text id="txt-a-68" x="245" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">68</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="260" cy="260" fill="url('#vista-parcial-precio-6')" id="a-66"/>
												<text id="txt-a-66" x="260" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">66</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="275" cy="250" fill="url('#vista-parcial-precio-6')" id="a-64"/>
												<text id="txt-a-64" x="275" y="251" class="t1" text-anchor="middle" alignment-baseline="middle">64</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="290" cy="240" fill="url('#vista-parcial-precio-6')" id="a-62"/>
												<text id="txt-a-62" x="290" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">62</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="305" cy="230" fill="url('#vista-parcial-precio-6')" id="a-60"/>
												<text id="txt-a-60" x="305" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">60</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="320" cy="220" fill="url('#vista-parcial-precio-6')" id="a-58"/>
												<text id="txt-a-58" x="320" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">58</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">	
												<circle r="8" cx="335" cy="210" fill="url('#vista-parcial-precio-6')" id="a-56"/>
												<text id="txt-a-56" x="335" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">56</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="350" cy="200" fill="url('#vista-parcial-precio-6')" id="a-54"/>
												<text id="txt-a-54" x="350" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">54</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="365" cy="190" fill="url('#vista-parcial-precio-6')" id="a-52"/>
												<text id="txt-a-52" x="365" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">52</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="380" cy="180" fill="url('#vista-parcial-precio-6')" id="a-50"/>
												<text id="txt-a-50" x="380" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">50</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="395" cy="170" fill="url('#vista-parcial-precio-4')" id="a-48"/>
												<text id="txt-a-48" x="395" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">48</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="410" cy="160" fill="url('#vista-parcial-precio-4')" id="a-46"/>
												<text id="txt-a-46" x="410" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">46</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="425" cy="150" fill="url('#vista-parcial-precio-7')" id="a-44"/>
												<text id="txt-a-44" x="425" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">44</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="440" cy="140" fill="url('#vista-parcial-precio-7')" id="a-42"/>
												<text id="txt-a-42" x="440" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">42</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="455" cy="130" fill="url('#vista-parcial-precio-7')" id="a-40"/>
												<text id="txt-a-40" x="455" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">40</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="470" cy="120" fill="url('#vista-parcial-precio-7')" id="a-38"/>
												<text id="txt-a-38" x="470" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">38</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="485" cy="110" fill="url('#vista-parcial-precio-7')" id="a-36"/>
												<text id="txt-a-36" x="485" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">36</text>
											</a>
										<text id="txt" x="90" y="375" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>

										<text id="txt" x="507" y="75" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="162" cy="293" fill="url('#vista-parcial-precio-7')" id="b-70"/>
												<text id="txt-b-70" x="162" y="294" class="t1" text-anchor="middle" alignment-baseline="middle">70</text>	
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="178" cy="281" fill="url('#vista-parcial-precio-7')" id="b-68"/>
												<text id="txt-b-68" x="178" y="282" class="t1" text-anchor="middle" alignment-baseline="middle">68</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="194" cy="269" fill="url('#vista-parcial-precio-7')" id="b-66"/>
												<text id="txt-b-66" x="194" y="270" class="t1" text-anchor="middle" alignment-baseline="middle">66</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="210" cy="259" fill="url('#vista-parcial-precio-7')" id="b-64"/>
												<text id="txt-b-64" x="210" y="260" class="t1" text-anchor="middle" alignment-baseline="middle">64</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="228" cy="247" fill="url('#vista-parcial-precio-7')" id="b-62"/>
												<text id="txt-b-62" x="228" y="248" class="t1" text-anchor="middle" alignment-baseline="middle">62</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="244" cy="235" fill="url('#vista-parcial-precio-7')" id="b-60"/>
												<text id="txt-b-60" x="244" y="236" class="t1" text-anchor="middle" alignment-baseline="middle">60</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="273" cy="216" fill="url('#vista-parcial-precio-7')" id="b-58"/>
												<text id="txt-b-58" x="273" y="217" class="t1" text-anchor="middle" alignment-baseline="middle">58</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="291" cy="204" fill="url('#vista-parcial-precio-7')" id="b-56"/>
												<text id="txt-b-56" x="291" y="205" class="t1" text-anchor="middle" alignment-baseline="middle">56</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="309" cy="192" fill="url('#vista-parcial-precio-7')" id="b-54"/>
												<text id="txt-b-54" x="309" y="193" class="t1" text-anchor="middle" alignment-baseline="middle">54</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="327" cy="180" fill="url('#vista-parcial-precio-7')" id="b-52"/>
												<text id="txt-b-52" x="327" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">52</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="345" cy="168" fill="url('#vista-parcial-precio-7')" id="b-50"/>
												<text id="txt-b-50" x="345" y="169" class="t1" text-anchor="middle" alignment-baseline="middle">50</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="363" cy="156" fill="url('#vista-parcial-precio-7')" id="b-48"/>
												<text id="txt-b-48" x="363" y="157" class="t1" text-anchor="middle" alignment-baseline="middle">48</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="390" cy="140" fill="url('#vista-parcial-precio-7')" id="b-46"/>
												<text id="txt-b-46" x="390" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">46</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="409" cy="130" fill="url('#vista-parcial-precio-7')" id="b-44"/>
												<text id="txt-b-44" x="409" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">44</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="426" cy="118" fill="url('#vista-parcial-precio-6')" id="b-42"/>
												<text id="txt-b-42" x="426" y="119" class="t1" text-anchor="middle" alignment-baseline="middle">42</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="443" cy="105" fill="url('#vista-parcial-precio-6')" id="b-40"/>
												<text id="txt-b-40" x="443" y="106" class="t1" text-anchor="middle" alignment-baseline="middle">40</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="460" cy="93" fill="url('#vista-parcial-precio-6')" id="b-38"/>
												<text id="txt-b-38" x="460" y="94" class="t1" text-anchor="middle" alignment-baseline="middle">38</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="477" cy="83" fill="url('#vista-parcial-precio-6')" id="b-36"/>
												<text id="txt-b-36" x="477" y="84" class="t1" text-anchor="middle" alignment-baseline="middle">36</text>
											</a>
										<text id="txt" x="142" y="305" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>

										<text id="txt" x="507" y="51" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">	
												<rect width="14" height="14" x="181" y="226" fill="url('#vista-parcial-precio-7')" id="c-46"></rect>
												<text id="txt-c-46" x="188" y="234" class="t1" text-anchor="middle" alignment-baseline="middle">46</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="198" y="216" fill="url('#vista-parcial-precio-7')" id="c-44"></rect>
												<text id="txt-c-44" x="205" y="224" class="t1" text-anchor="middle" alignment-baseline="middle">44</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="215" y="206" fill="url('#vista-parcial-precio-7')" id="c-42"></rect>
												<text id="txt-c-42" x="222" y="214" class="t1" text-anchor="middle" alignment-baseline="middle">42</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="249" y="181" fill="url('#vista-parcial-precio-7')" id="c-40"></rect>
												<text id="txt-c-40" x="256" y="189" class="t1" text-anchor="middle" alignment-baseline="middle">40</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="266" y="170" fill="url('#vista-parcial-precio-7')" id="c-38"></rect>
												<text id="txt-c-38" x="273" y="178" class="t1" text-anchor="middle" alignment-baseline="middle">38</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="283" y="159" fill="url('#vista-parcial-precio-7')" id="c-36"></rect>
												<text id="txt-c-36" x="290" y="167" class="t1" text-anchor="middle" alignment-baseline="middle">36</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="300" y="148" fill="url('#vista-parcial-precio-7')" id="c-34"></rect>
												<text id="txt-c-34" x="307" y="156" class="t1" text-anchor="middle" alignment-baseline="middle">34</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="317" y="137" fill="url('#vista-parcial-precio-7')" id="c-32"></rect>
												<text id="txt-c-32" x="324" y="145" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="334" y="126" fill="url('#vista-parcial-precio-7')" id="c-30"></rect>
												<text id="txt-c-30" x="341" y="134" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="368" y="106" fill="url('#vista-parcial-precio-7')" id="c-28"></rect>
												<text id="txt-c-28" x="375" y="114" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="385" y="96" fill="url('#vista-parcial-precio-7')" id="c-26"></rect>
												<text id="txt-c-26" x="392" y="104" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="402" y="86" fill="url('#vista-parcial-precio-7')" id="c-24"></rect>
												<text id="txt-c-24" x="409" y="94" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="426" cy="83" fill="url('#vista-parcial-precio-7')" id="c-22"/>
												<text id="txt-c-22" x="426" y="84" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="443" cy="73" fill="url('#vista-parcial-precio-5')" id="c-20"/>
												<text id="txt-c-20" x="443" y="74" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="460" cy="63" fill="url('#vista-parcial-precio-5')" id="c-18"/>
												<text id="txt-c-18" x="460" y="64" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
											</a>
										<text id="txt" x="170" y="244" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--3 PISO DERECHA-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">BALCON 3° Piso</text>
										<text x="346" y="0" class="t3" alignment-baseline="middle">(DERECHA)</text>
									</g>
									<g id="balcon-der">
										<text id="txt" x="200" y="101" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="595" cy="360" fill="url('#vista-parcial-precio-5')" id="a-87"/>
												<text id="txt-a-87" x="595" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">87</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="580" cy="350" fill="url('#vista-parcial-precio-5')" id="a-85"/>
												<text id="txt-a-85" x="580" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">85</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="565" cy="340" fill="url('#vista-parcial-precio-5')" id="a-83"/>
												<text id="txt-a-83" x="565" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">83</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="550" cy="330" fill="url('#vista-parcial-precio-5')" id="a-81"/>
												<text id="txt-a-81" x="550" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">81</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="535" cy="320" fill="url('#vista-parcial-precio-5')" id="a-79"/>
												<text id="txt-a-79" x="535" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">79</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="520" cy="310" fill="url('#vista-parcial-precio-6')" id="a-77"/>
												<text id="txt-a-77" x="520" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">77</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="505" cy="300" fill="url('#vista-parcial-precio-6')" id="a-75"/>
												<text id="txt-a-75" x="505" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">75</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="490" cy="290" fill="url('#vista-parcial-precio-6')" id="a-73"/>
												<text id="txt-a-73" x="490" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">73</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="475" cy="280" fill="url('#vista-parcial-precio-6')" id="a-71"/>
												<text id="txt-a-71" x="475" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">71</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="460" cy="270" fill="url('#vista-parcial-precio-6')" id="a-69"/>
												<text id="txt-a-69" x="460" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">69</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="445" cy="260" fill="url('#vista-parcial-precio-6')" id="a-67"/>
												<text id="txt-a-67" x="445" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">67</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="430" cy="250" fill="url('#vista-parcial-precio-6')" id="a-65"/>
												<text id="txt-a-65" x="430" y="251" class="t1" text-anchor="middle" alignment-baseline="middle">65</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="415" cy="240" fill="url('#vista-parcial-precio-6')" id="a-63"/>
												<text id="txt-a-63" x="415" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">63</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="400" cy="230" fill="url('#vista-parcial-precio-6')" id="a-61"/>
												<text id="txt-a-61" x="400" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">61</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="385" cy="220" fill="url('#vista-parcial-precio-6')" id="a-59"/>
												<text id="txt-a-59" x="385" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">59</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">	
												<circle r="8" cx="370" cy="210" fill="url('#vista-parcial-precio-6')" id="a-57"/>
												<text id="txt-a-57" x="370" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">57</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="355" cy="200" fill="url('#vista-parcial-precio-6')" id="a-55"/>
												<text id="txt-a-55" x="355" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">55</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="340" cy="190" fill="url('#vista-parcial-precio-6')" id="a-53"/>
												<text id="txt-a-53" x="340" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">53</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="325" cy="180" fill="url('#vista-parcial-precio-6')" id="a-51"/>
												<text id="txt-a-51" x="325" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">51</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="310" cy="170" fill="url('#vista-parcial-precio-4')" id="a-49"/>
												<text id="txt-a-49" x="310" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">49</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="295" cy="160" fill="url('#vista-parcial-precio-4')" id="a-47"/>
												<text id="txt-a-47" x="295" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">47</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="280" cy="150" fill="url('#vista-parcial-precio-7')" id="a-45"/>
												<text id="txt-a-45" x="280" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">45</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="265" cy="140" fill="url('#vista-parcial-precio-7')" id="a-43"/>
												<text id="txt-a-43" x="265" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">43</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="250" cy="130" fill="url('#vista-parcial-precio-7')" id="a-41"/>
												<text id="txt-a-41" x="250" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">41</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="235" cy="120" fill="url('#vista-parcial-precio-7')" id="a-39"/>
												<text id="txt-a-39" x="235" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">39</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="220" cy="110" fill="url('#vista-parcial-precio-7')" id="a-37"/>
												<text id="txt-a-37" x="220" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">37</text>
											</a>
										<text id="txt" x="615" y="375" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>

										<text id="txt" x="200" y="75" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="547" cy="293" fill="url('#vista-parcial-precio-7')" id="b-73"/>
												<text id="txt-b-73" x="547" y="294" class="t1" text-anchor="middle" alignment-baseline="middle">73</text>	
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="530" cy="281" fill="url('#vista-parcial-precio-7')" id="b-71"/>
												<text id="txt-b-71" x="530" y="282" class="t1" text-anchor="middle" alignment-baseline="middle">71</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="513" cy="269" fill="url('#vista-parcial-precio-7')" id="b-69"/>
												<text id="txt-b-69" x="513" y="270" class="t1" text-anchor="middle" alignment-baseline="middle">69</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="496" cy="259" fill="url('#vista-parcial-precio-7')" id="b-67"/>
												<text id="txt-b-67" x="496" y="260" class="t1" text-anchor="middle" alignment-baseline="middle">67</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="479" cy="247" fill="url('#vista-parcial-precio-7')" id="b-65"/>
												<text id="txt-b-65" x="479" y="248" class="t1" text-anchor="middle" alignment-baseline="middle">65</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="461" cy="235" fill="url('#vista-parcial-precio-7')" id="b-63"/>
												<text id="txt-b-63" x="461" y="236" class="t1" text-anchor="middle" alignment-baseline="middle">63</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="431" cy="216" fill="url('#vista-parcial-precio-7')" id="b-61"/>
												<text id="txt-b-61" x="431" y="217" class="t1" text-anchor="middle" alignment-baseline="middle">61</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="414" cy="204" fill="url('#vista-parcial-precio-7')" id="b-59"/>
												<text id="txt-b-59" x="414" y="205" class="t1" text-anchor="middle" alignment-baseline="middle">59</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="396" cy="192" fill="url('#vista-parcial-precio-7')" id="b-57"/>
												<text id="txt-b-57" x="396" y="193" class="t1" text-anchor="middle" alignment-baseline="middle">57</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="376" cy="180" fill="url('#vista-parcial-precio-7')" id="b-55"/>
												<text id="txt-b-55" x="376" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">55</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="358" cy="168" fill="url('#vista-parcial-precio-7')" id="b-53"/>
												<text id="txt-b-53" x="358" y="169" class="t1" text-anchor="middle" alignment-baseline="middle">53</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="339" cy="156" fill="url('#vista-parcial-precio-7')" id="b-51"/>
												<text id="txt-b-51" x="339" y="157" class="t1" text-anchor="middle" alignment-baseline="middle">51</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="313" cy="140" fill="url('#vista-parcial-precio-7')" id="b-49"/>
												<text id="txt-b-49" x="313" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">49</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="296" cy="130" fill="url('#vista-parcial-precio-7')" id="b-47"/>
												<text id="txt-b-47" x="296" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">47</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="279" cy="118" fill="url('#vista-parcial-precio-6')" id="b-45"/>
												<text id="txt-b-45" x="279" y="119" class="t1" text-anchor="middle" alignment-baseline="middle">45</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="262" cy="105" fill="url('#vista-parcial-precio-6')" id="b-43"/>
												<text id="txt-b-43" x="262" y="106" class="t1" text-anchor="middle" alignment-baseline="middle">43</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="245" cy="93" fill="url('#vista-parcial-precio-6')" id="b-41"/>
												<text id="txt-b-41" x="245" y="94" class="t1" text-anchor="middle" alignment-baseline="middle">41</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="228" cy="83" fill="url('#vista-parcial-precio-6')" id="b-39"/>
												<text id="txt-b-39" x="228" y="84" class="t1" text-anchor="middle" alignment-baseline="middle">39</text>
											</a>
										<text id="txt" x="562" y="305" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>

										<text id="txt" x="200" y="51" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">	
												<rect width="14" height="14" x="510" y="226" fill="url('#vista-parcial-precio-7')" id="c-45"></rect>
												<text id="txt-c-45" x="517" y="234" class="t1" text-anchor="middle" alignment-baseline="middle">45</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="493" y="216" fill="url('#vista-parcial-precio-7')" id="c-43"></rect>
												<text id="txt-c-43" x="500" y="224" class="t1" text-anchor="middle" alignment-baseline="middle">43</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="476" y="206" fill="url('#vista-parcial-precio-7')" id="c-41"></rect>
												<text id="txt-c-41" x="483" y="214" class="t1" text-anchor="middle" alignment-baseline="middle">41</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="442" y="181" fill="url('#vista-parcial-precio-7')" id="c-39"></rect>
												<text id="txt-c-39" x="449" y="189" class="t1" text-anchor="middle" alignment-baseline="middle">39</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="425" y="170" fill="url('#vista-parcial-precio-7')" id="c-37"></rect>
												<text id="txt-c-37" x="432" y="178" class="t1" text-anchor="middle" alignment-baseline="middle">37</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="408" y="159" fill="url('#vista-parcial-precio-7')" id="c-35"></rect>
												<text id="txt-c-35" x="415" y="167" class="t1" text-anchor="middle" alignment-baseline="middle">35</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="391" y="148" fill="url('#vista-parcial-precio-7')" id="c-33"></rect>
												<text id="txt-c-33" x="398" y="156" class="t1" text-anchor="middle" alignment-baseline="middle">33</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="374" y="137" fill="url('#vista-parcial-precio-7')" id="c-31"></rect>
												<text id="txt-c-31" x="381" y="145" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="357" y="127" fill="url('#vista-parcial-precio-7')" id="c-29"></rect>
												<text id="txt-c-29" x="364" y="135" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="323" y="106" fill="url('#vista-parcial-precio-7')" id="c-27"></rect>
												<text id="txt-c-27" x="330" y="114" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="306" y="96" fill="url('#vista-parcial-precio-7')" id="c-25"></rect>
												<text id="txt-c-25" x="313" y="104" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="14" height="14" x="289" y="86" fill="url('#vista-parcial-precio-7')" id="c-23"></rect>
												<text id="txt-c-23" x="296" y="94" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="279" cy="83" fill="url('#vista-parcial-precio-7')" id="c-21"/>
												<text id="txt-c-21" x="279" y="84" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="262" cy="73" fill="url('#vista-parcial-precio-5')" id="c-19"/>
												<text id="txt-c-19" x="262" y="74" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="8" cx="245" cy="63" fill="url('#vista-parcial-precio-5')" id="c-17"/>
												<text id="txt-c-17" x="245" y="64" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
											</a>
										<text id="txt" x="537" y="248" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--2 PISO CENTRAL-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">PALCOS 2° Piso</text>
										<text x="325" y="0" class="t3" alignment-baseline="middle">(FRONTAL P.17 al P.21)</text>
									</g>
									<g id="palco-18">
										<text id="txt" x="80" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.18</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="50" cy="110" class="precio-gold" id="p18-1"/>
											<text id="txt-p18-1" x="50" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="70" cy="110" class="precio-gold" id="p18-2"/>
											<text id="txt-p18-2" x="70" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="110" class="precio-gold" id="p18-3"/>
											<text id="txt-p18-3" x="110" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="50" cy="90" class="precio-1" id="p18-4"/>
											<text id="txt-p18-4" x="50" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="70" cy="90" class="precio-1" id="p18-5"/>
											<text id="txt-p18-5" x="70" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="90" class="precio-1" id="p18-6"/>
											<text id="txt-p18-6" x="90" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="90" class="precio-1" id="p18-7"/>
											<text id="txt-p18-7" x="110" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="50" cy="70" class="precio-2" id="p18-8"/>
											<text id="txt-p18-8" x="50" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-20">
										<text id="txt" x="190" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.20</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="110" class="precio-gold" id="p20-1"/>
											<text id="txt-p20-1" x="140" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="110" class="precio-gold" id="p20-2"/>
											<text id="txt-p20-2" x="160" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="110" class="precio-gold" id="p20-3"/>
											<text id="txt-p20-3" x="180" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="110" class="precio-gold" id="p20-4"/>
											<text id="txt-p20-4" x="210" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="110" class="precio-gold" id="p20-5"/>
											<text id="txt-p20-5" x="230" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="110" class="precio-gold" id="p20-6"/>
											<text id="txt-p20-6" x="250" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="110" class="precio-gold" id="p20-7"/>
											<text id="txt-p20-7" x="270" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="90" class="precio-1" id="p20-8"/>
											<text id="txt-p20-8" x="140" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="90" class="precio-1" id="p20-9"/>
											<text id="txt-p20-9" x="160" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="90" class="precio-1" id="p20-10"/>
											<text id="txt-p20-10" x="180" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="90" class="precio-1" id="p20-11"/>
											<text id="txt-p20-11" x="210" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="90" class="precio-1" id="p20-12"/>
											<text id="txt-p20-12" x="230" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="90" class="precio-1" id="p20-13"/>
											<text id="txt-p20-13" x="250" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="90" class="precio-1" id="p20-14"/>
											<text id="txt-p20-14" x="270" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="70" class="precio-1" id="p20-15"/>
											<text id="txt-p20-15" x="210" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="70" class="precio-1" id="p20-16"/>
											<text id="txt-p20-16" x="230" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="70" class="precio-1" id="p20-17"/>
											<text id="txt-p20-17" x="250" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="70" class="precio-1" id="p20-18"/>
											<text id="txt-p20-18" x="270" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
									</g>
									<g id="palco-21">
										<text id="txt" x="380" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.21</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="110" class="precio-gold" id="p21-9"/>
											<text id="txt-p21-9" x="300" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="110" class="precio-gold" id="p21-8"/>
											<text id="txt-p21-8" x="320" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="110" class="precio-gold" id="p21-7"/>
											<text id="txt-p21-7" x="340" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="110" class="precio-gold" id="p21-6"/>
											<text id="txt-p21-6" x="360" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="110" class="precio-gold" id="p21-5"/>
											<text id="txt-p21-5" x="380" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="110" class="precio-gold" id="p21-4"/>
											<text id="txt-p21-4" x="400" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="110" class="precio-gold" id="p21-3"/>
											<text id="txt-p21-3" x="420" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="110" class="precio-gold" id="p21-2"/>
											<text id="txt-p21-2" x="440" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="110" class="precio-gold" id="p21-1"/>
											<text id="txt-p21-1" x="460" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="90" class="precio-1" id="p21-18"/>
											<text id="txt-p21-18" x="300" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="90" class="precio-1" id="p21-17"/>
											<text id="txt-p21-17" x="320" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="90" class="precio-1" id="p21-16"/>
											<text id="txt-p21-16" x="340" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="90" class="precio-1" id="p21-15"/>
											<text id="txt-p21-15" x="360" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="90" class="precio-1" id="p21-14"/>
											<text id="txt-p21-14" x="380" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="90" class="precio-1" id="p21-13"/>
											<text id="txt-p21-13" x="400" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="90" class="precio-1" id="p21-12"/>
											<text id="txt-p21-12" x="420" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="90" class="precio-1" id="p21-11"/>
											<text id="txt-p21-11" x="440" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="90" class="precio-1" id="p21-10"/>
											<text id="txt-p21-10" x="460" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="70" class="precio-1" id="p21-26"/>
											<text id="txt-p21-26" x="300" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="70" class="precio-1" id="p21-25"/>
											<text id="txt-p21-25" x="320" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="70" class="precio-1" id="p21-24"/>
											<text id="txt-p21-24" x="340" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="70" class="precio-1" id="p21-23"/>
											<text id="txt-p21-23" x="360" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="70" class="precio-1" id="p21-22"/>
											<text id="txt-p21-22" x="400" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="70" class="precio-1" id="p21-21"/>
											<text id="txt-p21-21" x="420" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="70" class="precio-1" id="p21-20"/>
											<text id="txt-p21-20" x="440" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="70" class="precio-1" id="p21-19"/>
											<text id="txt-p21-19" x="460" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
									</g>
									<g id="palco-19">
										<text id="txt" x="570" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.19</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="110" class="precio-gold" id="p19-7"/>
											<text id="txt-p19-7" x="490" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="110" class="precio-gold" id="p19-6"/>
											<text id="txt-p19-6" x="510" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="110" class="precio-gold" id="p19-5"/>
											<text id="txt-p19-5" x="530" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="110" class="precio-gold" id="p19-4"/>
											<text id="txt-p19-4" x="550" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="110" class="precio-gold" id="p19-3"/>
											<text id="txt-p19-3" x="580" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="110" class="precio-gold" id="p19-2"/>
											<text id="txt-p19-2" x="600" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="620" cy="110" class="precio-gold" id="p19-1"/>
											<text id="txt-p19-1" x="620" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="90" class="precio-1" id="p19-14"/>
											<text id="txt-p19-14" x="490" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="90" class="precio-1" id="p19-13"/>
											<text id="txt-p19-13" x="510" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="90" class="precio-1" id="p19-12"/>
											<text id="txt-p19-12" x="530" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="90" class="precio-1" id="p19-11"/>
											<text id="txt-p19-11" x="550" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="90" class="precio-1" id="p19-10"/>
											<text id="txt-p19-10" x="580" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="90" class="precio-1" id="p19-9"/>
											<text id="txt-p19-9" x="600" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="620" cy="90" class="precio-1" id="p19-8"/>
											<text id="txt-p19-8" x="620" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="70" class="precio-1" id="p19-18"/>
											<text id="txt-p19-18" x="490" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="70" class="precio-1" id="p19-17"/>
											<text id="txt-p19-17" x="510" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="70" class="precio-1" id="p19-16"/>
											<text id="txt-p19-16" x="530" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="70" class="precio-1" id="p19-15"/>
											<text id="txt-p19-15" x="550" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
									</g>
									<g id="palco-17">
										<text id="txt" x="670" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.17</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="110" class="precio-gold" id="p17-3"/>
											<text id="txt-p17-3" x="650" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="110" class="precio-gold" id="p17-2"/>
											<text id="txt-p17-2" x="670" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="690" cy="110" class="precio-gold" id="p17-1"/>
											<text id="txt-p17-1" x="690" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="90" class="precio-1" id="p17-6"/>
											<text id="txt-p17-6" x="650" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="90" class="precio-1" id="p17-5"/>
											<text id="txt-p17-5" x="670" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="690" cy="90" class="precio-1" id="p17-4"/>
											<text id="txt-p17-4" x="690" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="70" class="precio-2" id="p17-8"/>
											<text id="txt-p17-8" x="650" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="690" cy="70" class="precio-2" id="p17-7"/>
											<text id="txt-p17-7" x="690" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--2 PISO IZQUIERDO-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">PALCOS 2° Piso</text>
										<text x="323" y="0" class="t3" alignment-baseline="middle">(IZQUIERDA P.2 al P.16)</text>
									</g>
									<g id="palco-2">
										<text id="txt" x="70" y="290" class="t2" text-anchor="middle" alignment-baseline="middle">P.2</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="10" cy="420" fill="url('#vista-parcial-precio-3')" id="p2-1"/>
											<text id="txt-p2-1" x="10" y="421" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="25" cy="410" fill="url('#vista-parcial-precio-3')" id="p2-2"/>
											<text id="txt-p2-2" x="25" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="40" cy="400" fill="url('#vista-parcial-precio-3')" id="p2-3"/>
											<text id="txt-p2-3" x="40" y="401" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="55" cy="390" fill="url('#vista-parcial-precio-3')" id="p2-4"/>
											<text id="txt-p2-4" x="55" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="70" cy="380" fill="url('#vista-parcial-precio-3')" id="p2-5"/>
											<text id="txt-p2-5" x="70" y="381" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="85" cy="370" fill="url('#vista-parcial-precio-3')" id="p2-6"/>
											<text id="txt-p2-6" x="85" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="100" cy="360" fill="url('#vista-parcial-precio-3')" id="p2-7"/>
											<text id="txt-p2-7" x="100" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="15" cy="390" fill="url('#vista-parcial-precio-4')" id="p2-8"/>
											<text id="txt-p2-8" x="15" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="30" cy="380" fill="url('#vista-parcial-precio-4')" id="p2-9"/>
											<text id="txt-p2-9" x="30" y="381" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="45" cy="370" fill="url('#vista-parcial-precio-4')" id="p2-10"/>
											<text id="txt-p2-10" x="45" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="60" cy="360" fill="url('#vista-parcial-precio-4')" id="p2-11"/>
											<text id="txt-p2-11" x="60" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="75" cy="350" fill="url('#vista-parcial-precio-4')" id="p2-12"/>
											<text id="txt-p2-12" x="75" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="340" fill="url('#vista-parcial-precio-4')" id="p2-13"/>
											<text id="txt-p2-13" x="90" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
									</g>
									<g id="palco-4">
										<text id="txt" x="120" y="260" class="t2" text-anchor="middle" alignment-baseline="middle">P.4</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="340" fill="url('#vista-parcial-precio-5')" id="p4-1"/>
											<text id="txt-p4-1" x="130" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="145" cy="330" fill="url('#vista-parcial-precio-5')" id="p4-2"/>
											<text id="txt-p4-2" x="145" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="320" fill="url('#vista-parcial-precio-5')" id="p4-3"/>
											<text id="txt-p4-3" x="160" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="120" cy="320" fill="url('#vista-parcial-precio-5')" id="p4-4"/>
											<text id="txt-p4-4" x="120" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="135" cy="310" fill="url('#vista-parcial-precio-5')" id="p4-5"/>
											<text id="txt-p4-5" x="135" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="300" fill="url('#vista-parcial-precio-5')" id="p4-6"/>
											<text id="txt-p4-6" x="150" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="280" fill="url('#vista-parcial-precio-6')" id="p4-7"/>
											<text id="txt-p4-7" x="140" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="palco-6">
										<text id="txt" x="180" y="220" class="t2" text-anchor="middle" alignment-baseline="middle">P.6</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="300" fill="url('#vista-parcial-precio-5')" id="p6-1"/>
											<text id="txt-p6-1" x="190" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="205" cy="290" fill="url('#vista-parcial-precio-5')" id="p6-2"/>
											<text id="txt-p6-2" x="205" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="280" fill="url('#vista-parcial-precio-5')" id="p6-3"/>
											<text id="txt-p6-3" x="220" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="280" fill="url('#vista-parcial-precio-5')" id="p6-4"/>
											<text id="txt-p6-4" x="180" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="195" cy="270" fill="url('#vista-parcial-precio-5')" id="p6-5"/>
											<text id="txt-p6-5" x="195" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="260" fill="url('#vista-parcial-precio-5')" id="p6-6"/>
											<text id="txt-p6-6" x="210" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="260" fill="url('#vista-parcial-precio-6')" id="p6-7"/>
											<text id="txt-p6-7" x="170" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="240" fill="url('#vista-parcial-precio-6')" id="p6-8"/>
											<text id="txt-p6-8" x="200" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-8">
										<text id="txt" x="240" y="180" class="t2" text-anchor="middle" alignment-baseline="middle">P.8</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="260" fill="url('#vista-parcial-precio-3')" id="p8-1"/>
											<text id="txt-p8-1" x="250" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="265" cy="250" fill="url('#vista-parcial-precio-3')" id="p8-2"/>
											<text id="txt-p8-2" x="265" y="251" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="240" fill="url('#vista-parcial-precio-3')" id="p8-3"/>
											<text id="txt-p8-3" x="280" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="240" fill="url('#vista-parcial-precio-4')" id="p8-4"/>
											<text id="txt-p8-4" x="240" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="255" cy="230" fill="url('#vista-parcial-precio-4')" id="p8-5"/>
											<text id="txt-p8-5" x="255" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="220" fill="url('#vista-parcial-precio-4')" id="p8-6"/>
											<text id="txt-p8-6" x="270" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="220" fill="url('#vista-parcial-precio-6')" id="p8-7"/>
											<text id="txt-p8-7" x="230" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="200" fill="url('#vista-parcial-precio-6')" id="p8-8"/>
											<text id="txt-p8-8" x="260" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-10">
										<text id="txt" x="305" y="140" class="t2" text-anchor="middle" alignment-baseline="middle">P.10</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="220" fill="url('#vista-parcial-precio-3')" id="p10-1"/>
											<text id="txt-p10-1" x="310" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="325" cy="210" fill="url('#vista-parcial-precio-3')" id="p10-2"/>
											<text id="txt-p10-2" x="325" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="200" fill="url('#vista-parcial-precio-3')" id="p10-3"/>
											<text id="txt-p10-3" x="340" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="200" fill="url('#vista-parcial-precio-4')" id="p10-4"/>
											<text id="txt-p10-4" x="300" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="315" cy="190" fill="url('#vista-parcial-precio-4')" id="p10-5"/>
											<text id="txt-p10-5" x="315" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="180" fill="url('#vista-parcial-precio-4')" id="p10-6"/>
											<text id="txt-p10-6" x="330" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="180" fill="url('#vista-parcial-precio-6')" id="p10-7"/>
											<text id="txt-p10-7" x="290" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="325" cy="160" fill="url('#vista-parcial-precio-6')" id="p10-8"/>
											<text id="txt-p10-8" x="325" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-12">
										<text id="txt" x="360" y="100" class="t2" text-anchor="middle" alignment-baseline="middle">P.12</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="370" cy="180" class="precio-3" id="p12-1"/>
											<text id="txt-p12-1" x="370" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="385" cy="170" class="precio-3" id="p12-2"/>
											<text id="txt-p12-2" x="385" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="160" class="precio-3" id="p12-3"/>
											<text id="txt-p12-3" x="400" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="160" class="precio-4" id="p12-4"/>
											<text id="txt-p12-4" x="360" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="375" cy="150" class="precio-4" id="p12-5"/>
											<text id="txt-p12-5" x="375" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="140" class="precio-4" id="p12-6"/>
											<text id="txt-p12-6" x="390" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="140" class="precio-6" id="p12-7"/>
											<text id="txt-p12-7" x="350" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="120" class="precio-4" id="p12-8"/>
											<text id="txt-p12-8" x="380" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-14">
										<text id="txt" x="420" y="60" class="t2" text-anchor="middle" alignment-baseline="middle">P.14</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="140" class="precio-1" id="p14-1"/>
											<text id="txt-p14-1" x="430" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="445" cy="130" class="precio-1" id="p14-2"/>
											<text id="txt-p14-2" x="445" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="120" class="precio-1" id="p14-3"/>
											<text id="txt-p14-3" x="460" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="120" class="precio-4" id="p14-4"/>
											<text id="txt-p14-4" x="420" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="435" cy="110" class="precio-1" id="p14-5"/>
											<text id="txt-p14-5" x="435" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="100" class="precio-1" id="p14-6"/>
											<text id="txt-p14-6" x="450" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="100" class="precio-4" id="p14-7"/>
											<text id="txt-p14-7" x="410" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="80" class="precio-1" id="p14-8"/>
											<text id="txt-p14-8" x="440" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-16">
										<text id="txt" x="530" y="11" class="t2" text-anchor="middle" alignment-baseline="middle">P.16</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="90" class="precio-gold" id="p16-1"/>
											<text id="txt-p16-1" x="500" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="80" class="precio-gold" id="p16-2"/>
											<text id="txt-p16-2" x="520" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="75" class="precio-gold" id="p16-3"/>
											<text id="txt-p16-3" x="540" y="76" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="70" class="precio-gold" id="p16-4"/>
											<text id="txt-p16-4" x="560" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="495" cy="70" class="precio-1" id="p16-5"/>
											<text id="txt-p16-5" x="495" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="535" cy="55" class="precio-1" id="p16-6"/>
											<text id="txt-p16-6" x="535" y="56" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="555" cy="50" class="precio-1" id="p16-7"/>
											<text id="txt-p16-7" x="555" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="30" class="precio-2" id="p16-8"/>
											<text id="txt-p16-8" x="550" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--2 PISO DERECHA-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">PALCOS 2° Piso</text>
										<text x="323" y="0" class="t3" alignment-baseline="middle">(DERECHA P.1 al P.15)</text>
									</g>
									<g id="palco-1">
										<text id="txt" x="680" y="300" class="t2" text-anchor="middle" alignment-baseline="middle">P.1</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="730" cy="420" fill="url('#vista-parcial-precio-3')" id="p1-1"/>
											<text id="txt-p1-1" x="730" y="421" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="715" cy="410" fill="url('#vista-parcial-precio-3')" id="p1-2"/>
											<text id="txt-p1-2" x="715" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="700" cy="400" fill="url('#vista-parcial-precio-3')" id="p1-3"/>
											<text id="txt-p1-3" x="700" y="401" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="685" cy="390" fill="url('#vista-parcial-precio-3')" id="p1-4"/>
											<text id="txt-p1-4" x="685" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="380" fill="url('#vista-parcial-precio-3')" id="p1-5"/>
											<text id="txt-p1-5" x="670" y="381" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="655" cy="370" fill="url('#vista-parcial-precio-3')" id="p1-6"/>
											<text id="txt-p1-6" x="655" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="640" cy="360" fill="url('#vista-parcial-precio-3')" id="p1-7"/>
											<text id="txt-p1-7" x="640" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="725" cy="390" fill="url('#vista-parcial-precio-4')" id="p1-8"/>
											<text id="txt-p1-8" x="725" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="710" cy="380" fill="url('#vista-parcial-precio-4')" id="p1-9"/>
											<text id="txt-p1-9" x="710" y="381" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="695" cy="370" fill="url('#vista-parcial-precio-4')" id="p1-10"/>
											<text id="txt-p1-10" x="695" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="680" cy="360" fill="url('#vista-parcial-precio-4')" id="p1-11"/>
											<text id="txt-p1-11" x="680" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="340" fill="url('#vista-parcial-precio-4')" id="p1-12"/>
											<text id="txt-p1-12" x="650" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="660" cy="320" fill="url('#vista-parcial-precio-4')" id="p1-13"/>
											<text id="txt-p1-13" x="660" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
									</g>
									<g id="palco-3">
										<text id="txt" x="620" y="260" class="t2" text-anchor="middle" alignment-baseline="middle">P.3</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="340" fill="url('#vista-parcial-precio-5')" id="p3-1"/>
											<text id="txt-p3-1" x="610" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="595" cy="330" fill="url('#vista-parcial-precio-5')" id="p3-2"/>
											<text id="txt-p3-2" x="595" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="320" fill="url('#vista-parcial-precio-5')" id="p3-3"/>
											<text id="txt-p3-3" x="580" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="620" cy="320" fill="url('#vista-parcial-precio-5')" id="p3-4"/>
											<text id="txt-p3-4" x="620" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="605" cy="310" fill="url('#vista-parcial-precio-5')" id="p3-5"/>
											<text id="txt-p3-5" x="605" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="300" fill="url('#vista-parcial-precio-5')" id="p3-6"/>
											<text id="txt-p3-6" x="590" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="280" fill="url('#vista-parcial-precio-6')" id="p3-7"/>
											<text id="txt-p3-7" x="600" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="palco-5">
										<text id="txt" x="560" y="220" class="t2" text-anchor="middle" alignment-baseline="middle">P.5</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="300" fill="url('#vista-parcial-precio-5')" id="p5-1"/>
											<text id="txt-p5-1" x="550" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="535" cy="290" fill="url('#vista-parcial-precio-5')" id="p5-2"/>
											<text id="txt-p5-2" x="535" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="280" fill="url('#vista-parcial-precio-5')" id="p5-3"/>
											<text id="txt-p5-3" x="520" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="280" fill="url('#vista-parcial-precio-5')" id="p5-4"/>
											<text id="txt-p5-4" x="560" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="545" cy="270" fill="url('#vista-parcial-precio-5')" id="p5-5"/>
											<text id="txt-p5-5" x="545" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="260" fill="url('#vista-parcial-precio-5')" id="p5-6"/>
											<text id="txt-p5-6" x="530" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="260" fill="url('#vista-parcial-precio-6')" id="p5-7"/>
											<text id="txt-p5-7" x="570" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="240" fill="url('#vista-parcial-precio-6')" id="p5-8"/>
											<text id="txt-p5-8" x="540" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-7">
										<text id="txt" x="505" y="180" class="t2" text-anchor="middle" alignment-baseline="middle">P.7</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="260" fill="url('#vista-parcial-precio-3')" id="p7-1"/>
											<text id="txt-p7-1" x="490" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="475" cy="250" fill="url('#vista-parcial-precio-3')" id="p7-2"/>
											<text id="txt-p7-2" x="475" y="251" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="240" fill="url('#vista-parcial-precio-3')" id="p7-3"/>
											<text id="txt-p7-3" x="460" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="505" cy="240" fill="url('#vista-parcial-precio-4')" id="p7-4"/>
											<text id="txt-p7-4" x="505" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="230" fill="url('#vista-parcial-precio-4')" id="p7-5"/>
											<text id="txt-p7-5" x="490" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="475" cy="220" fill="url('#vista-parcial-precio-4')" id="p7-6"/>
											<text id="txt-p7-6" x="475" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="515" cy="220" fill="url('#vista-parcial-precio-6')" id="p7-7"/>
											<text id="txt-p7-7" x="515" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="485" cy="200" fill="url('#vista-parcial-precio-6')" id="p7-8"/>
											<text id="txt-p7-8" x="485" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-9">
										<text id="txt" x="440" y="140" class="t2" text-anchor="middle" alignment-baseline="middle">P.9</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="220" fill="url('#vista-parcial-precio-3')" id="p9-1"/>
											<text id="txt-p9-1" x="430" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="415" cy="210" fill="url('#vista-parcial-precio-3')" id="p9-2"/>
											<text id="txt-p9-2" x="415" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="200" fill="url('#vista-parcial-precio-3')" id="p9-3"/>
											<text id="txt-p9-3" x="400" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="200" fill="url('#vista-parcial-precio-4')" id="p9-4"/>
											<text id="txt-p9-4" x="440" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="425" cy="190" fill="url('#vista-parcial-precio-4')" id="p9-5"/>
											<text id="txt-p9-5" x="425" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="180" fill="url('#vista-parcial-precio-4')" id="p9-6"/>
											<text id="txt-p9-6" x="410" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="180" fill="url('#vista-parcial-precio-6')" id="p9-7"/>
											<text id="txt-p9-7" x="450" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="160" fill="url('#vista-parcial-precio-6')" id="p9-8"/>
											<text id="txt-p9-8" x="420" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-11">
										<text id="txt" x="380" y="100" class="t2" text-anchor="middle" alignment-baseline="middle">P.11</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="370" cy="180" class="precio-3" id="p11-1"/>
											<text id="txt-p11-1" x="370" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="355" cy="170" class="precio-3" id="p11-2"/>
											<text id="txt-p11-2" x="355" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="160" class="precio-3" id="p11-3"/>
											<text id="txt-p11-3" x="340" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="160" class="precio-4" id="p11-4"/>
											<text id="txt-p11-4" x="380" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="365" cy="150" class="precio-4" id="p11-5"/>
											<text id="txt-p11-5" x="365" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="140" class="precio-4" id="p11-6"/>
											<text id="txt-p11-6" x="350" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="140" class="precio-6" id="p11-7"/>
											<text id="txt-p11-7" x="390" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="120" class="precio-4" id="p11-8"/>
											<text id="txt-p11-8" x="360" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-13">
										<text id="txt" x="320" y="60" class="t2" text-anchor="middle" alignment-baseline="middle">P.13</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="140" class="precio-1" id="p13-1"/>
											<text id="txt-p13-1" x="310" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="295" cy="130" class="precio-1" id="p13-2"/>
											<text id="txt-p13-2" x="295" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="120" class="precio-1" id="p13-3"/>
											<text id="txt-p13-3" x="280" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="120" class="precio-4" id="p13-4"/>
											<text id="txt-p13-4" x="320" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="305" cy="110" class="precio-1" id="p13-5"/>
											<text id="txt-p13-5" x="305" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="100" class="precio-1" id="p13-6"/>
											<text id="txt-p13-6" x="290" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="100" class="precio-4" id="p13-7"/>
											<text id="txt-p13-7" x="330" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="80" class="precio-1" id="p13-8"/>
											<text id="txt-p13-8" x="300" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-15">
										<text id="txt" x="210" y="11" class="t2" text-anchor="middle" alignment-baseline="middle">P.15</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="90" class="precio-gold" id="p15-1"/>
											<text id="txt-p15-1" x="240" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="80" class="precio-gold" id="p15-2"/>
											<text id="txt-p15-2" x="220" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="75" class="precio-gold" id="p15-3"/>
											<text id="txt-p15-3" x="200" y="76" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="70" class="precio-gold" id="p15-4"/>
											<text id="txt-p15-4" x="180" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="245" cy="70" class="precio-1" id="p15-5"/>
											<text id="txt-p15-5" x="245" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="225" cy="60" class="precio-1" id="p15-6"/>
											<text id="txt-p15-6" x="225" y="61" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="205" cy="55" class="precio-1" id="p15-7"/>
											<text id="txt-p15-7" x="205" y="56" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="185" cy="50" class="precio-1" id="p15-8"/>
											<text id="txt-p15-8" x="185" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="30" class="precio-2" id="p15-9"/>
											<text id="txt-p15-9" x="190" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--1 PISO CENTRAL-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">PALCOS 1° Piso</text>
										<text x="325" y="0" class="t3" alignment-baseline="middle">(FRONTAL P.17 al P.22)</text>
									</g>
									<g id="palco-18">
										<text id="txt" x="130" y="60" class="t2" text-anchor="middle" alignment-baseline="middle">P.18</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="100" cy="120" class="precio-gold" id="p18-1"/>
											<text id="txt-p18-1" x="100" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="120" cy="120" class="precio-gold" id="p18-2"/>
											<text id="txt-p18-2" x="120" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="120" class="precio-gold" id="p18-3"/>
											<text id="txt-p18-3" x="140" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="100" cy="100" class="precio-1" id="p18-4"/>
											<text id="txt-p18-4" x="100" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="120" cy="100" class="precio-1" id="p18-5"/>
											<text id="txt-p18-5" x="120" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="100" class="precio-1" id="p18-6"/>
											<text id="txt-p18-6" x="140" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="100" cy="80" class="precio-2" id="p18-7"/>
											<text id="txt-p18-7" x="100" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="palco-20">
										<text id="txt" x="210" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.20</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="110" class="precio-gold" id="p20-1"/>
											<text id="txt-p20-1" x="190" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="110" class="precio-gold" id="p20-2"/>
											<text id="txt-p20-2" x="210" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="110" class="precio-gold" id="p20-3"/>
											<text id="txt-p20-3" x="230" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="90" class="precio-1" id="p20-4"/>
											<text id="txt-p20-4" x="190" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="90" class="precio-1" id="p20-5"/>
											<text id="txt-p20-5" x="210" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="90" class="precio-1" id="p20-6"/>
											<text id="txt-p20-6" x="230" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="70" class="precio-1" id="p20-7"/>
											<text id="txt-p20-7" x="190" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="70" class="precio-1" id="p20-8"/>
											<text id="txt-p20-8" x="230" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-22">
										<text id="txt" x="300" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.22</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="110" class="precio-gold" id="p22-1"/>
											<text id="txt-p22-1" x="280" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="110" class="precio-gold" id="p22-2"/>
											<text id="txt-p22-2" x="300" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="110" class="precio-gold" id="p22-3"/>
											<text id="txt-p22-3" x="320" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="90" class="precio-1" id="p22-4"/>
											<text id="txt-p22-4" x="280" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="90" class="precio-1" id="p22-5"/>
											<text id="txt-p22-5" x="300" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="90" class="precio-1" id="p22-6"/>
											<text id="txt-p22-6" x="320" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="70" class="precio-1" id="p22-7"/>
											<text id="txt-p22-7" x="280" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="70" class="precio-1" id="p22-8"/>
											<text id="txt-p22-8" x="320" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-21">
										<text id="txt" x="470" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.21</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="110" class="precio-gold" id="p21-3"/>
											<text id="txt-p21-3" x="450" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="110" class="precio-gold" id="p21-2"/>
											<text id="txt-p21-2" x="470" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="110" class="precio-gold" id="p21-1"/>
											<text id="txt-p21-1" x="490" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="90" class="precio-1" id="p21-6"/>
											<text id="txt-p21-6" x="450" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="90" class="precio-1" id="p21-5"/>
											<text id="txt-p21-5" x="470" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="90" class="precio-1" id="p21-4"/>
											<text id="txt-p21-4" x="490" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="70" class="precio-2" id="p21-8"/>
											<text id="txt-p21-8" x="450" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="70" class="precio-2" id="p21-7"/>
											<text id="txt-p21-7" x="490" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="palco-19">
										<text id="txt" x="560" y="50" class="t2" text-anchor="middle" alignment-baseline="middle">P.19</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="110" class="precio-gold" id="p19-3"/>
											<text id="txt-p19-3" x="540" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="110" class="precio-gold" id="p19-2"/>
											<text id="txt-p19-2" x="560" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="110" class="precio-gold" id="p19-1"/>
											<text id="txt-p19-1" x="580" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="90" class="precio-1" id="p19-6"/>
											<text id="txt-p19-6" x="540" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="90" class="precio-1" id="p19-5"/>
											<text id="txt-p19-5" x="560" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="90" class="precio-1" id="p19-4"/>
											<text id="txt-p19-4" x="580" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="70" class="precio-2" id="p19-7"/>
											<text id="txt-p19-7" x="540" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="palco-17">
										<text id="txt" x="650" y="60" class="t2" text-anchor="middle" alignment-baseline="middle">P.17</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="120" class="precio-gold" id="p17-3"/>
											<text id="txt-p17-3" x="630" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="120" class="precio-gold" id="p17-2"/>
											<text id="txt-p17-2" x="650" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="120" class="precio-gold" id="p17-1"/>
											<text id="txt-p17-1" x="670" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="100" class="precio-1" id="p17-6"/>
											<text id="txt-p17-6" x="630" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="100" class="precio-1" id="p17-5"/>
											<text id="txt-p17-5" x="650" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="100" class="precio-1" id="p17-4"/>
											<text id="txt-p17-4" x="670" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="80" class="precio-2" id="p17-8"/>
											<text id="txt-p17-8" x="630" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="80" class="precio-2" id="p17-7"/>
											<text id="txt-p17-7" x="670" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--1 PISO IZQUIERDO-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">PALCOS 1° Piso</text>
										<text x="323" y="0" class="t3" alignment-baseline="middle">(IZQUIERDA P.2 al P.16)</text>
									</g>
									<g id="palco-2">
										<text id="txt" x="70" y="290" class="t2" text-anchor="middle" alignment-baseline="middle">P.2</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="10" cy="420" class="precio-1" id="p2-1"/>
											<text id="txt-p2-1" x="10" y="421" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="25" cy="410" class="precio-1" id="p2-2"/>
											<text id="txt-p2-2" x="25" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="40" cy="400" class="precio-1" id="p2-3"/>
											<text id="txt-p2-3" x="40" y="401" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="55" cy="390" class="precio-1" id="p2-4"/>
											<text id="txt-p2-4" x="55" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="70" cy="380" class="precio-1" id="p2-5"/>
											<text id="txt-p2-5" x="70" y="381" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="85" cy="370" class="precio-1" id="p2-6"/>
											<text id="txt-p2-6" x="85" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="100" cy="360" class="precio-1" id="p2-7"/>
											<text id="txt-p2-7" x="100" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="15" cy="390" fill="url('#vista-parcial-precio-3')" id="p2-8"/>
											<text id="txt-p2-8" x="15" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="30" cy="380" fill="url('#vista-parcial-precio-3')" id="p2-9"/>
											<text id="txt-p2-9" x="30" y="381" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="45" cy="370" fill="url('#vista-parcial-precio-3')" id="p2-10"/>
											<text id="txt-p2-10" x="45" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="60" cy="360" fill="url('#vista-parcial-precio-3')" id="p2-11"/>
											<text id="txt-p2-11" x="60" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="340" fill="url('#vista-parcial-precio-3')" id="p2-12"/>
											<text id="txt-p2-12" x="90" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="80" cy="320" fill="url('#vista-parcial-precio-4')" id="p2-13"/>
											<text id="txt-p2-13" x="80" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
									</g>
									<g id="palco-4">
										<text id="txt" x="120" y="260" class="t2" text-anchor="middle" alignment-baseline="middle">P.4</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="340" class="precio-1" id="p4-1"/>
											<text id="txt-p4-1" x="130" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="145" cy="330" class="precio-1" id="p4-2"/>
											<text id="txt-p4-2" x="145" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="160" cy="320" class="precio-1" id="p4-3"/>
											<text id="txt-p4-3" x="160" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="120" cy="320" fill="url('#vista-parcial-precio-3')" id="p4-4"/>
											<text id="txt-p4-4" x="120" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="135" cy="310" fill="url('#vista-parcial-precio-3')" id="p4-5"/>
											<text id="txt-p4-5" x="135" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="300" fill="url('#vista-parcial-precio-3')" id="p4-6"/>
											<text id="txt-p4-6" x="150" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="140" cy="280" fill="url('#vista-parcial-precio-4')" id="p4-7"/>
											<text id="txt-p4-7" x="140" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="palco-6">
										<text id="txt" x="180" y="220" class="t2" text-anchor="middle" alignment-baseline="middle">P.6</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="300" class="precio-1" id="p6-1"/>
											<text id="txt-p6-1" x="190" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="205" cy="290" class="precio-1" id="p6-2"/>
											<text id="txt-p6-2" x="205" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="280" class="precio-1" id="p6-3"/>
											<text id="txt-p6-3" x="220" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="180" cy="280" fill="url('#vista-parcial-precio-3')" id="p6-4"/>
											<text id="txt-p6-4" x="180" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="195" cy="270" fill="url('#vista-parcial-precio-3')" id="p6-5"/>
											<text id="txt-p6-5" x="195" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="260" fill="url('#vista-parcial-precio-3')" id="p6-6"/>
											<text id="txt-p6-6" x="210" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="260" fill="url('#vista-parcial-precio-4')" id="p6-7"/>
											<text id="txt-p6-7" x="170" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="240" fill="url('#vista-parcial-precio-4')" id="p6-8"/>
											<text id="txt-p6-8" x="200" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-8">
										<text id="txt" x="240" y="180" class="t2" text-anchor="middle" alignment-baseline="middle">P.8</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="260" class="precio-1" id="p8-1"/>
											<text id="txt-p8-1" x="250" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="265" cy="250" class="precio-1" id="p8-2"/>
											<text id="txt-p8-2" x="265" y="251" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="240" class="precio-1" id="p8-3"/>
											<text id="txt-p8-3" x="280" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="240" fill="url('#vista-parcial-precio-3')" id="p8-4"/>
											<text id="txt-p8-4" x="240" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="255" cy="230" fill="url('#vista-parcial-precio-3')" id="p8-5"/>
											<text id="txt-p8-5" x="255" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="220" fill="url('#vista-parcial-precio-3')" id="p8-6"/>
											<text id="txt-p8-6" x="270" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="220" fill="url('#vista-parcial-precio-4')" id="p8-7"/>
											<text id="txt-p8-7" x="230" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="260" cy="200" fill="url('#vista-parcial-precio-4')" id="p8-8"/>
											<text id="txt-p8-8" x="260" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-10">
										<text id="txt" x="305" y="140" class="t2" text-anchor="middle" alignment-baseline="middle">P.10</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="220" class="precio-1" id="p10-1"/>
											<text id="txt-p10-1" x="310" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="325" cy="210" class="precio-1" id="p10-2"/>
											<text id="txt-p10-2" x="325" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="200" class="precio-1" id="p10-3"/>
											<text id="txt-p10-3" x="340" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="200" fill="url('#vista-parcial-precio-3')" id="p10-4"/>
											<text id="txt-p10-4" x="300" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="315" cy="190" fill="url('#vista-parcial-precio-3')" id="p10-5"/>
											<text id="txt-p10-5" x="315" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="180" fill="url('#vista-parcial-precio-3')" id="p10-6"/>
											<text id="txt-p10-6" x="330" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="180" fill="url('#vista-parcial-precio-4')" id="p10-7"/>
											<text id="txt-p10-7" x="290" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="325" cy="160" fill="url('#vista-parcial-precio-4')" id="p10-8"/>
											<text id="txt-p10-8" x="325" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-12">
										<text id="txt" x="360" y="100" class="t2" text-anchor="middle" alignment-baseline="middle">P.12</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="370" cy="180" class="precio-1" id="p12-1"/>
											<text id="txt-p12-1" x="370" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="385" cy="170" class="precio-1" id="p12-2"/>
											<text id="txt-p12-2" x="385" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="160" class="precio-1" id="p12-3"/>
											<text id="txt-p12-3" x="400" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="160" fill="url('#vista-parcial-precio-3')" id="p12-4"/>
											<text id="txt-p12-4" x="360" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="375" cy="150" fill="url('#vista-parcial-precio-3')" id="p12-5"/>
											<text id="txt-p12-5" x="375" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="140" fill="url('#vista-parcial-precio-3')" id="p12-6"/>
											<text id="txt-p12-6" x="390" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="140" fill="url('#vista-parcial-precio-4')" id="p12-7"/>
											<text id="txt-p12-7" x="350" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="120" fill="url('#vista-parcial-precio-3')" id="p12-8"/>
											<text id="txt-p12-8" x="380" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-14">
										<text id="txt" x="420" y="60" class="t2" text-anchor="middle" alignment-baseline="middle">P.14</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="140" class="precio-1" id="p14-1"/>
											<text id="txt-p14-1" x="430" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="445" cy="130" class="precio-1" id="p14-2"/>
											<text id="txt-p14-2" x="445" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="120" class="precio-1" id="p14-3"/>
											<text id="txt-p14-3" x="460" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="120" class="precio-1" id="p14-4"/>
											<text id="txt-p14-4" x="420" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="435" cy="110" class="precio-1" id="p14-5"/>
											<text id="txt-p14-5" x="435" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="100" class="precio-1" id="p14-6"/>
											<text id="txt-p14-6" x="450" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="100" class="precio-3" id="p14-7"/>
											<text id="txt-p14-7" x="410" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="80" class="precio-2" id="p14-8"/>
											<text id="txt-p14-8" x="440" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-16">
										<text id="txt" x="530" y="11" class="t2" text-anchor="middle" alignment-baseline="middle">P.16</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="90" class="precio-gold" id="p16-1"/>
											<text id="txt-p16-1" x="500" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="80" class="precio-gold" id="p16-2"/>
											<text id="txt-p16-2" x="520" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="75" class="precio-gold" id="p16-3"/>
											<text id="txt-p16-3" x="540" y="76" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="500" cy="70" class="precio-1" id="p16-4"/>
											<text id="txt-p16-4" x="500" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="60" class="precio-1" id="p16-5"/>
											<text id="txt-p16-5" x="520" y="61" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="55" class="precio-1" id="p16-6"/>
											<text id="txt-p16-6" x="540" y="56" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="35" class="precio-2" id="p16-7"/>
											<text id="txt-p16-7" x="540" y="36" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--1 PISO DERECHA-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="00 0 750 480" width="100%" height="auto">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<g id="titulo">
										<text x="330" y="-20" class="t2" alignment-baseline="middle">PALCOS 1° Piso</text>
										<text x="323" y="0" class="t3" alignment-baseline="middle">(DERECHA P.1 al P.15)</text>
									</g>
									<g id="palco-1">
										<text id="txt" x="680" y="300" class="t2" text-anchor="middle" alignment-baseline="middle">P.1</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="730" cy="420" class="precio-1" id="p1-1"/>
											<text id="txt-p1-1" x="730" y="421" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="715" cy="410" class="precio-1" id="p1-2"/>
											<text id="txt-p1-2" x="715" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="700" cy="400" class="precio-1" id="p1-3"/>
											<text id="txt-p1-3" x="700" y="401" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="685" cy="390" class="precio-1" id="p1-4"/>
											<text id="txt-p1-4" x="685" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="380" class="precio-1" id="p1-5"/>
											<text id="txt-p1-5" x="670" y="381" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="655" cy="370" class="precio-1" id="p1-6"/>
											<text id="txt-p1-6" x="655" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="640" cy="360" class="precio-1" id="p1-7"/>
											<text id="txt-p1-7" x="640" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="725" cy="390" fill="url('#vista-parcial-precio-3')" id="p1-8"/>
											<text id="txt-p1-8" x="725" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="710" cy="380" fill="url('#vista-parcial-precio-3')" id="p1-9"/>
											<text id="txt-p1-9" x="710" y="381" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="695" cy="370" fill="url('#vista-parcial-precio-3')" id="p1-10"/>
											<text id="txt-p1-10" x="695" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="680" cy="360" fill="url('#vista-parcial-precio-3')" id="p1-11"/>
											<text id="txt-p1-11" x="680" y="361" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="340" fill="url('#vista-parcial-precio-3')" id="p1-12"/>
											<text id="txt-p1-12" x="650" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="660" cy="320" fill="url('#vista-parcial-precio-4')" id="p1-13"/>
											<text id="txt-p1-13" x="660" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
									</g>
									<g id="palco-3">
										<text id="txt" x="620" y="260" class="t2" text-anchor="middle" alignment-baseline="middle">P.3</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="340" class="precio-1" id="p3-1"/>
											<text id="txt-p3-1" x="610" y="341" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="595" cy="330" class="precio-1" id="p3-2"/>
											<text id="txt-p3-2" x="595" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="580" cy="320" class="precio-1" id="p3-3"/>
											<text id="txt-p3-3" x="580" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="620" cy="320" fill="url('#vista-parcial-precio-3')" id="p3-4"/>
											<text id="txt-p3-4" x="620" y="321" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="605" cy="310" fill="url('#vista-parcial-precio-3')" id="p3-5"/>
											<text id="txt-p3-5" x="605" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="300" fill="url('#vista-parcial-precio-3')" id="p3-6"/>
											<text id="txt-p3-6" x="590" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="600" cy="280" fill="url('#vista-parcial-precio-4')" id="p3-7"/>
											<text id="txt-p3-7" x="600" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="palco-5">
										<text id="txt" x="560" y="220" class="t2" text-anchor="middle" alignment-baseline="middle">P.5</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="300" class="precio-1" id="p5-1"/>
											<text id="txt-p5-1" x="550" y="301" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="535" cy="290" class="precio-1" id="p5-2"/>
											<text id="txt-p5-2" x="535" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="520" cy="280" class="precio-1" id="p5-3"/>
											<text id="txt-p5-3" x="520" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="560" cy="280" fill="url('#vista-parcial-precio-3')" id="p5-4"/>
											<text id="txt-p5-4" x="560" y="281" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="545" cy="270" fill="url('#vista-parcial-precio-3')" id="p5-5"/>
											<text id="txt-p5-5" x="545" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="260" fill="url('#vista-parcial-precio-3')" id="p5-6"/>
											<text id="txt-p5-6" x="530" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="260" fill="url('#vista-parcial-precio-4')" id="p5-7"/>
											<text id="txt-p5-7" x="570" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="540" cy="240" fill="url('#vista-parcial-precio-4')" id="p5-8"/>
											<text id="txt-p5-8" x="540" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-7">
										<text id="txt" x="505" y="180" class="t2" text-anchor="middle" alignment-baseline="middle">P.7</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="260" class="precio-1" id="p7-1"/>
											<text id="txt-p7-1" x="490" y="261" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="475" cy="250" class="precio-1" id="p7-2"/>
											<text id="txt-p7-2" x="475" y="251" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="460" cy="240" class="precio-1" id="p7-3"/>
											<text id="txt-p7-3" x="460" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="505" cy="240" fill="url('#vista-parcial-precio-3')" id="p7-4"/>
											<text id="txt-p7-4" x="505" y="241" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="230" fill="url('#vista-parcial-precio-3')" id="p7-5"/>
											<text id="txt-p7-5" x="490" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="475" cy="220" fill="url('#vista-parcial-precio-3')" id="p7-6"/>
											<text id="txt-p7-6" x="475" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="515" cy="220" fill="url('#vista-parcial-precio-4')" id="p7-7"/>
											<text id="txt-p7-7" x="515" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="485" cy="200" fill="url('#vista-parcial-precio-4')" id="p7-8"/>
											<text id="txt-p7-8" x="485" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-9">
										<text id="txt" x="440" y="140" class="t2" text-anchor="middle" alignment-baseline="middle">P.9</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="220" class="precio-1" id="p9-1"/>
											<text id="txt-p9-1" x="430" y="221" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="415" cy="210" class="precio-1" id="p9-2"/>
											<text id="txt-p9-2" x="415" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="400" cy="200" class="precio-1" id="p9-3"/>
											<text id="txt-p9-3" x="400" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="440" cy="200" fill="url('#vista-parcial-precio-3')" id="p9-4"/>
											<text id="txt-p9-4" x="440" y="201" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="425" cy="190" fill="url('#vista-parcial-precio-3')" id="p9-5"/>
											<text id="txt-p9-5" x="425" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="180" fill="url('#vista-parcial-precio-3')" id="p9-6"/>
											<text id="txt-p9-6" x="410" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="180" fill="url('#vista-parcial-precio-4')" id="p9-7"/>
											<text id="txt-p9-7" x="450" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="420" cy="160" fill="url('#vista-parcial-precio-4')" id="p9-8"/>
											<text id="txt-p9-8" x="420" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-11">
										<text id="txt" x="380" y="100" class="t2" text-anchor="middle" alignment-baseline="middle">P.11</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="370" cy="180" class="precio-1" id="p11-1"/>
											<text id="txt-p11-1" x="370" y="181" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="355" cy="170" class="precio-1" id="p11-2"/>
											<text id="txt-p11-2" x="355" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="340" cy="160" class="precio-1" id="p11-3"/>
											<text id="txt-p11-3" x="340" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="380" cy="160" fill="url('#vista-parcial-precio-3')" id="p11-4"/>
											<text id="txt-p11-4" x="380" y="161" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="365" cy="150" fill="url('#vista-parcial-precio-3')" id="p11-5"/>
											<text id="txt-p11-5" x="365" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="140" fill="url('#vista-parcial-precio-3')" id="p11-6"/>
											<text id="txt-p11-6" x="350" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="140" fill="url('#vista-parcial-precio-4')" id="p11-7"/>
											<text id="txt-p11-7" x="390" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="360" cy="120" fill="url('#vista-parcial-precio-3')" id="p11-8"/>
											<text id="txt-p11-8" x="360" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-13">
										<text id="txt" x="320" y="60" class="t2" text-anchor="middle" alignment-baseline="middle">P.13</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="140" class="precio-1" id="p13-1"/>
											<text id="txt-p13-1" x="310" y="141" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="295" cy="130" class="precio-1" id="p13-2"/>
											<text id="txt-p13-2" x="295" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="280" cy="120" class="precio-1" id="p13-3"/>
											<text id="txt-p13-3" x="280" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="320" cy="120" class="precio-1" id="p13-4"/>
											<text id="txt-p13-4" x="320" y="121" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="305" cy="110" class="precio-1" id="p13-5"/>
											<text id="txt-p13-5" x="305" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="100" class="precio-1" id="p13-6"/>
											<text id="txt-p13-6" x="290" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="100" class="precio-3" id="p13-7"/>
											<text id="txt-p13-7" x="330" y="101" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="300" cy="80" class="precio-2" id="p13-8"/>
											<text id="txt-p13-8" x="300" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
									</g>
									<g id="palco-15">
										<text id="txt" x="220" y="11" class="t2" text-anchor="middle" alignment-baseline="middle">P.15</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="240" cy="90" class="precio-gold" id="p15-1"/>
											<text id="txt-p15-1" x="240" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="220" cy="80" class="precio-gold" id="p15-2"/>
											<text id="txt-p15-2" x="220" y="81" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="200" cy="75" class="precio-gold" id="p15-3"/>
											<text id="txt-p15-3" x="200" y="76" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="245" cy="70" class="precio-1" id="p15-4"/>
											<text id="txt-p15-4" x="245" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="225" cy="60" class="precio-1" id="p15-5"/>
											<text id="txt-p15-5" x="225" y="61" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="205" cy="55" class="precio-1" id="p15-6"/>
											<text id="txt-p15-6" x="205" y="56" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="35" class="precio-2" id="p15-7"/>
											<text id="txt-p15-7" x="210" y="36" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="330" y="480" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
							<hr><!-- eliminar este hr-->
							<!--PLATEA-->
							<div data-zoom-on-wheel="zoom-amount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 80vh;" class="bg-light-subtle"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 30 750 480" width="100%" height="100%">
									<defs>
										<linearGradient id="vista-parcial-precio-7" >
											<stop offset="50%" stop-color="#bababaff" />
											<stop offset="0%" stop-color="#4A337D" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-6" >
											<stop offset="50%" stop-color="#6fdaadff" />
											<stop offset="0%" stop-color="#00844C" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-5" >
											<stop offset="50%" stop-color="#daddddff" />
											<stop offset="0%" stop-color="#77CEE0" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-4" >
											<stop offset="50%" stop-color="#c6cac2ff" />
											<stop offset="0%" stop-color="#80B342" />
										</linearGradient>
										<linearGradient id="vista-parcial-precio-3" >
											<stop offset="50%" stop-color="#b4b1b4ff" />
											<stop offset="0%" stop-color="#A0579F" />
										</linearGradient>
									</defs>
									<!-- <g id="titulo">
										<text x="340" y="-5" class="t2" alignment-baseline="middle">PLATEA</text>
									</g> -->
									<g id="u-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="10" class="precio-2" id="u-12"/>
											<text id="txt-u-12" x="250" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="10" class="precio-2" id="u-10"/>
											<text id="txt-u-10" x="270" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="10" class="precio-2" id="u-8"/>
											<text id="txt-u-8" x="290" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="10" class="precio-2" id="u-6"/>
											<text id="txt-u-6" x="310" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="10" class="precio-2" id="u-4"/>
											<text id="txt-u-4" x="330" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="10" class="precio-2" id="u-2"/>
											<text id="txt-u-2" x="350" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="11" class="t2" text-anchor="middle" alignment-baseline="middle">U</text>
									</g>
									<g id="u-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="10" class="precio-2" id="u-11"/>
											<text id="txt-u-11" x="490" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="10" class="precio-2" id="u-9"/>
											<text id="txt-u-9" x="470" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="10" class="precio-2" id="u-7"/>
											<text id="txt-u-7" x="450" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="10" class="precio-2" id="u-5"/>
											<text id="txt-u-5" x="430" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="10" class="precio-2" id="u-3"/>
											<text id="txt-u-3" x="410" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="10" class="precio-2" id="u-1"/>
											<text id="txt-u-1" x="390" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="t-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="30" class="precio-2" id="t-16"/>
											<text id="txt-t-16" x="210" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="30" class="precio-2" id="t-14"/>
											<text id="txt-t-14" x="230" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="30" class="precio-2" id="t-12"/>
											<text id="txt-t-12" x="250" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="30" class="precio-2" id="t-10"/>
											<text id="txt-t-10" x="270" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="30" class="precio-2" id="t-8"/>
											<text id="txt-t-8" x="290" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="30" class="precio-2" id="t-6"/>
											<text id="txt-t-6" x="310" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="30" class="precio-2" id="t-4"/>
											<text id="txt-t-4" x="330" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="30" class="precio-2" id="t-2"/>
											<text id="txt-t-2" x="350" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="31" class="t2" text-anchor="middle" alignment-baseline="middle">T</text>
									</g>
									<g id="t-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="30" class="precio-2" id="t-15"/>
											<text id="txt-t-15" x="530" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="30" class="precio-2" id="t-13"/>
											<text id="txt-t-13" x="510" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="30" class="precio-2" id="t-11"/>
											<text id="txt-t-11" x="490" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="30" class="precio-2" id="t-9"/>
											<text id="txt-t-9" x="470" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="30" class="precio-2" id="t-7"/>
											<text id="txt-t-7" x="450" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="30" class="precio-2" id="t-5"/>
											<text id="txt-t-5" x="430" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="30" class="precio-2" id="t-3"/>
											<text id="txt-t-3" x="410" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="30" class="precio-2" id="t-1"/>
											<text id="txt-t-1" x="390" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="s-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="50" class="precio-2" id="s-20"/>
											<text id="txt-s-20" x="170" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="50" class="precio-2" id="s-18"/>
											<text id="txt-s-18" x="190" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="50" class="precio-1" id="s-16"/>
											<text id="txt-s-16" x="210" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="50" class="precio-1" id="s-14"/>
											<text id="txt-s-14" x="230" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="50" class="precio-1" id="s-12"/>
											<text id="txt-s-12" x="250" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="50" class="precio-1" id="s-10"/>
											<text id="txt-s-10" x="270" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="50" class="precio-gold" id="s-8"/>
											<text id="txt-s-8" x="290" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="50" class="precio-gold" id="s-6"/>
											<text id="txt-s-6" x="310" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="50" class="precio-gold" id="s-4"/>
											<text id="txt-s-4" x="330" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="50" class="precio-gold" id="s-2"/>
											<text id="txt-s-2" x="350" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="51" class="t2" text-anchor="middle" alignment-baseline="middle">S</text>
									</g>
									<g id="s-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="50" class="precio-2" id="s-19"/>
											<text id="txt-s-19" x="570" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="50" class="precio-2" id="s-17"/>
											<text id="txt-s-17" x="550" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="50" class="precio-1" id="s-15"/>
											<text id="txt-s-15" x="530" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="50" class="precio-1" id="s-13"/>
											<text id="txt-s-13" x="510" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="50" class="precio-1" id="s-11"/>
											<text id="txt-s-11" x="490" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="50" class="precio-1" id="s-9"/>
											<text id="txt-s-9" x="470" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="50" class="precio-gold" id="s-7"/>
											<text id="txt-s-7" x="450" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="50" class="precio-gold" id="s-5"/>
											<text id="txt-s-5" x="430" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="50" class="precio-gold" id="s-3"/>
											<text id="txt-s-3" x="410" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="50" class="precio-gold" id="s-1"/>
											<text id="txt-s-1" x="390" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="r-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="70" class="precio-2" id="r-22"/>
											<text id="txt-r-22" x="150" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="70" class="precio-2" id="r-20"/>
											<text id="txt-r-20" x="170" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="70" class="precio-1" id="r-18"/>
											<text id="txt-r-18" x="190" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="70" class="precio-1" id="r-16"/>
											<text id="txt-r-16" x="210" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="70" class="precio-1" id="r-14"/>
											<text id="txt-r-14" x="230" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="70" class="precio-1" id="r-12"/>
											<text id="txt-r-12" x="250" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="70" class="precio-1" id="r-10"/>
											<text id="txt-r-10" x="270" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="70" class="precio-gold" id="r-8"/>
											<text id="txt-r-8" x="290" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="70" class="precio-gold" id="r-6"/>
											<text id="txt-r-6" x="310" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="70" class="precio-gold" id="r-4"/>
											<text id="txt-r-4" x="330" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="70" class="precio-gold" id="r-2"/>
											<text id="txt-r-2" x="350" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="71" class="t2" text-anchor="middle" alignment-baseline="middle">R</text>
									</g>
									<g id="r-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="70" class="precio-2" id="r-21"/>
											<text id="txt-r-21" x="590" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="70" class="precio-2" id="r-19"/>
											<text id="txt-r-19" x="570" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="70" class="precio-1" id="r-17"/>
											<text id="txt-r-17" x="550" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="70" class="precio-1" id="r-15"/>
											<text id="txt-r-15" x="530" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="70" class="precio-1" id="r-13"/>
											<text id="txt-r-13" x="510" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="70" class="precio-1" id="r-11"/>
											<text id="txt-r-11" x="490" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="70" class="precio-1" id="r-9"/>
											<text id="txt-r-9" x="470" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="70" class="precio-gold" id="r-7"/>
											<text id="txt-r-7" x="450" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="70" class="precio-gold" id="r-5"/>
											<text id="txt-r-5" x="430" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="70" class="precio-gold" id="r-3"/>
											<text id="txt-r-3" x="410" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="70" class="precio-gold" id="r-1"/>
											<text id="txt-r-1" x="390" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="q-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="90" class="precio-2" id="q-24"/>
											<text id="txt-q-24" x="130" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="90" class="precio-2" id="q-22"/>
											<text id="txt-q-22" x="150" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="90" class="precio-1" id="q-20"/>
											<text id="txt-q-20" x="170" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="90" class="precio-1" id="q-18"/>
											<text id="txt-q-18" x="190" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="90" class="precio-1" id="q-16"/>
											<text id="txt-q-16" x="210" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="90" class="precio-1" id="q-14"/>
											<text id="txt-q-14" x="230" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="90" class="precio-1" id="q-12"/>
											<text id="txt-q-12" x="250" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="90" class="precio-1" id="q-10"/>
											<text id="txt-q-10" x="270" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="90" class="precio-gold" id="q-8"/>
											<text id="txt-q-8" x="290" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="90" class="precio-gold" id="q-6"/>
											<text id="txt-q-6" x="310" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="90" class="precio-gold" id="q-4"/>
											<text id="txt-q-4" x="330" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="90" class="precio-gold" id="q-2"/>
											<text id="txt-q-2" x="350" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="91" class="t2" text-anchor="middle" alignment-baseline="middle">Q</text>
									</g>
									<g id="q-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="90" class="precio-2" id="q-23"/>
											<text id="txt-q-23" x="610" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="90" class="precio-2" id="q-21"/>
											<text id="txt-q-21" x="590" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="90" class="precio-1" id="q-19"/>
											<text id="txt-q-19" x="570" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="90" class="precio-1" id="q-17"/>
											<text id="txt-q-17" x="550" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="90" class="precio-1" id="q-15"/>
											<text id="txt-q-15" x="530" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="90" class="precio-1" id="q-13"/>
											<text id="txt-q-13" x="510" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="90" class="precio-1" id="q-11"/>
											<text id="txt-q-11" x="490" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="90" class="precio-1" id="q-9"/>
											<text id="txt-q-9" x="470" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="90" class="precio-gold" id="q-7"/>
											<text id="txt-q-7" x="450" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="90" class="precio-gold" id="q-5"/>
											<text id="txt-q-5" x="430" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="90" class="precio-gold" id="q-3"/>
											<text id="txt-q-3" x="410" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="90" class="precio-gold" id="q-1"/>
											<text id="txt-q-1" x="390" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="p-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="110" class="precio-2" id="p-26"/>
											<text id="txt-p-26" x="110" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="110" class="precio-2" id="p-24"/>
											<text id="txt-p-24" x="130" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="110" class="precio-1" id="p-22"/>
											<text id="txt-p-22" x="150" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="110" class="precio-1" id="p-20"/>
											<text id="txt-p-20" x="170" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="110" class="precio-1" id="p-18"/>
											<text id="txt-p-18" x="190" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="110" class="precio-1" id="p-16"/>
											<text id="txt-p-16" x="210" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="110" class="precio-1" id="p-14"/>
											<text id="txt-p-14" x="230" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="110" class="precio-1" id="p-12"/>
											<text id="txt-p-12" x="250" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="110" class="precio-1" id="p-10"/>
											<text id="txt-p-10" x="270" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="110" class="precio-gold" id="p-8"/>
											<text id="txt-p-8" x="290" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="110" class="precio-gold" id="p-6"/>
											<text id="txt-p-6" x="310" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="110" class="precio-gold" id="p-4"/>
											<text id="txt-p-4" x="330" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="110" class="precio-gold" id="p-2"/>
											<text id="txt-p-2" x="350" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="111" class="t2" text-anchor="middle" alignment-baseline="middle">P</text>
									</g>
									<g id="p-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="110" class="precio-2" id="p-25"/>
											<text id="txt-p-25" x="630" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="110" class="precio-2" id="p-23"/>
											<text id="txt-p-23" x="610" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="110" class="precio-1" id="p-21"/>
											<text id="txt-p-21" x="590" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="110" class="precio-1" id="p-19"/>
											<text id="txt-p-19" x="570" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="110" class="precio-1" id="p-17"/>
											<text id="txt-p-17" x="550" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="110" class="precio-1" id="p-15"/>
											<text id="txt-p-15" x="530" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="110" class="precio-1" id="p-13"/>
											<text id="txt-p-13" x="510" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="110" class="precio-1" id="p-11"/>
											<text id="txt-p-11" x="490" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="110" class="precio-1" id="p-9"/>
											<text id="txt-p-9" x="470" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="110" class="precio-gold" id="p-7"/>
											<text id="txt-p-7" x="450" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="110" class="precio-gold" id="p-5"/>
											<text id="txt-p-5" x="430" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="110" class="precio-gold" id="p-3"/>
											<text id="txt-p-3" x="410" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="110" class="precio-gold" id="p-1"/>
											<text id="txt-p-1" x="390" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="o-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="130" class="precio-2" id="o-26"/>
											<text id="txt-o-26" x="110" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="130" class="precio-2" id="o-24"/>
											<text id="txt-o-24" x="130" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="130" class="precio-1" id="o-22"/>
											<text id="txt-o-22" x="150" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="130" class="precio-1" id="o-20"/>
											<text id="txt-o-20" x="170" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="130" class="precio-1" id="o-18"/>
											<text id="txt-o-18" x="190" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="130" class="precio-1" id="o-16"/>
											<text id="txt-o-16" x="210" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="130" class="precio-1" id="o-14"/>
											<text id="txt-o-14" x="230" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="130" class="precio-1" id="o-12"/>
											<text id="txt-o-12" x="250" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="130" class="precio-1" id="o-10"/>
											<text id="txt-o-10" x="270" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="130" class="precio-gold" id="o-8"/>
											<text id="txt-o-8" x="290" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="130" class="precio-gold" id="o-6"/>
											<text id="txt-o-6" x="310" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="130" class="precio-gold" id="o-4"/>
											<text id="txt-o-4" x="330" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="130" class="precio-gold" id="o-2"/>
											<text id="txt-o-2" x="350" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="131" class="t2" text-anchor="middle" alignment-baseline="middle">O</text>
									</g>
									<g id="o-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="130" class="precio-2" id="o-25"/>
											<text id="txt-o-25" x="630" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="130" class="precio-2" id="o-23"/>
											<text id="txt-o-23" x="610" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="130" class="precio-1" id="o-21"/>
											<text id="txt-o-21" x="590" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="130" class="precio-1" id="o-19"/>
											<text id="txt-o-19" x="570" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="130" class="precio-1" id="o-17"/>
											<text id="txt-o-17" x="550" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="130" class="precio-1"  id="o-15"/>
											<text id="txt-o-15" x="530" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="130" class="precio-1" id="o-13"/>
											<text id="txt-o-13" x="510" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="130" class="precio-1" id="o-11"/>
											<text id="txt-o-11" x="490" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="130" class="precio-1" id="o-9"/>
											<text id="txt-o-9" x="470" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="130" class="precio-gold" id="o-7"/>
											<text id="txt-o-7" x="450" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="130" class="precio-gold" id="o-5"/>
											<text id="txt-o-5" x="430" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="130" class="precio-gold" id="o-3"/>
											<text id="txt-o-3" x="410" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="130" class="precio-gold" id="o-1"/>
											<text id="txt-o-1" x="390" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="n-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="150" class="precio-2" id="n-28"/>
											<text id="txt-n-28" x="90" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="150" class="precio-2" id="n-26"/>
											<text id="txt-n-26" x="110" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="150" class="precio-gold" id="n-24"/>
											<text id="txt-n-24" x="130" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="150" class="precio-gold" id="n-22"/>
											<text id="txt-n-22" x="150" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="150" class="precio-gold" id="n-20"/>
											<text id="txt-n-20" x="170" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="150" class="precio-gold" id="n-18"/>
											<text id="txt-n-18" x="190" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="150" class="precio-gold" id="n-16"/>
											<text id="txt-n-16" x="210" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="150" class="precio-gold" id="n-14"/>
											<text id="txt-n-14" x="230" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="150" class="precio-gold" id="n-12"/>
											<text id="txt-n-12" x="250" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="150" class="precio-gold" id="n-10"/>
											<text id="txt-n-10" x="270" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="150" class="precio-gold" id="n-8"/>
											<text id="txt-n-8" x="290" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="150" class="precio-gold" id="n-6"/>
											<text id="txt-n-6" x="310" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="150" class="precio-gold" id="n-4"/>
											<text id="txt-n-4" x="330" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="150" class="precio-gold" id="n-2"/>
											<text id="txt-n-2" x="350" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="151" class="t2" text-anchor="middle" alignment-baseline="middle">N</text>
									</g>
									<g id="n-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="150" class="precio-2" id="n-27"/>
											<text id="txt-n-27" x="650" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="150" class="precio-2" id="n-25"/>
											<text id="txt-n-25" x="630" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="150" class="precio-gold" id="n-23"/>
											<text id="txt-n-23" x="610" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="150" class="precio-gold" id="n-21"/>
											<text id="txt-n-21" x="590" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="150" class="precio-gold" id="n-19"/>
											<text id="txt-n-19" x="570" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="150" class="precio-gold" id="n-17"/>
											<text id="txt-n-17" x="550" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="150" class="precio-gold" id="n-15"/>
											<text id="txt-n-15" x="530" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="150" class="precio-gold" id="n-13"/>
											<text id="txt-n-13" x="510" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="150" class="precio-gold" id="n-11"/>
											<text id="txt-n-11" x="490" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="150" class="precio-gold" id="n-9"/>
											<text id="txt-n-9" x="470" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="150" class="precio-gold" id="n-7"/>
											<text id="txt-n-7" x="450" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="150" class="precio-gold" id="n-5"/>
											<text id="txt-n-5" x="430" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="150" class="precio-gold" id="n-3"/>
											<text id="txt-n-3" x="410" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="150" class="precio-gold" id="n-1"/>
											<text id="txt-n-1" x="390" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="m-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="170" class="precio-2" id="m-28"/>
											<text id="txt-m-28" x="90" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="170" class="precio-2" id="m-26"/>
											<text id="txt-m-26" x="110" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="170" class="precio-gold" id="m-24"/>
											<text id="txt-m-24" x="130" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="170" class="precio-gold" id="m-22"/>
											<text id="txt-m-22" x="150" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="170" class="precio-gold" id="m-20"/>
											<text id="txt-m-20" x="170" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="170" class="precio-gold" id="m-18"/>
											<text id="txt-m-18" x="190" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="170" class="precio-gold" id="m-16"/>
											<text id="txt-m-16" x="210" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="170" class="precio-gold" id="m-14"/>
											<text id="txt-m-14" x="230" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="170" class="precio-gold" id="m-12"/>
											<text id="txt-m-12" x="250" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="170" class="precio-gold" id="m-10"/>
											<text id="txt-m-10" x="270" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="170" class="precio-gold" id="m-8"/>
											<text id="txt-m-8" x="290" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="170" class="precio-gold" id="m-6"/>
											<text id="txt-m-6" x="310" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="170" class="precio-gold" id="m-4"/>
											<text id="txt-m-4" x="330" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="170" class="precio-gold" id="m-2"/>
											<text id="txt-m-2" x="350" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="171" class="t2" text-anchor="middle" alignment-baseline="middle">M</text>
									</g>
									<g id="m-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="170" class="precio-2" id="m-27"/>
											<text id="txt-m-27" x="650" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="170" class="precio-2" id="m-25"/>
											<text id="txt-m-25" x="630" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="170" class="precio-gold" id="m-23"/>
											<text id="txt-m-23" x="610" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="170" class="precio-gold" id="m-21"/>
											<text id="txt-m-21" x="590" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="170" class="precio-gold" id="m-19"/>
											<text id="txt-m-19" x="570" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="170" class="precio-gold" id="m-17"/>
											<text id="txt-m-17" x="550" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="170" class="precio-gold" id="m-15"/>
											<text id="txt-m-15" x="530" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="170" class="precio-gold" id="m-13"/>
											<text id="txt-m-13" x="510" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="170" class="precio-gold" id="m-11"/>
											<text id="txt-m-11" x="490" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="170" class="precio-gold" id="m-9"/>
											<text id="txt-m-9" x="470" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="170" class="precio-gold" id="m-7"/>
											<text id="txt-m-7" x="450" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="170" class="precio-gold" id="m-5"/>
											<text id="txt-m-5" x="430" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="170" class="precio-gold" id="m-3"/>
											<text id="txt-m-3" x="410" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="170" class="precio-gold" id="m-1"/>
											<text id="txt-m-1" x="390" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="l-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="190" class="precio-2" id="l-28"/>
											<text id="txt-l-28" x="90" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="190" class="precio-2" id="l-26"/>
											<text id="txt-l-26" x="110" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="190" class="precio-gold" id="l-24"/>
											<text id="txt-l-24" x="130" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="190" class="precio-gold" id="l-22"/>
											<text id="txt-l-22" x="150" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="190" class="precio-gold" id="l-20"/>
											<text id="txt-l-20" x="170" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="190" class="precio-gold" id="l-18"/>
											<text id="txt-l-18" x="190" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="190" class="precio-gold" id="l-16"/>
											<text id="txt-l-16" x="210" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="190" class="precio-gold" id="l-14"/>
											<text id="txt-l-14" x="230" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="190" class="precio-gold" id="l-12"/>
											<text id="txt-l-12" x="250" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="190" class="precio-gold" id="l-10"/>
											<text id="txt-l-10" x="270" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="190" class="precio-gold" id="l-8"/>
											<text id="txt-l-8" x="290" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="190" class="precio-gold" id="l-6"/>
											<text id="txt-l-6" x="310" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="190" class="precio-gold" id="l-4"/>
											<text id="txt-l-4" x="330" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="190" class="precio-gold" id="l-2"/>
											<text id="txt-l-2" x="350" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="191" class="t2" text-anchor="middle" alignment-baseline="middle">L</text>
									</g>
									<g id="l-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="190" class="precio-2" id="l-27"/>
											<text id="txt-l-27" x="650" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="190" class="precio-2" id="l-25"/>
											<text id="txt-l-25" x="630" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="190" class="precio-gold" id="l-23"/>
											<text id="txt-l-23" x="610" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="190" class="precio-gold" id="l-21"/>
											<text id="txt-l-21" x="590" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="190" class="precio-gold" id="l-19"/>
											<text id="txt-l-19" x="570" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="190" class="precio-gold" id="l-17"/>
											<text id="txt-l-17" x="550" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="190" class="precio-gold" id="l-15"/>
											<text id="txt-l-15" x="530" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="190" class="precio-gold" id="l-13"/>
											<text id="txt-l-13" x="510" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="190" class="precio-gold" id="l-11"/>
											<text id="txt-l-11" x="490" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="190" class="precio-gold" id="l-9"/>
											<text id="txt-l-9" x="470" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="190" class="precio-gold" id="l-7"/>
											<text id="txt-l-7" x="450" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="190" class="precio-gold" id="l-5"/>
											<text id="txt-l-5" x="430" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="190" class="precio-gold" id="l-3"/>
											<text id="txt-l-3" x="410" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="190" class="precio-gold" id="l-1"/>
											<text id="txt-l-1" x="390" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="k-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="210" class="precio-2" id="k-26"/>
											<text id="txt-k-26" x="110" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="210" class="precio-gold" id="k-24"/>
											<text id="txt-k-24" x="130" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="210" class="precio-gold" id="k-22"/>
											<text id="txt-k-22" x="150" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="210" class="precio-gold" id="k-20"/>
											<text id="txt-k-20" x="170" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="210" class="precio-gold" id="k-18"/>
											<text id="txt-k-18" x="190" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="210" class="precio-gold" id="k-16"/>
											<text id="txt-k-16" x="210" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="210" class="precio-gold" id="k-14"/>
											<text id="txt-k-14" x="230" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="210" class="precio-gold" id="k-12"/>
											<text id="txt-k-12" x="250" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="210" class="precio-gold" id="k-10"/>
											<text id="txt-k-10" x="270" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="210" class="precio-gold" id="k-8"/>
											<text id="txt-k-8" x="290" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="210" class="precio-gold" id="k-6"/>
											<text id="txt-k-6" x="310" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="210" class="precio-gold" id="k-4"/>
											<text id="txt-k-4" x="330" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="210" class="precio-gold" id="k-2"/>
											<text id="txt-k-2" x="350" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="211" class="t2" text-anchor="middle" alignment-baseline="middle">K</text>
									</g>
									<g id="k-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="210" class="precio-2" id="k-25"/>
											<text id="txt-k-25" x="630" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="210" class="precio-gold"  id="k-23"/>
											<text id="txt-k-23" x="610" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="210" class="precio-gold" id="k-21"/>
											<text id="txt-k-21" x="590" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="210" class="precio-gold" id="k-19"/>
											<text id="txt-k-19" x="570" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="210" class="precio-gold" id="k-17"/>
											<text id="txt-k-17" x="550" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="210" class="precio-gold" id="k-15"/>
											<text id="txt-k-15" x="530" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="210" class="precio-gold" id="k-13"/>
											<text id="txt-k-13" x="510" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="210" class="precio-gold" id="k-11"/>
											<text id="txt-k-11" x="490" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="210" class="precio-gold" id="k-9"/>
											<text id="txt-k-9" x="470" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="210" class="precio-gold" id="k-7"/>
											<text id="txt-k-7" x="450" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="210" class="precio-gold" id="k-5"/>
											<text id="txt-k-5" x="430" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="210" class="precio-gold" id="k-3"/>
											<text id="txt-k-3" x="410" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="210" class="precio-gold" id="k-1"/>
											<text id="txt-k-1" x="390" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="j-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="230" class="precio-gold" id="j-26"/>
											<text id="txt-j-26" x="110" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="230" class="precio-gold" id="j-24"/>
											<text id="txt-j-24" x="130" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="230" class="precio-gold" id="j-22"/>
											<text id="txt-j-22" x="150" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="230" class="precio-gold" id="j-20"/>
											<text id="txt-j-20" x="170" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="230" class="precio-gold" id="j-18"/>
											<text id="txt-j-18" x="190" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="230" class="precio-gold" id="j-16"/>
											<text id="txt-j-16" x="210" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="230" class="precio-gold" id="j-14"/>
											<text id="txt-j-14" x="230" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="230" class="precio-gold" id="j-12"/>
											<text id="txt-j-12" x="250" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="230" class="precio-gold" id="j-10"/>
											<text id="txt-j-10" x="270" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="230" class="precio-gold" id="j-8"/>
											<text id="txt-j-8" x="290" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="230" class="precio-gold" id="j-6"/>
											<text id="txt-j-6" x="310" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="230" class="precio-gold" id="j-4"/>
											<text id="txt-j-4" x="330" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="230" class="precio-gold" id="j-2"/>
											<text id="txt-j-2" x="350" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="231" class="t2" text-anchor="middle" alignment-baseline="middle">J</text>
									</g>
									<g id="j-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="230" class="precio-gold" id="j-25"/>
											<text id="txt-j-25" x="630" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="230" class="precio-gold" id="j-23"/>
											<text id="txt-j-23" x="610" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="230" class="precio-gold" id="j-21"/>
											<text id="txt-j-21" x="590" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="230" class="precio-gold" id="j-19"/>
											<text id="txt-j-19" x="570" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="230" class="precio-gold" id="j-17"/>
											<text id="txt-j-17" x="550" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="230" class="precio-gold" id="j-15"/>
											<text id="txt-j-15" x="530" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="230" class="precio-gold" id="j-13"/>
											<text id="txt-j-13" x="510" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="230" class="precio-gold" id="j-11"/>
											<text id="txt-j-11" x="490" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="230" class="precio-gold" id="j-9"/>
											<text id="txt-j-9" x="470" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="230" class="precio-gold" id="j-7"/>
											<text id="txt-j-7" x="450" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="230" class="precio-gold" id="j-5"/>
											<text id="txt-j-5" x="430" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="230" class="precio-gold" id="j-3"/>
											<text id="txt-j-3" x="410" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="230" class="precio-gold" id="j-1"/>
											<text id="txt-j-1" x="390" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="i-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="270" class="precio-gold" id="i-26"/>
											<text id="txt-i-26" x="110" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="270" class="precio-gold" id="i-24"/>
											<text id="txt-i-24" x="130" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="270" class="precio-gold" id="i-22"/>
											<text id="txt-i-22" x="150" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="270" class="precio-gold" id="i-20"/>
											<text id="txt-i-20" x="170" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="270" class="precio-gold" id="i-18"/>
											<text id="txt-i-18" x="190" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="270" class="precio-gold" id="i-16"/>
											<text id="txt-i-16" x="210" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="270" class="precio-gold" id="i-14"/>
											<text id="txt-i-14" x="230" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="270" class="precio-gold" id="i-12"/>
											<text id="txt-i-12" x="250" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="270" class="precio-gold" id="i-10"/>
											<text id="txt-i-10" x="270" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="270" class="precio-gold" id="i-8"/>
											<text id="txt-i-8" x="290" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="270" class="precio-gold" id="i-6"/>
											<text id="txt-i-6" x="310" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="270" class="precio-gold" id="i-4"/>
											<text id="txt-i-4" x="330" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="270" class="precio-gold" id="i-2"/>
											<text id="txt-i-2" x="350" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="271" class="t2" text-anchor="middle" alignment-baseline="middle">I</text>
									</g>
									<g id="i-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="270" class="precio-gold" id="i-25"/>
											<text id="txt-i-25" x="630" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="270" class="precio-gold" id="i-23"/>
											<text id="txt-i-23" x="610" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="270" class="precio-gold" id="i-21"/>
											<text id="txt-i-21" x="590" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="270" class="precio-gold" id="i-19"/>
											<text id="txt-i-19" x="570" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="270" class="precio-gold" id="i-17"/>
											<text id="txt-i-17" x="550" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="270" class="precio-gold" id="i-15"/>
											<text id="txt-i-15" x="530" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="270" class="precio-gold" id="i-13"/>
											<text id="txt-i-13" x="510" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="270" class="precio-gold" id="i-11"/>
											<text id="txt-i-11" x="490" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="270" class="precio-gold" id="i-9"/>
											<text id="txt-i-9" x="470" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="270" class="precio-gold" id="i-7"/>
											<text id="txt-i-7" x="450" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="270" class="precio-gold" id="i-5"/>
											<text id="txt-i-5" x="430" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="270" class="precio-gold" id="i-3"/>
											<text id="txt-i-3" x="410" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="270" class="precio-gold" id="i-1"/>
											<text id="txt-i-1" x="390" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="h-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="10" cy="290" fill="url('#vista-parcial-precio-4')" id="h-36"/>
											<text id="txt-h-36" x="10" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">36</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca btn-txt-butaca-nodisponible">
											<circle r="8" cx="30" cy="290" class="nodisponible" fill="url('#vista-parcial-precio-4')" id="h-34"/>
											<text id="txt-h-34" x="30" y="291" class="t1-nodisponible" text-anchor="middle" alignment-baseline="middle">34</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="50" cy="290" fill="url('#vista-parcial-precio-4')" id="h-32"/>
											<text id="txt-h-32" x="50" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="70" cy="290" fill="url('#vista-parcial-precio-4')" id="h-30"/>
											<text id="txt-h-30" x="70" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="290" fill="url('#vista-parcial-precio-3')" id="h-28"/>
											<text id="txt-h-28" x="90" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="290" class="precio-2" id="h-26"/>
											<text id="txt-h-26" x="110" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="290" class="precio-2" id="h-24"/>
											<text id="txt-h-24" x="130" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="290" class="precio-gold" id="h-22"/>
											<text id="txt-h-22" x="150" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="290" class="precio-gold" id="h-20"/>
											<text id="txt-h-20" x="170" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="290" class="precio-gold" id="h-18"/>
											<text id="txt-h-18" x="190" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="290" class="precio-gold" id="h-16"/>
											<text id="txt-h-16" x="210" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="290" class="precio-gold" id="h-14"/>
											<text id="txt-h-14" x="230" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="290" class="precio-gold" id="h-12"/>
											<text id="txt-h-12" x="250" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="290" class="precio-gold" id="h-10"/>
											<text id="txt-h-10" x="270" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="290" class="precio-gold" id="h-8"/>
											<text id="txt-h-8" x="290" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="290" class="precio-gold" id="h-6"/>
											<text id="txt-h-6" x="310" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="290" class="precio-gold" id="h-4"/>
											<text id="txt-h-4" x="330" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="290" class="precio-gold" id="h-2"/>
											<text id="txt-h-2" x="350" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="291" class="t2" text-anchor="middle" alignment-baseline="middle">H</text>
									</g>
									<g id="h-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="730" cy="290" fill="url('#vista-parcial-precio-4')" id="h-35"/>
											<text id="txt-h-35" x="730" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">35</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="710" cy="290" fill="url('#vista-parcial-precio-4')" id="h-33"/>
											<text id="txt-h-33" x="710" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">33</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="690" cy="290" fill="url('#vista-parcial-precio-4')" id="h-31"/>
											<text id="txt-h-31" x="690" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="290" fill="url('#vista-parcial-precio-4')" id="h-29"/>
											<text id="txt-h-29" x="670" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="290" fill="url('#vista-parcial-precio-3')" id="h-27"/>
											<text id="txt-h-27" x="650" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="290" class="precio-2" id="h-25"/>
											<text id="txt-h-25" x="630" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="290" class="precio-2" id="h-23"/>
											<text id="txt-h-23" x="610" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="290" class="precio-gold" id="h-21"/>
											<text id="txt-h-21" x="590" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="290" class="precio-gold" id="h-19"/>
											<text id="txt-h-19" x="570" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="290" class="precio-gold" id="h-17"/>
											<text id="txt-h-17" x="550" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="290" class="precio-gold" id="h-15"/>
											<text id="txt-h-15" x="530" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="290" class="precio-gold" id="h-13"/>
											<text id="txt-h-13" x="510" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="290" class="precio-gold" id="h-11"/>
											<text id="txt-h-11" x="490" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="290" class="precio-gold" id="h-9"/>
											<text id="txt-h-9" x="470" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="290" class="precio-gold" id="h-7"/>
											<text id="txt-h-7" x="450" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="290" class="precio-gold" id="h-5"/>
											<text id="txt-h-5" x="430" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="290" class="precio-gold" id="h-3"/>
											<text id="txt-h-3" x="410" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="290" class="precio-gold" id="h-1"/>
											<text id="txt-h-1" x="390" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="g-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="50" cy="310" fill="url('#vista-parcial-precio-4')" id="g-32"/>
											<text id="txt-g-32" x="50" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="70" cy="310" fill="url('#vista-parcial-precio-4')" id="g-30"/>
											<text id="txt-g-30" x="70" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="310" fill="url('#vista-parcial-precio-3')" id="g-28"/>
											<text id="txt-g-28" x="90" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="310" class="precio-2" id="g-26"/>
											<text id="txt-g-26" x="110" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="310" class="precio-2" id="g-24"/>
											<text id="txt-g-24" x="130" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="310" class="precio-gold" id="g-22"/>
											<text id="txt-g-22" x="150" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="310" class="precio-gold" id="g-20"/>
											<text id="txt-g-20" x="170" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="310" class="precio-gold" id="g-18"/>
											<text id="txt-g-18" x="190" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="310" class="precio-gold" id="g-16"/>
											<text id="txt-g-16" x="210" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="310" class="precio-gold" id="g-14"/>
											<text id="txt-g-14" x="230" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="310" class="precio-gold" id="g-12"/>
											<text id="txt-g-12" x="250" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="310" class="precio-gold" id="g-10"/>
											<text id="txt-g-10" x="270" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="310" class="precio-gold" id="g-8"/>
											<text id="txt-g-8" x="290" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="310" class="precio-gold" id="g-6"/>
											<text id="txt-g-6" x="310" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="310" class="precio-gold" id="g-4"/>
											<text id="txt-g-4" x="330" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="310" class="precio-gold" id="g-2"/>
											<text id="txt-g-2" x="350" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="311" class="t2" text-anchor="middle" alignment-baseline="middle">G</text>
									</g>
									<g id="g-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="690" cy="310" fill="url('#vista-parcial-precio-4')" id="g-31"/>
											<text id="txt-g-31" x="690" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="310" fill="url('#vista-parcial-precio-4')" id="g-29"/>
											<text id="txt-g-29" x="670" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="310" fill="url('#vista-parcial-precio-3')" id="g-27"/>
											<text id="txt-g-27" x="650" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="310" class="precio-2" id="g-25"/>
											<text id="txt-g-25" x="630" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="310" class="precio-2" id="g-23"/>
											<text id="txt-g-23" x="610" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="310" class="precio-gold" id="g-21"/>
											<text id="txt-g-21" x="590" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="310" class="precio-gold" id="g-19"/>
											<text id="txt-g-19" x="570" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="310" class="precio-gold" id="g-17"/>
											<text id="txt-g-17" x="550" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="310" class="precio-gold" id="g-15"/>
											<text id="txt-g-15" x="530" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="310" class="precio-gold" id="g-13"/>
											<text id="txt-g-13" x="510" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="310" class="precio-gold" id="g-11"/>
											<text id="txt-g-11" x="490" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="310" class="precio-gold" id="g-9"/>
											<text id="txt-g-9" x="470" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="310" class="precio-gold" id="g-7"/>
											<text id="txt-g-7" x="450" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="310" class="precio-gold" id="g-5"/>
											<text id="txt-g-5" x="430" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="310" class="precio-gold" id="g-3"/>
											<text id="txt-g-3" x="410" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="310" class="precio-gold" id="g-1"/>
											<text id="txt-g-1" x="390" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="f-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="70" cy="330" fill="url('#vista-parcial-precio-3')" id="f-30"/>
											<text id="txt-f-30" x="70" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="330" fill="url('#vista-parcial-precio-3')" id="f-28"/>
											<text id="txt-f-28" x="90" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="330" class="precio-2" id="f-26"/>
											<text id="txt-f-26" x="110" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="330" class="precio-2" id="f-24"/>
											<text id="txt-f-24" x="130" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="330" class="precio-1" id="f-22"/>
											<text id="txt-f-22" x="150" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="330" class="precio-1" id="f-20"/>
											<text id="txt-f-20" x="170" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="330" class="precio-1" id="f-18"/>
											<text id="txt-f-18" x="190" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="330" class="precio-1" id="f-16"/>
											<text id="txt-f-16" x="210" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="330" class="precio-1" id="f-14"/>
											<text id="txt-f-14" x="230" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="330" class="precio-1" id="f-12"/>
											<text id="txt-f-12" x="250" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="330" class="precio-gold" id="f-10"/>
											<text id="txt-f-10" x="270" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="330" class="precio-gold" id="f-8"/>
											<text id="txt-f-8" x="290" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="330" class="precio-gold" id="f-6"/>
											<text id="txt-f-6" x="310" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="330" class="precio-gold" id="f-4"/>
											<text id="txt-f-4" x="330" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="330" class="precio-gold" id="f-2"/>
											<text id="txt-f-2" x="350" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="331" class="t2" text-anchor="middle" alignment-baseline="middle">F</text>
									</g>
									<g id="f-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="330" fill="url('#vista-parcial-precio-3')" id="f-29"/>
											<text id="txt-f-29" x="670" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="330" fill="url('#vista-parcial-precio-3')" id="f-27"/>
											<text id="txt-f-27" x="650" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="330" class="precio-2" id="f-25"/>
											<text id="txt-f-25" x="630" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="330" class="precio-2" id="f-23"/>
											<text id="txt-f-23" x="610" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="330" class="precio-1" id="f-21"/>
											<text id="txt-f-21" x="590" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="330" class="precio-1" id="f-19"/>
											<text id="txt-f-19" x="570" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="330" class="precio-1" id="f-17"/>
											<text id="txt-f-17" x="550" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="330" class="precio-1"  id="f-15"/>
											<text id="txt-f-15" x="530" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="330" class="precio-1" id="f-13"/>
											<text id="txt-f-13" x="510" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="330" class="precio-1" id="f-11"/>
											<text id="txt-f-11" x="490" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="330" class="precio-gold" id="f-9"/>
											<text id="txt-f-9" x="470" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="330" class="precio-gold"  id="f-7"/>
											<text id="txt-f-7" x="450" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="330" class="precio-gold" id="f-5"/>
											<text id="txt-f-5" x="430" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="330" class="precio-gold" id="f-3"/>
											<text id="txt-f-3" x="410" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="330" class="precio-gold" id="f-1"/>
											<text id="txt-f-1" x="390" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="e-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="70" cy="350" fill="url('#vista-parcial-precio-3')" id="e-30"/>
											<text id="txt-e-30" x="70" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="350" fill="url('#vista-parcial-precio-3')" id="e-28"/>
											<text id="txt-e-28" x="90" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="350" class="precio-2" id="e-26"/>
											<text id="txt-e-26" x="110" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="350" class="precio-2" id="e-24"/>
											<text id="txt-e-24" x="130" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="350" class="precio-1" id="e-22"/>
											<text id="txt-e-22" x="150" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="350" class="precio-1" id="e-20"/>
											<text id="txt-e-20" x="170" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="350" class="precio-1" id="e-18"/>
											<text id="txt-e-18" x="190" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="350" class="precio-1" id="e-16"/>
											<text id="txt-e-16" x="210" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="350" class="precio-1" id="e-14"/>
											<text id="txt-e-14" x="230" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="350" class="precio-1" id="e-12"/>
											<text id="txt-e-12" x="250" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="350" class="precio-gold" id="e-10"/>
											<text id="txt-e-10" x="270" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="350" class="precio-gold" id="e-8"/>
											<text id="txt-e-8" x="290" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="350" class="precio-gold" id="e-6"/>
											<text id="txt-e-6" x="310" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="350" class="precio-gold" id="e-4"/>
											<text id="txt-e-4" x="330" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="350" class="precio-gold" id="e-2"/>
											<text id="txt-e-2" x="350" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="351" class="t2" text-anchor="middle" alignment-baseline="middle">E</text>
									</g>
									<g id="e-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="670" cy="350" fill="url('#vista-parcial-precio-3')" id="e-29"/>
											<text id="txt-e-29" x="670" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="350" fill="url('#vista-parcial-precio-3')" id="e-27"/>
											<text id="txt-e-27" x="650" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="350" class="precio-2" id="e-25"/>
											<text id="txt-e-25" x="630" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="350" class="precio-2" id="e-23"/>
											<text id="txt-e-23" x="610" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="350" class="precio-1" id="e-21"/>
											<text id="txt-e-21" x="590" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="350" class="precio-1" id="e-19"/>
											<text id="txt-e-19" x="570" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="350" class="precio-1" id="e-17"/>
											<text id="txt-e-17" x="550" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="350" class="precio-1" id="e-15"/>
											<text id="txt-e-15" x="530" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="350" class="precio-1" id="e-13"/>
											<text id="txt-e-13" x="510" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="350" class="precio-1" id="e-11"/>
											<text id="txt-e-11" x="490" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="350" class="precio-gold" id="e-9"/>
											<text id="txt-e-9" x="470" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="350" class="precio-gold" id="e-7"/>
											<text id="txt-e-7" x="450" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="350" class="precio-gold" id="e-5"/>
											<text id="txt-e-5" x="430" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="350" class="precio-gold" id="e-3"/>
											<text id="txt-e-3" x="410" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="350" class="precio-gold" id="e-1"/>
											<text id="txt-e-1" x="390" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="d-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="370" fill="url('#vista-parcial-precio-3')" id="d-28"/>
											<text id="txt-d-28" x="90" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="370" class="precio-2" id="d-26"/>
											<text id="txt-d-26" x="110" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="370" class="precio-2" id="d-24"/>
											<text id="txt-d-24" x="130" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="370" class="precio-2" id="d-22"/>
											<text id="txt-d-22" x="150" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="370" class="precio-1" id="d-20"/>
											<text id="txt-d-20" x="170" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="370" class="precio-1" id="d-18"/>
											<text id="txt-d-18" x="190" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="370" class="precio-1" id="d-16"/>
											<text id="txt-d-16" x="210" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="370" class="precio-1" id="d-14"/>
											<text id="txt-d-14" x="230" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="370" class="precio-1" id="d-12"/>
											<text id="txt-d-12" x="250" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="370" class="precio-1" id="d-10"/>
											<text id="txt-d-10" x="270" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="370" class="precio-1" id="d-8"/>
											<text id="txt-d-8" x="290" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="370" class="precio-1" id="d-6"/>
											<text id="txt-d-6" x="310" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="370" class="precio-1" id="d-4"/>
											<text id="txt-d-4" x="330" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="370" class="precio-1" id="d-2"/>
											<text id="txt-d-2" x="350" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="371" class="t2" text-anchor="middle" alignment-baseline="middle">D</text>
									</g>
									<g id="d-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="370" fill="url('#vista-parcial-precio-3')" id="d-27"/>
											<text id="txt-d-27" x="650" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="370" class="precio-2" id="d-25"/>
											<text id="txt-d-25" x="630" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="370" class="precio-2" id="d-23"/>
											<text id="txt-d-23" x="610" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="370" class="precio-2" id="d-21"/>
											<text id="txt-d-21" x="590" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="370" class="precio-1" id="d-19"/>
											<text id="txt-d-19" x="570" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="370" class="precio-1" id="d-17"/>
											<text id="txt-d-17" x="550" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="370" class="precio-1" id="d-15"/>
											<text id="txt-d-15" x="530" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="370" class="precio-1" id="d-13"/>
											<text id="txt-d-13" x="510" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="370" class="precio-1" id="d-11"/>
											<text id="txt-d-11" x="490" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="370" class="precio-1" id="d-9"/>
											<text id="txt-d-9" x="470" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="370" class="precio-1" id="d-7"/>
											<text id="txt-d-7" x="450" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="370" class="precio-1" id="d-5"/>
											<text id="txt-d-5" x="430" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="370" class="precio-1" id="d-3"/>
											<text id="txt-d-3" x="410" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="370" class="precio-1" id="d-1"/>
											<text id="txt-d-1" x="390" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="c-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="390" fill="url('#vista-parcial-precio-3')" id="c-28"/>
											<text id="txt-c-28" x="90" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="390" class="precio-2" id="c-26"/>
											<text id="txt-c-26" x="110" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="390" class="precio-2" id="c-24"/>
											<text id="txt-c-24" x="130" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="390" class="precio-2" id="c-22"/>
											<text id="txt-c-22" x="150" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="390" class="precio-1" id="c-20"/>
											<text id="txt-c-20" x="170" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="390" class="precio-1" id="c-18"/>
											<text id="txt-c-18" x="190" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="390" class="precio-1" id="c-16"/>
											<text id="txt-c-16" x="210" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="390" class="precio-1" id="c-14"/>
											<text id="txt-c-14" x="230" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="390" class="precio-1" id="c-12"/>
											<text id="txt-c-12" x="250" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="390" class="precio-1" id="c-10"/>
											<text id="txt-c-10" x="270" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="390" class="precio-1" id="c-8"/>
											<text id="txt-c-8" x="290" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="390" class="precio-1" id="c-6"/>
											<text id="txt-c-6" x="310" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="390" class="precio-1" id="c-4"/>
											<text id="txt-c-4" x="330" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="390" class="precio-1" id="c-2"/>
											<text id="txt-c-2" x="350" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="391" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>
									</g>
									<g id="c-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="390" fill="url('#vista-parcial-precio-3')" id="c-27"/>
											<text id="txt-c-27" x="650" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="390" class="precio-2" id="c-25"/>
											<text id="txt-c-25" x="630" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="390" class="precio-2" id="c-23"/>
											<text id="txt-c-23" x="610" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="390" class="precio-2" id="c-21"/>
											<text id="txt-c-21" x="590" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="390" class="precio-1" id="c-19"/>
											<text id="txt-c-19" x="570" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="390" class="precio-1" id="c-17"/>
											<text id="txt-c-17" x="550" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="390" class="precio-1" id="c-15"/>
											<text id="txt-c-15" x="530" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="390" class="precio-1" id="c-13"/>
											<text id="txt-c-13" x="510" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="390" class="precio-1"  id="c-11"/>
											<text id="txt-c-11" x="490" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="390" class="precio-1" id="c-9"/>
											<text id="txt-c-9" x="470" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="390" class="precio-1" id="c-7"/>
											<text id="txt-c-7" x="450" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="390" class="precio-1" id="c-5"/>
											<text id="txt-c-5" x="430" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="390" class="precio-1" id="c-3"/>
											<text id="txt-c-3" x="410" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="390" class="precio-1" id="c-1"/>
											<text id="txt-c-1" x="390" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="b-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="410" fill="url('#vista-parcial-precio-3')" id="b-28"/>
											<text id="txt-b-28" x="90" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="410" class="precio-2" id="b-26"/>
											<text id="txt-b-26" x="110" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="410" class="precio-2" id="b-24"/>
											<text id="txt-b-24" x="130" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="410" class="precio-2" id="b-22"/>
											<text id="txt-b-22" x="150" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="410" class="precio-2" id="b-20"/>
											<text id="txt-b-20" x="170" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="410" class="precio-2" id="b-18"/>
											<text id="txt-b-18" x="190" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="410" class="precio-2" id="b-16"/>
											<text id="txt-b-16" x="210" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="410" class="precio-2" id="b-14"/>
											<text id="txt-b-14" x="230" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="410" class="precio-2" id="b-12"/>
											<text id="txt-b-12" x="250" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="410" class="precio-2" id="b-10"/>
											<text id="txt-b-10" x="270" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="410" class="precio-2" id="b-8"/>
											<text id="txt-b-8" x="290" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="410" class="precio-2" id="b-6"/>
											<text id="txt-b-6" x="310" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="410" class="precio-2" id="b-4"/>
											<text id="txt-b-4" x="330" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="410" class="precio-2" id="b-2"/>
											<text id="txt-b-2" x="350" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="411" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>
									</g>
									<g id="b-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="410" fill="url('#vista-parcial-precio-3')" id="b-27"/>
											<text id="txt-b-27" x="650" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="410" class="precio-2" id="b-25"/>
											<text id="txt-b-25" x="630" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="410" class="precio-2" id="b-23"/>
											<text id="txt-b-23" x="610" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="410" class="precio-2" id="b-21"/>
											<text id="txt-b-21" x="590" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="410" class="precio-2" id="b-19"/>
											<text id="txt-b-19" x="570" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="410" class="precio-2" id="b-17"/>
											<text id="txt-b-17" x="550" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="410" class="precio-2" id="b-15"/>
											<text id="txt-b-15" x="530" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="410" class="precio-2" id="b-13"/>
											<text id="txt-b-13" x="510" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="410" class="precio-2" id="b-11"/>
											<text id="txt-b-11" x="490" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="410" class="precio-2" id="b-9"/>
											<text id="txt-b-9" x="470" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="410" class="precio-2" id="b-7"/>
											<text id="txt-b-7" x="450" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="410" class="precio-2" id="b-5"/>
											<text id="txt-b-5" x="430" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="410" class="precio-2" id="b-3"/>
											<text id="txt-b-3" x="410" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="410" class="precio-2" id="b-1"/>
											<text id="txt-b-1" x="390" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="a-izq">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="430" class="precio-2" id="a-24"/>
											<text id="txt-a-24" x="130" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="430" class="precio-2" id="a-22"/>
											<text id="txt-a-22" x="150" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="430" class="precio-2" id="a-20"/>
											<text id="txt-a-20" x="170" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="430" class="precio-2" id="a-18"/>
											<text id="txt-a-18" x="190" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="430" class="precio-2" id="a-16"/>
											<text id="txt-a-16" x="210" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="430" class="precio-2" id="a-14"/>
											<text id="txt-a-14" x="230" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="430" class="precio-2" id="a-12"/>
											<text id="txt-a-12" x="250" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="430" class="precio-2" id="a-10"/>
											<text id="txt-a-10" x="270" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="430" class="precio-2" id="a-8"/>
											<text id="txt-a-8" x="290" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="430" class="precio-2" id="a-6"/>
											<text id="txt-a-6" x="310" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="330" cy="430" class="precio-2" id="a-4"/>
											<text id="txt-a-4" x="330" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="350" cy="430" class="precio-2" id="a-2"/>
											<text id="txt-a-2" x="350" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="431" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>
									</g>
									<g id="a-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="430" class="precio-2" id="a-23"/>
											<text id="txt-a-23" x="610" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="430" class="precio-2" id="a-21"/>
											<text id="txt-a-21" x="590" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="430" class="precio-2" id="a-19"/>
											<text id="txt-a-19" x="570" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="430" class="precio-2" id="a-17"/>
											<text id="txt-a-17" x="550" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="430" class="precio-2" id="a-15"/>
											<text id="txt-a-15" x="530" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="430" class="precio-2" id="a-13"/>
											<text id="txt-a-13" x="510" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="430" class="precio-2" id="a-11"/>
											<text id="txt-a-11" x="490" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="430" class="precio-2" id="a-9"/>
											<text id="txt-a-9" x="470" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="430" class="precio-2" id="a-7"/>
											<text id="txt-a-7" x="450" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="430" class="precio-2" id="a-5"/>
											<text id="txt-a-5" x="430" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="410" cy="430" class="precio-2" id="a-3"/>
											<text id="txt-a-3" x="410" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="390" cy="430" class="precio-2" id="a-1"/>
											<text id="txt-a-1" x="390" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="division">
										 <line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
										 <line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
									</g>
									<g id="foso-izq">
										<text x="370" y="491" class="t2" text-anchor="middle" alignment-baseline="middle">2</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="490" class="precio-gold" id="foso-2-24"/>
											<text id="txt-foso-2-24" x="90" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="490" class="precio-gold" id="foso-2-22"/>
											<text id="txt-foso-2-22" x="110" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="490" class="precio-gold" id="foso-2-20"/>
											<text id="txt-foso-2-20" x="130" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="490" class="precio-gold" id="foso-2-18"/>
											<text id="txt-foso-2-18" x="150" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="490" class="precio-gold" id="foso-2-16"/>
											<text id="txt-foso-2-16" x="170" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="490" class="precio-gold" id="foso-2-14"/>
											<text id="txt-foso-2-14" x="190" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="490" class="precio-gold" id="foso-2-12"/>
											<text id="txt-foso-2-12" x="210" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="490" class="precio-gold" id="foso-2-10"/>
											<text id="txt-foso-2-10" x="230" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="490" class="precio-gold" id="foso-2-8"/>
											<text id="txt-foso-2-8" x="250" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="490" class="precio-gold" id="foso-2-6"/>
											<text id="txt-foso-2-6" x="270" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="490" class="precio-gold" id="foso-2-4"/>
											<text id="txt-foso-2-4" x="290" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="490" class="precio-gold" id="foso-2-2"/>
											<text id="txt-foso-2-2" x="310" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
										<text x="370" y="511" class="t2" text-anchor="middle" alignment-baseline="middle">1</text>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="90" cy="510" class="precio-gold" id="foso-1-24"/>
											<text id="txt-foso-1-24" x="90" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="110" cy="510" class="precio-gold" id="foso-1-22"/>
											<text id="txt-foso-1-22" x="110" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="130" cy="510" class="precio-gold" id="foso-1-20"/>
											<text id="txt-foso-1-20" x="130" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="150" cy="510" class="precio-gold" id="foso-1-18"/>
											<text id="txt-foso-1-18" x="150" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="170" cy="510" class="precio-gold" id="foso-1-16"/>
											<text id="txt-foso-1-16" x="170" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="190" cy="510" class="precio-gold" id="foso-1-14"/>
											<text id="txt-foso-1-14" x="190" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="210" cy="510" class="precio-gold" id="foso-1-12"/>
											<text id="txt-foso-1-12" x="210" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="230" cy="510" class="precio-gold" id="foso-1-10"/>
											<text id="txt-foso-1-10" x="230" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="250" cy="510" class="precio-gold" id="foso-1-8"/>
											<text id="txt-foso-1-8" x="250" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="270" cy="510" class="precio-gold" id="foso-1-6"/>
											<text id="txt-foso-1-6" x="270" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="290" cy="510" class="precio-gold" id="foso-1-4"/>
											<text id="txt-foso-1-4" x="290" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="310" cy="510" class="precio-gold" id="foso-1-2"/>
											<text id="txt-foso-1-2" x="310" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
										</a>
									</g>
									<g id="foso-der">
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="490" class="precio-gold" id="foso-2-23"/>
											<text id="txt-foso-2-23" x="650" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="490" class="precio-gold" id="foso-2-21"/>
											<text id="txt-foso-2-21" x="630" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="490" class="precio-gold" id="foso-2-19"/>
											<text id="txt-foso-2-19" x="610" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="490" class="precio-gold" id="foso-2-17"/>
											<text id="txt-foso-2-17" x="590" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="490" class="precio-gold" id="foso-2-15"/>
											<text id="txt-foso-2-15" x="570" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="490" class="precio-gold" id="foso-2-13"/>
											<text id="txt-foso-2-13" x="550" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="490" class="precio-gold" id="foso-2-11"/>
											<text id="txt-foso-2-11" x="530" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="490" class="precio-gold" id="foso-2-9"/>
											<text id="txt-foso-2-9" x="510" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="490" class="precio-gold" id="foso-2-7"/>
											<text id="txt-foso-2-7" x="490" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="490" class="precio-gold" id="foso-2-5"/>
											<text id="txt-foso-2-5" x="470" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="490" class="precio-gold" id="foso-2-3"/>
											<text id="txt-foso-2-3" x="450" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="490" class="precio-gold" id="foso-2-1"/>
											<text id="txt-foso-2-1" x="430" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="650" cy="510" class="precio-gold" id="foso-1-23"/>
											<text id="txt-foso-1-23" x="650" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="630" cy="510" class="precio-gold" id="foso-1-21"/>
											<text id="txt-foso-1-21" x="630" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="610" cy="510" class="precio-gold" id="foso-1-19"/>
											<text id="txt-foso-1-19" x="610" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="590" cy="510" class="precio-gold" id="foso-1-17"/>
											<text id="txt-foso-1-17" x="590" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="570" cy="510" class="precio-gold" id="foso-1-15"/>
											<text id="txt-foso-1-15" x="570" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="550" cy="510" class="precio-gold" id="foso-1-13"/>
											<text id="txt-foso-1-13" x="550" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="530" cy="510" class="precio-gold" id="foso-1-11"/>
											<text id="txt-foso-1-11" x="530" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="510" cy="510" class="precio-gold" id="foso-1-9"/>
											<text id="txt-foso-1-9" x="510" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="490" cy="510" class="precio-gold" id="foso-1-7"/>
											<text id="txt-foso-1-7" x="490" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="470" cy="510" class="precio-gold" id="foso-1-5"/>
											<text id="txt-foso-1-5" x="470" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="450" cy="510" class="precio-gold" id="foso-1-3"/>
											<text id="txt-foso-1-3" x="450" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="8" cx="430" cy="510" class="precio-gold" id="foso-1-1"/>
											<text id="txt-foso-1-1" x="430" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
										</a>
									</g>
									<g id="escenario">
										<text x="330" y="550" class="t2" alignment-baseline="middle">ESCENARIO</text>
									</g>
								</svg>
							</div>
                        </div>
                        <p class="mt-5">
                            <span class="fs-6 text fw-bold">Simbología de butacas</span><br>
                            <span class="fs-6 text">&#9711;</span> Vista completa
                            <span class="fs-6 text">&#9681;</span> Vista parcial
                            <span class="fs-6 text">&#9634;</span> Sin visión
                        </p>
                    </div>
                </div>
            </div>
            <!--FIN PASO 2-->

        </div>
    </div>
</div>
<!--FIN ESCRITORIO-->

<!--SALA MOBILE-->
<div class="container text-center mt-3 d-block d-lg-none">
    <p class="pb-2"><strong>Selecciona un bloque</strong> para elegir tus asientos. <br>Los asientos no se reservan hasta que no se añadan al carro de compra.</p>
        <div class="row">
            <div class="col-4">
                <a href="#" role="button" class="btn btn-sm btn-ancho btn-outline btn-platea text-uppercase">Platea</a>
                <p class="btn-span-precios">Desde $</p>
            </div>
            <div class="col-4">
                <a href="#" role="button" class="btn btn-sm btn-ancho btn-outline btn-primer-piso  text-uppercase">Primer piso</a>
                <p class="btn-span-precios">Desde $</p>
            </div>
            <div class="col-4">
                <a href="#" role="button" class="btn btn-sm btn-ancho btn-outline btn-segundo-piso  text-uppercase">Segundo piso</a>
                <p class="btn-span-precios">Desde $</p>
            </div>
            <div class="col-4">
                <a href="#" role="button" class="btn btn-sm btn-ancho btn-outline btn-tercer-piso  text-uppercase">Tercer piso</a>
                <p class="btn-span-precios">Desde $</p>
            </div>
            <div class="col-4">
                <a href="#" role="button" class="btn btn-sm btn-ancho btn-outline btn-anfiteatro  text-uppercase">Anfiteatro</a>
                <p class="btn-span-precios">Desde $</p>
            </div>
            <div class="col-4">
                <a href="#" role="button" class="btn btn-sm btn-ancho btn-outline btn-galeria  text-uppercase">Galerías</a>
                <p class="btn-span-precios">Desde $</p>
            </div>
        </div>
        <div class="row">
            <div class="col-12 align-items-center">
                <a href="#" role="button" class="btn btn-sm btn-ancho btn-outline btn-foso text-uppercase">Foso</a>
                <p class="btn-span-precios">Desde $</p>
            </div>
        </div>

        <div class="col-12 align-items-center mt-1">
            <img src="img/sala-principal/T25_ Mapa_Opera-Ballet-ConciertoV2.3.svg" class="img-fluid w-50">
            <br>
            <img src="img/sala-principal/Sala-Principal-platea.svg" class="img-fluid">
            <br>
        </div>
        <div class="col-12">
            <p class="small">
                <span class="fs-6 text fw-bold">Simbología de butacas</span><br>
                <span class="fs-6 text">&#9711;</span> Vista completa
                <span class="fs-6 text">&#9681;</span> Vista parcial
                <span class="fs-4 text">&#9634;</span> Sin visión
            </p>
        </div>
		<!--PLATEA-->
		<div data-zoom-on-wheel="zoom-amount: 0.01; min-scale: 1; max-scale: 2.5;" data-pan-on-drag="button: left;" style="height: 70vh;" class="bg-light-subtle"> 
			<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 30 750 480" width="100%" height="100%">
				<defs>
					<linearGradient id="vista-parcial-precio-7" >
						<stop offset="50%" stop-color="#bababaff" />
						<stop offset="0%" stop-color="#4A337D" />
					</linearGradient>
					<linearGradient id="vista-parcial-precio-6" >
						<stop offset="50%" stop-color="#6fdaadff" />
						<stop offset="0%" stop-color="#00844C" />
					</linearGradient>
					<linearGradient id="vista-parcial-precio-5" >
						<stop offset="50%" stop-color="#daddddff" />
						<stop offset="0%" stop-color="#77CEE0" />
					</linearGradient>
					<linearGradient id="vista-parcial-precio-4" >
						<stop offset="50%" stop-color="#c6cac2ff" />
						<stop offset="0%" stop-color="#80B342" />
					</linearGradient>
					<linearGradient id="vista-parcial-precio-3" >
						<stop offset="50%" stop-color="#b4b1b4ff" />
						<stop offset="0%" stop-color="#A0579F" />
					</linearGradient>
				</defs>
				<g id="u-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="10" class="precio-2" id="u-12"/>
						<text id="txt-u-12" x="250" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="10" class="precio-2" id="u-10"/>
						<text id="txt-u-10" x="270" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="10" class="precio-2" id="u-8"/>
						<text id="txt-u-8" x="290" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="10" class="precio-2" id="u-6"/>
						<text id="txt-u-6" x="310" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="10" class="precio-2" id="u-4"/>
						<text id="txt-u-4" x="330" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="10" class="precio-2" id="u-2"/>
						<text id="txt-u-2" x="350" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="11" class="t2" text-anchor="middle" alignment-baseline="middle">U</text>
				</g>
				<g id="u-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="10" class="precio-2" id="u-11"/>
						<text id="txt-u-11" x="490" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="10" class="precio-2" id="u-9"/>
						<text id="txt-u-9" x="470" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="10" class="precio-2" id="u-7"/>
						<text id="txt-u-7" x="450" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="10" class="precio-2" id="u-5"/>
						<text id="txt-u-5" x="430" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="10" class="precio-2" id="u-3"/>
						<text id="txt-u-3" x="410" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="10" class="precio-2" id="u-1"/>
						<text id="txt-u-1" x="390" y="11" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="t-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="30" class="precio-2" id="t-16"/>
						<text id="txt-t-16" x="210" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="30" class="precio-2" id="t-14"/>
						<text id="txt-t-14" x="230" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="30" class="precio-2" id="t-12"/>
						<text id="txt-t-12" x="250" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="30" class="precio-2" id="t-10"/>
						<text id="txt-t-10" x="270" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="30" class="precio-2" id="t-8"/>
						<text id="txt-t-8" x="290" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="30" class="precio-2" id="t-6"/>
						<text id="txt-t-6" x="310" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="30" class="precio-2" id="t-4"/>
						<text id="txt-t-4" x="330" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="30" class="precio-2" id="t-2"/>
						<text id="txt-t-2" x="350" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="31" class="t2" text-anchor="middle" alignment-baseline="middle">T</text>
				</g>
				<g id="t-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="30" class="precio-2" id="t-15"/>
						<text id="txt-t-15" x="530" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="30" class="precio-2" id="t-13"/>
						<text id="txt-t-13" x="510" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="30" class="precio-2" id="t-11"/>
						<text id="txt-t-11" x="490" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="30" class="precio-2" id="t-9"/>
						<text id="txt-t-9" x="470" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="30" class="precio-2" id="t-7"/>
						<text id="txt-t-7" x="450" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="30" class="precio-2" id="t-5"/>
						<text id="txt-t-5" x="430" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="30" class="precio-2" id="t-3"/>
						<text id="txt-t-3" x="410" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="30" class="precio-2" id="t-1"/>
						<text id="txt-t-1" x="390" y="31" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="s-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="50" class="precio-2" id="s-20"/>
						<text id="txt-s-20" x="170" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="50" class="precio-2" id="s-18"/>
						<text id="txt-s-18" x="190" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="50" class="precio-1" id="s-16"/>
						<text id="txt-s-16" x="210" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="50" class="precio-1" id="s-14"/>
						<text id="txt-s-14" x="230" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="50" class="precio-1" id="s-12"/>
						<text id="txt-s-12" x="250" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="50" class="precio-1" id="s-10"/>
						<text id="txt-s-10" x="270" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="50" class="precio-gold" id="s-8"/>
						<text id="txt-s-8" x="290" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="50" class="precio-gold" id="s-6"/>
						<text id="txt-s-6" x="310" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="50" class="precio-gold" id="s-4"/>
						<text id="txt-s-4" x="330" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="50" class="precio-gold" id="s-2"/>
						<text id="txt-s-2" x="350" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="51" class="t2" text-anchor="middle" alignment-baseline="middle">S</text>
				</g>
				<g id="s-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="50" class="precio-2" id="s-19"/>
						<text id="txt-s-19" x="570" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="50" class="precio-2" id="s-17"/>
						<text id="txt-s-17" x="550" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="50" class="precio-1" id="s-15"/>
						<text id="txt-s-15" x="530" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="50" class="precio-1" id="s-13"/>
						<text id="txt-s-13" x="510" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="50" class="precio-1" id="s-11"/>
						<text id="txt-s-11" x="490" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="50" class="precio-1" id="s-9"/>
						<text id="txt-s-9" x="470" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="50" class="precio-gold" id="s-7"/>
						<text id="txt-s-7" x="450" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="50" class="precio-gold" id="s-5"/>
						<text id="txt-s-5" x="430" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="50" class="precio-gold" id="s-3"/>
						<text id="txt-s-3" x="410" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="50" class="precio-gold" id="s-1"/>
						<text id="txt-s-1" x="390" y="51" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="r-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="70" class="precio-2" id="r-22"/>
						<text id="txt-r-22" x="150" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="70" class="precio-2" id="r-20"/>
						<text id="txt-r-20" x="170" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="70" class="precio-1" id="r-18"/>
						<text id="txt-r-18" x="190" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="70" class="precio-1" id="r-16"/>
						<text id="txt-r-16" x="210" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="70" class="precio-1" id="r-14"/>
						<text id="txt-r-14" x="230" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="70" class="precio-1" id="r-12"/>
						<text id="txt-r-12" x="250" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="70" class="precio-1" id="r-10"/>
						<text id="txt-r-10" x="270" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="70" class="precio-gold" id="r-8"/>
						<text id="txt-r-8" x="290" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="70" class="precio-gold" id="r-6"/>
						<text id="txt-r-6" x="310" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="70" class="precio-gold" id="r-4"/>
						<text id="txt-r-4" x="330" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="70" class="precio-gold" id="r-2"/>
						<text id="txt-r-2" x="350" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="71" class="t2" text-anchor="middle" alignment-baseline="middle">R</text>
				</g>
				<g id="r-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="70" class="precio-2" id="r-21"/>
						<text id="txt-r-21" x="590" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="70" class="precio-2" id="r-19"/>
						<text id="txt-r-19" x="570" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="70" class="precio-1" id="r-17"/>
						<text id="txt-r-17" x="550" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="70" class="precio-1" id="r-15"/>
						<text id="txt-r-15" x="530" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="70" class="precio-1" id="r-13"/>
						<text id="txt-r-13" x="510" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="70" class="precio-1" id="r-11"/>
						<text id="txt-r-11" x="490" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="70" class="precio-1" id="r-9"/>
						<text id="txt-r-9" x="470" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="70" class="precio-gold" id="r-7"/>
						<text id="txt-r-7" x="450" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="70" class="precio-gold" id="r-5"/>
						<text id="txt-r-5" x="430" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="70" class="precio-gold" id="r-3"/>
						<text id="txt-r-3" x="410" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="70" class="precio-gold" id="r-1"/>
						<text id="txt-r-1" x="390" y="71" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="q-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="90" class="precio-2" id="q-24"/>
						<text id="txt-q-24" x="130" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="90" class="precio-2" id="q-22"/>
						<text id="txt-q-22" x="150" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="90" class="precio-1" id="q-20"/>
						<text id="txt-q-20" x="170" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="90" class="precio-1" id="q-18"/>
						<text id="txt-q-18" x="190" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="90" class="precio-1" id="q-16"/>
						<text id="txt-q-16" x="210" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="90" class="precio-1" id="q-14"/>
						<text id="txt-q-14" x="230" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="90" class="precio-1" id="q-12"/>
						<text id="txt-q-12" x="250" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="90" class="precio-1" id="q-10"/>
						<text id="txt-q-10" x="270" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="90" class="precio-gold" id="q-8"/>
						<text id="txt-q-8" x="290" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="90" class="precio-gold" id="q-6"/>
						<text id="txt-q-6" x="310" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="90" class="precio-gold" id="q-4"/>
						<text id="txt-q-4" x="330" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="90" class="precio-gold" id="q-2"/>
						<text id="txt-q-2" x="350" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="91" class="t2" text-anchor="middle" alignment-baseline="middle">Q</text>
				</g>
				<g id="q-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="90" class="precio-2" id="q-23"/>
						<text id="txt-q-23" x="610" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="90" class="precio-2" id="q-21"/>
						<text id="txt-q-21" x="590" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="90" class="precio-1" id="q-19"/>
						<text id="txt-q-19" x="570" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="90" class="precio-1" id="q-17"/>
						<text id="txt-q-17" x="550" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="90" class="precio-1" id="q-15"/>
						<text id="txt-q-15" x="530" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="90" class="precio-1" id="q-13"/>
						<text id="txt-q-13" x="510" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="90" class="precio-1" id="q-11"/>
						<text id="txt-q-11" x="490" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="90" class="precio-1" id="q-9"/>
						<text id="txt-q-9" x="470" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="90" class="precio-gold" id="q-7"/>
						<text id="txt-q-7" x="450" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="90" class="precio-gold" id="q-5"/>
						<text id="txt-q-5" x="430" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="90" class="precio-gold" id="q-3"/>
						<text id="txt-q-3" x="410" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="90" class="precio-gold" id="q-1"/>
						<text id="txt-q-1" x="390" y="91" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="p-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="110" class="precio-2" id="p-26"/>
						<text id="txt-p-26" x="110" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="110" class="precio-2" id="p-24"/>
						<text id="txt-p-24" x="130" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="110" class="precio-1" id="p-22"/>
						<text id="txt-p-22" x="150" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="110" class="precio-1" id="p-20"/>
						<text id="txt-p-20" x="170" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="110" class="precio-1" id="p-18"/>
						<text id="txt-p-18" x="190" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="110" class="precio-1" id="p-16"/>
						<text id="txt-p-16" x="210" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="110" class="precio-1" id="p-14"/>
						<text id="txt-p-14" x="230" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="110" class="precio-1" id="p-12"/>
						<text id="txt-p-12" x="250" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="110" class="precio-1" id="p-10"/>
						<text id="txt-p-10" x="270" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="110" class="precio-gold" id="p-8"/>
						<text id="txt-p-8" x="290" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="110" class="precio-gold" id="p-6"/>
						<text id="txt-p-6" x="310" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="110" class="precio-gold" id="p-4"/>
						<text id="txt-p-4" x="330" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="110" class="precio-gold" id="p-2"/>
						<text id="txt-p-2" x="350" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="111" class="t2" text-anchor="middle" alignment-baseline="middle">P</text>
				</g>
				<g id="p-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="110" class="precio-2" id="p-25"/>
						<text id="txt-p-25" x="630" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="110" class="precio-2" id="p-23"/>
						<text id="txt-p-23" x="610" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="110" class="precio-1" id="p-21"/>
						<text id="txt-p-21" x="590" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="110" class="precio-1" id="p-19"/>
						<text id="txt-p-19" x="570" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="110" class="precio-1" id="p-17"/>
						<text id="txt-p-17" x="550" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="110" class="precio-1" id="p-15"/>
						<text id="txt-p-15" x="530" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="110" class="precio-1" id="p-13"/>
						<text id="txt-p-13" x="510" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="110" class="precio-1" id="p-11"/>
						<text id="txt-p-11" x="490" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="110" class="precio-1" id="p-9"/>
						<text id="txt-p-9" x="470" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="110" class="precio-gold" id="p-7"/>
						<text id="txt-p-7" x="450" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="110" class="precio-gold" id="p-5"/>
						<text id="txt-p-5" x="430" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="110" class="precio-gold" id="p-3"/>
						<text id="txt-p-3" x="410" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="110" class="precio-gold" id="p-1"/>
						<text id="txt-p-1" x="390" y="111" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="o-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="130" class="precio-2" id="o-26"/>
						<text id="txt-o-26" x="110" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="130" class="precio-2" id="o-24"/>
						<text id="txt-o-24" x="130" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="130" class="precio-1" id="o-22"/>
						<text id="txt-o-22" x="150" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="130" class="precio-1" id="o-20"/>
						<text id="txt-o-20" x="170" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="130" class="precio-1" id="o-18"/>
						<text id="txt-o-18" x="190" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="130" class="precio-1" id="o-16"/>
						<text id="txt-o-16" x="210" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="130" class="precio-1" id="o-14"/>
						<text id="txt-o-14" x="230" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="130" class="precio-1" id="o-12"/>
						<text id="txt-o-12" x="250" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="130" class="precio-1" id="o-10"/>
						<text id="txt-o-10" x="270" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="130" class="precio-gold" id="o-8"/>
						<text id="txt-o-8" x="290" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="130" class="precio-gold" id="o-6"/>
						<text id="txt-o-6" x="310" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="130" class="precio-gold" id="o-4"/>
						<text id="txt-o-4" x="330" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="130" class="precio-gold" id="o-2"/>
						<text id="txt-o-2" x="350" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="131" class="t2" text-anchor="middle" alignment-baseline="middle">O</text>
				</g>
				<g id="o-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="130" class="precio-2" id="o-25"/>
						<text id="txt-o-25" x="630" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="130" class="precio-2" id="o-23"/>
						<text id="txt-o-23" x="610" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="130" class="precio-1" id="o-21"/>
						<text id="txt-o-21" x="590" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="130" class="precio-1" id="o-19"/>
						<text id="txt-o-19" x="570" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="130" class="precio-1" id="o-17"/>
						<text id="txt-o-17" x="550" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="130" class="precio-1"  id="o-15"/>
						<text id="txt-o-15" x="530" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="130" class="precio-1" id="o-13"/>
						<text id="txt-o-13" x="510" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="130" class="precio-1" id="o-11"/>
						<text id="txt-o-11" x="490" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="130" class="precio-1" id="o-9"/>
						<text id="txt-o-9" x="470" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="130" class="precio-gold" id="o-7"/>
						<text id="txt-o-7" x="450" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="130" class="precio-gold" id="o-5"/>
						<text id="txt-o-5" x="430" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="130" class="precio-gold" id="o-3"/>
						<text id="txt-o-3" x="410" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="130" class="precio-gold" id="o-1"/>
						<text id="txt-o-1" x="390" y="131" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="n-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="150" class="precio-2" id="n-28"/>
						<text id="txt-n-28" x="90" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="150" class="precio-2" id="n-26"/>
						<text id="txt-n-26" x="110" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="150" class="precio-gold" id="n-24"/>
						<text id="txt-n-24" x="130" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="150" class="precio-gold" id="n-22"/>
						<text id="txt-n-22" x="150" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="150" class="precio-gold" id="n-20"/>
						<text id="txt-n-20" x="170" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="150" class="precio-gold" id="n-18"/>
						<text id="txt-n-18" x="190" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="150" class="precio-gold" id="n-16"/>
						<text id="txt-n-16" x="210" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="150" class="precio-gold" id="n-14"/>
						<text id="txt-n-14" x="230" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="150" class="precio-gold" id="n-12"/>
						<text id="txt-n-12" x="250" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="150" class="precio-gold" id="n-10"/>
						<text id="txt-n-10" x="270" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="150" class="precio-gold" id="n-8"/>
						<text id="txt-n-8" x="290" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="150" class="precio-gold" id="n-6"/>
						<text id="txt-n-6" x="310" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="150" class="precio-gold" id="n-4"/>
						<text id="txt-n-4" x="330" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="150" class="precio-gold" id="n-2"/>
						<text id="txt-n-2" x="350" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="151" class="t2" text-anchor="middle" alignment-baseline="middle">N</text>
				</g>
				<g id="n-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="150" class="precio-2" id="n-27"/>
						<text id="txt-n-27" x="650" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="150" class="precio-2" id="n-25"/>
						<text id="txt-n-25" x="630" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="150" class="precio-gold" id="n-23"/>
						<text id="txt-n-23" x="610" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="150" class="precio-gold" id="n-21"/>
						<text id="txt-n-21" x="590" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="150" class="precio-gold" id="n-19"/>
						<text id="txt-n-19" x="570" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="150" class="precio-gold" id="n-17"/>
						<text id="txt-n-17" x="550" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="150" class="precio-gold" id="n-15"/>
						<text id="txt-n-15" x="530" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="150" class="precio-gold" id="n-13"/>
						<text id="txt-n-13" x="510" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="150" class="precio-gold" id="n-11"/>
						<text id="txt-n-11" x="490" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="150" class="precio-gold" id="n-9"/>
						<text id="txt-n-9" x="470" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="150" class="precio-gold" id="n-7"/>
						<text id="txt-n-7" x="450" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="150" class="precio-gold" id="n-5"/>
						<text id="txt-n-5" x="430" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="150" class="precio-gold" id="n-3"/>
						<text id="txt-n-3" x="410" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="150" class="precio-gold" id="n-1"/>
						<text id="txt-n-1" x="390" y="151" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="m-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="170" class="precio-2" id="m-28"/>
						<text id="txt-m-28" x="90" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="170" class="precio-2" id="m-26"/>
						<text id="txt-m-26" x="110" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="170" class="precio-gold" id="m-24"/>
						<text id="txt-m-24" x="130" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="170" class="precio-gold" id="m-22"/>
						<text id="txt-m-22" x="150" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="170" class="precio-gold" id="m-20"/>
						<text id="txt-m-20" x="170" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="170" class="precio-gold" id="m-18"/>
						<text id="txt-m-18" x="190" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="170" class="precio-gold" id="m-16"/>
						<text id="txt-m-16" x="210" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="170" class="precio-gold" id="m-14"/>
						<text id="txt-m-14" x="230" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="170" class="precio-gold" id="m-12"/>
						<text id="txt-m-12" x="250" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="170" class="precio-gold" id="m-10"/>
						<text id="txt-m-10" x="270" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="170" class="precio-gold" id="m-8"/>
						<text id="txt-m-8" x="290" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="170" class="precio-gold" id="m-6"/>
						<text id="txt-m-6" x="310" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="170" class="precio-gold" id="m-4"/>
						<text id="txt-m-4" x="330" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="170" class="precio-gold" id="m-2"/>
						<text id="txt-m-2" x="350" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="171" class="t2" text-anchor="middle" alignment-baseline="middle">M</text>
				</g>
				<g id="m-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="170" class="precio-2" id="m-27"/>
						<text id="txt-m-27" x="650" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="170" class="precio-2" id="m-25"/>
						<text id="txt-m-25" x="630" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="170" class="precio-gold" id="m-23"/>
						<text id="txt-m-23" x="610" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="170" class="precio-gold" id="m-21"/>
						<text id="txt-m-21" x="590" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="170" class="precio-gold" id="m-19"/>
						<text id="txt-m-19" x="570" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="170" class="precio-gold" id="m-17"/>
						<text id="txt-m-17" x="550" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="170" class="precio-gold" id="m-15"/>
						<text id="txt-m-15" x="530" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="170" class="precio-gold" id="m-13"/>
						<text id="txt-m-13" x="510" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="170" class="precio-gold" id="m-11"/>
						<text id="txt-m-11" x="490" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="170" class="precio-gold" id="m-9"/>
						<text id="txt-m-9" x="470" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="170" class="precio-gold" id="m-7"/>
						<text id="txt-m-7" x="450" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="170" class="precio-gold" id="m-5"/>
						<text id="txt-m-5" x="430" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="170" class="precio-gold" id="m-3"/>
						<text id="txt-m-3" x="410" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="170" class="precio-gold" id="m-1"/>
						<text id="txt-m-1" x="390" y="171" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="l-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="190" class="precio-2" id="l-28"/>
						<text id="txt-l-28" x="90" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="190" class="precio-2" id="l-26"/>
						<text id="txt-l-26" x="110" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="190" class="precio-gold" id="l-24"/>
						<text id="txt-l-24" x="130" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="190" class="precio-gold" id="l-22"/>
						<text id="txt-l-22" x="150" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="190" class="precio-gold" id="l-20"/>
						<text id="txt-l-20" x="170" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="190" class="precio-gold" id="l-18"/>
						<text id="txt-l-18" x="190" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="190" class="precio-gold" id="l-16"/>
						<text id="txt-l-16" x="210" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="190" class="precio-gold" id="l-14"/>
						<text id="txt-l-14" x="230" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="190" class="precio-gold" id="l-12"/>
						<text id="txt-l-12" x="250" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="190" class="precio-gold" id="l-10"/>
						<text id="txt-l-10" x="270" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="190" class="precio-gold" id="l-8"/>
						<text id="txt-l-8" x="290" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="190" class="precio-gold" id="l-6"/>
						<text id="txt-l-6" x="310" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="190" class="precio-gold" id="l-4"/>
						<text id="txt-l-4" x="330" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="190" class="precio-gold" id="l-2"/>
						<text id="txt-l-2" x="350" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="191" class="t2" text-anchor="middle" alignment-baseline="middle">L</text>
				</g>
				<g id="l-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="190" class="precio-2" id="l-27"/>
						<text id="txt-l-27" x="650" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="190" class="precio-2" id="l-25"/>
						<text id="txt-l-25" x="630" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="190" class="precio-gold" id="l-23"/>
						<text id="txt-l-23" x="610" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="190" class="precio-gold" id="l-21"/>
						<text id="txt-l-21" x="590" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="190" class="precio-gold" id="l-19"/>
						<text id="txt-l-19" x="570" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="190" class="precio-gold" id="l-17"/>
						<text id="txt-l-17" x="550" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="190" class="precio-gold" id="l-15"/>
						<text id="txt-l-15" x="530" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="190" class="precio-gold" id="l-13"/>
						<text id="txt-l-13" x="510" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="190" class="precio-gold" id="l-11"/>
						<text id="txt-l-11" x="490" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="190" class="precio-gold" id="l-9"/>
						<text id="txt-l-9" x="470" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="190" class="precio-gold" id="l-7"/>
						<text id="txt-l-7" x="450" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="190" class="precio-gold" id="l-5"/>
						<text id="txt-l-5" x="430" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="190" class="precio-gold" id="l-3"/>
						<text id="txt-l-3" x="410" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="190" class="precio-gold" id="l-1"/>
						<text id="txt-l-1" x="390" y="191" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="k-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="210" class="precio-2" id="k-26"/>
						<text id="txt-k-26" x="110" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="210" class="precio-gold" id="k-24"/>
						<text id="txt-k-24" x="130" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="210" class="precio-gold" id="k-22"/>
						<text id="txt-k-22" x="150" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="210" class="precio-gold" id="k-20"/>
						<text id="txt-k-20" x="170" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="210" class="precio-gold" id="k-18"/>
						<text id="txt-k-18" x="190" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="210" class="precio-gold" id="k-16"/>
						<text id="txt-k-16" x="210" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="210" class="precio-gold" id="k-14"/>
						<text id="txt-k-14" x="230" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="210" class="precio-gold" id="k-12"/>
						<text id="txt-k-12" x="250" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="210" class="precio-gold" id="k-10"/>
						<text id="txt-k-10" x="270" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="210" class="precio-gold" id="k-8"/>
						<text id="txt-k-8" x="290" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="210" class="precio-gold" id="k-6"/>
						<text id="txt-k-6" x="310" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="210" class="precio-gold" id="k-4"/>
						<text id="txt-k-4" x="330" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="210" class="precio-gold" id="k-2"/>
						<text id="txt-k-2" x="350" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="211" class="t2" text-anchor="middle" alignment-baseline="middle">K</text>
				</g>
				<g id="k-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="210" class="precio-2" id="k-25"/>
						<text id="txt-k-25" x="630" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="210" class="precio-gold"  id="k-23"/>
						<text id="txt-k-23" x="610" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="210" class="precio-gold" id="k-21"/>
						<text id="txt-k-21" x="590" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="210" class="precio-gold" id="k-19"/>
						<text id="txt-k-19" x="570" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="210" class="precio-gold" id="k-17"/>
						<text id="txt-k-17" x="550" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="210" class="precio-gold" id="k-15"/>
						<text id="txt-k-15" x="530" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="210" class="precio-gold" id="k-13"/>
						<text id="txt-k-13" x="510" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="210" class="precio-gold" id="k-11"/>
						<text id="txt-k-11" x="490" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="210" class="precio-gold" id="k-9"/>
						<text id="txt-k-9" x="470" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="210" class="precio-gold" id="k-7"/>
						<text id="txt-k-7" x="450" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="210" class="precio-gold" id="k-5"/>
						<text id="txt-k-5" x="430" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="210" class="precio-gold" id="k-3"/>
						<text id="txt-k-3" x="410" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="210" class="precio-gold" id="k-1"/>
						<text id="txt-k-1" x="390" y="211" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="j-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="230" class="precio-gold" id="j-26"/>
						<text id="txt-j-26" x="110" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="230" class="precio-gold" id="j-24"/>
						<text id="txt-j-24" x="130" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="230" class="precio-gold" id="j-22"/>
						<text id="txt-j-22" x="150" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="230" class="precio-gold" id="j-20"/>
						<text id="txt-j-20" x="170" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="230" class="precio-gold" id="j-18"/>
						<text id="txt-j-18" x="190" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="230" class="precio-gold" id="j-16"/>
						<text id="txt-j-16" x="210" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="230" class="precio-gold" id="j-14"/>
						<text id="txt-j-14" x="230" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="230" class="precio-gold" id="j-12"/>
						<text id="txt-j-12" x="250" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="230" class="precio-gold" id="j-10"/>
						<text id="txt-j-10" x="270" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="230" class="precio-gold" id="j-8"/>
						<text id="txt-j-8" x="290" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="230" class="precio-gold" id="j-6"/>
						<text id="txt-j-6" x="310" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="230" class="precio-gold" id="j-4"/>
						<text id="txt-j-4" x="330" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="230" class="precio-gold" id="j-2"/>
						<text id="txt-j-2" x="350" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="231" class="t2" text-anchor="middle" alignment-baseline="middle">J</text>
				</g>
				<g id="j-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="230" class="precio-gold" id="j-25"/>
						<text id="txt-j-25" x="630" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="230" class="precio-gold" id="j-23"/>
						<text id="txt-j-23" x="610" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="230" class="precio-gold" id="j-21"/>
						<text id="txt-j-21" x="590" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="230" class="precio-gold" id="j-19"/>
						<text id="txt-j-19" x="570" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="230" class="precio-gold" id="j-17"/>
						<text id="txt-j-17" x="550" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="230" class="precio-gold" id="j-15"/>
						<text id="txt-j-15" x="530" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="230" class="precio-gold" id="j-13"/>
						<text id="txt-j-13" x="510" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="230" class="precio-gold" id="j-11"/>
						<text id="txt-j-11" x="490" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="230" class="precio-gold" id="j-9"/>
						<text id="txt-j-9" x="470" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="230" class="precio-gold" id="j-7"/>
						<text id="txt-j-7" x="450" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="230" class="precio-gold" id="j-5"/>
						<text id="txt-j-5" x="430" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="230" class="precio-gold" id="j-3"/>
						<text id="txt-j-3" x="410" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="230" class="precio-gold" id="j-1"/>
						<text id="txt-j-1" x="390" y="231" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="i-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="270" class="precio-gold" id="i-26"/>
						<text id="txt-i-26" x="110" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="270" class="precio-gold" id="i-24"/>
						<text id="txt-i-24" x="130" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="270" class="precio-gold" id="i-22"/>
						<text id="txt-i-22" x="150" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="270" class="precio-gold" id="i-20"/>
						<text id="txt-i-20" x="170" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="270" class="precio-gold" id="i-18"/>
						<text id="txt-i-18" x="190" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="270" class="precio-gold" id="i-16"/>
						<text id="txt-i-16" x="210" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="270" class="precio-gold" id="i-14"/>
						<text id="txt-i-14" x="230" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="270" class="precio-gold" id="i-12"/>
						<text id="txt-i-12" x="250" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="270" class="precio-gold" id="i-10"/>
						<text id="txt-i-10" x="270" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="270" class="precio-gold" id="i-8"/>
						<text id="txt-i-8" x="290" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="270" class="precio-gold" id="i-6"/>
						<text id="txt-i-6" x="310" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="270" class="precio-gold" id="i-4"/>
						<text id="txt-i-4" x="330" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="270" class="precio-gold" id="i-2"/>
						<text id="txt-i-2" x="350" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="271" class="t2" text-anchor="middle" alignment-baseline="middle">I</text>
				</g>
				<g id="i-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="270" class="precio-gold" id="i-25"/>
						<text id="txt-i-25" x="630" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="270" class="precio-gold" id="i-23"/>
						<text id="txt-i-23" x="610" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="270" class="precio-gold" id="i-21"/>
						<text id="txt-i-21" x="590" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="270" class="precio-gold" id="i-19"/>
						<text id="txt-i-19" x="570" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="270" class="precio-gold" id="i-17"/>
						<text id="txt-i-17" x="550" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="270" class="precio-gold" id="i-15"/>
						<text id="txt-i-15" x="530" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="270" class="precio-gold" id="i-13"/>
						<text id="txt-i-13" x="510" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="270" class="precio-gold" id="i-11"/>
						<text id="txt-i-11" x="490" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="270" class="precio-gold" id="i-9"/>
						<text id="txt-i-9" x="470" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="270" class="precio-gold" id="i-7"/>
						<text id="txt-i-7" x="450" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="270" class="precio-gold" id="i-5"/>
						<text id="txt-i-5" x="430" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="270" class="precio-gold" id="i-3"/>
						<text id="txt-i-3" x="410" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="270" class="precio-gold" id="i-1"/>
						<text id="txt-i-1" x="390" y="271" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="h-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<!-- <rect width="15" height="15" x="3" y="282" class="nodisponible" /> -->
						<circle r="8" cx="10" cy="290" fill="url('#vista-parcial-precio-4')" id="h-36"/>
						<text id="txt-h-36" x="10" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">36</text>
					</a>
					<!-- <a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca btn-txt-butaca-nodisponible"> -->
						<circle r="8" cx="30" cy="290" class="nodisponible" fill="url('#vista-parcial-precio-4')" id="h-34"/>
						<text id="txt-h-34" x="30" y="291" class="t1-nodisponible" text-anchor="middle" alignment-baseline="middle">34</text>
					<!-- </a> -->
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="50" cy="290" fill="url('#vista-parcial-precio-4')" id="h-32"/>
						<text id="txt-h-32" x="50" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="70" cy="290" fill="url('#vista-parcial-precio-4')" id="h-30"/>
						<text id="txt-h-30" x="70" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="290" fill="url('#vista-parcial-precio-3')" id="h-28"/>
						<text id="txt-h-28" x="90" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="290" class="precio-2" id="h-26"/>
						<text id="txt-h-26" x="110" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="290" class="precio-2" id="h-24"/>
						<text id="txt-h-24" x="130" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="290" class="precio-gold" id="h-22"/>
						<text id="txt-h-22" x="150" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="290" class="precio-gold" id="h-20"/>
						<text id="txt-h-20" x="170" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="290" class="precio-gold" id="h-18"/>
						<text id="txt-h-18" x="190" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="290" class="precio-gold" id="h-16"/>
						<text id="txt-h-16" x="210" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="290" class="precio-gold" id="h-14"/>
						<text id="txt-h-14" x="230" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="290" class="precio-gold" id="h-12"/>
						<text id="txt-h-12" x="250" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="290" class="precio-gold" id="h-10"/>
						<text id="txt-h-10" x="270" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="290" class="precio-gold" id="h-8"/>
						<text id="txt-h-8" x="290" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="290" class="precio-gold" id="h-6"/>
						<text id="txt-h-6" x="310" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="290" class="precio-gold" id="h-4"/>
						<text id="txt-h-4" x="330" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="290" class="precio-gold" id="h-2"/>
						<text id="txt-h-2" x="350" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="291" class="t2" text-anchor="middle" alignment-baseline="middle">H</text>
				</g>
				<g id="h-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="730" cy="290" fill="url('#vista-parcial-precio-4')" id="h-35"/>
						<text id="txt-h-35" x="730" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">35</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="710" cy="290" fill="url('#vista-parcial-precio-4')" id="h-33"/>
						<text id="txt-h-33" x="710" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">33</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="690" cy="290" fill="url('#vista-parcial-precio-4')" id="h-31"/>
						<text id="txt-h-31" x="690" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="670" cy="290" fill="url('#vista-parcial-precio-4')" id="h-29"/>
						<text id="txt-h-29" x="670" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="290" fill="url('#vista-parcial-precio-3')" id="h-27"/>
						<text id="txt-h-27" x="650" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="290" class="precio-2" id="h-25"/>
						<text id="txt-h-25" x="630" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="290" class="precio-2" id="h-23"/>
						<text id="txt-h-23" x="610" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="290" class="precio-gold" id="h-21"/>
						<text id="txt-h-21" x="590" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="290" class="precio-gold" id="h-19"/>
						<text id="txt-h-19" x="570" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="290" class="precio-gold" id="h-17"/>
						<text id="txt-h-17" x="550" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="290" class="precio-gold" id="h-15"/>
						<text id="txt-h-15" x="530" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="290" class="precio-gold" id="h-13"/>
						<text id="txt-h-13" x="510" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="290" class="precio-gold" id="h-11"/>
						<text id="txt-h-11" x="490" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="290" class="precio-gold" id="h-9"/>
						<text id="txt-h-9" x="470" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="290" class="precio-gold" id="h-7"/>
						<text id="txt-h-7" x="450" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="290" class="precio-gold" id="h-5"/>
						<text id="txt-h-5" x="430" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="290" class="precio-gold" id="h-3"/>
						<text id="txt-h-3" x="410" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="290" class="precio-gold" id="h-1"/>
						<text id="txt-h-1" x="390" y="291" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="g-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="50" cy="310" fill="url('#vista-parcial-precio-4')" id="g-32"/>
						<text id="txt-g-32" x="50" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">32</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="70" cy="310" fill="url('#vista-parcial-precio-4')" id="g-30"/>
						<text id="txt-g-30" x="70" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="310" fill="url('#vista-parcial-precio-3')" id="g-28"/>
						<text id="txt-g-28" x="90" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="310" class="precio-2" id="g-26"/>
						<text id="txt-g-26" x="110" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="310" class="precio-2" id="g-24"/>
						<text id="txt-g-24" x="130" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="310" class="precio-gold" id="g-22"/>
						<text id="txt-g-22" x="150" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="310" class="precio-gold" id="g-20"/>
						<text id="txt-g-20" x="170" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="310" class="precio-gold" id="g-18"/>
						<text id="txt-g-18" x="190" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="310" class="precio-gold" id="g-16"/>
						<text id="txt-g-16" x="210" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="310" class="precio-gold" id="g-14"/>
						<text id="txt-g-14" x="230" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="310" class="precio-gold" id="g-12"/>
						<text id="txt-g-12" x="250" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="310" class="precio-gold" id="g-10"/>
						<text id="txt-g-10" x="270" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="310" class="precio-gold" id="g-8"/>
						<text id="txt-g-8" x="290" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="310" class="precio-gold" id="g-6"/>
						<text id="txt-g-6" x="310" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="310" class="precio-gold" id="g-4"/>
						<text id="txt-g-4" x="330" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="310" class="precio-gold" id="g-2"/>
						<text id="txt-g-2" x="350" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="311" class="t2" text-anchor="middle" alignment-baseline="middle">G</text>
				</g>
				<g id="g-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="690" cy="310" fill="url('#vista-parcial-precio-4')" id="g-31"/>
						<text id="txt-g-31" x="690" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">31</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="670" cy="310" fill="url('#vista-parcial-precio-4')" id="g-29"/>
						<text id="txt-g-29" x="670" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="310" fill="url('#vista-parcial-precio-3')" id="g-27"/>
						<text id="txt-g-27" x="650" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="310" class="precio-2" id="g-25"/>
						<text id="txt-g-25" x="630" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="310" class="precio-2" id="g-23"/>
						<text id="txt-g-23" x="610" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="310" class="precio-gold" id="g-21"/>
						<text id="txt-g-21" x="590" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="310" class="precio-gold" id="g-19"/>
						<text id="txt-g-19" x="570" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="310" class="precio-gold" id="g-17"/>
						<text id="txt-g-17" x="550" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="310" class="precio-gold" id="g-15"/>
						<text id="txt-g-15" x="530" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="310" class="precio-gold" id="g-13"/>
						<text id="txt-g-13" x="510" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="310" class="precio-gold" id="g-11"/>
						<text id="txt-g-11" x="490" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="310" class="precio-gold" id="g-9"/>
						<text id="txt-g-9" x="470" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="310" class="precio-gold" id="g-7"/>
						<text id="txt-g-7" x="450" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="310" class="precio-gold" id="g-5"/>
						<text id="txt-g-5" x="430" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="310" class="precio-gold" id="g-3"/>
						<text id="txt-g-3" x="410" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="310" class="precio-gold" id="g-1"/>
						<text id="txt-g-1" x="390" y="311" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="f-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="70" cy="330" fill="url('#vista-parcial-precio-3')" id="f-30"/>
						<text id="txt-f-30" x="70" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="330" fill="url('#vista-parcial-precio-3')" id="f-28"/>
						<text id="txt-f-28" x="90" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="330" class="precio-2" id="f-26"/>
						<text id="txt-f-26" x="110" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="330" class="precio-2" id="f-24"/>
						<text id="txt-f-24" x="130" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="330" class="precio-1" id="f-22"/>
						<text id="txt-f-22" x="150" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="330" class="precio-1" id="f-20"/>
						<text id="txt-f-20" x="170" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="330" class="precio-1" id="f-18"/>
						<text id="txt-f-18" x="190" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="330" class="precio-1" id="f-16"/>
						<text id="txt-f-16" x="210" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="330" class="precio-1" id="f-14"/>
						<text id="txt-f-14" x="230" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="330" class="precio-1" id="f-12"/>
						<text id="txt-f-12" x="250" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="330" class="precio-gold" id="f-10"/>
						<text id="txt-f-10" x="270" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="330" class="precio-gold" id="f-8"/>
						<text id="txt-f-8" x="290" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="330" class="precio-gold" id="f-6"/>
						<text id="txt-f-6" x="310" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="330" class="precio-gold" id="f-4"/>
						<text id="txt-f-4" x="330" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="330" class="precio-gold" id="f-2"/>
						<text id="txt-f-2" x="350" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="331" class="t2" text-anchor="middle" alignment-baseline="middle">F</text>
				</g>
				<g id="f-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="670" cy="330" fill="url('#vista-parcial-precio-3')" id="f-29"/>
						<text id="txt-f-29" x="670" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="330" fill="url('#vista-parcial-precio-3')" id="f-27"/>
						<text id="txt-f-27" x="650" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="330" class="precio-2" id="f-25"/>
						<text id="txt-f-25" x="630" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="330" class="precio-2" id="f-23"/>
						<text id="txt-f-23" x="610" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="330" class="precio-1" id="f-21"/>
						<text id="txt-f-21" x="590" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="330" class="precio-1" id="f-19"/>
						<text id="txt-f-19" x="570" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="330" class="precio-1" id="f-17"/>
						<text id="txt-f-17" x="550" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="330" class="precio-1"  id="f-15"/>
						<text id="txt-f-15" x="530" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="330" class="precio-1" id="f-13"/>
						<text id="txt-f-13" x="510" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="330" class="precio-1" id="f-11"/>
						<text id="txt-f-11" x="490" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="330" class="precio-gold" id="f-9"/>
						<text id="txt-f-9" x="470" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="330" class="precio-gold"  id="f-7"/>
						<text id="txt-f-7" x="450" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="330" class="precio-gold" id="f-5"/>
						<text id="txt-f-5" x="430" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="330" class="precio-gold" id="f-3"/>
						<text id="txt-f-3" x="410" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="330" class="precio-gold" id="f-1"/>
						<text id="txt-f-1" x="390" y="331" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="e-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="70" cy="350" fill="url('#vista-parcial-precio-3')" id="e-30"/>
						<text id="txt-e-30" x="70" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">30</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="350" fill="url('#vista-parcial-precio-3')" id="e-28"/>
						<text id="txt-e-28" x="90" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="350" class="precio-2" id="e-26"/>
						<text id="txt-e-26" x="110" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="350" class="precio-2" id="e-24"/>
						<text id="txt-e-24" x="130" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="350" class="precio-1" id="e-22"/>
						<text id="txt-e-22" x="150" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="350" class="precio-1" id="e-20"/>
						<text id="txt-e-20" x="170" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="350" class="precio-1" id="e-18"/>
						<text id="txt-e-18" x="190" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="350" class="precio-1" id="e-16"/>
						<text id="txt-e-16" x="210" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="350" class="precio-1" id="e-14"/>
						<text id="txt-e-14" x="230" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="350" class="precio-1" id="e-12"/>
						<text id="txt-e-12" x="250" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="350" class="precio-gold" id="e-10"/>
						<text id="txt-e-10" x="270" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="350" class="precio-gold" id="e-8"/>
						<text id="txt-e-8" x="290" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="350" class="precio-gold" id="e-6"/>
						<text id="txt-e-6" x="310" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="350" class="precio-gold" id="e-4"/>
						<text id="txt-e-4" x="330" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="350" class="precio-gold" id="e-2"/>
						<text id="txt-e-2" x="350" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="351" class="t2" text-anchor="middle" alignment-baseline="middle">E</text>
				</g>
				<g id="e-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="670" cy="350" fill="url('#vista-parcial-precio-3')" id="e-29"/>
						<text id="txt-e-29" x="670" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">29</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="350" fill="url('#vista-parcial-precio-3')" id="e-27"/>
						<text id="txt-e-27" x="650" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="350" class="precio-2" id="e-25"/>
						<text id="txt-e-25" x="630" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="350" class="precio-2" id="e-23"/>
						<text id="txt-e-23" x="610" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="350" class="precio-1" id="e-21"/>
						<text id="txt-e-21" x="590" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="350" class="precio-1" id="e-19"/>
						<text id="txt-e-19" x="570" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="350" class="precio-1" id="e-17"/>
						<text id="txt-e-17" x="550" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="350" class="precio-1" id="e-15"/>
						<text id="txt-e-15" x="530" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="350" class="precio-1" id="e-13"/>
						<text id="txt-e-13" x="510" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="350" class="precio-1" id="e-11"/>
						<text id="txt-e-11" x="490" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="350" class="precio-gold" id="e-9"/>
						<text id="txt-e-9" x="470" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="350" class="precio-gold" id="e-7"/>
						<text id="txt-e-7" x="450" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="350" class="precio-gold" id="e-5"/>
						<text id="txt-e-5" x="430" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="350" class="precio-gold" id="e-3"/>
						<text id="txt-e-3" x="410" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="350" class="precio-gold" id="e-1"/>
						<text id="txt-e-1" x="390" y="351" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="d-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="370" fill="url('#vista-parcial-precio-3')" id="d-28"/>
						<text id="txt-d-28" x="90" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="370" class="precio-2" id="d-26"/>
						<text id="txt-d-26" x="110" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="370" class="precio-2" id="d-24"/>
						<text id="txt-d-24" x="130" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="370" class="precio-2" id="d-22"/>
						<text id="txt-d-22" x="150" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="370" class="precio-1" id="d-20"/>
						<text id="txt-d-20" x="170" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="370" class="precio-1" id="d-18"/>
						<text id="txt-d-18" x="190" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="370" class="precio-1" id="d-16"/>
						<text id="txt-d-16" x="210" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="370" class="precio-1" id="d-14"/>
						<text id="txt-d-14" x="230" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="370" class="precio-1" id="d-12"/>
						<text id="txt-d-12" x="250" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="370" class="precio-1" id="d-10"/>
						<text id="txt-d-10" x="270" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="370" class="precio-1" id="d-8"/>
						<text id="txt-d-8" x="290" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="370" class="precio-1" id="d-6"/>
						<text id="txt-d-6" x="310" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="370" class="precio-1" id="d-4"/>
						<text id="txt-d-4" x="330" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="370" class="precio-1" id="d-2"/>
						<text id="txt-d-2" x="350" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="371" class="t2" text-anchor="middle" alignment-baseline="middle">D</text>
				</g>
				<g id="d-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="370" fill="url('#vista-parcial-precio-3')" id="d-27"/>
						<text id="txt-d-27" x="650" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="370" class="precio-2" id="d-25"/>
						<text id="txt-d-25" x="630" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="370" class="precio-2" id="d-23"/>
						<text id="txt-d-23" x="610" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="370" class="precio-2" id="d-21"/>
						<text id="txt-d-21" x="590" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="370" class="precio-1" id="d-19"/>
						<text id="txt-d-19" x="570" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="370" class="precio-1" id="d-17"/>
						<text id="txt-d-17" x="550" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="370" class="precio-1" id="d-15"/>
						<text id="txt-d-15" x="530" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="370" class="precio-1" id="d-13"/>
						<text id="txt-d-13" x="510" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="370" class="precio-1" id="d-11"/>
						<text id="txt-d-11" x="490" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="370" class="precio-1" id="d-9"/>
						<text id="txt-d-9" x="470" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="370" class="precio-1" id="d-7"/>
						<text id="txt-d-7" x="450" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="370" class="precio-1" id="d-5"/>
						<text id="txt-d-5" x="430" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="370" class="precio-1" id="d-3"/>
						<text id="txt-d-3" x="410" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="370" class="precio-1" id="d-1"/>
						<text id="txt-d-1" x="390" y="371" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="c-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="390" fill="url('#vista-parcial-precio-3')" id="c-28"/>
						<text id="txt-c-28" x="90" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="390" class="precio-2" id="c-26"/>
						<text id="txt-c-26" x="110" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="390" class="precio-2" id="c-24"/>
						<text id="txt-c-24" x="130" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="390" class="precio-2" id="c-22"/>
						<text id="txt-c-22" x="150" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="390" class="precio-1" id="c-20"/>
						<text id="txt-c-20" x="170" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="390" class="precio-1" id="c-18"/>
						<text id="txt-c-18" x="190" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="390" class="precio-1" id="c-16"/>
						<text id="txt-c-16" x="210" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="390" class="precio-1" id="c-14"/>
						<text id="txt-c-14" x="230" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="390" class="precio-1" id="c-12"/>
						<text id="txt-c-12" x="250" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="390" class="precio-1" id="c-10"/>
						<text id="txt-c-10" x="270" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="390" class="precio-1" id="c-8"/>
						<text id="txt-c-8" x="290" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="390" class="precio-1" id="c-6"/>
						<text id="txt-c-6" x="310" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="390" class="precio-1" id="c-4"/>
						<text id="txt-c-4" x="330" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="390" class="precio-1" id="c-2"/>
						<text id="txt-c-2" x="350" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="391" class="t2" text-anchor="middle" alignment-baseline="middle">C</text>
				</g>
				<g id="c-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="390" fill="url('#vista-parcial-precio-3')" id="c-27"/>
						<text id="txt-c-27" x="650" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="390" class="precio-2" id="c-25"/>
						<text id="txt-c-25" x="630" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="390" class="precio-2" id="c-23"/>
						<text id="txt-c-23" x="610" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="390" class="precio-2" id="c-21"/>
						<text id="txt-c-21" x="590" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="390" class="precio-1" id="c-19"/>
						<text id="txt-c-19" x="570" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="390" class="precio-1" id="c-17"/>
						<text id="txt-c-17" x="550" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="390" class="precio-1" id="c-15"/>
						<text id="txt-c-15" x="530" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="390" class="precio-1" id="c-13"/>
						<text id="txt-c-13" x="510" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="390" class="precio-1"  id="c-11"/>
						<text id="txt-c-11" x="490" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="390" class="precio-1" id="c-9"/>
						<text id="txt-c-9" x="470" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="390" class="precio-1" id="c-7"/>
						<text id="txt-c-7" x="450" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="390" class="precio-1" id="c-5"/>
						<text id="txt-c-5" x="430" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="390" class="precio-1" id="c-3"/>
						<text id="txt-c-3" x="410" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="390" class="precio-1" id="c-1"/>
						<text id="txt-c-1" x="390" y="391" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="b-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="410" fill="url('#vista-parcial-precio-3')" id="b-28"/>
						<text id="txt-b-28" x="90" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">28</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="410" class="precio-2" id="b-26"/>
						<text id="txt-b-26" x="110" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">26</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="410" class="precio-2" id="b-24"/>
						<text id="txt-b-24" x="130" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="410" class="precio-2" id="b-22"/>
						<text id="txt-b-22" x="150" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="410" class="precio-2" id="b-20"/>
						<text id="txt-b-20" x="170" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="410" class="precio-2" id="b-18"/>
						<text id="txt-b-18" x="190" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="410" class="precio-2" id="b-16"/>
						<text id="txt-b-16" x="210" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="410" class="precio-2" id="b-14"/>
						<text id="txt-b-14" x="230" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="410" class="precio-2" id="b-12"/>
						<text id="txt-b-12" x="250" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="410" class="precio-2" id="b-10"/>
						<text id="txt-b-10" x="270" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="410" class="precio-2" id="b-8"/>
						<text id="txt-b-8" x="290" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="410" class="precio-2" id="b-6"/>
						<text id="txt-b-6" x="310" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="410" class="precio-2" id="b-4"/>
						<text id="txt-b-4" x="330" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="410" class="precio-2" id="b-2"/>
						<text id="txt-b-2" x="350" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="411" class="t2" text-anchor="middle" alignment-baseline="middle">B</text>
				</g>
				<g id="b-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="410" fill="url('#vista-parcial-precio-3')" id="b-27"/>
						<text id="txt-b-27" x="650" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">27</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="410" class="precio-2" id="b-25"/>
						<text id="txt-b-25" x="630" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">25</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="410" class="precio-2" id="b-23"/>
						<text id="txt-b-23" x="610" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="410" class="precio-2" id="b-21"/>
						<text id="txt-b-21" x="590" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="410" class="precio-2" id="b-19"/>
						<text id="txt-b-19" x="570" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="410" class="precio-2" id="b-17"/>
						<text id="txt-b-17" x="550" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="410" class="precio-2" id="b-15"/>
						<text id="txt-b-15" x="530" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="410" class="precio-2" id="b-13"/>
						<text id="txt-b-13" x="510" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="410" class="precio-2" id="b-11"/>
						<text id="txt-b-11" x="490" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="410" class="precio-2" id="b-9"/>
						<text id="txt-b-9" x="470" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="410" class="precio-2" id="b-7"/>
						<text id="txt-b-7" x="450" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="410" class="precio-2" id="b-5"/>
						<text id="txt-b-5" x="430" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="410" class="precio-2" id="b-3"/>
						<text id="txt-b-3" x="410" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="410" class="precio-2" id="b-1"/>
						<text id="txt-b-1" x="390" y="411" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="a-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="430" class="precio-2" id="a-24"/>
						<text id="txt-a-24" x="130" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="430" class="precio-2" id="a-22"/>
						<text id="txt-a-22" x="150" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="430" class="precio-2" id="a-20"/>
						<text id="txt-a-20" x="170" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="430" class="precio-2" id="a-18"/>
						<text id="txt-a-18" x="190" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="430" class="precio-2" id="a-16"/>
						<text id="txt-a-16" x="210" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="430" class="precio-2" id="a-14"/>
						<text id="txt-a-14" x="230" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="430" class="precio-2" id="a-12"/>
						<text id="txt-a-12" x="250" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="430" class="precio-2" id="a-10"/>
						<text id="txt-a-10" x="270" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="430" class="precio-2" id="a-8"/>
						<text id="txt-a-8" x="290" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="430" class="precio-2" id="a-6"/>
						<text id="txt-a-6" x="310" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="330" cy="430" class="precio-2" id="a-4"/>
						<text id="txt-a-4" x="330" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="350" cy="430" class="precio-2" id="a-2"/>
						<text id="txt-a-2" x="350" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<text x="370" y="431" class="t2" text-anchor="middle" alignment-baseline="middle">A</text>
				</g>
				<g id="a-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="430" class="precio-2" id="a-23"/>
						<text id="txt-a-23" x="610" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="430" class="precio-2" id="a-21"/>
						<text id="txt-a-21" x="590" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="430" class="precio-2" id="a-19"/>
						<text id="txt-a-19" x="570" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="430" class="precio-2" id="a-17"/>
						<text id="txt-a-17" x="550" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="430" class="precio-2" id="a-15"/>
						<text id="txt-a-15" x="530" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="430" class="precio-2" id="a-13"/>
						<text id="txt-a-13" x="510" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="430" class="precio-2" id="a-11"/>
						<text id="txt-a-11" x="490" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="430" class="precio-2" id="a-9"/>
						<text id="txt-a-9" x="470" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="430" class="precio-2" id="a-7"/>
						<text id="txt-a-7" x="450" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="430" class="precio-2" id="a-5"/>
						<text id="txt-a-5" x="430" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="410" cy="430" class="precio-2" id="a-3"/>
						<text id="txt-a-3" x="410" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="390" cy="430" class="precio-2" id="a-1"/>
						<text id="txt-a-1" x="390" y="431" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="division">
						<line x1="50" y1="460" x2="700" y2="460" stroke="gray" stroke-width="1" />
						<line x1="0" y1="480" x2="50" y2="460" stroke="gray" stroke-width="1" />
						<line x1="750" y1="480" x2="700" y2="460" stroke="gray" stroke-width="1" />
				</g>
				<g id="foso-izq">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="490" class="precio-gold" id="foso-24"/>
						<text id="txt-foso-24" x="90" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="490" class="precio-gold" id="foso-22"/>
						<text id="txt-foso-22" x="110" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="490" class="precio-gold" id="foso-20"/>
						<text id="txt-foso-20" x="130" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="490" class="precio-gold" id="foso-18"/>
						<text id="txt-foso-18" x="150" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="490" class="precio-gold" id="foso-16"/>
						<text id="txt-foso-16" x="170" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="490" class="precio-gold" id="foso-14"/>
						<text id="txt-foso-14" x="190" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="490" class="precio-gold" id="foso-12"/>
						<text id="txt-foso-12" x="210" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="490" class="precio-gold" id="foso-10"/>
						<text id="txt-foso-10" x="230" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="490" class="precio-gold" id="foso-8"/>
						<text id="txt-foso-8" x="250" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="490" class="precio-gold" id="foso-6"/>
						<text id="txt-foso-6" x="270" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="490" class="precio-gold" id="foso-4"/>
						<text id="txt-foso-4" x="290" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="490" class="precio-gold" id="foso-2"/>
						<text id="txt-foso-2" x="310" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="90" cy="510" class="precio-gold" id="foso-24"/>
						<text id="txt-foso-24" x="90" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">24</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="110" cy="510" class="precio-gold" id="foso-22"/>
						<text id="txt-foso-22" x="110" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">22</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="130" cy="510" class="precio-gold" id="foso-20"/>
						<text id="txt-foso-20" x="130" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">20</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="150" cy="510" class="precio-gold" id="foso-18"/>
						<text id="txt-foso-18" x="150" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">18</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="170" cy="510" class="precio-gold" id="foso-16"/>
						<text id="txt-foso-16" x="170" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">16</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="190" cy="510" class="precio-gold" id="foso-14"/>
						<text id="txt-foso-14" x="190" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">14</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="210" cy="510" class="precio-gold" id="foso-12"/>
						<text id="txt-foso-12" x="210" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">12</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="230" cy="510" class="precio-gold" id="foso-10"/>
						<text id="txt-foso-10" x="230" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">10</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="250" cy="510" class="precio-gold" id="foso-8"/>
						<text id="txt-foso-8" x="250" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">8</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="270" cy="510" class="precio-gold" id="foso-6"/>
						<text id="txt-foso-6" x="270" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">6</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="290" cy="510" class="precio-gold" id="foso-4"/>
						<text id="txt-foso-4" x="290" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">4</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="310" cy="510" class="precio-gold" id="foso-2"/>
						<text id="txt-foso-2" x="310" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">2</text>
					</a>
				</g>
				<g id="foso-der">
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="490" class="precio-gold" id="foso-23"/>
						<text id="txt-foso-23" x="650" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="490" class="precio-gold" id="foso-21"/>
						<text id="txt-foso-21" x="630" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="490" class="precio-gold" id="foso-19"/>
						<text id="txt-foso-19" x="610" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="490" class="precio-gold" id="foso-17"/>
						<text id="txt-foso-17" x="590" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="490" class="precio-gold" id="foso-15"/>
						<text id="txt-foso-15" x="570" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="490" class="precio-gold" id="foso-13"/>
						<text id="txt-foso-13" x="550" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="490" class="precio-gold" id="foso-11"/>
						<text id="txt-foso-11" x="530" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="490" class="precio-gold" id="foso-9"/>
						<text id="txt-foso-9" x="510" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="490" class="precio-gold" id="foso-7"/>
						<text id="txt-foso-7" x="490" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="490" class="precio-gold" id="foso-5"/>
						<text id="txt-foso-5" x="470" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="490" class="precio-gold" id="foso-3"/>
						<text id="txt-foso-3" x="450" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="490" class="precio-gold" id="foso-1"/>
						<text id="txt-foso-1" x="430" y="491" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="650" cy="510" class="precio-gold" id="foso-23"/>
						<text id="txt-foso-23" x="650" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">23</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="630" cy="510" class="precio-gold" id="foso-21"/>
						<text id="txt-foso-21" x="630" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">21</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="610" cy="510" class="precio-gold" id="foso-19"/>
						<text id="txt-foso-19" x="610" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">19</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="590" cy="510" class="precio-gold" id="foso-17"/>
						<text id="txt-foso-17" x="590" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">17</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="570" cy="510" class="precio-gold" id="foso-15"/>
						<text id="txt-foso-15" x="570" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">15</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="550" cy="510" class="precio-gold" id="foso-13"/>
						<text id="txt-foso-13" x="550" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">13</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="530" cy="510" class="precio-gold" id="foso-11"/>
						<text id="txt-foso-11" x="530" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">11</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="510" cy="510" class="precio-gold" id="foso-9"/>
						<text id="txt-foso-9" x="510" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">9</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="490" cy="510" class="precio-gold" id="foso-7"/>
						<text id="txt-foso-7" x="490" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">7</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="470" cy="510" class="precio-gold" id="foso-5"/>
						<text id="txt-foso-5" x="470" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">5</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="450" cy="510" class="precio-gold" id="foso-3"/>
						<text id="txt-foso-3" x="450" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">3</text>
					</a>
					<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
						<circle r="8" cx="430" cy="510" class="precio-gold" id="foso-1"/>
						<text id="txt-foso-1" x="430" y="511" class="t1" text-anchor="middle" alignment-baseline="middle">1</text>
					</a>
				</g>
				<g id="escenario">
					<text x="330" y="540" class="t2" alignment-baseline="middle">ESCENARIO</text>
				</g>
			</svg>
		</div>

</div>
<!--FIN SALA MOBILE-->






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
                <button type="button" class="btn btn-sm btn-outline-dark text-uppercase me-4" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-sm btn-outline-dark text-uppercase ms-4">Eliminar</button>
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
                    <span class="pe-3"><a href="#" role="button" class="btn btn-smbtn-outline-dark text-uppercase">Vaciar Carro <i class="bi bi-chevron-right"></i></a></span>
                    <span class="ps-3"><a href="espectaculo-funcion-evento-resumen.php" role="button" class="btn btn-smbtn-dark text-uppercase">Ir a pagar <i class="bi bi-chevron-right"></i></a></span>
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
<script src="https://cdn.jsdelivr.net/npm/svg-pan-zoom-container@0.5.0"></script>
</body>
</html>