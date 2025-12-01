<?php
// Conectar ao banco de dados
include("conexao.php");

// Verificar se o usuário está logado
if (!isset($_SESSION["cpf"])) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: login.php");
    exit();
}

// Buscar os funcionários técnicos
$query = "SELECT * FROM funcionarios WHERE setor = 'tecnico'";
$result = mysqli_query($conexao, $query);

// Verificar se houve erro na consulta dos funcionários
if (!$result) {
    die("Erro na consulta dos funcionários: " . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Tarefas - Especialistas</title>
    <link rel="stylesheet" href="css/especialista.css?v=<?= time() ?>"> <!-- Usar o mesmo estilo -->
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <img src="logo.png" alt="Logo da Empresa">
            <h1>Gestão de Tarefas - Especialistas</h1>
            <a class="logout-btn" href="logout.php">Sair</a>
        </div>

        <div class="content">
            <div class="header">
                <h2>Especialistas</h2>
            </div>

            <button class="add-button" onclick="openModal()">Criar Tarefa</button>

            <table class="profile-table">
                <thead>
                    <tr>
                        <th>Perfil</th>
                        <th>Nome</th>
                        <th>Tarefa</th>
                        <th>Descrição</th>
                        <th>Data Inicial</th>
                        <th>Prazo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        // Buscar as tarefas
                        $query_tarefas = "SELECT t.*, f.nome AS nome_funcionario, f.foto_perfil FROM tarefas t 
                                          INNER JOIN funcionarios f ON t.funcionario_id = f.id";
                        $result_tarefas = mysqli_query($conexao, $query_tarefas);

                        // Verificar se houve erro na consulta das tarefas
                        if (!$result_tarefas) {
                            die("Erro na consulta das tarefas: " . mysqli_error($conexao));
                        }

                        // Exibir as tarefas
                        while ($tarefa = mysqli_fetch_assoc($result_tarefas)) {
                            echo "<tr>";
                            echo "<td><img src='uploads/" . $tarefa['foto_perfil'] . "' alt='Funcionário'></td>";
                            echo "<td>" . $tarefa['nome_funcionario'] . "</td>";
                            echo "<td>" . $tarefa['tarefa'] . "</td>";
                            echo "<td>" . $tarefa['descricao'] . "</td>";
                            echo "<td>" . date("Y-m-d") . "</td>";
                            echo "<td class='green'>" . $tarefa['prazo'] . "</td>";
                            echo "<td class='action-btn'>";
                            echo "<a href='editar_tarefa.php?id=" . $tarefa['id'] . "' class='btntd editar'>Editar</a> ";
                            echo "<a href='excluir_tarefa.php?id=" . $tarefa['id'] . "' class='btntd excluir' onclick='return confirm(\"Tem certeza que deseja excluir esta tarefa?\")'>Excluir</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    ?>
                </tbody>
            </table>

        </div>
    </div>

    <div id="modalTarefa" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Criar Tarefa</h2>
            <form action="criar_tarefa.php" method="POST">
                <label for="tarefa">Tarefa:</label>
                <input type="text" id="tarefa" name="tarefa" required>
                
                <label for="descricao">Descrição da Tarefa:</label>
                <textarea id="descricao" name="descricao" rows="4" required></textarea>

                <label for="funcionario">Funcionário:</label>
                <select id="funcionario" name="funcionario" required>
                    <?php
                    while ($row_funcionario = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . $row_funcionario['id'] . "'>" . $row_funcionario['nome'] . "</option>";
                    }
                    ?>
                </select>

                <label for="prazo">Prazo:</label>
                <input type="date" id="prazo" name="prazo" required>
                
                <button type="submit">Criar Tarefa</button>
                <button id="cancel" onclick="closeModal()">Cancelar</button>
            </form>
        </div>
    </div>

    <script>
        window.onload = function() {
            document.getElementById("modalTarefa").style.display = "none"; // Garante que o modal não esteja visível ao carregar a página
        };

        function openModal() {
            document.getElementById("modalTarefa").style.display = "flex"; // Abre o modal centralizado
        }

        function closeModal() {
            document.getElementById("modalTarefa").style.display = "none"; // Fecha o modal
        }
    </script>
</body>
</html>
