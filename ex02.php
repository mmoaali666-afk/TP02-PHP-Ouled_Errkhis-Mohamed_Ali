<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 2</title>
</head>
<body>

    <h1>Exercice 2 : Variables et concaténation</h1>

    <?php

    // 1. Déclaration des variables
    $nom = "Alami";
    $prenom = "Ali";
    $age = 20;
    $formation = "Programmation Web 2";

    // 2. Concaténation avec .
    $presentation = "Je m'appelle " . $prenom . " " . $nom .
                    ", j'ai " . $age . " ans et je suis en " . $formation . ".";

    // 3. Utilisation de l'opérateur .=
    $presentation .= " J'apprends PHP.";

    echo "<p>$presentation</p>";

    // 4. Variables sensibles à la casse
    $note = 12;
    $Note = 16;

    echo "<p>La première note est : " . $note . "</p>";
    echo "<p>La deuxième note est : " . $Note . "</p>";

    ?>

</body>
</html>