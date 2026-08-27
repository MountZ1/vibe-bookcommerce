<?= $this->extend('commerce/layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mx-auto px-4 lg:px-8 py-8">
  <h1 class="text-2xl font-bold mb-6">Kategori</h1>

  <?php if (empty($categories)): ?>
    <div class="text-center py-20 text-base-content/50">
      Belum ada kategori.
    </div>
  <?php else: ?>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
      <?php foreach ($categories as $category): ?>
        <a
          href="<?= site_url('books/category/' . esc($category['slug'])) ?>"
          class="card bg-base-100 border border-base-200 hover:shadow-md hover:border-base-content/20 transition-all p-5 text-center flex items-center justify-center min-h-[100px]">
          <span class="font-medium"><?= esc($category['name']) ?></span>
        </a>
      <?php endforeach ?>
    </div>
  <?php endif ?>
</div>
<?= $this->endSection() ?>
