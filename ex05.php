<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 5 - PHP</title>
</head>
<body>

    <h1>Exercice 5 : Conditions</h1>

    <?php

    // Déclaration de la moyenne
    $moyenne = 14;

    echo "<h2>Résultat :</h2>";

    // Vérification de la validité de la note
    if ($moyenne < 0 || $moyenne > 20) {

        echo "Note invalide";

    } elseif ($moyenne < 10) {

        echo "Non validé";

    } elseif ($moyenne < 12) {

        echo "Passable";

    } elseif ($moyenne < 14) {

        echo "Assez bien";

    } elseif ($moyenne < 16) {

        echo "Bien";

    } else {

        echo "Très bien";

    }

    ?>

</body>
</html>