<?php
header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contrate_especialistas";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Conexão falhou: " . $conn->connect_error]);
    exit();
}

// O FormData é recebido através das variáveis $_POST e $_FILES
$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');
$nome = trim($_POST['nome'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$localizacao = trim($_POST['localizacao'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$experiencia = trim($_POST['experiencia'] ?? ''); // <--- CAMPO DE EXPERIENCIA AQUI

// Verifica se os dados necessários foram recebidos
if (empty($email) || empty($senha) || empty($nome) || empty($categoria) || empty($localizacao) || empty($descricao) || empty($telefone) || empty($experiencia)) {
    echo json_encode(["success" => false, "message" => "Dados incompletos ou inválidos."]);
    exit();
}

// Lida com o upload da foto
$target_dir = "uploads/"; 
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$foto_url = "";
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $file_tmp_path = $_FILES['foto']['tmp_name'];
    $file_name = uniqid() . '_' . basename($_FILES['foto']['name']);
    $target_file_path = $target_dir . $file_name;

    if (move_uploaded_file($file_tmp_path, $target_file_path)) {
        $foto_url = $target_file_path;
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao fazer upload da foto."]);
        exit();
    }
}

// Verifica se o e-mail já existe
$sql_check = "SELECT email FROM profissionais WHERE email = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$stmt_check->store_result();
if ($stmt_check->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Este e-mail já está cadastrado como profissional."]);
    exit();
}
$stmt_check->close();

// Insere o novo profissional no banco de dados
$sql = "INSERT INTO profissionais (email, senha, nome, categoria, localizacao, descricao, foto, telefone, experiencia) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssss", $email, $senha, $nome, $categoria, $localizacao, $descricao, $foto_url, $telefone, $experiencia); // <--- PARÂMETRO EXPERIÊNCIA AQUI

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Cadastro de profissional realizado com sucesso!"]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao cadastrar: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>