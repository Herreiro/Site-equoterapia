<?php
session_start();
// Verifica se o usuário está logado e se é um administrador
if (!isset($_SESSION["logado"]) || $_SESSION["tipo"] !== 'admin') {
    header("Location: login.php");
    exit;
}

$mensagem = "";
$upload_dir = "fotos_galeria/";

// Verifica se existe uma mensagem na sessão (de upload ou exclusão)
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']); // limpa para não repetir
}

// --- 1. Excluir foto ---
if (isset($_GET['excluir'])) {
    $nome_arquivo_a_excluir = basename($_GET['excluir']);
    $caminho_arquivo_a_excluir = $upload_dir . $nome_arquivo_a_excluir;

    if (file_exists($caminho_arquivo_a_excluir)) {
        if (unlink($caminho_arquivo_a_excluir)) {
            $_SESSION['mensagem'] = "Foto excluída com sucesso!";
        } else {
            $_SESSION['mensagem'] = "Erro ao excluir a foto. Verifique as permissões da pasta.";
        }
    } else {
        $_SESSION['mensagem'] = "Arquivo não encontrado.";
    }
    header("Location: galeria.php");
    exit;
}

// --- 2. Upload de foto ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $foto_info = getimagesize($_FILES["foto"]["tmp_name"]);
        if ($foto_info) {
            $tipos_permitidos = ["image/jpeg", "image/png", "image/gif"];
            if (in_array($foto_info["mime"], $tipos_permitidos)) {
                $nome_arquivo = uniqid() . "." . pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
                $caminho_arquivo = $upload_dir . $nome_arquivo;

                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $caminho_arquivo)) {
                    $_SESSION['mensagem'] = "A foto foi enviada com sucesso!";
                } else {
                    $_SESSION['mensagem'] = "Erro ao mover a foto. Verifique as permissões da pasta.";
                }
            } else {
                $_SESSION['mensagem'] = "Tipo de arquivo não permitido. Envie JPG, PNG ou GIF.";
            }
        } else {
            $_SESSION['mensagem'] = "O arquivo enviado não é uma imagem válida.";
        }
    } else {
        $_SESSION['mensagem'] = "Nenhum arquivo enviado ou erro no upload.";
    }
    header("Location: galeria.php");
    exit;
}

// --- 3. Buscar fotos para exibição ---
$fotos = glob($upload_dir . "*.{jpg,jpeg,png,gif,PNG,JPG}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Galeria</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .galeria-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .galeria-item {
            text-align: center;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .galeria-item img {
            width: 100%;
            height: auto;
            border-radius: 4px;
        }
        .btn-excluir {
            display: block;
            margin-top: 10px;
            padding: 8px 12px;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        .btn-excluir:hover {
            background-color: #c0392b;
        }
        .mensagem {
            margin: 15px 0;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>

<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main style="max-width: 900px; margin: 30px auto; padding: 20px;">
    <h2>Gerenciar Galeria</h2>
    <p>Adicione novas fotos ou gerencie as existentes.</p>

    <?php if (!empty($mensagem)): ?>
        <p class="mensagem"><?php echo $mensagem; ?></p>
    <?php endif; ?>

    <form action="galeria.php" method="post" enctype="multipart/form-data">
        <label for="foto">Selecione uma foto:</label><br>
        <input type="file" name="foto" id="foto" required><br><br>
        <button type="submit">Enviar Foto</button>
    </form>
    
    <hr>

    <h3>Fotos Adicionadas</h3>
    <div class="galeria-grid">
        <?php if (!empty($fotos)): ?>
            <?php foreach ($fotos as $foto): ?>
                <div class="galeria-item">
                    <!-- Corrigido: usar caminho acessível pelo navegador -->
                    <img src="fotos_galeria/<?php echo htmlspecialchars(basename($foto)); ?>" alt="Foto da galeria">
                    <a href="galeria.php?excluir=<?php echo urlencode(basename($foto)); ?>" class="btn-excluir" onclick="return confirm('Tem certeza que deseja excluir esta foto?');">Excluir</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma foto encontrada na galeria.</p>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
