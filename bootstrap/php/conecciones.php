<?php
    $host ="localhost";
    $user ="root";
    $password="";
    $dbname = "dontono_db";
    $conn = mysqli_connect($host, $user, $password, $dbname);

    if($conn->conect_error){
        die("error de conexion".$conn->conect_error);
    }
    $conn->set_charset("utf8mb4");

?>

