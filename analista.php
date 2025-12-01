<?php
// Conexão com o banco
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "titanium_02";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Verificar se o usuário está logado
if (!isset($_SESSION["cpf"])) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: login.php");
    exit();
}

// Se o formulário foi enviado para adicionar produto
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['adicionar_produto'])) {
    $produto = $_POST['produto'];
    $descricao = $_POST['descricao'];
    $fornecedor = $_POST['fornecedor'];
    $preco = $_POST['preco'];

    $stmt = $conn->prepare("INSERT INTO produtos (produto, descricao, fornecedor, preco) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $produto, $descricao, $fornecedor, $preco);

    if ($stmt->execute()) {
        header("Location: analista.php");
        exit();
    } else {
        echo "Erro ao adicionar produto.";
    }
}

// Se o formulário foi enviado para editar um produto
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['editar_produto'])) {
    $id = $_POST['id'];
    $produto = $_POST['produto'];
    $descricao = $_POST['descricao'];
    $fornecedor = $_POST['fornecedor'];
    $preco = $_POST['preco'];

    $stmt = $conn->prepare("UPDATE produtos SET produto = ?, descricao = ?, fornecedor = ?, preco = ? WHERE id = ?");
    $stmt->bind_param("ssssd", $produto, $descricao, $fornecedor, $preco, $id);

    if ($stmt->execute()) {
        header("Location: analista.php");
        exit();
    } else {
        echo "Erro ao editar produto.";
    }
}

// Se o formulário foi enviado para excluir um produto
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['excluir_produto'])) {
    $id = $_POST['id'];

    $stmt = $conn->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->bind_param("d", $id);

    if ($stmt->execute()) {
        header("Location: analista.php");
        exit();
    } else {
        echo "Erro ao excluir produto.";
    }
}

// Buscar produtos para mostrar
$result = $conn->query("SELECT * FROM produtos");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Funcionários</title>
    <link rel="stylesheet" href="css/coordenador.css">
</head>
<body>
<div class="container">
    <div class="top-bar">
        <img src="logo.png" alt="Logo da Empresa">
        <h1>Gestão de Produtos</h1>
        <a class="logout-btn" href="logout.php">Sair</a>
    </div>

    <div class="content">
        <div class="header">
            <h2>Analista</h2>
        </div>

        <button class="add-button" onclick="abrirModal()">Adicionar Produto</button>

        <table class="profile-table">
            <tr>
                <th>Produto</th>
                <th>Descrição</th>
                <th>Fornecedor</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['produto']); ?></td>
                <td><?php echo htmlspecialchars($row['descricao']); ?></td>
                <td><?php echo htmlspecialchars($row['fornecedor']); ?></td>
                <td>R$<?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
                <td>
                    <button class="btntd editar" onclick="editarProduto(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['produto']); ?>', '<?php echo htmlspecialchars($row['descricao']); ?>', '<?php echo htmlspecialchars($row['fornecedor']); ?>', <?php echo $row['preco']; ?>)">Editar</button>
                    <button class="btntd excluir" onclick="excluirProduto(<?php echo $row['id']; ?>)">Excluir</button>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<!-- Modal Adicionar Produto -->
<div id="modalAdicionar" class="modal">
    <div class="modal-content">
        <h2>Adicionar Produto</h2>
        <form method="POST" action="">
            <input type="text" name="produto" placeholder="Produto" required>
            <textarea name="descricao" placeholder="Descrição" rows="3" required></textarea>
            <input type="text" name="fornecedor" placeholder="Fornecedor" required>
            <input type="number" name="preco" placeholder="Preço" step="0.01" required>
            <button type="submit" name="adicionar_produto">Salvar</button>
        </form>
        <br>
        <button onclick="fecharModal()">Cancelar</button>
    </div>
</div>

<!-- Modal Editar Produto -->
<div id="modalEditar" class="modal">
    <div class="modal-content">
        <h2>Editar Produto</h2>
        <form method="POST" action="">
            <input type="hidden" id="editar-id" name="id">
            <input type="text" id="editar-produto" name="produto" placeholder="Produto" required>
            <textarea id="editar-descricao" name="descricao" placeholder="Descrição" rows="3" required></textarea>
            <input type="text" id="editar-fornecedor" name="fornecedor" placeholder="Fornecedor" required>
            <input type="number" id="editar-preco" name="preco" placeholder="Preço" step="0.01" required>
            <button type="submit" name="editar_produto">Salvar Alterações</button>
        </form>
        <br>
        <button onclick="fecharModalEditar()">Cancelar</button>
    </div>
</div>

<!-- Modal Excluir Produto -->
<div id="modalExcluir" class="modal">
    <div class="modal-content">
        <h2>Tem certeza que deseja excluir este produto?</h2>
        <form method="POST" action="">
            <input type="hidden" id="excluir-id" name="id">
            <button type="submit" name="excluir_produto">Sim, Excluir</button>
        </form>
        <br>
        <button onclick="fecharModalExcluir()">Cancelar</button>
    </div>
</div>

<script>
function abrirModal() {
    document.getElementById('modalAdicionar').style.display = 'flex';
}
function fecharModal() {
    document.getElementById('modalAdicionar').style.display = 'none';
}
function editarProduto(id, produto, descricao, fornecedor, preco) {
    document.getElementById('editar-id').value = id;
    document.getElementById('editar-produto').value = produto;
    document.getElementById('editar-descricao').value = descricao;
    document.getElementById('editar-fornecedor').value = fornecedor;
    document.getElementById('editar-preco').value = preco;
    document.getElementById('modalEditar').style.display = 'flex';
}
function fecharModalEditar() {
    document.getElementById('modalEditar').style.display = 'none';
}
function excluirProduto(id) {
    document.getElementById('excluir-id').value = id;
    document.getElementById('modalExcluir').style.display = 'flex';
}
function fecharModalExcluir() {
    document.getElementById('modalExcluir').style.display = 'none';
}
</script>

</body>
</html>