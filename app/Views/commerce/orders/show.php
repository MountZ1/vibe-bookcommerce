<?= $this->extend('commerce/layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mx-auto px-4 lg:px-8 py-8">
  <a href="<?= site_url('orders') ?>" class="text-sm link link-hover">&larr; Kembali ke Pesanan Saya</a>

  <div class="flex items-center justify-between mt-2 mb-6">
    <h1 class="text-2xl font-bold"><?= esc($purchase['invoice_number']) ?></h1>
    <?php
    $badgeClass = match ($purchase['status']) {
      'pending'   => 'badge-warning',
      'paid'      => 'badge-info',
      'shipped'   => 'badge-primary',
      'completed' => 'badge-success',
      'cancelled' => 'badge-error',
      default     => 'badge-ghost',
    };
    ?>
    <span class="badge <?= $badgeClass ?>"><?= ucfirst($purchase['status']) ?></span>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 space-y-6">

      <div class="card bg-base-100 border border-base-200 p-5">
        <h2 class="font-semibold mb-4">Item Pesanan</h2>
        <div class="space-y-3">
          <?php foreach ($items as $item): ?>
            <div class="flex items-center gap-3 pb-3 border-b border-base-200 last:border-0 last:pb-0">
              <a href="/books/<?= esc($item['slug'] ?? '') ?>" class="shrink-0">
                <figure class="w-14 h-18 bg-base-200 rounded overflow-hidden">
                  <?php if (!empty($item['image'])): ?>
                    <img src="<?= base_url('uploads/books/' . $item['image']) ?>" class="w-full h-full object-cover">
                  <?php endif ?>
                </figure>
              </a>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium line-clamp-1"><?= esc($item['title']) ?></p>
                <p class="text-xs text-base-content/60">
                  <?= (int) $item['quantity'] ?> x Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
                </p>
              </div>
              <p class="text-sm font-semibold">
                Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?>
              </p>
            </div>
          <?php endforeach ?>
        </div>
      </div>

      <div class="card bg-base-100 border border-base-200 p-5">
        <h2 class="font-semibold mb-3">Pengiriman</h2>
        <p class="text-sm">Ekspedisi: <span class="font-medium"><?= esc($purchase['expedition_name'] ?? '-') ?></span></p>
      </div>

    </div>

    <div class="lg:col-span-1">
      <div class="card bg-base-100 border border-base-200 p-5 sticky top-6">
        <h2 class="font-semibold mb-4">Ringkasan Pembayaran</h2>

        <div class="flex justify-between text-sm mb-2">
          <span class="text-base-content/60">Subtotal</span>
          <span>Rp <?= number_format((float) $purchase['subtotal'], 0, ',', '.') ?></span>
        </div>
        <div class="flex justify-between text-sm mb-4 pb-4 border-b border-base-200">
          <span class="text-base-content/60">Ongkos Kirim</span>
          <span>Rp <?= number_format((float) $purchase['shipping_cost'], 0, ',', '.') ?></span>
        </div>
        <div class="flex justify-between text-sm font-semibold">
          <span>Total</span>
          <span>Rp <?= number_format((float) $purchase['total_price'], 0, ',', '.') ?></span>
        </div>
      </div>
    </div>

  </div>
</div>
<?= $this->endSection() ?>
