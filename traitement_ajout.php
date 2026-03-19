<?php
// traitement_ajout.php
// Enregistre la nouvelle tâche dans la base de données

require 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre       = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_limite = !empty($_POST['date_limite']) ? $_POST['date_limite'] : null;

    if (empty($titre)) {
        die("Erreur : le titre est obligatoire. <a href='ajouter.php'>Retour</a>");
    }

    $stmt = $pdo->prepare(
        "INSERT INTO taches (titre, description, statut, date_limite)
         VALUES (:titre, :description, 'À faire', :date_limite)"
    );
    $stmt->execute([
        ':titre'       => $titre,
        ':description' => $description,
        ':date_limite' => $date_limite
    ]);

    header('Location: index.php');
    exit;

} else {
    header('Location: ajouter.php');
    exit;
}
?>