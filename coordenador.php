<?php
include("conexao.php"); // sua conexão com o banco

// Verificar se o usuário está logado
if (!isset($_SESSION["cpf"])) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: login.php");
    exit();
}

// Buscar técnicos e suas notificações
$query = "SELECT 
            f.id, f.nome, f.email, f.setor, f.foto_perfil,
            COUNT(n.id) AS total_notificacoes
          FROM funcionarios f
          INNER JOIN notificacoes_tarefas n ON f.id = n.enviado_por
          WHERE f.setor = 'tecnico'
          GROUP BY f.id";
$result_tecnicos = mysqli_query($conexao, $query);

// Buscar todas notificações com detalhes das tarefas
$query_notificacoes = "SELECT n.*, t.tarefa, f.nome, f.email, f.setor, f.foto_perfil
                       FROM notificacoes_tarefas n
                       INNER JOIN tarefas t ON n.id_tarefa = t.id
                       INNER JOIN funcionarios f ON f.id = n.enviado_por";
$result_notificacoes = mysqli_query($conexao, $query_notificacoes);

$notificacoes = [];
while ($row = mysqli_fetch_assoc($result_notificacoes)) {
    $notificacoes[] = $row;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Coordenador</title>
    <link rel="stylesheet" href="css/coordenador.css">
    <style>
        .profile-card {
            max-height: 0;
            overflow: hidden;
            margin-top: 20px;
            padding: 0 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background: #f9f9f9;
            transition: max-height 0.5s ease, padding 0.5s ease;
        }
        .profile-card.open {
            max-height: 500px;
            padding: 15px;
        }
        .message-box {
            margin-top: 10px;
            padding: 10px;
            background: #eee;
            border-radius: 8px;
        }
        .message-item {
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <img src="img/logo.png" alt="Logo da Empresa">
        <h1>Gestão de Funcionários</h1>
        <a class="logout-btn" href="logout.php">Sair</a>
    </div>

    <div class="content">
        <div class="header">
            <h2>Coordenador</h2>
        </div>

        <table class="profile-table">
            <tr>
                <th>Perfil</th>
                <th>Nome</th>
                <th>Mensagem</th>
            </tr>
            <?php while($tecnico = mysqli_fetch_assoc($result_tecnicos)): ?>
            <tr class="notificacao-row" data-id="<?php echo $tecnico['id']; ?>">
                <td>
                    <img src="<?php echo $tecnico['foto_perfil'] ? $tecnico['foto_perfil'] : 'img/logo2.png'; ?>" alt="Perfil" width="40">
                </td>
                <td><?php echo htmlspecialchars($tecnico['nome']); ?></td>
                <td><?php echo $tecnico['total_notificacoes']; ?> Notificação(oes)</td>
            </tr>
            <?php endwhile; ?>
        </table>

        <div class="profile-card" id="profile-card">
            <p><strong>Nome:</strong> <span id="card-nome"></span></p>
            <p><strong>Email:</strong> <span id="card-email"></span></p>
            <p><strong>Setor:</strong> <span id="card-setor"></span></p>

            <div class="message-box" id="message-box">
                <!-- Mensagens aparecerão aqui -->
            </div>
        </div>
    </div>
</div>

<script>
const notificacoes = <?php echo json_encode($notificacoes); ?>;

const card = document.getElementById('profile-card');
const cardNome = document.getElementById('card-nome');
const cardEmail = document.getElementById('card-email');
const cardSetor = document.getElementById('card-setor');
const messageBox = document.getElementById('message-box');

let tecnicoAberto = null; // Para guardar o técnico que está aberto

document.querySelectorAll('.notificacao-row').forEach(row => {
    row.addEventListener('click', () => {
        const tecnicoId = row.getAttribute('data-id');

        if (tecnicoAberto === tecnicoId) {
            // Se clicar no mesmo técnico que já está aberto, fecha
            card.classList.remove('open');
            tecnicoAberto = null;
            return;
        }

        // Senão, abre o card com o novo técnico
        const notificacoesTecnico = notificacoes.filter(n => n.enviado_por == tecnicoId); // Atenção: comparação ==

        if (notificacoesTecnico.length > 0) {
            const tecnico = notificacoesTecnico[0];

            cardNome.innerText = tecnico.nome;
            cardEmail.innerText = tecnico.email;
            cardSetor.innerText = tecnico.setor;

            messageBox.innerHTML = '';

            notificacoesTecnico.forEach(notif => {
                const div = document.createElement('div');
                div.className = 'message-item';
                div.innerHTML = `<strong>Mensagem:</strong> Nome da tarefa: ${notif.nome_tarefa || 'Sem nome'}<br>Status: ${notif.status}<br>Observação: ${notif.observacao || 'Nenhuma'}`;
                messageBox.appendChild(div);
            });

            card.classList.add('open');
            tecnicoAberto = tecnicoId; // Atualiza qual técnico está aberto
        } else {
            card.classList.remove('open');
            tecnicoAberto = null;
        }
    });
});
</script>

</body>
</html>