<?php
    // Conectar a la base de datos - PRODUCCION (asegúrate de usar tus credenciales)
    $host_prod = '45.179.164.7';
    $db_prod   = 'webservices';
    $user_prod = 'scryptcase';
    $pass_prod = 'Mt*1329*--1';

    $conn_prod = new mysqli($host_prod, $user_prod, $pass_prod, $db_prod);

    if ($conn_prod->connect_error) {
        die("Error de conexión (Producción): {$conn_prod->connect_error}" . PHP_EOL);
    }

    $conn_prod->set_charset('utf8mb4');
?>