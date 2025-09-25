<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Démarrer la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';
require_once 'includes/Google2FAService.php';

$error = null;
$success = false;
$google2fa = new Google2FAService();

// Vérifier si l'utilisateur est en cours d'authentification 2FA
if (!isset($_SESSION['pending_user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['pending_user_id'];

// Récupérer les infos de l'utilisateur
$user = getUserById($user_id);

if (!$user) {
    header('Location: login.php');
    exit;
}

$user_email = $user['email'];
$current_otp = $user['google2fa_secret'];

// Générer un nouveau secret si nécessaire (OBLIGATOIRE pour tous)
if (empty($current_otp)) {
    $current_otp = $google2fa->generateSecret();
    
    // Mettre à jour la base de données
    $pdo = getPDOConnection();
    $sql = "UPDATE users SET google2fa_secret = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$current_otp, $user_id]);
}

// Régénérer le code secret si demandé
if (isset($_GET['regenerate']) && $_GET['regenerate'] == 1) {
    $current_otp = $google2fa->generateSecret();
    
    // Mettre à jour la base de données
    $pdo = getPDOConnection();
    $sql = "UPDATE users SET google2fa_secret = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$current_otp, $user_id]);
    
    $success = "Nouveau code secret généré avec succès. Veuillez scanner le nouveau QR code.";
}

// Générer l'URL du QR code
$qrCodeUrl = $google2fa->getQRCodeUrl($user_email, $current_otp);
$qrCodeImage = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrCodeUrl);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier si le nombre maximum de tentatives est atteint
    if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 5) {
        $error = "Trop de tentatives échouées. Veuillez patienter 15 minutes avant de réessayer.";
    } else {
        $otp = trim($_POST['otp-code'] ?? '');
        
        if (empty($otp)) {
            $error = "Veuillez entrer le code 2FA.";
        } else {
            // Vérification du code OTP
            if ($google2fa->verifyCode($current_otp, $otp)) {
                // Authentification réussie
                $_SESSION['user_id'] = $user_id;
                unset($_SESSION['pending_user_id']);
                $_SESSION['login_attempts'] = 0;
                
                // Mettre à jour le statut 2FA dans la base de données
                $pdo = getPDOConnection();
                $sql = "UPDATE users SET two_factor_enabled = 1 WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$user_id]);
                
                // Redirection vers terms.php
                header('Location: terms.php');
                exit();
            } else {
                if (!isset($_SESSION['login_attempts'])) {
                    $_SESSION['login_attempts'] = 0;
                }
                $_SESSION['login_attempts']++;
                $remaining_attempts = 5 - $_SESSION['login_attempts'];
                $error = "Code 2FA invalide. Veuillez réessayer. ($remaining_attempts tentatives restantes)";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="BitGO - Tableau de bord de portefeuille crypto" />
  <title>BitGO - Authentification à Deux Facteurs</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
  <style>
      @import url("https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap");

      :root {
        --primary-color: #2e86de;
        --secondary-color: #f6f6f6;
        --background-color: #f5f8fa;
        --text-color: #333;
        --header-bg: rgba(33, 31, 28, 0.849);
        --warning-color: #ff9800;
      }

      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Roboto", sans-serif;
      }

      a {
        text-decoration: none;
        color: inherit;
      }

      ul {
        list-style: none;
      }

      *::selection {
        background: #dca1;
        color: #fff;
      }

      html {
        overflow-x: hidden;
        width: 100vw;
      }

      body {
        background: var(--background-color);
        min-height: 100vh;
        color: var(--text-color);
      }

      main {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
      }

      /* Main container */
      .auth-container {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        margin-right: 15rem;
        align-items: flex-start;
        width: 50%;
        max-width: 800px;
        padding: 1rem;
      }

      /* QR Code section */
      .qr-section {
        padding: 1rem;
      }

      .qr-section h3 {
        margin-bottom: 1rem;
        color: var(--text-color);
        font-weight: 500;
      }

      .qr-code {
        margin: 0 auto;
        padding: 1rem;
      }

      .qr-code img {
        width: 200px;
        height: 200px;
      }

      /* Backup code section */
      .backup-section {
        padding: 1rem;
      }

      .backup-section p {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        color: var(--warning-color);
        font-weight: 500;
      }

      .backup-section input {
        width: 80%;
        padding: 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 5px;
        font-size: 1rem;
        font-family: monospace;
      }

      /* Verification form */
      .verification-form {
        padding: 10px;
      }

      .verification-form h3 {
        margin-bottom: 10px;
        font-weight: 500;
      }

      .form-group {
        margin-bottom: 30px;
      }

      .form-input {
        width: 80%;
        padding: 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 5px;
        font-size: 14px;
      }

      .form-input::placeholder {
        color: #aaa;
      }

      .submit-btn {
        display: flex;
        gap: 0.5rem;
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 1rem;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        width: fit-content;
        transition: all 0.3s ease;
      }

      .submit-btn:hover {
        background: #2678c8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 134, 222, 0.3);
      }

      .submit-btn i {
        font-size: 1.2rem;
      }

      /* Responsive adjustments */
      @media (max-width: 768px) {
        .auth-container {
          padding: 1.5rem;
        }

        .qr-section,
        .backup-section,
        .verification-form {
          padding: 1rem 0;
        }
      }

      @media (max-width: 480px) {
        .auth-container {
          width: 95%;
          padding: 1rem;
        }

        .qr-code img {
          width: 160px;
          height: 160px;
        }
      }
    </style>
</head>

<body>
  <main>
    <div class="auth-container">
      <h2>Authentification à Deux Facteurs</h2>

      <?php if ($success): ?>
      <div class="success-message">
        <?php echo htmlspecialchars($success); ?>
      </div>
      <?php endif; ?>

      <!-- QR Code Section -->
      <section class="qr-section">
        <h3>Scannez ce code QR avec Google Authenticator</h3>
        <div class="qr-code">
          <img src="<?php echo $qrCodeImage; ?>" alt="QR Code" id="qr-image" />
        </div>
        <a href="?regenerate=1" class="regenerate-link">Générer un nouveau code secret</a>
      </section>

      <!-- Backup Code Section -->
      <section class="backup-section">
        <p>
          <i class="fa-solid fa-triangle-exclamation"></i>
          Sauvegardez ce code de secours en lieu sûr
        </p>
        <input type="text" value="<?php echo htmlspecialchars($current_otp); ?>" readonly id="backup-code" />
        <button onclick="copyToClipboard()" class="submit-btn" style="margin-top: 10px; padding: 0.5rem 1rem;">
          <i class="ri-file-copy-line"></i> Copier
        </button>
      </section>

      <!-- Verification Form -->
      <section class="verification-form">
        <h3>Entrez votre code d'authentification à deux facteurs</h3>

        <?php if ($error): ?>
        <div class="error-message">
          <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form class="wallet-form" method="POST" autocomplete="off">
          <div class="form-group">
            <input type="text" id="otp-code" name="otp-code" placeholder="Entrez le code à 6 chiffres"
              class="form-input" required pattern="[0-9]{6}" maxlength="6" autofocus />
          </div>

          <button type="submit" class="submit-btn"
            <?php echo (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 5) ? 'disabled' : ''; ?>>
            <i class="ri-send-plane-fill"></i> Vérifier et continuer
          </button>
        </form>
      </section>
    </div>
  </main>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp-code');

    // Validation du format du code (uniquement des chiffres)
    otpInput.addEventListener('input', function() {
      this.value = this.value.replace(/\D/g, '').substring(0, 6);
    });

    // Auto-soumission du formulaire lorsque 6 chiffres sont saisis
    otpInput.addEventListener('input', function() {
      if (this.value.length === 6) {
        this.form.submit();
      }
    });
  });

  function copyToClipboard() {
    const copyText = document.getElementById("backup-code");
    copyText.select();
    copyText.setSelectionRange(0, 99999); // For mobile devices
    navigator.clipboard.writeText(copyText.value);

    alert("Code secret copié: " + copyText.value);
  }
  </script>
</body>

</html>