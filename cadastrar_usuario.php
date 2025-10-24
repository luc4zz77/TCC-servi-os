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
    echo json_encode(["message" => "Erro: Dados JSON inválidos."]);
    exit();
}

$email = trim($data->email ?? '');
$senha = trim($data->senha ?? '');

$sql_check = "SELECT email FROM usuarios WHERE email = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$stmt_check->store_result();
if ($stmt_check->num_rows > 0) {
    echo json_encode(["message" => "Este e-mail já está cadastrado."]);
    exit();
}
$stmt_check->close();

$sql = "INSERT INTO usuarios (email, senha) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $senha);

if ($stmt->execute()) {
    echo json_encode(["message" => "Cadastro realizado com sucesso!"]);
} else {
    echo json_encode(["message" => "Erro ao cadastrar: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>