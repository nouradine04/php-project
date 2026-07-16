<?php require_once 'utils/header.php'; ?>
    <div class="container">
        <?php if (empty($articles)): ?>
            <div class="alert alert-warning" role="alert">
                Aucun article à afficher.
            </div>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <h2><a href="index.php?action=article&id=<?= $article->id ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($article->titre) ?></a></h2>
                        <p class="text-muted">
                            Date : <?= date('d/m/Y H:i', strtotime($article->dateCreation)) ?>
                        </p>
                        <hr>
                        <p>
                            <?= nl2br(htmlspecialchars(substr($article->contenu, 0, 300))) ?>...
                        </p>
                        <a href="index.php?action=article&id=<?= $article->id ?>" class="btn btn-primary btn-sm mt-2">Lire la suite</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
<?php require_once 'utils/footer.php'; ?>