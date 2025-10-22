<?php
    use App\Propiedad;
    
    // Consultar
    $propiedades = Propiedad::all();

   
    if($_SERVER["SCRIPT_NAME"] === "/anuncios.php") {
        $propiedades = Propiedad::all();
    } else {
        $propiedades = Propiedad::get(1);
    }


?>

<div class="contenedor-anuncios">
    <?php foreach($propiedades as $propiedad) { ?>
    <div class="anuncio">
     
                <img src="/imagenes/<?php echo s($propiedad->imagen); ?>" alt="Anuncio" loading="lazy">

            <div class="contenido-anuncio">
                <h3><?php echo s($propiedad->titulo); ?></h3>
                <p><?php echo s($propiedad->descripcion); ?></p>
                <p class="contenido-anuncio__precio">$<?php $precioFormateado = formatearNumero($propiedad->precio); echo s($precioFormateado); ?></p>

                <ul class="contenido-anuncio__iconos-caracteristicas">
                    <li>
                        <img class="icono" src="build/img/icono_wc.svg" alt="icono WC" loading="lazy">
                        <p><?php echo s($propiedad->wc); ?></p>
                    </li>
                    <li>
                        <img class="icono" src="build/img/icono_estacionamiento.svg" alt="icono estacionamiento" loading="lazy">
                        <p><?php echo s($propiedad->estacionamiento); ?></p>
                    </li>
                    <li>
                        <img class="icono" src="build/img/icono_dormitorio.svg" alt="icono habitaciones" loading="lazy">
                        <p><?php echo s($propiedad->habitaciones); ?></p>
                    </li>
                </ul>

                <a href="anuncio.php?id=<?php echo s($propiedad->id); ?>" class="boton-amarillo-block">
                    Ver Propiedad
                </a>
            </div><!--.contenido-anuncio-->
        </div><!--.anuncio-->
        <?php } ?>
</div><!--.contenedor-anuncios-->

<?php

?>