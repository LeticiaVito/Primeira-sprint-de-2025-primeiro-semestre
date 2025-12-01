<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = ""; // ajuste se precisar
$dbname = "titanium_02";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$mensagem = '';
$mostrar_form_email = true;
$mostrar_form_codigo = false;
$email_digitado = '';
$codigo_gerado = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email_digitado = $_POST['email'];

    if (!empty($email_digitado)) {
        // Verifica se o email existe
        $sql = "SELECT * FROM funcionarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email_digitado);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Email existe, gera novo código
            $codigo = rand(100000, 999999);
            $codigo_gerado = $codigo; // para exibir

            // Atualiza o código no banco
            $update = "UPDATE funcionarios SET codigo_verificacao = ? WHERE email = ?";
            $stmt2 = $conn->prepare($update);
            $stmt2->bind_param("is", $codigo, $email_digitado);
            $stmt2->execute();

            $mensagem = "Código gerado com sucesso! Seu código é: <strong>$codigo</strong>";
            $mostrar_form_email = false;
            $mostrar_form_codigo = true;
        } else {
            $mensagem = "E-mail não encontrado.";
        }
    } else {
        $mensagem = "Por favor, preencha o e-mail.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperação de Senha - Titanium</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/recuperacao.css?v=<?= time() ?>">
</head>
<body>
    <div class="container">
        <div class="logo-container">
            <img src="img/logo2.png" alt="Titanium Logo">
        </div>

        <h2>Recuperação de Senha</h2>

        <!-- Mensagem -->
        <?php if (!empty($mensagem)) { ?>
            <p style="color: #fff;"><?php echo $mensagem; ?></p>
        <?php } ?>

        <!-- Formulário de email -->
        <?php if ($mostrar_form_email) { ?>
            <form action="recuperacao.php" method="POST">
                <div class="email-input">
                    <input type="email" name="email" id="email" placeholder="Digite seu e-mail" value="<?php echo htmlspecialchars($email_digitado); ?>" required>
                </div>
                <button type="submit">Enviar código</button>
            </form>
        <?php } ?>

        <!-- Formulário de código -->
        <?php if ($mostrar_form_codigo) { ?>
            <div id="codigoContainer">
                <h2>Insira o seu código de recuperação</h2>
                <form action="verificar_codigo.php" method="POST">
                    <div class="code-inputs">
                        <input type="text" name="codigo[]" maxlength="1" required>
                        <input type="text" name="codigo[]" maxlength="1" required>
                        <input type="text" name="codigo[]" maxlength="1" required>
                        <input type="text" name="codigo[]" maxlength="1" required>
                        <input type="text" name="codigo[]" maxlength="1" required>
                        <input type="text" name="codigo[]" maxlength="1" required>
                    </div>
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email_digitado); ?>">
                    <button type="submit">Confirmar</button>
                </form>
            </div>
        <?php } ?>

        <p>Se não lembrar seu código, entre em contato com seu supervisor.</p>
        <button class="back-button" onclick="window.location.href='login.php'">Voltar ao Login</button>
    </div>

    <!-- SCRIPT para focar automaticamente no próximo campo -->
    <script>
        const inputs = document.querySelectorAll('.code-inputs input');

        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length === 1) {
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === "Backspace" && input.value === '' && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    </script>
</body>
</html>