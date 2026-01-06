<?php
session_start();
require_once __DIR__ . '/config/database.php';

try {
    $sql = "SELECT p.*, c.name as category_name 
            FROM produits p 
            LEFT JOIN categories c ON p.categorie_id = c.id 
            ORDER BY p.created_at DESC";
    $produits = $pdo->query($sql)->fetchAll();
} catch (Throwable $e) {
    $produits = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.card-img-top { height: 200px; background: #eee; display: flex; align-items: center; justify-content: center; }</style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">GestionProduits</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Déconnexion</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Connexion</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4 text-center">Catalogue</h1>
        <div class="row">
            <?php if (empty($produits)): ?>
                <div class="col-12 text-center"><p>Aucun produit.</p></div>
            <?php else: ?>
                <?php foreach ($produits as $p): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-img-top"><span>Image</span></div>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($p['category_name'] ?? 'Non classé') ?></h6>
                                <p class="card-text"><?= htmlspecialchars($p['description']) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="h5 mb-0 text-primary"><?= number_format($p['prix'], 2) ?> €</span>
                                    <?php if ($p['quantite'] > 0): ?>
                                        <span class="badge bg-success">En stock</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Rupture</span>
                                    <?php endif; ?>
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
