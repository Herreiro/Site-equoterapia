<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="css/index.css">
<main>
    <section class="banner">
        <img src="assets/img/frente.PNG" alt="Foto da Equoterapia adaptada ao banner" style="width: 100%; height: auto; object-fit: cover;">
    </section>

    <section class="sobre">
        <h2>Bem-vindo à Equoterapia Esperança Passo a Passo</h2>
        <p>Somos uma entidade beneficente dedicada ao tratamento terapêutico com cavalos, ajudando crianças e adultos com necessidades especiais a se desenvolverem física, emocional e cognitivamente.</p>
    </section>

    <section class="video">
        <h3>Conheça nosso trabalho</h3>
        <video controls autoplay muted>
            <source src="assets/videos/apresentacao.mp4" type="video/mp4" />
            Seu navegador não suporta vídeos.
        </video>
    </section>

    <section class="destaques" style="max-width: 900px; margin: 40px auto; padding: 20px;">
        <h2>Destaques</h2>
        <div class="gallery" style="display: flex; flex-wrap: wrap; gap: 15px; justify-content: center;">
            <?php
            // Altera o diretório para 'destaques'
            $uploadDir = __DIR__ . '/destaques/';
            $webDir = 'destaques/';
            
            if (is_dir($uploadDir)) {
                $images = array_diff(scandir($uploadDir), array('.', '..'));
                foreach ($images as $image) {
                    $imagePath = $webDir . $image;
                    // Verifica se é um arquivo antes de exibir
                    if (is_file($uploadDir . $image)) {
                         echo '<img src="' . htmlspecialchars($imagePath) . '" alt="Destaque" style="max-width: 280px; width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">';
                    }
                }
            }
            ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>