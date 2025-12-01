<?php
include 'conexao.php';

$sql = "SELECT * FROM funcionarios";
$result = $conn->query($sql);

$funcionarios = [];
while ($row = $result->fetch_assoc()) {
    $funcionarios[] = $row;
}

echo json_encode($funcionarios);
$conn->close();
?>
