<?= $this->extend('/admin/layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-xl font-semibold">Role</h1>
    <p class="text-sm text-base-content/60">Kelola daftar role pengguna.</p>
  </div>
  <button class="btn btn-sm btn-neutral" onclick="openCreateModal()">
    Tambah Role
  </button>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-soft mb-4 text-sm">
    <?= esc(session()->getFlashdata('success')) ?>
  </div>
<?php endif ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-error alert-soft mb-4 text-sm">
    <?= esc(session()->getFlashdata('error')) ?>
  </div>
<?php endif ?>

<div class="border border-base-200 rounded-box overflow-hidden">
  <table class="table">
    <thead>
      <tr class="text-xs text-base-content/60">
        <th class="w-16">No</th>
        <th>Nama Role</th>
        <th class="w-32 text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($roles)): ?>
        <tr>
          <td colspan="3" class="text-center text-sm text-base-content/50 py-8">
            Belum ada data role.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($roles as $index => $role): ?>
          <tr>
            <td class="text-sm text-base-content/60"><?= $index + 1 ?></td>
            <td class="font-medium"><?= esc($role['name']) ?></td>
            <td class="text-right">
              <button
                class="btn btn-ghost btn-xs"
                onclick="openEditModal('<?= esc($role['id'], 'js') ?>', '<?= esc($role['name'], 'js') ?>')">
                Edit
              </button>
              <button
                class="btn btn-ghost btn-xs text-error"
                onclick="confirmDelete('<?= esc($role['id'], 'js') ?>')">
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
    <h3 class="font-semibold text-base mb-4">Tambah Role</h3>

    <form action="<?= site_url('admin/role') ?>" method="post">
      <?= csrf_field() ?>

      <label class="label text-sm" for="create_name">Nama Role</label>
      <input
        type="text"
        name="name"
        id="create_name"
        class="input input-bordered w-full"
        placeholder="contoh: admin"
        required>
      <?php if (session()->getFlashdata('errors')['name'] ?? false): ?>
        <p class="text-error text-xs mt-1"><?= esc(session()->getFlashdata('errors')['name']) ?></p>
      <?php endif ?>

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
    <h3 class="font-semibold text-base mb-4">Edit Role</h3>

    <form id="editForm" action="<?= site_url('admin/role') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="_method" value="PATCH">
      <label class="label text-sm" for="edit_name">Nama Role</label>
      <input
        type="text"
        name="name"
        id="edit_name"
        class="input input-bordered w-full"
        required>

      <div class="modal-action">
        <button type="button" class="btn btn-ghost btn-sm" onclick="editModal.close()">Batal</button>
        <button type="submit" class="btn btn-neutral btn-sm">Simpan Perubahan</button>
      </div>
    </form>
  </div>
  <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>

<!-- Form tersembunyi khusus delete -->
<form id="deleteForm" method="post" class="hidden">
  <?= csrf_field() ?>
  <input type="hidden" name="_method" value="DELETE">
</form>

<script>
  function openCreateModal() {
    document.getElementById('create_name').value = '';
    createModal.showModal();
  }

  function openEditModal(id, name) {
    const form = document.getElementById('editForm');
    form.action = `<?= site_url('admin/role') ?>/${id}`;
    document.getElementById('edit_name').value = name;
    editModal.showModal();
  }

  function confirmDelete(id) {
    if (!confirm('Yakin mau hapus role ini?')) return;
    const form = document.getElementById('deleteForm');
    form.action = `<?= site_url('admin/role') ?>/${id}`;
    form.submit();
  }
</script>

<?= $this->endSection() ?>
