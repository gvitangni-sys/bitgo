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
  <style>
  html,
  body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
    background: #fff;
    overflow: hidden;
    font-family: Arial, sans-serif;
  }

  .loader-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 30px;
  }

  .circle-container {
    position: relative;
    width: 280px;
    height: 280px;
  }

  .outer {
    width: 100%;
    height: 100%;
    background: #4795e3;
    border-radius: 50%;
    animation: rotate 2s ease infinite;
  }

  @keyframes rotate {
    to {
      transform: rotate(360deg);
    }
  }

  .inner {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    width: 275px;
    height: 275px;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border-radius: 50%;
  }

  .inner span {
    font-size: 60px;
    font-weight: 800;
    color: #4795e3;
  }

  .outer.activer-loader {
    animation: rotate 2s ease infinite;
  }

  .outer.activer-loader-2 {
    animation: rotate 3s ease;
  }

  /* Barre de progression */
  .progress-container {
    width: 280px;
    margin-top: 20px;
    text-align: center;
  }

  .progress-text {
    margin-bottom: 10px;
    font-size: 18px;
    color: #4795e3;
    font-weight: bold;
  }

  .progress-bar {
    width: 100%;
    height: 10px;
    background-color: #f0f0f0;
    border-radius: 5px;
    overflow: hidden;
  }

  .progress {
    height: 100%;
    width: 0%;
    background-color: #4795e3;
    transition: width 0.2s ease;
  }
  </style>
</head>

<body>
  <div class="loader-container">
    <div class="circle-container">
      <div class="outer"></div>
      <div class="inner">
        <span>0%</span>
      </div>
    </div>

    <div class="progress-container">
      <div class="progress-text">Creating wallet...</div>
      <div class="progress-bar">
        <div class="progress"></div>
      </div>
    </div>
  </div>

  <script>
  let outer = document.querySelector(".outer");
  let inner = document.querySelector(".inner");
  let percent = document.querySelector(".inner span");
  let progressBar = document.querySelector(".progress");
  let progressText = document.querySelector(".progress-text");

  // Démarrer automatiquement l'animation au chargement
  document.addEventListener("DOMContentLoaded", function() {
    let count = 0;
    let loading = setInterval(animate, 20); // Accéléré pour une meilleure expérience

    function animate() {
      if (count == 100) {
        outer.classList.remove("activer-loader");
        outer.classList.add("activer-loader-2");
        progressText.textContent = "Wallet created!";
        clearInterval(loading);

        // Redirection vers dowloader.php après 1 seconde
        setTimeout(function() {
          window.location.href = "dowloader.php";
        }, 1000);
      } else {
        count = count + 1;
        percent.textContent = count + "%";
        progressBar.style.width = count + "%";
        outer.classList.add("activer-loader");
      }
    }
  });
  </script>
</body>

</html>