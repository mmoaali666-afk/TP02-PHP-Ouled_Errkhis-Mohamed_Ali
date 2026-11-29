<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 4 - PHP</title>
</head>
<body>

    <h1>Exercice 4 : Types de données et conversions</h1>

    <?php

    // 1. Déclaration des variables
    $entier = 42;
    $chaine = "42";
    $decimal = 15.8;
    $vrai = true;
    $faux = false;
    $vide = null;

    // 2. Affichage des types et des valeurs
    echo "<h2>Types et valeurs</h2>";

    echo "<pre>";
    var_dump($entier);
    var_dump($chaine);
    var_dump($decimal);
    var_dump($vrai);
    var_dump($faux);
    var_dump($vide);
    echo "</pre>";

    // 3. Conversions
    $chaine_convertie = (int) $chaine;
    $decimal_converti = (int) $decimal;
    $entier_converti = (string) $entier;

    echo "<h2>Conversions</h2>";

    echo "<pre>";
    var_dump($chaine_convertie);
    var_dump($decimal_converti);
    var_dump($entier_converti);
    echo "</pre>";

    // 4. Affichage avec echo et var_dump
    echo "<h2>Affichage de true et false</h2>";

    echo "Avec echo : ";
    echo $vrai;
    echo " / ";
    echo $faux;

    echo "<br>Avec var_dump : ";
    echo "<pre>";
    var_dump($vrai);
    var_dump($faux);
    echo "</pre>";

    // 5. Conversion en booléens
    echo "<h2>Conversions en booléens</h2>";

    $valeur1 = (bool) 0;
    $valeur2 = (bool) "0";
    $valeur3 = (bool) "PHP";
    $valeur4 = (bool) [];

    echo "<pre>";
    var_dump($valeur1);
    var_dump($valeur2);
    var_dump($valeur3);
    var_dump($valeur4);
    echo "</pre>";

    ?>

</body>
</html>