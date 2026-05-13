<div class="meta-grid">
    <?php $this->load->view('front-end/ajax/show_person')?>
</div>    
<?php if(!empty($pagesToShow)) { ?>      

<nav class="pagination-wrapper" aria-label="Điều hướng trang">
    <ul class="pagination">

        <!-- Prev -->
        <li class="page-item <?= ($page == 1) ? 'disabled' : '' ?>">
            <a
                href="javascript:void(0)"
                class="page-link page-prev"
                aria-label="Trang trước"
                data-page="<?= ($page == 1) ? 0 : $page - 1 ?>"
            >
                ‹
            </a>
        </li>

        <!-- Page numbers -->
        <?php foreach ($pagesToShow as $p): ?>
            <?php if ($p === '...'): ?>
                <li class="page-item dots">
                    <span class="page-link">…</span>
                </li>
            <?php else: ?>
                <li class="page-item <?= ($p == $page) ? 'active' : '' ?>">
                    <?php if ($p == $page): ?>
                        <span class="page-link" aria-current="page"><?= $p ?></span>
                    <?php else: ?>
                        <a
                            href="javascript:void(0)"
                            class="page-link"
                            data-page="<?= $p ?>"
                        >
                            <?= $p ?>
                        </a>
                    <?php endif; ?>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>

        <!-- Next -->
        <li class="page-item <?= ($page == $totalPage) ? 'disabled' : '' ?>">
            <a
                href="javascript:void(0)"
                class="page-link page-next"
                aria-label="Trang sau"
                data-page="<?= ($page == $totalPage) ? 0 : $page + 1 ?>"
            >
                ›
            </a>
        </li>

    </ul>
</nav>

<?php } ?>