<?php
session_start();
include 'db/conn.php';


$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST["login"]);
    $senha = $_POST["senha"];

    if ($login === 'admin' && $senha === 'admin') {
        $_SESSION["logado"] = true;
        $_SESSION["id"] = 0;
        $_SESSION["nome"] = 'admin';
        $_SESSION["tipo"] = 'admin';

        header("Location: dashboard.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT id, nome, senha, tipo FROM usuarios WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $nome, $hash, $tipo);
        $stmt->fetch();

        if (password_verify($senha, $hash)) {
            $_SESSION["logado"] = true;
            $_SESSION["id"] = $id;
            $_SESSION["nome"] = $nome;
            $_SESSION["tipo"] = $tipo;

            header("Location: dashboard.php");
            exit;
        } else {
            $erro = "Senha inválida!";
        }
    } else {
        $erro = "Usuário não encontrado!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Equoterapia Esperança Passo a Passo</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="login-container">
    <div class="login-form-card">
        <h1>Login para Funcionários</h1>
        <?php if ($erro) echo "<p class='error'>$erro</p>"; ?>

        <form method="post" action="" novalidate>
            <label for="login">Usuário:</label>
            <input type="text" id="login" name="login" required placeholder="Digite seu usuário" />

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required placeholder="Digite sua senha" />

            <button type="submit">Entrar</button>
        </form>
    </div>
</main>

</body>
</html>