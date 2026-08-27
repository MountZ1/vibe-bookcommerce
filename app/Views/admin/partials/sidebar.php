<?php

/**
 * Data menu sidebar.
 */
$menu = [
  [
    'label' => 'Dashboard',
    'items' => [
      ['label' => 'Dashboard', 'url' => '/admin'],
    ],
  ],
  [
    'label' => 'Master Data',
    'items' => [
      ['label' => 'Kategori', 'url' => '/admin/categories'],
      ['label' => 'Author', 'url' => '/admin/authors'],
      ['label' => 'Publisher', 'url' => '/admin/publisher'],
      ['label' => 'Buku', 'url' => '/admin/books'],
      ['label' => 'Pengguna', 'url' => '/admin/users'],
      ['label' => 'Role', 'url' => '/admin/role'],
    ],
  ],
  [
    'label' => 'Transaksi',
    'items' => [
      ['label' => 'Pembelian', 'url' => '/admin/purchases'],
      ['label' => 'Review', 'url' => '/admin/reviews'],
    ],
  ],
  [
    'label' => 'Konfigurasi',
    'items' => [
      ['label' => 'Ekspedisi', 'url' => '/admin/ekspeditions'],
      [
        'label'    => 'Wilayah',
        'children' => [
          ['label' => 'Provinsi', 'url' => '/admin/provinces'],
          ['label' => 'Kota', 'url' => '/admin/cities'],
          ['label' => 'Kecamatan', 'url' => '/admin/districts'],
        ],
      ],
    ],
  ],
];

// Normalisasi: lowercase + trim slash, biar perbandingan konsisten
$normalize = static fn(string $path): string => strtolower(trim($path, '/'));
$currentPath = $normalize(current_url(true)->getPath());
$isActive = static fn(string $url): bool => $normalize($url) === $currentPath;

// Cek apakah salah satu child aktif (buat auto-open dropdown Wilayah)
$hasActiveChild = static function (array $children) use ($isActive): bool {
  foreach ($children as $child) {
    if ($isActive($child['url'])) {
      return true;
    }
  }
  return false;
};

// Class dasar (nggak aktif) vs class aktif, dipakai berulang di bawah
$baseClass   = 'flex w-full p-2 rounded-lg hover:bg-base-300 transition-colors';
$activeClass = 'flex w-full p-2 rounded-lg bg-neutral text-neutral-content font-medium';
?>
<aside class="w-64 min-h-full bg-base-100 border-r border-base-300 flex flex-col">
  <!-- Brand -->
  <div class="h-14 flex items-center px-5 border-b border-base-300">
    <span class="font-semibold tracking-tight text-lg">BookCommerce</span>
  </div>
  <!-- Menu -->
  <div class="px-3 py-4 flex-1 overflow-y-auto w-full">
    <?php foreach ($menu as $group): ?>
      <div class="mb-4">
        <?php if ($group['label'] !== 'Dashboard'): ?>
          <p class="px-2 mb-1 text-xs font-semibold tracking-wide text-base-content/40 uppercase">
            <?= esc($group['label']) ?>
          </p>
        <?php endif ?>
        <ul class="menu menu-md text-base p-0 gap-1 w-full">
          <?php foreach ($group['items'] as $item): ?>
            <?php if (!empty($item['children'])): ?>
              <li class="w-full">
                <details <?= $hasActiveChild($item['children']) ? 'open' : '' ?>>
                  <summary class="flex w-full p-2 rounded-lg hover:bg-base-300 transition-colors">
                    <?= esc($item['label']) ?>
                  </summary>
                  <ul>
                    <?php foreach ($item['children'] as $child): ?>
                      <li class="w-full">
                        <a href="<?= site_url($child['url']) ?>"
                          class="<?= $isActive($child['url']) ? $activeClass : $baseClass ?>">
                          <?= esc($child['label']) ?>
                        </a>
                      </li>
                    <?php endforeach ?>
                  </ul>
                </details>
              </li>
            <?php else: ?>
              <li class="w-full">
                <a href="<?= site_url($item['url']) ?>"
                  class="<?= $isActive($item['url']) ? $activeClass : $baseClass ?>">
                  <?= esc($item['label']) ?>
                </a>
              </li>
            <?php endif ?>
          <?php endforeach ?>
        </ul>
      </div>
    <?php endforeach ?>
  </div>
</aside>
