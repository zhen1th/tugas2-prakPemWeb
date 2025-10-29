
<?php
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "db_film";

    $connection = null;

    try{
    $conn = mysqli_connect($hostname, $username, $password, $database);
    } catch(Exception $e) {
        echo "Koneksi gagal";
    }
?>