<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 3 - PHP</title>
</head>
<body>

    <h1>Exercice 3 : Constantes et calculs</h1>

    <?php

    // 1. Définition des constantes
    define("TAUX_TVA", 20);
    define("DEVISE", "MAD");

    // 2. Déclaration des variables
    $prix_unitaire_ht = 60;
    $quantite = 3;

    // 3. Calculs
    $total_ht = $prix_unitaire_ht * $quantite;

    $montant_tva = $total_ht * TAUX_TVA / 100;

    $total_ttc = $total_ht + $montant_tva;

    // 4. Ajout des frais de livraison
    $total_ttc += 15;

    // 5. Vérification de la constante
    echo "<h2>Récapitulatif de la commande</h2>";

    echo "Prix unitaire HT : " . $prix_unitaire_ht . " " . DEVISE . "<br>";

    echo "Quantité : " . $quantite . "<br>";

    echo "Total HT : " . $total_ht . " " . DEVISE . "<br>";

    echo "TVA (20%) : " . $montant_tva . " " . DEVISE . "<br>";

    echo "Total TTC : " . ($total_ht + $montant_tva) . " " . DEVISE . "<br>";

    echo "Frais de livraison : 15 " . DEVISE . "<br>";

    echo "Montant final : " . $total_ttc . " " . DEVISE . "<br>";

    if (defined("TAUX_TVA")) {
        echo "La constante TAUX_TVA existe.";
    }

    ?>

</body>
</html>