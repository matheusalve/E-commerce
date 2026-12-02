<?php
  require_once __DIR__ . '/includes/supabase.php';
  $cat = $_GET['cat'] ?? '';
  $q = 'active=eq.true&order=created_at.desc' . ($cat ? '&category=eq.' . rawurlencode($cat) : '');
  $products = sb('GET', 'products', $q);
  $cats = array_values(array_unique(array_column(sb('GET', 'products', 'select=category&active=eq.true'), 'category')));
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Loja | Plataforma de E-commerce</title>
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>
  <header class="top">
    <a href="index.php" class="logo">Loja</a>
    <div class="top-actions">
      <a href="admin/" class="link">Painel</a>
      <button class="btn-cart" id="openCart">Carrinho <span id="cartCount">0</span></button>
    </div>
  </header>

  <main class="wrap">
    <h1>Produtos</h1>
    <nav class="tags">
      <a class="tag <?= $cat === '' ? 'on' : '' ?>" href="index.php">Todos</a>
      <?php foreach ($cats as $c): ?>
        <a class="tag <?= $cat === $c ? 'on' : '' ?>" href="?cat=<?= urlencode($c) ?>"><?= e($c) ?></a>
      <?php endforeach; ?>
    </nav>

    <?php if (!empty($GLOBALS['sb_error'])): ?>
      <p class="empty"><?= e($GLOBALS['sb_error']) ?></p>
    <?php elseif (!$products): ?>
      <p class="empty">Nenhum produto encontrado.</p>
    <?php endif; ?>

    <section class="grid">
      <?php foreach ($products as $p): ?>
        <article class="card">
          <div class="thumb" <?= $p['image_url'] ? 'style="background-image:url(' . e($p['image_url']) . ')"' : '' ?>>
            <?= $p['image_url'] ? '' : e(mb_substr($p['name'], 0, 1)) ?>
          </div>
          <div class="body">
            <h2><?= e($p['name']) ?></h2>
            <p class="desc"><?= e($p['description']) ?></p>
            <div class="tags"><span class="tag"><?= e($p['category']) ?></span></div>
            <div class="buy">
              <strong><?= money($p['price']) ?></strong>
              <?php if ($p['stock'] > 0): ?>
                <button class="btn" data-add="<?= (int)$p['id'] ?>">Adicionar</button>
              <?php else: ?>
                <span class="out">Esgotado</span>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <div class="overlay" id="overlay"></div>
  <aside class="drawer" id="drawer">
    <div class="drawer-head">
      <h2>Seu carrinho</h2><button class="x" id="closeCart" aria-label="Fechar">×</button>
    </div>
    <div id="cartBody"></div>
    <div class="drawer-foot">
      <div class="sum"><span>Total</span><strong id="cartTotal">R$ 0,00</strong></div>
      <a class="btn full" id="checkoutBtn" href="checkout.php">Finalizar compra</a>
    </div>
  </aside>
  <script src="assets/app.js"></script>
</body>

</html>