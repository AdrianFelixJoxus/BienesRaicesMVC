<main class="contenedor seccion contenido-centrado">
        <h1>Iniciar Sesión</h1>

        <?php //foreach($errores as $error) { ?>
            <!-- <div class="alerta error">
                <?php //echo $error ?>
            </div> -->
          <?php //} ?>

        <?php mensajes($errores,"error");?>


        <form method="POST" class="formulario" action="/login">

            <fieldset>
                <legend>Email y Password</legend>

                <label for="email">E-mail:</label>
                <input type="email" placeholder="Tu Email" id="email" name="email">

                <label for="pass">Password:</label>
                <input type="password" placeholder="Tu Password" id="pass" name="pass">

            </fieldset>

            <input class="boton-verde" type="submit" value="Iniciar Sesion">

        </form>
    </main>