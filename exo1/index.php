<?php
/* =====================================================================
 * TP6 - PHP (part 1) - Exercice 1 : Etudiants-Note
 * URL : localhost:80/exo1/index.php
 * Le script PHP est placé avant le HTML : un fichier PHP peut contenir
 * du PHP mélangé avec du HTML (vu dans le slide 58)
 * ===================================================================== */

// Tableau associatif "etudiantsNote" (vu dans le slide 64) :
// la clé (index) est le nom de l'étudiant, la valeur est sa moyenne.
// Les valeurs sont de types primitifs entier et réel (vu dans le slide 60)
$etudiantsNote = [
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
];

// Déclaration d'une fonction avec un paramètre et une valeur de retour (vu dans le slide 71)
// estAdmissible($note) renvoie vrai (true) si la note est supérieure ou égale à 10
function estAdmissible($note) {
    // Opérateur de comparaison >= (vu dans le slide 66) : le résultat est un booléen (vu dans le slide 60)
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- Tableau HTML : id="table1" avec border="1" (consigne de l'énoncé) -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach avec clé => valeur pour parcourir le tableau associatif (vu dans le slide 69)
        foreach ($etudiantsNote as $nom => $note) {
            // Appel de la fonction estAdmissible (vu dans le slide 71)
            // dans une condition if / else (vu dans le slide 67)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)"; // vert : admissible
            } else {
                $couleur = "rgb(251,173,173)"; // rouge : non admissible
            }

            // echo imprime le code HTML de la ligne dans la page générée (vu dans les slides 25 et 61)
            // L'opérateur point (.) concatène les chaînes de caractères (vu dans le slide 60)
            // Le CSS est inline (attribut style), comme demandé
            echo '<tr class="row">';
            echo '<td class="etud">' . $nom . '</td>';
            echo '<td class="note" style="background-color: ' . $couleur . ';">' . $note . '</td>';
            echo '</tr>';
        }
        // PHP génère autant de lignes <tr> qu'il y a d'éléments dans le tableau (vu dans le slide 27)
        ?>
    </table>
</body>
</html>
