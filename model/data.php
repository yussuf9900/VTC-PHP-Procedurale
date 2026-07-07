<?php
return array (
  'passagers' => 
  array (
    1 => 
    array (
      'id' => 1,
      'nom' => 'Passager Alpha',
    ),
    2 => 
    array (
      'id' => 2,
      'nom' => 'Passager Beta',
    ),
  ),
  'chauffeurs' => 
  array (
    1 => 
    array (
      'id' => 1,
      'nom' => 'Yusuf Chauffeur',
      'mot_de_passe' => 'yusuf',
    ),
  ),
  'courses' => 
  array (
    1 => 
    array (
      'id' => 1,
      'passager_id' => 1,
      'depart' => 'Pikine Nord',
      'arrivee' => 'Thiaroye Yeumbeul',
      'statut' => 'Terminée',
      'chauffeur_id' => 1,
      'prix' => 2450,
      'date' => '2026-07-07',
    ),
    2 => 
    array (
      'id' => 2,
      'passager_id' => 1,
      'depart' => 'Malika Plage',
      'arrivee' => 'Place du souvenir',
      'statut' => 'Terminée',
      'chauffeur_id' => 1,
      'prix' => 6200,
      'date' => '2026-07-07',
    ),
    3 => 
    array (
      'id' => 3,
      'passager_id' => 2,
      'depart' => 'Gare TER',
      'arrivee' => 'Mbao',
      'statut' => 'Terminée',
      'chauffeur_id' => 1,
      'prix' => 3400,
      'date' => '2026-07-07',
    ),
    4 => 
    array (
      'id' => 4,
      'passager_id' => 1,
      'depart' => 'Pikine, tally boubess',
      'arrivee' => 'Foire',
      'statut' => 'Terminée',
      'chauffeur_id' => 1,
      'prix' => 2500,
      'date' => '2026-07-07',
    ),
    5 => 
    array (
      'id' => 5,
      'passager_id' => 1,
      'depart' => 'pikine',
      'arrivee' => 'thiaroye',
      'statut' => 'Terminée',
      'chauffeur_id' => 1,
      'prix' => 5083,
      'date' => '2026-07-07',
    ),
  ),
);
