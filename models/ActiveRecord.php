<?php

namespace Model;

class ActiveRecord {
    // Base de datos
    protected static $db;
    protected static $columnasDB = [];
    protected static $tabla = "";
    // Errores
    protected static $errores = [];


     // Definir la conexion a la BD
    public static function setDB($database) {
        self::$db = $database;
    }


    public function guardar() {
        if(!is_null($this->id)) {
            // Actualizando
            $this->actualizar();
        } else {
            // Creando un nuevo registro
            $this->crear();
        }
    }

    public function crear() {

            // Sanitizar los datos
            $atributos = $this->sanitizarAtributos();
            if($atributos["creado"]) {
                $atributos["creado"] = formatearFecha($atributos["creado"]);
            }

            //debuguear($string);
         
            $consulta = "INSERT INTO ". static::$tabla . " ( "; 
            $consulta .= join(", ",array_keys($atributos));
            $consulta .= " ) VALUES ( '" ;
            $consulta .= join("', '",array_values($atributos));
            $consulta .= "')";

            
           $resultado = self::$db->query($consulta);

           if($resultado) {
                // Redireccionar al usuario
                header("Location: /admin?resultado=1");
            }
            
    }

    public function actualizar() {
        // Sanitizar los datos
        $atributos = $this->sanitizarAtributos();

        $valores = [];
        foreach($atributos as $key => $value) {
            $valores[] = "{$key} ='{$value}'";
        }

        $consulta = "UPDATE ".static::$tabla. " SET ";
        $consulta .= join(", ",$valores);
        $consulta .= " WHERE id = " . self::$db->escape_string($this->id);
        $consulta .= " LIMIT 1";

        $resultado = self::$db->query($consulta);
        
        if($resultado) {
            // Redireccionar al usuario
            header("Location: /admin?resultado=2");
        }
    }

    // Eliminar un registro
    public function eliminar() {
        $consulta = "DELETE FROM ".static::$tabla. " WHERE id = ";
        $consulta .= self::$db->escape_string($this->id);
        $consulta .= " LIMIT 1";

        $resultado = self::$db->query($consulta);

        if($resultado) {
            $this->borrarImagen();
            header("Location: /admin?resultado=3");
        }
    }


    // Identifica y une los atributos de la base de datos
    public function atributos() {
        $atributos = [];

        foreach(static::$columnasDB as $columna) {
            if($columna === "id") continue; // si se cumple esta condicion deja de ejecutar el if
            $atributos[$columna] = $this->$columna;
        }

        return $atributos;
    }

    public function sanitizarAtributos() {
        $atributos = $this->atributos();
        $sanitizado = [];

        foreach($atributos as $key => $value) {
            $sanitizado[$key] = self::$db->escape_string($value);
        }

        return $sanitizado;
    }

    // Validacion
    public static function getErrores() {
       return static::$errores;
    }

    public function validar() {
        static::$errores = [];
        return static::$errores;
    }

    public function setImagen($imagen) {

        if(!is_null($this->id)) {
            $this->borrarImagen();
        }

        if($imagen) {
            $this->imagen = $imagen;
        }
    }

    // Elimina el archivo
    public function borrarImagen() {
        // Comprobar si existe el archivo
        $existeArchivo = file_exists(CARPETA_IMAGENES . $this->imagen);
        if($existeArchivo) {
            unlink(CARPETA_IMAGENES . $this->imagen);
        }
    }

    // Busca todos los registros
    public static function all() {
        $consulta = "SELECT * FROM " . static::$tabla;

        $resultado = self::consultarSQL($consulta);

        return $resultado;

    }

    // Obtiene determinado numero de registros
    public static function get($cantidad) {
        $consulta = "SELECT * FROM " . static::$tabla . " LIMIT {$cantidad}";

        $resultado = self::consultarSQL($consulta);

        return $resultado;

    }

    // Busca un registro por su ID
    public static function find($id) {
        $consulta = "SELECT * FROM ". static::$tabla . " WHERE id = {$id}";

        $resultado = self::consultarSQL($consulta);

        return array_shift($resultado);

    }

    public static function consultarSQL($query) {
        // Consultar la base de datos
        $resultado = self::$db->query($query);

        // Iterar los resultados
        $array = [];
        while($registro = $resultado->fetch_assoc()) {
            $array[] = static::crearObjeto($registro);
        }

        // Cerrar conexion
        $resultado->free();

        // Retornar los resultados
        return $array;
    }

    protected static function crearObjeto($registro) {
        $objeto = new static;

        foreach($registro as $key => $value) {
            if(property_exists($objeto, $key)) {
                $objeto->$key = $value;
            }
        }

        return $objeto;
    }

    // Sincroniza el objeto en memoria con los cambios realizados con el usuario
    public function sincronizar($args = []) {

        foreach($args as $key => $value) {
            if(property_exists($this, $key) && !is_null($value)) {
                $this->$key = $value;
            }
        }

        
    }

    // Funcion para buscar segun una columna y valor
    
}

