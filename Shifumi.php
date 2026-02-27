<?php

$fichier_stats = "historique.csv";

// --- LOGIQUE DU JEU ---
function jouerPartie($fichier) {
    echo "\n--- NOUVELLE PARTIE ---\n";
    echo "Choix : pierre, feuille, ciseau (ou 'menu' pour annuler) : ";
    $joueur = strtolower(trim(readline()));

    if ($joueur == "menu") return;

    $options = ["pierre", "feuille", "ciseau"];
    if (!in_array($joueur, $options)) {
        echo "Choix invalide !\n";
        return;
    }

    $cpu = $options[rand(0, 2)];
    echo "CPU a choisi : $cpu\n";

    if ($joueur == $cpu) {
        $resultat = "Egalite";
    } elseif (
        ($joueur == "pierre" && $cpu == "ciseau") ||
        ($joueur == "feuille" && $cpu == "pierre") ||
        ($joueur == "ciseau" && $cpu == "feuille")
    ) {
        $resultat = "Gagne";
    } else {
        $resultat = "Perdu";
    }

    echo "Resultat : $resultat !\n";

    // Enregistrement CSV
    $f = fopen($fichier, "a");
    fputcsv($f, [date("d/m/Y H:i"), $joueur, $cpu, $resultat]);
    fclose($f);

    echo "\nRejouer ? (o/n) : ";
    if (trim(readline()) === "o") {
        jouerPartie($fichier);
    }
}

// --- AFFICHAGE HISTORIQUE ---
function afficherHistorique($fichier) {
    if (!file_exists($fichier)) {
        echo "\nAucune donnee.\n";
        return;
    }
    echo "\n--- HISTORIQUE ---\n";
    echo "DATE | JOUEUR | CPU | RESULTAT\n";
    $f = fopen($fichier, "r");
    while (($ligne = fgetcsv($f)) !== false) {
        echo implode(" | ", $ligne) . "\n";
    }
    fclose($f);
    readline("\nAppuyez sur Entree...");
}

// --- CALCUL STATISTIQUES ---
function afficherStats($fichier) {
    if (!file_exists($fichier)) {
        echo "\nAucune donnee.\n";
        return;
    }
    $total = 0; $victoires = 0;
    $mains = ["pierre" => 0, "feuille" => 0, "ciseau" => 0];

    $f = fopen($fichier, "r");
    while (($ligne = fgetcsv($f)) !== false) {
        $total++;
        if ($ligne[3] === "Gagne") {
            $victoires++;
            $mains[$ligne[1]]++;
        }
    }
    fclose($f);

    $taux = ($total > 0) ? ($victoires / $total) * 100 : 0;
    echo "\n--- STATISTIQUES ---\n";
    echo "Parties : $total\n";
    echo "Victoires : " . round($taux, 1) . "%\n";
    foreach ($mains as $m => $v) echo "- $m : $v victoires\n";
    readline("\nAppuyez sur Entree...");
}

// --- BOUCLE PRINCIPALE ---
$continuer = true;
while ($continuer) {
    echo "\n1. Nouvelle partie\n2. Historique\n3. Statistiques\n4. Quitter\nChoix : ";
    $choix = trim(readline());

    if ($choix === '1') jouerPartie($fichier_stats);
    elseif ($choix === '2') afficherHistorique($fichier_stats);
    elseif ($choix === '3') afficherStats($fichier_stats);
    elseif ($choix === '4') $continuer = false;
    else echo "Erreur.\n";
}