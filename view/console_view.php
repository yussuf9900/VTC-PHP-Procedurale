<?php
function afficher_accueil() {
    echo "====================================\n";
    echo "      BIENVENUE SUR VTC SYSTEM      \n";
    echo "====================================\n";
    echo "1. Se connecter en tant que Passager\n";
    echo "2. Se connecter en tant que Chauffeur\n";
    echo "3. Quitter\n";
    echo "Choisissez une option : ";
}

function afficher_menu_passager() {
    echo "\n--- ESPACE PASSAGER ---\n";
    echo "1. Commander une course\n";
    echo "2. Voir l'historique des courses\n";
    echo "3. Retour au menu principal\n";
    echo "Choisissez une option : ";
}

function afficher_menu_chauffeur() {
    echo "\n--- ESPACE CHAUFFEUR ---\n";
    echo "1. Voir les courses en attente\n";
    echo "2. Accepter une course\n";
    echo "3. Voir mes courses en cours (à terminer)\n";
    echo "4. Terminer une course\n";
    echo "5. Consulter mes gains journaliers\n";
    echo "6. Retour au menu principal\n";
    echo "Choisissez une option : ";
}

function afficher_message($message, $success = true) {
    if ($success) {
        echo "[SUCCÈS] " . $message . "\n";
    } else {
        echo "[ERREUR] " . $message . "\n";
    }
}

function afficher_courses($courses) {
    if (empty($courses)) {
        echo "Aucune course disponible.\n";
        return;
    }
    echo "--------------------------------------------------------------------------------\n";
    echo "| ID | Départ          | Arrivée         | Statut      | Chauffeur | Tarif   |\n";
    echo "--------------------------------------------------------------------------------\n";
    foreach ($courses as $c) {
        $chauffeur = $c['chauffeur_id'] ? "Chauffeur #" . $c['chauffeur_id'] : "Aucun";
        $tarif_format = formater_prix($c['prix']);
        printf(
            "| %-2d | %-15s | %-15s | %-11s | %-9s | %-11s |\n",
            $c['id'],
            substr($c['depart'], 0, 15),
            substr($c['arrivee'], 0, 15),
            $c['statut'],
            $chauffeur,
            $tarif_format
        );
    }
    echo "--------------------------------------------------------------------------------\n";
}
