<?php

namespace Controllers;
use MVC\Router;
use Model\Admin;

class LoginController {

    public static function login(Router $router) {
        $errores = Admin::getErrores();

        
        if($_SERVER["REQUEST_METHOD"] === "POST") {
            $auth = new Admin($_POST);// Nueva instancia del objeto
            $errores = $auth->validar();

            if(empty($errores)) {
                // validar que usuario exista
                $resultado = $auth->existeUsuario();
                
                if(!$resultado) {
                    // No existe usuario
                   $errores = Admin::getErrores();
                } else {
                    // Verificar que el password sea el correcto
                    $autenticado = $auth->comprobarPassword($resultado);

                    if($autenticado) {
                        
                        $auth->autenticar();
                        
                    } else {
                        // Password Incorrecto
                        $errores = Admin::getErrores();
                    }
                }
            }
        }

        $router->render("auth/login",[
            "errores" => $errores
        ]);


    }

    public static function logout(Router $router) {
        session_start();
        $_SESSION = [];
        header("Location: /");
    }

    
}