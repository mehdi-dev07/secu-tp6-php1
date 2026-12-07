<?php
/* =====================================================================
 * TP6 - PHP (part 1) - Exercice 2 : Monitoring de serveurs
 * URL : localhost:80/exo2/index.php
 * Le script PHP est mélangé avec le HTML (vu dans le slide 58)
 * ===================================================================== */

// Tableau associatif "serveurs" contenant 6 serveurs (vu dans le slide 64) :
// - clé    = nom du serveur
// - valeur = un autre tableau associatif avec "cpu" (%), "ram" (%), "status" ("1" online / "0" offline)
// Un tableau peut contenir des valeurs de types divers, y compris d'autres tableaux (vu dans le slide 63)
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// Fonction qui calcule le score : score = 100 - (cpu + ram) / 2 (vu dans le slide 71)
// Opérateurs arithmétiques -, + et / (vu dans le slide 66)
function calculScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Fonction qui indique si un serveur est critique : cpu > 85 OU ram > 90 (vu dans le slide 71)
// Opérateurs de comparaison > et opérateur logique || (OU) (vu dans le slide 66)
function estCritique($cpu, $ram) {
    return $cpu > 85 || $ram > 90;
}

// Variables du résumé, initialisées avant la boucle (vu dans le slide 60)
$totalOnline   = 0;   // nombre de serveurs online
$sommeScores   = 0;   // somme des scores, pour la moyenne
$meilleurNom   = "";  // nom du serveur qui a le meilleur score
$meilleurScore = -1;  // meilleur score rencontré
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- Tableau HTML : id="table1" avec border="1" (consigne de l'énoncé) -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // Boucle foreach avec clé => valeur sur le tableau associatif (vu dans le slide 69)
        foreach ($serveurs as $nom => $info) {
            // Accès au contenu d'un tableau associatif par sa clé (vu dans le slide 64)
            $cpu = $info["cpu"];
            $ram = $info["ram"];

            // Comparaison d'égalité (vu dans le slide 66) : "1" = online
            $online = ($info["status"] == "1");
            // Condition ternaire : forme simplifiée d'un if / else (vu dans le slide 130)
            $statusTexte = $online ? "online" : "offline";

            // Appel des fonctions déclarées plus haut (vu dans le slide 71)
            $score    = calculScore($cpu, $ram);
            $critique = estCritique($cpu, $ram);

            // Libellé de l'état avec if / elseif / else (vu dans le slide 67)
            if ($critique) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            // Couleur de fond conditionnelle de la ligne, avec if / elseif / else (vu dans le slide 67)
            // L'opérateur ! (NON logique) inverse le booléen (vu dans le slide 66)
            if (!$online) {
                $couleur = "rgb(200,200,200)"; // gris : offline
            } elseif ($critique) {
                $couleur = "rgb(255,180,180)"; // rouge : critique
            } elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)"; // vert : score >= 50
            } else {
                $couleur = "rgb(255,220,150)"; // orange : sinon
            }

            // Mise à jour du résumé
            if ($online) {
                $totalOnline++; // incrément de 1 (vu dans le slide 66)
            }
            $sommeScores = $sommeScores + $score; // addition (vu dans le slide 66)
            // Recherche du meilleur score (vu dans les slides 66 et 67)
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom   = $nom;
            }

            // Affichage de la ligne avec echo (vu dans le slide 61) et la concaténation (.) (vu dans le slide 60)
            // Le CSS est inline (attribut style), comme demandé
            echo '<tr class="row" style="background-color: ' . $couleur . ';">';
            echo '<td class="serveur">' . $nom . '</td>';
            echo '<td class="cpu">' . $cpu . '</td>';
            echo '<td class="ram">' . $ram . '</td>';
            echo '<td class="status">' . $statusTexte . '</td>';
            echo '<td class="score">' . $score . '</td>';
            echo '<td class="etat">' . $etat . '</td>';
            echo '</tr>';
        }

        // Moyenne des scores : count() renvoie le nombre d'éléments du tableau (vu dans le slide 65)
        $moyenne = $sommeScores / count($serveurs);
        ?>
    </table>

    <h3>Résumé</h3>
    <!-- Insertion des valeurs calculées en PHP au milieu du HTML (vu dans les slides 26 et 58) -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenne; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>
