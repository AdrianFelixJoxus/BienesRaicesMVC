<?php

namespace MVC;

class Router {
    

    public $rutasGET = [];
    public $rutasPOST = [];


    public function get($url, $fn) {
        $this->rutasGET[$url] = $fn;
    }

    public function post($url, $fn) {
        $this->rutasPOST[$url] = $fn;
    }



    public function comprobarRutas() {
        session_start();

        $auth = $_SESSION["login"] ?? null;


        // Arreglo de rutas protegidas
        $rutas_Protegidas = ["/admin", "/propiedades/crear", "/propiedades/actualizar", "/propiedades/eliminar", 
        "/vendedores/crear", "/vendedores/actualizar", "/vendedores/eliminar"];


        $urlActual = $_SERVER["PATH_INFO"] ?? "/"; // nos dice cual url estamos ubicados
        $metodo = $_SERVER["REQUEST_METHOD"]; // Verifica en el servidor que tipo de request esta presente

        if($metodo === "GET") {
            $fn = $this->rutasGET[$urlActual] ?? null;
        } else {
            $fn = $this->rutasPOST[$urlActual] ?? null;
        }

        // Proteger las rutas
        if(in_array($urlActual, $rutas_Protegidas) && !$auth) {
            header("Location: /");
        }

        

        if($fn) {
            // La URl existe y hay una funcion asociada
            call_user_func($fn, $this);
        } else {
            echo "Pagina No Encontrada";
        }


       
    }

    // Muestra una vista
    public function render($view, $datos = []) {

        foreach($datos as $key => $value) {
            $$key = $value; // esta sintaxis nos ayuda a mantener la variable y el valor
        }

        ob_start();// Comienza a almacenar en memoria
        include __DIR__ . "/views/{$view}.php";

        $contenido = ob_get_clean();

        include __DIR__ . "/views/layout.php";
    }
    
}