<?php
// supprimer.php
// Supprime une tâche après confirmation de l'utilisateur

require 'connexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Récupérer la tâche pour afficher son titre dans la confirmation
$stmt = $pdo->prepare("SELECT * FROM taches WHERE id = :id");
$stmt->execute([':id' => $id]);
$tache = $stmt->fetch();

if (!$tache) {
    die("Tâche introuvable. <a href='index.php'>Retour</a>");
}

// Si confirmation reçue via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {
    $stmt = $pdo->prepare("DELETE FROM taches WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer la tâche</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
        .boite { background: white; padding: 25px; max-width: 450px; border-radius: 8px;
                 box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { color: #d9534f; }
        .btn-supprimer { background: #d9534f; color: white; padding: 10px 20px; border: none;
                         border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-annuler { background: #aaa; color: white; padding: 10px 20px; border: none;
                       border-radius: 4px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; margin-left: 10px; }
    </style>
</head>
<body>

<div class="boite">
    <h2>🗑️ Confirmer la suppression</h2>
    <p>Voulez-vous vraiment supprimer la tâche :</p>
    <p><strong><?= htmlspecialchars($tache['titre']) ?></strong></p>

    <form method="POST" action="supprimer.php?id=<?= $id ?>">
        <button type="submit" name="confirmer" class="btn-supprimer">Oui, supprimer</button>
        <a href="index.php" class="btn-annuler">Annuler</a>
    </form>
</div>

</body>
</html>