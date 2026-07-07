<?php
require_once dirname(__FILE__) . '/data_manager.php';

function obtenir_tous_passagers() {
    $donnees = charger_donnees();
    return $donnees['passagers'];
}

function obtenir_passager_par_id($id) {
    $donnees = charger_donnees();
    return isset($donnees['passagers'][$id]) ? $donnees['passagers'][$id] : null;
}
