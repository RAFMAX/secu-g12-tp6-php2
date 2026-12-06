<?php
// [Cours slide __] Sessions : nécessaire pour lire un éventuel message d'erreur.
session_start();

// Message d'erreur laissé par addPerson.php (si la saisie était invalide), puis effacé.
// [Cours slide __] Opérateur ?? (valeur par défaut) et unset()
$error = $_SESSION['error'] ?? "";
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Ajouter une personne</h2>

        <?php if ($error !== ""): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <!-- [Cours slide __] Formulaire : method="post" envoie les données à addPerson.php.
             Les attributs name (nom, prenom, points) sont imposés par l'énoncé. -->
        <form action="addPerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="nom">Nom:</label>
                <input type="text" id="nom" name="nom" class="form_field" required/>
            </div>
            <div class="form_group">
                <label class="form_label" for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" class="form_field" required/>
            </div>
            <div class="form_group">
                <label class="form_label" for="points">Points:</label>
                <input type="number" id="points" name="points" class="form_field" required/>
            </div>

            <div class="form_buttons">
                <button type="submit" class="btn-add">Ajouter</button>
                <!-- Annuler : retour à index.php sans rien enregistrer (formnovalidate ignore les champs required) -->
                <button type="submit" class="btn-cancel" formaction="index.php" formmethod="get" formnovalidate>Annuler</button>
            </div>
        </form>
    </div>
</body>
</html>
