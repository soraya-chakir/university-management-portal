<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'scholarship_db';

//connexion avec database
$conn = mysqli_connect($host, $username, $password, $dbname);

// Vérification de la connexion
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// 3. Forcer l-charset utf8mb4 pour lire l'arab et la langue française sans aucun problem
mysqli_set_charset($conn, "utf8mb4");
?>