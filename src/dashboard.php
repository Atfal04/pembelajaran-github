<?php

session_start();

if ($_SESSION["isloggin"] != "login") {
    header(header:"Location: login.php"); 
    }
// } else {
//     echo "Login berhasil";
// }
?>

<h1>Halaman Dashboard</h1>

<p>Selamat datang di halaman dashboard!</p>

<p>fitur 1</p>

<a href="logout.php">Logout</a>