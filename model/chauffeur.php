<?php
require_once dirname(__FILE__) . '/data_manager.php';

function obtenir_tous_chauffeurs() {
    $donnees = charger_donnees();
    return $donnees['chauffeurs'];
}

function obtenir_chauffeur_par_id($id) {
    $donnees = charger_donnees();
    return isset($donnees['chauffeurs'][$id]) ? $donnees['chauffeurs'][$id] : null;
}
