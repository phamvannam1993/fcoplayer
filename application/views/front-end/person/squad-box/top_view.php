<style>
.team-meta dt {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-soft);
    font-size: 12px;
    line-height: normal;
}
</style>
<section class="team-section">
    <div class="container-team">
        <header class="section-header">
            <h2>Chúng tôi dành cho bạn</h2>
        </header>

        <div class="team-grid team-grid-3">
            <?php foreach ($boxView as $squad) { 
                $url = "/squad/" . $squad['user_id'] . "-" . $squad['squad_hash'];
                if ($squad['squad_type'] == 1) {
                    $url = "/squad/master/" . $squad['squad_hash'];
                } else if ($squad['squad_type'] == 3) {
                    $url = "/squad-reviews/" . $squad['slug'] . "-" . $squad['id'];
                }

                // Ảnh banner đội hình, nếu chưa có thì dùng ảnh mặc định
                $banner = !empty($squad['thumbnail']) ? $squad['thumbnail'] : '/assets/images/default-team-banner.png';

                // Logo game/card nhỏ
                $badge = '/assets/images/fc-badge.png';
            ?>
                <article class="team-card">
                    <div class="team-card-thumb">
                        <img src="<?= $banner ?>" alt="<?= htmlspecialchars($squad['title']) ?>" loading="lazy">
                    </div>

                    <div class="team-card-body">
                        <div class="team-card-badge">
                            <img src="<?= $badge ?>" alt="FC Online" loading="lazy">
                        </div>

                        <h3 class="t-title"><?= $squad['title'] ?></h3>

                        

                        

                        <dl class="team-meta">
                            <dt class="team-salary-row">
                                <span>Lương:</span>
                                <span><?= $squad['salary'] ?>/295</span>
                            </dt>
                            <div class="team-divider"></div>
                            <dt class="team-price">
                                <img src="/assets/images/icon-coin.svg" alt="coin" loading="lazy">
                                <span><?= number_format($squad['price'], 0, ',', '.') ?> BP</span>
                            </dt>
                            <dt>
                                <img src="/assets/images/icon-formation.svg?v=1213" style="color:white" alt="coin" loading="lazy">
                                <span><?= isset($squad['formation']) ? $squad['formation'] : 'Đang cập nhật...' ?></span>
                            </dt>
                            <dt>
                                <img src="/assets/images/icon-playstyle.svg?v=1213" style="color:white" alt="coin" loading="lazy">
                                <span><?= isset($squad['playstyle']) ? $squad['playstyle'] : 'Đang cập nhật...' ?></span>
                            </dt>
                            
                            <dt>
                                <img src="/assets/images/icon-eye.svg" alt="view" loading="lazy">
                                <span><?=isset($squad['view']) ? $squad['view'] : 0 ?></span>
                            </dt>
                            <dt>
                                <img src="/assets/images/icon-share.svg" alt="share" loading="lazy">
                                <span><?=isset($squad['share_count']) ? $squad['share_count'] : 0 ?></span>
                            </dt>
                            <dt>
                                <img src="/assets/images/icon-user-white.svg" alt="author" loading="lazy">
                                <span><?= $squad['user_name'] ?></span>
                            </dt>
                        </dl>

                        <a class="team-btn" href="<?= $url ?>">Chi tiết</a>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>

    <?php if (count($boxView) > 1) { ?>
        <div class="load-more-wrapper">
            <a 
                class="btn-load-more btn-load-more-3" 
                href="?type=3&page=2"
                data-next-page="2"
            >
                Xem thêm đội hình ↓
            </a>
        </div>
    <?php } ?>
</section>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const loadMoreBtn = document.querySelector('.btn-load-more-3');
    const teamGrid = document.querySelector('.team-grid-3');

    if (!loadMoreBtn) return;

    let isLoading = false;

    function renderItem(squad) {

        let url = "/squad/" + squad.user_id + "-" + squad.squad_hash;

        if (squad.squad_type == 1) {
            url = "/squad/master/" + squad.squad_hash;
        } else if (squad.squad_type == 3) {
            url = "/squad-reviews/" + squad.slug + "-" + squad.id;
        }

        const banner = squad.thumbnail 
            ? squad.thumbnail 
            : "/assets/images/default-team-banner.png";

        const badge = "/assets/images/fc-badge.png";

        return `
        <article class="team-card">
            <div class="team-card-thumb">
                <img src="${banner}" alt="${escapeHtml(squad.title)}" loading="lazy">
            </div>

            <div class="team-card-body">
                <div class="team-card-badge">
                    <img src="${badge}" alt="FC Online" loading="lazy">
                </div>

                <h3 class="t-title">${escapeHtml(squad.title)}</h3>

                <div class="team-salary-row">
                    <span>Lương:</span>
                    <span>${squad.salary}/295</span>
                </div>

                <div class="team-divider"></div>

                <div class="team-price">
                    <img src="/assets/images/icon-coin.svg" alt="coin">
                    <span>${formatNumber(squad.price)} BP</span>
                </div>

                <ul class="team-meta">
                    <li>
                        <img src="/assets/images/icon-eye.svg">
                        <span>${squad.view ?? 0}</span>
                    </li>
                    <li>
                        <img src="/assets/images/icon-share.svg">
                        <span>${squad.share_count ?? 0}</span>
                    </li>
                    <li>
                        <img src="/assets/images/icon-user-white.svg">
                        <span>${escapeHtml(squad.user_name)}</span>
                    </li>
                </ul>

                <a class="team-btn" href="${url}">Chi tiết</a>
            </div>
        </article>
        `;
    }

    function formatNumber(num) {
        return Number(num).toLocaleString('vi-VN');
    }

    function escapeHtml(text) {
        const div = document.createElement("div");
        div.innerText = text;
        return div.innerHTML;
    }

    async function loadMore3() {
        if (isLoading) return;
        isLoading = true;

        loadMoreBtn.innerText = "Đang tải...";

        const nextPage = parseInt(loadMoreBtn.getAttribute('data-next-page'));

        try {
            const response = await fetch('/api/get-squads?type=3&page=' + nextPage);
            const res = await response.json();

            const html = res.data.map(item => renderItem(item)).join('');
            teamGrid.insertAdjacentHTML('beforeend', html);

            // Update page
            if (res.data.length > 0) {
                loadMoreBtn.setAttribute('data-next-page', nextPage + 1);
                loadMoreBtn.setAttribute('href', '/api/get-squads?type=3&page=' + (parseInt(nextPage) + 1));
                loadMoreBtn.innerText = "Xem thêm đội hình ↓";
            } else {
                loadMoreBtn.remove();
            }

        } catch (error) {
            console.error(error);
            loadMoreBtn.innerText = "Lỗi tải dữ liệu!";
        }

        isLoading = false;
    }

    // ✅ CHỈ CLICK (đã bỏ scroll)
    loadMoreBtn.addEventListener('click', function (e) {
        e.preventDefault();
        loadMore3();
    });

});
</script>