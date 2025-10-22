<?php

namespace Controllers;

use Intervention\Image\Colors\Profile;
use MVC\Router;
use Model\Propiedad;
use Model\Vendedor;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager as Image;

class PropiedadController {

    public static function index(Router $router) {
        $propiedades = Propiedad::all();
        $vendedores = Vendedor::all();
        $resultado = $_GET["resultado"] ?? null;

        
        $router->render("propiedades/admin",[
            "propiedades" => $propiedades,
            "vendedores" => $vendedores,
            "resultado" => $resultado
        ]);
    }

    public static function crear(Router $router) {
        $propiedad = New Propiedad;
        $errores = Propiedad::getErrores();
        $vendedores = Vendedor::all();
        

        if($_SERVER["REQUEST_METHOD"] === "POST") {

            $propiedad = new Propiedad($_POST);

             // Generar un nombre Unico
             $nombreImagen = md5(uniqid(rand() ,true)) . ".jpg";

             
            // Ubicamos la imagen
            if($_FILES["imagen"]["tmp_name"]) {
                $manager = new Image(Driver::class);
                $imagen = $manager->read($_FILES["imagen"]["tmp_name"])->cover(800,600);
                $propiedad->setImagen($nombreImagen);
            }


            $errores = $propiedad->validar();

            // Revisar que el arreglo de errores este vacio
            if(empty($errores)) {


                /** SUBIDA DE ARCHIVOS */

                if(!is_dir(CARPETA_IMAGENES)) {
                    mkdir(CARPETA_IMAGENES);
                }

                // Subir la imagen al servidor
                $imagen->save(CARPETA_IMAGENES . $nombreImagen);
                

                // Guardar en base de datos
                $propiedad->guardar();
                
                
            }

        }

        $router->render("propiedades/crear", [
            "propiedad" => $propiedad,
            "vendedores" => $vendedores,
            "errores" => $errores
        ]);

    }

    public static function actualizar(Router $router) {
        
        $id = validarORedireccionar("/admin");

        $propiedad = Propiedad::find($id);
        $vendedores = Vendedor::all();
        $errores = Propiedad::getErrores();

        if($_SERVER["REQUEST_METHOD"] === "POST") {
            $propiedad->sincronizar($_POST);

            // Validacion
            $errores = $propiedad->validar();
            
            // Generar un nombre Unico
             $nombreImagen = md5(uniqid(rand() ,true)) . ".jpg";

             
            // Ubicamos la imagen
            if($_FILES["imagen"]["tmp_name"]) {
                $manager = new Image(Driver::class);
                $imagen = $manager->read($_FILES["imagen"]["tmp_name"])->cover(800,600);
                $propiedad->setImagen($nombreImagen);
            }
           

            if(empty($errores)) {

                // // Almacenar la imagen
                // if(!is_dir(CARPETA_IMAGENES)) {
                //     mkdir(CARPETA_IMAGENES);
                // }

                // Subir la imagen al servidor
                if($imagen) {
                    $imagen->save(CARPETA_IMAGENES . $nombreImagen);
                }

                $propiedad->guardar();
            }
        }

        $router->render("/propiedades/actualizar", [
            "propiedad" => $propiedad,
            "vendedores" => $vendedores,
            "errores" => $errores
        ]);

    }

    public static function eliminar() {
        if($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = $_POST["id"];
            $id = filter_var($id,FILTER_VALIDATE_INT);

            if($id) {
                $tipo = $_POST["tipo"];
                if(validarTipoContenido($tipo)) {
                    $propiedad = Propiedad::find($id);
                    $propiedad->eliminar();
                }
            }
        }
    }
}