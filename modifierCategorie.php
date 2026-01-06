<?php
require_once __DIR__ . '/config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stm = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stm->execute([$id]);
    $categorie = $stm->fetch();
    if (!$categorie) { header("Location: admin_categories.php"); exit; }
} else {
    header("Location: admin_categories.php"); exit;
}

if (isset($_POST['btnModifier'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $id = $_POST['id'];

    try {
        $sql = "UPDATE categories SET name = ?, description = ? WHERE id = ?";
        $stm = $pdo->prepare($sql);
        $stm->execute([$name, $description, $id]);
        header("Location: admin_categories.php");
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
    <title>Modifier Catégorie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier une catégorie</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $categorie['id']; ?>">
        
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($categorie['name']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"><?php echo htmlspecialchars($categorie['description']); ?></textarea>
        </div>

        <button type="submit" name="btnModifier" class="btn btn-primary">Modifier</button>
        <a href="admin_categories.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>
