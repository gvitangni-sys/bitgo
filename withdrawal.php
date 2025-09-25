<?php
// withdrawal.php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/transaction-handler.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $withdrawalCode = strtoupper(trim($_POST['withdrawal_code']));
    
    if (validateWithdrawalCode($withdrawalCode)) {
        $success = "Retrait approuvé. Code: $withdrawalCode";
    } else {
        $error = "Code de retrait invalide ou expiré";
    }
}

// Inclure le header
include_once __DIR__ . '/includes/header.php';
?>
<h1>Retirer en espèces (FCFA)</h1>

<form method="POST">
  <div style="margin: 10px 0;">
    <label>Code de retrait:</label>
    <input type="text" name="withdrawal_code" required style="padding: 8px; width: 200px;">
  </div>

  <button type="submit"
    style="padding: 10px 20px; background: #2e86de; color: white; border: none; border-radius: 5px; cursor: pointer;">Valider
    le retrait</button>
</form>

<?php if ($error): ?>
<div style="color: red; padding: 10px; background: #ffebee; border-radius: 5px; margin: 10px 0;"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
<div style="color: green; padding: 10px; background: #e8f5e9; border-radius: 5px; margin: 10px 0;"><?= $success ?></div>
<?php endif; ?>

<div style="margin-top: 20px;">
  <h3>Points de retrait disponibles:</h3>
  <ul>
    <li>Dakar, Sénégal - Rue Mohamed V</li>
    <li>Abidjan, Côte d'Ivoire - Plateau</li>
    <li>Lomé, Togo - Avenue de la Libération</li>
    <li>Douala, Cameroun - Bonanjo</li>
  </ul>
</div>

</main>
</body>

</html>