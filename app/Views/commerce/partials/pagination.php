<?php

/**
 * Template pagination custom, DaisyUI "join" style.
 * Dipakai via: $pager->links('default', 'custom_daisyui')
 */
$pager->setSurroundCount(2); // batasi window nomor halaman
?>
<?php if ($pager->getPageCount() > 1): ?>
  <div class="join">
    <?php if ($pager->hasPrevious()): ?>
      <a href="<?= $pager->getPrevious() ?>" class="join-item btn btn-sm">«</a>
    <?php else: ?>
      <button class="join-item btn btn-sm btn-disabled">«</button>
    <?php endif ?>

    <?php foreach ($pager->links() as $link): ?>
      <a href="<?= $link['uri'] ?>"
        class="join-item btn btn-sm <?= $link['active'] ? 'btn-neutral' : '' ?>">
        <?= esc($link['title']) ?>
      </a>
    <?php endforeach ?>

    <?php if ($pager->hasNext()): ?>
      <a href="<?= $pager->getNext() ?>" class="join-item btn btn-sm">»</a>
    <?php else: ?>
      <button class="join-item btn btn-sm btn-disabled">»</button>
    <?php endif ?>
  </div>
<?php endif ?>
