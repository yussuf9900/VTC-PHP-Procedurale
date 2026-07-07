<?php
require_once dirname(__FILE__) . '/../service/course_service.php';

function gerer_commande_course($passager_id, $depart, $arrivee, $prix = 25.0) {
    return commander_course($passager_id, $depart, $arrivee, $prix);
}

function gerer_acceptation_course($course_id, $chauffeur_id) {
    return accepter_course($course_id, $chauffeur_id);
}

function gerer_cloture_course($course_id, $chauffeur_id) {
    return terminer_course($course_id, $chauffeur_id);
}

function obtenir_gains_chauffeur($chauffeur_id) {
    return calculer_gains_journaliers($chauffeur_id);
}

function obtenir_courses_disponibles() {
    $courses = obtenir_toutes_courses();
    $disponibles = [];
    foreach ($courses as $course) {
        if ($course['statut'] === 'En attente') {
            $disponibles[] = $course;
        }
    }
    return $disponibles;
}

function obtenir_courses_chauffeur($chauffeur_id) {
    $courses = obtenir_toutes_courses();
    $courses_chauffeur = [];
    foreach ($courses as $course) {
        if ($course['chauffeur_id'] == $chauffeur_id) {
            $courses_chauffeur[] = $course;
        }
    }
    return $courses_chauffeur;
}
