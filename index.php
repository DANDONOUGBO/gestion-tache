<?php
// index.php
// Affiche la liste de toutes les tâches

require 'connexion.php';

// Filtre par statut (bonus facultatif)
$filtre = isset($_GET['statut']) ? $_GET['statut'] : '';

if ($filtre && in_array($filtre, ['À faire', 'En cours', 'Terminé'])) {
    $stmt = $pdo->prepare("SELECT * FROM taches WHERE statut = ? ORDER BY date_limite ASC");
    $stmt->execute([$filtre]);
} else {
    $stmt = $pdo->query("SELECT * FROM taches ORDER BY date_limite ASC");
}

$taches = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des tâches</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px 14px; border: 1px solid #ddd; text-align: left; }
        th { background: #4a90d9; color: white; }
        tr:hover { background: #f0f7ff; }
        a { color: #4a90d9; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { padding: 5px 10px; border-radius: 4px; color: white; font-size: 13px; }
        .btn-modifier { background: #f0ad4e; }
        .btn-supprimer { background: #d9534f; }
        .btn-ajouter { background: #5cb85c; padding: 8px 16px; display: inline-block; margin-bottom: 15px; border-radius: 4px; color: white; }
        .filtre { margin-bottom: 15px; }
        .statut { padding: 3px 8px; border-radius: 10px; font-size: 12px; color: white; }
        .s1 { background: #aaa; }
        .s2 { background: #f0ad4e; }
        .s3 { background: #5cb85c; }
    </style>
</head>
<body>

<h1> Liste des tâches</h1>

<a class="btn-ajouter" href="ajouter.php">+ Ajouter une tâche</a>

<!-- Filtre par statut (bonus) -->
<div class="filtre">
    <strong>Filtrer par statut :</strong>
    <a href="index.php">Tous</a> |
    <a href="index.php?statut=À faire">À faire</a> |
    <a href="index.php?statut=En cours">En cours</a> |
    <a href="index.php?statut=Terminé">Terminé</a>
</div>

<?php if (empty($taches)): ?>
    <p>Aucune tâche trouvée.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Statut</th>
            <th>Date limite</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($taches as $tache): ?>
        <?php
            $classeStatut = '';
            if ($tache['statut'] === 'À faire')   $classeStatut = 's1';
            if ($tache['statut'] === 'En cours')  $classeStatut = 's2';
            if ($tache['statut'] === 'Terminé')   $classeStatut = 's3';
        ?>
        <tr>
            <td><?= $tache['id'] ?></td>
            <td><?= htmlspecialchars($tache['titre']) ?></td>
            <td><?= htmlspecialchars($tache['description']) ?></td>
            <td><span class="statut <?= $classeStatut ?>"><?= $tache['statut'] ?></span></td>
            <td><?= $tache['date_limite'] ?? '-' ?></td>
            <td>
                <a class="btn btn-modifier" href="modifier.php?id=<?= $tache['id'] ?>">Modifier</a>
                <a class="btn btn-supprimer" href="supprimer.php?id=<?= $tache['id'] ?>"
                   onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>

                <!-- Bonus : changer le statut directement -->
                <form method="POST" action="changer_statut.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $tache['id'] ?>">
                    <select name="statut" onchange="this.form.submit()" style="font-size:12px;">
                        <option value="">⟳ Statut</option>
                        <option value="À faire">À faire</option>
                        <option value="En cours">En cours</option>
                        <option value="Terminé">Terminé</option>
                    </select>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

</body>
</html>