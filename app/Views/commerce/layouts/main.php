<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'BookCommerce' ?></title>
  <?= vite([]) ?>
</head>

<body>

  <div class="navbar bg-base-100 shadow-sm px-4 lg:px-8 gap-4">

    <!-- Kiri: logo + menu -->
    <div class="flex-1 flex items-center gap-6">
      <a href="/" class="btn btn-ghost text-xl">BookCommerce</a>

      <ul class="menu menu-horizontal px-1 gap-1 hidden md:flex">
        <li>
          <a href="/" class="<?= url_is('/') ? 'font-semibold text-primary' : '' ?>">
            Products
          </a>
        </li>
        <li>
          <a href="/categories" class="<?= url_is('categories*') ? 'font-semibold text-primary' : '' ?>">
            Kategori
          </a>
        </li>
      </ul>
    </div>

    <!-- Tengah: search -->
    <div class="flex-none w-full max-w-md">
      <form action="/" method="get" class="w-full">
        <label class="input input-bordered flex items-center gap-2 w-full">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="7"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input
            type="text"
            name="q"
            value="<?= esc($_GET['q'] ?? '') ?>"
            placeholder="Cari judul buku atau nama penulis..."
            class="grow">
        </label>
      </form>
    </div>

    <!-- Kanan: cart + login/profile -->
    <div class="flex-none flex items-center gap-2">

      <!-- Cart -->
      <a href="<?= session()->get('isLoggedIn') ? '/cart' : '/login' ?>" class="btn btn-ghost btn-circle" aria-label="Keranjang">
        <div class="indicator">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <?php if (session()->get('isLoggedIn') && !empty($cartCount)): ?>
            <span id="cart-count-badge" class="badge badge-sm badge-primary indicator-item"><?= (int) $cartCount ?></span>
          <?php endif ?>
        </div>
      </a>

      <!-- Login / Profile -->
      <?php if (session()->get('isLoggedIn')): ?>
        <?php if (session()->get('role') === 'buyer'): ?>
          <!-- Buyer: avatar buka dropdown -->
          <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar placeholder">
              <div class="bg-neutral text-neutral-content rounded-full w-9 h-9 flex items-center justify-center">
                <span class="text-sm leading-none">
                  <?= esc(strtoupper(substr(session()->get('name') ?? 'U', 0, 1))) ?>
                </span>
              </div>
            </div>
            <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-box z-10 mt-3 w-48 p-2 shadow">
              <li class="menu-title px-3 pt-1 pb-2 text-xs">
                <?= esc(session()->get('name') ?? 'Pengguna') ?>
              </li>
              <li><a href="/profile">Profil Saya</a></li>
              <li><a href="/orders">Pesanan Saya</a></li>
              <li><a href="/logout" class="text-error">Keluar</a></li>
            </ul>
          </div>
        <?php else: ?>
          <!-- Bukan buyer (admin/seller): avatar langsung redirect -->
          <a href="/admin/books" class="btn btn-ghost btn-circle avatar placeholder" aria-label="Dashboard Admin">
            <div class="bg-neutral text-neutral-content rounded-full w-9 h-9 flex items-center justify-center">
              <span class="text-sm leading-none">
                <?= esc(strtoupper(substr(session()->get('name') ?? 'U', 0, 1))) ?>
              </span>
            </div>
          </a>
        <?php endif ?>
      <?php else: ?>
        <a href="/login" class="btn btn-neutral btn-sm">Masuk</a>
      <?php endif ?>
    </div>
  </div>

  <main class="min-h-screen">
    <?= $this->renderSection('content') ?>
  </main>

</body>

</html>
