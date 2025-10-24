<?php
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contrate_especialistas";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["error" => "Conexão falhou: " . $conn->connect_error]);
    exit();
}

$email = $_GET['email'] ?? '';

if (empty($email)) {
    echo json_encode(["error" => "Email do profissional não fornecido."]);
    exit();
}

$sql = "SELECT nome, categoria, localizacao, descricao, foto, telefone, experiencia FROM profissionais WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $profissional = $result->fetch_assoc();
    echo json_encode($profissional);
} else {
    echo json_encode(["error" => "Profissional não encontrado."]);
}

$stmt->close();
$conn->close();
?>