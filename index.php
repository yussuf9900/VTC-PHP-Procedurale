<?php
session_start();
require_once dirname(__FILE__) . '/controller/course_controller.php';
require_once dirname(__FILE__) . '/controller/chauffeur_controller.php';
require_once dirname(__FILE__) . '/utils/format.php';

$message = '';
$message_type = '';

if (isset($_GET['action']) && $_GET['action'] === 'deconnexion') {
    session_destroy();
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'connexion_passager') {
            $_SESSION['role'] = 'passager';
            $_SESSION['passager_id'] = 1;
            header('Location: index.php');
            exit;
        }
        if ($_POST['action'] === 'connexion_chauffeur') {
            $mot_de_passe = $_POST['mot_de_passe'] ?? '';
            $auth = gerer_connexion_chauffeur($mot_de_passe);
            if ($auth['success']) {
                $_SESSION['role'] = 'chauffeur';
                $_SESSION['chauffeur_id'] = $auth['chauffeur_id'];
                header('Location: index.php');
                exit;
            } else {
                $message = $auth['message'];
                $message_type = 'error';
            }
        }
        if ($_POST['action'] === 'commander' && isset($_SESSION['role']) && $_SESSION['role'] === 'passager') {
            $depart = $_POST['depart'] ?? '';
            $arrivee = $_POST['arrivee'] ?? '';
            $prix = rand(15, 60);
            $res = gerer_commande_course($_SESSION['passager_id'], $depart, $arrivee, $prix);
            $message = $res['message'];
            $message_type = $res['success'] ? 'success' : 'error';
        }
        if ($_POST['action'] === 'accepter' && isset($_SESSION['role']) && $_SESSION['role'] === 'chauffeur') {
            $course_id = (int)($_POST['course_id'] ?? 0);
            $res = gerer_acceptation_course($course_id, $_SESSION['chauffeur_id']);
            $message = $res['message'];
            $message_type = $res['success'] ? 'success' : 'error';
        }
        if ($_POST['action'] === 'terminer' && isset($_SESSION['role']) && $_SESSION['role'] === 'chauffeur') {
            $course_id = (int)($_POST['course_id'] ?? 0);
            $res = gerer_cloture_course($course_id, $_SESSION['chauffeur_id']);
            $message = $res['message'];
            $message_type = $res['success'] ? 'success' : 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VTC Réservation - Voyagez en toute simplicité</title>
    <meta name="description" content="Application de réservation de VTC moderne en PHP procédural. Commandez une course ou acceptez des trajets.">
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <header>
        <div class="logo">VTC Connect</div>
        <?php if (isset($_SESSION['role'])): ?>
            <div class="nav-links">
                <span class="user-info">Connecté en tant que <strong><?php echo ucfirst($_SESSION['role']); ?></strong></span>
                <a href="index.php?action=deconnexion" class="btn-secondary" style="height: 38px; display: inline-flex; align-items: center; border-radius: 8px;">Se déconnecter</a>
            </div>
        <?php endif; ?>
    </header>

    <main class="main-content">
        <?php if (!isset($_SESSION['role'])): ?>
            <div class="role-selector-container">
                <div class="card-role-select">
                    <h1 class="card-title" style="text-align: center; font-size: 1.8rem; margin-bottom: 2rem;">Choisissez votre espace de connexion</h1>
                    
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <div class="role-options">
                        <div class="role-btn" onclick="document.getElementById('passager-form').submit();">
                            <h3>Espace Passager</h3>
                            <p>Commandez un VTC en quelques clics</p>
                            <form id="passager-form" method="POST" style="display:none;">
                                <input type="hidden" name="action" value="connexion_passager">
                            </form>
                        </div>
                        <div class="role-btn" onclick="document.getElementById('chauffeur-login-section').style.display='block';">
                            <h3>Espace Chauffeur</h3>
                            <p>Gérez vos trajets et suivez vos gains</p>
                        </div>
                    </div>

                    <div id="chauffeur-login-section" style="display: <?php echo ($message_type === 'error') ? 'block' : 'none'; ?>; margin-top: 2.5rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
                        <h2 class="card-title">Connexion Chauffeur</h2>
                        <form method="POST">
                            <input type="hidden" name="action" value="connexion_chauffeur">
                            <div class="form-group">
                                <label for="mot_de_passe">Mot de passe de sécurité</label>
                                <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control" placeholder="Entrez le mot de passe" required>
                            </div>
                            <button type="submit" class="btn-primary">Se connecter</button>
                        </form>
                    </div>
                </div>
            </div>

        <?php elseif ($_SESSION['role'] === 'passager'): ?>
            <div class="map-container">
                <div class="map-road-1"></div>
                <div class="map-road-2"></div>
                <div class="map-pin pin-departure"></div>
                <div class="map-pin pin-arrival"></div>
            </div>

            <div class="app-overlay">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>" style="width: 420px; margin-top: 2rem;">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="card-booking">
                    <h2 class="card-title" style="margin-top: 0;">Commander une course</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="commander">
                        <div class="form-group">
                            <label for="depart">Lieu de départ</label>
                            <input type="text" name="depart" id="depart" class="form-control" placeholder="Entrez le départ" required>
                        </div>
                        <div class="form-group">
                            <label for="arrivee">Lieu d'arrivée</label>
                            <input type="text" name="arrivee" id="arrivee" class="form-control" placeholder="Entrez la destination" required>
                        </div>
                        <button type="submit" class="btn-primary">Rechercher un chauffeur</button>
                    </form>
                </div>

                <div class="bottom-container">
                    <div class="card-bottom">
                        <h2 class="card-title">Estimation Tarifaire</h2>
                        <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 1.5rem;">Nos tarifs sont fixes pour chaque trajet simulé, calculés de manière équitable.</p>
                        <div style="background: rgba(255, 255, 255, 0.02); border: 1px dashed var(--border-color); padding: 1.2rem; border-radius: 8px; text-align: center;">
                            <span style="font-size: 0.9rem; color: var(--text-muted);">Tarif forfaitaire moyen</span>
                            <div style="font-size: 2rem; font-weight: 700; color: var(--accent); margin-top: 0.5rem;">15.00€ - 60.00€</div>
                        </div>
                    </div>

                    <div class="card-bottom">
                        <h2 class="card-title">Historique des courses</h2>
                        <div style="max-height: 180px; overflow-y: auto;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Départ</th>
                                        <th>Arrivée</th>
                                        <th>Tarif</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $courses = obtenir_toutes_courses();
                                    if (empty($courses)): 
                                    ?>
                                        <tr>
                                            <td colspan="5" style="text-align: center; color: var(--text-muted);">Aucune course pour le moment.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach (array_reverse($courses) as $c): ?>
                                            <tr>
                                                <td>#<?php echo $c['id']; ?></td>
                                                <td><?php echo htmlspecialchars($c['depart']); ?></td>
                                                <td><?php echo htmlspecialchars($c['arrivee']); ?></td>
                                                <td><strong><?php echo formater_prix($c['prix']); ?></strong></td>
                                                <td>
                                                    <?php 
                                                    $badge_class = 'badge-attente';
                                                    if ($c['statut'] === 'En cours') $badge_class = 'badge-cours';
                                                    if ($c['statut'] === 'Terminée') $badge_class = 'badge-terminee';
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $c['statut']; ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($_SESSION['role'] === 'chauffeur'): ?>
            <div class="map-container">
                <div class="map-road-1"></div>
                <div class="map-road-2"></div>
                <div class="map-pin pin-departure"></div>
                <div class="map-pin pin-arrival"></div>
            </div>

            <div class="app-overlay">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>" style="width: 100%; box-sizing: border-box; margin-top: 1rem;">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="chauffeur-grid">
                    <div class="card-chauffeur-main">
                        <div>
                            <h2 class="card-title" style="margin-top: 0; font-size: 1.4rem;">Course Active & Propositions</h2>
                            
                            <?php 
                            $mes_courses = obtenir_courses_chauffeur($_SESSION['chauffeur_id']);
                            $courses_en_cours = array_filter($mes_courses, function($c) { return $c['statut'] === 'En cours'; });
                            
                            if (!empty($courses_en_cours)): 
                                $c_active = reset($courses_en_cours);
                            ?>
                                <div class="active-ride-proposal">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                        <span class="badge badge-cours">En cours</span>
                                        <strong>#<?php echo $c_active['id']; ?></strong>
                                    </div>
                                    <p style="margin: 0.5rem 0;"><strong>Départ:</strong> <?php echo htmlspecialchars($c_active['depart']); ?></p>
                                    <p style="margin: 0.5rem 0;"><strong>Arrivée:</strong> <?php echo htmlspecialchars($c_active['arrivee']); ?></p>
                                    <p style="margin: 0.5rem 0; font-size: 1.2rem; color: #FFFFFF;"><strong>Tarif:</strong> <?php echo formater_prix($c_active['prix']); ?></p>
                                    
                                    <div class="chauffeur-buttons">
                                        <form method="POST" style="width: 100%;">
                                            <input type="hidden" name="action" value="terminer">
                                            <input type="hidden" name="course_id" value="<?php echo $c_active['id']; ?>">
                                            <button type="submit" class="btn-chauffeur-decline" style="width: 100%; background: #EF4444; border-color: #EF4444; color: white;">Clôturer la course</button>
                                        </form>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php 
                                $dispo = obtenir_courses_disponibles();
                                if (empty($dispo)): 
                                ?>
                                    <p style="color: var(--text-muted); margin: 2rem 0; text-align: center;">Aucune proposition en attente de chauffeur.</p>
                                <?php else: 
                                    $c_dispo = reset($dispo);
                                ?>
                                    <div class="active-ride-proposal">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                            <span class="badge badge-attente">Proposition disponible</span>
                                            <strong>#<?php echo $c_dispo['id']; ?></strong>
                                        </div>
                                        <p style="margin: 0.5rem 0;"><strong>Départ:</strong> <?php echo htmlspecialchars($c_dispo['depart']); ?></p>
                                        <p style="margin: 0.5rem 0;"><strong>Arrivée:</strong> <?php echo htmlspecialchars($c_dispo['arrivee']); ?></p>
                                        <p style="margin: 0.5rem 0; font-size: 1.2rem; color: #FFFFFF;"><strong>Tarif proposé:</strong> <?php echo formater_prix($c_dispo['prix']); ?></p>
                                        
                                        <div class="chauffeur-buttons">
                                            <form method="POST" style="flex: 1;">
                                                <input type="hidden" name="action" value="accepter">
                                                <input type="hidden" name="course_id" value="<?php echo $c_dispo['id']; ?>">
                                                <button type="submit" class="btn-chauffeur-accept">Accepter</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card-chauffeur-stats">
                        <h2 class="card-title" style="margin-top: 0;">Tableau de bord Chauffeur</h2>
                        <p style="color: var(--text-muted); margin-bottom: 0;">Gains cumulés aujourd'hui :</p>
                        <div class="gains-value">
                            <?php echo formater_prix(obtenir_gains_chauffeur($_SESSION['chauffeur_id'])); ?>
                        </div>
                        <span style="font-size: 0.85rem; color: #10B981; font-weight: 500;">Paiements garantis par VTC Connect</span>
                        
                        <div style="margin-top: 3rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
                            <h3 style="font-size: 1rem; margin-bottom: 1rem; color: #FFFFFF;">Historique personnel</h3>
                            <div style="max-height: 120px; overflow-y: auto;">
                                <table style="font-size: 0.85rem;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Trajet</th>
                                            <th>Gains</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if (empty($mes_courses)): 
                                        ?>
                                            <tr>
                                                <td colspan="4" style="text-align: center; color: var(--text-muted);">Aucune course.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach (array_reverse($mes_courses) as $c): ?>
                                                <tr>
                                                    <td>#<?php echo $c['id']; ?></td>
                                                    <td>De <?php echo htmlspecialchars(substr($c['depart'], 0, 10)); ?>...</td>
                                                    <td><?php echo formater_prix($c['prix']); ?></td>
                                                    <td><?php echo htmlspecialchars($c['statut']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
