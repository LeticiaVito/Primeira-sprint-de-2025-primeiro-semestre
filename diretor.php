<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION["cpf"])) {
    // Se não estiver logado, redireciona para a página de login
    header("Location: login.php");
    exit();
}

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

// Cadastro de novo funcionário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = htmlspecialchars(trim($_POST['nome']));
    $cpf = htmlspecialchars(trim($_POST['cpf']));
    $senha = htmlspecialchars(trim($_POST['senha']));
    $email = htmlspecialchars(trim($_POST['email']));
    $telefone = htmlspecialchars(trim($_POST['telefone']));
    $setor = htmlspecialchars(trim($_POST['setor']));
    $codigo_verificacao = rand(100000, 999999); // Código aleatório de 6 dígitos

    // Para a foto de perfil
    $foto_perfil = "";
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $novo_nome_foto = uniqid() . "." . $extensao;
        $diretorio_destino = "uploads/" . $novo_nome_foto;
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        move_uploaded_file($_FILES["foto"]["tmp_name"], $diretorio_destino);
        $foto_perfil = $diretorio_destino;
    }

    // Inserir no banco
    $stmt = $conn->prepare("INSERT INTO funcionarios (nome, cpf, senha, email, telefone, setor, codigo_verificacao, foto_perfil) 
                            VALUES (:nome, :cpf, :senha, :email, :telefone, :setor, :codigo_verificacao, :foto_perfil)");
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->bindParam(':senha', $senha);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telefone', $telefone);
    $stmt->bindParam(':setor', $setor);
    $stmt->bindParam(':codigo_verificacao', $codigo_verificacao);
    $stmt->bindParam(':foto_perfil', $foto_perfil);
    $stmt->execute();

    echo "<script>alert('Funcionário cadastrado com sucesso!'); window.location.href='diretor.php';</script>";
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy(); // Destroi a sessão
    header("Location: login.php"); // Redireciona para a página de login
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Funcionários</title>
    <link rel="stylesheet" href="css/diretor.css?v=<?= time() ?>">
</head>
<body>
    <div class="logout-container">
        <a href="diretor.php?logout=true" class="logout-btn">Sair</a>
    </div>
    
    <div class="container">
        <div class="form-container">
            <h2>Cadastro de Funcionários</h2>

            <form id="clientForm" action="diretor.php" method="POST" enctype="multipart/form-data">
                <label for="foto">Foto de Perfil:</label>
                <input type="file" id="foto" name="foto" accept="image/*">

                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>

                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" required>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>

                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>

                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" required>

                <label for="setor">Setor:</label>
                <select id="setor" name="setor" required>
                    <option value="" disabled selected>Selecione o setor</option>
                    <option value="diretor">Diretor</option>
                    <option value="tecnico">Técnico</option>
                    <option value="coordenador">Coordenador</option>
                    <option value="analista">Analista</option>
                    <option value="especialista">Especialista</option>
                </select>

                <button type="submit" class="btn">Salvar Cliente</button>
            </form>
        </div>
    </div>
</body>
</html>