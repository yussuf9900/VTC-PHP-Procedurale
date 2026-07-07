<?php
function charger_donnees() {
    $chemin = dirname(__FILE__) . '/data.php';
    if (file_exists($chemin)) {
        return include $chemin;
    }
    return [
        'passagers' => [],
        'chauffeurs' => [],
        'courses' => []
    ];
}

function sauvegarder_donnees($donnees) {
    $chemin = dirname(__FILE__) . '/data.php';
    $contenu = "<?php\nreturn " . var_export($donnees, true) . ";\n";
    file_put_contents($chemin, $contenu);
}
