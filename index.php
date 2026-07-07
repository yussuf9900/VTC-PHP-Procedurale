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
        <div class="logo" id="logo">VTC Connect</div>
        <?php if (isset($_SESSION['role'])): ?>
            <div class="nav-links">
                <span class="user-info">Connecté en tant que <strong><?php echo ucfirst($_SESSION['role']); ?></strong></span>
                <a href="index.php?action=deconnexion" class="btn btn-secondary" id="logout-btn">Se déconnecter</a>
            </div>
        <?php endif; ?>
    </header>

    <main class="container">
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if (!isset($_SESSION['role'])): ?>
            <div class="card">
                <h1 class="card-title" style="text-align: center;">Choisissez votre espace de connexion</h1>
                <div class="role-selector">
                    <div class="role-option" onclick="document.getElementById('passager-form').submit();">
                        <h3>Espace Passager</h3>
                        <p>Commandez un VTC en quelques clics</p>
                        <form id="passager-form" method="POST" style="display:none;">
                            <input type="hidden" name="action" value="connexion_passager">
                        </form>
                    </div>
                    <div class="role-option" onclick="document.getElementById('chauffeur-login-section').style.display='block';">
                        <h3>Espace Chauffeur</h3>
                        <p>Gérez vos trajets et suivez vos gains</p>
                    </div>
                </div>

                <div id="chauffeur-login-section" style="display: <?php echo ($message_type === 'error' && !isset($_SESSION['role'])) ? 'block' : 'none'; ?>; margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
                    <h2 class="card-title">Connexion Chauffeur</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="connexion_chauffeur">
                        <div class="form-group">
                            <label for="mot_de_passe">Mot de passe de sécurité</label>
                            <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control" placeholder="Entrez le mot de passe" required>
                        </div>
                        <button type="submit" class="btn" id="login-chauffeur-btn">Se connecter</button>
                    </form>
                </div>
            </div>

        <?php elseif ($_SESSION['role'] === 'passager'): ?>
            <div class="grid">
                <div class="card">
                    <h2 class="card-title">Commander une course</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="commander">
                        <div class="form-group">
                            <label for="depart">Lieu de départ</label>
                            <input type="text" name="depart" id="depart" class="form-control" placeholder="Ex: Gare de Lyon, Paris" required>
                        </div>
                        <div class="form-group">
                            <label for="arrivee">Lieu d'arrivée</label>
                            <input type="text" name="arrivee" id="arrivee" class="form-control" placeholder="Ex: Aéroport CDG, Roissy" required>
                        </div>
                        <button type="submit" class="btn" id="commander-btn">Rechercher un chauffeur</button>
                    </form>
                </div>

                <div class="card">
                    <h2 class="card-title">Estimation Tarifaire</h2>
                    <p style="color: var(--text-muted);">Nos tarifs sont fixes pour chaque trajet simulé, calculés de manière équitable.</p>
                    <div style="background: rgba(255, 255, 255, 0.02); border: 1px dashed var(--border-color); padding: 1.5rem; border-radius: 8px; text-align: center; margin-top: 2rem;">
                        <span style="font-size: 1.1rem; color: var(--text-main);">Tarif forfaitaire moyen</span>
                        <div style="font-size: 2.2rem; font-weight: 700; color: #34D399; margin-top: 0.5rem;">15.00€ - 60.00€</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">Historique des courses</h2>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Départ</th>
                                <th>Arrivée</th>
                                <th>Tarif</th>
                                <th>Statut</th>
                                <th>Chauffeur</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $courses = obtenir_toutes_courses();
                            if (empty($courses)): 
                            ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: var(--text-muted);">Aucune course pour le moment.</td>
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
                                        <td>
                                            <?php echo $c['chauffeur_id'] ? 'Chauffeur #' . $c['chauffeur_id'] : '<span style="color: var(--text-muted);">En recherche...</span>'; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($_SESSION['role'] === 'chauffeur'): ?>
            <div class="grid">
                <div class="card gains-card">
                    <h2 class="card-title">Tableau de bord Chauffeur</h2>
                    <p style="color: var(--text-muted); margin-bottom: 0;">Gains cumulés aujourd'hui :</p>
                    <div class="gains-value">
                        <?php echo formater_prix(obtenir_gains_chauffeur($_SESSION['chauffeur_id'])); ?>
                    </div>
                    <span style="font-size: 0.85rem; color: #34D399;">Paiements garantis par VTC Connect</span>
                </div>

                <div class="card">
                    <h2 class="card-title">Mes trajets en cours</h2>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Trajet</th>
                                    <th>Prix</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $mes_courses = obtenir_courses_chauffeur($_SESSION['chauffeur_id']);
                                $courses_en_cours = array_filter($mes_courses, function($c) { return $c['statut'] === 'En cours'; });
                                if (empty($courses_en_cours)): 
                                ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; color: var(--text-muted);">Aucun trajet en cours.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($courses_en_cours as $c): ?>
                                        <tr>
                                            <td>#<?php echo $c['id']; ?></td>
                                            <td><strong>De:</strong> <?php echo htmlspecialchars($c['depart']); ?><br><strong>À:</strong> <?php echo htmlspecialchars($c['arrivee']); ?></td>
                                            <td><?php echo formater_prix($c['prix']); ?></td>
                                            <td>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="action" value="terminer">
                                                    <input type="hidden" name="course_id" value="<?php echo $c['id']; ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm" id="terminer-btn-<?php echo $c['id']; ?>">Clôturer</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">Courses disponibles (En attente de chauffeur)</h2>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Départ</th>
                                <th>Arrivée</th>
                                <th>Tarif proposé</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $dispo = obtenir_courses_disponibles();
                            if (empty($dispo)): 
                            ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: var(--text-muted);">Aucune course disponible pour le moment. Réactualisez.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dispo as $c): ?>
                                    <tr>
                                        <td>#<?php echo $c['id']; ?></td>
                                        <td><?php echo htmlspecialchars($c['depart']); ?></td>
                                        <td><?php echo htmlspecialchars($c['arrivee']); ?></td>
                                        <td><strong><?php echo formater_prix($c['prix']); ?></strong></td>
                                        <td>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="accepter">
                                                <input type="hidden" name="course_id" value="<?php echo $c['id']; ?>">
                                                <button type="submit" class="btn btn-success btn-sm" id="accepter-btn-<?php echo $c['id']; ?>">Accepter</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
