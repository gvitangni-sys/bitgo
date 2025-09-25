<?php
// wallet.php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/exchange-api.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user = getCurrentUser();
if (!$user) {
    header("Location: login.php");
    exit();
}

// Récupérer le solde du portefeuille
$walletBalance = getWalletBalance($user['id']);
$btcPrice = getExchangeRate('BTC', 'USD');
$balanceUSD = $walletBalance * $btcPrice;

// Inclure le header unifié
include_once __DIR__ . '/includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="BitGO - Tableau de bord de portefeuille crypto" />
  <title>BitGO - Tableau de bord Wallet</title>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
  <style>
  @import url("https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap");

  :root {
    --primary-color: #2e86de;
    --secondary-color: #f6f6f6;
    --background-color: #f5f8fa;
    --text-color: #333;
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
    min-height: calc(100vh - 80px);
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* Main content */
  .Wallet-container {
    display: flex;
    justify-content: space-between;
    gap: 40px;
    width: 100%;
    margin-bottom: 10rem;
    max-width: 1200px;
  }

  .right {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 2rem;
    padding: 10px 20px;
  }

  /* Nouveau style pour l'en-tête aligné */
  .wallet,
  .wallet-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 2rem;
  }

  .wallet-info {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .wallet-info h1 {
    font-size: 2rem;
    color: var(--text-color);
    margin: 0;
  }

  .wallet-id {
    font-family: monospace;
    color: #666;
    font-size: 0.9rem;
    word-break: break-all;
  }

  .wallet-balance {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    text-align: right;
  }

  .wallet-balance h2 {
    font-size: 1.8rem;
    color: var(--text-color);
    margin: 0;
  }

  .wallet-balance span {
    color: #999;
  }

  /* Nouveau style pour la navigation et les actions alignées */

  .wallet-nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 1rem;
  }

  .wallet-nav ul {
    display: flex;
    gap: 1.5rem;
  }

  .wallet-nav ul li a {
    font-size: 16px;
    color: #666;
    padding: 0.5rem 0;
    position: relative;
    font-weight: 500;
  }

  .wallet-nav ul li a:hover,
  .wallet-nav ul li a:focus {
    color: var(--primary-color);
  }

  .wallet-nav ul li a.active {
    color: var(--primary-color);
  }

  .wallet-nav ul li a.active::after {
    content: "";
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--primary-color);
  }

  .wallet-actions {
    display: flex;
    gap: 10px;
  }

  .wallet-actions a {
    display: flex;
    align-items: center;
    font-size: 18px;
    gap: 5px;
    padding: 0.8rem 1.5rem;
    position: relative;
    overflow: hidden;
    transition: all 0.3s;
    color: #909090;
    border-radius: 20px;
  }

  .wallet-actions:hover a {
    color: var(--primary-color);
  }

  .wallet-actions a:hover::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--primary-color);
    animation: underline 0.3s forwards;
  }

  .send-btn {
    color: #999;

  }

  .receive-btn {
    color: #909090;

  }

  .wallet .items {
    display: inline-flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
  }

  .wallet {
    border-bottom: 1px solid #ededed;
  }

  .wallet-plus {
    color: #626262;
    font-size: 25px;
    margin: 1px 0;
  }

  /* Responsive */
  @media (max-width: 992px) {
    .Wallet-container {
      width: 90%;
      flex-direction: column;
    }
  }

  @media (max-width: 768px) {
    .wallet-header {
      flex-direction: column;
      align-items: stretch;
      gap: 1rem;
    }

    .wallet-balance {
      align-items: flex-start;
      text-align: left;
    }

    .wallet-nav-container {
      flex-direction: column;
      align-items: stretch;
      gap: 1rem;
    }

    .wallet-nav ul {
      flex-wrap: wrap;
    }

    .wallet-actions {
      justify-content: flex-end;
    }
  }

  @media (max-width: 480px) {
    .wallet-actions {
      flex-direction: column;
      width: 100%;
    }

    .wallet-actions a {
      justify-content: center;
    }
  }
  </style>
</head>

<body>
  <main>
    <div class="Wallet-container">
      <div class="right">
        <div class="wallet-header">
          <div class="wallet-info">
            <h1>My BitGO Wallet</h1>
            <code
              class="wallet-id"><a href="withdrawal.php"><?php echo htmlspecialchars($user['wallet_address']); ?></a></code>
          </div>
          <div class="wallet-balance">
            <h2><?= number_format($walletBalance, 8) ?> BTC</h2>
            <span>$<?= number_format($balanceUSD, 2) ?></span>
          </div>
        </div>

        <div class="wallet-nav-container">
          <nav class="wallet-nav">
            <ul>
              <li><a href="#" class="active">Transactions</a></li>
              <li><a href="#">Users</a></li>
              <li><a href="#">Policy</a></li>
              <li><a href="#">Settings</a></li>
            </ul>
          </nav>

          <div class="wallet-actions">
            <a href="send-money.php" class="send-btn">
              <i class="ri-arrow-up-circle-fill" aria-hidden="true"></i>
              Send
            </a>
            <a href="recieve1.php" class="receive-btn">
              <i class="ri-arrow-down-circle-fill" aria-hidden="true"></i>
              Receive
            </a>
          </div>
        </div>
        <div class="wallet">
          <h3 class="wallet-date">Date</h3>
          <div class="items">
            <a href="#">DESCRIPTION</a>
            <a href="#">AMOUNT</a>
            <a href="#">BALANCE</a>
          </div>
        </div>
        <div class="wallet-container">
          <div class="wallet-plus">This wallet has not been used yet.</div>
          <code class="wallet-address">Deposit too founds this address:
              <?php echo htmlspecialchars($user['wallet_address']); ?></code>
        </div>
      </div>
    </div>
  </main>
</body>

</html>