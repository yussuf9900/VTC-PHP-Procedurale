<?php
require_once dirname(__FILE__) . '/../model/course.php';

function commander_course($passager_id, $depart, $arrivee, $prix = 25.0) {
    $depart = trim($depart);
    $arrivee = trim($arrivee);
    if (empty($depart) || empty($arrivee)) {
        return [
            'success' => false,
            'message' => 'Le départ et l\'arrivée sont obligatoires.'
        ];
    }
    $course = ajouter_course($passager_id, $depart, $arrivee, $prix);
    return [
        'success' => true,
        'message' => 'Course commandée avec succès.',
        'data' => $course
    ];
}

function accepter_course($course_id, $chauffeur_id) {
    $course = obtenir_course_par_id($course_id);
    if (!$course) {
        return [
            'success' => false,
            'message' => 'Course introuvable.'
        ];
    }
    if ($course['statut'] !== 'En attente') {
        return [
            'success' => false,
            'message' => 'Seule une course en attente peut être acceptée.'
        ];
    }
    $course['statut'] = 'En cours';
    $course['chauffeur_id'] = $chauffeur_id;
    mettre_a_jour_course($course);
    return [
        'success' => true,
        'message' => 'Course acceptée avec succès.',
        'data' => $course
    ];
}

function terminer_course($course_id, $chauffeur_id) {
    $course = obtenir_course_par_id($course_id);
    if (!$course) {
        return [
            'success' => false,
            'message' => 'Course introuvable.'
        ];
    }
    if ($course['chauffeur_id'] != $chauffeur_id) {
        return [
            'success' => false,
            'message' => 'Cette course ne vous est pas assignée.'
        ];
    }
    if ($course['statut'] !== 'En cours') {
        return [
            'success' => false,
            'message' => 'Seule une course en cours peut être terminée.'
        ];
    }
    $course['statut'] = 'Terminée';
    mettre_a_jour_course($course);
    return [
        'success' => true,
        'message' => 'Course terminée avec succès.',
        'data' => $course
    ];
}

function calculer_gains_journaliers($chauffeur_id) {
    $courses = obtenir_toutes_courses();
    $aujourd_hui = date('Y-m-d');
    $gains = 0.0;
    foreach ($courses as $course) {
        if ($course['chauffeur_id'] == $chauffeur_id && $course['statut'] === 'Terminée' && $course['date'] === $aujourd_hui) {
            $gains += $course['prix'];
        }
    }
    return $gains;
}
