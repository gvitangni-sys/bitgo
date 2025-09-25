<?php
// transaction-history.php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/transaction-handler.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user = getCurrentUser();
$transactions = getTransactionsByUser($user['id'], 20);

// Inclure le header
include_once __DIR__ . '/includes/header.php';
?>
<h1>Historique des transactions</h1>

<?php if (empty($transactions)): ?>
<p>Aucune transaction pour le moment.</p>
<?php else: ?>
<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
  <thead>
    <tr>
      <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd; background-color: #f8f9fa;">Date</th>
      <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd; background-color: #f8f9fa;">Type</th>
      <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd; background-color: #f8f9fa;">Montant
        Crypto</th>
      <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd; background-color: #f8f9fa;">Montant
        FCFA</th>
      <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd; background-color: #f8f9fa;">Statut</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($transactions as $transaction): ?>
    <tr>
      <td style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">
        <?= date('d/m/Y H:i', strtotime($transaction['created_at'])) ?></td>
      <td style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">
        <?= $transaction['transaction_type'] ?></td>
      <td style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;"><?= $transaction['crypto_amount'] ?>
        <?= $transaction['crypto_currency'] ?></td>
      <td style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">
        <?= number_format($transaction['fiat_amount'], 0) ?> XOF</td>
      <td style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;"><?= $transaction['status'] ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

</main>
</body>

</html>