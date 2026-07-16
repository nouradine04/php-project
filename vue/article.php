<?php require_once 'utils/header.php'; ?>
    <div class="container">
        <?php if (!empty($article)): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h2><?= htmlspecialchars($article->titre) ?></h2>
                    <p class="text-muted">
                        Publié le <?= date('d/m/Y H:i', strtotime($article->dateCreation)) ?>
                    </p>
                    <hr>
                    <p>
                        <?= nl2br(htmlspecialchars($article->contenu)) ?>
                    </p>
                    <a href="index.php" class="btn btn-secondary mt-3">Retour à l'accueil</a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger" role="alert">
                L'article demandé n'existe pas.
            </div>
        <?php endif; ?>
    </div>
<?php require_once 'utils/footer.php'; ?>