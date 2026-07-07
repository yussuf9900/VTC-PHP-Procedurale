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
