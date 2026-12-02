<?php
require_once __DIR__ . '/../config.php';

function sb(string $method, string $table, string $query = '', ?array $body = null): array
{
    $ch = curl_init(SUPABASE_URL . "/rest/v1/$table" . ($query ? "?$query" : ''));
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_HTTPHEADER     => [
            'apikey: ' . SUPABASE_KEY,
            ...(str_starts_with(SUPABASE_KEY, 'eyJ') ? ['Authorization: Bearer ' . SUPABASE_KEY] : []),
            'Content-Type: application/json',
            'Prefer: return=representation',
        ],
    ];
    if ($body !== null) $opts[CURLOPT_POSTFIELDS] = json_encode($body);
    curl_setopt_array($ch, $opts);
    $res = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($res === false) {
        $GLOBALS['sb_error'] = 'Erro cURL: ' . curl_error($ch);
        return [];
    }

    $data = json_decode($res, true);

    if ($httpCode >= 400) {
        $msg = is_array($data) ? ($data['message'] ?? $data['error'] ?? $res) : $res;
        $GLOBALS['sb_error'] = "Erro Supabase ($httpCode): $msg";
        return [];
    }

    return is_array($data) ? $data : [];
}

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function money($v): string
{
    return 'R$ ' . number_format((float)$v, 2, ',', '.');
}

// Carrinho (sessão): [product_id => quantidade]
function cart_items(): array
{
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return ['items' => [], 'total' => 0, 'count' => 0];
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $items = [];
    $total = 0;
    $count = 0;
    foreach (sb('GET', 'products', "id=in.($ids)&select=id,name,price,image_url,stock") as $p) {
        $q = min((int)$cart[$p['id']], (int)$p['stock']);
        if ($q < 1) continue;
        $p['qty'] = $q;
        $total += $p['price'] * $q;
        $count += $q;
        $items[] = $p;
    }
    return ['items' => $items, 'total' => $total, 'count' => $count];
}
