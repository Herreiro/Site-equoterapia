<?php
$mensagem_sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST["nome"]);
    $telefone = htmlspecialchars($_POST["telefone"]);
    $email = htmlspecialchars($_POST["email"]);
    $mensagem = htmlspecialchars($_POST["mensagem"]);

    // Formata a mensagem para salvar em um arquivo de texto
    $conteudo = "=====================================\n";
    $conteudo .= "Data: " . date("d/m/Y H:i:s") . "\n";
    $conteudo .= "Nome: $nome\n";
    $conteudo .= "Telefone: $telefone\n";
    $conteudo .= "E-mail: $email\n";
    $conteudo .= "Mensagem:\n$mensagem\n";
    $conteudo .= "=====================================\n\n";

    // Adiciona a nova mensagem ao topo do arquivo contatos.txt
    file_put_contents('contatos.txt', $conteudo, FILE_APPEND);

    // Define a mensagem de sucesso para exibição
    $mensagem_sucesso = "Sua mensagem foi enviada com sucesso!";
}
?>

<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/contato.css">

<main class="page-container">
    <h1>Contato</h1>
    
    <?php if ($mensagem_sucesso): ?>
        <p class="sucesso"><?php echo $mensagem_sucesso; ?></p>
    <?php endif; ?>

    <form method="post" action="" novalidate>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required placeholder="Seu nome completo" />

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone" required placeholder="(99) 99999-9999" />

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required placeholder="seuemail@exemplo.com" />

        <label for="mensagem">Mensagem:</label>
        <textarea id="mensagem" name="mensagem" rows="6" required placeholder="Escreva sua mensagem aqui..."></textarea>

        <button type="submit">Enviar</button>
    </form>

    <h2>Nosso Endereço</h2>
    <div style="width:100%; height:400px; margin-top:20px; border-radius:10px; overflow:hidden;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4347.981832583415!2d-51.64888372392317!3d-23.262091450667196!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ecb5b1f57c0b35%3A0xc8d71a4962d2bb67!2sSociedade%20Rural%20De%20Astorga-PR!5e1!3m2!1spt-BR!2sbr!4v1756188387943!5m2!1spt-BR!2sbr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</main>

<?php include 'includes/footer.php'; ?>