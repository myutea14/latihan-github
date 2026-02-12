<?php

session_start();

if ($_SESSION ["islogin"] != "login") {
    header ("Location: login.php");
}
?>

<h1>Selamat datang di dashboard</h1>
<a href="logout.php">Logout</a>