<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["username"] == "admin" && $_POST["password"] == "admin123") {
        $_SESSION["isloggin"] = "login";

        header(header:"Location: dashboard.php");
    } else {
        echo "<script>
        alert('Login Gagal')
        </script>";
    }
}


?>

<form method="post">
    <label for="">Username</label>
    <input type="text" id="username" name="username">
    <label for="">Password</label>
    <input type="password" id="password" name="password">
    <button type="submit">Submit</button>

</form>