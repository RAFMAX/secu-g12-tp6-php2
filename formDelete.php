<?php
// [Cours slide __] Sessions : nécessaire pour lire un éventuel message d'erreur.
session_start();

// Message d'erreur laissé par deletePerson.php (si l'ID est invalide), puis effacé.
$error = $_SESSION['error'] ?? "";
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Supprimer une personne</h2>

        <?php if ($error !== ""): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <!-- [Cours slide __] Formulaire en POST vers deletePerson.php ; name="id" imposé par l'énoncé.
             L'ID est le numéro (N°) de la ligne à supprimer. -->
        <form action="deletePerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="id">ID:</label>
                <input type="number" id="id" name="id" class="form_field" min="1" required/>
            </div>

            <div class="form_buttons">
                <button type="submit" class="btn-del">Supprimer</button>
                <button type="submit" class="btn-cancel" formaction="index.php" formmethod="get" formnovalidate>Annuler</button>
            </div>
        </form>
    </div>
</body>
</html>
