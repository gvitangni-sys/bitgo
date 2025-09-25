<?php
// Démarrer la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inclure la configuration
require_once __DIR__ . '/config/config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Récupérer l'utilisateur connecté
$user = getCurrentUser();

// Récupérer l'email de l'utilisateur
$user_email = $user ? $user['email'] : 'demo@bitit.io';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BitGO Terms of Service</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />

  <style>
  /* Import de la police (à ajouter dans le <head>) */
  @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap");

  /* Variables CSS */
  :root {
    --primary-color: #2e86de;
    --secondary-color: #f6f6f6;
    --background-color: #f5f8fa;
    --text-color: #333;
    --header-bg: rgba(33, 31, 28, 0.849);
  }

  /* Reset et styles de base */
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
    padding-top: 80px;
    color: var(--text-color);
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  /* Header */
  header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: var(--header-bg);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 5%;
    z-index: 1000;
    backdrop-filter: blur(5px);
    color: white;
  }

  .logo a {
    font-size: 32px;
    color: #fff;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-family: "Poppins", sans-serif;
  }

  .logo i {
    font-size: 14px;
    color: #fff;
    background: var(--primary-color);
    padding: 6px 10px;
    border-radius: 30% 5% 45% 20% / 75% 5% 95% 50%;
  }

  /* Navbar */
  .navbar ul {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .navbar ul li a {
    font-size: 16px;
    color: var(--secondary-color);
    padding: 8px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.4s;
    border-radius: 20px;
    font-family: "Poppins", sans-serif;
  }

  .navbar ul li a:hover,
  .navbar ul li a:focus {
    background: var(--secondary-color);
    color: var(--primary-color);
    outline: none;
  }

  /* Dropdown */
  .dropdown {
    width: 40%;
  }

  .dropdown ul {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 2rem;
  }

  .dropdown ul li a {
    font-size: 16px;
    color: var(--secondary-color);
    display: flex;
    align-items: center;
    font-family: "Poppins", sans-serif;
  }

  .dropdown ul li a i {
    margin-left: 0.5rem;
  }

  /* Contenu principal */
  main {
    min-height: calc(100vh - 80px);
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
  }

  /* Boîte des conditions */
  .terms-box {
    max-width: 460px;
    width: 90%;
    background: #fff;
    color: #999;
    border: 1px solid #999;
    padding: 20px;
    margin: 20px 0;
    border-radius: 4px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  .terms-content {
    height: 280px;
    overflow-y: auto;
    font-size: 14px;
    font-weight: 500;
    color: #111;
    padding: 0 10px;
  }

  .terms-content .audit {
    margin-bottom: 49px;
  }

  .terms-content::-webkit-scrollbar {
    width: 8px;
    border-radius: 5px;
    background-color: #f1f1f1;
  }

  .terms-content::-webkit-scrollbar-thumb {
    background-color: #999;
  }

  .terms-content p {
    padding: 10px 0;
    line-height: 1.6;
  }

  .terms-box h2 {
    padding: 10px 0;
    text-transform: capitalize;
    text-align: center;
    color: #999;
    border-bottom: 1px solid #999;
    margin-bottom: 30px;
    font-family: "Poppins", sans-serif;
  }

  .terms-box h3 {
    margin: 15px 0 10px;
    font-size: 16px;
  }

  /* Checkbox */
  .checkbox-container {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    border-radius: 6px;
    margin: 20px auto;
    max-width: 460px;
    width: 90%;
  }

  .checkbox-container input[type="checkbox"] {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border: 2px solid #4795e3;
    border-radius: 4px;
    outline: none;
    cursor: pointer;
    position: relative;
    transition: all 0.2s;
  }

  .checkbox-container input[type="checkbox"]:checked {
    background-color: #4795e3;
  }

  .checkbox-container input[type="checkbox"]:checked::after {
    content: "✓";
    position: absolute;
    color: white;
    font-size: 14px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }

  .checkbox-container label {
    cursor: pointer;
    font-size: 14px;
    color: #555;
  }

  .checkbox-container label a {
    color: #4795e3;
    text-decoration: none;
  }

  /* Boutons */
  .buttons {
    display: flex;
    padding: 0 20px;

    max-width: 460px;
    width: 90%;
    margin: 10px auto 30px;
  }

  .btn {
    height: 50px;
    width: 100%;
    max-width: 200px;
    border: none;
    border-radius: 4px;
    font-size: 19px;
    font-weight: 500;
    color: #fff;
    cursor: pointer;
    transition: 0.3s;
  }

  .btn-sky {
    background-color: #4795e3;
  }

  .btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
  }

  /* Responsive */
  @media (max-width: 768px) {
    header {
      flex-direction: column;
      padding: 15px;
    }

    .logo {
      margin-bottom: 15px;
    }

    .navbar ul {
      justify-content: center;
      margin-bottom: 15px;
    }

    .dropdown {
      width: 100%;
    }

    .dropdown ul {
      justify-content: center;
    }
  }
  </style>
</head>

<body>
  <header>
    <div class="logo">
      <a href="#"><i class="fa-solid fa-bitcoin-sign" aria-hidden="true"></i> BitGO</a>
    </div>

    <nav class="navbar" aria-label="Main navigation">
      <ul>
        <li><a href="#Wallets">Wallet</a></li>
        <li><a href="#Activity">Activity</a></li>
        <li><a href="#Reports">Reports</a></li>
        <li><a href="#Support">Support</a></li>
      </ul>
    </nav>

    <div class="dropdown">
      <ul>
        <li>
          <a href="#">
            <i class="ri-btc-fill" aria-hidden="true"></i>
            BTC
            <i class="ri-arrow-down-s-fill" aria-hidden="true"></i>
          </a>
        </li>
        <li>
          <a href="#">
            <?php echo htmlspecialchars($user_email); ?>
            <i class="ri-arrow-down-s-fill" aria-hidden="true"></i>
          </a>
        </li>
      </ul>
    </div>
  </header>
  <div class="terms-box">
    <h2>BitGO Terms of Service</h2>
    <div class="terms-content">
      <p class="audit">Last Updated: 01/06/2024</p>
      <p class="greetings">Welcome to BitGO,</p>
      <p>
        BitGO provides enterprise-grade security solutions for digital assets.
        By using our services, you agree to these Terms of Service which
        govern your access to and use of BitGO's wallet services, trading
        infrastructure, and related products.
      </p>
      <br />
      <h3>1. Services Provided</h3>
      <p>
        - Multi-signature institutional wallet solutions<br />
        - Cold storage and hybrid custody options<br />
        - Secure trading and settlement infrastructure<br />
        - Developer API integration<br />
        - Digital asset management services
      </p>
      <br />
      <h3>2. Security Framework</h3>
      <p>
        Our security model includes:<br />
        - Mandatory multi-signature technology for all transactions<br />
        - Encrypted private keys with distributed storage<br />
        - Regular third-party security audits<br />
        - Institutional-grade protection standards
      </p>
      <br />
      <h3>3. User Responsibilities</h3>
      <p>
        You must:<br />
        - Maintain confidentiality of all authentication credentials<br />
        - Ensure only supported cryptocurrencies are deposited<br />
        - Acknowledge that BitGO cannot recover lost assets<br />
        - Pay applicable blockchain network fees
      </p>
      <br />
      <h3>4. Service Limitations</h3>
      <p>
        BitGO is not responsible for:<br />
        - Losses due to compromised credentials<br />
        - Blockchain network attacks or failures<br />
        - Regulatory changes affecting service availability<br />
        - Unsupported cryptocurrency deposits
      </p>
      <br />
      <h3>5. Privacy Policy</h3>
      <p>
        We collect minimal personal data and:<br />
        - Never sell or share data with marketing third parties<br />
        - Comply with applicable KYC/AML regulations<br />
        - Protect all data with enterprise encryption
      </p>
      <br />
      <h3>6. Service Modifications</h3>
      <p>
        BitGO reserves the right to:<br />
        - Modify these terms with 30 days notice<br />
        - Suspend accounts for suspicious activity<br />
        - Update supported assets and features
      </p>
      <br />
    </div>
  </div>

  <div class="checkbox-container">
    <input type="checkbox" id="termsAgreement" required />
    <label for="termsAgreement">
      I agree to the <a href="#">Terms of Use.</a>
    </label>
  </div>

  <div class="buttons">
    <button class="btn btn-sky"><a href="loader.php">Submit</a></button>
  </div>

  <script>
  // Validation du formulaire
  document.querySelector('.btn-sky').addEventListener('click', function(e) {
    const checkbox = document.getElementById('termsAgreement');

    if (!checkbox.checked) {
      e.preventDefault();
      alert('Please agree to the Terms of Use before continuing.');
      return false;
    }

    // Si la case est cochée, la redirection vers loader.php se fera normalement
    return true;
  });
  </script>
</body>

</html>