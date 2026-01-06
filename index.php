<?php
session_start();
require_once __DIR__ . '/config/database.php';

$produits = [];
try {
    if ($pdo) {
        $produits = $pdo->query("SELECT * FROM produits ORDER BY created_at DESC LIMIT 3")->fetchAll();
    }
} catch (Throwable $e) {}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.hero { background: #f8f9fa; padding: 4rem 2rem; text-align: center; } .card-img-top { height: 150px; background: #eee; display: flex; align-items: center; justify-content: center; }</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">GestionProduits</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="catalogue.php">Catalogue</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><span class="nav-link text-white">Bonjour, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span></li>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link btn btn-danger btn-sm text-white ms-2" href="logout.php">Déconnexion</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Connexion</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero">
        <h1 class="display-4 fw-bold">Bienvenue</h1>
        <p class="lead text-muted">Découvrez nos produits.</p>
        <div class="mt-4">
            <a href="catalogue.php" class="btn btn-primary btn-lg">Voir le catalogue</a>
        </div>
    </div>

    <div class="container mt-5 mb-5">
        <h2 class="text-center mb-4">Nouveautés</h2>
        <div class="row">
            <?php if (empty($produits)): ?>
                <div class="col-12 text-center text-muted"><p>Aucun produit.</p></div>
            <?php else: ?>
                <?php foreach ($produits as $p): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-img-top"><span>Produit</span></div>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary mb-0"><?= number_format($p['prix'], 2) ?> €</span>
                                    <a href="catalogue.php" class="btn btn-sm btn-outline-primary">Voir</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
