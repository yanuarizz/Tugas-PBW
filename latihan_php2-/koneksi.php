<?php
date_default_timezone_set('Asia/Jakarta');

$serverName = "localhost";
$username = "root";
$password = "";
$db = "webdailyjournal";

// Create connection
$conn = new mysqli($serverName, $username, $password, $db);

//check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//echo "Connected successfully<hr>";
?>