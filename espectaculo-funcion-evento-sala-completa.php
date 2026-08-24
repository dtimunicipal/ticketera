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
						 <!--SALA-->
						<div class="col-12 align-items-center border">
						  <!--ANFITEATRO 4TO PISO-->
							<div data-zoom-on-wheel="zoom-aque emount: 0.01; min-scale: 0.93; max-scale: 2.5;" data-pan-on-drag="button: left;"> 
								<svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1100 700" width="1100px" height="700px" style="transform: scale(0.93); transform-origin: 0 0;">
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
									<g id="anfiteatro">
										<text x="600" y="10" class="t2" text-anchor="middle" dominant-baseline="central">Anfiteatro (4° Piso)</text>


										<text x="760" y="30" class="t2" text-anchor="middle" dominant-baseline="central">H</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="734" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-21"/>
												<text id="txt-anfi-h-21" x="734" y="30" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="721" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-19"/>
												<text id="txt-anfi-h-19" x="721" y="30" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-17"/>
												<text id="txt-anfi-h-17" x="708" y="30" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="695" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-15"/>
												<text id="txt-anfi-h-15" x="695" y="30" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-13"/>
												<text id="txt-anfi-h-13" x="682" y="30" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-11"/>
												<text id="txt-anfi-h-11" x="669" y="30" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-9"/>
												<text id="txt-anfi-h-9" x="656" y="30" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="643" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-7"/>
												<text id="txt-anfi-h-7" x="643" y="30" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-5"/>
												<text id="txt-anfi-h-5" x="630" y="30" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-3"/>
												<text id="txt-anfi-h-3" x="617" y="30" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-1"/>
												<text id="txt-anfi-h-1" x="604" y="30" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-2"/>
												<text id="txt-anfi-h-2" x="591" y="30" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-4"/>
												<text id="txt-anfi-h-4" x="578" y="30" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="565" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-6"/>
												<text id="txt-anfi-h-6" x="565" y="30" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-8"/>
												<text id="txt-anfi-h-8" x="552" y="30" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="539" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-10"/>
												<text id="txt-anfi-h-10" x="539" y="30" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-12"/>
												<text id="txt-anfi-h-12" x="526" y="30" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-14"/>
												<text id="txt-anfi-h-14" x="513" y="30" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="500" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-16"/>
												<text id="txt-anfi-h-16" x="500" y="30" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-18"/>
												<text id="txt-anfi-h-18" x="487" y="30" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="474" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-20"/>
												<text id="txt-anfi-h-20" x="474" y="30" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="461" cy="30" fill="url('#vista-parcial-precio-6')" id="anfi-h-22"/>
												<text id="txt-anfi-h-22" x="461" y="30" class="t1" text-anchor="middle" dominant-baseline="central">22</text>
											</a>
										<text x="435" y="30" class="t2" text-anchor="middle" dominant-baseline="central">H</text>

										<text x="760" y="44" class="t2" text-anchor="middle" dominant-baseline="central">G</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="44" fill="url('#vista-parcial-precio-6')" id="anfi-g-17"/>
												<text id="txt-anfi-g-17" x="708" y="44" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="695" cy="44" fill="url('#vista-parcial-precio-6')" id="anfi-g-15"/>
												<text id="txt-anfi-g-15" x="695" y="44" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-13"/>
												<text id="txt-anfi-g-13" x="682" y="44" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-11"/>
												<text id="txt-anfi-g-11" x="669" y="44" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-9"/>
												<text id="txt-anfi-g-9" x="656" y="44" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="643" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-7"/>
												<text id="txt-anfi-g-7" x="643" y="44" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-5"/>
												<text id="txt-anfi-g-5" x="630" y="44" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="44" class="precio-4" id="anfi-g-3"/>
												<text id="txt-anfi-g-3" x="617" y="44" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="44" class="precio-4" id="anfi-g-1"/>
												<text id="txt-anfi-g-1" x="604" y="44" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="44" class="precio-4" id="anfi-g-2"/>
												<text id="txt-anfi-g-2" x="591" y="44" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="44" class="precio-4" id="anfi-g-4"/>
												<text id="txt-anfi-g-4" x="578" y="44" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="565" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-6"/>
												<text id="txt-anfi-g-6" x="565" y="44" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-8"/>
												<text id="txt-anfi-g-8" x="552" y="44" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="539" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-10"/>
												<text id="txt-anfi-g-10" x="539" y="44" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-12"/>
												<text id="txt-anfi-g-12" x="526" y="44" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="44" fill="url('#vista-parcial-precio-5')" id="anfi-g-14"/>
												<text id="txt-anfi-g-14" x="513" y="44" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="500" cy="44" fill="url('#vista-parcial-precio-6')" id="anfi-g-16"/>
												<text id="txt-anfi-g-16" x="500" y="44" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="44" fill="url('#vista-parcial-precio-6')" id="anfi-g-18"/>
												<text id="txt-anfi-g-18" x="487" y="44" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
										<text x="435" y="44" class="t2" text-anchor="middle" dominant-baseline="central">G</text>

										<text x="760" y="60" class="t2" text-anchor="middle" dominant-baseline="central">F</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="747" cy="60" fill="url('#vista-parcial-precio-6')" id="anfi-f-23"/>
												<text id="txt-anfi-f-23" x="747" y="60" class="t1" text-anchor="middle" dominant-baseline="central">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="734" cy="60" fill="url('#vista-parcial-precio-6')" id="anfi-f-21"/>
												<text id="txt-anfi-f-21" x="734" y="60" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="721" cy="60" fill="url('#vista-parcial-precio-5')" id="anfi-f-19"/>
												<text id="txt-anfi-f-19" x="721" y="60" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="60" fill="url('#vista-parcial-precio-5')" id="anfi-f-17"/>
												<text id="txt-anfi-f-17" x="708" y="60" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="695" cy="60" fill="url('#vista-parcial-precio-5')" id="anfi-f-15"/>
												<text id="txt-anfi-f-15" x="695" y="60" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="60" fill="url('#vista-parcial-precio-5')" id="anfi-f-13"/>
												<text id="txt-anfi-f-13" x="682" y="60" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="60" class="precio-4" id="anfi-f-11"/>
												<text id="txt-anfi-f-11" x="669" y="60" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="60" class="precio-4" id="anfi-f-9"/>
												<text id="txt-anfi-f-9" x="656" y="60" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="643" cy="60" class="precio-4" id="anfi-f-7"/>
												<text id="txt-anfi-f-7" x="643" y="60" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="60" class="precio-4" id="anfi-f-5"/>
												<text id="txt-anfi-f-5" x="630" y="60" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="60" class="precio-4" id="anfi-f-3"/>
												<text id="txt-anfi-f-3" x="617" y="60" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="60" class="precio-4" id="anfi-f-1"/>
												<text id="txt-anfi-f-1" x="604" y="60" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="60" class="precio-4" id="anfi-f-2"/>
												<text id="txt-anfi-f-2" x="591" y="60" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="60" class="precio-4" id="anfi-f-4"/>
												<text id="txt-anfi-f-4" x="578" y="60" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="565" cy="60" class="precio-4" id="anfi-f-6"/>
												<text id="txt-anfi-f-6" x="565" y="60" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="60" class="precio-4" id="anfi-f-8"/>
												<text id="txt-anfi-f-8" x="552" y="60" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="539" cy="60" class="precio-4" id="anfi-f-10"/>
												<text id="txt-anfi-f-10" x="539" y="60" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="60" class="precio-4" id="anfi-f-12"/>
												<text id="txt-anfi-f-12" x="526" y="60" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="60" fill="url('#vista-parcial-precio-5')" id="anfi-f-14"/>
												<text id="txt-anfi-f-14" x="513" y="60" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="500" cy="60" fill="url('#vista-parcial-precio-5')" id="anfi-f-16"/>
												<text id="txt-anfi-f-16" x="500" y="60" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="60" fill="url('#vista-parcial-precio-5')" id="anfi-f-18"/>
												<text id="txt-anfi-f-18" x="487" y="60" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="474" cy="60" fill="url('#vista-parcial-precio-5')" id="anfi-f-20"/>
												<text id="txt-anfi-f-20" x="474" y="60" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="461" cy="60" fill="url('#vista-parcial-precio-6')" id="anfi-f-22"/>
												<text id="txt-anfi-f-22" x="461" y="60" class="t1" text-anchor="middle" dominant-baseline="central">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="448" cy="60" fill="url('#vista-parcial-precio-6')" id="anfi-f-24"/>
												<text id="txt-anfi-f-24" x="448" y="60" class="t1" text-anchor="middle" dominant-baseline="central">24</text>
											</a>
										<text x="435" y="60" class="t2" text-anchor="middle" dominant-baseline="central">F</text>

										<text x="760" y="73" class="t2" text-anchor="middle" dominant-baseline="central">E</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="747" cy="73" fill="url('#vista-parcial-precio-6')" id="anfi-e-23"/>
												<text id="txt-anfi-e-23" x="747" y="73" class="t1" text-anchor="middle" dominant-baseline="central">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="734" cy="73" fill="url('#vista-parcial-precio-5')" id="anfi-e-21"/>
												<text id="txt-anfi-e-21" x="734" y="73" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="721" cy="73" fill="url('#vista-parcial-precio-5')" id="anfi-e-19"/>
												<text id="txt-anfi-e-19" x="721" y="73" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="73" class="precio-4" id="anfi-e-17"/>
												<text id="txt-anfi-e-17" x="708" y="73" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="695" cy="73" class="precio-4" id="anfi-e-15"/>
												<text id="txt-anfi-e-15" x="695" y="73" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="73" class="precio-4" id="anfi-e-13"/>
												<text id="txt-anfi-e-13" x="682" y="73" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="73" class="precio-4" id="anfi-e-11"/>
												<text id="txt-anfi-e-11" x="669" y="73" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="73" class="precio-4" id="anfi-e-9"/>
												<text id="txt-anfi-e-9" x="656" y="73" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="643" cy="73" class="precio-4" id="anfi-e-7"/>
												<text id="txt-anfi-e-7" x="643" y="73" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="73" class="precio-4" id="anfi-e-5"/>
												<text id="txt-anfi-e-5" x="630" y="73" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="73" class="precio-4" id="anfi-e-3"/>
												<text id="txt-anfi-e-3" x="617" y="73" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="73" class="precio-4" id="anfi-e-1"/>
												<text id="txt-anfi-e-1" x="604" y="73" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="73" class="precio-4" id="anfi-e-2"/>
												<text id="txt-anfi-e-2" x="591" y="73" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="73" class="precio-4" id="anfi-e-4"/>
												<text id="txt-anfi-e-4" x="578" y="73" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="565" cy="73" class="precio-4" id="anfi-e-6"/>
												<text id="txt-anfi-e-6" x="565" y="73" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="73" class="precio-4" id="anfi-e-8"/>
												<text id="txt-anfi-e-8" x="552" y="73" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="539" cy="73" class="precio-4" id="anfi-e-10"/>
												<text id="txt-anfi-e-10" x="539" y="73" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="73" class="precio-4" id="anfi-e-12"/>
												<text id="txt-anfi-e-12" x="526" y="73" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="73" class="precio-4" id="anfi-e-14"/>
												<text id="txt-anfi-e-14" x="513" y="73" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="500" cy="73" class="precio-4" id="anfi-e-16"/>
												<text id="txt-anfi-e-16" x="500" y="73" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="73" class="precio-4" id="anfi-e-18"/>
												<text id="txt-anfi-e-18" x="487" y="73" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="474" cy="73" fill="url('#vista-parcial-precio-5')" id="anfi-e-20"/>
												<text id="txt-anfi-e-20" x="474" y="73" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="461" cy="73" fill="url('#vista-parcial-precio-6')" id="anfi-e-22"/>
												<text id="txt-anfi-e-22" x="461" y="73" class="t1" text-anchor="middle" dominant-baseline="central">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="448" cy="73" fill="url('#vista-parcial-precio-6')" id="anfi-e-24"/>
												<text id="txt-anfi-e-24" x="448" y="73" class="t1" text-anchor="middle" dominant-baseline="central">24</text>
											</a>
										<text x="435" y="73" class="t2" text-anchor="middle" dominant-baseline="central">E</text>

										<text x="760" y="87" class="t2" text-anchor="middle" dominant-baseline="central">D</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="825" cy="87" fill="url('#vista-parcial-precio-5')" id="anfi-d-31"/>
												<text id="txt-anfi-d-31" x="825" y="87" class="t1" text-anchor="middle" dominant-baseline="central">31</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="812" cy="87" class="precio-4" id="anfi-d-29"/>
												<text id="txt-anfi-d-29" x="812" y="87" class="t1" text-anchor="middle" dominant-baseline="central">29</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="799" cy="87" class="precio-4" id="anfi-d-27"/>
												<text id="txt-anfi-d-27" x="799" y="87" class="t1" text-anchor="middle" dominant-baseline="central">27</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="786" cy="87" class="precio-4" id="anfi-d-25"/>
												<text id="txt-anfi-d-25" x="786" y="87" class="t1" text-anchor="middle" dominant-baseline="central">25</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="747" cy="87" fill="url('#vista-parcial-precio-6')" id="anfi-d-23"/>
												<text id="txt-anfi-d-23" x="747" y="87" class="t1" text-anchor="middle" dominant-baseline="central">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="734" cy="87" fill="url('#vista-parcial-precio-5')" id="anfi-d-21"/>
												<text id="txt-anfi-d-21" x="734" y="87" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="721" cy="87" class="precio-4" id="anfi-d-19"/>
												<text id="txt-anfi-d-19" x="721" y="87" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="87" class="precio-4" id="anfi-d-17"/>
												<text id="txt-anfi-d-17" x="708" y="87" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="695" cy="87" class="precio-4" id="anfi-d-15"/>
												<text id="txt-anfi-d-15" x="695" y="87" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="87" class="precio-4" id="anfi-d-13"/>
												<text id="txt-anfi-d-13" x="682" y="87" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="87" class="precio-4" id="anfi-d-11"/>
												<text id="txt-anfi-d-11" x="669" y="87" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="87" class="precio-4" id="anfi-d-9"/>
												<text id="txt-anfi-d-9" x="656" y="87" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="643" cy="87" class="precio-4" id="anfi-d-7"/>
												<text id="txt-anfi-d-7" x="643" y="87" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="87" class="precio-4" id="anfi-d-5"/>
												<text id="txt-anfi-d-5" x="630" y="87" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="87" class="precio-4" id="anfi-d-3"/>
												<text id="txt-anfi-d-3" x="617" y="87" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="87" class="precio-4" id="anfi-d-1"/>
												<text id="txt-anfi-d-1" x="604" y="87" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="87" class="precio-4" id="anfi-d-2"/>
												<text id="txt-anfi-d-2" x="591" y="87" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="87" class="precio-4" id="anfi-d-4"/>
												<text id="txt-anfi-d-4" x="578" y="87" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="565" cy="87" class="precio-4" id="anfi-d-6"/>
												<text id="txt-anfi-d-6" x="565" y="87" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="87" class="precio-4" id="anfi-d-8"/>
												<text id="txt-anfi-d-8" x="552" y="87" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="539" cy="87" class="precio-4" id="anfi-d-10"/>
												<text id="txt-anfi-d-10" x="539" y="87" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="87" class="precio-4" id="anfi-d-12"/>
												<text id="txt-anfi-d-12" x="526" y="87" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="87" class="precio-4" id="anfi-d-14"/>
												<text id="txt-anfi-d-14" x="513" y="87" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="500" cy="87" class="precio-4" id="anfi-d-16"/>
												<text id="txt-anfi-d-16" x="500" y="87" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="87" class="precio-4" id="anfi-d-18"/>
												<text id="txt-anfi-d-18" x="487" y="87" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="474" cy="87" class="precio-4" id="anfi-d-20"/>
												<text id="txt-anfi-d-20" x="474" y="87" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="461" cy="87" fill="url('#vista-parcial-precio-5')" id="anfi-d-22"/>
												<text id="txt-anfi-d-22" x="461" y="87" class="t1" text-anchor="middle" dominant-baseline="central">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="448" cy="87" fill="url('#vista-parcial-precio-6')" id="anfi-d-24"/>
												<text id="txt-anfi-d-24" x="448" y="87" class="t1" text-anchor="middle" dominant-baseline="central">24</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="409" cy="87" class="precio-4" id="anfi-d-26"/>
												<text id="txt-anfi-d-26" x="409" y="87" class="t1" text-anchor="middle" dominant-baseline="central">26</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="396" cy="87" class="precio-4" id="anfi-d-28"/>
												<text id="txt-anfi-d-28" x="396" y="87" class="t1" text-anchor="middle" dominant-baseline="central">28</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="383" cy="87" class="precio-4" id="anfi-d-30"/>
												<text id="txt-anfi-d-30" x="383" y="87" class="t1" text-anchor="middle" dominant-baseline="central">30</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="370" cy="87" fill="url('#vista-parcial-precio-5')" id="anfi-d-32"/>
												<text id="txt-anfi-d-32" x="370" y="87" class="t1" text-anchor="middle" dominant-baseline="central">32</text>
											</a>
										<text x="435" y="87" class="t2" text-anchor="middle" dominant-baseline="central">D</text>

										<text x="760" y="101" class="t2" text-anchor="middle" dominant-baseline="central">C</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="12" height="12" x="832" y="95" class="precio-7" id="c-33"/>
												<text id="txt-anfi-c-33" x="838" y="101" class="t1" text-anchor="middle" dominant-baseline="central">33</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="825" cy="101" fill="url('#vista-parcial-precio-5')" id="anfi-c-31"/>
												<text id="txt-anfi-c-31" x="825" y="101" class="t1" text-anchor="middle" dominant-baseline="central">31</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="812" cy="101" class="precio-4" id="c-29"/>
												<text id="txt-anfi-c-29" x="812" y="101" class="t1" text-anchor="middle" dominant-baseline="central">29</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="799" cy="101" class="precio-4" id="anfi-c-27"/>
												<text id="txt-anfi-c-27" x="799" y="101" class="t1" text-anchor="middle" dominant-baseline="central">27</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="786" cy="101" class="precio-4" id="anfi-c-25"/>
												<text id="txt-anfi-c-25" x="786" y="101" class="t1" text-anchor="middle" dominant-baseline="central">25</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="747" cy="101" fill="url('#vista-parcial-precio-5')" id="anfi-c-23"/>
												<text id="txt-anfi-c-23" x="747" y="101" class="t1" text-anchor="middle" dominant-baseline="central">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="734" cy="101" fill="url('#vista-parcial-precio-5')" id="anfi-c-21"/>
												<text id="txt-anfi-c-21" x="734" y="101" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="721" cy="101" class="precio-4" id="anfi-c-19"/>
												<text id="txt-anfi-c-19" x="721" y="101" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="101" class="precio-4" id="anfi-c-17"/>
												<text id="txt-anfi-c-17" x="708" y="101" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="695" cy="101" class="precio-4" id="anfi-c-15"/>
												<text id="txt-anfi-c-15" x="695" y="101" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="101" class="precio-4" id="anfi-c-13"/>
												<text id="txt-anfi-c-13" x="682" y="101" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="101" class="precio-4" id="anfi-c-11"/>
												<text id="txt-anfi-c-11" x="669" y="101" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="101" class="precio-4" id="anfi-c-9"/>
												<text id="txt-anfi-c-9" x="656" y="101" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="643" cy="101" class="precio-4" id="anfi-c-7"/>
												<text id="txt-anfi-c-7" x="643" y="101" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="101" class="precio-4" id="anfi-c-5"/>
												<text id="txt-anfi-c-5" x="630" y="101" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="101" class="precio-4" id="anfi-c-3"/>
												<text id="txt-anfi-c-3" x="617" y="101" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="101" class="precio-4" id="anfi-c-1"/>
												<text id="txt-anfi-c-1" x="604" y="101" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="101" class="precio-4" id="anfi-c-2"/>
												<text id="txt-anfi-c-2" x="591" y="101" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="101" class="precio-4" id="anfi-c-4"/>
												<text id="txt-anfi-c-4" x="578" y="101" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="565" cy="101" class="precio-4" id="anfi-c-6"/>
												<text id="txt-anfi-c-6" x="565" y="101" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="101" class="precio-4" id="anfi-c-8"/>
												<text id="txt-anfi-c-8" x="552" y="101" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="539" cy="101" class="precio-4" id="anfi-c-10"/>
												<text id="txt-anfi-c-10" x="539" y="101" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="101" class="precio-4" id="anfi-c-12"/>
												<text id="txt-anfi-c-12" x="526" y="101" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="101" class="precio-4" id="anfi-c-14"/>
												<text id="txt-anfi-c-14" x="513" y="101" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="500" cy="101" class="precio-4" id="anfi-c-16"/>
												<text id="txt-anfi-c-16" x="500" y="101" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="101" class="precio-4" id="anfi-c-18"/>
												<text id="txt-anfi-c-18" x="487" y="101" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="474" cy="101" class="precio-4" id="anfi-c-20"/>
												<text id="txt-anfi-c-20" x="474" y="101" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="461" cy="101" fill="url('#vista-parcial-precio-5')" id="anfi-c-22"/>
												<text id="txt-anfi-c-22" x="461" y="101" class="t1" text-anchor="middle" dominant-baseline="central">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="448" cy="101" fill="url('#vista-parcial-precio-5')" id="anfi-c-24"/>
												<text id="txt-anfi-c-24" x="448" y="101" class="t1" text-anchor="middle" dominant-baseline="central">24</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="409" cy="101" class="precio-4" id="anfi-c-26"/>
												<text id="txt-anfi-c-26" x="409" y="101" class="t1" text-anchor="middle" dominant-baseline="central">26</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="396" cy="101" class="precio-4" id="anfi-c-28"/>
												<text id="txt-anfi-c-28" x="396" y="101" class="t1" text-anchor="middle" dominant-baseline="central">28</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="383" cy="101" class="precio-4" id="anfi-c-30"/>
												<text id="txt-anfi-c-30" x="383" y="101" class="t1" text-anchor="middle" dominant-baseline="central">30</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="370" cy="101" fill="url('#vista-parcial-precio-5')" id="anfi-c-32"/>
												<text id="txt-anfi-c-32" x="370" y="101" class="t1" text-anchor="middle" dominant-baseline="central">32</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<rect width="12" height="12" x="350" y="95" class="precio-7" id="anfi-c-34"/>
												<text id="txt-anfi-c-34" x="356" y="101" class="t1" text-anchor="middle" dominant-baseline="central">34</text>
											</a>
										<text x="435" y="101" class="t2" text-anchor="middle" dominant-baseline="central">C</text>

										<text x="760" y="115" class="t2" text-anchor="middle" dominant-baseline="central">B</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="825" cy="115" class="precio-7" id="anfi-b-31"/>
												<text id="txt-anfi-b-31" x="825" y="115" class="t1" text-anchor="middle" dominant-baseline="central">31</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="812" cy="115" class="precio-7" id="anfi-b-29"/>
												<text id="txt-anfi-b-29" x="812" y="115" class="t1" text-anchor="middle" dominant-baseline="central">29</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="799" cy="115" class="precio-7" id="anfi-b-27"/>
												<text id="txt-anfi-b-27" x="799" y="115" class="t1" text-anchor="middle" dominant-baseline="central">27</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="786" cy="115" class="precio-7" id="anfi-b-25"/>
												<text id="txt-anfi-b-25" x="786" y="115" class="t1" text-anchor="middle" dominant-baseline="central">25</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="773" cy="115" class="precio-7" id="anfi-b-23"/>
												<text id="txt-anfi-b-23" x="773" y="115" class="t1" text-anchor="middle" dominant-baseline="central">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="747" cy="115" class="precio-7" id="anfi-b-21"/>
												<text id="txt-anfi-b-21" x="747" y="115" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="734" cy="115" class="precio-7" id="anfi-b-19"/>
												<text id="txt-anfi-b-19" x="734" y="115" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="721" cy="115" class="precio-7" id="anfi-b-17"/>
												<text id="txt-anfi-b-17" x="721" y="115" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="115" class="precio-7" id="anfi-b-15"/>
												<text id="txt-anfi-b-15" x="708" y="115" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="115" class="precio-7" id="anfi-b-13"/>
												<text id="txt-anfi-b-13" x="682" y="115" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="115" class="precio-7" id="anfi-b-11"/>
												<text id="txt-anfi-b-11" x="669" y="115" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="115" class="precio-7" id="anfi-b-9"/>
												<text id="txt-anfi-b-9" x="656" y="115" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="643" cy="115" class="precio-7" id="anfi-b-7"/>
												<text id="txt-anfi-b-7" x="643" y="115" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="115" class="precio-7" id="anfi-b-5"/>
												<text id="txt-anfi-b-5" x="630" y="115" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="115" class="precio-7" id="anfi-b-3"/>
												<text id="txt-anfi-b-3" x="617" y="115" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="115" class="precio-7" id="anfi-b-1"/>
												<text id="txt-anfi-b-1" x="604" y="115" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="115" class="precio-7" id="anfi-b-2"/>
												<text id="txt-anfi-b-2" x="591" y="115" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="115" class="precio-7" id="anfi-b-4"/>
												<text id="txt-anfi-b-4" x="578" y="115" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="565" cy="115" class="precio-7" id="anfi-b-6"/>
												<text id="txt-anfi-b-6" x="565" y="115" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="115" class="precio-7" id="anfi-b-8"/>
												<text id="txt-anfi-b-8" x="552" y="115" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="539" cy="115" class="precio-7" id="anfi-b-10"/>
												<text id="txt-anfi-b-10" x="539" y="115" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="115" class="precio-7" id="anfi-b-12"/>
												<text id="txt-anfi-b-12" x="526" y="115" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="115" class="precio-7" id="anfi-b-14"/>
												<text id="txt-anfi-b-14" x="513" y="115" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="115" class="precio-7" id="anfi-b-16"/>
												<text id="txt-anfi-b-16" x="487" y="115" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="474" cy="115" class="precio-7" id="anfi-b-18"/>
												<text id="txt-anfi-b-18" x="474" y="115" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="461" cy="115" class="precio-7" id="anfi-b-20"/>
												<text id="txt-anfi-b-20" x="461" y="115" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="448" cy="115" class="precio-7" id="anfi-b-22"/>
												<text id="txt-anfi-b-22" x="448" y="115" class="t1" text-anchor="middle" dominant-baseline="central">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="422" cy="115" class="precio-7" id="anfi-b-24"/>
												<text id="txt-anfi-b-24" x="422" y="115" class="t1" text-anchor="middle" dominant-baseline="central">24</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="409" cy="115" class="precio-7" id="anfi-b-26"/>
												<text id="txt-anfi-b-26" x="409" y="115" class="t1" text-anchor="middle" dominant-baseline="central">26</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="396" cy="115" class="precio-7" id="anfi-b-28"/>
												<text id="txt-anfi-b-28" x="396" y="115" class="t1" text-anchor="middle" dominant-baseline="central">28</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="383" cy="115" class="precio-7" id="anfi-b-30"/>
												<text id="txt-anfi-b-30" x="383" y="115" class="t1" text-anchor="middle" dominant-baseline="central">30</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="370" cy="115" class="precio-7" id="anfi-b-32"/>
												<text id="txt-anfi-b-32" x="370" y="115" class="t1" text-anchor="middle" dominant-baseline="central">32</text>
											</a>
										<text x="435" y="115" class="t2" text-anchor="middle" dominant-baseline="central">B</text>

										<text x="760" y="129" class="t2" text-anchor="middle" dominant-baseline="central">A</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="812" cy="129" class="precio-7" id="anfi-a-25"/>
												<text id="txt-anfi-a-25" x="812" y="129" class="t1" text-anchor="middle" dominant-baseline="central">25</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="799" cy="129" class="precio-7" id="anfi-a-23"/>
												<text id="txt-anfi-a-23" x="799" y="129" class="t1" text-anchor="middle" dominant-baseline="central">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="786" cy="129" class="precio-7" id="anfi-a-21"/>
												<text id="txt-anfi-a-21" x="786" y="129" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="773" cy="129" class="precio-7" id="anfi-a-19"/>
												<text id="txt-anfi-a-19" x="773" y="129" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="721" cy="129" class="precio-7" id="anfi-a-17"/>
												<text id="txt-anfi-a-17" x="721" y="129" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="129" class="precio-7" id="anfi-a-15"/>
												<text id="txt-anfi-a-15" x="708" y="129" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="129" class="precio-7" id="anfi-a-13"/>
												<text id="txt-anfi-a-13" x="682" y="129" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="129" class="precio-7" id="anfi-a-11"/>
												<text id="txt-anfi-a-11" x="669" y="129" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="129" class="precio-7" id="anfi-a-9"/>
												<text id="txt-anfi-a-9" x="656" y="129" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="643" cy="129" class="precio-7" id="anfi-a-7"/>
												<text id="txt-anfi-a-7" x="643" y="129" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="129" class="precio-7" id="anfi-a-5"/>
												<text id="txt-anfi-a-5" x="630" y="129" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="129" class="precio-7" id="anfi-a-3"/>
												<text id="txt-anfi-a-3" x="617" y="129" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="129" class="precio-7" id="anfi-a-1"/>
												<text id="txt-anfi-a-1" x="604" y="129" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="129" class="precio-7" id="anfi-a-2"/>
												<text id="txt-anfi-a-2" x="591" y="129" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="129" class="precio-7" id="anfi-a-4"/>
												<text id="txt-anfi-a-4" x="578" y="129" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="129" class="precio-7" id="anfi-a-6"/>
												<text id="txt-anfi-a-6" x="656" y="129" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="129" class="precio-7" id="anfi-a-8"/>
												<text id="txt-anfi-a-8" x="552" y="129" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="539" cy="129" class="precio-7" id="anfi-a-10"/>
												<text id="txt-anfi-a-10" x="539" y="129" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="129" class="precio-7" id="anfi-a-12"/>
												<text id="txt-anfi-a-12" x="526" y="129" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="129" class="precio-7" id="anfi-a-14"/>
												<text id="txt-anfi-a-14" x="513" y="129" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="129" class="precio-7" id="anfi-a-16"/>
												<text id="txt-anfi-a-16" x="487" y="129" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="474" cy="129" class="precio-7" id="anfi-a-18"/>
												<text id="txt-anfi-a-18" x="474" y="129" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="422" cy="129" class="precio-7" id="anfi-a-20"/>
												<text id="txt-anfi-a-20" x="422" y="129" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="409" cy="129" class="precio-7" id="anfi-a-22"/>
												<text id="txt-anfi-a-22" x="409" y="129" class="t1" text-anchor="middle" dominant-baseline="central">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="396" cy="129" class="precio-7" id="anfi-a-24"/>
												<text id="txt-anfi-a-24" x="396" y="129" class="t1" text-anchor="middle" dominant-baseline="central">24</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="383" cy="129" class="precio-7" id="anfi-a-26"/>
												<text id="txt-anfi-a-26" x="383" y="129" class="t1" text-anchor="middle" dominant-baseline="central">26</text>
											</a>
										<text x="435" y="129" class="t2" text-anchor="middle" dominant-baseline="central">A</text>
									</g>
									<g id="galeria-derecha">
										<text x="1000" y="80" class="t2" text-anchor="middle" dominant-baseline="central">Galerías</text>
										<text x="895" y="105" class="t4" transform="rotate(32, 930, 100)">Sin numerar, por orden de llegada.</text>

										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1085" y="224" class="precio-8" id="g-der-1"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1072" y="216" class="precio-8" id="g-der-2"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1059" y="208" class="precio-8" id="g-der-3"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1046" y="201" class="precio-8" id="g-der-4"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1033" y="193" class="precio-8" id="g-der-5"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1020" y="185" class="precio-8" id="g-der-6"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1007" y="177" class="precio-8" id="g-der-7"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="994" y="169" class="precio-8" id="g-der-8"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="981" y="161" class="precio-8" id="g-der-9"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="974" cy="157" fill="url('#vista-parcial-precio-8')" id="g-der-10"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="963" cy="150" fill="url('#vista-parcial-precio-8')" id="g-der-11"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="952" cy="143" fill="url('#vista-parcial-precio-8')" id="g-der-12"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="941" cy="136" fill="url('#vista-parcial-precio-8')" id="g-der-13"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="930" cy="129" fill="url('#vista-parcial-precio-8')" id="g-der-14"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="919" cy="122" fill="url('#vista-parcial-precio-8')" id="g-der-15"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="908" cy="115" fill="url('#vista-parcial-precio-8')" id="g-der-16"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="897" cy="108" fill="url('#vista-parcial-precio-8')" id="g-der-17"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="886" cy="101" fill="url('#vista-parcial-precio-8')" id="g-der-18"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1074" y="240" class="precio-8" id="g-der-19"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1061" y="232" class="precio-8" id="g-der-20"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1048" y="224" class="precio-8" id="g-der-21"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1035" y="216" class="precio-8" id="g-der-22"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1022" y="208" class="precio-8" id="g-der-23"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1009" y="200" class="precio-8" id="g-der-24"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="996" y="192" class="precio-8" id="g-der-25"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="983" y="184" class="precio-8" id="g-der-26"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="970" y="176" class="precio-8" id="g-der-27"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="963" cy="171" fill="url('#vista-parcial-precio-8')" id="g-der-28"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="952" cy="164" fill="url('#vista-parcial-precio-8')" id="g-der-29"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="941" cy="157" fill="url('#vista-parcial-precio-8')" id="g-der-30"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="930" cy="150" fill="url('#vista-parcial-precio-8')" id="g-der-31"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="919" cy="143" fill="url('#vista-parcial-precio-8')" id="g-der-32"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="908" cy="136" fill="url('#vista-parcial-precio-8')" id="g-der-33"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="897" cy="129" fill="url('#vista-parcial-precio-8')" id="g-der-34"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="886" cy="122" fill="url('#vista-parcial-precio-8')" id="g-der-35"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="875" cy="115" fill="url('#vista-parcial-precio-8')" id="g-der-36"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1076" y="262" class="precio-8" id="g-der-37"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1063" y="254" class="precio-8" id="g-der-38"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1050" y="246" class="precio-8" id="g-der-39"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1037" y="238" class="precio-8" id="g-der-40"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1024" y="230" class="precio-8" id="g-der-41"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="1011" y="222" class="precio-8" id="g-der-42"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="998" y="214" class="precio-8" id="g-der-43"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="985" y="206" class="precio-8" id="g-der-44"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="972" y="198" class="precio-8" id="g-der-45"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="959" y="190" class="precio-8" id="g-der-46"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="952" cy="186" fill="url('#vista-parcial-precio-8')" id="g-der-47"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="941" cy="179" fill="url('#vista-parcial-precio-8')" id="g-der-48"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="930" cy="172" fill="url('#vista-parcial-precio-8')" id="g-der-49"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="919" cy="165" fill="url('#vista-parcial-precio-8')" id="g-der-50"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="908" cy="158" fill="url('#vista-parcial-precio-8')" id="g-der-51"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="897" cy="151" fill="url('#vista-parcial-precio-8')" id="g-der-52"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="886" cy="144" fill="url('#vista-parcial-precio-8')" id="g-der-53"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="875" cy="137" fill="url('#vista-parcial-precio-8')" id="g-der-54"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="864" cy="130" fill="url('#vista-parcial-precio-8')" id="g-der-55"/>
										</a>
									</g>
									<g id="galeria-izquierda">
										<text x="160" y="80" class="t2" text-anchor="middle" dominant-baseline="central">Galerías</text>
										<text x="20" y="230" class="t4" transform="rotate(-32, 20, 100)">Sin numerar, por orden de llegada.</text>

										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="90" y="225" class="precio-8" id="g-izq-1"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="103" y="217" class="precio-8" id="g-izq-2"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="116" y="209" class="precio-8" id="g-izq-3"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="129" y="201" class="precio-8" id="g-izq-4"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="142" y="193" class="precio-8" id="g-izq-5"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="155" y="185" class="precio-8" id="g-izq-6"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="168" y="177" class="precio-8" id="g-izq-7"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="181" y="169" class="precio-8" id="g-izq-8"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="194" y="161" class="precio-8" id="g-izq-9"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="213" cy="157" fill="url('#vista-parcial-precio-8')" id="g-izq-10"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="224" cy="150" fill="url('#vista-parcial-precio-8')" id="g-izq-11"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="235" cy="143" fill="url('#vista-parcial-precio-8')" id="g-izq-12"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="246" cy="136" fill="url('#vista-parcial-precio-8')" id="g-izq-13"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="257" cy="129" fill="url('#vista-parcial-precio-8')" id="g-izq-14"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="268" cy="122" fill="url('#vista-parcial-precio-8')" id="g-izq-15"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="279" cy="115" fill="url('#vista-parcial-precio-8')" id="g-izq-16"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="290" cy="108" fill="url('#vista-parcial-precio-8')" id="g-izq-17"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="301" cy="101" fill="url('#vista-parcial-precio-8')" id="g-izq-18"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="103" y="240" class="precio-8" id="g-izq-19"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="116" y="232" class="precio-8" id="g-izq-20"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="129" y="224" class="precio-8" id="g-izq-21"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="142" y="216" class="precio-8" id="g-izq-22"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="155" y="208" class="precio-8" id="g-izq-23"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="168" y="200" class="precio-8" id="g-izq-24"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="181" y="192" class="precio-8" id="g-izq-25"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="194" y="184" class="precio-8" id="g-izq-26"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="207" y="176" class="precio-8" id="g-izq-27"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="226" cy="171" fill="url('#vista-parcial-precio-8')" id="g-izq-28"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="237" cy="164" fill="url('#vista-parcial-precio-8')" id="g-izq-29"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="248" cy="157" fill="url('#vista-parcial-precio-8')" id="g-izq-30"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="259" cy="150" fill="url('#vista-parcial-precio-8')" id="g-izq-31"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="270" cy="143" fill="url('#vista-parcial-precio-8')" id="g-izq-32"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="281" cy="136" fill="url('#vista-parcial-precio-8')" id="g-izq-33"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="292" cy="129" fill="url('#vista-parcial-precio-8')" id="g-izq-34"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="303" cy="122" fill="url('#vista-parcial-precio-8')" id="g-izq-35"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="314" cy="115" fill="url('#vista-parcial-precio-8')" id="g-izq-36"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="103" y="262" class="precio-8" id="g-izq-37"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="116" y="254" class="precio-8" id="g-izq-38"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="129" y="246" class="precio-8" id="g-izq-39"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="142" y="238" class="precio-8" id="g-izq-40"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="155" y="230" class="precio-8" id="g-izq-41"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="168" y="222" class="precio-8" id="g-izq-42"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="181" y="214" class="precio-8" id="g-izq-43"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="194" y="206" class="precio-8" id="g-izq-44"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="207" y="198" class="precio-8" id="g-izq-45"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<rect width="12" height="12" x="220" y="190" class="precio-8" id="g-izq-46"></rect>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="239" cy="186" fill="url('#vista-parcial-precio-8')" id="g-izq-47"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="250" cy="179" fill="url('#vista-parcial-precio-8')" id="g-izq-48"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="261" cy="171" fill="url('#vista-parcial-precio-8')" id="g-izq-49"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="272" cy="164" fill="url('#vista-parcial-precio-8')" id="g-izq-50"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="283" cy="157" fill="url('#vista-parcial-precio-8')" id="g-izq-51"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="294" cy="150" fill="url('#vista-parcial-precio-8')" id="g-izq-52"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="305" cy="143" fill="url('#vista-parcial-precio-8')" id="g-izq-53"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="316" cy="136" fill="url('#vista-parcial-precio-8')" id="g-izq-54"/>
										</a>
										<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
											<circle r="6" cx="327" cy="129" fill="url('#vista-parcial-precio-8')" id="g-izq-55"/>
										</a>
										
									</g>
									<g id="piso3">
										<text x="600" y="153" class="t2" text-anchor="middle" dominant-baseline="central">Balcón (3° Piso)</text>

										<text x="765" y="167" class="t2" text-anchor="middle" dominant-baseline="central">C</text>
										<text x="430" y="167" class="t2" text-anchor="middle" dominant-baseline="central">C</text>

										<text x="765" y="181" class="t2" text-anchor="middle" dominant-baseline="central">B</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="454" cy="181" class="precio-6" id="balcon-frontal-b-22"/>
												<text id="txt-balcon-frontal-b-22" x="454" y="181" class="t1" text-anchor="middle" dominant-baseline="central">22</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="467" cy="181" class="precio-6" id="balcon-frontal-b-20"/>
												<text id="txt-balcon-frontal-b-20" x="467" y="181" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="480" cy="181" class="precio-6" id="balcon-frontal-b-18"/>
												<text id="txt-balcon-frontal-b-18" x="480" y="181" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="493" cy="181" class="precio-6" id="balcon-frontal-b-16"/>
												<text id="txt-balcon-frontal-b-16" x="493" y="181" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="506" cy="181" class="precio-6" id="balcon-frontal-b-14"/>
												<text id="txt-balcon-frontal-b-14" x="506" y="181" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="519" cy="181" class="precio-6" id="balcon-frontal-b-12"/>
												<text id="txt-balcon-frontal-b-12" x="519" y="181" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="532" cy="181" class="precio-6" id="balcon-frontal-b-10"/>
												<text id="txt-balcon-frontal-b-10" x="532" y="181" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="545" cy="181" class="precio-6" id="balcon-frontal-b-8"/>
												<text id="txt-balcon-frontal-b-8" x="545" y="181" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="558" cy="181" class="precio-6" id="balcon-frontal-b-6"/>
												<text id="txt-balcon-frontal-b-6" x="558" y="181" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="571" cy="181" class="precio-6" id="balcon-frontal-b-4"/>
												<text id="txt-balcon-frontal-b-4" x="571" y="181" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="584" cy="181" class="precio-6" id="balcon-frontal-b-2"/>
												<text id="txt-balcon-frontal-b-2" x="584" y="181" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="597" cy="181" class="precio-6" id="balcon-frontal-b-1"/>
												<text id="txt-balcon-frontal-b-1" x="597" y="181" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="610" cy="181" class="precio-6" id="balcon-frontal-b-3"/>
												<text id="txt-balcon-frontal-b-3" x="610" y="181" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="623" cy="181" class="precio-6" id="balcon-frontal-b-5"/>
												<text id="txt-balcon-frontal-b-5" x="623" y="181" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="636" cy="181" class="precio-6" id="balcon-frontal-b-7"/>
												<text id="txt-balcon-frontal-b-7" x="636" y="181" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="649" cy="181" class="precio-6" id="balcon-frontal-b-9"/>
												<text id="txt-balcon-frontal-b-9" x="649" y="181" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="662" cy="181" class="precio-6" id="balcon-frontal-b-11"/>
												<text id="txt-balcon-frontal-b-11" x="662" y="181" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="675" cy="181" class="precio-6" id="balcon-frontal-b-13"/>
												<text id="txt-balcon-frontal-b-13" x="675" y="181" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="688" cy="181" class="precio-6" id="balcon-frontal-b-15"/>
												<text id="txt-balcon-frontal-b-15" x="688" y="181" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="701" cy="181" class="precio-6" id="balcon-frontal-b-17"/>
												<text id="txt-balcon-frontal-b-17" x="701" y="181" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="714" cy="181" class="precio-6" id="balcon-frontal-b-19"/>
												<text id="txt-balcon-frontal-b-19" x="714" y="181" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="727" cy="181" class="precio-6" id="balcon-frontal-b-21"/>
												<text id="txt-balcon-frontal-b-21" x="727" y="181" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="740" cy="181" class="precio-6" id="balcon-frontal-b-23"/>
												<text id="txt-balcon-frontal-b-23" x="740" y="181" class="t1" text-anchor="middle" dominant-baseline="central">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="753" cy="181" class="precio-6" id="balcon-frontal-b-25"/>
												<text id="txt-balcon-frontal-b-25" x="753" y="181" class="t1" text-anchor="middle" dominant-baseline="central">25</text>
											</a>
										<text x="430" y="181" class="t2" text-anchor="middle" dominant-baseline="central">B</text>

										<text x="765" y="195" class="t2" text-anchor="middle" dominant-baseline="central">A</text>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="448" cy="195" class="precio-6" id="balcon-frontal-a-20"/>
												<text id="txt-balcon-frontal-a-20" x="448" y="195" class="t1" text-anchor="middle" dominant-baseline="central">20</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="461" cy="195" class="precio-6" id="balcon-frontal-a-18"/>
												<text id="txt-balcon-frontal-a-18" x="461" y="195" class="t1" text-anchor="middle" dominant-baseline="central">18</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="474" cy="195" class="precio-6" id="balcon-frontal-a-16"/>
												<text id="txt-balcon-frontal-a-16" x="474" y="195" class="t1" text-anchor="middle" dominant-baseline="central">16</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="487" cy="195" class="precio-6" id="balcon-frontal-a-14"/>
												<text id="txt-balcon-frontal-a-14" x="487" y="195" class="t1" text-anchor="middle" dominant-baseline="central">14</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="500" cy="195" class="precio-6" id="balcon-frontal-a-12"/>
												<text id="txt-balcon-frontal-a-12" x="500" y="195" class="t1" text-anchor="middle" dominant-baseline="central">12</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="513" cy="195" class="precio-6" id="balcon-frontal-a-10"/>
												<text id="txt-balcon-frontal-a-10" x="513" y="195" class="t1" text-anchor="middle" dominant-baseline="central">10</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="526" cy="195" class="precio-6" id="balcon-frontal-a-8"/>
												<text id="txt-balcon-frontal-a-8" x="526" y="195" class="t1" text-anchor="middle" dominant-baseline="central">8</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="552" cy="195" class="precio-6" id="balcon-frontal-a-6"/>
												<text id="txt-balcon-frontal-a-6" x="552" y="195" class="t1" text-anchor="middle" dominant-baseline="central">6</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="565" cy="195" class="precio-6" id="balcon-frontal-a-4"/>
												<text id="txt-balcon-frontal-a-4" x="565" y="195" class="t1" text-anchor="middle" dominant-baseline="central">4</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="578" cy="195" class="precio-6" id="balcon-frontal-a-2"/>
												<text id="txt-balcon-frontal-a-2" x="578" y="195" class="t1" text-anchor="middle" dominant-baseline="central">2</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="591" cy="195" class="precio-6" id="balcon-frontal-a-1"/>
												<text id="txt-balcon-frontal-a-1" x="591" y="195" class="t1" text-anchor="middle" dominant-baseline="central">1</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="604" cy="195" class="precio-6" id="balcon-frontal-a-3"/>
												<text id="txt-balcon-frontal-a-3" x="604" y="195" class="t1" text-anchor="middle" dominant-baseline="central">3</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="617" cy="195" class="precio-6" id="balcon-frontal-a-5"/>
												<text id="txt-balcon-frontal-a-5" x="617" y="195" class="t1" text-anchor="middle" dominant-baseline="central">5</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="630" cy="195" class="precio-6" id="balcon-frontal-a-7"/>
												<text id="txt-balcon-frontal-a-7" x="630" y="195" class="t1" text-anchor="middle" dominant-baseline="central">7</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="656" cy="195" class="precio-6" id="balcon-frontal-a-9"/>
												<text id="txt-balcon-frontal-a-9" x="656" y="195" class="t1" text-anchor="middle" dominant-baseline="central">9</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="669" cy="195" class="precio-6" id="balcon-frontal-a-11"/>
												<text id="txt-balcon-frontal-a-11" x="669" y="195" class="t1" text-anchor="middle" dominant-baseline="central">11</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="682" cy="195" class="precio-6" id="balcon-frontal-a-13"/>
												<text id="txt-balcon-frontal-a-13" x="682" y="195" class="t1" text-anchor="middle" dominant-baseline="central">13</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="695" cy="195" class="precio-6" id="balcon-frontal-a-15"/>
												<text id="txt-balcon-frontal-a-15" x="695" y="195" class="t1" text-anchor="middle" dominant-baseline="central">15</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="708" cy="195" class="precio-6" id="balcon-frontal-a-17"/>
												<text id="txt-balcon-frontal-a-17" x="708" y="195" class="t1" text-anchor="middle" dominant-baseline="central">17</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="721" cy="195" class="precio-6" id="balcon-frontal-a-19"/>
												<text id="txt-balcon-frontal-a-19" x="721" y="195" class="t1" text-anchor="middle" dominant-baseline="central">19</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="734" cy="195" class="precio-6" id="balcon-frontal-a-21"/>
												<text id="txt-balcon-frontal-a-21" x="734" y="195" class="t1" text-anchor="middle" dominant-baseline="central">21</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="778" cy="195" class="precio-6" id="balcon-frontal-a-23"/>
												<text id="txt-balcon-frontal-a-23" x="778" y="195" class="t1" text-anchor="middle" dominant-baseline="central">23</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="791" cy="195" class="precio-6" id="balcon-frontal-a-25"/>
												<text id="txt-balcon-frontal-a-25" x="791" y="195" class="t1" text-anchor="middle" dominant-baseline="central">25</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="804" cy="195" class="precio-6" id="balcon-frontal-a-27"/>
												<text id="txt-balcon-frontal-a-27" x="804" y="195" class="t1" text-anchor="middle" dominant-baseline="central">27</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="817" cy="195" class="precio-6" id="balcon-frontal-a-29"/>
												<text id="txt-balcon-frontal-a-29" x="817" y="195" class="t1" text-anchor="middle" dominant-baseline="central">29</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="830" cy="195" class="precio-6" id="balcon-frontal-a-31"/>
												<text id="txt-balcon-frontal-a-31" x="830" y="195" class="t1" text-anchor="middle" dominant-baseline="central">31</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="843" cy="195" class="precio-6" id="balcon-frontal-a-33"/>
												<text id="txt-balcon-frontal-a-33" x="843" y="195" class="t1" text-anchor="middle" dominant-baseline="central">33</text>
											</a>
											<a data-bs-toggle="modal" data-bs-target="#agregaButaca" class="btn-txt-butaca">
												<circle r="6" cx="856" cy="195" class="precio-6" id="balcon-frontal-a-35"/>
												<text id="txt-balcon-frontal-a-35" x="856" y="195" class="t1" text-anchor="middle" dominant-baseline="central">35</text>
											</a>
										<text x="430" y="195" class="t2" text-anchor="middle" dominant-baseline="central">A</text>
									</g>
									<g id="division">
										 <line x1="220" y1="680" x2="959" y2="680" stroke="gray" stroke-width="1" />
										 <line x1="220" y1="700" x2="220" y2="680" stroke="gray" stroke-width="1" />
										 <line x1="959" y1="700" x2="959" y2="680" stroke="gray" stroke-width="1" />
									</g>
									<g id="escenario">
										<text x="550" y="690" class="t2" dominant-baseline="central">ESCENARIO</text>
									</g>
								</svg>
							</div>
						</div>
						<!--FIN SALA-->

					</div>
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
                </div>
            </div>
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