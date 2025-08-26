<?php
session_start();
if (!isset($_SESSION["logado"]) || $_SESSION["tipo"] != "admin") {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cadastro de Aluno - Equoterapia Esperança Passo a Passo</title>

    <?php include 'includes/head.php'; ?>

    <link rel="stylesheet" href="css/novo-aluno.css?v=1">
    
</head>
<body>
<?php include 'includes/header.php'; ?>

<main>
    <h2>Cadastro de Aluno</h2>

    <form action="processa_aluno.php" method="post" enctype="multipart/form-data" class="cadastro-form">
        <fieldset>
            <legend>Dados Pessoais</legend>

            <div class="form-item">
                <label for="foto">Foto do Aluno:</label>
                <input type="file" name="foto" id="foto" accept="image/*" required>
            </div>

            <div class="form-item">
                <label for="nome">Nome Completo:</label>
                <input type="text" name="nome" id="nome" required>
            </div>
            
            <div class="form-item">
                <label for="genero">Gênero:</label>
                <select name="genero" id="genero" required>
                    <option value="">Selecione</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Feminino">Feminino</option>
                    <option value="Outro">Outro</option>
                </select>
            </div>

            <div class="form-item">
                <label for="nascimento">Data de Nascimento:</label>
                <input type="date" name="nascimento" id="nascimento" required>
            </div>

            <div class="form-item">
                <label for="documento">RG ou Documento:</label>
                <input type="text" name="documento" id="documento" required>
            </div>

            <div class="form-item">
                <label for="responsavel">Nome do Responsável:</label>
                <input type="text" name="responsavel" id="responsavel">
            </div>
        </fieldset>

        <fieldset>
            <legend>Contato</legend>

            <div class="form-item">
                <label for="telefone">Telefone:</label>
                <input type="tel" name="telefone" id="telefone" required>
            </div>

            <div class="form-item">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>
        </fieldset>

        <fieldset>
            <legend>Endereço</legend>

            <div class="form-item">
                <label for="endereco">Endereço (Rua, Número, Complemento):</label>
                <input type="text" name="endereco" id="endereco" required>
            </div>

            <div class="form-item">
                <label for="bairro">Bairro:</label>
                <input type="text" name="bairro" id="bairro" required>
            </div>

            <div class="form-item">
                <label for="cidade">Cidade:</label>
                <input type="text" name="cidade" id="cidade" required>
            </div>

            <div class="form-item">
                <label for="estado">Estado:</label>
                <input type="text" name="estado" id="estado" required>
            </div>
        </fieldset>

        <fieldset>
            <legend>Informações Complementares</legend>

            <div class="form-item">
                <label for="informacoes">Informações Adicionais:</label>
                <textarea name="informacoes" id="informacoes" rows="4"></textarea>
            </div>

            <div class="form-item">
                <label for="observacoes">Observações Médicas / Restrições:</label>
                <textarea name="observacoes" id="observacoes" rows="4"></textarea>
            </div>
        </fieldset>

        <button type="submit">Cadastrar Aluno</button>
        <a href="dashboard.php" class="voltar">Voltar ao Dashboard</a>
    </form>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>