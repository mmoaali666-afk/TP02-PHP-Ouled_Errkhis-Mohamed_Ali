<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 8</title>
</head>
<body>

<h2>Partie 1 : Nombres pairs</h2>

<?php
$i = 0;

while ($i <= 20) {
    if ($i == 10) {
        echo "<strong>$i</strong><br>";
    } else {
        echo $i . "<br>";
    }

    $i += 2;
}
?>

<h2>Partie 2 : while et do-while</h2>

<?php
$compteur = 5;
$executionWhile = 0;

while ($compteur < 5) {
    $executionWhile++;
    $compteur++;
}

echo "Nombre d'executions de while : " . $executionWhile . "<br>";

$compteur = 5;
$executionDoWhile = 0;

do {
    $executionDoWhile++;
    $compteur++;
} while ($compteur < 5);

echo "Nombre d'executions de do-while : " . $executionDoWhile . "<br>";
?>

<h2>Partie 3 : continue et break</h2>

<?php
for ($i = 1; $i <= 20; $i++) {

    if ($i >= 16) {
        break;
    }

    if ($i % 3 == 0) {
        continue;
    }

    echo $i . "<br>";
}
?>

</body>
</html>