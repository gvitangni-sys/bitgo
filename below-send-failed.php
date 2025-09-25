<?php
// below-send-failed.php
require_once __DIR__ . '/config/config.php';

// Démarrer la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'email est en session
if (!isset($_SESSION['pending_email'])) {
    header("Location: " . BASE_URL . "register.php");
    exit();
}

$email = $_SESSION['pending_email'];

// Récupérer l'utilisateur pour obtenir le token de vérification
$user = getUserByEmail($email);
if ($user && empty($user['verified'])) {
    // Envoyer l'email de vérification (s'il n'a pas déjà été envoyé)
    if (sendVerificationEmail($email, $user['verification_token'])) {
        $emailSent = true;
    } else {
        $emailSent = false;
        $error = "Erreur lors de l'envoi de l'email de vérification.";
    }
} else {
    // L'utilisateur n'existe pas ou est déjà vérifié
    header("Location: " . BASE_URL . "register.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Email Confirmation - BitGO</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
  <style>
  :root {
    --primary-color: #4795e3;
    --secondary-color: #f0f0f0;
    --text-color: #333333;
    --light-text: #777777;
  }

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  html,
  body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: #fff;
    font-family: "Poppins", Arial, sans-serif;
    color: var(--text-color);
  }

  .loader-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 30px;
    width: 100%;
    max-width: 400px;
    padding: 20px;
    text-align: center;
  }

  .circle-container {
    position: relative;
    width: 280px;
    height: 280px;
  }

  .outer {
    width: 100%;
    height: 100%;
    background: var(--primary-color);
    border-radius: 50%;
    animation: rotate 2s linear infinite;
  }

  @keyframes rotate {
    to {
      transform: rotate(360deg);
    }
  }

  .inner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 275px;
    height: 275px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border-radius: 50%;
  }

  .inner img {
    width: 140px;
    height: 140px;
    object-fit: contain;
    animation: pulse 1.5s ease-in-out infinite alternate;
  }

  @keyframes pulse {
    from {
      transform: scale(0.95);
      opacity: 0.9;
    }

    to {
      transform: scale(1.05);
      opacity: 1;
    }
  }

  .confirmation-text {
    font-size: 18px;
    font-weight: 500;
    color: var(--primary-color);
    margin-bottom: 5px;
  }

  .email-address {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-color);
    margin: 10px 0;
    word-break: break-all;
  }

  .instruction-text {
    font-size: 14px;
    color: var(--light-text);
    margin-top: 10px;
    line-height: 1.5;
  }

  .progress-container {
    width: 100%;
    max-width: 280px;
    margin-top: 20px;
    text-align: center;
  }

  .action-text {
    font-size: 16px;
    color: var(--primary-color);
    font-weight: 500;
    margin-bottom: 15px;
    cursor: pointer;
    transition: all 0.3s;
  }

  .action-text:hover {
    text-decoration: underline;
    opacity: 0.9;
  }

  .error-message {
    color: #e74c3c;
    font-size: 14px;
    margin-top: 10px;
    padding: 10px;
    background: #fadbd8;
    border-radius: 5px;
    width: 100%;
  }

  .progress-bar {
    width: 100%;
    height: 6px;
    background-color: #f0f0f0;
    border-radius: 3px;
    overflow: hidden;
    margin-top: 10px;
  }

  .progress {
    height: 100%;
    width: 0%;
    background-color: var(--primary-color);
    transition: width 2s ease-in-out;
  }

  @media (max-width: 480px) {
    .circle-container {
      width: 220px;
      height: 220px;
    }

    .inner {
      width: 200px;
      height: 200px;
    }

    .inner img {
      width: 100px;
      height: 100px;
    }

    .confirmation-text {
      font-size: 16px;
    }

    .loader-container {
      padding: 15px;
    }
  }
  </style>
</head>

<body>
  <div class="loader-container">
    <div class="confirmation-text">We've sent you a confirmation email</div>

    <p class="email-address"><?php echo htmlspecialchars($email); ?></p>

    <p class="instruction-text">
      Please check your inbox and verify your email address to activate your account.
    </p>

    <div class="circle-container">
      <div class="outer"></div>
      <div class="inner">
        <img src="public/assets/Image/Email.png" alt="Email confirmation in progress" />
      </div>
    </div>

    <div class="progress-container">
      <div class="action-text" id="resendBtn">Resend confirmation email</div>

      <?php if (isset($error)): ?>
      <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <div class="progress-bar">
        <div class="progress" id="progressBar"></div>
      </div>
    </div>
  </div>

  <script>
  document.addEventListener("DOMContentLoaded", function() {
    const resendBtn = document.getElementById("resendBtn");
    const progressBar = document.getElementById("progressBar");

    // Démarrer l'animation de la barre de progression
    setTimeout(() => {
      progressBar.style.width = "100%";
    }, 100);

    resendBtn.addEventListener("click", function() {
      // Désactiver le bouton temporairement pour éviter les clics multiples
      resendBtn.style.pointerEvents = 'none';
      resendBtn.style.opacity = '0.7';

      // Reset and animate progress bar
      progressBar.style.width = "0%";
      setTimeout(() => {
        progressBar.style.width = "100%";
      }, 10);

      // Envoyer une requête AJAX pour renvoyer l'email
      fetch('includes/resend_verification.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: 'email=<?php echo urlencode($email); ?>'
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            resendBtn.textContent = "Email resent!";
          } else {
            resendBtn.textContent = "Error - Try again";
            // Afficher un message d'erreur si nécessaire
          }

          // Réactiver le bouton après 3 secondes
          setTimeout(() => {
            resendBtn.textContent = "Resend confirmation email";
            resendBtn.style.pointerEvents = 'auto';
            resendBtn.style.opacity = '1';
          }, 3000);
        })
        .catch(error => {
          console.error('Error:', error);
          resendBtn.textContent = "Error - Try again";

          // Réactiver le bouton après 3 secondes
          setTimeout(() => {
            resendBtn.textContent = "Resend confirmation email";
            resendBtn.style.pointerEvents = 'auto';
            resendBtn.style.opacity = '1';
          }, 3000);
        });
    });
  });
  </script>
</body>

</html>