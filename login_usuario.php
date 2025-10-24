<?php
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contrate_especialistas";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["message" => "Conexão falhou: " . $conn->connect_error]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

if ($data === null) {
    echo json_encode(["message" => "Conexão falhou: " . $conn->connect_error]);
    exit();
}

$email = trim($data->email);
$senha = trim($data->senha);

$sql = "SELECT email, senha FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(["success" => false, "message" => "Erro na preparação da consulta: " . $conn->error]);
    exit();
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['senha'] === $senha) {
        echo json_encode(["success" => true, "message" => "Login bem-sucedido!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Senha incorreta. Tente novamente."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Usuário não encontrado."]);
}

$stmt->close();
$conn->close();
?>