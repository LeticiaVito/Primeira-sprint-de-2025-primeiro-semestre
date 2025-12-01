<?php
session_start();

// Conexão com o banco de dados
$servername = "localhost"; 
$username = "root";         
$password = "";             
$dbname = "titanium_02"; 

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

// Processar a criação da tarefa
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tarefa = htmlspecialchars(trim($_POST['tarefa']));
    $descricao = htmlspecialchars(trim($_POST['descricao']));
    $funcionario_id = $_POST['funcionario'];
    $data_inicial = date("Y-m-d"); // Data atual
    $prazo = $_POST['prazo'];

    // Inserir no banco de dados
    $stmt = $conn->prepare("INSERT INTO tarefas (tarefa, descricao, funcionario_id, data_inicial, prazo) 
                            VALUES (:tarefa, :descricao, :funcionario_id, :data_inicial, :prazo)");
    $stmt->bindParam(':tarefa', $tarefa);
    $stmt->bindParam(':descricao', $descricao);
    $stmt->bindParam(':funcionario_id', $funcionario_id);
    $stmt->bindParam(':data_inicial', $data_inicial);
    $stmt->bindParam(':prazo', $prazo);
    $stmt->execute();

    echo "<script>alert('Tarefa criada com sucesso!'); window.location.href='especialista.php';</script>";
}
?>
