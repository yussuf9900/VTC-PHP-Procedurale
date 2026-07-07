<?php
require_once dirname(__FILE__) . '/controller/course_controller.php';
require_once dirname(__FILE__) . '/controller/chauffeur_controller.php';
require_once dirname(__FILE__) . '/view/console_view.php';
require_once dirname(__FILE__) . '/utils/format.php';

function lire_entree() {
    return trim(fgets(STDIN));
}

while (true) {
    afficher_accueil();
    $choix = lire_entree();
    if ($choix === '3') {
        break;
    }
    if ($choix === '1') {
        while (true) {
            afficher_menu_passager();
            $opt = lire_entree();
            if ($opt === '3') {
                break;
            }
            if ($opt === '1') {
                echo "Entrez le lieu de départ : ";
                $depart = lire_entree();
                echo "Entrez le lieu d'arrivée : ";
                $arrivee = lire_entree();
                $prix = rand(15, 60);
                $resultat = gerer_commande_course(1, $depart, $arrivee, $prix);
                afficher_message($resultat['message'], $resultat['success']);
            } elseif ($opt === '2') {
                $courses = obtenir_toutes_courses();
                afficher_courses($courses);
            }
        }
    } elseif ($choix === '2') {
        echo "Entrez le mot de passe Chauffeur : ";
        $mdp = lire_entree();
        $auth = gerer_connexion_chauffeur($mdp);
        if (!$auth['success']) {
            afficher_message($auth['message'], false);
            continue;
        }
        $chauffeur_id = $auth['chauffeur_id'];
        afficher_message($auth['message'], true);
        while (true) {
            afficher_menu_chauffeur();
            $opt = lire_entree();
            if ($opt === '6') {
                break;
            }
            if ($opt === '1') {
                $courses = obtenir_courses_disponibles();
                afficher_courses($courses);
            } elseif ($opt === '2') {
                echo "Entrez l'ID de la course à accepter : ";
                $id = (int)lire_entree();
                $resultat = gerer_acceptation_course($id, $chauffeur_id);
                afficher_message($resultat['message'], $resultat['success']);
            } elseif ($opt === '3') {
                $courses = obtenir_courses_chauffeur($chauffeur_id);
                $en_cours = [];
                foreach ($courses as $c) {
                    if ($c['statut'] === 'En cours') {
                        $en_cours[] = $c;
                    }
                }
                afficher_courses($en_cours);
            } elseif ($opt === '4') {
                echo "Entrez l'ID de la course à terminer : ";
                $id = (int)lire_entree();
                $resultat = gerer_cloture_course($id, $chauffeur_id);
                afficher_message($resultat['message'], $resultat['success']);
            } elseif ($opt === '5') {
                $gains = obtenir_gains_chauffeur($chauffeur_id);
                echo "Vos gains journaliers : " . formater_prix($gains) . "\n";
            }
        }
    }
}
