<?php

$db = mysqli_connect(
    $_ENV['DB_HOST'] ?? '',
    $_ENV['DB_USER'] ?? '', 
    $_ENV['DB_PASS'] ?? '', 
    $_ENV['DB_NAME'] ?? ''
);

if (!$db) {
    echo "Error: No se pudo conectar a MySQL.";
    echo "errno de depuración: " . mysqli_connect_errno();
    echo "error de depuración: " . mysqli_connect_error();
    exit;
}

// function conectarDB() : mysqli {
//     $db = new mysqli("localhost","root","root","bienesraices_crud");

//     if(!$db) {
//         echo "Hubo un error";
//         exit;
//     }

//     return $db;

// }


?>