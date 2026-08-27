<?= $this->extend('/admin/layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-xl font-semibold">Books</h1>
    <p class="text-sm text-base-content/60">Kelola daftar buku.</p>
  </div>
  <a class="btn btn-sm btn-neutral" href="<?= site_url("admin/books/new") ?>">
    Tambah Buku
  </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-soft mb-4 text-sm">
    <?= esc(session()->getFlashdata('success')) ?>
  </div>
<?php endif ?>

<?php $flashErrors = session()->getFlashdata('errors') ?? []; ?>
<?php if (!empty($flashErrors)): ?>
  <div class="alert alert-error alert-soft mb-4 text-sm">
    <?= esc(is_array($flashErrors) ? implode(', ', $flashErrors) : $flashErrors) ?>
  </div>
<?php endif ?>

<!-- Filter & Search -->
<form action="<?= site_url('admin/books') ?>" method="get" class="flex flex-wrap items-end gap-3 mb-6">
  <div class="flex-1 min-w-[180px]">
    <label class="label text-sm font-medium" for="filter_search">Cari judul</label>
    <input
      type="text"
      name="q"
      id="filter_search"
      value="<?= esc($filters['q'] ?? '') ?>"
      class="input input-bordered w-full"
      placeholder="Cari berdasarkan judul buku...">
  </div>

  <div class="searchable-select relative flex-1 min-w-[160px]"
    data-endpoint="/api/common/categories"
    data-initial-value="<?= esc($filters['category_id'] ?? '') ?>"
    data-initial-label="<?= esc($selectedCategory['name'] ?? '') ?>">
    <label class="label text-sm font-medium">Kategori</label>
    <input type="hidden" name="category_id" class="ss-value" value="<?= esc($filters['category_id'] ?? '') ?>">
    <input type="text" class="input input-bordered w-full ss-input" placeholder="Semua kategori" autocomplete="off">
    <ul class="ss-dropdown menu flex-col flex-nowrap bg-base-100 rounded-lg shadow-lg absolute z-20 w-full mt-1 hidden max-h-56 overflow-y-auto overflow-x-hidden border border-base-200 p-1"></ul>
  </div>

  <div class="searchable-select relative flex-1 min-w-[160px]"
    data-endpoint="/api/common/authors"
    data-initial-value="<?= esc($filters['author_id'] ?? '') ?>"
    data-initial-label="<?= esc($selectedAuthor['name'] ?? '') ?>">
    <label class="label text-sm font-medium">Penulis</label>
    <input type="hidden" name="author_id" class="ss-value" value="<?= esc($filters['author_id'] ?? '') ?>">
    <input type="text" class="input input-bordered w-full ss-input" placeholder="Semua penulis" autocomplete="off">
    <ul class="ss-dropdown menu flex-col flex-nowrap bg-base-100 rounded-lg shadow-lg absolute z-20 w-full mt-1 hidden max-h-56 overflow-y-auto overflow-x-hidden border border-base-200 p-1"></ul>
  </div>

  <div class="searchable-select relative flex-1 min-w-[160px]"
    data-endpoint="/api/common/publishers"
    data-initial-value="<?= esc($filters['publisher_id'] ?? '') ?>"
    data-initial-label="<?= esc($selectedPublisher['name'] ?? '') ?>">
    <label class="label text-sm font-medium">Penerbit</label>
    <input type="hidden" name="publisher_id" class="ss-value" value="<?= esc($filters['publisher_id'] ?? '') ?>">
    <input type="text" class="input input-bordered w-full ss-input" placeholder="Semua penerbit" autocomplete="off">
    <ul class="ss-dropdown menu flex-col flex-nowrap bg-base-100 rounded-lg shadow-lg absolute z-20 w-full mt-1 hidden max-h-56 overflow-y-auto overflow-x-hidden border border-base-200 p-1"></ul>
  </div>

  <div class="flex gap-2 shrink-0">
    <button type="submit" class="btn btn-neutral btn-sm">Terapkan Filter</button>
    <a href="<?= site_url('admin/books') ?>" class="btn btn-ghost btn-sm">Reset</a>
  </div>
</form>
<div class="border border-base-200 rounded-box overflow-hidden">
  <table class="table">
    <thead>
      <tr class="text-xs text-base-content/60">
        <th class="w-16">No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Author</th>
        <th>Price</th>
        <th>Stock</th>
        <th class="w-32 text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($books)): ?>
        <tr>
          <td colspan="6" class="text-center text-sm text-base-content/50 py-8">
            Belum ada data Buku.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($books as $index => $book): ?>
          <tr onclick="window.location.href='<?= site_url('admin/books/' . $book['id']) ?>'" class="hover:cursor-pointer">
            <td class="text-sm text-base-content/60"><?= $index + 1 ?></td>
            <td class="font-medium"><?= esc($book['title']) ?></td>
            <td class="font-medium"><?= esc($book['category_name']) ?></td>
            <td class="font-medium"><?= esc($book['author_name']) ?></td>
            <td class="font-medium">Rp <?= number_format($book['price'], 0, ',', '.') ?></td>
            <td class="font-medium"><?= esc($book['stock']) ?></td>
            <td class="text-right">
              <button
                class="btn btn-ghost btn-xs"
                onclick="event.stopPropagation(); window.location.href='<?= site_url('admin/books/' . $book['id'] . '/edit') ?>'">
                Edit
              </button>
              <button
                class="btn btn-ghost btn-xs text-error"
                onclick="event.stopPropagation(); openDeleteModal('<?= esc($book['id'], 'js') ?>', '<?= esc($book['title'], 'js') ?>')">
                Hapus
              </button>
            </td>
          </tr>
        <?php endforeach ?>
      <?php endif ?>
    </tbody>
  </table>

  <div class="mt-4">
    <?= $pager->links('default', 'custom_daisyui') ?>
  </div>
</div>

<!-- Form tersembunyi khusus delete -->
<dialog id="deleteModal" class="modal">
  <div class="modal-box max-w-sm">
    <h3 class="font-semibold text-base mb-2">Hapus Buku</h3>
    <p class="text-sm text-base-content/60 mb-4">
      Yakin mau hapus buku <span id="delete_user_name" class="font-medium text-base-content"></span>? Data ini tidak bisa dipulihkan nanti.
    </p>

    <form id="deleteForm" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="_method" value="DELETE">

      <div class="modal-action">
        <button type="button" class="btn btn-ghost btn-sm" onclick="deleteModal.close()">Batal</button>
        <button type="submit" class="btn btn-error btn-sm">Hapus</button>
      </div>
    </form>
  </div>
  <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>

<script>
  function openDeleteModal(id, name) {
    const form = document.getElementById('deleteForm');
    form.action = `<?= site_url('admin/books') ?>/${id}`;
    document.getElementById('delete_user_name').textContent = name;
    deleteModal.showModal();
  }
</script>

<script>
  (function() {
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
        dropdownEl.innerHTML = '';

        // Tambahkan opsi "Semua" di paling atas supaya filter bisa direset per-dropdown
        const resetLi = document.createElement('li');
        const resetA = document.createElement('a');
        resetA.textContent = '— Semua —';
        resetA.className = 'text-sm text-base-content/50 rounded-md';
        resetA.addEventListener('click', (e) => {
          e.preventDefault();
          hiddenEl.value = '';
          inputEl.value = '';
          selectedLabel = '';
          dropdownEl.classList.add('hidden');
        });
        resetLi.appendChild(resetA);
        dropdownEl.appendChild(resetLi);

        if (!items.length) {
          const emptyLi = document.createElement('li');
          emptyLi.innerHTML = '<span class="px-3 py-2 text-xs text-base-content/50">Tidak ada hasil</span>';
          dropdownEl.appendChild(emptyLi);
          dropdownEl.classList.remove('hidden');
          return;
        }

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
  })();
</script>

<?= $this->endSection() ?>
