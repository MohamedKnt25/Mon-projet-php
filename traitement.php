<?php
require_once __DIR__ . '/config/database.php';

if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // SUPPRESSION CATEGORIE
    if ($action == 'supprimerCategorie' && isset($_GET['id'])) {
        $id = $_GET['id'];
        try {
            $stm = $pdo->prepare("SELECT COUNT(*) FROM produits WHERE categorie_id = ?");
            $stm->execute([$id]);
            if ($stm->fetchColumn() > 0) {
                header("Location: admin_categories.php?error=Impossible de supprimer : contient des produits");
                exit;
            }
            $stm = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stm->execute([$id]);
            header("Location: admin_categories.php");
        } catch (Throwable $t) { echo "Erreur : " . $t->getMessage(); }
    }

    // SUPPRESSION PRODUIT
    if ($action == 'supprimerProduit' && isset($_GET['id'])) {
        $id = $_GET['id'];
        try {
            $stm = $pdo->prepare("DELETE FROM produits WHERE id = ?");
            $stm->execute([$id]);
            header("Location: admin_produits.php");
        } catch (Throwable $t) { echo "Erreur : " . $t->getMessage(); }
    }

    // SUPPRESSION UTILISATEUR
    if ($action == 'supprimerUtilisateur' && isset($_GET['id'])) {
        $id = $_GET['id'];
        try {
            $stm = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
            $stm->execute([$id]);
            header("Location: admin_utilisateurs.php");
        } catch (Throwable $t) { echo "Erreur : " . $t->getMessage(); }
    }
}
?>
