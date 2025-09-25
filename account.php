<?php
// account.php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/exchange-api.php';

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Récupérer les informations de l'utilisateur connecté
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
  <title>BitGO - Tableau de bord <?= htmlspecialchars($user['email']) ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
  @import url("https://fonts.googleapis.com/css2?family=Roboto&display=swap");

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
  }

  .right {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  .wallet-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .after-border {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 1rem;
    border-top: 1px solid #999;
  }

  .after-border h4 a {
    color: #000;
  }

  .after-border i {
    color: #2e86de;
    padding: 5px;
    border-radius: 50%;
    border: 1px solid #2e86de;
  }

  .items {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
  }

  .wallet-heading .items h3,
  .wallet-heading h4,
  .items span {
    color: #999;
  }

  button {
    margin-top: 5rem;
    font-weight: bold;
    padding: 0.8rem 1.5rem;
    background: transparent;
    color: #2e86de;
    border: 2px solid #2e86de;
    border-radius: 4px;
    cursor: pointer;
    align-self: flex-start;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-shadow: 4px 4px 32px #4d95dca0;
  }

  .left {
    flex: 1;
    background: none;
    border-radius: 8px;
  }

  .wallet-stats table {
    width: 100%;
    border-collapse: collapse;
  }

  .wallet-stats th,
  .wallet-stats td {
    padding: 0.75rem;
    font-size: 16px;
    text-align: left;
    color: #999;
    border-bottom: 1px solid #eee;
  }

  .wallet-stats td strong {
    margin: 0 0.5rem;
    color: #000;
  }

  .wallet-stats th h4 {
    color: #2e86de;
    font-size: 20px;
  }

  .wallet-stats tr:last-child td {
    border-bottom: none;
  }

  .wallet-stats tr td h4 {
    color: #2ecc71;
  }

  .chart-container {
    height: 200px;
    margin-bottom: 1.5rem;
    position: relative;
  }

  .left {
    display: flex;
    flex-direction: column;
  }

  .chart-container {
    height: 300px;
    margin-bottom: 1.5rem;
    position: relative;
  }

  canvas {
    margin-top: 40px;
  }

  /* Responsive pour petits écrans */
  @media (max-width: 768px) {
    .wallet-stats td {
      display: block;
      width: 100%;
    }

    .wallet-stats tr {
      display: flex;
      flex-wrap: wrap;
      margin-bottom: 1rem;
    }
  }
  </style>
</head>

<body>
  <main>
    <div class="Wallet-container">
      <div class="right">
        <div class="wallet-heading">
          <h1>Wallet</h1>
          <div class="items">
            <h2><?= number_format($walletBalance, 8) ?> BTC</h2>
            <span>$<?= number_format($balanceUSD, 2) ?></span>
          </div>
        </div>

        <div class="wallet-heading">
          <h4>NAME</h4>
          <div class="items">
            <h3>BALANCE</h3>
          </div>
        </div>

        <div class="after-border">
          <h4>
            <a href="wallet.php"><i class="fa-solid fa-bolt"></i> My BitGO Wallet</a>
          </h4>
          <div class="items">
            <h3><?= number_format($walletBalance, 8) ?></h3>
            <span>$<?= number_format($balanceUSD, 2) ?></span>
          </div>
        </div>

        <button><i class="fa-solid fa-plus"></i> Create a Wallet</button>
      </div>

      <div class="left">
        <div class="wallet-stats">
          <table>
            <thead>
              <tr>
                <th>Price</th>
                <th></th>
                <th></th>
                <th>
                  <h4>$<?= number_format($btcPrice, 2) ?></h4>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>High<strong>$9,951.57</strong></td>
                <td>24h</td>
                <td></td>
                <td>
                  <h4><i class="fa-solid fa-up-long"></i> +116.68 (1.18%)</h4>
                </td>
              </tr>
              <tr>
                <td>Low<strong>$9,502.61</strong></td>
                <td>Global Vol</td>
                <td></td>
                <td>$106,873.21</td>
              </tr>
            </tbody>
          </table>
          <div class="chart-container">
            <canvas id="priceChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
  document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById("priceChart").getContext("2d");

    const priceChart = new Chart(ctx, {
      type: "line",
      data: {
        labels: ["1w", "1m", "3m", "6m", "1y"],
        datasets: [{
          label: "BTC Price",
          data: [8500, 9200, 9831, 10500, 9800],
          borderColor: "#2e86de",
          backgroundColor: "rgba(46, 134, 222, 0.1)",
          borderWidth: 2,
          tension: 0.4,
          fill: true,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          },
          tooltip: {
            enabled: true,
            callbacks: {
              label: function(context) {
                return '$' + context.raw.toLocaleString();
              }
            }
          },
        },
        scales: {
          y: {
            beginAtZero: false,
            grid: {
              color: "rgba(0, 0, 0, 0.05)",
            },
            ticks: {
              callback: function(value) {
                return "$" + value.toLocaleString();
              },
            },
          },
          x: {
            position: "top",
            grid: {
              display: false,
            },
            ticks: {
              padding: 15,
            },
          },
        },
        layout: {
          padding: {
            top: 10,
          },
        },
      },
    });
  });
  </script>
</body>

</html>