<?php
// includes/init-2fa.php

// Ne pas démarrer une nouvelle session si elle existe déjà
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';

// Vérifier que la requête est bien une requête POST avec l'action attendue
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'init_2fa') {
    
    // Vérifier si l'utilisateur est connecté (soit via user_id, soit via pending_user_id)
    if (!isset($_SESSION['pending_user_id'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Non authentifié']);
        exit;
    }
    
    $user_id = $_SESSION['pending_user_id'];
    
    // Vérifier que l'utilisateur existe
    $user = getUserById($user_id);
    if (!$user) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé']);
        exit;
    }
    
    // Générer un secret 2FA si l'utilisateur n'en a pas encore
    if (empty($user['google2fa_secret'])) {
        require_once __DIR__ . '/Google2FAService.php';
        $google2fa = new Google2FAService();
        $secret = $google2fa->generateSecret();
        
        // Mettre à jour la base de données
        $pdo = getPDOConnection();
        $sql = "UPDATE users SET google2fa_secret = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$secret, $user_id]);
    }
    
    // Assurez-vous que pending_user_id est défini pour autenticator-2fa.php
    $_SESSION['pending_user_id'] = $user_id;
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Session 2FA initialisée']);
    exit;
}

// Si la requête n'est pas valide
header('Content-Type: application/json');
echo json_encode(['success' => false, 'message' => 'Requête invalide']);
exit;