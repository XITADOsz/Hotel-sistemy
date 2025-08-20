<?php
// Conexão com MySQL (ajuste os dados conforme seu banco)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "meu_banco";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
