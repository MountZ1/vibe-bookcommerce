<?= $this->extend('/admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<div class="w-full max-w-4xl mx-auto p-6">
  <div class="mb-6">
    <h3 class="font-semibold text-lg">Edit Buku</h3>
    <p class="text-sm text-base-content/60 mt-0.5">Perbarui informasi buku di bawah ini.</p>
  </div>

  <form action="<?= site_url('admin/books/' . $book['id']) ?>" method="post" enctype="multipart/form-data" class="space-y-8">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PATCH">

    <div class="space-y-4">
      <h4 class="text-xs font-semibold uppercase tracking-wide text-base-content/50">Informasi Utama</h4>

      <div>
        <label class="label text-sm font-medium" for="edit_title">
          Judul buku <span class="text-error">*</span>
        </label>
        <input
          type="text"
          name="title"
          id="edit_title"
          value="<?= esc(old('title', $book['title'])) ?>"
          class="input input-bordered w-full <?= ($errors['title'] ?? false) ? 'input-error' : '' ?>"
          required>
        <?php if ($errors['title'] ?? false): ?>
          <p class="text-error text-xs mt-1"><?= esc($errors['title']) ?></p>
        <?php endif ?>
      </div>

      <div>
        <label class="label text-sm font-medium" for="edit_isbn">
          ISBN buku <span class="text-error">*</span>
        </label>
        <input
          type="text"
          name="isbn"
          id="edit_isbn"
          value="<?= esc(old('isbn', $book['isbn'])) ?>"
          class="input input-bordered w-full <?= ($errors['isbn'] ?? false) ? 'input-error' : '' ?>"
          required>
        <?php if ($errors['isbn'] ?? false): ?>
          <p class="text-error text-xs mt-1"><?= esc($errors['isbn']) ?></p>
        <?php endif ?>
      </div>

      <div>
        <label class="label text-sm font-medium" for="edit_price_show">
          Harga <span class="text-error">*</span>
        </label>
        <label class="input input-bordered flex items-center gap-2 w-full <?= ($errors['price'] ?? false) ? 'input-error' : '' ?>">
          Rp
          <input
            type="text"
            id="edit_price_show"
            value="<?= esc(number_format((float) old('price', $book['price']), 0, ',', '.')) ?>"
            inputmode="numeric"
            autocomplete="off"
            placeholder="0"
            class="grow">
        </label>
        <input type="hidden" name="price" id="edit_price" value="<?= esc(old('price', $book['price'])) ?>">
        <?php if ($errors['price'] ?? false): ?>
          <p class="text-error text-xs mt-1"><?= esc($errors['price']) ?></p>
        <?php endif ?>
      </div>

      <div>
        <label class="label text-sm font-medium" for="edit_image">Gambar sampul</label>

        <div class="flex items-start gap-4">
          <div class="w-28 h-36 rounded-lg border border-dashed border-base-300 flex items-center justify-center overflow-hidden bg-base-100 shrink-0">
            <img
              id="image_preview"
              src="<?= !empty($book['image']) ? base_url('uploads/books/' . $book['image']) : '' ?>"
              alt="Preview"
              class="w-full h-full object-cover <?= empty($book['image']) ? 'hidden' : '' ?>">
            <span id="image_placeholder" class="text-xs text-base-content/40 text-center px-2 <?= !empty($book['image']) ? 'hidden' : '' ?>">Belum ada gambar</span>
          </div>

          <div class="flex-1">
            <input
              type="file"
              name="image"
              id="edit_image"
              accept="image/png, image/jpeg, image/webp"
              class="file-input file-input-bordered w-full <?= ($errors['image'] ?? false) ? 'file-input-error' : '' ?>">
            <p class="text-xs text-base-content/50 mt-1">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2MB.</p>
            <?php if ($errors['image'] ?? false): ?>
              <p class="text-error text-xs mt-1"><?= esc($errors['image']) ?></p>
            <?php endif ?>
          </div>
        </div>
      </div>
    </div>

    <div class="border-t border-base-200"></div>

    <div class="space-y-4">
      <h4 class="text-xs font-semibold uppercase tracking-wide text-base-content/50">Kategorisasi</h4>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="searchable-select relative"
          data-endpoint="/api/common/categories"
          data-initial-value="<?= esc($book['category_id']) ?>"
          data-initial-label="<?= esc($category['name'] ?? '') ?>">
          <label class="label text-sm font-medium">Kategori <span class="text-error">*</span></label>
          <input type="hidden" name="category_id" class="ss-value" value="<?= esc(old('category_id', $book['category_id'])) ?>">
          <input type="text" class="input input-bordered w-full ss-input" placeholder="Cari kategori..." autocomplete="off">
          <ul class="ss-dropdown menu bg-base-100 rounded-lg shadow-lg absolute z-20 w-full mt-1 hidden max-h-56 overflow-y-auto border border-base-200 p-1"></ul>
          <?php if ($errors['category_id'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['category_id']) ?></p>
          <?php endif ?>
        </div>

        <div class="searchable-select relative"
          data-endpoint="/api/common/authors"
          data-initial-value="<?= esc($book['author_id']) ?>"
          data-initial-label="<?= esc($author['name'] ?? '') ?>">
          <label class="label text-sm font-medium">Penulis <span class="text-error">*</span></label>
          <input type="hidden" name="author_id" class="ss-value" value="<?= esc(old('author_id', $book['author_id'])) ?>">
          <input type="text" class="input input-bordered w-full ss-input" placeholder="Cari penulis..." autocomplete="off">
          <ul class="ss-dropdown menu bg-base-100 rounded-lg shadow-lg absolute z-20 w-full mt-1 hidden max-h-56 overflow-y-auto border border-base-200 p-1"></ul>
          <?php if ($errors['author_id'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['author_id']) ?></p>
          <?php endif ?>
        </div>

        <div class="searchable-select relative"
          data-endpoint="/api/common/publishers"
          data-initial-value="<?= esc($book['publisher_id']) ?>"
          data-initial-label="<?= esc($publisher['name'] ?? '') ?>">
          <label class="label text-sm font-medium">Penerbit <span class="text-error">*</span></label>
          <input type="hidden" name="publisher_id" class="ss-value" value="<?= esc(old('publisher_id', $book['publisher_id'])) ?>">
          <input type="text" class="input input-bordered w-full ss-input" placeholder="Cari penerbit..." autocomplete="off">
          <ul class="ss-dropdown menu bg-base-100 rounded-lg shadow-lg absolute z-20 w-full mt-1 hidden max-h-56 overflow-y-auto border border-base-200 p-1"></ul>
          <?php if ($errors['publisher_id'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['publisher_id']) ?></p>
          <?php endif ?>
        </div>
      </div>
    </div>

    <div class="border-t border-base-200"></div>

    <div class="space-y-4">
      <h4 class="text-xs font-semibold uppercase tracking-wide text-base-content/50">Detail Fisik</h4>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div>
          <label class="label text-sm font-medium" for="edit_stock">Stok</label>
          <input type="number" name="stock" id="edit_stock" value="<?= esc(old('stock', $book['stock'])) ?>" min="0" class="input input-bordered w-full <?= ($errors['stock'] ?? false) ? 'input-error' : '' ?>">
          <?php if ($errors['stock'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['stock']) ?></p>
          <?php endif ?>
        </div>

        <div>
          <label class="label text-sm font-medium" for="edit_weight">Berat (gram)</label>
          <input type="number" name="weight" id="edit_weight" value="<?= esc(old('weight', $book['weight'])) ?>" min="1" class="input input-bordered w-full <?= ($errors['weight'] ?? false) ? 'input-error' : '' ?>">
          <?php if ($errors['weight'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['weight']) ?></p>
          <?php endif ?>
        </div>

        <div>
          <label class="label text-sm font-medium" for="edit_width">Lebar (cm)</label>
          <input type="number" name="width" id="edit_width" value="<?= esc(old('width', $book['width'])) ?>" min="0" class="input input-bordered w-full <?= ($errors['width'] ?? false) ? 'input-error' : '' ?>">
          <?php if ($errors['width'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['width']) ?></p>
          <?php endif ?>
        </div>

        <div>
          <label class="label text-sm font-medium" for="edit_length">Panjang (cm)</label>
          <input type="number" name="length" id="edit_length" value="<?= esc(old('length', $book['length'])) ?>" min="0" class="input input-bordered w-full <?= ($errors['length'] ?? false) ? 'input-error' : '' ?>">
          <?php if ($errors['length'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['length']) ?></p>
          <?php endif ?>
        </div>
      </div>
    </div>

    <div class="border-t border-base-200"></div>

    <div class="space-y-4">
      <h4 class="text-xs font-semibold uppercase tracking-wide text-base-content/50">Informasi Penerbitan</h4>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="label text-sm font-medium" for="edit_language">Bahasa</label>
          <input type="text" name="language" id="edit_language" value="<?= esc(old('language', $book['language'])) ?>" class="input input-bordered w-full <?= ($errors['language'] ?? false) ? 'input-error' : '' ?>">
          <?php if ($errors['language'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['language']) ?></p>
          <?php endif ?>
        </div>

        <div>
          <label class="label text-sm font-medium" for="edit_pages">Jumlah halaman</label>
          <input type="number" name="pages" id="edit_pages" value="<?= esc(old('pages', $book['pages'])) ?>" min="1" class="input input-bordered w-full <?= ($errors['pages'] ?? false) ? 'input-error' : '' ?>">
          <?php if ($errors['pages'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['pages']) ?></p>
          <?php endif ?>
        </div>

        <div>
          <label class="label text-sm font-medium" for="edit_publication_date">Tanggal terbit</label>
          <input type="date" name="publication_date" id="edit_publication_date" value="<?= esc(old('publication_date', $book['publication_date'])) ?>" class="input input-bordered w-full <?= ($errors['publication_date'] ?? false) ? 'input-error' : '' ?>">
          <?php if ($errors['publication_date'] ?? false): ?>
            <p class="text-error text-xs mt-1"><?= esc($errors['publication_date']) ?></p>
          <?php endif ?>
        </div>
      </div>
    </div>

    <div class="flex justify-end gap-2 pt-4 border-t border-base-200">
      <a href="<?= site_url('admin/books') ?>" class="btn btn-ghost btn-sm">Batal</a>
      <button type="submit" class="btn btn-neutral btn-sm px-6">Simpan Perubahan</button>
    </div>
  </form>
</div>

<script>
  (function() {
    // ===== Preview gambar =====
    const imageInput = document.getElementById('edit_image');
    const previewEl = document.getElementById('image_preview');
    const placeholderEl = document.getElementById('image_placeholder');

    imageInput.addEventListener('change', function() {
      const file = this.files[0];

      if (!file) {
        previewEl.classList.add('hidden');
        placeholderEl.classList.remove('hidden');
        previewEl.src = '';
        return;
      }

      const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
      const maxSizeBytes = 2 * 1024 * 1024; // 2MB

      if (!allowedTypes.includes(file.type)) {
        alert('Format file harus JPG, PNG, atau WEBP.');
        this.value = '';
        return;
      }

      if (file.size > maxSizeBytes) {
        alert('Ukuran file maksimal 2MB.');
        this.value = '';
        return;
      }

      const reader = new FileReader();
      reader.onload = function(e) {
        previewEl.src = e.target.result;
        previewEl.classList.remove('hidden');
        placeholderEl.classList.add('hidden');
      };
      reader.readAsDataURL(file);
    });

    // ===== Searchable select (kategori/penulis/penerbit) =====
    const labelKey = 'name';
    const valueKey = 'id';
    const DEBOUNCE_MS = 300;

    document.querySelectorAll('.searchable-select').forEach(setupSearchableSelect);

    function setupSearchableSelect(container) {
      const endpoint = container.dataset.endpoint;
      const initialValue = container.dataset.initialValue || '';
      const initialLabel = container.dataset.initialLabel || '';
      const inputEl = container.querySelector('.ss-input');
      const hiddenEl = container.querySelector('.ss-value');
      const dropdownEl = container.querySelector('.ss-dropdown');

      let debounceTimer = null;
      let selectedLabel = '';

      if (initialValue && initialLabel) {
        hiddenEl.value = initialValue;
        inputEl.value = initialLabel;
        selectedLabel = initialLabel;
      }

      inputEl.addEventListener('focus', () => loadAndRender(inputEl.value));

      inputEl.addEventListener('input', () => {
        hiddenEl.value = '';
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => loadAndRender(inputEl.value), DEBOUNCE_MS);
      });

      document.addEventListener('click', (e) => {
        if (!container.contains(e.target)) {
          dropdownEl.classList.add('hidden');
          if (!hiddenEl.value) inputEl.value = selectedLabel;
        }
      });

      function loadAndRender(query) {
        renderLoading();
        fetchItems(query).then(renderItems).catch(renderError);
      }

      function fetchItems(query) {
        const url = new URL(endpoint, window.location.origin);
        if (query) url.searchParams.set('q', query);

        return fetch(url.toString(), {
            headers: {
              'Accept': 'application/json'
            }
          })
          .then(res => {
            if (!res.ok) throw new Error('Gagal memuat data');
            return res.json();
          })
          .then(json => Array.isArray(json) ? json : (json.data ?? []));
      }

      function renderLoading() {
        dropdownEl.innerHTML = '<li class="px-3 py-2 text-xs text-base-content/50">Memuat...</li>';
        dropdownEl.classList.remove('hidden');
      }

      function renderError() {
        dropdownEl.innerHTML = '<li class="px-3 py-2 text-xs text-error">Gagal memuat data</li>';
        dropdownEl.classList.remove('hidden');
      }

      function renderItems(items) {
        if (!items.length) {
          dropdownEl.innerHTML = '<li class="px-3 py-2 text-xs text-base-content/50">Tidak ada hasil</li>';
          dropdownEl.classList.remove('hidden');
          return;
        }

        dropdownEl.innerHTML = '';
        items.forEach(item => {
          const li = document.createElement('li');
          const a = document.createElement('a');
          a.textContent = item[labelKey];
          a.className = 'text-sm rounded-md';
          a.addEventListener('click', (e) => {
            e.preventDefault();
            selectItem(item);
          });
          li.appendChild(a);
          dropdownEl.appendChild(li);
        });
        dropdownEl.classList.remove('hidden');
      }

      function selectItem(item) {
        hiddenEl.value = item[valueKey];
        inputEl.value = item[labelKey];
        selectedLabel = item[labelKey];
        dropdownEl.classList.add('hidden');
      }
    }
    // ===== Format harga (price) =====
    const priceShowInput = document.getElementById('edit_price_show');
    const priceHiddenInput = document.getElementById('edit_price');

    function formatPriceInput(showEl, hiddenEl) {
      showEl.addEventListener('input', function() {
        const raw = this.value.replace(/\D/g, '');
        hiddenEl.value = raw;
        this.value = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
      });
    }

    formatPriceInput(priceShowInput, priceHiddenInput);
  })();
</script>

<?= $this->endSection() ?>
