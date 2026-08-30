<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>
<div class="p-6">
  <div class="flex items-center justify-between mb-1">
    <h1 class="text-xl font-bold">Pembelian</h1>
  </div>
  <p class="text-sm text-base-content/60 mb-6">Kelola daftar pesanan pelanggan.</p>

  <div class="flex flex-col sm:flex-row gap-3 mb-4">
    <form action="<?= site_url('admin/purchases') ?>" method="get" class="flex-1 flex gap-2">
      <input
        type="text"
        name="search"
        value="<?= esc($search ?? '') ?>"
        placeholder="Cari invoice atau nama pelanggan..."
        class="input input-bordered input-sm w-full max-w-xs">

      <select name="status" class="select select-bordered select-sm" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <?php foreach (['pending', 'paid', 'shipped', 'completed', 'cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= ($status ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach ?>
      </select>

      <button type="submit" class="btn btn-sm btn-neutral">Cari</button>
    </form>
  </div>

  <div class="overflow-x-auto bg-base-100 border border-base-200 rounded-lg">
    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Invoice</th>
          <th>Pelanggan</th>
          <th>Ekspedisi</th>
          <th>Total</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th class="text-right">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($purchases)): ?>
          <tr>
            <td colspan="8" class="text-center py-10 text-base-content/50">Belum ada pesanan.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($purchases as $i => $purchase): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="font-medium"><?= esc($purchase['invoice_number']) ?></td>
              <td>
                <?= esc($purchase['user_name'] ?? '-') ?>
                <div class="text-xs text-base-content/50"><?= esc($purchase['user_email'] ?? '-') ?></div>
              </td>
              <td><?= esc($purchase['expedition_name'] ?? '-') ?></td>
              <td>Rp <?= number_format((float) $purchase['total_price'], 0, ',', '.') ?></td>
              <td>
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
                <span class="badge <?= $badgeClass ?> badge-sm"><?= ucfirst($purchase['status']) ?></span>
              </td>
              <td class="text-sm text-base-content/60">
                <?= date('d M Y', strtotime($purchase['created_at'])) ?>
              </td>
              <td class="text-right">
                <a href="<?= site_url('admin/purchases/' . $purchase['id']) ?>" class="link link-hover text-sm">Detail</a>
              </td>
            </tr>
          <?php endforeach ?>
        <?php endif ?>
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    <?= $pager->links('default', 'custom_daisyui') ?>
  </div>
</div>
<?= $this->endSection() ?>
