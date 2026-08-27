<?= $this->extend('commerce/layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mx-auto px-4 lg:px-8 py-8">
  <?php if (!empty($search)): ?>
    <p class="text-sm text-base-content/60 mb-4">
      Menampilkan hasil pencarian untuk "<span class="font-medium"><?= esc($search) ?></span>"
    </p>
  <?php endif ?>

  <?php if (empty($books)): ?>
    <div class="text-center py-20 text-base-content/50">
      Tidak ada buku ditemukan.
    </div>
  <?php else: ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 lg:gap-6">
      <?php foreach ($books as $book) : ?>
        <div class="card bg-base-100 border border-base-200 hover:shadow-md transition-shadow overflow-hidden">
          <a href="/books/<?= esc($book['slug']) ?>">
            <figure class="aspect-[3/4] bg-base-200">
              <?php if (!empty($book['image'])): ?>
                <img src="<?= base_url('uploads/books/' . $book['image']) ?>" alt="<?= esc($book['title']) ?>" class="w-full h-full object-cover">
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-xs text-base-content/40">Tidak ada gambar</div>
              <?php endif ?>
            </figure>
          </a>
          <div class="card-body p-4">
            <a href="/books/<?= esc($book['slug']) ?>" class="hover:underline">
              <h3 class="text-sm font-semibold line-clamp-2 min-h-[2.5rem]"><?= esc($book['title']) ?></h3>
            </a>
            <p class="text-xs text-base-content/60 line-clamp-1"><?= esc($book['author_name'] ?? '-') ?></p>
            <p class="text-sm font-bold mt-1">Rp <?= number_format((float) $book['price'], 0, ',', '.') ?></p>
            <button
              type="button"
              class="btn btn-neutral btn-sm w-full mt-2 btn-add-to-cart"
              data-book-id="<?= esc($book['id']) ?>">
              + Keranjang
            </button>
          </div>
        </div>
      <?php endforeach ?>
    </div>
  <?php endif ?>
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
