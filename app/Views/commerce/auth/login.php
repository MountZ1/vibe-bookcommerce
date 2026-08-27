<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Masuk - BookCommerce' ?></title>
  <?= vite([]) ?>
</head>

<body class="bg-white min-h-screen flex items-center justify-center px-4 py-12 text-gray-900">

  <div class="w-full max-w-md">
    <div class="text-center mb-6">
      <a href="<?= site_url('/') ?>" class="text-2xl font-bold text-gray-900">BookCommerce</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">
      <div class="p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-center mb-1 text-gray-900">Masuk</h1>
        <p class="text-sm text-gray-500 text-center mb-6">
          Selamat datang kembali, silakan masuk ke akun kamu.
        </p>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3 mb-4">
            <?= esc(session()->getFlashdata('error')) ?>
          </div>
        <?php endif ?>

        <?php if (session()->getFlashdata('success')): ?>
          <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg px-4 py-3 mb-4">
            <?= esc(session()->getFlashdata('success')) ?>
          </div>
        <?php endif ?>

        <form action="<?= site_url('login') ?>" method="post" class="space-y-4">
          <?= csrf_field() ?>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              value="<?= old('email') ?>"
              placeholder="nama@email.com"
              class="w-full rounded-lg border <?= session('errors.email') ? 'border-red-400' : 'border-gray-300' ?> bg-white text-gray-900 placeholder-gray-400 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent"
              required
              autofocus>
            <?php if (session('errors.email')): ?>
              <span class="text-red-500 text-xs mt-1 block"><?= esc(session('errors.email')) ?></span>
            <?php endif ?>
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input
              type="password"
              id="password"
              name="password"
              placeholder="••••••••"
              class="w-full rounded-lg border <?= session('errors.password') ? 'border-red-400' : 'border-gray-300' ?> bg-white text-gray-900 placeholder-gray-400 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent"
              required>
            <?php if (session('errors.password')): ?>
              <span class="text-red-500 text-xs mt-1 block"><?= esc(session('errors.password')) ?></span>
            <?php endif ?>
          </div>

          <button
            type="submit"
            class="w-full bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-lg px-4 py-2.5 text-sm transition-colors mt-2">
            Masuk
          </button>
        </form>

        <p class="text-sm text-center text-gray-500 mt-6">
          Belum punya akun?
          <a href="<?= site_url('register') ?>" class="font-medium text-gray-900 hover:underline">Daftar sekarang</a>
        </p>
      </div>
    </div>
  </div>

</body>

</html>
