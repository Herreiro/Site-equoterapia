<?php
// Configurações do banco de dados
$servername = "localhost";    // Geralmente 'localhost' no XAMPP
$username = "root";           // Seu usuário do MySQL
$password = "";               // Sua senha do MySQL
$dbname = "equoterapia";      // O nome do seu banco de dados

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Define o charset para evitar problemas de acentuação
$conn->set_charset("utf8mb4");
?>