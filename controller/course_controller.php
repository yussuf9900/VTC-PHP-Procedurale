<?php
require_once dirname(__FILE__) . '/../service/course_service.php';

function gerer_commande_course($passager_id, $depart, $arrivee, $prix = 25.0) {
    return commander_course($passager_id, $depart, $arrivee, $prix);
}
