<?= $this->extend('/admin/layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-xl font-semibold">Kota</h1>
    <p class="text-sm text-base-content/60">Daftar kota hasil sinkronisasi dari API RajaOngkir/Komerce.</p>
  </div>
  <button class="btn btn-sm btn-neutral" onclick="syncModal.showModal()">
    Sync Kota
  </button>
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

<div class="mb-4">
  <form action="<?= site_url('admin/cities') ?>" method="get" class="flex gap-2 max-w-sm">
    <input
      type="text"
      name="name"
      value="<?= esc($name ?? '') ?>"
      class="input input-bordered input-sm w-full"
      placeholder="Cari nama kota...">
    <button type="submit" class="btn btn-sm btn-neutral">Cari</button>
    <?php if (!empty($name)): ?>
      <a href="<?= site_url('admin/cities') ?>" class="btn btn-sm btn-ghost">Reset</a>
    <?php endif ?>
  </form>
</div>

<div class="border border-base-200 rounded-box overflow-hidden">
  <table class="table">
    <thead>
      <tr class="text-xs text-base-content/60">
        <th class="w-16">No</th>
        <th>Nama Kota</th>
        <th>Provinsi</th>
        <th>External ID</th>
        <th>Terakhir Diperbarui</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($cities)): ?>
        <tr>
          <td colspan="5" class="text-center text-sm text-base-content/50 py-8">
            Belum ada data kota. Klik "Sync Kota" untuk mengambil data.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($cities as $index => $city): ?>
          <tr>
            <td class="text-sm text-base-content/60"><?= $index + 1 ?></td>
            <td class="font-medium"><?= esc($city['name']) ?></td>
            <td class="text-sm text-base-content/60"><?= esc($city['province_name']) ?></td>
            <td class="text-sm text-base-content/60"><?= esc($city['external_id']) ?></td>
            <td class="text-sm text-base-content/60">
              <?= esc(date('d M Y H:i', strtotime($city['updated_at']))) ?>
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

<!-- Modal Sync Kota -->
<dialog id="syncModal" class="modal">
  <div class="modal-box max-w-md !overflow-visible">
    <h3 class="font-semibold text-base mb-4">Sync Data Kota</h3>
    <p class="text-sm text-base-content/60 mb-4">
      Pilih provinsi untuk mengambil daftar kota dari API.
    </p>

    <form action="<?= site_url('admin/cities/sync') ?>" method="post" class="space-y-3">
      <?= csrf_field() ?>

      <div class="relative">
        <label class="label text-sm" for="province_search">Provinsi</label>
        <input
          type="text"
          id="province_search"
          class="input input-bordered w-full"
          placeholder="Ketik nama provinsi..."
          autocomplete="off"
          required>
        <input type="hidden" name="province_id" id="province_id">

        <ul id="province_dropdown"
          class="absolute left-0 right-0 z-50 bg-base-100 border border-base-200 rounded-box mt-1 max-h-48 overflow-y-auto hidden shadow-lg">
        </ul>
      </div>

      <div class="modal-action">
        <button type="button" class="btn btn-ghost btn-sm"
          onclick="document.getElementById('province_search').value=''; document.getElementById('province_id').value=''; syncModal.close()">
          Batal
        </button>
        <button type="submit" class="btn btn-neutral btn-sm" id="syncSubmitBtn" disabled>Sync</button>
      </div>
    </form>
  </div>
  <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>
<script>
  (function() {
    const searchInput = document.getElementById('province_search');
    const hiddenInput = document.getElementById('province_id');
    const dropdown = document.getElementById('province_dropdown');
    const submitBtn = document.getElementById('syncSubmitBtn');

    let debounceTimer;

    searchInput.addEventListener('input', function() {
      const keyword = this.value.trim();
      hiddenInput.value = '';
      submitBtn.disabled = true;

      clearTimeout(debounceTimer);

      if (keyword.length < 2) {
        dropdown.classList.add('hidden');
        dropdown.innerHTML = '';
        return;
      }

      debounceTimer = setTimeout(() => {
        fetch(`<?= site_url('api/common/provinces') ?>?name=${encodeURIComponent(keyword)}`)
          .then(res => res.json())
          .then(res => {
            const items = res.data || [];
            dropdown.innerHTML = '';

            if (items.length === 0) {
              dropdown.innerHTML = '<li class="px-3 py-2 text-sm text-base-content/50">Tidak ditemukan</li>';
              dropdown.classList.remove('hidden');
              return;
            }

            items.forEach(item => {
              const li = document.createElement('li');
              li.className = 'px-3 py-2 text-sm hover:bg-base-200 cursor-pointer';
              li.textContent = item.name;
              li.addEventListener('click', () => {
                searchInput.value = item.name;
                hiddenInput.value = item.id;
                submitBtn.disabled = false;
                dropdown.classList.add('hidden');
              });
              dropdown.appendChild(li);
            });

            dropdown.classList.remove('hidden');
          })
          .catch(() => dropdown.classList.add('hidden'));
      }, 300);
    });

    document.addEventListener('click', function(e) {
      if (!dropdown.contains(e.target) && e.target !== searchInput) {
        dropdown.classList.add('hidden');
      }
    });
  })();
</script>

<?= $this->endSection() ?>
