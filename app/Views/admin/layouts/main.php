<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'BookCommerce' ?></title>
  <?= vite([]) ?>
</head>

<body class="bg-base-100 text-base-content">

  <div class="drawer lg:drawer-open">
    <input id="app-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col min-h-screen">

      <!-- Topbar, cuma muncul di mobile buat toggle sidebar -->
      <header class="flex items-center gap-3 h-14 px-4 border-b border-base-200 lg:hidden">
        <label for="app-drawer" class="btn btn-ghost btn-sm btn-square" aria-label="Buka menu">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </label>
        <span class="font-semibold"><?= $title ?? 'BookCommerce' ?></span>
      </header>

      <!-- Konten halaman -->
      <main class="flex-1 p-6">
        <?= $this->renderSection('content') ?>
      </main>

    </div>

    <!-- Sidebar -->
    <div class="drawer-side z-20">
      <label for="app-drawer" class="drawer-overlay"></label>
      <?= view('admin/partials/sidebar') ?>
    </div>

  </div>

</body>

</html>
