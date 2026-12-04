<?php
    // Conectar a la base de datos - DEVELOPER (asegúrate de usar tus credenciales)
    $host_dev = '172.16.7.50';
    $db_dev   = 'webservices';
    $user_dev = 'scryptcase';
    $pass_dev = 'Mt*1329*--1';

    $conn_dev = new mysqli($host_dev, $user_dev, $pass_dev, $db_dev);

    if ($conn_dev->connect_error) {
        die("Error de conexión (Developer): {$conn_dev->connect_error}" . PHP_EOL);
    }

    $conn_dev->set_charset('utf8mb4');
?>