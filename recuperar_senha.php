<?php
session_start();

// Verifica se o usuário veio corretamente da verificação
if (!isset($_SESSION['email_recuperacao'])) {
    header("Location: recuperacao.php");
    exit();
}

$email = $_SESSION['email_recuperacao'];

// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "titanium_02";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    if (empty($nova_senha) || empty($confirmar_senha)) {
        $mensagem = "Por favor, preencha todos os campos.";
    } elseif ($nova_senha !== $confirmar_senha) {
        $mensagem = "As senhas não coincidem.";
    } else {
        // NÃO criptografar, salvar a senha em texto puro
        $senha_final = $nova_senha;

        // Atualiza a senha no banco
        $sql = "UPDATE funcionarios SET senha = ?, codigo_verificacao = 0 WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $senha_final, $email);

        if ($stmt->execute()) {
            session_destroy();
            echo "<script>alert('Senha atualizada com sucesso!'); window.location.href='login.php';</script>";
            exit();
        } else {
            $mensagem = "Erro ao atualizar a senha. Tente novamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Definir Nova Senha - Titanium</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
</head>
<body>

<div class="container">
    <!-- Lado esquerdo com a logo -->
    <div class="logo">
        <img src="img/logo2.png" alt="Titanium Logo">
    </div>

    <!-- Lado direito com formulário -->
    <div class="login-box">
        <h2>Definir Nova Senha</h2>
        <h3>Escolha uma nova senha para sua conta</h3>

        <?php if (!empty($mensagem)) { ?>
            <p style="color: red;"><?php echo $mensagem; ?></p>
        <?php } ?>

        <form action="recuperar_senha.php" method="POST">
            <label for="nova_senha">Nova Senha:</label>
            <input type="password" name="nova_senha" id="nova_senha" placeholder="Digite sua nova senha" required>

            <label for="confirmar_senha">Confirmar Nova Senha:</label>
            <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="Confirme sua nova senha" required>

            <button type="submit">Salvar Nova Senha</button>
        </form>

        <a href="login.php" class="forgot">Voltar ao Login</a>
    </div>
</div>

</body>
</html>