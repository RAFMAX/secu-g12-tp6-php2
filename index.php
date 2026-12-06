<?php
// [Cours slide __] Sessions : session_start() doit être appelé avant tout affichage HTML.
// La session permet aux autres pages (addPerson.php, deletePerson.php...) de modifier $persons.
session_start();

// [Cours slide __] isset() : on initialise $persons seulement la 1re fois (affichage initial).
// [Cours slide __] Tableau associatif : chaque personne a les attributs nom, prenom, points.
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}

// Le tableau $persons est lu depuis la session (il peut avoir été modifié par une autre page).
$persons = $_SESSION['persons'];

// [Cours slide __] count() : nombre de lignes du tableau.
$lignes = count($persons);

// Total des points, calculé en parcourant $persons.
$points = 0;
// [Cours slide __] Boucle foreach
foreach ($persons as $person) {
    $points += $person["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <table id="table_persons">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Points</th>
                    <th>Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // [Cours slide __] foreach avec clé => valeur : $i est l'indice (0, 1, 2...).
                // La colonne N° est calculée dynamiquement : $i + 1.
                foreach ($persons as $i => $person) {
                    $num = $i + 1;
                    // [Cours slide __] htmlspecialchars() : échappe les caractères HTML (protection XSS).
                    $nom = htmlspecialchars($person["nom"]);
                    $prenom = htmlspecialchars($person["prenom"]);
                    $pts = (int) $person["points"];
                    // Les lignes ont la classe "row" ; colonnes dans l'ordre imposé par l'énoncé :
                    // col_number, col_text, col_text, col_number, col_chkbox
                    echo "<tr class=\"row\">";
                    echo "<td class=\"col_number\">$num</td>";
                    echo "<td class=\"col_text\">$nom</td>";
                    echo "<td class=\"col_text\">$prenom</td>";
                    echo "<td class=\"col_number\">$pts</td>";
                    echo "<td class=\"col_chkbox\"><input type=\"checkbox\"/></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Espace résumé : ids p1 et p3 imposés par l'énoncé -->
        <div id="container_summary">
            <p id="p1"><?= $lignes ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?= $points ?></p>
        </div>

        <!-- Boutons : chacun envoie le navigateur vers une autre page PHP (requête GET) -->
        <div id="container_btn">
            <form action="dataJson.php" method="get">
                <button class="btn-consol" type="submit">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="get">
                <button class="btn-del" type="submit">Supprimer</button>
            </form>
            <form action="formAdd.php" method="get">
                <button class="btn-add" type="submit">Ajouter</button>
            </form>
        </div>
    </div>
</body>
</html>
