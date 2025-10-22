<?php

namespace Controllers;

use MVC\Router;
use Model\Propiedad;
use PHPMailer\PHPMailer\PHPMailer;

class PaginasController {

    public static function index(Router $router) {
        $propiedades = Propiedad::get(3);
        $inicio = true;
        $router->render("paginas/index",[
            "propiedades" => $propiedades,
            "inicio" => $inicio
        ]);
    }

    public static function nosotros(Router $router) {
        
        $router->render("paginas/nosotros",[
            
        ]);
    }

    public static function propiedades(Router $router) {
       $propiedades = Propiedad::all();
       $router->render("paginas/propiedades", [
        "propiedades" => $propiedades
       ]);
    }

    public static function propiedad(Router $router) {
        $id = validarORedireccionar("/");
        $propiedad = Propiedad::find($id);
        $precioFormateado = $propiedad->precio;
        $router->render("paginas/propiedad",[
            "propiedad" => $propiedad,
            "precioFormateado" => $precioFormateado
        ]);
    }

    public static function blog(Router $router) {
        $router->render("paginas/blog");
    }

    public static function entrada(Router $router) {
        $router->render("paginas/entrada");
    }

    public static function contacto(Router $router) {

        $mensaje = null;
        if($_SERVER["REQUEST_METHOD"] === "POST") {
            
            $respuestas = $_POST;
        
            // Crear una instancia de PHPmailer
            $mail = new PHPMailer();

            // Configurar SMTP
           $mail->isSMTP();
           $mail->Host = "sandbox.smtp.mailtrap.io";
           $mail->SMTPAuth = true;
           $mail->Username = "57927c3fff81ed";
           $mail->Password = "361f96bcbac23f";
           $mail->SMTPSecure = "tls";
           $mail->Port = "2525";

           // Confirgurar el contenido del email
           $mail->setFrom("admin@bienesraices.com");
           $mail->addAddress("admin@bienesraices.com","BienesRaices.com");
           $mail->Subject = "Tienes un Nuevo Mensaje";
           

           // Habitilar HTML
           $mail->isHTML(true);
           $mail->CharSet = "UTF-8";
           

           // Definir el Contenido
           $contenido = "<html> ";
           $contenido .= "<p>Tienes un nuevo mensaje</p> ";
           $contenido .= "<p>Nombre: {$respuestas['nombre']} </p> ";
           $contenido .= "<p>Mensaje: {$respuestas['mensaje']} </p> ";
           $contenido .= "<p>Vende o Compra: {$respuestas['tipo']} </p> ";
           $contenido .= "<p>Precio o Presupuesto:$ {$respuestas['precio']} </p> ";
           $contenido .= "<p>Prefiere ser contactado por: {$respuestas['contacto']} </p> ";

           if($respuestas["contacto"] === "telefono") {
            $contenido .= "<p>Numero: {$respuestas['telefono']} </p> ";
            $contenido .= "<p>Fecha: {$respuestas['fecha']} </p> ";
            $contenido .= "<p>Hora: {$respuestas['hora']} </p> ";
           } else {
            $contenido .= "<p>Email: {$respuestas['email']} </p> ";
           }
           $contenido .= " </html> ";


           $mail->Body = $contenido;
           $mail->AltBody = "Esto es texto alternativo sin HTML";

           // Enviar el Email
           if($mail->send()) {
            $mensaje = "Mensaje Enviado Correctamente";
           } else {
            $mensaje = "El mensaje no ha sido Enviado";
           }

        }

        $router->render("paginas/contacto",[
            "mensaje" => $mensaje
        ]);
    }
}