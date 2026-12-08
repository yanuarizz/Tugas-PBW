<?php
// memulai session
session_start();

// check apakah user sudah login, jika sudah arahkan ke halaman admin
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
echo "Selamat datang!! " .$_SESSION['username'];

 echo "<br><a href='logout.php'>log out</a>";