<?= $this->extend('commerce/layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mx-auto px-4 lg:px-8 py-8">
  <h1 class="text-2xl font-bold mb-6">Pesanan Saya</h1>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success text-sm mb-4">
      <span><?= esc(session()->getFlashdata('success')) ?></span>
    </div>
  <?php endif ?>

  <?php if (empty($purchases)): ?>
    <div class="text-center py-20 text-base-content/50">
      <p class="mb-4">Kamu belum punya pesanan.</p>
      <a href="/" class="btn btn-neutral btn-sm">Mulai Belanja</a>
    </div>
  <?php else: ?>
    <div class="space-y-3">
      <?php foreach ($purchases as $purchase): ?>
        <a href="<?= site_url('orders/' . $purchase['id']) ?>" class="card bg-base-100 border border-base-200 hover:shadow-md transition-shadow p-5 flex-row items-center justify-between gap-4">
          <div>
            <p class="text-sm font-semibold"><?= esc($purchase['invoice_number']) ?></p>
            <p class="text-xs text-base-content/60 mt-1">
              <?= date('d M Y', strtotime($purchase['created_at'])) ?> &middot;
              <?= esc($purchase['expedition_name'] ?? '-') ?>
            </p>
          </div>
          <div class="text-right">
            <p class="text-sm font-bold">Rp <?= number_format((float) $purchase['total_price'], 0, ',', '.') ?></p>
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
            <span class="badge <?= $badgeClass ?> badge-sm mt-1"><?= ucfirst($purchase['status']) ?></span>
          </div>
        </a>
      <?php endforeach ?>
    </div>

    <div class="mt-6">
      <?= $pager->links('default', 'pagination') ?>
    </div>
  <?php endif ?>
</div>
<?= $this->endSection() ?>
