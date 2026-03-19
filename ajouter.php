<?php
// ajouter.php
// Formulaire HTML pour ajouter une nouvelle tâche
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une tâche</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
        h1 { color: #333; }
        form { background: white; padding: 25px; max-width: 500px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type=text], textarea, input[type=date], select {
            width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc;
            border-radius: 4px; box-sizing: border-box;
        }
        button { margin-top: 20px; padding: 10px 20px; background: #5cb85c; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #4cae4c; }
        a { color: #4a90d9; }
    </style>
</head>
<body>

<h1> Ajouter une tâche</h1>

<form method="POST" action="traitement_ajout.php">

    <label for="titre">Titre *</label>
    <input type="text" id="titre" name="titre" required placeholder="Titre de la tâche">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" placeholder="Description (optionnelle)"></textarea>

    <label for="date_limite">Date limite</label>
    <input type="date" id="date_limite" name="date_limite">

    <button type="submit">Enregistrer</button>
</form>

<br><a href="index.php">← Retour à la liste</a>

</body>
</html>