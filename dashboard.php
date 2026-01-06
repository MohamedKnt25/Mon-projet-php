<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

try {
    $nbProduits = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
    $nbCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $nbUsers = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();

    $lastProducts = $pdo->query("SELECT name, created_at FROM produits ORDER BY created_at DESC LIMIT 5")->fetchAll();
    $lastUsers = $pdo->query("SELECT username, created_at FROM utilisateurs ORDER BY created_at DESC LIMIT 5")->fetchAll();
} catch (Throwable $e) {
    $nbProduits = $nbCategories = $nbUsers = "?";
    $lastProducts = $lastUsers = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">Admin Dashboard</a>
            <div class="d-flex">
                <span class="navbar-text me-3">Admin: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4">Tableau de Bord</h1>
        
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3 h-100">
                    <div class="card-header">Produits</div>
                    <div class="card-body">
                        <h2 class="card-title display-4"><?= $nbProduits ?></h2>
                        <a href="admin_produits.php" class="btn btn-light text-primary w-100">Gérer</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3 h-100">
                    <div class="card-header">Catégories</div>
                    <div class="card-body">
                        <h2 class="card-title display-4"><?= $nbCategories ?></h2>
                        <a href="admin_categories.php" class="btn btn-light text-success w-100">Gérer</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3 h-100">
                    <div class="card-header">Utilisateurs</div>
                    <div class="card-body">
                        <h2 class="card-title display-4"><?= $nbUsers ?></h2>
                        <a href="admin_utilisateurs.php" class="btn btn-light text-info w-100">Gérer</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">Actions Rapides</div>
                    <div class="card-body">
                        <a href="ajouterProduit.php" class="btn btn-outline-primary me-2">Ajouter produit</a>
                        <a href="ajouterCategorie.php" class="btn btn-outline-success me-2">Ajouter catégorie</a>
                        <a href="ajouterUtilisateur.php" class="btn btn-outline-info me-2">Ajouter utilisateur</a>
                        <a href="catalogue.php" class="btn btn-outline-dark" target="_blank">Voir site</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
