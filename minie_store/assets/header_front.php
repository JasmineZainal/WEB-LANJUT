<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

// Cek login
$loggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? "Guest";
$userAvatar = $_SESSION['user_avatar'] ?? "/minie_store/img/default-avatar.png";

// Wishlist count
$wishlistCount = count($_SESSION['wishlist'] ?? []);

// Cart count
$totalCart = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $qty) {
        $totalCart += $qty;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>minie_store</title>

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="/minie_store/assets/css/style.css">

<style>
/* 💖 LOGO GLOW */
.logo-glow {
  font-size: 26px;
  font-weight: 900;
  background: linear-gradient(90deg,#ff4da6,#ff77b7,#ff4da6);
  background-size: 300% 300%;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: shimmer 6s ease infinite;
  text-shadow: 0 0 10px rgba(255,77,166,0.3);
}

.logo-glow span {
  color: #ff2f8e;
  -webkit-text-fill-color: #ff2f8e;
  font-weight: 800;
}

@keyframes shimmer {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* Avatar Glow */
.avatar-ring {
  border: 2px solid #ff77b7;
  padding: 2px;
  box-shadow: 0 0 10px rgba(255,77,166,0.4);
}

/* Navbar link */
.nav-link {
  font-weight: 600;
  transition: 0.2s;
}
.nav-link:hover {
  color: #ff4da6;
  transform: translateY(-1px);
}

/* Bubble badge */
.bubble {
  background: #ff4da6;
  color: white;
  font-size: 12px;
  padding: 2px 6px;
  border-radius: 999px;
  position: absolute;
  top: -8px;
  right: -10px;
}

/* Cart shake animation */
@keyframes shakeCart {
  0% { transform: rotate(0deg); }
  25% { transform: rotate(10deg); }
  50% { transform: rotate(-10deg); }
  75% { transform: rotate(10deg); }
  100% { transform: rotate(0deg); }
}

.cart-shake {
  animation: shakeCart 0.5s ease;
}
</style>
</head>

<body class="bg-gray-50">

<header class="bg-white sticky top-0 z-50 shadow-md border-b border-pink-100">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between gap-6">

    <!-- 🌸 LOGO -->
    <a href="/minie_store/index.php" class="logo-glow">
      minie<span>_store</span>
    </a>

    <!-- 🔍 SEARCH -->
    <form action="/minie_store/index.php" method="GET"
          class="flex-1 max-w-xl relative">

      <input type="search" name="q"
             value="<?= isset($_GET['q']) ? e($_GET['q']) : '' ?>"
             placeholder="Cari outfit kece kamu..."
             class="w-full px-5 py-2.5 rounded-full border border-pink-200 shadow-sm focus:ring-2 focus:ring-pink-400 focus:outline-none">

      <button type="submit"
              class="absolute right-1 top-1 bg-pink-500 hover:bg-pink-600 text-white px-5 py-1.5 rounded-full font-semibold">
        Cari
      </button>
    </form>

    <!-- 💗 MENU KANAN -->
    <div class="flex items-center gap-6 text-gray-700">

      <a href="/minie_store/dashboard.php" class="nav-link">Dashboard</a>

      <!-- Wishlist -->
      <a href="/minie_store/wishlist.php" class="relative text-xl">
        💗
        <?php if($wishlistCount > 0): ?>
          <span class="bubble"><?= $wishlistCount ?></span>
        <?php endif; ?>
      </a>

      <!-- Cart -->
      <a href="/minie_store/cart.php" id="cartIcon" class="relative text-xl">

        🛒

        <?php if($totalCart > 0): ?>
        <span id="cartBadge"
              class="absolute -top-2 -right-2 
                     bg-pink-500 text-white text-xs 
                     w-5 h-5 flex items-center justify-center 
                     rounded-full animate-pulse">
          <?= $totalCart ?>
        </span>
        <?php endif; ?>
      </a>

      <?php if($loggedIn): ?>
      <!-- 👤 PROFILE -->
      <div class="relative">

        <button onclick="toggleUserDropdown()"
                class="flex items-center gap-2">

          <div class="avatar-ring rounded-full">
            <img src="<?= $userAvatar ?>" 
                 onerror="this.src='/minie_store/img/default-avatar.png'"
                 class="w-9 h-9 rounded-full object-cover">
          </div>

          <span class="font-medium"><?= htmlspecialchars($userName) ?></span>
        </button>

        <!-- DROPDOWN -->
        <div id="userDropdown"
             class="hidden absolute right-0 mt-3 bg-white rounded-xl shadow-lg w-48 border border-pink-100 overflow-hidden">

          <a href="/minie_store/profile.php"
             class="block px-4 py-2 hover:bg-pink-50">💗 Profile</a>

          <a href="/minie_store/dashboard.php"
             class="block px-4 py-2 hover:bg-pink-50">📦 Pesanan Saya</a>

          <a href="/minie_store/logout.php"
             class="block px-4 py-2 text-red-500 hover:bg-pink-50">🚪 Logout</a>
        </div>
      </div>

      <?php else: ?>
      <a href="/minie_store/login.php"
         class="bg-pink-500 text-white px-4 py-2 rounded-full hover:bg-pink-600 transition">
        Login
      </a>
      <?php endif; ?>

    </div>
  </div>
</header>

<script>
function toggleUserDropdown(){
  document.getElementById("userDropdown").classList.toggle("hidden");
}

// Animasi keranjang waktu klik
document.addEventListener("DOMContentLoaded", () => {

  const btnCart = document.getElementById("btnCart");
  const cartIcon = document.getElementById("cartIcon");

  if(btnCart && cartIcon){
    btnCart.addEventListener("click", () => {
      cartIcon.classList.add("cart-shake");

      setTimeout(() => {
        cartIcon.classList.remove("cart-shake");
      }, 500);
    });
  }

});
</script>

<main class="max-w-7xl mx-auto px-6 py-6">
