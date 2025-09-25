<?php
// Démarrer la session au début du fichier
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';

// Vérifier si l'utilisateur est en cours d'authentification
if (!isset($_SESSION['pending_user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['pending_user_id'];
$user = getUserById($user_id);

if (!$user) {
    header('Location: login.php');
    exit;
}

// SI l'utilisateur a déjà la 2FA activée, on le redirige vers la vérification
if (!empty($user['google2fa_secret']) && $user['two_factor_enabled']) {
    header('Location: autenticator-2fa.php');
    exit;
}

// Pour un nouvel utilisateur OU un utilisateur sans 2FA configurée
// On affiche la page de choix
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Two-Factor Authentication - BitGO</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Roboto", sans-serif;
  }

  a {
    text-decoration: none;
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
    background: #f5f8fa;
    min-height: 100vh;
    padding-top: 80px;
    /* Espace pour le header fixe */
  }

  main {
    min-height: calc(100vh - 80px);
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .login-container {
    width: 70%;
    max-width: 1000px;
  }

  .login-header {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 24px;
    box-shadow: 10px 10px 0px -6px rgba(245, 235, 235, 0.76);
  }

  .login-header h1 {
    font-size: 2.4rem;
    color: #333;
  }

  .login-header p {
    margin-top: 0.5rem;
    color: #666;
    font-size: 1rem;
  }

  .login-header a {
    color: #2e86de;
    text-decoration: none;
    font-size: 0.9rem;
    margin: 0 5px;
  }

  .login-form {
    padding: 4rem 0;
  }

  .form-group {
    margin-bottom: 1.5rem;
  }

  .form-group input:focus {
    border-color: #2e86de;
    outline: none;
  }

  .form-actions .submit-btn {
    width: 20%;
    padding: 1rem;
    background: #2e86de;
    color: white;
    border: none;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s ease;
    border-radius: 5px;
  }

  .form-actions .submit-btn:hover {
    background: #2176bd;
  }

  .form-actions {
    margin-top: 2rem;
    display: flex;
    width: auto;
    justify-content: flex-start;
  }

  .form-actions a {
    color: #999;
    text-decoration: none;
    font-size: 0.9rem;
    margin: 0 5px;
  }

  .title {
    margin: 30px 0;
    line-height: 1.5;
  }

  .title h3 {
    font-size: 18px;
    color: #333;
  }

  .title p {
    font-size: 16px;
    color: #999;
  }

  .container-box {
    gap: 30px;
    margin-top: 2rem;
  }

  .content {
    display: flex;
    grid-template-columns: repeat(2, 1fr);
    width: 50%;
    gap: 15px;
  }

  .box {
    padding: 20px;
    border: 2px solid #ddd;
    border-radius: 5px;
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .box:hover {
    border-color: #2e86de;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  }

  .box h2.sub-title {
    font-size: 16px;
    color: #333;
    margin-bottom: 10px;
  }

  .box p.parph {
    font-size: 12px;
    color: #666;
    margin-bottom: 10px;
  }

  .box a {
    color: #2e86de;
    font-size: 14px;
  }

  .install {
    margin-top: 30px;
  }

  .install h2 {
    margin-bottom: 20px;
    color: #333;
  }

  .image {
    display: flex;
    gap: 15px;
    margin-top: 15px;
  }

  .image img {
    width: 150px;
    height: auto;
    background: #ddd;
    border-radius: 8px;
    object-fit: cover;
  }

  .skip-link {
    display: inline-block;
    margin-top: 20px;
    color: #666;
    text-decoration: underline;
    cursor: pointer;
  }

  .skip-link:hover {
    color: #2e86de;
  }
  </style>
</head>

<body>
  <main>
    <div class="login-container">
      <div class="login-header">
        <h1>Two-Factor Authentication</h1>
      </div>

      <div class="title">
        <h3>Add a stronger layer of security to your account</h3>
        <p>
          Two Factor Authentication will protect your account with password as
          well as a device.
        </p>
      </div>

      <div class="container-box">
        <div class="content">
          <div class="box" id="google-auth-box">
            <h2 class="sub-title">Google Authentication</h2>
            <p class="parph">
              Use an app to generate verification codes from your phone.
            </p>
          </div>
          <div class="box">
            <h2 class="sub-title">Yubikey</h2>
            <p class="parph">
              Use a specialized hardware device that plugs into your USB port.
            </p>
            <a href="#">learn more</a>
          </div>
        </div>

        <div class="install">
          <h2>Install and launch Google Authentication</h2>
          <div class="image">
            <img src="public/assets/Image/appstore.png" alt="App Store" />
            <img src="public/assets/Image/Google play.png" alt="Play Store" />
          </div>

          <div class="form-actions">
            <a href="#" class="submit-btn" id="next-btn">NEXT</a>
          </div>

          <a href="terms.php" class="skip-link">Skip for now →</a>
        </div>
      </div>
    </div>
  </main>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // Gestion du clic sur la box Google Authentication
    document.getElementById('google-auth-box').addEventListener('click', function() {
      init2FAAndRedirect();
    });

    // Gestion du clic sur le bouton NEXT
    document.getElementById('next-btn').addEventListener('click', function(e) {
      e.preventDefault();
      init2FAAndRedirect();
    });

    // Fonction pour initialiser la 2FA et rediriger
    function init2FAAndRedirect() {
      // Envoyer une requête pour initialiser la 2FA
      fetch('includes/init-2fa.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: 'action=init_2fa'
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            window.location.href = 'autenticator-2fa.php';
          } else {
            alert('Erreur: ' + data.message);
            window.location.href = 'login.php';
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Une erreur est survenue');
          window.location.href = 'login.php';
        });
    }
  });
  </script>
</body>

</html>