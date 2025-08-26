<?php
session_start();
if (!isset($_SESSION["logado"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        main {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            border-radius: 12px;
            min-height: 70vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .painel-links {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            width: 100%;
            max-width: 600px;
        }
        .painel-links a {
            flex: 1 1 45%;
            max-width: 280px;
            text-align: center;
            background-color: #3498db;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .painel-links a:hover {
            background-color: #2980b9;
        }
        .painel-links a.sair {
            background-color: #e74c3c;
            flex: 1 1 100%;
            max-width: none;
        }
        .painel-links a.sair:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>


<main>
    <h2>Dashboard</h2>
    <p>Bem-vindo, <?php echo htmlspecialchars($_SESSION["nome"]); ?> (<?php echo $_SESSION["tipo"]; ?>)</p>

    <div class="painel-links">
        <?php if ($_SESSION["tipo"] == 'admin'): ?>
            <a href="novo_usuario.php">Cadastrar novo usuário</a>
        <?php endif; ?>
        <a href="novo_aluno.php">Cadastro de Alunos</a>
        <a href="galeria.php">Galeria</a>
        <a href="alunos.php">Alunos</a>
        <a href="destaques.php">Destaques</a>
        <a href="contato_envia.php">Contatos</a>
        <a href="logout.php" class="sair">Sair</a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>