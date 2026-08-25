<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "lyse_nyungwe";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>