<?= $this->extend('commerce/layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mx-auto px-4 lg:px-8 py-8">
  <h1 class="text-2xl font-bold mb-6">Keranjang Belanja</h1>

  <?php if (empty($cartItems)): ?>
    <div class="text-center py-20 text-base-content/50">
      <p class="mb-4">Keranjang kamu masih kosong.</p>
      <a href="/" class="btn btn-neutral btn-sm">Mulai Belanja</a>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

      <!-- List item -->
      <div class="lg:col-span-2 space-y-3">
        <!-- Select all -->
        <div class="flex items-center gap-3 px-1 pb-2">
          <input type="checkbox" id="select-all" class="checkbox checkbox-sm">
          <label for="select-all" class="text-sm font-medium cursor-pointer">Pilih Semua</label>
        </div>

        <?php foreach ($cartItems as $item): ?>
          <div
            class="cart-item card card-side bg-base-100 border border-base-200 p-3 gap-3 items-center"
            data-cart-id="<?= esc($item['id']) ?>"
            data-price="<?= esc($item['price']) ?>">

            <input
              type="checkbox"
              class="checkbox checkbox-sm item-checkbox"
              data-cart-id="<?= esc($item['id']) ?>"
              data-book-id="<?= esc($item['book_id']) ?>">

            <a href="/books/<?= esc($item['slug']) ?>" class="shrink-0">
              <figure class="w-16 h-20 bg-base-200 rounded overflow-hidden">
                <?php if (!empty($item['image'])): ?>
                  <img src="<?= base_url('uploads/books/' . $item['image']) ?>" alt="<?= esc($item['title']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center text-[10px] text-base-content/40">No Image</div>
                <?php endif ?>
              </figure>
            </a>

            <div class="flex-1 min-w-0">
              <a href="/books/<?= esc($item['slug']) ?>" class="hover:underline">
                <h3 class="text-sm font-semibold line-clamp-2"><?= esc($item['title']) ?></h3>
              </a>
              <p class="text-xs text-base-content/60 mt-0.5"><?= esc($item['author_name'] ?? '-') ?></p>
              <p class="text-sm font-bold mt-1 item-price">
                Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
              </p>
            </div>

            <div class="flex flex-col items-end gap-2">
              <!-- Qty control -->
              <div class="join">
                <button
                  type="button"
                  class="btn btn-xs join-item qty-minus"
                  data-cart-id="<?= esc($item['id']) ?>">−</button>
                <input
                  type="text"
                  readonly
                  value="<?= esc($item['quantity']) ?>"
                  class="join-item input input-xs w-10 text-center qty-input"
                  data-cart-id="<?= esc($item['id']) ?>">
                <button
                  type="button"
                  class="btn btn-xs join-item qty-plus"
                  data-cart-id="<?= esc($item['id']) ?>">+</button>
              </div>

              <button
                type="button"
                class="btn btn-ghost btn-xs text-error btn-remove"
                data-cart-id="<?= esc($item['id']) ?>">
                Hapus
              </button>
            </div>
          </div>
        <?php endforeach ?>
      </div>

      <!-- Ringkasan -->
      <div class="lg:col-span-1">
        <div class="card bg-base-100 border border-base-200 p-5 sticky top-6">
          <h2 class="font-semibold mb-4">Ringkasan Belanja</h2>

          <div class="flex justify-between text-sm mb-2">
            <span class="text-base-content/60">Item dipilih</span>
            <span id="selected-count">0</span>
          </div>
          <div class="flex justify-between text-sm mb-4 pb-4 border-b border-base-200">
            <span class="text-base-content/60">Subtotal</span>
            <span id="selected-subtotal" class="font-semibold">Rp 0</span>
          </div>

          <button
            type="button"
            id="btn-checkout"
            class="btn btn-neutral w-full"
            disabled>
            Checkout
          </button>
        </div>
      </div>

    </div>
  <?php endif ?>
  <!-- Modal konfirmasi hapus -->
  <dialog id="modal-remove" class="modal">
    <div class="modal-box">
      <h3 class="font-bold text-lg">Hapus item ini?</h3>
      <p class="py-4 text-sm text-base-content/70">
        Item akan dihapus dari keranjang belanja kamu. Tindakan ini tidak bisa dibatalkan.
      </p>
      <div class="modal-action">
        <button type="button" class="btn btn-ghost btn-sm" id="modal-remove-cancel">Batal</button>
        <button type="button" class="btn btn-error btn-sm" id="modal-remove-confirm">Ya, Hapus</button>
      </div>
    </div>
    <form method="dialog" class="modal-backdrop">
      <button>close</button>
    </form>
  </dialog>
</div>

<script>
  const rupiah = (num) => 'Rp ' + Number(num).toLocaleString('id-ID');

  function updateSummary() {
    const checked = document.querySelectorAll('.item-checkbox:checked');
    let subtotal = 0;

    checked.forEach(cb => {
      const row = cb.closest('.cart-item');
      const price = parseFloat(row.dataset.price);
      const qty = parseInt(row.querySelector('.qty-input').value, 10);
      subtotal += price * qty;
    });

    document.getElementById('selected-count').textContent = checked.length;
    document.getElementById('selected-subtotal').textContent = rupiah(subtotal);

    const btnCheckout = document.getElementById('btn-checkout');
    btnCheckout.disabled = checked.length === 0;
  }

  // Select all
  const selectAll = document.getElementById('select-all');
  if (selectAll) {
    selectAll.addEventListener('change', function() {
      document.querySelectorAll('.item-checkbox').forEach(cb => {
        cb.checked = this.checked;
      });
      updateSummary();
    });
  }

  // Individual checkbox
  document.querySelectorAll('.item-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSummary);
  });

  // Qty +/-
  function changeQty(cartId, delta) {
    const input = document.querySelector(`.qty-input[data-cart-id="${cartId}"]`);
    let qty = parseInt(input.value, 10) + delta;
    if (qty < 1) qty = 1;

    fetch('/cart/update', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          cart_id: cartId,
          quantity: qty
        }),
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          input.value = qty;
          updateSummary();
          const badge = document.getElementById('cart-count-badge');
          if (badge && data.cart_count) badge.textContent = data.cart_count;
        } else {
          alert(data.message || 'Gagal mengubah jumlah.');
        }
      })
      .catch(() => alert('Terjadi kesalahan, coba lagi.'));
  }

  document.querySelectorAll('.qty-plus').forEach(btn => {
    btn.addEventListener('click', function() {
      changeQty(this.dataset.cartId, 1);
    });
  });

  document.querySelectorAll('.qty-minus').forEach(btn => {
    btn.addEventListener('click', function() {
      changeQty(this.dataset.cartId, -1);
    });
  });

  let cartIdToRemove = null;
  const modalRemove = document.getElementById('modal-remove');

  document.querySelectorAll('.btn-remove').forEach(btn => {
    btn.addEventListener('click', function() {
      cartIdToRemove = this.dataset.cartId;
      modalRemove.showModal();
    });
  });

  document.getElementById('modal-remove-cancel').addEventListener('click', function() {
    cartIdToRemove = null;
    modalRemove.close();
  });

  document.getElementById('modal-remove-confirm').addEventListener('click', function() {
    if (!cartIdToRemove) return;

    const cartId = cartIdToRemove;
    const confirmBtn = this;
    const originalText = confirmBtn.textContent;
    confirmBtn.disabled = true;
    confirmBtn.textContent = 'Menghapus...';

    fetch('/cart/remove', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          cart_id: cartId
        }),
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          document.querySelector(`.cart-item[data-cart-id="${cartId}"]`).remove();
          updateSummary();
          const badge = document.getElementById('cart-count-badge');
          if (badge && typeof data.cart_count !== 'undefined') badge.textContent = data.cart_count;

          modalRemove.close();

          if (document.querySelectorAll('.cart-item').length === 0) {
            location.reload();
          }
        } else {
          alert(data.message || 'Gagal menghapus item.');
        }
      })
      .catch(() => {
        alert('Terjadi kesalahan, coba lagi.');
      })
      .finally(() => {
        confirmBtn.disabled = false;
        confirmBtn.textContent = originalText;
        cartIdToRemove = null;
      });
  });

  document.getElementById('btn-checkout')?.addEventListener('click', function() {
    const selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked'))
      .map(cb => cb.dataset.bookId);

    if (selectedIds.length === 0) return;

    const btn = this;
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Memproses...';

    fetch('/checkout', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          product_id: selectedIds
        }),
      })
      .then(res => {
        if (res.status === 401) {
          window.location.href = '/login?redirect=' + encodeURIComponent('/cart');
          return null;
        }
        return res.json();
      })
      .then(data => {
        if (!data) return;

        if (data.success) {
          window.location.href = data.redirect_url || '/checkout';
        } else {
          alert(data.message || 'Gagal memproses checkout.');
          btn.disabled = false;
          btn.textContent = originalText;
        }
      })
      .catch(() => {
        alert('Terjadi kesalahan, coba lagi.');
        btn.disabled = false;
        btn.textContent = originalText;
      });
  });

  updateSummary();
</script>
<?= $this->endSection() ?>
