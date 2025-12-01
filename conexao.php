<?php
// Configuração da conexão com o banco de dados
$servername = "localhost";  // Ou o seu servidor de banco de dados
$username = "root";         // Seu nome de usuário do banco de dados
$password = "";             // Sua senha do banco de dados (em branco no caso padrão)
$dbname = "titanium_02";    // Nome do banco de dados

// Criando a conexão
$conexao = mysqli_connect($servername, $username, $password, $dbname);

// Verificando a conexão
if (!$conexao) {
    die("Erro de conexão com o banco de dados: " . mysqli_connect_error());
}
?>