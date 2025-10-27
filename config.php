<?php

$servername = "sqlXXX.epizy.com"; // Pegue no painel
$username = "epiz_12345678"; // Seu usuário do MySQL
$password = "SENHA_AQUI"; // Sua senha MySQL
$dbname = "epiz_12345678_compras"; // Nome do seu banco

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$produto = $_POST['produto'];
$quantidade = $_POST['quantidade'];
$valor = $_POST['valor'];

$sql = "INSERT INTO produtos (produto, quantidade, valor) VALUES ('$produto', '$quantidade', '$valor')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Cadastro realizado com sucesso!";
} else {
    echo "❌ Erro: " . $conn->error;
}

$conn->close();
?>
