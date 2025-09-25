<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// config/config.php

// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Configuration de l'application - CORRIGÉ
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'];
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
// Supprimer le double slash si nécessaire
$baseUrl = $protocol . $host . $scriptPath . '/';
$baseUrl = str_replace('//', '/', $baseUrl);
$baseUrl = str_replace(':/', '://', $baseUrl);

define('BASE_URL', $baseUrl);
define('SITE_NAME', 'BitGO');
define('SITE_EMAIL', 'noreply@bitgo.com');

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'bitgo_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuration SMTP pour PHPMailer
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'gvitangni@gmail.com');
define('SMTP_PASSWORD', 'd r u a k k p e m n g x j h t j');
define('SMTP_SECURE', 'tls');
define('SMTP_AUTH', true);

// Configuration de sécurité
define('CSRF_TOKEN_EXPIRE', 3600); // 1 heure
define('VERIFICATION_TOKEN_EXPIRE', 86400); // 24 heures

// Chemins importants - CORRIGÉ pour la nouvelle structure
define('ROOT_PATH', realpath(__DIR__ . '/../') . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('PUBLIC_PATH', ROOT_PATH . 'public/');
define('VENDOR_PATH', ROOT_PATH . 'vendor/');

// Inclure l'autoloader de Composer
if (file_exists(VENDOR_PATH . 'autoload.php')) {
    require_once VENDOR_PATH . 'autoload.php';
}

// Inclure les fonctions essentielles
require_once INCLUDES_PATH . 'functions.php';
require_once INCLUDES_PATH . 'database.php';
require_once INCLUDES_PATH . 'auth.php';
require_once INCLUDES_PATH . 'mailer.php';

// Initialiser la connexion à la base de données
$pdo = getPDOConnection();

// Générer un token CSRF s'il n'existe pas ou s'il a expiré
if (empty($_SESSION['csrf_token']) || empty($_SESSION['csrf_token_time']) || 
    (time() - $_SESSION['csrf_token_time']) > CSRF_TOKEN_EXPIRE) {
    $_SESSION['csrf_token'] = generateToken();
    $_SESSION['csrf_token_time'] = time();
}
?>