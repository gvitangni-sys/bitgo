<?php
// includes/auth.php


function attemptLogin($email, $password) {
    $user = getUserByEmail($email);
    
    if (!$user) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    if (!$user['verified']) {
        return ['success' => false, 'message' => 'Please verify your email first'];
    }
    
    // TOUS les utilisateurs vont vers autenticator.php pour configurer Google Auth
    $_SESSION['pending_user_id'] = $user['id'];
    
    return ['success' => true, 'requires_2fa' => true, 'user' => $user];
}

function logout() {
    $_SESSION = [];
    session_destroy();
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && 
           hash_equals($_SESSION['csrf_token'], $token) &&
           (time() - $_SESSION['csrf_token_time']) < CSRF_TOKEN_EXPIRE;
}

// Fonction pour vérifier le code 2FA
function verify2FACode($userId, $code) {
    $user = getUserById($userId);
    
    if (!$user || empty($user['google2fa_secret'])) {
        return false;
    }
    
    // Vérifier le code avec Google2FA
    require_once __DIR__ . '/Google2FAService.php';
    $google2fa = new Google2FAService();
    
    return $google2fa->verifyCode($user['google2fa_secret'], $code);
}

// Fonction pour générer des codes de secours
function generateBackupCodes($count = 10) {
    $codes = [];
    for ($i = 0; $i < $count; $i++) {
        $codes[] = bin2hex(random_bytes(5)); // Génère des codes de 10 caractères hexadécimaux
    }
    return $codes;
}

// Fonction pour obtenir l'email de l'utilisateur
function getUserEmail($userId) {
    $pdo = getPDOConnection();
    $sql = "SELECT email FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    return $user ? $user['email'] : '';
}

// Fonction pour activer/désactiver la 2FA
function toggle2FA($userId, $enable = true) {
    $pdo = getPDOConnection();
    
    if ($enable) {
        // Activer la 2FA
        $sql = "UPDATE users SET two_factor_enabled = 1 WHERE id = ?";
    } else {
        // Désactiver la 2FA
        $sql = "UPDATE users SET two_factor_enabled = 0, google2fa_secret = NULL WHERE id = ?";
    }
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$userId]);
}

// Fonction pour vérifier si un utilisateur a la 2FA activée
function has2FAEnabled($userId) {
    $user = getUserById($userId);
    return $user && !empty($user['google2fa_secret']) && $user['two_factor_enabled'];
}

// Fonction pour définir le secret 2FA pour un utilisateur
function set2FASecret($userId, $secret) {
    $pdo = getPDOConnection();
    
    $sql = "UPDATE users SET google2fa_secret = ?, two_factor_enabled = 1 WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$secret, $userId]);
}

// Fonction pour obtenir le secret 2FA d'un utilisateur
function get2FASecret($userId) {
    $user = getUserById($userId);
    return $user ? $user['google2fa_secret'] : null;
}

// Fonction pour compléter le processus de connexion après vérification 2FA
function complete2FALogin($userId) {
    $user = getUserById($userId);
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['account_type'] = $user['account_type'];
        $_SESSION['requires_2fa'] = false;
        unset($_SESSION['pending_user_id']);
        
        return true;
    }
    
    return false;
}

// Fonction pour vérifier si l'utilisateur a besoin de 2FA
function requires2FA($userId) {
    $user = getUserById($userId);
    return $user && !empty($user['google2fa_secret']) && $user['two_factor_enabled'];
}

// Fonction pour initialiser la session 2FA
function init2FASession($userId) {
    $_SESSION['pending_user_id'] = $userId;
    return true;
}