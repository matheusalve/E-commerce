<?php
require_once __DIR__ . '/../includes/supabase.php';
header('Content-Type: application/json');

$in = json_decode(file_get_contents('php://input'), true) ?: [];
$id = (int)($in['id'] ?? 0);
$_SESSION['cart'] = $_SESSION['cart'] ?? [];

switch ($in['action'] ?? 'get') {
    case 'add':
        if ($id) $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
        break;
    case 'set':
        if ($id) {
            $q = (int)($in['qty'] ?? 0);
            if ($q > 0) $_SESSION['cart'][$id] = $q;
            else unset($_SESSION['cart'][$id]);
        }
        break;
    case 'remove':
        unset($_SESSION['cart'][$id]);
        break;
}
echo json_encode(cart_items());
