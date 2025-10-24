<?php
header("Content-Type: application/json");

// Configurações de conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contrate_especialistas";

// Conecta ao banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    echo json_encode(["error" => "Conexão falhou: " . $conn->connect_error]);
    exit();
}

// Consulta SQL para selecionar todos os profissionais
$sql = "SELECT nome, email, categoria, localizacao, descricao, foto, experiencia, telefone FROM profissionais";
$result = $conn->query($sql);

$profissionais = [];
if ($result->num_rows > 0) {
    // Adiciona cada linha (profissional) ao array
    while($row = $result->fetch_assoc()) {
        $profissionais[] = $row;
    }
}

// Retorna os dados como JSON
echo json_encode($profissionais);

$conn->close();
?>