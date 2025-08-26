<?php
session_start();
if (!isset($_SESSION["logado"]) || $_SESSION["tipo"] != "admin") {
    header("Location: login.php");
    exit;
}

// Verifica se o formulário foi submetido via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Inclui o arquivo de conexão com o banco
    include 'db/conn.php';

    // === 1. Lidar com o upload da foto ===
    $caminho_foto = null;
    $diretorio_uploads = "uploads/alunos/";

    // Cria o diretório de uploads se ele não existir
    if (!is_dir($diretorio_uploads)) {
        mkdir($diretorio_uploads, 0777, true);
    }

    // Verifica se um arquivo foi enviado e se não há erros
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == UPLOAD_ERR_OK) {
        $nome_original = basename($_FILES["foto"]["name"]);
        $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));

        // Gera um nome único para o arquivo para evitar sobrescrever
        $nome_arquivo = uniqid() . "." . $extensao;
        $caminho_final = $diretorio_uploads . $nome_arquivo;

        // Move o arquivo temporário para o diretório de destino
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $caminho_final)) {
            $caminho_foto = $caminho_final;
        } else {
            die("Falha ao mover o arquivo de foto.");
        }
    }

    // === 2. Receber os outros dados do formulário ===
    // Escapa e sanitiza os dados para evitar injeção de SQL
    $nome = $conn->real_escape_string($_POST['nome']);
    $genero = $conn->real_escape_string($_POST['genero']);
    $nascimento = $_POST['nascimento'];
    $documento = $conn->real_escape_string($_POST['documento']);
    $responsavel = $conn->real_escape_string($_POST['responsavel']);
    $telefone = $conn->real_escape_string($_POST['telefone']);
    $email = $conn->real_escape_string($_POST['email']);
    $endereco = $conn->real_escape_string($_POST['endereco']);
    $bairro = $conn->real_escape_string($_POST['bairro']);
    $cidade = $conn->real_escape_string($_POST['cidade']);
    $estado = $conn->real_escape_string($_POST['estado']);
    $informacoes = $conn->real_escape_string($_POST['informacoes']);
    $observacoes = $conn->real_escape_string($_POST['observacoes']);

    // === 3. Preparar e executar a consulta SQL de inserção ===
    $sql = "INSERT INTO alunos (
        nome, genero, nascimento, documento, responsavel,
        telefone, email, endereco, bairro, cidade, estado,
        informacoes, observacoes, foto_perfil
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Erro ao preparar a consulta: " . $conn->error);
    }

    // Binda os parâmetros à consulta
    $stmt->bind_param(
        "ssssssssssssss",
        $nome, $genero, $nascimento, $documento, $responsavel,
        $telefone, $email, $endereco, $bairro, $cidade, $estado,
        $informacoes, $observacoes, $caminho_foto
    );

    // Executa a consulta
    if ($stmt->execute()) {
        // Se a inserção for bem-sucedida, redireciona para a página de alunos
        header("Location: alunos.php?cadastro=sucesso");
        exit;
    } else {
        // Exibe um erro se a inserção falhar
        echo "Erro: " . $stmt->error;
    }

    // Fecha a declaração e a conexão
    $stmt->close();
    $conn->close();

} else {
    // Se o formulário não foi enviado via POST, redireciona para o formulário
    header("Location: novo_aluno.php");
    exit;
}
?>