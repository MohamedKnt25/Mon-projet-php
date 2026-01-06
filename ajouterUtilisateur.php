<?php
require_once __DIR__ . '/config/database.php';

if (isset($_POST['btnAjouter'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    try {
        // Vérifier si email existe
        $stm = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stm->execute([$email]);
        if ($stm->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO utilisateurs (username, email, password, role) VALUES (?, ?, ?, ?)";
            $stm = $pdo->prepare($sql);
            $stm->execute([$username, $email, $hashed_password, $role]);
            header("Location: admin_utilisateurs.php");
            exit;
        }
    } catch (Throwable $t) {
        $error = "Erreur : " . $t->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter un utilisateur</h2>
    
    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Pseudo</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rôle</label>
            <select name="role" class="form-select">
                <option value="user">Utilisateur</option>
                <option value="admin">Administrateur</option>
            </select>
        </div>

        <button type="submit" name="btnAjouter" class="btn btn-primary">Enregistrer</button>
        <a href="admin_utilisateurs.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>
