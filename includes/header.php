<?php
// includes/header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inclure les fonctions nécessaires
require_once __DIR__ . '/functions.php';

$user = null;
if (isLoggedIn()) {
    $user = getCurrentUser();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BitGO Afrique</title>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
  <style>
  :root {
    --primary-color: #2e86de;
    --secondary-color: #f6f6f6;
    --header-bg: rgba(33, 31, 28, 0.849);
    --dropdown-bg: #2c3e50;
    --dropdown-hover: #34495e;
  }

  * {
    text-decoration: none;
    list-style: none;
    padding-top: 5px;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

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
    font-size: 25px;
    color: #fff;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .logo i {
    font-size: 14px;
    color: #fff;
    background: var(--primary-color);
    padding: 6px 10px;
    border-radius: 30% 5% 45% 20% / 75% 5% 95% 50%;
  }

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
  }

  .navbar ul li a:hover,
  .navbar ul li a:focus {
    background: var(--secondary-color);
    color: var(--primary-color);
    outline: none;
  }

  .dropdown {
    position: relative;
    width: 40%;
  }

  .dropdown ul {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 2rem;
  }

  .dropdown ul li {
    position: relative;
  }

  .dropdown ul li a {
    font-size: 16px;
    color: var(--secondary-color);
    display: flex;
    align-items: center;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .dropdown ul li a:hover {
    color: var(--primary-color);
  }

  .dropdown ul li a i {
    margin-left: 0.5rem;
    transition: transform 0.3s ease;
  }

  /* Menu déroulant */
  .dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: var(--dropdown-bg);
    border-radius: 8px;
    padding: 10px 0;
    min-width: 200px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 1001;
  }

  .dropdown-menu.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
  }

  .dropdown-menu li {
    margin: 0;
  }

  .dropdown-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: var(--secondary-color);
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
  }

  .dropdown-menu a:hover {
    background: var(--dropdown-hover);
    color: var(--primary-color);
    border-left-color: var(--primary-color);
  }

  .dropdown-menu a i {
    font-size: 18px;
    width: 20px;
  }

  .dropdown-menu .divider {
    height: 1px;
    background: rgba(255, 255, 255, 0.1);
    margin: 8px 0;
  }

  .user-info {
    padding: 12px 20px;
    color: #bdc3c7;
    font-size: 14px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 8px;
  }

  .user-email {
    font-weight: 500;
    color: var(--secondary-color);
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  /* Animation de la flèche */
  .dropdown-toggle .arrow {
    transition: transform 0.3s ease;
  }

  .dropdown-toggle.show .arrow {
    transform: rotate(180deg);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .dropdown {
      width: auto;
    }
    
    .dropdown-menu {
      right: -20px;
      min-width: 180px;
    }
    
    header {
      padding: 12px;
    }
    
    .navbar ul {
      gap: 0.5rem;
    }
  }
  </style>
</head>

<body>
  <header>
    <div class="logo">
      <a href="index.php"><i class="ri-btc-fill" aria-hidden="true"></i> BitGO </a>
    </div>

    <nav class="navbar" aria-label="Main navigation">
      <ul>
        <li><a href="wallet.php">Wallet</a></li>
        <li><a href="send-money.php">Send</a></li>
        <li><a href="withdrawal.php">Withdraw</a></li>
        <li><a href="transaction-history.php">History</a></li>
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
          <a href="#" class="dropdown-toggle" id="userDropdown">
            <?= htmlspecialchars($user['email'] ?? 'Utilisateur') ?>
            <i class="ri-arrow-down-s-fill arrow" aria-hidden="true"></i>
          </a>
          <ul class="dropdown-menu" id="userDropdownMenu">
            <div class="user-info">
              <span>Connecté en tant que</span>
              <span class="user-email"><?= htmlspecialchars($user['email'] ?? 'Utilisateur') ?></span>
            </div>
            <li><a href="account.php"><i class="ri-user-line"></i> Mon Profil</a></li>
            <li><a href="wallet.php"><i class="ri-wallet-3-line"></i> Mon Portefeuille</a></li>
            <li><a href="transaction-history.php"><i class="ri-history-line"></i> Historique</a></li>
            <div class="divider"></div>
            <li><a href="settings.php"><i class="ri-settings-3-line"></i> Paramètres</a></li>
            <li><a href="help.php"><i class="ri-customer-service-2-line"></i> Aide</a></li>
            <div class="divider"></div>
            <li>
              <a href="#" id="logoutBtn" style="color: #e74c3c;">
                <i class="ri-logout-box-r-line"></i> Déconnexion
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </header>
  <main style="margin-top: 80px;">

  <!-- Formulaire de déconnexion caché -->
  <form id="logoutForm" action="logout.php" method="POST" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  </form>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const dropdownToggle = document.getElementById('userDropdown');
    const dropdownMenu = document.getElementById('userDropdownMenu');
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutForm = document.getElementById('logoutForm');

    // Toggle dropdown
    dropdownToggle.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      
      const isShowing = dropdownMenu.classList.contains('show');
      
      // Fermer tous les dropdowns ouverts
      document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
        if (menu !== dropdownMenu) {
          menu.classList.remove('show');
          menu.previousElementSibling.classList.remove('show');
        }
      });
      
      // Toggle le dropdown actuel
      if (isShowing) {
        dropdownMenu.classList.remove('show');
        dropdownToggle.classList.remove('show');
      } else {
        dropdownMenu.classList.add('show');
        dropdownToggle.classList.add('show');
      }
    });

    // Fermer le dropdown en cliquant à l'extérieur
    document.addEventListener('click', function(e) {
      if (!dropdownToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.remove('show');
        dropdownToggle.classList.remove('show');
      }
    });

    // Empêcher la fermeture quand on clique dans le dropdown
    dropdownMenu.addEventListener('click', function(e) {
      e.stopPropagation();
    });

    // Déconnexion
    logoutBtn.addEventListener('click', function(e) {
      e.preventDefault();
      logoutForm.submit();
    });

    // Fermer le dropdown en appuyant sur Échap
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        dropdownMenu.classList.remove('show');
        dropdownToggle.classList.remove('show');
      }
    });
  });
  </script>