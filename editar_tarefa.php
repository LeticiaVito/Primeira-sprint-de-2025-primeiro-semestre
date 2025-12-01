<?php
// Conectar ao banco de dados
include("conexao.php");

// Verificar se o ID da tarefa foi passado na URL
if (isset($_GET['id'])) {
    $id_tarefa = $_GET['id'];

    // Buscar os dados da tarefa
    $query_tarefa = "SELECT * FROM tarefas WHERE id = $id_tarefa";
    $result_tarefa = mysqli_query($conexao, $query_tarefa);
    $tarefa = mysqli_fetch_assoc($result_tarefa);

    // Verificar se a tarefa foi encontrada
    if (!$tarefa) {
        die("Tarefa não encontrada.");
    }
} else {
    die("ID da tarefa não especificado.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Receber os dados do formulário de edição
    $tarefa_nome = $_POST['tarefa'];
    $descricao = $_POST['descricao'];
    $funcionario_id = $_POST['funcionario'];
    $prazo = $_POST['prazo'];

    // Atualizar os dados da tarefa no banco de dados
    $query_update = "UPDATE tarefas 
                     SET tarefa = '$tarefa_nome', descricao = '$descricao', funcionario_id = $funcionario_id, prazo = '$prazo' 
                     WHERE id = $id_tarefa";
    if (mysqli_query($conexao, $query_update)) {
        header("Location: especialista.php"); // Redirecionar de volta para a página de especialista
        exit;
    } else {
        echo "Erro ao atualizar a tarefa: " . mysqli_error($conexao);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa</title>
    <link rel="stylesheet" href="css/especialista.css?v=<?= time() ?>">
</head>
<style>
    /* Estilos Gerais */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
        color: #333;
    }

    .container {
        width: 70%;
        margin: 40px auto;
        background-color: #fff;
        padding: 30px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .logo img {
        height: 50px;
    }

    .title {
        font-size: 24px;
        color: #a67c52;
        font-weight: bold;
    }

    form {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
    }

    form label {
        font-size: 18px;
        margin-bottom: 8px;
        display: block;
        color: #333;
    }

    form input,
    form select,
    form textarea {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }

    form button {
        background-color: #a67c52;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        display: inline-block;
        margin-top: 10px;
    }

    form button:hover {
        background-color: #8b5e2e;
    }

    /* Estilos para os campos do formulário */
    .form-group {
        margin-bottom: 20px;
    }

    textarea {
        resize: vertical;
    }

    select {
        cursor: pointer;
    }

    /* Estilos do Modal */
    .modal {
        display: none; 
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        padding: 20px;
        border-radius: 10px;
        width: 60%;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
        max-width: 600px;
    }

    .modal h2 {
        margin-top: 0;
        font-size: 24px;
        color: #a67c52;
    }

    .modal input,
    .modal select,
    .modal textarea {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }

    .modal button {
        background-color: #a67c52;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }

    .modal button:hover {
        background-color: #8b5e2e;
    }

    .close {
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        position: absolute;
        top: 10px;
        right: 25px;
        transition: 0.3s;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
</style>
<body>
    <div class="container">
        <div class="header">
            <div class="logo"><img src="img/logo.png" alt="Logo"></div>
            <div class="title">Editar Tarefa</div>
        </div>

        <form action="editar_tarefa.php?id=<?= $id_tarefa ?>" method="POST">
            <div class="form-group">
                <label for="tarefa">Tarefa:</label>
                <input type="text" id="tarefa" name="tarefa" value="<?= $tarefa['tarefa'] ?>" required>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição da Tarefa:</label>
                <textarea id="descricao" name="descricao" rows="4" required><?= $tarefa['descricao'] ?></textarea>
            </div>

            <div class="form-group">
                <label for="funcionario">Funcionário:</label>
                <select id="funcionario" name="funcionario" required>
                    <?php
                    // Buscar os funcionários para o dropdown
                    $query_funcionarios = "SELECT * FROM funcionarios WHERE setor = 'tecnico'";
                    $result_funcionarios = mysqli_query($conexao, $query_funcionarios);
                    while ($funcionario = mysqli_fetch_assoc($result_funcionarios)) {
                        $selected = ($funcionario['id'] == $tarefa['funcionario_id']) ? 'selected' : '';
                        echo "<option value='" . $funcionario['id'] . "' $selected>" . $funcionario['nome'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="prazo">Prazo:</label>
                <input type="date" id="prazo" name="prazo" value="<?= $tarefa['prazo'] ?>" required>
            </div>
            
            <button type="submit" class="btn-submit">Atualizar Tarefa</button>
        </form>
    </div>
</body>
</html>