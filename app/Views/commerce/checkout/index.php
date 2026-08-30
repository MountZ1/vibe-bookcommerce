<?= $this->extend('commerce/layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mx-auto px-4 lg:px-8 py-8">
  <h1 class="text-2xl font-bold mb-6">Checkout</h1>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-error text-sm mb-4">
      <span><?= esc(session()->getFlashdata('error')) ?></span>
    </div>
  <?php endif ?>

  <form action="<?= site_url('checkout/process') ?>" method="post" id="checkout-form">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

      <div class="lg:col-span-2 space-y-6">

        <!-- Alamat pengiriman -->
        <div class="card bg-base-100 border border-base-200 p-5">
          <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold">Alamat Pengiriman</h2>
            <a href="/profile" class="text-xs link link-hover">Ubah</a>
          </div>
          <p class="text-sm font-medium"><?= esc($profile['full_name']) ?></p>
          <p class="text-sm text-base-content/70"><?= esc($profile['phone']) ?></p>
          <p class="text-sm text-base-content/70 mt-1">
            <?= esc($profile['address']) ?><br>
            <?= esc($district['name'] ?? '-') ?>, <?= esc($city['name'] ?? '-') ?>,
            <?= esc($province['name'] ?? '-') ?> <?= esc($profile['postal_code']) ?>
          </p>
        </div>

        <!-- Item pesanan -->
        <div class="card bg-base-100 border border-base-200 p-5">
          <h2 class="font-semibold mb-4">Item Pesanan</h2>
          <div class="space-y-3">
            <?php foreach ($items as $item): ?>
              <div class="flex items-center gap-3 pb-3 border-b border-base-200 last:border-0 last:pb-0">
                <figure class="w-14 h-18 bg-base-200 rounded overflow-hidden shrink-0">
                  <?php if (!empty($item['image'])): ?>
                    <img src="<?= base_url('uploads/books/' . $item['image']) ?>" alt="<?= esc($item['title']) ?>" class="w-full h-full object-cover">
                  <?php endif ?>
                </figure>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-medium line-clamp-1"><?= esc($item['title']) ?></p>
                  <p class="text-xs text-base-content/60">
                    <?= (int) $item['quantity'] ?> x Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
                  </p>
                </div>
                <p class="text-sm font-semibold">
                  Rp <?= number_format((float) $item['price'] * $item['quantity'], 0, ',', '.') ?>
                </p>
              </div>
            <?php endforeach ?>
          </div>
        </div>

        <!-- Ekspedisi -->
        <div class="card bg-base-100 border border-base-200 p-5">
          <h2 class="font-semibold mb-3">Pilih Kurir</h2>

          <?php if (empty($shippingOptions)): ?>
            <p class="text-sm text-base-content/50">Belum ada ekspedisi yang tersedia.</p>
          <?php else: ?>
            <div class="space-y-2">
              <?php foreach ($shippingOptions as $expeditionId => $option): ?>
                <label class="flex items-center justify-between gap-3 border border-base-200 rounded-lg px-4 py-3 cursor-pointer hover:border-base-content/30 has-[:checked]:border-neutral has-[:checked]:bg-base-200/50">
                  <div class="flex items-center gap-3">
                    <input
                      type="radio"
                      name="expedition_id"
                      value="<?= esc($expeditionId) ?>"
                      data-cost="<?= esc($option['cost']) ?>"
                      class="radio radio-sm expedition-radio"
                      required>
                    <div>
                      <p class="text-sm font-medium"><?= esc($option['service']) ?></p>
                      <p class="text-xs text-base-content/60">Estimasi <?= esc($option['etd']) ?></p>
                    </div>
                  </div>
                  <span class="text-sm font-semibold">Rp <?= number_format((float) $option['cost'], 0, ',', '.') ?></span>
                </label>
              <?php endforeach ?>
            </div>
          <?php endif ?>
        </div>

      </div>

      <!-- Ringkasan -->
      <div class="lg:col-span-1">
        <div class="card bg-base-100 border border-base-200 p-5 sticky top-6">
          <h2 class="font-semibold mb-4">Ringkasan Pembayaran</h2>

          <div class="flex justify-between text-sm mb-2">
            <span class="text-base-content/60">Subtotal</span>
            <span>Rp <?= number_format((float) $subtotal, 0, ',', '.') ?></span>
          </div>
          <div class="flex justify-between text-sm mb-4 pb-4 border-b border-base-200">
            <span class="text-base-content/60">Ongkos Kirim</span>
            <span id="summary-shipping" class="text-base-content/50">Pilih kurir dulu</span>
          </div>
          <div class="flex justify-between text-sm font-semibold mb-4">
            <span>Total</span>
            <span id="summary-total">Rp <?= number_format((float) $subtotal, 0, ',', '.') ?></span>
          </div>

          <button type="submit" class="btn btn-neutral w-full" id="btn-submit-order" disabled>
            Buat Pesanan
          </button>
        </div>
      </div>

    </div>
  </form>
</div>

<script>
  const subtotal = <?= (int) $subtotal ?>;
  const rupiah = (num) => 'Rp ' + Number(num).toLocaleString('id-ID');

  const summaryShipping = document.getElementById('summary-shipping');
  const summaryTotal = document.getElementById('summary-total');
  const btnSubmit = document.getElementById('btn-submit-order');

  document.querySelectorAll('.expedition-radio').forEach(radio => {
    radio.addEventListener('change', function() {
      const cost = parseFloat(this.dataset.cost);
      summaryShipping.textContent = rupiah(cost);
      summaryTotal.textContent = rupiah(subtotal + cost);
      btnSubmit.disabled = false;
    });
  });
</script>
<?= $this->endSection() ?>
