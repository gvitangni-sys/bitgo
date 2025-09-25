<?php
// includes/database.php
function getPDOConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Une erreur de connexion à la base de données est survenue.");
        }
    }
    
    return $pdo;
}

function createUser($email, $password, $accountType = 'personal', $company = null) {
    $pdo = getPDOConnection();
    
    try {
        $pdo->beginTransaction();
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $verificationToken = generateToken();
        $walletAddress = generateWalletAddress();
        
        // Insérer l'utilisateur
        $sql = "INSERT INTO users (email, password, account_type, company, verification_token, wallet_address, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $hashedPassword, $accountType, $company, $verificationToken, $walletAddress]);
        
        $userId = $pdo->lastInsertId();
        
        // Créer le portefeuille associé avec la même adresse
        createWallet($userId, $walletAddress, 0.0);
        
        $pdo->commit();
        return $userId;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Erreur lors de la création de l'utilisateur : " . $e->getMessage());
        return false;
    }
}

function getUserByEmail($email) {
    $pdo = getPDOConnection();
    
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    
    return $stmt->fetch();
}

// CORRIGÉ - cette fonction retourne maintenant le nombre de lignes affectées
function verifyUserEmail($token) {
    $pdo = getPDOConnection();
    
    $sql = "UPDATE users SET verified = 1, verification_token = NULL, 
            email_verified_at = NOW() 
            WHERE verification_token = ? AND verified = 0";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token]);
    
    return $stmt->rowCount() > 0;
}

// Récupère l'utilisateur par token de vérification
function getUserByVerificationToken($token) {
    $pdo = getPDOConnection();
    
    $sql = "SELECT * FROM users WHERE verification_token = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token]);
    
    return $stmt->fetch();
}

// NOUVELLES FONCTIONS AJOUTÉES

// Récupère le solde du portefeuille d'un utilisateur
function getWalletBalance($userId) {
    $pdo = getPDOConnection();
    
    $sql = "SELECT balance FROM wallets WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    
    $result = $stmt->fetch();
    return $result ? (float)$result['balance'] : 0.0;
}

// Fonction utilitaire pour obtenir un utilisateur par son ID
function getUserById($userId) {
    $pdo = getPDOConnection();
    
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    
    return $stmt->fetch();
}

// Fonction pour mettre à jour le solde du portefeuille
function updateWalletBalance($userId, $newBalance) {
    $pdo = getPDOConnection();
    
    $sql = "UPDATE wallets SET balance = ?, updated_at = NOW() WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    
    return $stmt->execute([$newBalance, $userId]);
}

// Fonction pour créer un portefeuille lors de la création d'un utilisateur
function createWallet($userId, $walletAddress, $initialBalance = 0.0) {
    $pdo = getPDOConnection();
    
    $sql = "INSERT INTO wallets (user_id, wallet_address, balance, created_at) 
            VALUES (?, ?, ?, NOW())";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$userId, $walletAddress, $initialBalance]);
}

// Fonction pour vérifier si un email existe déjà
function emailExists($email) {
    $pdo = getPDOConnection();
    
    $sql = "SELECT COUNT(*) as count FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    
    $result = $stmt->fetch();
    return $result['count'] > 0;
}

// Fonction pour mettre à jour les informations de l'utilisateur
function updateUser($userId, $data) {
    $pdo = getPDOConnection();
    
    $fields = [];
    $values = [];
    
    foreach ($data as $field => $value) {
        $fields[] = "$field = ?";
        $values[] = $value;
    }
    
    $values[] = $userId;
    $sql = "UPDATE users SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($values);
}
?>