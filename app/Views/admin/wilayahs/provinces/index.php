<?= $this->extend('/admin/layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-xl font-semibold">Provinsi</h1>
    <p class="text-sm text-base-content/60">Daftar provinsi hasil sinkronisasi dari API RajaOngkir/Komerce.</p>
  </div>
  <button class="btn btn-sm btn-neutral" onclick="syncModal.showModal()">
    Sync Data Provinsi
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
  <form action="<?= site_url('admin/provinces') ?>" method="get" class="flex gap-2 max-w-sm">
    <input
      type="text"
      name="name"
      value="<?= esc($name ?? '') ?>"
      class="input input-bordered input-sm w-full"
      placeholder="Cari nama provinsi...">
    <button type="submit" class="btn btn-sm btn-neutral">Cari</button>
    <?php if (!empty($name)): ?>
      <a href="<?= site_url('admin/provinces') ?>" class="btn btn-sm btn-ghost">Reset</a>
    <?php endif ?>
  </form>
</div>

<div class="border border-base-200 rounded-box overflow-hidden">
  <table class="table">
    <thead>
      <tr class="text-xs text-base-content/60">
        <th class="w-16">No</th>
        <th>Nama Provinsi</th>
        <th>External ID</th>
        <th>Terakhir Diperbarui</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($provinces)): ?>
        <tr>
          <td colspan="4" class="text-center text-sm text-base-content/50 py-8">
            Belum ada data provinsi. Klik "Sync Data Provinsi" untuk mengambil data.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($provinces as $index => $province): ?>
          <tr>
            <td class="text-sm text-base-content/60"><?= $index + 1 ?></td>
            <td class="font-medium"><?= esc($province['name']) ?></td>
            <td class="text-sm text-base-content/60"><?= esc($province['external_id']) ?></td>
            <td class="text-sm text-base-content/60">
              <?= esc(date('d M Y H:i', strtotime($province['updated_at']))) ?>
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

<!-- Modal Sync Provinsi -->
<dialog id="syncModal" class="modal">
  <div class="modal-box max-w-sm">
    <h3 class="font-semibold text-base mb-2">Sync Data Provinsi</h3>
    <p class="text-sm text-base-content/60 mb-4">
      Sinkronisasi ulang data provinsi dari API RajaOngkir/Komerce? Proses ini mungkin memakan waktu beberapa saat.
    </p>

    <form action="<?= site_url('admin/provinces/sync') ?>" method="post">
      <?= csrf_field() ?>
      <div class="modal-action">
        <button type="button" class="btn btn-ghost btn-sm" onclick="syncModal.close()">Batal</button>
        <button type="submit" class="btn btn-neutral btn-sm">Ya, Sync Sekarang</button>
      </div>
    </form>
  </div>
  <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>

<?= $this->endSection() ?>
