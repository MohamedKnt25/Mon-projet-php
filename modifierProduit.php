<?php
require_once __DIR__ . '/config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stm = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stm->execute([$id]);
    $produit = $stm->fetch();
    if (!$produit) { header("Location: admin_produits.php"); exit; }
} else {
    header("Location: admin_produits.php"); exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if (isset($_POST['btnModifier'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie_id = $_POST['categorie_id'];
    $id = $_POST['id'];

    try {
        $sql = "UPDATE produits SET name = ?, description = ?, prix = ?, quantite = ?, categorie_id = ? WHERE id = ?";
        $stm = $pdo->prepare($sql);
        $stm->execute([$name, $description, $prix, $quantite, $categorie_id, $id]);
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
    <title>Modifier Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier un produit</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $produit['id'] ?>">
        
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($produit['name']) ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($produit['description']) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Prix</label>
                <input type="number" step="0.01" name="prix" class="form-control" value="<?= htmlspecialchars($produit['prix']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Quantité</label>
                <input type="number" name="quantite" class="form-control" value="<?= htmlspecialchars($produit['quantite']) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Catégorie</label>
            <select name="categorie_id" class="form-select">
                <option value="">-- Choisir --</option>
                <?php foreach ($categories as $c) { ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $produit['categorie_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" name="btnModifier" class="btn btn-primary">Modifier</button>
        <a href="admin_produits.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>
