<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'fabio');
define('DB_NAME', 'gestion_stock_facturation');

function getConnection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if (!$conn) {
        die("Erreur de connexion : " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, 'utf8');
    return $conn;
}
