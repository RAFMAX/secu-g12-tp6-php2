<?php
// [Cours slide __] Sessions : donne accès à $_SESSION['persons'] créé dans index.php.
session_start();

// Si la session n'a pas été initialisée, on repasse par index.php.
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

// Cette page ne doit être atteinte que par le formulaire (méthode POST).
// [Cours slide __] $_SERVER['REQUEST_METHOD']
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// [Cours slide __] $_POST : récupération des champs du formulaire (name="nom", "prenom", "points").
// trim() retire les espaces au début et à la fin ; ?? évite une erreur si le champ est absent.
$nom = trim($_POST['nom'] ?? "");
$prenom = trim($_POST['prenom'] ?? "");
$points = $_POST['points'] ?? "";

// Saisie contrôlée (équivalent PHP du contrôle fait en JavaScript à l'étape 5 du TP4) :
// aucun champ vide, et points = entier valide.
// [Cours slide __] filter_var() avec FILTER_VALIDATE_INT, structures if / else
if ($nom === "" || $prenom === "" || filter_var($points, FILTER_VALIDATE_INT) === false) {
    $_SESSION['error'] = "Formulaire incomplet ou invalide !";
    header('Location: formAdd.php');
    exit;
}

// [Cours slide __] Ajout d'un élément (tableau associatif) à la fin d'un tableau.
$_SESSION['persons'][] = [
    "nom" => $nom,
    "prenom" => $prenom,
    "points" => (int) $points,
];

// [Cours slide __] header('Location: ...') : redirection vers index.php, qui réaffiche le tableau.
header('Location: index.php');
exit;
