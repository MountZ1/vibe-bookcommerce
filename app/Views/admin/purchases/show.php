<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>
<div class="p-6">
  <div class="flex items-center gap-3 mb-1">
    <a href="<?= site_url('admin/purchases') ?>" class="link link-hover text-sm">&larr; Kembali</a>
  </div>
  <h1 class="text-xl font-bold mb-6">Detail Pesanan — <?= esc($purchase['invoice_number']) ?></h1>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 space-y-6">

      <div class="bg-base-100 border border-base-200 rounded-lg p-5">
        <h2 class="font-semibold mb-4">Item Pesanan</h2>
        <div class="space-y-3">
          <?php foreach ($items as $item): ?>
            <div class="flex items-center gap-3 pb-3 border-b border-base-200 last:border-0 last:pb-0">
              <figure class="w-12 h-16 bg-base-200 rounded overflow-hidden shrink-0">
                <?php if (!empty($item['image'])): ?>
                  <img src="<?= base_url('uploads/books/' . $item['image']) ?>" class="w-full h-full object-cover">
                <?php endif ?>
              </figure>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium"><?= esc($item['title']) ?></p>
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

    </div>

    <div class="lg:col-span-1 space-y-6">
      <div class="bg-base-100 border border-base-200 rounded-lg p-5">
        <h2 class="font-semibold mb-3">Update Status</h2>

        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success text-xs mb-3 py-2">
            <span><?= esc(session()->getFlashdata('success')) ?></span>
          </div>
        <?php endif ?>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-error text-xs mb-3 py-2">
            <span><?= esc(session()->getFlashdata('error')) ?></span>
          </div>
        <?php endif ?>

        <form action="<?= site_url('admin/purchases/' . $purchase['id'] . '/status') ?>" method="post" class="space-y-3">
          <?= csrf_field() ?>

          <select name="status" class="select select-bordered select-sm w-full">
            <?php foreach (['pending', 'paid', 'shipped', 'completed', 'cancelled'] as $s): ?>
              <option value="<?= $s ?>" <?= $purchase['status'] === $s ? 'selected' : '' ?>>
                <?= ucfirst($s) ?>
              </option>
            <?php endforeach ?>
          </select>

          <button type="submit" class="btn btn-neutral btn-sm w-full">Simpan Status</button>
        </form>
      </div>
      <div class="bg-base-100 border border-base-200 rounded-lg p-5">
        <h2 class="font-semibold mb-3">Pelanggan</h2>
        <p class="text-sm"><?= esc($purchase['user_name'] ?? '-') ?></p>
        <p class="text-xs text-base-content/60"><?= esc($purchase['user_email'] ?? '-') ?></p>
      </div>

      <div class="bg-base-100 border border-base-200 rounded-lg p-5">
        <h2 class="font-semibold mb-3">Pengiriman</h2>
        <p class="text-sm">Ekspedisi: <?= esc($purchase['expedition_name'] ?? '-') ?></p>
        <p class="text-sm text-base-content/60">Kode: <?= esc($purchase['expedition_code'] ?? '-') ?></p>
      </div>

      <div class="bg-base-100 border border-base-200 rounded-lg p-5">
        <h2 class="font-semibold mb-3">Ringkasan</h2>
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
