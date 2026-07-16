<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualités MGLSI</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar très simple et plus grande (py-3 augmente la hauteur, fs-3 augmente le texte) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 py-3 border-bottom">
        <div class="container">
            <a class="navbar-brand fs-3" href="index.php">Actualités MGLSI</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav fs-5">
                    <li class="nav-item">
                        <a class="nav-link <?= !$categorieId ? 'active' : '' ?>" href="index.php">Toutes</a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($categorieId === (int)$cat['id']) ? 'active' : '' ?>" href="index.php?categorie=<?= $cat['id'] ?>">
                                <?= htmlspecialchars($cat['libelle']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container">
        <?php if (empty($articles)): ?>
            <div class="alert alert-warning" role="alert">
                Aucun article à afficher.
            </div>
        <?php else: ?>
            <!-- Liste d'articles empilés, structure très basique sans grille complexe -->
            <?php foreach ($articles as $article): ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <h2><?= htmlspecialchars($article['titre']) ?></h2>
                        <p class="text-muted">
                            Catégorie : <?= htmlspecialchars($article['categorie_nom']) ?> <br>
                            Date : <?= date('d/m/Y H:i', strtotime($article['dateCreation'])) ?>
                        </p>
                        <hr>
                        <p>
                            <?= nl2br(htmlspecialchars($article['contenu'])) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
