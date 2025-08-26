<?php
session_start();
if (!isset($_SESSION["logado"])) {
    header("Location: login.php");
    exit;
}

// Altera a pasta de upload para uma subpasta "destaques"
$uploadDir = __DIR__ . '/destaques/'; // CORRIGIDO
$maxFileSize = 5 * 1024 * 1024; // 5MB
$allowedTypes = ['image/jpeg', 'image/png'];
$message = "";

// Excluir imagem
if (isset($_GET['delete'])) {
    $fileToDelete = basename($_GET['delete']);
    $filepath = $uploadDir . $fileToDelete;

    if (file_exists($filepath) && is_file($filepath)) {
        unlink($filepath);
        $message = "Imagem excluída com sucesso!";
    } else {
        $message = "Erro: O item não é um arquivo ou não foi encontrado.";
    }
}

// Upload de imagem
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        if ($file['size'] > $maxFileSize) {
            $message = "Arquivo muito grande. Máximo permitido: 5MB.";
        } elseif (!in_array($file['type'], $allowedTypes)) {
            $message = "Formato inválido. Apenas JPG e PNG são permitidos.";
        } else {
            // Cria a pasta de upload se ela não existir
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('img_', true) . '.' . $ext;
            $filepath = $uploadDir . $filename;

            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $message = "Upload realizado com sucesso!";
            } else {
                $message = "Erro ao mover o arquivo enviado.";
            }
        }
    } else {
        $message = "Erro no upload do arquivo.";
    }
}

// Listar imagens
$imagens = [];
if (is_dir($uploadDir)) {
    $files = scandir($uploadDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            // Verifica se é um arquivo antes de adicionar à lista
            if (is_file($uploadDir . $file)) {
                $imagens[] = $file;
            }
        }
    }
}
?>

<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="css/destaque.css">

<main class="destaques-container">
    <h2>Destaques - Upload de Imagens</h2>
    <a href="dashboard.php" class="back-btn">← Voltar para o Dashboard</a>
    
    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" novalidate class="upload-form">
        <label for="image">Selecione uma imagem (JPG/PNG, até 5MB):</label>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png" required>
        <button type="submit">Enviar</button>
    </form>

    <h3>Imagens em Destaque</h3>
    <?php if (!empty($imagens)): ?>
        <div class="gallery-grid">
            <?php foreach ($imagens as $img): ?>
                <div class="image-card">
                    <img src="destaques/<?php echo htmlspecialchars($img); ?>" alt="Destaque">
                    <a href="?delete=<?php echo urlencode($img); ?>" 
                       onclick="return confirm('Tem certeza que deseja excluir esta imagem?');" 
                       class="delete-btn">
                        🗑 Excluir
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="no-images">Nenhuma imagem em destaque ainda.</p>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>