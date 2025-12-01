<?php
session_start();

// Conexão com o banco de dados titanium_02
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "titanium_02";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Falha na conexão: " . $e->getMessage());
}

// Quando o formulário for enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cpf = htmlspecialchars(trim($_POST['usuario'])); // <- agora usuario é cpf
    $senha = htmlspecialchars(trim($_POST['senha']));
    $cargo = htmlspecialchars(trim($_POST['cargo']));

    if (empty($cpf) || empty($senha) || empty($cargo)) {
        echo "<script>alert('Preencha todos os campos!'); window.location.href='login.php';</script>";
        exit();
    }

    // Verifica se o funcionário existe com cpf, senha e setor corretos
    $stmt = $conn->prepare("SELECT * FROM funcionarios WHERE cpf = :cpf AND senha = :senha AND setor = :setor");
    $stmt->bindParam(':cpf', $cpf);
    $stmt->bindParam(':senha', $senha);
    $stmt->bindParam(':setor', $cargo);
    $stmt->execute();
    $funcionario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($funcionario) {
        $_SESSION["user_id"] = $funcionario['id'];
        $_SESSION["nome"] = $funcionario['nome'];
        $_SESSION["cpf"] = $funcionario['cpf'];
        $_SESSION["setor"] = $funcionario['setor'];

        // Redireciona para a página conforme o cargo
        $pages = [
            "diretor" => "diretor.php",
            "especialista" => "especialista.php",
            "tecnico" => "tecnico.php",
            "coordenador" => "coordenador.php"
        ];

        if (array_key_exists($cargo, $pages)) {
            header("Location: " . $pages[$cargo]);
            exit();
        } else {
            echo "<script>alert('Cargo inválido!'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('CPF, senha ou cargo incorretos!'); window.location.href='login.php';</script>";
        exit();
    }
}
?>

<!-- HTML da Página -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Titanium</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Layout principal */
        .container {
            display: flex;
            height: 100vh;
        }

        /* Estilo da área do logo */
        .logo {
            flex: 1;
            background-color: #b4825c;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo img {
            width: 80%;
            max-width: 500px;
        }

        /* Estilo da área do login */
        .login-box {
            flex: 1;
            background-color: #fff;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-box h2, .login-box h3 {
            color: #b4825c;
        }

        .login-box h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .login-box h3 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            color: #b4825c;
            font-weight: bold;
        }

        input, select {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #b4825c;
            border-radius: 5px;
            outline: none;
        }
        

        .forgot {
            font-size: 12px;
            color: #b4825c;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        button {
            background-color: #b4825c;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #955f3a;

        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="img/logo2.png" alt="Titanium Logo" class="Titanium">
        </div>
        <div class="login-box">
            <h2>Olá!<br> Seja bem-vindo</h2>
            <h3>Faça o seu login agora</h3>
            <form action="login.php" method="POST" id="loginForm">
                <label for="usuario">CPF:</label> <!-- Aqui mudamos de Usuário para CPF -->
                <input type="text" id="usuario" name="usuario" required>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>

                <label for="cargo">Cargo:</label>
                <select id="cargo" name="cargo" required>
                    <option value="">Selecione seu cargo</option>
                    <option value="tecnico">Técnico</option>
                    <option value="especialista">Especialista</option>
                    <option value="coordenador">Coordenador</option>
                    <option value="diretor">Diretor</option>
                </select>

                <a href="recuperacao.php" class="forgot">Esqueceu o seu login?</a>

                <button type="submit">LOGIN</button>
            </form>
        </div>
    </div>
</body>
</html>
