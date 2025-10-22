<?php


define("TEMPLATES_URL", __DIR__ . "/templates");
define("FUNCIONES_URL", __DIR__ . "funciones.php");
define("CARPETA_IMAGENES", "imagenes/");

function incluirTemplate(string $nombre, bool $inicio = false) {
    include TEMPLATES_URL . "/{$nombre}.php";
}

function formatearNumero(string $numero) : string{
    // String to Int
    $numeroConvertido = intval($numero);
    $numeroFormateado = number_format($numeroConvertido,2);

    return $numeroFormateado;
}

function mensaje(int $resultado) : string | bool {
    $mensaje = "";
     switch(intval($resultado)) {
            case 1:
                $mensaje = 'Creado Correctamente';
                break;
            case 2:
                $mensaje = 'Actualizado Correctamente';;
                break;
            case 3:
                $mensaje =  'Borrado Correctamente';
                break;
            case 4:
                $mensaje = 'Hubo un error en BD';
                break;
            default :
                $mensaje = false;
                break;
        } 

        return $mensaje;
        
}

function mensajes(array $array, string $tipo)  {

    foreach($array as $value) {
       echo '<div class="alerta '.$tipo .'">'.$value .'</div>'; 
    }
}

function isAutenticado() {
    session_start();

    if(!$_SESSION["login"]) {
        header("Location: /");
    }

}

function debuguear($variable) {
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

function formatearFecha($fecha) : string {
        $fecha = date("Y/m/d");
        $fechaFormateada = str_replace("/","-",$fecha);
        return $fechaFormateada;
}

// Escapa / sanitizar HTML
function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}

// validar tipo de contenido
function validarTipoContenido($tipo) : bool {
    $tipos = ["vendedor", "propiedad"];

    return in_array($tipo, $tipos);
}

function validarORedireccionar(string $url) {
    // Valida la URL por ID valido
    $id = $_GET["id"];
    $id = filter_var($id,FILTER_VALIDATE_INT);

    if(!$id) {
        header("Location: {$url}");// en caso de no ser un id lo reedireciona a admin
    }

    return $id;
}