<?php
// config/production.php
// NE JAMAIS PARTAGER CE FICHIER sur GitHub ou publiquement!

// ==================== MODE PRODUCTION ====================
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/error.log');

// ==================== APIS CRYPTO ====================

// 1. BINANCE API (https://www.binance.com/en/my/settings/api-management)
define('BINANCE_API_URL', 'https://api.binance.com/api/v3/');
define('BINANCE_API_KEY', 'votre_clé_api_binance_ici'); // ← À REMPLACER
define('BINANCE_SECRET_KEY', 'votre_secret_binance_ici'); // ← À REMPLACER

// 2. COINBASE API (https://www.coinbase.com/settings/api)
define('COINBASE_API_URL', 'https://api.coinbase.com/v2/');
define('COINBASE_API_KEY', 'votre_clé_api_coinbase_ici'); // ← À REMPLACER
define('COINBASE_API_SECRET', 'votre_secret_coinbase_ici'); // ← À REMPLACER

// 3. API TAUX DE CHANGE (Alternative)
define('EXCHANGERATE_API_URL', 'https://api.exchangerate-api.com/v4/');
define('EXCHANGERATE_API_KEY', 'votre_clé_exchangerate_ici'); // ← À REMPLACER

// ==================== SERVICES SMS ====================

// 4. TWILIO (SMS) - https://www.twilio.com/console
define('TWILIO_SID', 'ACvotre_sid_twilio_ici'); // ← À REMPLACER
define('TWILIO_TOKEN', 'votre_token_twilio_ici'); // ← À REMPLACER
define('TWILIO_PHONE', '+1234567890'); // ← Votre numéro Twilio

// Alternative Africaine: https://www.africastalking.com/
define('AFRICASTALKING_USERNAME', 'votre_username_africastalking');
define('AFRICASTALKING_API_KEY', 'votre_clé_africastalking');

// ==================== SERVICES EMAIL ====================

// 5. SMTP (Emails transactionnels)
define('SMTP_HOST', 'smtp.gmail.com'); // Ou smtp.mailgun.org, smtp.sendgrid.net
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'votre_email@votredomaine.com'); // ← À REMPLACER
define('SMTP_PASSWORD', 'votre_mot_de_passe_app'); // ← À REMPLACER
define('SMTP_FROM_EMAIL', 'noreply@bitgo-afrique.com');
define('SMTP_FROM_NAME', 'BitGO Afrique');

// ==================== PAIEMENTS MOBILES AFRIQUE ====================

// 6. FLUTTERWAVE (Paiements Africa) - https://dashboard.flutterwave.com/
define('FLUTTERWAVE_PUBLIC_KEY', 'FLWPUBK-votre_clé_publique_ici');
define('FLUTTERWAVE_SECRET_KEY', 'FLWSECK-votre_clé_secrète_ici');
define('FLUTTERWAVE_ENCRYPTION_KEY', 'votre_clé_encryption_ici');

// 7. ORANGE MONEY API (Si vous intégrez Orange Money)
define('ORANGE_MONEY_MERCHANT_KEY', 'votre_merchant_key_orange');
define('ORANGE_MONEY_CLIENT_ID', 'votre_client_id_orange');
define('ORANGE_MONEY_CLIENT_SECRET', 'votre_client_secret_orange');

// 8. MTN MOMO API (Mobile Money)
define('MTN_MOMO_SUBSCRIPTION_KEY', 'votre_subscription_key_mtn');
define('MTN_MOMO_API_USER', 'votre_user_mtn');
define('MTN_MOMO_API_KEY', 'votre_clé_api_mtn');

// ==================== SÉCURITÉ ====================

// 9. Clé de chiffrement pour les données sensibles
define('ENCRYPTION_KEY', 'votre_clé_de_chiffrement_32_caractères_ici'); // ← TRÈS IMPORTANT

// 10. JWT Secret pour les tokens API
define('JWT_SECRET', 'votre_secret_jwt_super_secret_ici'); // ← TRÈS IMPORTANT

// ==================== CONFIGURATION SERVEUR ====================

// 11. URLs de base
define('SITE_URL', 'https://votredomaine.com');
define('API_BASE_URL', 'https://api.votredomaine.com');

// 12. Database Production ( différent de development)
define('DB_HOST_PROD', 'localhost');
define('DB_NAME_PROD', 'bitgo_production');
define('DB_USER_PROD', 'bitgo_prod_user');
define('DB_PASS_PROD', 'votre_mot_de_passe_db_prod_secure'); // ← À REMPLACER

// ==================== LIMITES & CONFIG ====================

// 13. Limites de transaction
define('MAX_TRANSACTION_AMOUNT', 5000000); // 5 millions XOF
define('DAILY_LIMIT_PER_USER', 10000000); // 10 millions XOF
define('MIN_CRYPTO_AMOUNT', 0.001); // Minimum 0.001 BTC

// 14. Frais de transaction
define('TRANSACTION_FEE_PERCENT', 2.0); // 2% de frais
define('MIN_TRANSACTION_FEE', 500); // 500 XOF minimum

// 15. Délais d'expiration
define('WITHDRAWAL_CODE_EXPIRY', 7); // 7 jours
define('EMAIL_VERIFICATION_EXPIRY', 24); // 24 heures

// ==================== MONITORING ====================

// 16. Sentry.io pour le monitoring des erreurs
define('SENTRY_DSN', 'https://votre_dsn_sentry_ici@sentry.io/1234567');

// 17. Logging avancé
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR
define('LOG_FILE', __DIR__ . '/../logs/application.log');

// ==================== CONFIGURATION CACHE ====================

// 18. Redis pour le cache (optionnel mais recommandé)
define('REDIS_HOST', '127.0.0.1');
define('REDIS_PORT', 6379);
define('REDIS_PASSWORD', 'votre_mot_de_passe_redis');
define('REDIS_CACHE_TTL', 3600); // 1 heure

// ==================== BACKUP ====================

// 19. Configuration sauvegarde automatique
define('BACKUP_ENABLED', true);
define('BACKUP_SCHEDULE', 'daily'); // daily, weekly, monthly
define('BACKUP_RETENTION', 30); // Garder 30 jours de backups

// ==================== VÉRIFICATION FINALE ====================

// Vérifier que le fichier n'est pas accessible publiquement
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    header('HTTP/1.0 403 Forbidden');
    die('Accès interdit');
}