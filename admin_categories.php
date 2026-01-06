<?php
require_once __DIR__ . '/config/database.php';
if (!$pdo) { echo "Erreur connexion"; exit; }

try {
    // On garde nos tables 'categories' mais avec le style demandé
    $stm = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
    $categories = $stm->fetchAll();
} catch (Throwable $t) {
    echo "Erreur : " . $t->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Liste des catégories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { padding: 20px; }
      .top { margin-bottom: 20px; }
      .btn { margin-right: 5px; }
  </style>
</head>
<body>
  <h2>Liste des catégories</h2>
  <div class="top">
    <a class="btn btn-primary" href="ajouterCategorie.php">Ajouter</a>
    <a class="btn btn-secondary" href="index.php">Accueil</a>
  </div>

  <table class="table table-bordered table-striped">
    <tr>
      <th>ID</th>
      <th>Nom</th>
      <th>Description</th>
      <th>Date création</th>
      <th>Action</th>
    </tr>

   <?php if (count($categories) === 0) { ?>
        <tr>
          <td colspan="5" class="text-center">Aucune catégorie trouvée</td>
        </tr>
    <?php } else {
      foreach ($categories as $c) { ?>
        <tr>
          <td><?php echo htmlspecialchars($c['id']); ?></td>
          <td><?php echo htmlspecialchars($c['name']); ?></td>
          <td><?php echo htmlspecialchars($c['description']); ?></td>
          <td><?php echo htmlspecialchars($c['created_at']); ?></td>
          <td>
            <a class="btn btn-warning btn-sm" href="modifierCategorie.php?id=<?php echo $c['id']; ?>">Modifier</a>
            <a class="btn btn-danger btn-sm" href="traitement.php?action=supprimerCategorie&id=<?php echo $c['id']; ?>"
               onclick="return confirm('Supprimer cette catégorie ?');">Supprimer</a>
          </td>
        </tr>
    <?php } } ?>
  </table>
</body>
</html>
