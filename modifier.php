<?php
// modifier.php
// Affiche le formulaire pré-rempli pour modifier une tâche existante

require 'connexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID invalide. <a href='index.php'>Retour</a>");
}

$stmt = $pdo->prepare("SELECT * FROM taches WHERE id = :id");
$stmt->execute([':id' => $id]);
$tache = $stmt->fetch();

if (!$tache) {
    die("Tâche introuvable. <a href='index.php'>Retour</a>");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la tâche</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
        h1 { color: #333; }
        form { background: white; padding: 25px; max-width: 500px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type=text], textarea, input[type=date], select {
            width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc;
            border-radius: 4px; box-sizing: border-box;
        }
        button { margin-top: 20px; padding: 10px 20px; background: #f0ad4e; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #ec971f; }
        a { color: #4a90d9; }
    </style>
</head>
<body>

<h1> Modifier la tâche #<?= $tache['id'] ?></h1>

<form method="POST" action="traitement_modification.php">

    <input type="hidden" name="id" value="<?= $tache['id'] ?>">

    <label for="titre">Titre *</label>
    <input type="text" id="titre" name="titre" required
           value="<?= htmlspecialchars($tache['titre']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= htmlspecialchars($tache['description']) ?></textarea>

    <label for="statut">Statut</label>
    <select id="statut" name="statut">
        <option value="À faire"  <?= $tache['statut'] === 'À faire'  ? 'selected' : '' ?>>À faire</option>
        <option value="En cours" <?= $tache['statut'] === 'En cours' ? 'selected' : '' ?>>En cours</option>
        <option value="Terminé"  <?= $tache['statut'] === 'Terminé'  ? 'selected' : '' ?>>Terminé</option>
    </select>

    <label for="date_limite">Date limite</label>
    <input type="date" id="date_limite" name="date_limite"
           value="<?= $tache['date_limite'] ?? '' ?>">

    <button type="submit">Enregistrer les modifications</button>
</form>

<br><a href="index.php">← Retour à la liste</a>

</body>
</html>