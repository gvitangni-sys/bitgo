<?php
// includes/resend_verification.php
require_once __DIR__ . '/../config/config.php';

// Démarrer la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Vérifier que la requête est POST et contient un email
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['email'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

// Vérifier que l'email correspond à celui en session
if (!isset($_SESSION['pending_email']) || $_SESSION['pending_email'] !== $email) {
    echo json_encode(['success' => false, 'message' => 'Email mismatch']);
    exit;
}

// Récupérer l'utilisateur
$user = getUserByEmail($email);
if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}

// Vérifier si l'utilisateur est déjà vérifié
if (!empty($user['verified'])) {
    echo json_encode(['success' => false, 'message' => 'User already verified']);
    exit;
}

// Renvoyer l'email de vérification
if (sendVerificationEmail($email, $user['verification_token'])) {
    echo json_encode(['success' => true, 'message' => 'Verification email sent']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to send verification email']);
}