<?php
require_once '../includes/config.php';
// Variable para indicar si esta página usa el carousel
$use_carousel = false;
include_once '../includes/head.php';
?>

<main class="parques-space-background">
    <!-- barra navegacion -->
    <?php
    include_once '../includes/navbar.php';
    ?>
    <!-- Seccion planetas -->
    <div class="cc-parques">
        <article class="starpark-locations location-section">
            <!-- Bogotá Central -->
            <section class="location-central bogota">
                <img src="images/fotos/Parques/imagenes/bogota.webp" alt="SedesEnBogotá">
            </section>
            <!-- Primera fila de planetas - Bogotá -->
            <section class="planets-row planets-bogota">
                <div class="planet-item planet-orange">
                    <a href="parque.php?id=hayuelos">
                        <div class="planet-content">
                            <img src="images/fotos/Parques/botones/hayuelos.webp" alt="Hayuelos">
                        </div>
                    </a>
                </div>
                <div class="planet-item planet-purple">
                    <a href="parque.php?id=altavista">
                        <div class="planet-content">
                            <img src="images/fotos/Parques/botones/altavista.webp" alt="Altavista">
                        </div>
                    </a>
                </div>
                <div class="planet-item planet-yellow">
                    <a href="parque.php?id=boulevarniza">
                        <div class="planet-content">
                            <img src="images/fotos/Parques/botones/bulevar_niza.webp" alt="Bulevar Niza">
                        </div>
                    </a>
                </div>
                <div class="planet-item planet-pink">
                    <a href="parque.php?id=paseovillaDelrio">
                        <div class="planet-content">
                            <img src="images/fotos/Parques/botones/paseo_villa_del_rio.webp"
                                alt="Paseo Villa del Río">
                        </div>
                    </a>
                </div>
            </section>
        </article>

        <!-- Resto del país -->
        <article class="resto-pais location-section">
            <!-- Resto de países title -->
            <section class="location-central resto-pais-planetas ">
                <img src="images/fotos/Parques/imagenes/resto_del_pais.webp" alt="RestoDelPaís">
            </section>
            <!-- Segunda fila de planetas - Resto del país -->
            <section class="planets-row planets-row-resto">
                <div class="superior">
                    <div class="planet-item2 planet-blue">
                        <a href="parque.php?id=mosquera">
                            <div class="planet-content">
                                <img src="images/fotos/Parques/botones/mosquera.webp" alt="Mosquera">
                            </div>
                        </a>
                    </div>
                    <div class="planet-item planet-green">
                        <a href="parque.php?id=bello">
                            <div class="planet-content">
                                <img src="images/fotos/Parques/botones/bello.webp" alt="Bello">
                            </div>
                        </a>
                    </div>
                    <div class="planet-item planet-gray">
                        <a href="parque.php?id=cucuta">
                            <div class="planet-content">
                                <img src="images/fotos/Parques/botones/cucuta.webp" alt="cucuta">
                            </div>
                        </a>
                    </div>
                    <div class="planet-item planet-black">
                        <a href="parque.php?id=villavo">
                            <div class="planet-content">
                                <img src="images/fotos/Parques/botones/villavo.webp" alt="villavo">
                            </div>
                        </a>
                    </div>
                    <div class="planet-item2 planet-saturn">
                        <a href="parque.php?id=cali">
                            <div class="planet-content">
                                <img src="images/fotos/Parques/botones/cali.webp" alt="Cali">
                            </div>
                        </a>
                    </div>
                </div>
                <div class="inferior">
                    <div class="planet-item planet-red">
                        <a href="parque.php?id=neiva">
                            <div class="planet-content">
                                <img src="images/fotos/Parques/botones/neiva.webp" alt="Neiva">
                            </div>
                        </a>
                    </div>
                    <div class="planet-item planet-earth">
                        <a href="parque.php?id=mayorca">
                            <div class="planet-content">
                                <img src="images/fotos/Parques/botones/mayorca.webp" alt="Mayorca">
                            </div>
                        </a>
                    </div>

                </div>
            </section>
        </article>
        <div class="footer2">
            <img src="images/fotos/Home/imagenes/Footer2.webp" alt="">
        </div>
    </div>
    <aside class="enlaces-derecha-parques">
        <button class="dropbtn">
            <img src="images/ver-mas.webp" alt="Ver más">
        </button>
        <div id="myDropdown" class="dropdown-content">
            <a href="https://wa.me/573228264406" class="dominik-icon ">
                <img src="images/fotos/Home/Botones/DOMINIC.webp" alt="Dominick">
            </a>
            <div class="imagen-parques">
                <img src="images/cuadro_de_texto.webp" alt="imagen decorativa para el texto">
            </div>
            <span class="onomatopeya-parques">
                Hola Tripulante espacial
            </span>
        </div>
    </aside>
</main>
<!-- Botones de whatsapp y dominick, lado derecho -->
<!-- Contenedor del footer -->
<?php
// Incluye el footer
include_once '../includes/footer.php';
?>