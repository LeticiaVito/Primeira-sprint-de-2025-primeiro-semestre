<?php
session_start();
include("conexao.php");

// Verificar se o usuário está logado
if (!isset($_SESSION["cpf"])) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: login.php");
    exit();
}

$cpf_logado = $_SESSION["cpf"]; // CPF do técnico logado

// Buscar o nome do funcionário logado a partir do CPF
$query_funcionario = "SELECT * FROM funcionarios WHERE cpf = '$cpf_logado' AND setor = 'tecnico'";
$result_funcionario = mysqli_query($conexao, $query_funcionario);
$funcionario = mysqli_fetch_assoc($result_funcionario);

if (!$funcionario) {
    die("Funcionário não encontrado.");
}

$nome_funcionario = $funcionario['nome'];
$id_funcionario = $funcionario['id'];  // ID do funcionário

// Buscar as tarefas atribuídas ao técnico logado
$query_tarefas = "SELECT t.*, f.nome AS nome_funcionario, f.foto_perfil 
                  FROM tarefas t 
                  INNER JOIN funcionarios f ON t.funcionario_id = f.id 
                  WHERE f.nome = '$nome_funcionario'";
$result_tarefas = mysqli_query($conexao, $query_tarefas);

// Verificar se houve erro na consulta das tarefas
if (!$result_tarefas) {
    die("Erro na consulta das tarefas: " . mysqli_error($conexao));
}

// Atualizar status da tarefa
// Atualizar status da tarefa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_tarefa = $_POST['id_tarefa'];
    $status = $_POST['status'];
    $observacao = mysqli_real_escape_string($conexao, $_POST['observacao']);

    // Verificar se já existe uma atualização enviada por este técnico para esta tarefa
    $query_verificar = "SELECT * FROM notificacoes_tarefas 
                        WHERE id_tarefa = '$id_tarefa' AND enviado_por = '$id_funcionario'";
    $result_verificar = mysqli_query($conexao, $query_verificar);


        // Inserir a notificação de tarefa
        $query_atualizacao = "INSERT INTO notificacoes_tarefas (id_tarefa, status, observacao, enviado_por) 
                              VALUES ('$id_tarefa', '$status', '$observacao', '$id_funcionario')";

        if (mysqli_query($conexao, $query_atualizacao)) {
            echo "<script>document.getElementById('modal').style.display = 'block';</script>";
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
    <title>Tarefas Técnicas</title>
    <link rel="stylesheet" href="css/especialista.css?v=<?= time() ?>"> <!-- Usar o mesmo estilo -->
</head>
<style>
/* Estilo para o corpo e estrutura da página */
body {
    font-family: Arial, sans-serif;
    background-color: #e4ccba;
    color: #333;
    margin: 0;
    padding: 20px;
    text-align: center;
}

.task {
    background-color: #ebe0d7;
    border-radius: 8px;
    padding: 15px;
    margin: 20px 0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

h2 {
    margin: 0 0 10px 0;
    font-size: 18px;
    color: #555;
}

p {
    font-size: 14px;
    color: #333;
}

form {
    background-color: #fff;
    padding: 15px;
    border-radius: 8px;
    margin-top: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

label {
    font-size: 16px;
    font-weight: bold;
    color: #555;
    margin-bottom: 5px;
    display: block;
}

textarea {
    width: 100%;
    height: 100px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
    resize: none;
    margin-bottom: 15px;
    font-size: 14px;
}

select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}

button, .submit {
    background-color: #be8a62;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 10px 20px;
    cursor: pointer;
    margin-top: 15px;
    font-size: 16px;
}

button:hover, .submit:hover {
    background-color: #a27c5e;
}

.submit {
    background-color: #f0eae5;
    color: rgb(0, 0, 0);
}

.submit:hover {
    background-color: #b7b1ad;
}

/* Estilos do modal */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
    overflow: auto;
}

.modal-content {
    background-color: #fff;
    margin: 15% auto;
    padding: 20px;
    border-radius: 8px;
    width: 80%;
    max-width: 400px;
    text-align: center;
}

.close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    position: absolute;
    top: 0;
    right: 15px;
}

.close:hover,
.close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

.submit {
    background-color: #be8a62;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 10px 20px;
    cursor: pointer;
    font-size: 16px;
}

.submit:hover {
    background-color: #a27c5e;
}
.logo{
    width: 2100px;
    height: 100px;
}

</style>
<body>
    <div class="container">
        <div class="top-bar">
            <img class="logo" src="img/logo.png" alt="Logo da Empresa">
            <h1>Gestão de Tarefas - Especialistas</h1>
            <a class="logout-btn" href="logout.php">Sair</a>
        </div>  

        <div class="content">
            <div class="header">
                <h2>Especialistas</h2>
            </div>

            <h1>Olá Técnico(a),</h1>
            <p>Você deve realizar as seguintes tarefas:</p>
                <?php
                // Exibir as tarefas atribuídas ao técnico logado
                while ($tarefa = mysqli_fetch_assoc($result_tarefas)) {
                    echo "<div class='task'>";
                    echo "<h2>" . $tarefa['tarefa'] . "</h2>";
                    echo "<p>" . $tarefa['descricao'] . "</p>";

                    // Formulário para atualizar a tarefa
                    echo "<form method='POST' onsubmit='return showConfirmationModal()'>";
                    echo "<input type='hidden' name='id_tarefa' value='" . $tarefa['id'] . "'>";
                    echo "<label for='status'>Status:</label>";
                    echo "<select name='status' id='status'>
                            <option value='Concluída'>Concluída</option>
                            <option value='Pendente'>Pendente</option>
                            <option value='Observação'>Observação</option>
                        </select><br><br>";
                    echo "<label for='observacao'>Observação:</label><br>";
                    echo "<textarea name='observacao' rows='4' cols='50'></textarea><br><br>";
                    echo "<button type='submit' class='button'>Atualizar Tarefa</button>";
                    echo "</form>";
                    echo "</div>";
                }
            ?>

            <p class="footer">Tarefas enviadas: <?php echo mysqli_num_rows($result_tarefas); ?></p>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Confirmar Atualização</h2>
            <p>Você tem certeza que deseja atualizar a tarefa?</p>
            <button class="submit" onclick="submitForm()">Sim, Atualizar</button>
            <button class="submit" onclick="closeModal()">Cancelar</button>
        </div>
    </div>

    <script>
        function showConfirmationModal() {
            document.getElementById('modal').style.display = 'block';
            return false; // Impede o envio do formulário até a confirmação
        }

        function submitForm() {
            // Submete o formulário após a confirmação
            document.querySelector('form').submit();
        }

        // Função para fechar o modal
        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }

        // Caso o usuário clique fora do modal, também fecha
        window.onclick = function(event) {
            if (event.target == document.getElementById('modal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>
