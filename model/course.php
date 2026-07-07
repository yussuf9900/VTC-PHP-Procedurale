<?php
require_once dirname(__FILE__) . '/data_manager.php';

function ajouter_course($passager_id, $depart, $arrivee, $prix = 25.0) {
    $donnees = charger_donnees();
    $id = count($donnees['courses']) + 1;
    $nouvelle_course = [
        'id' => $id,
        'passager_id' => $passager_id,
        'depart' => $depart,
        'arrivee' => $arrivee,
        'statut' => 'En attente',
        'chauffeur_id' => null,
        'prix' => $prix,
        'date' => date('Y-m-d')
    ];
    $donnees['courses'][$id] = $nouvelle_course;
    sauvegarder_donnees($donnees);
    return $nouvelle_course;
}

function obtenir_toutes_courses() {
    $donnees = charger_donnees();
    return $donnees['courses'];
}

function obtenir_course_par_id($id) {
    $donnees = charger_donnees();
    return isset($donnees['courses'][$id]) ? $donnees['courses'][$id] : null;
}

function mettre_a_jour_course($course) {
    $donnees = charger_donnees();
    $id = $course['id'];
    if (isset($donnees['courses'][$id])) {
        $donnees['courses'][$id] = $course;
        sauvegarder_donnees($donnees);
        return true;
    }
    return false;
}
