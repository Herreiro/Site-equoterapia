<?php
session_start();
if (!isset($_SESSION["logado"]) || $_SESSION["tipo"] != "admin") {
    header("Location: login.php");
    exit;
}

include 'db/conn.php';

// Verifica se o ID do aluno foi passado
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: alunos.php");
    exit;
}

$id_aluno = intval($_GET['id']);

// --- Busca dados do aluno ---
$stmt = $conn->prepare("SELECT * FROM alunos WHERE id = ?");
$stmt->bind_param("i", $id_aluno);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Aluno não encontrado.</p>";
    exit;
}

$aluno = $result->fetch_assoc();
$stmt->close();

// --- Cadastro de relatório ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["salvar_relatorio"])) {
    $data = $_POST["data_relatorio"];
    $texto = $_POST["texto_relatorio"];

    if (!empty($data) && !empty($texto)) {
        $stmt = $conn->prepare("INSERT INTO relatorios (id_aluno, data, texto) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $id_aluno, $data, $texto);
        $stmt->execute();
        $stmt->close();
        header("Location: perfil_aluno.php?id=" . $id_aluno);
        exit;
    }
}

// --- Busca relatórios do aluno ---
$stmt = $conn->prepare("SELECT * FROM relatorios WHERE id_aluno = ? ORDER BY data DESC");
$stmt->bind_param("i", $id_aluno);
$stmt->execute();
$relatorios = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($aluno['nome']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .perfil-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .perfil-foto-full {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #3498db;
            margin-bottom: 20px;
        }
        .perfil-info p {
            font-size: 1.1em;
            text-align: left;
            margin-bottom: 10px;
        }
        .perfil-info strong {
            color: #2c3e50;
        }
        .relatorio-form {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f9f9f9;
        }
        .relatorio-form textarea,
        .relatorio-form input {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .relatorio-form button {
            padding: 10px 20px;
            background: #3498db;
            border: none;
            color: #fff;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }
        .relatorio-form button:hover {
            background: #2980b9;
        }
        .relatorios-lista {
            margin-top: 30px;
        }
        .relatorio-item {
            border-left: 4px solid #3498db;
            background: #fdfdfd;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .relatorio-item small {
            color: #666;
            display: block;
            margin-bottom: 8px;
        }
        .botoes-acoes {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .botoes-acoes a,
        .botoes-acoes button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
        }
        .btn-voltar {
            background: #bdc3c7;
            color: #2c3e50;
        }
        .btn-voltar:hover {
            background: #95a5a6;
        }
        .btn-excluir {
            background: #e74c3c;
            color: #fff;
        }
        .btn-excluir:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="perfil-container">
        <h2>Perfil de <?php echo htmlspecialchars($aluno['nome']); ?></h2>
        <img src="<?php echo htmlspecialchars($aluno['foto_perfil']); ?>" alt="Foto de <?php echo htmlspecialchars($aluno['nome']); ?>" class="perfil-foto-full">

        <div class="perfil-info">
            <p><strong>Nome Completo:</strong> <?php echo htmlspecialchars($aluno['nome']); ?></p>
            <p><strong>Gênero:</strong> <?php echo htmlspecialchars($aluno['genero']); ?></p>
            <p><strong>Data de Nascimento:</strong> <?php echo htmlspecialchars($aluno['nascimento']); ?></p>
            <p><strong>Documento:</strong> <?php echo htmlspecialchars($aluno['documento']); ?></p>
            <p><strong>Nome do Responsável:</strong> <?php echo htmlspecialchars($aluno['responsavel']); ?></p>
            <p><strong>Telefone:</strong> <?php echo htmlspecialchars($aluno['telefone']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($aluno['email']); ?></p>
            <p><strong>Endereço:</strong> <?php echo htmlspecialchars($aluno['endereco']); ?>, <?php echo htmlspecialchars($aluno['bairro']); ?></p>
            <p><strong>Cidade:</strong> <?php echo htmlspecialchars($aluno['cidade']); ?></p>
            <p><strong>Estado:</strong> <?php echo htmlspecialchars($aluno['estado']); ?></p>
            <p><strong>Informações Adicionais:</strong> <?php echo htmlspecialchars($aluno['informacoes']); ?></p>
            <p><strong>Observações Médicas:</strong> <?php echo htmlspecialchars($aluno['observacoes']); ?></p>
        </div>

        <!-- Formulário de relatório -->
        <div class="relatorio-form">
            <h3>Novo Relatório Semanal</h3>
            <form method="post">
                <label for="data_relatorio">Data:</label>
                <input type="date" name="data_relatorio" required>
                
                <label for="texto_relatorio">Relatório:</label>
                <textarea name="texto_relatorio" rows="4" required></textarea>
                
                <button type="submit" name="salvar_relatorio">Salvar Relatório</button>
            </form>
        </div>

        <!-- Lista de relatórios anteriores -->
        <div class="relatorios-lista">
            <h3>Relatórios Anteriores</h3>
            <?php if ($relatorios->num_rows > 0): ?>
                <?php while($r = $relatorios->fetch_assoc()): ?>
                    <div class="relatorio-item">
                        <small>📅 <?php echo htmlspecialchars($r['data']); ?></small>
                        <p><?php echo nl2br(htmlspecialchars($r['texto'])); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Nenhum relatório registrado ainda.</p>
            <?php endif; ?>
        </div>

        <!-- Botões de ação -->
        <div class="botoes-acoes">
            <a href="alunos.php" class="btn-voltar">⬅ Voltar</a>
            <button class="btn-excluir" onclick="confirmarExclusao(<?php echo $aluno['id']; ?>)">🗑 Excluir Cadastro</button>
        </div>
    </div>
</main>

<script>
function confirmarExclusao(id) {
    if (confirm("Tem certeza que deseja excluir este aluno? Essa ação não poderá ser desfeita.")) {
        window.location.href = "excluir_aluno.php?id=" + id;
    }
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
<?php
$conn->close();
?>
