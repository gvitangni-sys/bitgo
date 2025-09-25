<?php
// includes/transaction-handler.php

function createTransaction($userId, $type, $cryptoAmount, $cryptoCurrency, $fiatAmount, $withdrawalCode = null) {
    $pdo = getPDOConnection();
    
    try {
        $exchangeRate = getExchangeRate($cryptoCurrency, 'XOF');
        $fee = $fiatAmount * 0.02; // Frais de 2%
        
        $sql = "INSERT INTO transactions (user_id, transaction_type, crypto_amount, 
                 crypto_currency, fiat_amount, fiat_currency, exchange_rate, 
                 transaction_fee, withdrawal_code, status) 
                VALUES (?, ?, ?, ?, ?, 'XOF', ?, ?, ?, 'pending')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId, $type, $cryptoAmount, $cryptoCurrency, $fiatAmount, $exchangeRate, $fee, $withdrawalCode]);
        
        return $pdo->lastInsertId();
    } catch (Exception $e) {
        error_log("Transaction error: " . $e->getMessage());
        return false;
    }
}

function getTransactionsByUser($userId, $limit = 10) {
    $pdo = getPDOConnection();
    $sql = "SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $limit]);
    return $stmt->fetchAll();
}

function validateWithdrawalCode($code) {
    $pdo = getPDOConnection();
    
    // Vérifier si la table existe, sinon la créer
    $tableExists = $pdo->query("SHOW TABLES LIKE 'withdrawal_codes'")->rowCount() > 0;
    if (!$tableExists) {
        $pdo->exec("CREATE TABLE withdrawal_codes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(10) UNIQUE,
            transaction_id INT,
            expiration_date DATETIME,
            is_used BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        return false;
    }
    
    $sql = "SELECT * FROM withdrawal_codes WHERE code = ? AND is_used = 0 AND expiration_date > NOW()";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$code]);
    $withdrawal = $stmt->fetch();
    
    return $withdrawal !== false;
}