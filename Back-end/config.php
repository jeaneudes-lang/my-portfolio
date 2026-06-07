<?php

$host = "localhost";
$dbname = "portfolio_db";
$user = "root";
$password = "";

// CORRECTION : Ajout du point-virgule ";" entre host et dbname
$conca = "mysql:host=" . $host . ";dbname=" . $dbname . ";charset=utf8";

try {
    $pdo = new PDO($conca, $user, $password);
} catch (PDOException $e) {
    echo "<script>alert('Erreur de connexion a la base de donnee : " . addslashes($e->getMessage()) . "');</script>";
    exit();
}
