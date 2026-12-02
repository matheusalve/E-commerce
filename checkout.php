<?php
require_once __DIR__ . '/includes/supabase.php';
$cart = cart_items();
$done = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $cart['items']) {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $method = $_POST['payment'] ?? 'pix';
  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Informe seu nome e um e-mail válido.';
  } else {
    // Pagamento simulado: troque por Mercado Pago / Stripe / Pagar.me
    $order = sb('POST', 'orders', '', [[
      'customer_name' => $name,
      'email' => $email,
      'payment_method' => $method,
      'total' => $cart['total'],
      'status' => $method === 'cartao' ? 'pago' : 'pendente',
    ]]);
    if (!empty($order[0]['id'])) {
      $oid = $order[0]['id'];
      sb('POST', 'order_items', '', array_map(fn($i) => [
        'order_id' => $oid,
        'product_id' => $i['id'],
        'name' => $i['name'],
        'price' => $i['price'],
        'quantity' => $i['qty'],
      ], $cart['items']));
      foreach ($cart['items'] as $i) {
        sb('PATCH', 'products', 'id=eq.' . (int)$i['id'], ['stock' => max(0, $i['stock'] - $i['qty'])]);
      }
      $_SESSION['cart'] = [];
      $done = $oid;
    } else {
      $error = 'Não foi possível registrar o pedido. Tente novamente.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout</title>
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>
  <header class="top"><a href="index.php" class="logo">Loja</a></header>
  <main class="wrap narrow">
    <?php if ($done): ?>
      <div class="panel center">
        <h1>Pedido #<?= (int)$done ?> confirmado</h1>
        <p class="desc">Enviaremos os detalhes para o seu e-mail.</p><a class="btn" href="index.php">Voltar à loja</a>
      </div>
    <?php elseif (!$cart['items']): ?>
      <div class="panel center">
        <h1>Carrinho vazio</h1><a class="btn" href="index.php">Ver produtos</a>
      </div>
    <?php else: ?>
      <h1>Finalizar compra</h1>
      <div class="two">
        <form method="post" class="panel">
          <?php if ($error): ?><p class="err"><?= e($error) ?></p><?php endif; ?>
          <label>Nome completo<input name="name" required value="<?= e($_POST['name'] ?? '') ?>"></label>
          <label>E-mail<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
          <label>Forma de pagamento
            <select name="payment">
              <option value="pix">Pix</option>
              <option value="cartao">Cartão de crédito</option>
              <option value="boleto">Boleto</option>
            </select>
          </label>
          <button class="btn full">Pagar <?= money($cart['total']) ?></button>
        </form>
        <div class="panel">
          <h2>Resumo</h2>
          <?php foreach ($cart['items'] as $i): ?>
            <div class="line"><span><?= (int)$i['qty'] ?>× <?= e($i['name']) ?></span><span><?= money($i['price'] * $i['qty']) ?></span></div>
          <?php endforeach; ?>
          <div class="line total"><span>Total</span><strong><?= money($cart['total']) ?></strong></div>
        </div>
      </div>
    <?php endif; ?>
  </main>
</body>

</html>