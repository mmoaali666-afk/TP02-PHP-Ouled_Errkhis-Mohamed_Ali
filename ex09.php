<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 9</title>
</head>
<body>

<h2>Resultats des etudiants</h2>

<?php

$notes = [
    "Amine" => 12,
    "Sara" => 16,
    "Youssef" => 8,
    "Lina" => 14,
    "Adam" => 10
];

$somme = 0;
$nombreValide = 0;
$meilleureNote = 0;
$meilleurEtudiant = "";

echo "<table border='1' cellpadding='10'>";
echo "<tr>";
echo "<th>Etudiant</th>";
echo "<th>Note</th>";
echo "<th>Resultat</th>";
echo "</tr>";

foreach ($notes as $nom => $note) {

    echo "<tr>";
    echo "<td>" . $nom . "</td>";
    echo "<td>" . $note . "</td>";

    if ($note >= 10) {
        echo "<td>Valide</td>";
        $nombreValide++;
    } else {
        echo "<td>Non valide</td>";
    }

    echo "</tr>";

    $somme += $note;

    if ($note > $meilleureNote) {
        $meilleureNote = $note;
        $meilleurEtudiant = $nom;
    }
}

$moyenne = $somme / count($notes);

echo "</table>";

echo "<h3>Statistiques</h3>";

echo "Somme des notes : " . $somme . "<br>";
echo "Moyenne de la classe : " . $moyenne . "<br>";
echo "Nombre d'etudiants valides : " . $nombreValide . "<br>";
echo "Meilleur etudiant : " . $meilleurEtudiant . "<br>";
echo "Meilleure note : " . $meilleureNote . "<br>";

?>

</body>
</html>