<?php
$servername = "localhost";
$username = "root";
$password = ""; // mot de passe vide sur XAMPP
$dbname = "injection_demo"; // nom de ta base

// Connexion MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
