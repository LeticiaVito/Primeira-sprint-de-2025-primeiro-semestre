<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $setor = $_POST["setor"];
    $codigo = rand(100000, 999999);

    $sql = "INSERT INTO funcionarios (nome, email, telefone, setor, codigo) VALUES ('$nome', '$email', '$telefone', '$setor', '$codigo')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["mensagem" => "Funcionário cadastrado!"]);
    } else {
        echo json_encode(["erro" => "Erro ao cadastrar: " . $conn->error]);
    }

    $conn->close();
}
?>
