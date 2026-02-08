<?php
$host = "sql7.freesqldatabase.com";
$user = "sql7791737";
$pass = "rgUznxHlJ6"; // troque pela senha correta
$db   = "sql7791737";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
