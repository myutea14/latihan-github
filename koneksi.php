<?php

$localhost = "localhost";
$username = "root";
$password = "";
$database = "pembelajaran_inr";

try {
$connectDatabase = mysqli_connect(hostname: $localhost, username: $username, password: $password, database: $database);
echo "Koneksi Berhasil <br><br>";
 
} catch (\Throwable $th) {
    echo "Koneksi Gagal: " . $th->getMessage();
}


