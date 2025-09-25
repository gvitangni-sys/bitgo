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
$user_email = $user ? $user['email'] : 'demo@bitit.io';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Wallet Creation - BitGO</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
  <style>
  :root {
    --primary-color: #4795e3;
    --secondary-color: #ffffff;
    --background-color: #ffffff;
    --text-color: #333333;
    --header-bg: rgba(0, 0, 0, 0.8);
    --gray-text: #696767;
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

  /* Main content */
  main {
    min-height: calc(90vh - 80px);
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    padding: 20px;
  }

  .loader-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    max-width: 600px;
    margin-top: 2rem;
    gap: 40px;
  }

  .title-container {
    text-align: center;
    width: 100%;
    max-width: 500px;
  }

  .title-container h1 {
    color: var(--primary-color);
    font-size: 16px;
    margin-bottom: 20px;
    font-weight: 600;
  }

  .title-container p {
    margin-top: 10px;
    padding: 10px 16px;
    line-height: 1.6;
    color: var(--gray-text);
    font-size: 16px;
  }

  .progress-container {
    width: 90%;
    text-align: center;
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .progress-text {
    font-size: 16px;
    color: var(--gray-text);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    line-height: 1.2;
  }

  .progress-text a {
    color: var(--primary-color);
    font-size: 16px;
    font-weight: bold;
  }

  .progress-text span {
    font-weight: 600;
    color: var(--text-color);
  }

  .buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
  }

  .btn {
    height: 50px;
    padding: 0 30px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    font-weight: 500;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s;
  }

  .btn-sky {
    background-color: var(--primary-color);
  }

  .btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  /* Responsive adjustments */
  @media (max-width: 768px) {
    header {
      flex-direction: column;
      padding: 12px;
    }

    .navbar ul,
    .dropdown ul {
      justify-content: center;
      gap: 0.5rem;
      margin-top: 10px;
    }

    .dropdown {
      width: 100%;
    }

    .title-container h1 {
      font-size: 20px;
    }

    .title-container p {
      font-size: 14px;
    }

    .buttons {
      flex-direction: column;
      width: 100%;
    }

    .btn {
      width: 100%;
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

  <main>
    <div class="loader-container">
      <div class="title-container">
        <h1>Confirm that you have stored your keyCard securely</h1>
        <p>
          The key contains important information which can <br />
          be used to recover Bitcoin from your wallet in several
          <br />situations. Each BitGO wallet has its own, unique <br />
          keyCard.
        </p>
      </div>

      <div class="progress-container">
        <div class="progress-text">
          <a href="#">Click here</a> if the keycard didn't download
          automatically
          <p>(Look for the keyCard in your <span>download</span> folder)</p>
        </div>

        <div class="buttons">
          <button class="btn btn-sky">
            <a href="comfirm1.php">Confirm</a>
          </button>
        </div>
      </div>
    </div>
  </main>
</body>

</html>