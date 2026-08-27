<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-xl font-semibold">Pengguna</h1>
    <p class="text-sm text-base-content/60">Kelola akun pengguna dan role-nya.</p>
  </div>
  <button class="btn btn-sm btn-neutral" onclick="openCreateModal()">
    Tambah Pengguna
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

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-error alert-soft mb-4 text-sm">
    <ul class="list-disc list-inside">
      <?php foreach (session()->getFlashdata('errors') as $error): ?>
        <li><?= esc($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif ?>

<div class="border border-base-200 rounded-box overflow-hidden">
  <table class="table">
    <thead>
      <tr class="text-xs text-base-content/60">
        <th class="w-12">No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th class="w-32 text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($users)): ?>
        <tr>
          <td colspan="5" class="text-center text-sm text-base-content/50 py-8">
            Belum ada data pengguna.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($users as $index => $user): ?>
          <tr>
            <td class="text-sm text-base-content/60"><?= $index + 1 ?></td>
            <td class="font-medium"><?= esc($user['name']) ?></td>
            <td class="text-sm"><?= esc($user['email']) ?></td>
            <td>
              <?php if ($user['role_name']): ?>
                <span class="badge badge-ghost badge-sm"><?= esc($user['role_name']) ?></span>
              <?php else: ?>
                <span class="text-xs text-base-content/40">Belum ada role</span>
              <?php endif ?>
            </td>
            <td class="text-right">
              <button
                class="btn btn-ghost btn-xs"
                onclick="openEditModal(<?= esc($user['id'], 'js') ?>, '<?= esc($user['name'], 'js') ?>', '<?= esc($user['email'], 'js') ?>', '<?= esc($user['role_id'] ?? '', 'js') ?>')">
                Edit
              </button>
              <button
                class="btn btn-ghost btn-xs text-error"
                onclick="openDeleteModal(<?= esc($user['id'], 'js') ?>, '<?= esc($user['name'], 'js') ?>')">
                Hapus
              </button>
            </td>
          </tr>
        <?php endforeach ?>
      <?php endif ?>
    </tbody>
  </table>
</div>

<div class="mt-4">
  <?= $pager->links('default', 'custom_daisyui') ?>
</div>

<!-- Modal Create -->
<dialog id="createModal" class="modal">
  <div class="modal-box max-w-sm">
    <h3 class="font-semibold text-base mb-4">Tambah Pengguna</h3>

    <form action="<?= site_url('admin/users') ?>" method="post" class="flex flex-col gap-3">
      <?= csrf_field() ?>

      <div>
        <label class="label text-sm" for="create_name">Nama</label>
        <input type="text" name="name" id="create_name" class="input input-bordered w-full" required>
      </div>

      <div>
        <label class="label text-sm" for="create_email">Email</label>
        <input type="email" name="email" id="create_email" class="input input-bordered w-full" required>
      </div>

      <div>
        <label class="label text-sm" for="create_password">Password</label>
        <input type="password" name="password" id="create_password" class="input input-bordered w-full" required>
      </div>

      <div>
        <label class="label text-sm" for="create_role_id">Role</label>
        <select name="role_id" id="create_role_id" class="select select-bordered w-full">
          <option value="">— Pilih Role —</option>
          <?php foreach ($roles as $role): ?>
            <option value="<?= esc($role['id']) ?>"><?= esc($role['name']) ?></option>
          <?php endforeach ?>
        </select>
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
    <h3 class="font-semibold text-base mb-4">Edit Pengguna</h3>

    <form id="editForm" action="<?= site_url('admin/users') ?>" method="post" class="flex flex-col gap-3">
      <?= csrf_field() ?>
      <input type="hidden" name="_method" value="PATCH">
      <div>
        <label class="label text-sm" for="edit_name">Nama</label>
        <input type="text" name="name" id="edit_name" class="input input-bordered w-full" required>
      </div>

      <div>
        <label class="label text-sm" for="edit_email">Email</label>
        <input type="email" name="email" id="edit_email" class="input input-bordered w-full" required>
      </div>

      <div>
        <label class="label text-sm" for="edit_password">
          Password <span class="text-base-content/50">(kosongkan jika tidak ingin diubah)</span>
        </label>
        <input type="password" name="password" id="edit_password" class="input input-bordered w-full">
      </div>

      <div>
        <label class="label text-sm" for="edit_role_id">Role</label>
        <select name="role_id" id="edit_role_id" class="select select-bordered w-full">
          <option value="">— Pilih Role —</option>
          <?php foreach ($roles as $role): ?>
            <option value="<?= esc($role['id']) ?>"><?= esc($role['name']) ?></option>
          <?php endforeach ?>
        </select>
      </div>

      <div class="modal-action">
        <button type="button" class="btn btn-ghost btn-sm" onclick="editModal.close()">Batal</button>
        <button type="submit" class="btn btn-neutral btn-sm">Simpan Perubahan</button>
      </div>
    </form>
  </div>
  <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>

<!-- Modal Delete -->
<dialog id="deleteModal" class="modal">
  <div class="modal-box max-w-sm">
    <h3 class="font-semibold text-base mb-2">Hapus Pengguna</h3>
    <p class="text-sm text-base-content/60 mb-4">
      Yakin mau hapus pengguna <span id="delete_user_name" class="font-medium text-base-content"></span>? Data ini masih bisa dipulihkan nanti.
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
    document.getElementById('create_email').value = '';
    document.getElementById('create_password').value = '';
    document.getElementById('create_role_id').value = '';
    createModal.showModal();
  }

  function openEditModal(id, name, email, roleId) {
    const form = document.getElementById('editForm');
    form.action = `<?= site_url('admin/users') ?>/${id}`;

    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_password').value = '';
    document.getElementById('edit_role_id').value = roleId;

    editModal.showModal();
  }

  function openDeleteModal(id, name) {
    const form = document.getElementById('deleteForm');
    form.action = `<?= site_url('admin/users') ?>/${id}`;
    document.getElementById('delete_user_name').textContent = name;
    deleteModal.showModal();
  }
</script>

<?= $this->endSection() ?>
