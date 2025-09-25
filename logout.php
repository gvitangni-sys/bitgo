<?php
// logout.php
require_once __DIR__ . '/config/config.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Valider le token CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCSRFToken($_POST['csrf_token'])) {
    // Détruire complètement la session
    $_SESSION = [];
    
    // Supprimer le cookie de session
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
}

// Rediriger vers la page d'accueil
header("Location: " . BASE_URL . "index.php");
exit();