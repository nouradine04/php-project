<?php
// v1/index.php
// Version avec séparation basique (logique et présentation séparées)

// 1. Connexion à la base de données
require_once __DIR__ . '/db.php';

// 2. Récupération des catégories pour le menu
$categories = [];
try {
    $stmt = $pdo->query("SELECT * FROM Categorie");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des catégories : " . $e->getMessage());
}

// 3. Récupération des articles (avec ou sans filtre de catégorie)
$articles = [];
$categorieId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : null;

try {
    if ($categorieId) {
        // On injecte directement la variable dans la requête (sécurisé ici car on a utilisé (int) pour forcer un nombre)
        $requete = "SELECT a.*, c.libelle as categorie_nom FROM Article a JOIN Categorie c ON a.categorie = c.id WHERE a.categorie = $categorieId ORDER BY a.dateCreation DESC";
        $stmt = $pdo->query($requete);
    } else {
        $requete = "SELECT a.*, c.libelle as categorie_nom FROM Article a JOIN Categorie c ON a.categorie = c.id ORDER BY a.dateCreation DESC";
        $stmt = $pdo->query($requete);
    }
    $articles = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur lors de la récupération des articles : " . $e->getMessage());
}
// 4. Inclusion de la vue
require_once __DIR__ . '/view.php';
