<?= $this->extend('commerce/layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mx-auto px-4 lg:px-8 py-8">
  <div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Profil</h1>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success text-sm mb-4">
        <span><?= esc(session()->getFlashdata('success')) ?></span>
      </div>
    <?php endif ?>

    <div class="card bg-base-100 border border-base-200 p-6">
      <form action="<?= site_url('profile') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div class="form-control">
          <label class="label" for="full_name"><span class="label-text">Nama Lengkap</span></label>
          <input
            type="text"
            id="full_name"
            name="full_name"
            value="<?= old('full_name', $profile['full_name'] ?? '') ?>"
            class="input input-bordered w-full <?= session('errors.full_name') ? 'input-error' : '' ?>"
            required>
          <?php if (session('errors.full_name')): ?>
            <span class="text-error text-xs mt-1"><?= esc(session('errors.full_name')) ?></span>
          <?php endif ?>
        </div>

        <div class="form-control">
          <label class="label" for="phone"><span class="label-text">Nomor Telepon</span></label>
          <input
            type="text"
            id="phone"
            name="phone"
            value="<?= old('phone', $profile['phone'] ?? '') ?>"
            class="input input-bordered w-full <?= session('errors.phone') ? 'input-error' : '' ?>"
            required>
          <?php if (session('errors.phone')): ?>
            <span class="text-error text-xs mt-1"><?= esc(session('errors.phone')) ?></span>
          <?php endif ?>
        </div>

        <div class="form-control">
          <label class="label" for="address"><span class="label-text">Alamat</span></label>
          <textarea
            id="address"
            name="address"
            rows="3"
            class="textarea textarea-bordered w-full <?= session('errors.address') ? 'textarea-error' : '' ?>"
            required><?= old('address', $profile['address'] ?? '') ?></textarea>
          <?php if (session('errors.address')): ?>
            <span class="text-error text-xs mt-1"><?= esc(session('errors.address')) ?></span>
          <?php endif ?>
        </div>

        <!-- Provinsi -->
        <div class="form-control relative" data-dropdown="province">
          <label class="label" for="province_search"><span class="label-text">Provinsi</span></label>
          <input type="hidden" name="province_id" id="province_id" value="<?= old('province_id', $profile['province_id'] ?? '') ?>">
          <input
            type="text"
            id="province_search"
            autocomplete="off"
            placeholder="Cari provinsi..."
            value="<?= esc($province['name'] ?? '') ?>"
            class="input input-bordered w-full <?= session('errors.province_id') ? 'input-error' : '' ?>">
          <ul id="province_options" class="dropdown-list hidden absolute z-20 bg-base-100 border border-base-200 rounded-lg mt-1 w-full max-h-60 overflow-y-auto shadow"></ul>
          <?php if (session('errors.province_id')): ?>
            <span class="text-error text-xs mt-1"><?= esc(session('errors.province_id')) ?></span>
          <?php endif ?>
        </div>

        <!-- Kota -->
        <div class="form-control relative" data-dropdown="city">
          <label class="label" for="city_search"><span class="label-text">Kota/Kabupaten</span></label>
          <input type="hidden" name="city_id" id="city_id" value="<?= old('city_id', $profile['city_id'] ?? '') ?>">
          <input
            type="text"
            id="city_search"
            autocomplete="off"
            placeholder="Pilih provinsi terlebih dahulu"
            value="<?= esc($city['name'] ?? '') ?>"
            class="input input-bordered w-full <?= session('errors.city_id') ? 'input-error' : '' ?>"
            disabled>
          <ul id="city_options" class="dropdown-list hidden absolute z-20 bg-base-100 border border-base-200 rounded-lg mt-1 w-full max-h-60 overflow-y-auto shadow"></ul>
          <span id="city_empty_msg" class="text-xs text-warning mt-1 hidden">Tidak ada data kota untuk provinsi ini.</span>
          <?php if (session('errors.city_id')): ?>
            <span class="text-error text-xs mt-1"><?= esc(session('errors.city_id')) ?></span>
          <?php endif ?>
        </div>

        <!-- Kecamatan -->
        <div class="form-control relative" data-dropdown="district">
          <label class="label" for="district_search"><span class="label-text">Kecamatan</span></label>
          <input type="hidden" name="district_id" id="district_id" value="<?= old('district_id', $profile['district_id'] ?? '') ?>">
          <input
            type="text"
            id="district_search"
            autocomplete="off"
            placeholder="Pilih kota/kabupaten terlebih dahulu"
            value="<?= esc($district['name'] ?? '') ?>"
            class="input input-bordered w-full <?= session('errors.district_id') ? 'input-error' : '' ?>"
            disabled>
          <ul id="district_options" class="dropdown-list hidden absolute z-20 bg-base-100 border border-base-200 rounded-lg mt-1 w-full max-h-60 overflow-y-auto shadow"></ul>
          <span id="district_empty_msg" class="text-xs text-warning mt-1 hidden">Tidak ada data kecamatan untuk kota/kabupaten ini.</span>
          <?php if (session('errors.district_id')): ?>
            <span class="text-error text-xs mt-1"><?= esc(session('errors.district_id')) ?></span>
          <?php endif ?>
        </div>

        <div class="form-control">
          <label class="label" for="postal_code"><span class="label-text">Kode Pos</span></label>
          <input
            type="text"
            id="postal_code"
            name="postal_code"
            maxlength="5"
            value="<?= old('postal_code', $profile['postal_code'] ?? '') ?>"
            class="input input-bordered w-full <?= session('errors.postal_code') ? 'input-error' : '' ?>"
            required>
          <?php if (session('errors.postal_code')): ?>
            <span class="text-error text-xs mt-1"><?= esc(session('errors.postal_code')) ?></span>
          <?php endif ?>
        </div>

        <button type="submit" class="btn btn-neutral w-full mt-2">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>

<script>
  (function() {
    const debounce = (fn, delay = 350) => {
      let t;
      return (...args) => {
        clearTimeout(t);
        t = setTimeout(() => fn(...args), delay);
      };
    };

    // Normalisasi: terima array langsung ATAU { success, data }
    function extractData(response) {
      if (Array.isArray(response)) {
        return response;
      }
      if (response && Array.isArray(response.data)) {
        return response.data;
      }
      return [];
    }

    function setupDropdown({
      prefix,
      endpoint,
      extraParams,
      onSelect
    }) {
      const searchInput = document.getElementById(`${prefix}_search`);
      const hiddenInput = document.getElementById(`${prefix}_id`);
      const optionsList = document.getElementById(`${prefix}_options`);

      function closeList() {
        optionsList.classList.add('hidden');
        optionsList.innerHTML = '';
      }

      function renderOptions(items) {
        if (!items.length) {
          optionsList.innerHTML = `<li class="px-3 py-2 text-sm text-base-content/50">Tidak ditemukan</li>`;
          optionsList.classList.remove('hidden');
          return;
        }
        optionsList.innerHTML = items.map(item => `
        <li class="px-3 py-2 text-sm hover:bg-base-200 cursor-pointer" data-id="${item.id}" data-name="${String(item.name).replace(/"/g, '&quot;')}">
          ${item.name}
        </li>
      `).join('');
        optionsList.classList.remove('hidden');
      }

      function fetchOptions(search = '') {
        const params = new URLSearchParams({
          search,
          ...(extraParams() || {})
        });
        fetch(`${endpoint}?${params.toString()}`)
          .then(res => res.json())
          .then(data => renderOptions(extractData(data)))
          .catch(() => renderOptions([]));
      }

      const debouncedFetch = debounce(fetchOptions, 350);

      searchInput.addEventListener('focus', () => {
        if (searchInput.disabled) return;
        fetchOptions(searchInput.value);
      });

      searchInput.addEventListener('input', () => {
        hiddenInput.value = '';
        debouncedFetch(searchInput.value);
      });

      optionsList.addEventListener('click', (e) => {
        const li = e.target.closest('li[data-id]');
        if (!li) return;

        hiddenInput.value = li.dataset.id;
        searchInput.value = li.dataset.name;
        closeList();

        if (typeof onSelect === 'function') onSelect(li.dataset.id, li.dataset.name);
      });

      document.addEventListener('click', (e) => {
        if (!e.target.closest(`[data-dropdown="${prefix}"]`)) closeList();
      });
    }

    function toggleDropdown(prefix, enabled, placeholder) {
      const input = document.getElementById(`${prefix}_search`);
      const hidden = document.getElementById(`${prefix}_id`);

      input.disabled = !enabled;
      input.placeholder = placeholder;

      if (!enabled) {
        input.value = '';
        hidden.value = '';
      }
    }

    function checkAndEnable({
      prefix,
      endpoint,
      params,
      emptyMsgId,
      skipReset = false
    }) {
      const emptyMsg = document.getElementById(emptyMsgId);
      emptyMsg?.classList.add('hidden');

      const qs = new URLSearchParams(params);
      fetch(`${endpoint}?${qs.toString()}`)
        .then(res => res.json())
        .then(data => {
          const items = extractData(data);
          const hasData = items.length > 0;

          if (hasData) {
            toggleDropdown(prefix, true, `Cari ${prefix === 'city' ? 'kota/kabupaten' : 'kecamatan'}...`);
            if (!skipReset) {
              document.getElementById(`${prefix}_search`).value = '';
              document.getElementById(`${prefix}_id`).value = '';
            }
          } else {
            toggleDropdown(prefix, false, 'Tidak ada data tersedia');
            emptyMsg?.classList.remove('hidden');
          }
        })
        .catch(() => toggleDropdown(prefix, false, 'Gagal memuat data'));
    }

    // Provinsi — endpoint return array langsung
    setupDropdown({
      prefix: 'province',
      endpoint: '/api/common/provinces',
      extraParams: () => ({}),
      onSelect: (provinceId) => {
        toggleDropdown('city', false, 'Pilih provinsi terlebih dahulu');
        toggleDropdown('district', false, 'Pilih kota/kabupaten terlebih dahulu');
        document.getElementById('district_empty_msg')?.classList.add('hidden');

        checkAndEnable({
          prefix: 'city',
          endpoint: '/profile/geography/cities',
          params: {
            province_id: provinceId
          },
          emptyMsgId: 'city_empty_msg',
        });
      }
    });

    // Kota — endpoint return { success, data }
    setupDropdown({
      prefix: 'city',
      endpoint: '/profile/geography/cities',
      extraParams: () => ({
        province_id: document.getElementById('province_id').value
      }),
      onSelect: (cityId) => {
        toggleDropdown('district', false, 'Pilih kota/kabupaten terlebih dahulu');

        checkAndEnable({
          prefix: 'district',
          endpoint: '/profile/geography/districts',
          params: {
            city_id: cityId
          },
          emptyMsgId: 'district_empty_msg',
        });
      }
    });

    // Kecamatan — endpoint return { success, data }
    setupDropdown({
      prefix: 'district',
      endpoint: '/profile/geography/districts',
      extraParams: () => ({
        city_id: document.getElementById('city_id').value
      }),
    });

    document.addEventListener('DOMContentLoaded', () => {
      const provinceId = document.getElementById('province_id').value;
      const cityId = document.getElementById('city_id').value;

      if (provinceId) {
        checkAndEnable({
          prefix: 'city',
          endpoint: '/profile/geography/cities',
          params: {
            province_id: provinceId
          },
          emptyMsgId: 'city_empty_msg',
          skipReset: true,
        });
      }

      if (provinceId && cityId) {
        checkAndEnable({
          prefix: 'district',
          endpoint: '/profile/geography/districts',
          params: {
            city_id: cityId
          },
          emptyMsgId: 'district_empty_msg',
          skipReset: true,
        });
      }
    });
  })();
</script>
<?= $this->endSection() ?>
