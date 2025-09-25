<?php
// login.php
require_once __DIR__ . '/config/config.php';

// Afficher les messages de session
if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Si l'utilisateur est déjà connecté, rediriger vers le compte
if (isLoggedIn()) {
    header("Location: " . BASE_URL . "account.php");
    exit();
}

// Traitement du formulaire de connexion si soumis
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (validateCSRFToken($_POST['csrf_token'])) {
        $result = attemptLogin($email, $password);
        
        if ($result['success']) {
            // TOUJOURS rediriger vers autenticator.php après connexion réussie
            // Peu importe si l'utilisateur a la 2FA activée ou non
            header("Location: " . BASE_URL . "autenticator.php");
            exit();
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
  <title>Login - <?= SITE_NAME ?></title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" />
  <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    /* font-family: "Roboto", sans-serif; */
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

  /* header */
  header {
    position: fixed;
    left: 50%;
    top: 0;
    width: 100%;
    transform: translateX(-50%);
    background: rgba(49, 45, 41, 0.493);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 24px;
    z-index: 1000;
  }

  .navbar ul {
    width: 40%;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .navbar ul li {
    margin: 0 1rem;
  }

  .navbar ul li a {
    font-size: 16px;
    color: #f6f6f6;
    transition: all 0.4s;
  }

  .navbar ul li a:hover {
    color: #dca1;
  }

  .logo {
    width: 50%;
  }

  .logo a {
    font-size: 32px;
    color: #fff;
    font-weight: bold;
  }

  .logo i {
    font-size: 14px;
    color: #fff;
    background: blue;
    padding: 6px 10px;
    border-radius: 30% 5% 45% 20% / 75% 5% 95% 50%;
  }

  .login {
    margin-right: 10%;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 80px;
    height: 40px;
    border: 2px solid #fff;
    border-radius: 25px;
  }

  .login a {
    font-size: 16px;
    color: #f6f6f6;
  }

  /* header end */

  .login-container {
    width: 70%;
  }

  .login-header {
    width: 80%;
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

  .form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #333;
    font-size: 0.9rem;
    font-weight: 500;
  }

  .form-group input {
    width: 40%;
    padding: 0.8rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }

  .form-group input:focus {
    border-color: #2e86de;
    outline: none;
  }

  .form-actions {
    margin-top: 2rem;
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
  }

  .form-actions .submit-btn:hover {
    background: #2176bd;
  }

  .form-actions {
    margin-top: 1rem;
  }

  .form-actions a {
    color: #999;
    text-decoration: none;
    font-size: 0.9rem;
    margin: 0 5px;
  }

  .divider {
    color: #ddd;
    margin: 0 0.5rem;
    font-size: 20px;
    font-weight: 400;
  }

  .error-message {
    color: #e74c3c;
    background: #fdecea;
    padding: 12px;
    border-radius: 4px;
    margin: 20px auto;
    width: 40%;
    text-align: center;
    font-size: 0.9rem;
  }

  .success-message {
    color: #27ae60;
    background: #d5f4e6;
    padding: 12px;
    border-radius: 4px;
    margin: 20px auto;
    width: 40%;
    text-align: center;
    font-size: 0.9rem;
  }

  .error-message a {
    color: #3498db;
    text-decoration: underline;
  }

  .remember-me {
    display: flex;
    align-items: center;
    margin: 1rem 0;
  }

  .remember-me input {
    width: auto;
    margin-right: 0.5rem;
  }
  </style>
</head>

<body>
  <header>
    <div class="logo">
      <a href="<?= BASE_URL ?>"><i class="fa-solid fa-bitcoin-sign"></i>
        <?= SITE_NAME ?></a>
    </div>

    <nav class="navbar">
      <ul>
        <li><a href="#solution">Solutions</a></li>
        <li><a href="#resource">Resources</a></li>
        <li><a href="#company">Company</a></li>
      </ul>
    </nav>

    <div class="login">
      <a href="<?= BASE_URL ?>login.php">Log <span>in</span></a>
    </div>
  </header>

  <main>
    <div class="login-container">
      <div class="login-header">
        <h1>Log <span>In</span></h1>
        <p>
          Need an account?
          <a href="<?= BASE_URL ?>register.php" class="btn">Sign up</a>
          <span class="divider">|</span>
          <a href="<?= BASE_URL ?>forgot-password.php" class="btn">Need Help?</a>
        </p>
      </div>

      <?php if (isset($success_message)): ?>
      <div class="success-message">
        <?= htmlspecialchars($success_message) ?>
      </div>
      <?php endif; ?>

      <?php if (isset($error_message)): ?>
      <div class="error-message">
        <?= htmlspecialchars($error_message) ?>
      </div>
      <?php endif; ?>

      <?php if ($error): ?>
      <div class="error-message">
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <div class="section-login">
        <form class="login-form" method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
          <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />

          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>" />
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="5" />
          </div>

          <div class="remember-me">
            <input type="checkbox" id="remember" name="remember" />
            <label for="remember">Remember me</label>
          </div>

          <div class="form-actions">
            <button type="submit" class="submit-btn">Log In</button>
            <a href="<?= BASE_URL ?>forgot-password.php">Forgot your password?</a>
          </div>
        </form>
      </div>
    </div>
  </main>

  <script>
  // Validation côté client
  document
    .querySelector(".login-form")
    .addEventListener("submit", function(e) {
      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;

      if (!email.includes("@")) {
        alert("Veuillez entrer une adresse email valide");
        e.preventDefault();
      }

      if (password.length < 5) {
        alert("Le mot de passe doit contenir au moins 5 caractères");
        e.preventDefault();
      }
    });
  </script>
</body>

</html>