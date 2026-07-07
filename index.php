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
            $prix = rand(2000, 7500);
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
    <title><?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'chauffeur') ? 'VTC Driver - Tableau de bord' : 'VTC App - Voyagez en toute simplicité'; ?></title>
    <meta name="description" content="Application de réservation de VTC moderne en PHP procédural. Commandez une course ou acceptez des trajets.">
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <?php 
            if (isset($_SESSION['role'])) {
                echo ($_SESSION['role'] === 'chauffeur') ? '🚖 VTC Driver' : '🚖 VTC App';
            } else {
                echo '🚖 VTC Connect';
            }
            ?>
        </div>
        <?php if (isset($_SESSION['role'])): ?>
            <div class="nav-links">
                <a href="index.php?action=deconnexion" class="logout-link">Déconnexion</a>
                <div class="profile-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 14c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" fill="currentColor"/>
                        <circle cx="12" cy="9" r="3" fill="currentColor"/>
                    </svg>
                </div>
            </div>
        <?php endif; ?>
    </header>

    <main class="main-content">
        <?php if (!isset($_SESSION['role'])): ?>
            <div class="role-selector-container">
                <div class="card-role-select">
                    <h1 class="login-title">Choisissez votre espace de connexion</h1>
                    
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <div class="role-options">
                        <div class="role-btn" onclick="document.getElementById('passager-form').submit();">
                            <div class="role-icon">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" fill="currentColor"/>
                                </svg>
                            </div>
                            <h3>Espace Passager</h3>
                            <p>Commandez un VTC en quelques clics</p>
                            <form id="passager-form" method="POST" style="display:none;">
                                <input type="hidden" name="action" value="connexion_passager">
                            </form>
                        </div>
                        <div class="role-btn" onclick="document.getElementById('chauffeur-login-section').style.display='block';">
                            <div class="role-icon">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z" fill="currentColor"/>
                                </svg>
                            </div>
                            <h3>Espace Chauffeur</h3>
                            <p>Gérez vos trajets et suivez vos gains</p>
                        </div>
                    </div>

                    <div id="chauffeur-login-section" style="display: <?php echo ($message_type === 'error') ? 'block' : 'none'; ?>; margin-top: 2.5rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
                        <h2 class="card-title" style="margin-top:0;">Connexion Chauffeur</h2>
                        <form method="POST">
                            <input type="hidden" name="action" value="connexion_chauffeur">
                            <div class="form-group-input">
                                <input type="password" name="mot_de_passe" id="mot_de_passe" class="custom-input" placeholder="Entrez le mot de passe (yusuf)" required>
                            </div>
                            <button type="submit" class="btn-primary-new" style="margin-top: 1rem; width: 100%;">Se connecter</button>
                        </form>
                    </div>
                </div>
            </div>

        <?php elseif ($_SESSION['role'] === 'passager'): ?>
            <div class="map-container-new">
                <div class="map-dot-pulse"></div>
            </div>

            <div class="app-overlay">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="card-booking">
                    <h2 class="card-title">Où allez-vous ?</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="commander">
                        <div class="input-field-container">
                            <span class="input-icon-left dep-icon"></span>
                            <input type="text" name="depart" placeholder="Gare TER" required class="custom-input" value="<?php echo isset($_POST['depart']) ? htmlspecialchars($_POST['depart']) : ''; ?>">
                        </div>
                        <div class="input-field-container">
                            <span class="input-icon-left arr-icon"></span>
                            <input type="text" name="arrivee" placeholder="Mbao" required class="custom-input" value="<?php echo isset($_POST['arrivee']) ? htmlspecialchars($_POST['arrivee']) : ''; ?>">
                        </div>
                        <button type="submit" class="btn-primary-new">Estimer et Commander</button>
                    </form>
                </div>

                <div class="history-section">
                    <div class="history-header">
                        <div class="history-title-group">
                            <h2 class="history-title">Historique récent</h2>
                            <p class="history-subtitle">Vos derniers trajets en un coup d'œil.</p>
                        </div>
                        <a href="#" class="view-all-link">Voir tout</a>
                    </div>
                    <div class="history-cards-container">
                        <?php 
                        $all_courses = obtenir_toutes_courses();
                        $completed_courses = array_filter($all_courses, function($c) {
                            return $c['statut'] === 'Terminée' && $c['passager_id'] == 1;
                        });
                        $recent_courses = array_slice(array_reverse($completed_courses), 0, 2);
                        
                        if (empty($recent_courses)):
                        ?>
                            <div class="no-history">Aucun trajet récent.</div>
                        <?php else: ?>
                            <?php foreach ($recent_courses as $c): 
                                
                                $date_str = $c['date'];
                                if ($c['id'] == 1) {
                                    $date_str = "Hier, 18:45";
                                } elseif ($c['id'] == 2) {
                                    $date_str = "24 Oct, 08:12";
                                } else {
                                    $date_str = date('d M, H:i', strtotime($c['date']));
                                }
                                $class_car = ($c['prix'] > 5000) ? 'Business Class' : 'Standard Sedan';
                            ?>
                                <div class="trip-card">
                                    <div class="trip-left">
                                        <div class="trip-car-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z" fill="currentColor"/>
                                            </svg>
                                        </div>
                                        <div class="trip-details">
                                            <span class="trip-date"><?php echo $date_str; ?></span>
                                            <span class="trip-route"><?php echo htmlspecialchars($c['depart']); ?> → <?php echo htmlspecialchars($c['arrivee']); ?></span>
                                            <span class="trip-car-class"><?php echo $class_car; ?></span>
                                        </div>
                                    </div>
                                    <div class="trip-right">
                                        <span class="trip-badge">PAYÉ</span>
                                        <span class="trip-price"><?php echo formater_prix($c['prix']); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php elseif ($_SESSION['role'] === 'chauffeur'): ?>
            <div class="map-container-new"></div>
            
            <div class="app-overlay">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <h1 class="dashboard-main-title">Tableau de bord</h1>

                <div class="chauffeur-grid-new">
                    
                    <div class="chauffeur-column-left">
                        <?php 
                        $mes_courses = obtenir_courses_chauffeur($_SESSION['chauffeur_id']);
                        $courses_en_cours = array_filter($mes_courses, function($c) { return $c['statut'] === 'En cours'; });
                        
                        if (!empty($courses_en_cours)): 
                            $c_active = reset($courses_en_cours);
                        ?>
                            
                            <div class="card-proposal active-ride">
                                <div class="proposal-header">
                                    <span class="badge-proposal active-badge">COURSE ACTIVE</span>
                                    <span class="proposal-price"><?php echo formater_prix($c_active['prix']); ?></span>
                                </div>
                                <h2 class="proposal-title">Course en cours !</h2>
                                
                                <div class="itinerary-container">
                                    <div class="itinerary-line-group">
                                        <span class="itinerary-dot dep-dot"></span>
                                        <span class="itinerary-dashed-line"></span>
                                        <span class="itinerary-dot arr-dot"></span>
                                    </div>
                                    <div class="itinerary-details">
                                        <div class="itinerary-point">
                                            <span class="point-label">POINT A (DÉPART)</span>
                                            <span class="point-value"><?php echo htmlspecialchars($c_active['depart']); ?></span>
                                        </div>
                                        <div class="itinerary-point">
                                            <span class="point-label">POINT B (ARRIVÉE)</span>
                                            <span class="point-value"><?php echo htmlspecialchars($c_active['arrivee']); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="proposal-actions">
                                    <form method="POST" style="width: 100%;">
                                        <input type="hidden" name="action" value="terminer">
                                        <input type="hidden" name="course_id" value="<?php echo $c_active['id']; ?>">
                                        <button type="submit" class="btn-finish-ride">
                                            <span class="btn-icon">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                                                    <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Clôturer la course
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php 
                            $dispo = obtenir_courses_disponibles();
                            if (empty($dispo)): 
                            ?>
                                
                                <div class="card-proposal no-proposals">
                                    <p class="no-proposals-text">Aucune proposition en attente.</p>
                                </div>
                            <?php else: 
                                $c_dispo = reset($dispo);
                                $distance = number_format($c_dispo['prix'] / 166.6, 0); 
                                if ($distance == 0) $distance = 15;
                            ?>
                                
                                <div class="card-proposal pending-ride">
                                    <div class="proposal-header">
                                        <span class="badge-proposal pending-badge">NOUVELLE PROPOSITION</span>
                                        <div class="price-group">
                                            <span class="proposal-price"><?php echo formater_prix($c_dispo['prix']); ?></span>
                                            <span class="proposal-subprice">Estimé (<?php echo $distance; ?>km)</span>
                                        </div>
                                    </div>
                                    <h2 class="proposal-title">Course disponible !</h2>
                                    
                                    <div class="itinerary-container">
                                        <div class="itinerary-line-group">
                                            <span class="itinerary-dot dep-dot"></span>
                                            <span class="itinerary-dashed-line"></span>
                                            <span class="itinerary-dot arr-dot"></span>
                                        </div>
                                        <div class="itinerary-details">
                                            <div class="itinerary-point">
                                                <span class="point-label">POINT A (DÉPART)</span>
                                                <span class="point-value"><?php echo htmlspecialchars($c_dispo['depart']); ?></span>
                                            </div>
                                            <div class="itinerary-point">
                                                <span class="point-label">POINT B (ARRIVÉE)</span>
                                                <span class="point-value"><?php echo htmlspecialchars($c_dispo['arrivee']); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="proposal-actions">
                                        <form method="POST" style="flex: 1;">
                                            <input type="hidden" name="action" value="accepter">
                                            <input type="hidden" name="course_id" value="<?php echo $c_dispo['id']; ?>">
                                            <button type="submit" class="btn-accept-ride">
                                                <span class="btn-icon">
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                                                        <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>
                                                Accepter
                                            </button>
                                        </form>
                                        
                                        <button type="button" class="btn-ignore-ride" onclick="location.reload();">
                                            <span class="btn-icon">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                                                    <path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Ignorer
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    
                    <div class="chauffeur-column-right">
                        
                        <div class="card-gains">
                            <div class="gains-header">
                                <span class="gains-title">MES GAINS DU JOUR</span>
                                <span class="gains-trend-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6h-6z" fill="currentColor"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="gains-amount">
                                <?php echo formater_prix(obtenir_gains_chauffeur($_SESSION['chauffeur_id'])); ?>
                            </div>
                            <div class="gains-trend">
                                <span class="trend-arrow">↑</span> +12% par rapport à hier
                            </div>
                            
                            
                            <div class="gains-bar-chart">
                                <div class="chart-bar bar-1"></div>
                                <div class="chart-bar bar-2"></div>
                                <div class="chart-bar bar-3"></div>
                                <div class="chart-bar bar-4"></div>
                                <div class="chart-bar bar-5 active-bar"></div>
                            </div>
                        </div>

                        
                        <div class="secondary-stats-row">
                            <div class="stat-card">
                                <div class="stat-icon-circle time-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                                        <path d="M12 6v6l4 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-label">Temps en ligne</span>
                                    <span class="stat-value">4h 22min</span>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon-circle rating-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" fill="currentColor"/>
                                    </svg>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-label">Note moyenne</span>
                                    <span class="stat-value">4.92</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
