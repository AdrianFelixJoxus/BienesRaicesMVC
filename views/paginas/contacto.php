<main class="contenedor seccion">
        <h1>contacto</h1>

        <?php if($mensaje) { ?>
            <p class="alerta exito"> <?php echo $mensaje ?></p>
        <?php } ?>

        <picture>
            <source srcset="build/img/destacada3.avif" type="image/avif">
            <source srcset="build/img/destacada3.webp" type="image/webp">
            <source srcset="build/img/destacada3.jpg" type="image/jpeg">
            <img src="build/img/destacada3.jpg" alt="Imagen contacto" loading="lazy">
        </picture>

        <h2>Llene el formulario de contacto</h2>

        <form class="formulario" method="POST" action="/contacto">
            <fieldset>
                <legend>Informacion Personal</legend>

                <label for="nombre">Nombre:</label>
                <input type="text" placeholder="Tu Nombre" id="nombre" name="nombre" required>

                <label for="mensaje">Mensaje:</label>
                <textarea id="mensaje" name="mensaje"></textarea required>
            </fieldset>

            <fieldset>
                <legend>Información sobre la propiedad</legend>

                <label for="opciones">Vende o Compra:</label>
                <select id="opciones" name="tipo" required>
                    <option value="" disabled selected>-- Seleccione --</option>
                    <option value="Compra">Compra</option>
                    <option value="Vende">Vende</option>
                </select>

                <label for="presupuesto">Precio o presupuesto:</label>
                <input type="number" placeholder="Tu Precio o presupuesto" id="presupuesto" name="precio" required>
            </fieldset>

            <fieldset>
                <legend>Contacto</legend>

                <p>¿Como desea ser contactado?</p>
                <div class="forma-contacto">
                    <label for="contactar-telefono">Telefono</label>
                    <input name="contacto" type="radio" value="telefono" id="contactar-telefono" required>

                    <label for="contactar-email">E-mail</label>
                    <input name="contacto" type="radio" value="email" id="contactar-email" required>
                </div>

                <div id="contacto">

                </div>

            </fieldset>

            <input type="submit" value="Enviar" class="boton-verde">
        </form>
    </main>