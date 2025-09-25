<?php
// verify_email.php
require_once __DIR__ . '/config/config.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    $_SESSION['error'] = "Token de vérification manquant.";
    header("Location: " . BASE_URL . "register.php");
    exit();
}

// Vérifier et activer l'utilisateur
$success = verifyUserEmail($token);

if ($success) {
    // Récupérer l'utilisateur pour envoyer l'email de bienvenue
    $user = getUserByVerificationToken($token);
    
    if ($user) {
        // Envoyer l'email de bienvenue
        sendWelcomeEmail($user['email'], $user['email']);
        
        $_SESSION['success'] = "✅ Email vérifié avec succès ! Vous pouvez maintenant vous connecter.";
    } else {
        $_SESSION['success'] = "✅ Email vérifié avec succès !";
    }
    
    header("Location: " . BASE_URL . "login.php");
    exit();
} else {
    $_SESSION['error'] = "❌ Lien de vérification invalide ou expiré.";
    header("Location: " . BASE_URL . "register.php");
    exit();
}
?>