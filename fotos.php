<?php
$diretorio = "fotos_galeria/";
$fotos = glob($diretorio . "*.{jpg,jpeg,png,gif,PNG,JPG}", GLOB_BRACE);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Galeria de Fotos</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/fotos.css">
</head>
<body>

<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main>
    <h2>Nossa Galeria de Fotos</h2>
    <div class="galeria">
        <?php if (!empty($fotos)): ?>
            <?php foreach ($fotos as $foto): ?>
                <img src="<?php echo htmlspecialchars($foto); ?>" alt="Foto da galeria">
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma foto encontrada na galeria.</p>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>