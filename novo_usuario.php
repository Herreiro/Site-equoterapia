<?php
include 'includes/head.php'; 
include 'includes/header.php';
include 'db/conn.php'; // sua conexão com o banco

// --- Cadastro de usuário ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $login = $_POST['login'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // senha segura
    $tipo = $_POST['tipo'];

    // Verifica se o login já existe
    $verifica = $conn->prepare("SELECT id FROM usuarios WHERE login = ?");
    $verifica->bind_param("s", $login);
    $verifica->execute();
    $verifica->store_result();

    if ($verifica->num_rows > 0) {
        echo "<p class='msg-erro'>Erro: Login já cadastrado!</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, login, senha, tipo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $login, $senha, $tipo);

        if ($stmt->execute()) {
            echo "<p class='msg-sucesso'>Usuário cadastrado com sucesso!</p>";
        } else {
            echo "<p class='msg-erro'>Erro: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
    $verifica->close();
}

// --- Exclusão de usuário ---
if (isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: novo_usuario.php"); // atualiza a página
    exit;
}

// --- Buscar usuários ---
$result = $conn->query("SELECT id, nome, login, tipo FROM usuarios ORDER BY id DESC");
if (!$result) {
    echo "<p class='msg-erro'>Erro na consulta: " . $conn->error . "</p>";
}
?>

<!-- IMPORTANTE: novo-usuario.css DEPOIS do head.php para sobrescrever -->
<link rel="stylesheet" href="css/novo-usuario.css?v=1">

<main>
    <h1>Cadastro de Usuário</h1>

    <form method="post" class="form-simples">
        <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" required>
        </div>

        <div class="form-group">
            <label>Login:</label>
            <input type="text" name="login" required>
        </div>

        <div class="form-group">
            <label>Senha:</label>
            <input type="password" name="senha" required>
        </div>

        <div class="form-group">
            <label>Tipo:</label>
            <select name="tipo" required>
                <option value="funcionario">Funcionário</option>
                <option value="admin">Administrador</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" name="cadastrar">Cadastrar</button>
            <button type="button" onclick="window.history.back()">Voltar</button>
        </div>
    </form>

    <hr>

    <h2>Usuários Cadastrados</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Login</th>
            <th>Tipo</th>
            <th>Ações</th>
        </tr>
        <?php if ($result && $result->num_rows > 0) { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= htmlspecialchars($row['login']) ?></td>
                    <td><?= $row['tipo'] ?></td>
                    <td>
                        <a href="novo_usuario.php?excluir=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">Excluir</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5">Nenhum usuário cadastrado ou erro na consulta.</td>
            </tr>
        <?php } ?>
    </table>
</main>

<?php include 'includes/footer.php'; ?>
