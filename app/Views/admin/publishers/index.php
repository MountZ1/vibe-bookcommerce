<?= $this->extend('/admin/layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-xl font-semibold">Publisher</h1>
    <p class="text-sm text-base-content/60">Kelola daftar Publisher.</p>
  </div>
  <button class="btn btn-sm btn-neutral" onclick="openCreateModal()">
    Tambah Publisher
  </button>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-soft mb-4 text-sm">
    <?= esc(session()->getFlashdata('success')) ?>
  </div>
<?php endif ?>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-error alert-soft mb-4 text-sm">
    <?= esc(session()->getFlashdata('error')) ?>
  </div>
<?php endif ?>

<div class="border border-base-200 rounded-box overflow-hidden">
  <table class="table">
    <thead>
      <tr class="text-xs text-base-content/60">
        <th class="w-16">No</th>
        <th>Nama Publisher</th>
        <th>Slug Publisher</th>
        <th class="w-32 text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($publishers)): ?>
        <tr>
          <td colspan="3" class="text-center text-sm text-base-content/50 py-8">
            Belum ada data Kategory.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($publishers as $index => $publisher): ?>
          <tr>
            <td class="text-sm text-base-content/60"><?= $index + 1 ?></td>
            <td class="font-medium"><?= esc($publisher['name']) ?></td>
            <td class="font-medium"><?= esc($publisher['slug']) ?></td>
            <td class="text-right">
              <button
                class="btn btn-ghost btn-xs"
                onclick="openEditModal('<?= esc($publisher['id'], 'js') ?>', '<?= esc($publisher['name'], 'js') ?>')">
                Edit
              </button>
              <button
                class="btn btn-ghost btn-xs text-error"
                onclick="openDeleteModal('<?= esc($publisher['id'], 'js') ?>', '<?= esc($publisher['name'], 'js') ?>')">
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
    <h3 class="font-semibold text-base mb-4">Tambah Publisher</h3>

    <form action="<?= site_url('admin/publisher') ?>" method="post">
      <?= csrf_field() ?>

      <label class="label text-sm" for="create_name">Nama Publisher</label>
      <input
        type="text"
        name="name"
        id="create_name"
        class="input input-bordered w-full"
        placeholder="contoh: masak"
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
    <h3 class="font-semibold text-base mb-4">Edit Publisher</h3>

    <form id="editForm" action="<?= site_url('admin/publisher') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="_method" value="PATCH">
      <label class="label text-sm" for="edit_name">Nama Publisher</label>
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
<dialog id="deleteModal" class="modal">
  <div class="modal-box max-w-sm">
    <h3 class="font-semibold text-base mb-2">Hapus Publisher</h3>
    <p class="text-sm text-base-content/60 mb-4">
      Yakin mau hapus publisher <span id="delete_user_name" class="font-medium text-base-content"></span>? Data ini tidak bisa dipulihkan nanti.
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
    createModal.showModal();
  }

  function openEditModal(id, name) {
    const form = document.getElementById('editForm');
    form.action = `<?= site_url('admin/publisher') ?>/${id}`;
    document.getElementById('edit_name').value = name;
    editModal.showModal();
  }

  function openDeleteModal(id, name) {
    const form = document.getElementById('deleteForm');
    form.action = `<?= site_url('admin/publisher') ?>/${id}`;
    document.getElementById('delete_user_name').textContent = name;
    deleteModal.showModal();
  }
</script>

<?= $this->endSection() ?>
