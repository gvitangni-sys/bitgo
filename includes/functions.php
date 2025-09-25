<?php
// includes/functions.php

// Inclure le fichier database.php qui contient getPDOConnection()
require_once __DIR__ . '/database.php';

// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Définir BASE_URL si non définie


function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function generateWalletAddress() {
    $chars = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
    $address = '1';
    for ($i = 0; $i < 33; $i++) {
        $address .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $address;
}

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function redirect($url, $statusCode = 303) {
    header('Location: ' . $url, true, $statusCode);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(BASE_URL . 'login.php');
    }
}

function getCurrentUser() {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    
    $pdo = getPDOConnection();
    $sql = "SELECT id, email, account_type, company, wallet_address, verified FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]);
    
    return $stmt->fetch();
}


// pour le dashboard

function getTotalTransactions($userId) {
    $pdo = getPDOConnection();
    $sql = "SELECT COUNT(*) as count FROM transactions WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

function getPendingTransactions($userId) {
    $pdo = getPDOConnection();
    $sql = "SELECT COUNT(*) as count FROM transactions WHERE user_id = ? AND status = 'pending'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

function getCompletedTransactions($userId) {
    $pdo = getPDOConnection();
    $sql = "SELECT COUNT(*) as count FROM transactions WHERE user_id = ? AND status = 'completed'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

function getRecentTransactions($userId, $limit = 5) {
    $pdo = getPDOConnection();
    $sql = "SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $limit]);
    return $stmt->fetchAll();
}

// Enregistre le token de vérification pour un utilisateur
function saveVerificationToken($email, $token) {
    $pdo = getPDOConnection();
    // Met à jour uniquement la colonne 'verification_token'
    $sql = "UPDATE users SET verification_token = ? WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$token, $email]);
}
?>