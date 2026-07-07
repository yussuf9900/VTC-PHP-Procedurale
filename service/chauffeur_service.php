<?php
require_once dirname(__FILE__) . '/../model/chauffeur.php';

function authentifier_chauffeur($mot_de_passe) {
    if ($mot_de_passe === 'yusuf') {
        return [
            'success' => true,
            'message' => 'Authentification réussie.',
            'chauffeur_id' => 1
        ];
    }
    return [
        'success' => false,
        'message' => 'Mot de passe incorrect.'
    ];
}
