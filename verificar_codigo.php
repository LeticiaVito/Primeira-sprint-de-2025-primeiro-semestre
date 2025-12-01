<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = ""; // ajuste se necessário
$dbname = "titanium_02";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $codigo_array = $_POST['codigo'];

    // Junta o código (de array para string)
    $codigo_digitado = implode('', $codigo_array);

    // Busca no banco
    $sql = "SELECT codigo_verificacao FROM funcionarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $dados = $result->fetch_assoc();
        $codigo_correto = $dados['codigo_verificacao'];

        if ($codigo_digitado == $codigo_correto) {
            // Código correto: redireciona para recuperar_senha.php
            session_start();
            $_SESSION['email_recuperacao'] = $email; // guarda email na sessão
            header("Location: recuperar_senha.php");
            exit();
        } else {
            echo "<script>alert('Código incorreto. Tente novamente!'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert('E-mail não encontrado.'); window.history.back();</script>";
        exit();
    }
} else {
    header("Location: recuperacao.php");
    exit();
}
?>