<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function cart_items(): array {
  return isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function cart_count(): int {
  $c = 0;
  foreach (cart_items() as $qty) $c += (int)$qty;
  return $c;
}

function cart_add(int $productId, int $qty = 1): void {
  if ($productId <= 0) return;
  $qty = max(1, $qty);
  $_SESSION['cart'] ??= [];
  $_SESSION['cart'][$productId] = (int)($_SESSION['cart'][$productId] ?? 0) + $qty;
}

function cart_set(int $productId, int $qty): void {
  if ($productId <= 0) return;
  $_SESSION['cart'] ??= [];
  if ($qty <= 0) {
    unset($_SESSION['cart'][$productId]);
  } else {
    $_SESSION['cart'][$productId] = $qty;
  }
}

function cart_remove(int $productId): void {
  if (!isset($_SESSION['cart'])) return;
  unset($_SESSION['cart'][$productId]);
}

function cart_clear(): void {
  unset($_SESSION['cart']);
}
