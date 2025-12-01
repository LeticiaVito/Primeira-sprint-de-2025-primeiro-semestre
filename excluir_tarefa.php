<?php
// Conectar ao banco de dados
include("conexao.php");

// Verificar se o ID da tarefa foi passado na URL
if (isset($_GET['id'])) {
    $id_tarefa = $_GET['id'];

    // Excluir a tarefa do banco de dados
    $query_delete = "DELETE FROM tarefas WHERE id = $id_tarefa";
    if (mysqli_query($conexao, $query_delete)) {
        header("Location: especialista.php"); // Redirecionar de volta para a página de especialista
        exit;
    } else {
        echo "Erro ao excluir a tarefa: " . mysqli_error($conexao);
    }
} else {
    die("ID da tarefa não especificado.");
}
?>
