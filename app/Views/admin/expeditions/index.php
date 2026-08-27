<?= $this->extend('/admin/layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-xl font-semibold">Ekspedisi</h1>
    <p class="text-sm text-base-content/60">Kelola daftar ekspedisi.</p>
  </div>
  <button class="btn btn-sm btn-neutral" onclick="openCreateModal()">
    Tambah Ekspedisi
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

<div class="border border-base-200 rounded-box overflow-hidden">
  <table class="table">
    <thead>
      <tr class="text-xs text-base-content/60">
        <th class="w-16">No</th>
        <th>Nama Ekspedisi</th>
        <th>Kode Ekspedisi</th>
        <th>Status</th>
        <th class="w-32 text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($ekspeditions)): ?>
        <tr>
          <td colspan="5" class="text-center text-sm text-base-content/50 py-8">
            Belum ada data Ekspedisi.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($ekspeditions as $index => $eks): ?>
          <tr>
            <td class="text-sm text-base-content/60"><?= $index + 1 ?></td>
            <td class="font-medium"><?= esc($eks['name']) ?></td>
            <td class="font-medium"><?= esc($eks['code']) ?></td>
            <td class="font-medium">
              <?php if ($eks['is_active']): ?>
                <span class="badge badge-success badge-soft gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                  </svg>
                  Aktif
                </span>
              <?php else: ?>
                <span class="badge badge-error badge-soft gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                  </svg>
                  Nonaktif
                </span>
              <?php endif ?>
            </td>
            <td class="text-right">
              <button
                class="btn btn-ghost btn-xs"
                onclick="openEditModal(<?= esc(json_encode($eks), 'attr') ?>)">
                Edit
              </button>
              <button
                class="btn btn-ghost btn-xs text-error"
                onclick="openDeleteModal('<?= esc($eks['id'], 'js') ?>', '<?= esc($eks['name'], 'js') ?>')">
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

<!-- Modal Create -->
<dialog id="createModal" class="modal">
  <div class="modal-box max-w-sm">
    <h3 class="font-semibold text-base mb-4">Tambah Ekspedisi</h3>

    <form action="<?= site_url('admin/ekspeditions') ?>" method="post" class="space-y-3">
      <?= csrf_field() ?>

      <div>
        <label class="label text-sm" for="create_name">Nama Ekspedisi</label>
        <input
          type="text"
          name="name"
          id="create_name"
          class="input input-bordered w-full"
          placeholder="contoh: JNE"
          required>
        <?php if ($flashErrors['name'] ?? false): ?>
          <p class="text-error text-xs mt-1"><?= esc($flashErrors['name']) ?></p>
        <?php endif ?>
      </div>

      <div>
        <label class="label text-sm" for="create_code">Kode Ekspedisi</label>
        <input
          type="text"
          name="code"
          id="create_code"
          class="input input-bordered w-full"
          placeholder="contoh: JNE"
          required>
        <?php if ($flashErrors['code'] ?? false): ?>
          <p class="text-error text-xs mt-1"><?= esc($flashErrors['code']) ?></p>
        <?php endif ?>
      </div>

      <div class="flex items-center justify-between">
        <label class="label text-sm" for="create_is_active">Status Aktif</label>
        <input
          type="checkbox"
          name="is_active"
          id="create_is_active"
          value="1"
          class="toggle toggle-success"
          checked>
      </div>

      <div class="modal-action">
        <button type="button" class="btn btn-ghost btn-sm" onclick="createModal.close()">Batal</button>
        <button type="submit" class="btn btn-neutral btn-sm">Simpan</button>
      </div>
    </form>
  </div>
  <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>

<!-- Modal Edit -->
<dialog id="editModal" class="modal">
  <div class="modal-box max-w-sm">
    <h3 class="font-semibold text-base mb-4">Edit Ekspedisi</h3>

    <form id="editForm" method="post" class="space-y-3">
      <?= csrf_field() ?>
      <input type="hidden" name="_method" value="PATCH">

      <div>
        <label class="label text-sm" for="edit_name">Nama Ekspedisi</label>
        <input
          type="text"
          name="name"
          id="edit_name"
          class="input input-bordered w-full"
          required>
      </div>

      <div>
        <label class="label text-sm" for="edit_code">Kode Ekspedisi</label>
        <input
          type="text"
          name="code"
          id="edit_code"
          class="input input-bordered w-full"
          required>
      </div>

      <div class="flex items-center justify-between">
        <label class="label text-sm" for="edit_is_active">Status Aktif</label>
        <input
          type="checkbox"
          name="is_active"
          id="edit_is_active"
          value="1"
          class="toggle toggle-success">
      </div>

      <div class="modal-action">
        <button type="button" class="btn btn-ghost btn-sm" onclick="editModal.close()">Batal</button>
        <button type="submit" class="btn btn-neutral btn-sm">Simpan Perubahan</button>
      </div>
    </form>
  </div>
  <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>

<!-- Form tersembunyi khusus delete -->
<dialog id="deleteModal" class="modal">
  <div class="modal-box max-w-sm">
    <h3 class="font-semibold text-base mb-2">Hapus Ekspedisi</h3>
    <p class="text-sm text-base-content/60 mb-4">
      Yakin mau hapus ekspedisi <span id="delete_name" class="font-medium text-base-content"></span>? Data ini tidak bisa dipulihkan nanti.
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
  function openCreateModal() {
    document.getElementById('create_name').value = '';
    document.getElementById('create_code').value = '';
    document.getElementById('create_is_active').checked = true;
    createModal.showModal();
  }

  function openEditModal(eks) {
    const form = document.getElementById('editForm');
    form.action = `<?= site_url('admin/ekspeditions') ?>/${eks.id}`;
    document.getElementById('edit_name').value = eks.name;
    document.getElementById('edit_code').value = eks.code;
    document.getElementById('edit_is_active').checked = !!Number(eks.is_active);
    editModal.showModal();
  }

  function openDeleteModal(id, name) {
    const form = document.getElementById('deleteForm');
    form.action = `<?= site_url('admin/ekspeditions') ?>/${id}`;
    document.getElementById('delete_name').textContent = name;
    deleteModal.showModal();
  }
</script>

<?= $this->endSection() ?>
