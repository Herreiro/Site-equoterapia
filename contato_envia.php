<?php
// Define o nome do arquivo onde os contatos serão salvos
$arquivo_contatos = 'contatos.txt';

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST["nome"]);
    $telefone = htmlspecialchars($_POST["telefone"]);
    $email = htmlspecialchars($_POST["email"]);
    $mensagem = htmlspecialchars($_POST["mensagem"]);

    // Formata a mensagem para salvar
    $nova_mensagem = "=====================================\n" .
                     "Data: " . date("d/m/Y H:i:s") . "\n" .
                     "Nome: $nome\n" .
                     "Telefone: $telefone\n" .
                     "E-mail: $email\n" .
                     "Mensagem:\n$mensagem\n" .
                     "=====================================\n\n";

    // Adiciona a nova mensagem ao topo do arquivo
    $conteudo_atual = file_exists($arquivo_contatos) ? file_get_contents($arquivo_contatos) : '';
    file_put_contents($arquivo_contatos, $nova_mensagem . $conteudo_atual);
}

// Lógica de exclusão
if (isset($_GET['excluir'])) {
    $indice_para_excluir = intval($_GET['excluir']);
    $mensagens = explode("=====================================\n\n", file_get_contents($arquivo_contatos));
    
    // Remove a mensagem do array
    unset($mensagens[$indice_para_excluir]);
    
    // Reconstrói o arquivo sem a mensagem excluída
    file_put_contents($arquivo_contatos, implode("=====================================\n\n", $mensagens));
    header("Location: contato_envia.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagens Recebidas</title>
   
    <link rel="stylesheet" href="css/contato-envia.css">
</head>
<body>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="page-container">
    <h1>Mensagens Recebidas</h1>
    <a href="dashboard.php" class="btn">Voltar</a>

    <section class="mensagens-container">
        <?php
        if (file_exists($arquivo_contatos)) {
            $conteudo = file_get_contents($arquivo_contatos);
            $mensagens_array = explode("=====================================\n\n", $conteudo);

            if (!empty($conteudo) && count($mensagens_array) > 1) {
                // Remove o último item vazio que o explode cria
                array_pop($mensagens_array);

                foreach ($mensagens_array as $indice => $mensagem) {
                    // Ignora mensagens vazias
                    if (trim($mensagem) === '') continue;

                    echo "<div class='mensagem-card'>";
                    echo "<pre>" . htmlspecialchars($mensagem) . "</pre>";
                    echo "<a href='?excluir=$indice' class='btn-excluir'>Excluir</a>";
                    echo "</div>";
                }
            } else {
                echo "<p class='no-messages'>Nenhuma mensagem recebida ainda.</p>";
            }
        } else {
            echo "<p class='no-messages'>Nenhum arquivo de mensagens encontrado.</p>";
        }
        ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>