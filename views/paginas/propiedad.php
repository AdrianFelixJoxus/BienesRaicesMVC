<main class="contenedor seccion contenido-centrado">
        
        <h1><?php echo s($propiedad->titulo); ?></h1>
        
            <img src="/imagenes/<?php echo s($propiedad->imagen); ?>" alt="Imagen de la propiedad" loading="lazy">
       

        <div class="resumen-propiedad">
            <p class="contenido-anuncio__precio">$<?php echo s($precioFormateado); ?></p>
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

                <p>
                    <?php echo s($propiedad->descripcion); ?>
                </p>
        </div>

    </main>