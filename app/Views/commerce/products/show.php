<?= $this->extend('commerce/layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 lg:px-8 py-8">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">

    <div class="md:col-span-1">
      <div class="w-full aspect-[3/4] rounded-lg border border-base-200 overflow-hidden bg-base-100">
        <?php if (!empty($book['image'])): ?>
          <img src="<?= base_url('uploads/books/' . $book['image']) ?>" alt="<?= esc($book['title']) ?>" class="w-full h-full object-cover">
        <?php else: ?>
          <div class="w-full h-full flex items-center justify-center text-xs text-base-content/40">Tidak ada gambar</div>
        <?php endif ?>
      </div>
    </div>

    <div class="md:col-span-2 space-y-4">
      <div>
        <h1 class="text-2xl font-bold"><?= esc($book['title']) ?></h1>
        <p class="text-sm text-base-content/60 mt-1"><?= esc($book['author_name'] ?? '-') ?> &middot; <?= esc($book['publisher_name'] ?? '-') ?></p>
      </div>

      <p class="text-3xl font-bold">Rp <?= number_format((float) $book['price'], 0, ',', '.') ?></p>

      <div class="flex items-center gap-2 text-sm">
        <span class="badge <?= $book['stock'] > 0 ? 'badge-success' : 'badge-error' ?> badge-outline">
          <?= $book['stock'] > 0 ? 'Stok tersedia' : 'Stok habis' ?>
        </span>
        <?php if (!empty($book['category_name'])): ?>
          <a href="/category/<?= esc($book['category_id']) ?>" class="badge badge-ghost hover:badge-neutral">
            <?= esc($book['category_name']) ?>
          </a>
        <?php endif ?>
      </div>

      <div class="grid grid-cols-2 gap-4 text-sm border-t border-base-200 pt-4">
        <div>
          <p class="text-base-content/50">ISBN</p>
          <p class="font-medium"><?= esc($book['isbn']) ?></p>
        </div>
        <div>
          <p class="text-base-content/50">Bahasa</p>
          <p class="font-medium"><?= esc($book['language'] ?? '-') ?></p>
        </div>
        <div>
          <p class="text-base-content/50">Halaman</p>
          <p class="font-medium"><?= esc($book['pages'] ?? '-') ?></p>
        </div>
        <div>
          <p class="text-base-content/50">Tanggal terbit</p>
          <p class="font-medium"><?= esc($book['publication_date'] ?? '-') ?></p>
        </div>
      </div>

      <button
        type="button"
        class="btn btn-neutral btn-add-to-cart"
        data-book-id="<?= esc($book['id']) ?>"
        <?= $book['stock'] <= 0 ? 'disabled' : '' ?>>
        + Tambah ke Keranjang
      </button>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
    btn.addEventListener('click', function() {
      const bookId = this.dataset.bookId;
      const originalText = this.textContent;
      this.disabled = true;
      this.textContent = 'Menambahkan...';
      fetch('/cart/add', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            book_id: bookId,
            quantity: 1
          }),
        })
        .then(res => {
          if (res.status === 401) {
            window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
            return null;
          }
          return res.json();
        })
        .then(data => {
          if (!data) return;
          if (data.success) {
            const badge = document.getElementById('cart-count-badge');
            if (badge) badge.textContent = data.cart_count;
            this.textContent = 'Ditambahkan ✓';
            setTimeout(() => {
              this.textContent = originalText;
              this.disabled = false;
            }, 1200);
          } else {
            alert(data.message);
            this.disabled = false;
            this.textContent = originalText;
          }
        })
        .catch(() => {
          alert('Terjadi kesalahan, coba lagi.');
          this.disabled = false;
          this.textContent = originalText;
        });
    });
  });
</script>

<?= $this->endSection() ?>
