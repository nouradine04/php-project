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
    <!-- Navbar Bootstrap classique -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 py-3 border-bottom">
        <div class="container">
            <a class="navbar-brand fs-3" href="index.php">Actualités MGLSI</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav fs-5">
                    <li class="nav-item">
                        <a class="nav-link <?= (!isset($_GET['action']) || (isset($_GET['action']) && $_GET['action'] == 'accueil')) ? 'active' : '' ?>" href="index.php">Toutes</a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= (isset($_GET['action']) && $_GET['action'] == 'categorie' && isset($_GET['id']) && $_GET['id'] == $cat->id) ? 'active' : '' ?>" href="index.php?action=categorie&id=<?= $cat->id ?>">
                                <?= htmlspecialchars($cat->libelle) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>
