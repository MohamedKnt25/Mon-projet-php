<?php
require_once __DIR__ . '/config/database.php';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if (isset($_POST['btnAjouter'])) {
    $name = $_POST['name'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie_id = $_POST['categorie_id'];

    try {
        $sql = "INSERT INTO produits (name, prix, quantite, categorie_id)
        VALUES (?, ?, ?, ?)";
        $stm = $pdo->prepare($sql);
        $stm->execute([$name, $prix, $quantite, $categorie_id]);

        header("Location: admin_produits.php");
        exit;
    } catch (Throwable $t) {
        echo "Erreur : " . $t->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter un produit</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Prix</label>
                <input type="number" step="0.01" name="prix" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Quantité</label>
                <input type="number" name="quantite" class="form-control" value="0">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Catégorie</label>
            <select name="categorie_id" class="form-select">
                <option value="">-- Choisir --</option>
                <?php foreach ($categories as $c) { ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" name="btnAjouter" class="btn btn-primary">Enregistrer</button>
        <a href="admin_produits.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>
