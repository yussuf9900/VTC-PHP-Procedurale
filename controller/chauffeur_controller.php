<?php
require_once dirname(__FILE__) . '/../service/chauffeur_service.php';

function gerer_connexion_chauffeur($mot_de_passe) {
    return authentifier_chauffeur($mot_de_passe);
}
