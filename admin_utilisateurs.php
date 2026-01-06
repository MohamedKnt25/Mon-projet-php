<?php
require_once __DIR__ . '/config/database.php';
if (!$pdo) { echo "Erreur connexion"; exit; }

try {
    $stm = $pdo->query("SELECT * FROM utilisateurs ORDER BY created_at DESC");
    $utilisateurs = $stm->fetchAll();
} catch (Throwable $t) {
    echo "Erreur : " . $t->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Liste des utilisateurs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { padding: 20px; }
      .top { margin-bottom: 20px; }
      .btn { margin-right: 5px; }
  </style>
</head>
<body>
  <h2>Liste des utilisateurs</h2>
  <div class="top">
    <a class="btn btn-primary" href="ajouterUtilisateur.php">Ajouter</a>
    <a class="btn btn-secondary" href="index.php">Accueil</a>
  </div>

  <table class="table table-bordered table-striped">
    <tr>
      <th>ID</th>
      <th>Pseudo</th>
      <th>Email</th>
      <th>Rôle</th>
      <th>Date création</th>
      <th>Action</th>
    </tr>

   <?php if (count($utilisateurs) === 0) { ?>
        <tr>
          <td colspan="6" class="text-center">Aucun utilisateur trouvé</td>
        </tr>
    <?php } else {
      foreach ($utilisateurs as $u) { ?>
        <tr>
          <td><?php echo htmlspecialchars($u['id']); ?></td>
          <td><?php echo htmlspecialchars($u['username']); ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td>
              <span class="badge bg-<?php echo $u['role'] == 'admin' ? 'danger' : 'info'; ?>">
                  <?php echo htmlspecialchars($u['role']); ?>
              </span>
          </td>
          <td><?php echo htmlspecialchars($u['created_at']); ?></td>
          <td>
            <a class="btn btn-warning btn-sm" href="modifierUtilisateur.php?id=<?php echo $u['id']; ?>">Modifier</a>
            <a class="btn btn-danger btn-sm" href="traitement.php?action=supprimerUtilisateur&id=<?php echo $u['id']; ?>"
               onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</a>
          </td>
        </tr>
    <?php } } ?>
  </table>
</body>
</html>
