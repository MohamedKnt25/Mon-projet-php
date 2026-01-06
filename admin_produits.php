<?php
require_once __DIR__ . '/config/database.php';
if (!$pdo) { echo "Erreur connexion"; exit; }

try {
    $sql = "SELECT p.*, c.name as category_name 
            FROM produits p 
            LEFT JOIN categories c ON p.categorie_id = c.id 
            ORDER BY p.created_at DESC";
    $stm = $pdo->query($sql);
    $produits = $stm->fetchAll();
} catch (Throwable $t) {
    echo "Erreur : " . $t->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Liste des produits</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { padding: 20px; }
      .top { margin-bottom: 20px; }
      .btn { margin-right: 5px; }
  </style>
</head>
<body>
  <h2>Liste des produits</h2>
  <div class="top">
    <a class="btn btn-primary" href="ajouterProduit.php">Ajouter</a>
    <a class="btn btn-secondary" href="index.php">Accueil</a>
  </div>

  <table class="table table-bordered table-striped">
    <tr>
      <th>ID</th>
      <th>Nom</th>
      <th>Prix</th>
      <th>Stock</th>
      <th>Catégorie</th>
      <th>Action</th>
    </tr>

   <?php if (count($produits) === 0) { ?>
        <tr>
          <td colspan="6" class="text-center">Aucun produit trouvé</td>
        </tr>
    <?php } else {
      foreach ($produits as $p) { ?>
        <tr>
          <td><?php echo htmlspecialchars($p['id']); ?></td>
          <td><?php echo htmlspecialchars($p['name']); ?></td>
          <td><?php echo number_format($p['prix'], 2); ?> €</td>
          <td><?php echo htmlspecialchars($p['quantite']); ?></td>
          <td><?php echo htmlspecialchars($p['category_name'] ?? 'Non classé'); ?></td>
          <td>
            <a class="btn btn-warning btn-sm" href="modifierProduit.php?id=<?php echo $p['id']; ?>">Modifier</a>
            <a class="btn btn-danger btn-sm" href="traitement.php?action=supprimerProduit&id=<?php echo $p['id']; ?>"
               onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
          </td>
        </tr>
    <?php } } ?>
  </table>
</body>
</html>
