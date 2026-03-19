<?php
// changer_statut.php
// BONUS : Change le statut d'une tâche directement depuis index.php

require 'connexion.php';
include "connexion.php";

if($pdo){
    echo "connexion réussie";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id     = intval($_POST['id'] ?? 0);
    $statut = $_POST['statut'] ?? '';

    $statutsValides = ['À faire', 'En cours', 'Terminé'];

    if ($id > 0 && in_array($statut, $statutsValides)) {
        $stmt = $pdo->prepare("UPDATE taches SET statut = :statut WHERE id = :id");
        $stmt->execute([':statut' => $statut, ':id' => $id]);
    }
}

header('Location: index.php');
exit;
?>