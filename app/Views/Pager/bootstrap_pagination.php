<?php $pager->setSurroundCount(2) ?>

<ul class="pagination justify-content-center">

    <li class="page-item <?= $pager->hasPrevious() ? '' : 'disabled' ?>">
        <a class="page-link" href="<?= $pager->getPrevious() ?>">Previous</a>
    </li>

    <?php foreach ($pager->links() as $link): ?>
    <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
        <a class="page-link" href="<?= $link['uri'] ?>">
            <?= $link['title'] ?>
        </a>
    </li>
    <?php endforeach ?>

    <li class="page-item <?= $pager->hasNext() ? '' : 'disabled' ?>">
        <a class="page-link" href="<?= $pager->getNext() ?>">Next</a>
    </li>

</ul>