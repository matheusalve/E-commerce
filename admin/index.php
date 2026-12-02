<?php
require_once __DIR__ . '/../includes/supabase.php';

if (isset($_GET['logout'])) {
  unset($_SESSION['admin']);
  header('Location: index.php');
  exit;
}
if (isset($_POST['password'])) {
  if (hash_equals(ADMIN_PASSWORD, $_POST['password'])) $_SESSION['admin'] = true;
  else $loginError = 'Senha incorreta.';
}
$auth = !empty($_SESSION['admin']);

if ($auth && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  $a = $_POST['action'];
  if ($a === 'add') {
    sb('POST', 'products', '', [[
      'name' => trim($_POST['name']),
      'description' => trim($_POST['description']),
      'price' => (float)$_POST['price'],
      'stock' => (int)$_POST['stock'],
      'category' => trim($_POST['category']) ?: 'Geral',
      'image_url' => trim($_POST['image_url']) ?: null,
    ]]);
  } elseif ($a === 'delete') {
    sb('DELETE', 'products', 'id=eq.' . (int)$_POST['id']);
  } elseif ($a === 'status') {
    sb('PATCH', 'orders', 'id=eq.' . (int)$_POST['id'], ['status' => $_POST['status']]);
  }
  header('Location: index.php');
  exit;
}

if ($auth) {
  $products = sb('GET', 'products', 'order=created_at.desc');
  $orders = sb('GET', 'orders', 'order=created_at.desc&limit=50');
  $revenue = array_sum(array_map(fn($o) => $o['status'] === 'cancelado' ? 0 : $o['total'], $orders));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Painel administrativo</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
  <header class="top"><a href="../index.php" class="logo">Loja</a>
    <?php if ($auth): ?><a class="link" href="?logout=1">Sair</a><?php endif; ?></header>
  <main class="wrap">
    <?php if (!$auth): ?>
      <form method="post" class="panel narrow-box">
        <h1>Painel administrativo</h1>
        <?php if (!empty($loginError)): ?><p class="err"><?= e($loginError) ?></p><?php endif; ?>
        <label>Senha<input type="password" name="password" required autofocus></label>
        <button class="btn full">Entrar</button>
      </form>
    <?php else: ?>
      <h1>Painel administrativo</h1>
      <div class="stats">
        <div class="panel"><span class="desc">Pedidos</span><strong><?= count($orders) ?></strong></div>
        <div class="panel"><span class="desc">Receita</span><strong><?= money($revenue) ?></strong></div>
        <div class="panel"><span class="desc">Produtos</span><strong><?= count($products) ?></strong></div>
      </div>

      <h2>Novo produto</h2>
      <form method="post" class="panel formgrid">
        <input type="hidden" name="action" value="add">
        <input name="name" placeholder="Nome" required>
        <input name="category" placeholder="Categoria">
        <input name="price" type="number" step="0.01" min="0" placeholder="Preço" required>
        <input name="stock" type="number" min="0" placeholder="Estoque" required>
        <input name="image_url" placeholder="URL da imagem (opcional)">
        <input name="description" placeholder="Descrição">
        <button class="btn">Adicionar produto</button>
      </form>

      <h2>Produtos</h2>
      <div class="panel scroll">
        <table>
          <tr>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th></th>
          </tr>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><?= e($p['name']) ?></td>
              <td><?= e($p['category']) ?></td>
              <td><?= money($p['price']) ?></td>
              <td><?= (int)$p['stock'] ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Excluir este produto?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn-sm">Excluir</button></form>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>

      <h2>Pedidos</h2>
      <div class="panel scroll">
        <table>
          <tr>
            <th>#</th>
            <th>Cliente</th>
            <th>Pagamento</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td><?= (int)$o['id'] ?></td>
              <td><?= e($o['customer_name']) ?><br><small><?= e($o['email']) ?></small></td>
              <td><?= e($o['payment_method']) ?></td>
              <td><?= money($o['total']) ?></td>
              <td>
                <form method="post"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                  <select name="status" onchange="this.form.submit()">
                    <?php foreach (['pendente', 'pago', 'enviado', 'entregue', 'cancelado'] as $s): ?>
                      <option <?= $o['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    <?php endif; ?>
  </main>
</body>

</html>