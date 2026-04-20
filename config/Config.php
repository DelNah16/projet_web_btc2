<?php
/**
 * Configuration - Revieweo
 */

// Chemin de base
define('BASE_PATH', dirname(dirname(__FILE__)));
define('SITE_URL', 'http://localhost/revieweo/');
define('SITE_NAME', 'Revieweo - Critiques de Films & Cinéma');

// Base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'revieweo');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Rôles utilisateurs
define('ROLE_USER', 'user');
define('ROLE_CRITIC', 'critic');
define('ROLE_ADMIN', 'admin');

define('ROLES', [
    'user' => 'Utilisateur',
    'critic' => 'Critique',
    'admin' => 'Administrateur'
]);

// Paramètres
define('ITEMS_PER_PAGE', 12);
define('RATING_MIN', 0);
define('RATING_MAX', 10);
define('SESSION_TIMEOUT', 3600 * 24 * 7); // 7 jours

// Mode développement
define('DEBUG', true);

if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

date_default_timezone_set('Europe/Paris');
