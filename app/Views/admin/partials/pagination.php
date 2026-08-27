<?php

/**
 * Template pagination custom untuk CI4 Pager, style DaisyUI "join".
 */

// INI KUNCINYA: batasi berapa link yang muncul di kiri-kanan halaman aktif
$pager->setSurroundCount(2);
?>
<?php if ($pager->getPageCount() > 1): ?>
  <div class="join">
    <!-- Previous -->
    <?php if ($pager->hasPrevious()): ?>
      <a href="<?= $pager->getPrevious() ?>" class="join-item btn btn-sm">«</a>
    <?php else: ?>
      <button class="join-item btn btn-sm btn-disabled">«</button>
    <?php endif ?>
    <!-- Nomor halaman -->
    <?php foreach ($pager->links() as $link): ?>
      <a href="<?= $link['uri'] ?>"
        class="join-item btn btn-sm <?= $link['active'] ? 'btn-neutral' : '' ?>">
        <?= esc($link['title']) ?>
      </a>
    <?php endforeach ?>
    <!-- Next -->
    <?php if ($pager->hasNext()): ?>
      <a href="<?= $pager->getNext() ?>" class="join-item btn btn-sm">»</a>
    <?php else: ?>
      <button class="join-item btn btn-sm btn-disabled">»</button>
    <?php endif ?>
  </div>
<?php endif ?>
