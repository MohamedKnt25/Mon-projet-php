<?php
require_once __DIR__ . '/config/database.php';

if (isset($_POST['btnAjouter'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    try {
        $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        $stm = $pdo->prepare($sql);
        $stm->execute([$name, $description]);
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
    <title>Ajouter Catégorie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter une catégorie</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button type="submit" name="btnAjouter" class="btn btn-primary">Enregistrer</button>
        <a href="admin_categories.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>
