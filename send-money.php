<?php
// send-money.php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/exchange-api.php';
require_once __DIR__ . '/includes/transaction-handler.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user = getCurrentUser();
$error = '';
$success = '';

// Récupérer les taux actuels
$btcRate = getExchangeRate('BTC', 'XOF');
$ethRate = getExchangeRate('ETH', 'XOF');
$usdtRate = getExchangeRate('USDT', 'XOF');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)$_POST['amount'];
    $currency = $_POST['currency'];
    $recipient = trim($_POST['recipient']);
    
    if ($amount <= 0) {
        $error = "Montant invalide";
    } elseif (empty($recipient)) {
        $error = "Veuillez saisir le nom du bénéficiaire";
    } else {
        // Calculer le montant en FCFA
        $fiatAmount = convertCryptoToFiat($amount, $currency, 'XOF');
        
        // Générer un code de retrait
        $withdrawalCode = strtoupper(substr(md5(uniqid()), 0, 8));
        
        // Créer la transaction
        if (createTransaction($user['id'], 'withdrawal', $amount, $currency, $fiatAmount, $withdrawalCode)) {
            $success = "Transaction créée! Code de retrait: <strong>$withdrawalCode</strong>";
        } else {
            $error = "Erreur lors de la création de la transaction";
        }
    }
}

// Inclure le header
include_once __DIR__ . '/includes/header.php';
?>
<h1>Envoyer de l'argent en Afrique</h1>

<div class="exchange-rate" style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;">
  <h3>Taux de change actuels:</h3>
  <div style="display: flex; justify-content: space-between; margin: 5px 0;">
    <span>1 BTC =</span> <span><?= number_format($btcRate, 2) ?> XOF</span>
  </div>
  <div style="display: flex; justify-content: space-between; margin: 5px 0;">
    <span>1 ETH =</span> <span><?= number_format($ethRate, 2) ?> XOF</span>
  </div>
  <div style="display: flex; justify-content: space-between; margin: 5px 0;">
    <span>1 USDT =</span> <span><?= number_format($usdtRate, 2) ?> XOF</span>
  </div>
</div>

<form method="POST">
  <div style="margin: 10px 0;">
    <label>Cryptomonnaie:</label>
    <select name="currency" required style="padding: 8px; width: 200px;">
      <option value="BTC">Bitcoin (BTC)</option>
      <option value="ETH">Ethereum (ETH)</option>
      <option value="USDT">USDT</option>
    </select>
  </div>

  <div style="margin: 10px 0;">
    <label>Montant:</label>
    <input type="number" name="amount" step="0.00000001" required style="padding: 8px; width: 200px;">
  </div>

  <div style="margin: 10px 0;">
    <label>Bénéficiaire:</label>
    <input type="text" name="recipient" placeholder="Nom complet du bénéficiaire" required
      style="padding: 8px; width: 300px;">
  </div>

  <button type="submit"
    style="padding: 10px 20px; background: #2e86de; color: white; border: none; border-radius: 5px; cursor: pointer;">Envoyer</button>
</form>

<?php if ($error): ?>
<div style="color: red; padding: 10px; background: #ffebee; border-radius: 5px; margin: 10px 0;"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
<div style="color: green; padding: 10px; background: #e8f5e9; border-radius: 5px; margin: 10px 0;"><?= $success ?></div>
<?php endif; ?>

</main>
</body>

</html>