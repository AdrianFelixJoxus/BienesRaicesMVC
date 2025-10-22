<main class="contenedor seccion">
    <h1>Registrar Vendedor</h1>

        <?php foreach($errores as $error) { ?>
            <div class="alerta error">
                <?php echo $error; ?>
            </div>   
        <?php } ?>

    <a href="/admin" class="boton-verde">Volver</a>

    <form class="formulario" method="POST">
        <?php include "formulario.php"; ?>

        <input type="submit" value="Registrar Vendedor" class="boton-verde">
    </form>
    
</main>