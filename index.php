<?php
// index.php
require_once __DIR__ . '/config/config.php';

// Vérifier si l'utilisateur est déjà connecté
if (isLoggedIn()) {
    header("Location: " . BASE_URL . "account.php");
    exit();
}

// Traitement du formulaire de connexion si soumis
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (validateCSRFToken($_POST['csrf_token'])) {
        $result = attemptLogin($email, $password);
        
        if ($result['success']) {
            if ($result['user']['two_factor_enabled']) {
                $_SESSION['temp_user_id'] = $result['user']['id'];
                $_SESSION['temp_email'] = $result['user']['email'];
                header("Location: " . BASE_URL . "autenticator.php");
                exit();
            } else {
                header("Location: " . BASE_URL . "account.php");
                exit();
            }
        } else {
            $error = $result['message'];
        }
    } else {
        $error = "Erreur de sécurité. Veuillez réessayer.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BITGO - Blockchain Solutions</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/CSS/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <link rel="icon" href="<?= BASE_URL ?>public/assets/Image/favicon.ico" type="image/x-icon" />
  <style>
  .login-popup {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    z-index: 2000;
    justify-content: center;
    align-items: center;
  }

  .login-popup.active {
    display: flex;
  }

  .login-form-container {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    width: 90%;
    max-width: 400px;
  }

  .error-message {
    background: #e74c3c;
    color: white;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 1rem;
    text-align: center;
  }

  .login {
    margin-right: 10%;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100px;
    height: 40px;
    border: 2px solid #fff;
    border-radius: 25px;
  }

  .login a {
    font-size: 16px;
    color: #f6f6f6;
  }
  </style>
</head>

<body>
  <header>
    <div class="logo">
      <a href="<?= BASE_URL ?>"><i class="fa-solid fa-bitcoin-sign"></i> BitGO</a>
    </div>

    <nav class="navbar">
      <ul>
        <li><a href="#Solution">Solutions</a></li>
        <li><a href="#Resource">Resources</a></li>
        <li><a href="#company">Company</a></li>
      </ul>
    </nav>

    <div class="login">
      <a href="<?= BASE_URL ?>register.php">Sign <span>up</span></a>
    </div>
  </header>

  <section class="home" id="Solution">
    <div class="content">
      <h2>
        Building the blockchain<br />
        for Royal Mint Gold
      </h2>
      <a href="#features" class="btn">Learn More</a>
    </div>
    <div class="controls">
      <span class="img-btn active" data-src="<?= BASE_URL ?>public/assets/Image/Bitcoin.jpg"></span>
      <span class="img-btn" data-src="<?= BASE_URL ?>public/assets/Image/Bitcoin (2).jpg"></span>
      <span class="img-btn" data-src="<?= BASE_URL ?>public/assets/Image/Bitcoin (1).jpg"></span>
    </div>
    <div class="image-container">
      <img src="<?= BASE_URL ?>public/assets/Image/Bitcoin (2).jpg" alt="Blockchain technology illustration"
        id="image-slider" />
    </div>
  </section>

  <!-- Popup de connexion -->
  <div class="login-popup" id="loginPopup">
    <div class="login-form-container">
      <div style="text-align: right;">
        <button onclick="closeLogin()"
          style="background: none; border: none; font-size: 20px; cursor: pointer;">×</button>
      </div>

      <div class="form-header">
        <h3>Login to <span>BitGO</span></h3>
      </div>

      <?php if ($error): ?>
      <div class="error-message">
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
        <input type="hidden" name="login" value="1" />

        <div class="form-group">
          <input type="email" name="email" placeholder="Email Address" required value="<?= htmlspecialchars($email) ?>"
            class="box" />
        </div>

        <div class="form-group">
          <input type="password" name="password" placeholder="Password" required class="box" />
        </div>

        <div class="form-group">
          <button type="submit" class="ctn">Log In</button>
        </div>
      </form>

      <p style="text-align: center; margin-top: 1rem;">
        Don't have an account? <a href="<?= BASE_URL ?>register.php" style="color: #2e86de;">Sign up</a>
      </p>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="<?= BASE_URL ?>public/assets/JS/main.js"></script>

  <script>
  // Fonction pour ouvrir le popup de connexion (peut être appelée depuis d'autres endroits)
  function openLogin() {
    document.getElementById('loginPopup').classList.add('active');
  }

  function closeLogin() {
    document.getElementById('loginPopup').classList.remove('active');
  }

  // Fermer le popup en cliquant à l'extérieur
  document.getElementById('loginPopup').addEventListener('click', function(e) {
    if (e.target === this) {
      closeLogin();
    }
  });

  // Validation du formulaire de connexion
  document.querySelector('.login-form-container form').addEventListener('submit', function(e) {
    const email = this.querySelector('input[name="email"]').value;
    const password = this.querySelector('input[name="password"]').value;

    if (!email.includes('@')) {
      e.preventDefault();
      alert('Please enter a valid email address');
      return false;
    }

    if (password.length < 6) {
      e.preventDefault();
      alert('Password must be at least 6 characters long');
      return false;
    }

    return true;
  });

  // Script de suivi
  document.addEventListener("DOMContentLoaded", function() {
    console.log("BitGO Platform loaded successfully");

    // Ici vous pourriez ajouter Google Analytics
    // ga('create', 'UA-XXXXX-Y', 'auto');
    // ga('send', 'pageview');
  });
  </script>
</body>

</html>