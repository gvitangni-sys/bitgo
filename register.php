<?php
// register.php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/mailer.php';

// Afficher les messages de session
if (isset($_SESSION['error'])) {
    $session_error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Si l'utilisateur est déjà connecté, rediriger vers le compte
if (isLoggedIn()) {
    header("Location: " . BASE_URL . "account.php");
    exit();
}

$error = '';
$success = '';

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Valider le token CSRF
    if (!validateCSRFToken($_POST['csrf_token'])) {
        $error = "Erreur de sécurité. Veuillez réessayer.";
    } else {
        $email = sanitizeInput($_POST['email']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];
        $accountType = isset($_POST['company']) ? 'business' : 'personal';
        $company = isset($_POST['company']) ? sanitizeInput($_POST['company']) : null;

        // Validation des champs
        if (!validateEmail($email)) {
            $error = "Veuillez entrer une adresse email valide.";
        } elseif ($password !== $confirmPassword) {
            $error = "Les mots de passe ne correspondent pas.";
        } elseif (strlen($password) < 8) {
            $error = "Le mot de passe doit contenir au moins 8 caractères.";
        } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $error = "Le mot de passe doit contenir au moins une majuscule et un chiffre.";
        } else {
            // Vérifier si l'email existe déjà
            $existingUser = getUserByEmail($email);
            if ($existingUser) {
                $error = "Un compte avec cet email existe déjà.";
            } else {
        // Créer l'utilisateur
        if (createUser($email, $password, $accountType, $company)) {
          // Générer le token de vérification (à adapter selon votre logique)
          $verificationToken = bin2hex(random_bytes(32));
          // Enregistrer le token dans la base de données (à adapter selon votre logique)
          saveVerificationToken($email, $verificationToken);

          // Envoyer l'email de vérification
          if (sendVerificationEmail($email, $verificationToken)) {
            $_SESSION['pending_email'] = $email;
            header("Location: " . BASE_URL . "below-send-failed.php");
            exit();
          } else {
            $error = "Erreur lors de l'envoi de l'email de vérification. Veuillez vérifier votre adresse ou réessayer plus tard.";
          }
        } else {
          $error = "Une erreur s'est produite lors de la création du compte. Veuillez réessayer.";
        }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inscription - BitGO</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <style>
  * {
    font-family: "Roboto", sans-serif;
    margin: 0;
    padding: 0;
    text-transform: capitalize;
    outline: none;
    box-sizing: border-box;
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
    font-size: 62.5%;
    overflow-x: hidden;
    width: 100vw;
  }

  body {
    background: #f5f8fa;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;
  }

  .logo-container {
    text-align: center;
    width: 100%;
  }

  .login-form-container {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 30px;
    width: 30%;
    max-width: 450px;
    position: relative;
    z-index: 1000;
  }

  .logo {
    display: inline-block;
    text-align: center;
    margin-bottom: 25px;
  }

  .logo a {
    font-size: 2.8rem;
    font-weight: 700;
    color: #2c3e50;
  }

  .logo i {
    color: #2e86de;
    margin-right: 8px;
  }

  .form-header h3 {
    text-align: center;
    font-size: 1.2rem;
    color: #999;
    margin-bottom: 25px;
  }

  .form-header h3 span {
    color: #333;
    font-weight: 700;
  }

  .form-toggle {
    display: flex;
    background: #f1f2f6;
    border-radius: 8px;
    margin-bottom: 25px;
    overflow: hidden;
  }

  .form-toggle-btn {
    flex: 1;
    padding: 12px 0;
    text-align: center;
    font-size: 1.6rem;
    color: #7f8c8d;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .form-toggle-btn.active {
    background: #2e86de;
    color: #fff;
    font-weight: 600;
  }

  .form-section {
    display: none;
  }

  .form-section.active {
    display: block;
    animation: fadeIn 0.4s ease;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .form-section input {
    font-size: 1.6rem;
    width: 100%;
    padding: 12px 15px;
    color: #333;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    transition: all 0.3s ease;
  }

  .form-section input:focus {
    border-color: #2e86de;
    box-shadow: 0 0 0 2px rgba(46, 134, 222, 0.2);
  }

  .terms {
    font-size: 1rem;
    color: #7f8c8d;
    text-align: center;
    margin: 15px 0;
    line-height: 1.6;
  }

  .terms a {
    color: #2e86de;
    font-weight: 500;
  }

  .submit-btn {
    width: 100%;
    padding: 14px 0;
    background: #2e86de;
    color: #fff;
    font-size: 1.6rem;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  .submit-btn:hover {
    background: #1a73e8;
  }

  .switch-form {
    text-align: center;
    font-size: 1rem;
    color: #7f8c8d;
    margin-top: 20px;
  }

  .switch-form a {
    color: #2e86de;
    font-weight: 600;
  }

  .error-message {
    color: #e74c3c;
    font-size: 1.4rem;
    text-align: center;
    margin-bottom: 15px;
    padding: 10px;
    background: #fadbd8;
    border-radius: 5px;
  }

  .success-message {
    color: #27ae60;
    font-size: 1.4rem;
    text-align: center;
    margin-bottom: 15px;
    padding: 10px;
    background: #d5f4e6;
    border-radius: 5px;
  }

  @media (max-width: 480px) {
    .login-form-container {
      padding: 20px;
      width: 95%;
    }

    .form-toggle-btn {
      font-size: 1.4rem;
      padding: 10px 0;
    }
  }
  </style>
</head>

<body>
  <div class="logo-container">
    <div class="logo">
      <a href="<?= BASE_URL ?>"><i class="fa-solid fa-bitcoin-sign"></i> BitGO.</a>
    </div>
  </div>
  <div class="login-form-container">
    <?php if (isset($session_error)): ?>
    <div class="error-message"><?= htmlspecialchars($session_error) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="success-message"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="form-header">
      <h3>Sign up for <span>BitGO</span> account</h3>
    </div>

    <div class="form-toggle">
      <div class="form-toggle-btn active" data-form="personal">Personal</div>
      <div class="form-toggle-btn" data-form="business">Business</div>
    </div>

    <!-- Formulaire Personnel -->
    <div class="form-section active" id="personal-form">
      <form id="personalForm" method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
        <input type="email" name="email" placeholder="Email Address" required
          value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />
        <input type="password" name="password" placeholder="Create Password (min 8 characters)" required
          minlength="8" />
        <input type="password" name="confirmPassword" placeholder="Confirm Password" required minlength="8" />

        <p class="terms">
          By registering you agree to BitGO's
          <a href="<?= BASE_URL ?>terms.php">Terms of Use</a> &
          <a href="<?= BASE_URL ?>pricing.php">Pricing</a>
        </p>

        <button type="submit" class="submit-btn">Sign up</button>

        <p class="switch-form">
          Already have an account?
          <a href="<?= BASE_URL ?>login.php">Log in</a>
        </p>
      </form>
    </div>

    <!-- Formulaire Business -->
    <div class="form-section" id="business-form">
      <form id="businessForm" method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
        <input type="text" name="company" placeholder="Company Name" required
          value="<?= isset($_POST['company']) ? htmlspecialchars($_POST['company']) : '' ?>" />
        <input type="email" name="email" placeholder="Email Address" required
          value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />
        <input type="password" name="password" placeholder="Create Password (min 8 characters)" required
          minlength="8" />
        <input type="password" name="confirmPassword" placeholder="Confirm Password" required minlength="8" />

        <p class="terms">
          By registering you agree to BitGO's
          <a href="<?= BASE_URL ?>terms.php">Terms of Use</a> &
          <a href="<?= BASE_URL ?>pricing.php">Pricing</a>
        </p>

        <button type="submit" class="submit-btn">Sign up</button>

        <p class="switch-form">
          Already have an account?
          <a href="<?= BASE_URL ?>login.php">Log in</a>
        </p>
      </form>
    </div>
  </div>

  <script>
  // Validation améliorée côté client
  function validateForm(form) {
    const password = form.querySelector('input[name="password"]').value;
    const confirmPassword = form.querySelector(
      'input[name="confirmPassword"]'
    ).value;

    if (password.length < 8) {
      alert(
        "Le mot de passe doit contenir au moins 8 caractères, dont une majuscule et un chiffre"
      );
      return false;
    }

    if (!/[A-Z]/.test(password) || !/[0-9]/.test(password)) {
      alert(
        "Le mot de passe doit contenir au moins une majuscule et un chiffre"
      );
      return false;
    }

    if (password !== confirmPassword) {
      alert("Les mots de passe ne correspondent pas");
      return false;
    }

    return true;
  }

  // Gestion du basculement entre formulaires
  document.addEventListener("DOMContentLoaded", function() {
    const toggleForm = (formType) => {
      document.querySelectorAll(".form-toggle-btn").forEach((btn) => {
        btn.classList.toggle("active", btn.dataset.form === formType);
      });
      document.querySelectorAll(".form-section").forEach((section) => {
        section.classList.toggle(
          "active",
          section.id === `${formType}-form`
        );
      });
    };

    document.querySelectorAll(".form-toggle-btn").forEach((button) => {
      button.addEventListener("click", function() {
        toggleForm(this.dataset.form);
      });
    });

    // Ajout de la validation aux formulaires
    document.querySelectorAll("form").forEach((form) => {
      form.addEventListener("submit", function(e) {
        if (!validateForm(this)) {
          e.preventDefault();
        }
      });
    });
  });
  </script>
</body>

</html>