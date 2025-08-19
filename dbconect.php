<?php
$host = "localhost";   // ou 127.0.0.1
$user = "root";        // seu usuário do MySQL
$pass = "root";            // sua senha do MySQL
$db   = "noite_escura";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>
