# Système de Réservation VTC

Ce projet est une application de réservation de VTC (Voitures de Transport avec Chauffeur) développée en PHP procédural. Elle respecte une architecture découpée en 5 dossiers pour séparer les responsabilités sans utiliser de programmation orientée objet ni de base de données classique.

## Architecture du Projet

Le projet est structuré de la manière suivante :

- **model/** : Contient la structure des données et l'accès direct aux données (stockées dans des tableaux associatifs PHP).
- **view/** : Gère l'affichage pour l'utilisateur (Console ou Web).
- **controller/** : Reçoit les requêtes de la vue, appelle les services adéquats, et retourne les résultats.
- **service/** : Contient les règles métiers de l'application (validation de commande, acceptation de course, calcul des gains).
- **utils/** : Contient des fonctions utilitaires (formatage, gestion de session simplifiée, outils de console ou web).

## Fonctionnalités principales

1. **Espace Passager** : Permet de commander une course en spécifiant obligatoirement un lieu de départ et d'arrivée. Le statut initial de la course est "En attente".
2. **Espace Chauffeur** :
   - Authentification requise avec le mot de passe : **yusuf**
   - Acceptation des courses en attente (le statut passe à "En cours").
   - Clôture des courses en cours (le statut passe à "Terminée").
   - Calcul et affichage des gains journaliers cumulés pour les courses terminées.

## Utilisation et Lancement

Le projet propose deux modes d'interface :

### Version Console
S'exécute en ligne de commande via PHP CLI :
```bash
php console.php
```

### Version Web
Démarrez le serveur de développement PHP intégré :
```bash
php -S localhost:8000
```
Puis ouvrez l'adresse suivante dans votre navigateur :
http://localhost:8000

