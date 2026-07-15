<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv=”Cache-Control” content=”no-cache”>
<title>Perfil - Ticketera Municipal de Santiago</title>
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
                <h1 class="color-txt-blanco titulo-funciones mt-5 text-uppercase">Mi perfil</h1>
            </div>
        </div>
    </div>
</div>
<!--FIN TITULO-->


<!--LOGIN-->
<div class="container mt-5 py-2 color-border-sombra">
  
    <div class="row mx-1 pt-4">
        <!--IZQUIERDA FUNCIONES-->
        <div class="col-lg-2 col-sm-2 overflow-auto">
            <!--LATERAL DESKTOP -->
            <div class="d-none d-lg-block pt-5"  style="max-height:600px">
                <a href="#" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis datos <i class="bi bi-chevron-right"></i></a><br>
                <a href="usuario-compras.php" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis Compras <i class="bi bi-chevron-right"></i></a><br>
                <a href="#" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis Abonos <i class="bi bi-chevron-right"></i></a><br>
                <a href="#" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis Gift Cards <i class="bi bi-chevron-right"></i></a><br>
                <a href="#" role="button" class="btn btn-sm btn-link-dark text-uppercase my-2">Mis Visitas Guiadas <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
        
        <!--CENTRAL-->
        <div class="col-sm-12 col-lg-10">
            <div class="row">
                <div class="col-lg-12 col-sm-12 text-end">
                    <!--MOBILE -->
                    <div class="col-sm-12 d-block d-lg-none my-2">
                        <select class="form-select">
                            <option selected>Seleccione</option>
                            <option value="1">Mis Datos</option>
                            <option value="2">Mis Compras</option>
                            <option value="3">Mis Abonos</option>
                            <option value="3">Mis Gift Cards</option>
                            <option value="3">Mis Visitas Guiadas</option>
                        </select>
                    </div>
                    <a href="#" role="button" class="btn btn-small btn-dark text-uppercase">Editar</a>
                </div>
            </div>

            <!--DATOS PERSONALES-->
            <div class="row">
                <h3 class="text-uppercase">Datos personales</h3>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" placeholder="Nombres" disabled>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" id="apellido" placeholder="Apellidos" disabled>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="rut" class="form-label">RUT</label>
                    <input type="text" class="form-control" id="rut" placeholder="11222333-K" disabled>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="correo" class="form-label">Correo eletrónico</label>
                    <input type="text" class="form-control" id="correo" placeholder="mi@correo.com" disabled>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" placeholder="+56912341234" disabled>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" placeholder="Avenida" disabled>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="numero" class="form-label">Número</label>
                    <input type="text" class="form-control" id="numero" placeholder="" disabled>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="depto" class="form-label">Depto / Otro</label>
                    <input type="text" class="form-control" id="depto" placeholder="" disabled>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="paises" class="form-label">País</label>
                    <select class="form-select" id="paises" >
                        <option value='Afganistán'>Afganistán</option>
                        <option value='Albania'>Albania</option>
                        <option value='Alemania'>Alemania</option>
                        <option value='Algeria'>Algeria</option>
                        <option value='Andorra'>Andorra</option>
                        <option value='Angola'>Angola</option>
                        <option value='Anguila'>Anguila</option>
                        <option value='Antártida'>Antártida</option>
                        <option value='Antigua y Barbuda'>Antigua y Barbuda</option>
                        <option value='Antillas Neerlandesas'>Antillas Neerlandesas</option>
                        <option value='Arabia Saudita'>Arabia Saudita</option>
                        <option value='Argentina'>Argentina</option>
                        <option value='Armenia'>Armenia</option>
                        <option value='Aruba'>Aruba</option>
                        <option value='Australia'>Australia</option>
                        <option value='Austria'>Austria</option>
                        <option value='Azerbayán'>Azerbayán</option>
                        <option value='Bélgica'>Bélgica</option>
                        <option value='Bahamas'>Bahamas</option>
                        <option value='Bahrein'>Bahrein</option>
                        <option value='Bangladesh'>Bangladesh</option>
                        <option value='Barbados'>Barbados</option>
                        <option value='Belice'>Belice</option>
                        <option value='Benín'>Benín</option>
                        <option value='Bhután'>Bhután</option>
                        <option value='Bielorrusia'>Bielorrusia</option>
                        <option value='Birmania'>Birmania</option>
                        <option value='Bolivia'>Bolivia</option>
                        <option value='Bosnia y Herzegovina'>Bosnia y Herzegovina</option>
                        <option value='Botsuana'>Botsuana</option>
                        <option value='Brasil'>Brasil</option>
                        <option value='Brunéi'>Brunéi</option>
                        <option value='Bulgaria'>Bulgaria</option>
                        <option value='Burkina Faso'>Burkina Faso</option>
                        <option value='Burundi'>Burundi</option>
                        <option value='Cabo Verde'>Cabo Verde</option>
                        <option value='Camboya'>Camboya</option>
                        <option value='Camerún'>Camerún</option>
                        <option value='Canadá'>Canadá</option>
                        <option value='Chad'>Chad</option>
                        <option value='Chile' selected>Chile</option>
                        <option value='China'>China</option>
                        <option value='Chipre'>Chipre</option>
                        <option value='Ciudad del Vaticano'>Ciudad del Vaticano</option>
                        <option value='Colombia'>Colombia</option>
                        <option value='Comoras'>Comoras</option>
                        <option value='Congo'>Congo</option>
                        <option value='Congo'>Congo</option>
                        <option value='Corea del Norte'>Corea del Norte</option>
                        <option value='Corea del Sur'>Corea del Sur</option>
                        <option value='Costa de Marfil'>Costa de Marfil</option>
                        <option value='Costa Rica'>Costa Rica</option>
                        <option value='Croacia'>Croacia</option>
                        <option value='Cuba'>Cuba</option>
                        <option value='Dinamarca'>Dinamarca</option>
                        <option value='Dominica'>Dominica</option>
                        <option value='Ecuador'>Ecuador</option>
                        <option value='Egipto'>Egipto</option>
                        <option value='El Salvador'>El Salvador</option>
                        <option value='Emiratos Árabes Unidos'>Emiratos Árabes Unidos</option>
                        <option value='Eritrea'>Eritrea</option>
                        <option value='Eslovaquia'>Eslovaquia</option>
                        <option value='Eslovenia'>Eslovenia</option>
                        <option value='España'>España</option>
                        <option value='Estados Unidos de América'>Estados Unidos de América</option>
                        <option value='Estonia'>Estonia</option>
                        <option value='Etiopía'>Etiopía</option>
                        <option value='Filipinas'>Filipinas</option>
                        <option value='Finlandia'>Finlandia</option>
                        <option value='Fiyi'>Fiyi</option>
                        <option value='Francia'>Francia</option>
                        <option value='Gabón'>Gabón</option>
                        <option value='Gambia'>Gambia</option>
                        <option value='Georgia'>Georgia</option>
                        <option value='Ghana'>Ghana</option>
                        <option value='Gibraltar'>Gibraltar</option>
                        <option value='Granada'>Granada</option>
                        <option value='Grecia'>Grecia</option>
                        <option value='Groenlandia'>Groenlandia</option>
                        <option value='Guadalupe'>Guadalupe</option>
                        <option value='Guam'>Guam</option>
                        <option value='Guatemala'>Guatemala</option>
                        <option value='Guayana Francesa'>Guayana Francesa</option>
                        <option value='Guernsey'>Guernsey</option>
                        <option value='Guinea'>Guinea</option>
                        <option value='Guinea Ecuatorial'>Guinea Ecuatorial</option>
                        <option value='Guinea-Bissau'>Guinea-Bissau</option>
                        <option value='Guyana'>Guyana</option>
                        <option value='Haití'>Haití</option>
                        <option value='Honduras'>Honduras</option>
                        <option value='Hong kong'>Hong kong</option>
                        <option value='Hungría'>Hungría</option>
                        <option value='India'>India</option>
                        <option value='Indonesia'>Indonesia</option>
                        <option value='Irán'>Irán</option>
                        <option value='Irak'>Irak</option>
                        <option value='Irlanda'>Irlanda</option>
                        <option value='Isla Bouvet'>Isla Bouvet</option>
                        <option value='Isla de Man'>Isla de Man</option>
                        <option value='Isla de Navidad'>Isla de Navidad</option>
                        <option value='Isla Norfolk'>Isla Norfolk</option>
                        <option value='Islandia'>Islandia</option>
                        <option value='Islas Bermudas'>Islas Bermudas</option>
                        <option value='Islas Caimán'>Islas Caimán</option>
                        <option value='Islas Cocos (Keeling)'>Islas Cocos (Keeling)</option>
                        <option value='Islas Cook'>Islas Cook</option>
                        <option value='Islas de Åland'>Islas de Åland</option>
                        <option value='Islas Feroe'>Islas Feroe</option>
                        <option value='Islas Georgias del Sur y Sandwich del Sur'>Islas Georgias del Sur y Sandwich del Sur</option>
                        <option value='Islas Heard y McDonald'>Islas Heard y McDonald</option>
                        <option value='Islas Maldivas'>Islas Maldivas</option>
                        <option value='Islas Malvinas'>Islas Malvinas</option>
                        <option value='Islas Marianas del Norte'>Islas Marianas del Norte</option>
                        <option value='Islas Marshall'>Islas Marshall</option>
                        <option value='Islas Pitcairn'>Islas Pitcairn</option>
                        <option value='Islas Salomón'>Islas Salomón</option>
                        <option value='Islas Turcas y Caicos'>Islas Turcas y Caicos</option>
                        <option value='Islas Ultramarinas Menores de Estados Unidos'>Islas Ultramarinas Menores de Estados Unidos</option>
                        <option value='Islas Vírgenes Británicas'>Islas Vírgenes Británicas</option>
                        <option value='Islas Vírgenes de los Estados Unidos'>Islas Vírgenes de los Estados Unidos</option>
                        <option value='Israel'>Israel</option>
                        <option value='Italia'>Italia</option>
                        <option value='Jamaica'>Jamaica</option>
                        <option value='Japón'>Japón</option>
                        <option value='Jersey'>Jersey</option>
                        <option value='Jordania'>Jordania</option>
                        <option value='Kazajistán'>Kazajistán</option>
                        <option value='Kenia'>Kenia</option>
                        <option value='Kirgizstán'>Kirgizstán</option>
                        <option value='Kiribati'>Kiribati</option>
                        <option value='Kuwait'>Kuwait</option>
                        <option value='Líbano'>Líbano</option>
                        <option value='Laos'>Laos</option>
                        <option value='Lesoto'>Lesoto</option>
                        <option value='Letonia'>Letonia</option>
                        <option value='Liberia'>Liberia</option>
                        <option value='Libia'>Libia</option>
                        <option value='Liechtenstein'>Liechtenstein</option>
                        <option value='Lituania'>Lituania</option>
                        <option value='Luxemburgo'>Luxemburgo</option>
                        <option value='México'>México</option>
                        <option value='Mónaco'>Mónaco</option>
                        <option value='Macao'>Macao</option>
                        <option value='Macedônia'>Macedônia</option>
                        <option value='Madagascar'>Madagascar</option>
                        <option value='Malasia'>Malasia</option>
                        <option value='Malawi'>Malawi</option>
                        <option value='Mali'>Mali</option>
                        <option value='Malta'>Malta</option>
                        <option value='Marruecos'>Marruecos</option>
                        <option value='Martinica'>Martinica</option>
                        <option value='Mauricio'>Mauricio</option>
                        <option value='Mauritania'>Mauritania</option>
                        <option value='Mayotte'>Mayotte</option>
                        <option value='Micronesia'>Micronesia</option>
                        <option value='Moldavia'>Moldavia</option>
                        <option value='Mongolia'>Mongolia</option>
                        <option value='Montenegro'>Montenegro</option>
                        <option value='Montserrat'>Montserrat</option>
                        <option value='Mozambique'>Mozambique</option>
                        <option value='Namibia'>Namibia</option>
                        <option value='Nauru'>Nauru</option>
                        <option value='Nepal'>Nepal</option>
                        <option value='Nicaragua'>Nicaragua</option>
                        <option value='Niger'>Niger</option>
                        <option value='Nigeria'>Nigeria</option>
                        <option value='Niue'>Niue</option>
                        <option value='Noruega'>Noruega</option>
                        <option value='Nueva Caledonia'>Nueva Caledonia</option>
                        <option value='Nueva Zelanda'>Nueva Zelanda</option>
                        <option value='Omán'>Omán</option>
                        <option value='Países Bajos'>Países Bajos</option>
                        <option value='Pakistán'>Pakistán</option>
                        <option value='Palau'>Palau</option>
                        <option value='Palestina'>Palestina</option>
                        <option value='Panamá'>Panamá</option>
                        <option value='Papúa Nueva Guinea'>Papúa Nueva Guinea</option>
                        <option value='Paraguay'>Paraguay</option>
                        <option value='Perú'>Perú</option>
                        <option value='Polinesia Francesa'>Polinesia Francesa</option>
                        <option value='Polonia'>Polonia</option>
                        <option value='Portugal'>Portugal</option>
                        <option value='Puerto Rico'>Puerto Rico</option>
                        <option value='Qatar'>Qatar</option>
                        <option value='Reino Unido'>Reino Unido</option>
                        <option value='República Centroafricana'>República Centroafricana</option>
                        <option value='República Checa'>República Checa</option>
                        <option value='República Dominicana'>República Dominicana</option>
                        <option value='Reunión'>Reunión</option>
                        <option value='Ruanda'>Ruanda</option>
                        <option value='Rumanía'>Rumanía</option>
                        <option value='Rusia'>Rusia</option>
                        <option value='Sahara Occidental'>Sahara Occidental</option>
                        <option value='Samoa'>Samoa</option>
                        <option value='Samoa Americana'>Samoa Americana</option>
                        <option value='San Bartolomé'>San Bartolomé</option>
                        <option value='San Cristóbal y Nieves'>San Cristóbal y Nieves</option>
                        <option value='San Marino'>San Marino</option>
                        <option value='San Martín (Francia)'>San Martín (Francia)</option>
                        <option value='San Pedro y Miquelón'>San Pedro y Miquelón</option>
                        <option value='San Vicente y las Granadinas'>San Vicente y las Granadinas</option>
                        <option value='Santa Elena'>Santa Elena</option>
                        <option value='Santa Lucía'>Santa Lucía</option>
                        <option value='Santo Tomé y Príncipe'>Santo Tomé y Príncipe</option>
                        <option value='Senegal'>Senegal</option>
                        <option value='Serbia'>Serbia</option>
                        <option value='Seychelles'>Seychelles</option>
                        <option value='Sierra Leona'>Sierra Leona</option>
                        <option value='Singapur'>Singapur</option>
                        <option value='Siria'>Siria</option>
                        <option value='Somalia'>Somalia</option>
                        <option value='Sri lanka'>Sri lanka</option>
                        <option value='Sudáfrica'>Sudáfrica</option>
                        <option value='Sudán'>Sudán</option>
                        <option value='Suecia'>Suecia</option>
                        <option value='Suiza'>Suiza</option>
                        <option value='Surinám'>Surinám</option>
                        <option value='Svalbard y Jan Mayen'>Svalbard y Jan Mayen</option>
                        <option value='Swazilandia'>Swazilandia</option>
                        <option value='Tadjikistán'>Tadjikistán</option>
                        <option value='Tailandia'>Tailandia</option>
                        <option value='Taiwán'>Taiwán</option>
                        <option value='Tanzania'>Tanzania</option>
                        <option value='Territorio Británico del Océano Índico'>Territorio Británico del Océano Índico</option>
                        <option value='Territorios Australes y Antárticas Franceses'>Territorios Australes y Antárticas Franceses</option>
                        <option value='Timor Oriental'>Timor Oriental</option>
                        <option value='Togo'>Togo</option>
                        <option value='Tokelau'>Tokelau</option>
                        <option value='Tonga'>Tonga</option>
                        <option value='Trinidad y Tobago'>Trinidad y Tobago</option>
                        <option value='Tunez'>Tunez</option>
                        <option value='Turkmenistán'>Turkmenistán</option>
                        <option value='Turquía'>Turquía</option>
                        <option value='Tuvalu'>Tuvalu</option>
                        <option value='Ucrania'>Ucrania</option>
                        <option value='Uganda'>Uganda</option>
                        <option value='Uruguay'>Uruguay</option>
                        <option value='Uzbekistán'>Uzbekistán</option>
                        <option value='Vanuatu'>Vanuatu</option>
                        <option value='Venezuela'>Venezuela</option>
                        <option value='Vietnam'>Vietnam</option>
                        <option value='Wallis y Futuna'>Wallis y Futuna</option>
                        <option value='Yemen'>Yemen</option>
                        <option value='Yibuti'>Yibuti</option>
                        <option value='Zambia'>Zambia</option>
                        <option value='Zimbabue'>Zimbabue</option>
                    </select>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="region" class="form-label">Región</label>
                    <input type="text" class="form-control" id="region" placeholder="" disabled>
                </div>
                <div class="col-sm-12 col-md-4 g-4">
                    <label for="comuna" class="form-label">Comuna</label>
                    <input type="text" class="form-control" id="comuna" placeholder="" disabled>
                </div>
            </div>
            <button type="submit" class="btn btn-small btn-dark m-3 float-end text-uppercase">Guardar cambios</button>

        </div>
  </div>

</div>   
<!--FIN LOGIN-->




<!--VENTANA EMERGENTE ELIMINA BUTACA-->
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