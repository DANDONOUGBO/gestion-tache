<?php
// traitement_modification.php
// Met à jour une tâche existante dans la base de données

require 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id          = intval($_POST['id'] ?? 0);
    $titre       = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $statut      = $_POST['statut'] ?? 'À faire';
    $date_limite = !empty($_POST['date_limite']) ? $_POST['date_limite'] : null;

    if ($id <= 0 || empty($titre)) {
        die("Données invalides. <a href='index.php'>Retour</a>");
    }

    $statutsValides = ['À faire', 'En cours', 'Terminé'];
    if (!in_array($statut, $statutsValides)) {
        $statut = 'À faire';
    }

    $stmt = $pdo->prepare(
        "UPDATE taches
         SET titre = :titre, description = :description,
             statut = :statut, date_limite = :date_limite
         WHERE id = :id"
    );
    $stmt->execute([
        ':titre'       => $titre,
        ':description' => $description,
        ':statut'      => $statut,
        ':date_limite' => $date_limite,
        ':id'          => $id
    ]);

    header('Location: index.php');
    exit;

} else {
    header('Location: index.php');
    exit;
}
?>