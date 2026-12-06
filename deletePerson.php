<?php
// [Cours slide __] Sessions : donne accès à $_SESSION['persons'].
session_start();

if (!isset($_SESSION['persons']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// [Cours slide __] $_POST : récupération de l'ID saisi (name="id").
$id = $_POST['id'] ?? "";

// Nombre de lignes actuel : l'ID doit être un entier compris entre 1 et ce nombre.
$lignes = count($_SESSION['persons']);

// [Cours slide __] filter_var() avec options min_range / max_range
$valid = filter_var($id, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1, "max_range" => $lignes]
]);

// Attention : 0 est un entier valide mais ici hors limites, donc on compare à false strictement.
if ($valid === false) {
    $_SESSION['error'] = "ID invalide : entrez un numéro entre 1 et $lignes.";
    header('Location: formDelete.php');
    exit;
}

// [Cours slide __] array_splice() supprime l'élément et réindexe le tableau.
// L'ID affiché (N°) commence à 1, l'indice du tableau commence à 0 : d'où $valid - 1.
array_splice($_SESSION['persons'], $valid - 1, 1);

// Redirection vers index.php : les N° sont recalculés dynamiquement (1, 2, 3...).
header('Location: index.php');
exit;
