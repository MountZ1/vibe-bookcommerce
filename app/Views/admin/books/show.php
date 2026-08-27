<?= $this->extend('/admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full max-w-4xl mx-auto p-6">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h3 class="font-semibold text-lg"><?= esc($book['title']) ?></h3>
      <p class="text-sm text-base-content/60 mt-0.5">ISBN: <?= esc($book['isbn']) ?></p>
    </div>
    <div class="flex gap-2">
      <a href="<?= site_url('admin/books/' . $book['id'] . '/edit') ?>" class="btn btn-neutral btn-sm">Edit</a>
      <a href="<?= site_url('admin/books/' . $book['id'] . '/remove') ?>" class="btn btn-error btn-outline btn-sm">Hapus</a>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Gambar sampul -->
    <div class="md:col-span-1">
      <div class="w-full aspect-[3/4] rounded-lg border border-base-200 overflow-hidden bg-base-100">
        <?php if (!empty($book['image'])): ?>
          <img
            src="<?= base_url('uploads/books/' . $book['image']) ?>"
            alt="<?= esc($book['title']) ?>"
            class="w-full h-full object-cover">
        <?php else: ?>
          <div class="w-full h-full flex items-center justify-center text-xs text-base-content/40">
            Tidak ada gambar
          </div>
        <?php endif ?>
      </div>
    </div>

    <!-- Detail -->
    <div class="md:col-span-2 space-y-6">
      <div>
        <h4 class="text-xs font-semibold uppercase tracking-wide text-base-content/50 mb-2">Kategorisasi</h4>
        <div class="grid grid-cols-3 gap-4 text-sm">
          <div>
            <p class="text-base-content/50">Kategori</p>
            <p class="font-medium"><?= esc($category['name'] ?? '-') ?></p>
          </div>
          <div>
            <p class="text-base-content/50">Penulis</p>
            <p class="font-medium"><?= esc($author['name'] ?? '-') ?></p>
          </div>
          <div>
            <p class="text-base-content/50">Penerbit</p>
            <p class="font-medium"><?= esc($publisher['name'] ?? '-') ?></p>
          </div>
        </div>
      </div>

      <div>
        <h4 class="text-xs font-semibold uppercase tracking-wide text-base-content/50 mb-2">Detail Fisik</h4>
        <div class="grid grid-cols-4 gap-4 text-sm">
          <div>
            <p class="text-base-content/50">Berat</p>
            <p class="font-medium"><?= esc($book['weight'] ?? '-') ?> gram</p>
          </div>
          <div>
            <p class="text-base-content/50">Lebar</p>
            <p class="font-medium"><?= esc($book['width'] ?? '-') ?> cm</p>
          </div>
          <div>
            <p class="text-base-content/50">Panjang</p>
            <p class="font-medium"><?= esc($book['length'] ?? '-') ?> cm</p>
          </div>
          <div>
            <p class="text-base-content/50">Halaman</p>
            <p class="font-medium"><?= esc($book['pages'] ?? '-') ?></p>
          </div>
        </div>
      </div>

      <div>
        <h4 class="text-xs font-semibold uppercase tracking-wide text-base-content/50 mb-2">Informasi Penerbitan</h4>
        <div class="grid grid-cols-2 gap-4 text-sm">
          <div>
            <p class="text-base-content/50">Bahasa</p>
            <p class="font-medium"><?= esc($book['language'] ?? '-') ?></p>
          </div>
          <div>
            <p class="text-base-content/50">Tanggal Terbit</p>
            <p class="font-medium"><?= esc($book['publication_date'] ?? '-') ?></p>
          </div>
        </div>
      </div>

      <div class="flex gap-4">
        <div class="bg-base-200/50 rounded-lg p-4 w-fit">
          <p class="text-xs text-base-content/50 uppercase tracking-wide mb-1">Harga</p>
          <p class="text-3xl font-bold">Rp <?= number_format((float) $book['price'], 0, ',', '.') ?></p>
        </div>

        <div class="bg-base-200/50 rounded-lg p-4 w-fit">
          <p class="text-xs text-base-content/50 uppercase tracking-wide mb-1">Stok Tersedia</p>
          <p class="text-3xl font-bold"><?= esc($book['stock']) ?></p>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-6 pt-4 border-t border-base-200">
    <a href="<?= site_url('admin/books') ?>" class="btn btn-ghost btn-sm">&larr; Kembali ke daftar</a>
  </div>
</div>

<?= $this->endSection() ?>
