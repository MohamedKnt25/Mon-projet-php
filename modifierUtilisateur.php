<?php
require_once __DIR__ . '/config/database.php';

if (!isset($_GET['id'])) { header("Location: admin_utilisateurs.php"); exit; }
$id = $_GET['id'];

$stm = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stm->execute([$id]);
$user = $stm->fetch();

if (!$user) { echo "Utilisateur introuvable"; exit; }

if (isset($_POST['btnModifier'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password']; // Optionnel

    try {
        if (!empty($password)) {
            // Si mot de passe fourni, on le met à jour
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE utilisateurs SET username = ?, email = ?, role = ?, password = ? WHERE id = ?";
            $stm = $pdo->prepare($sql);
            $stm->execute([$username, $email, $role, $hashed_password, $id]);
        } else {
            // Sinon on garde l'ancien
            $sql = "UPDATE utilisateurs SET username = ?, email = ?, role = ? WHERE id = ?";
            $stm = $pdo->prepare($sql);
            $stm->execute([$username, $email, $role, $id]);
        }
        header("Location: admin_utilisateurs.php");
        exit;
    } catch (Throwable $t) {
        $error = "Erreur : " . $t->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier un utilisateur</h2>

    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        
        <div class="mb-3">
            <label class="form-label">Pseudo</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe (laisser vide pour ne pas changer)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Rôle</label>
            <select name="role" class="form-select">
                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>Utilisateur</option>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Administrateur</option>
            </select>
        </div>

        <button type="submit" name="btnModifier" class="btn btn-primary">Modifier</button>
        <a href="admin_utilisateurs.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>
