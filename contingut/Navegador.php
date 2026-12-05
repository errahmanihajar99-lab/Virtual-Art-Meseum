<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: Login.php');
    exit;
}

require_once __DIR__ . '/../PDO/connexio.php';

$parPage = 2;
$totalOeuvres = (int) $connexio->query('SELECT COUNT(*) FROM `oeuvre`')->fetchColumn();
$totalPages = max(1, (int) ceil($totalOeuvres / $parPage));

$pageDemandee = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]) ?: 1;

$page = min($pageDemandee, $totalPages);
$offset = ($page - 1) * $parPage;

$requete = $connexio->prepare(
    'SELECT titre, image_path
     FROM `oeuvre`
     ORDER BY id
     LIMIT :limite OFFSET :offset'
);
$requete->bindValue(':limite', $parPage, PDO::PARAM_INT);
$requete->bindValue(':offset', $offset, PDO::PARAM_INT);
$requete->execute();

$oeuvres = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Virtual Art Museum is a website that allows you to explore and discover art from around the world.">

    <title>Explore | Virtual Art Museum</title>
    
    <link rel="icon" type="image/png" href="../image/favicon/favicon.webp">


    <link rel="stylesheet" href="../style/general.css">
    <link rel="stylesheet" href="../style/Navegador.css">
</head>

<body>
    <!-- Enlace de accesibilidad para saltar al contenido principal -->
    <a class="skip-link" href="#main">Skip to content</a>

    <!-- Encabezado con el nombre del museo y la navegación principal -->
    <header class="header">
        <a class="brand" href="./Home.html">Virtual Art <span>Museum.</span></a>
        <nav class="navigation" aria-label="Main navigation">
            <a href="./Home.html">Home</a>
            <a class="active" href="#collection">Explore</a>
        </nav>
    </header>

    <main id="main">

        <!-- Sección de presentación con una ilustración y un enlace a la colección -->
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-text">
                <h1 id="hero-title">Find your next<br><span>inspiration.</span></h1>
                <a class="button" href="#collection">Explore the collection <span aria-hidden="true">↗</span></a>
            </div>
            <div class="hero-art">
                <span class="colour-block" aria-hidden="true"></span>
                <img src="../image/arrPlan/Iglesia.webp" alt="Watercolour illustration of a stone church" width="600" height="600">
            </div>
        </section>

        <!-- Galería de obras. Más adelante, las tarjetas se generarán con un bucle en PHP. -->
        <section class="collection" id="collection" aria-labelledby="collection-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">The collection</p>
                    <h2 id="collection-title">A few things to find your inspiration.</h2>
                </div>
            </div>

            <!-- Cada tarjeta muestra una obra, su categoría y su título, y enlaza a la imagen. -->
            <div class="gallery">
                <?php if (!$oeuvres): ?>
                    <p>No artworks yet.</p>
                <?php endif; ?>
                
                <?php foreach ($oeuvres as $oeuvre): ?>
                    <?php
                        $titre = htmlspecialchars($oeuvre['titre'], ENT_QUOTES, 'UTF-8');
                        $image = htmlspecialchars('../' . $oeuvre['image_path'], ENT_QUOTES, 'UTF-8');
                    ?>

                    <article>
                        <a class="art-card" href="<?= $image ?>">
                            <div class="art-image">
                                <img src="<?= $image ?>" alt="<?= $titre ?>" loading="lazy">
                            </div>
                            <div class="art-caption">
                                <h3><?= $titre ?></h3>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav aria-label="Gallery pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>#collection">Previous</a>
                    <?php endif; ?>
                    
                    <span>Page <?= $page ?> / <?= $totalPages ?></span>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>#collection">Next</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </section>
    </main>

    <footer class="footer">
        <a class="brand" href="./Home.html">Virtual Art Museum.</a>
        <p>Where art comes to life.</p><a href="#main">Back to top ↑</a>
    </footer>
</body>
</html>