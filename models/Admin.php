<?php

namespace Model;


class Admin extends ActiveRecord {
    protected static $tabla = "usuarios";
    protected static $columnasDB = ["id", "email", "pass"];

    public $id;
    public $email;
    public $pass;

    public function __construct($args = [])
    {   
        $this->id = $args["id"] ?? null;
        $this->email = $args["email"] ?? "";
        $this->pass = $args["pass"] ?? "";

    }

    public function validar()
    {
        if(!$this->email) {
            self::$errores[] = "El email es olbigatorio";
        }

        if(!$this->pass) {
            self::$errores[] = "El password es obligatorio";
        }

        return self::$errores;
    }

    public function existeUsuario() {
        $consulta = "SELECT * FROM ";
        $consulta .= self::$tabla;
        $consulta .= " WHERE email = '{$this->email}' LIMIT 1";

        $resultado = self::$db->query($consulta);
        

        if(!$resultado->num_rows) {
            self::$errores[] = "El usuario no existe";
            return;
        }
            return $resultado;
        
    }

    public function comprobarPassword($resultado) {
        
        $usuario = $resultado->fetch_object();
        $autenticado = password_verify($this->pass, $usuario->pass);
        if(!$autenticado) {
            self::$errores[] = "El password es incorrecto";
            return;
        }
        return $autenticado;
    }

    public function autenticar() {
        session_start();
        
        // Lenar el arreglo
        $_SESSION["usuario"] = $this->email;
        $_SESSION["login"] = true;

        header("Location: /admin");
    }
}