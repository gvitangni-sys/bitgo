<?php

// Service Google 2FA pour BitGo
// Nécessite la bibliothèque "pragmarx/google2fa" (composer require pragmarx/google2fa)


require_once __DIR__.'/../vendor/autoload.php';

use PragmaRX\Google2FA\Google2FA;

class Google2FAService {
    private $google2fa;
    
    public function __construct() {
        $this->google2fa = new Google2FA();
    }

    public function generateSecret() {
        return $this->google2fa->generateSecretKey();
    }

    public function getQRCodeUrl($email, $secret) {
        return $this->google2fa->getQRCodeUrl(
            'BitGo Transfer', 
            $email,
            $secret
        );
    }

    public function verifyCode($secret, $code) {
        try {
            return $this->google2fa->verifyKey($secret, $code, 2); // 2 fenêtres de tolérance
        } catch (\Exception $e) {
            error_log("2FA Error: ".$e->getMessage());
            return false;
        }
    }
}