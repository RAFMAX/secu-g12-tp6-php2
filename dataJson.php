<?php
// [Cours slide __] Sessions : lecture de $persons depuis la session.
session_start();

if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

// Les 3 variables à encoder : $persons, $lignes et $points.
$persons = $_SESSION['persons'];
$lignes = count($persons);

$points = 0;
// [Cours slide __] Boucle foreach
foreach ($persons as $person) {
    $points += $person["points"];
}

// [Cours slide __] json_encode() : transforme un tableau PHP en texte JSON.
// La clé "data" contient la liste des personnes, comme dans l'exemple de l'énoncé.
$json = json_encode([
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points,
], JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>dataJson</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page json_page">
        <!-- Le JSON est échappé avant affichage dans la page HTML -->
        <p id="json_output"><?= htmlspecialchars($json) ?></p>

        <!-- Bouton Retour : revient à index.php -->
        <form action="index.php" method="get">
            <button type="submit" class="btn-return">Retour</button>
        </form>
    </div>
</body>
</html>
