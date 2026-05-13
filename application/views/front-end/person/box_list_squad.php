<section class="team-section">
    <div class="container-team">
        <header class="section-header">
            <h2><?= isset($is_detail) ? 'Đội hình liên quan' : 'Đội hình vừa tạo' ?></h2>
        </header>

        <div class="team-grid">
            <?php foreach ($squads as $squad) { 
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

                        <div class="team-salary-row">
                            <span>Lương:</span>
                            <span><?= $squad['salary'] ?>/295</span>
                        </div>

                        <div class="team-divider"></div>

                        <div class="team-price">
                            <img src="/assets/images/icon-coin.svg" alt="coin" loading="lazy">
                            <span><?= number_format($squad['price'], 0, ',', '.') ?> BP</span>
                        </div>

                        <ul class="team-meta">
                            <li>
                                <img src="/assets/images/icon-eye.svg" alt="view" loading="lazy">
                                <span><?=isset($squad['view']) ? $squad['view'] : 0 ?></span>
                            </li>
                            <li>
                                <img src="/assets/images/icon-share.svg" alt="share" loading="lazy">
                                <span><?=isset($squad['share_count']) ? $squad['share_count'] : 0 ?></span>
                            </li>
                            <li>
                                <img src="/assets/images/icon-user-white.svg" alt="author" loading="lazy">
                                <span><?= $squad['user_name'] ?></span>
                            </li>
                        </ul>

                        <a class="team-btn" href="<?= $url ?>">Chi tiết</a>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>

    <?php if ($totalPage > 1) { ?>
        <div class="load-more-wrapper">
            <a 
                class="btn-load-more" 
                href="?page=2"
                data-next-page="2"
            >
                Xem thêm đội hình ↓
            </a>
        </div>
    <?php } ?>
</section>
<style>
:root {
    --page-bg: #071f31;
    --card-bg: #1A2C38;
    --card-bg-2: #1A2C38;
    --text-main: #ffffff;
    --text-soft: rgba(255,255,255,0.88);
    --text-muted: rgba(255,255,255,0.72);
    --line: rgba(255,255,255,0.85);
    --button-bg: #244256;
    --button-hover: #2e5878;
    --border: rgba(255,255,255,0.08);
    --shadow: 0 8px 18px rgba(0,0,0,0.22);
}

.team-section {
    padding: 36px 0 28px;
}

.container-team {
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 24px;
}

.section-header h2 {
    margin: 0 0 26px;
    color: var(--text-main);
    font-size: 24px;
    line-height: 1.2;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.container-team .team-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 55px;
    row-gap: 34px;
}

.team-card {
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    background: #1a2c38;
}

.team-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 26px rgba(0,0,0,0.3);
    border-color: rgba(255,255,255,0.16);
}

.team-card-thumb {
    position: relative;
    height: 146px;
    overflow: hidden;
}

.team-card-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.team-card-body {
    position: relative;
    padding: 50px 28px 18px;
    background: var(--card-bg);
}

.team-card-badge {
    position: absolute;
    left: 26px;
    top: -27px;
    width: 60px;
    height: 60px;
    background: #fff;
    border: 1px solid rgba(0,0,0,0.2);
    box-shadow: 0 6px 10px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.team-card-badge img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    margin-top: 10px;
}

.t-title {
    width: 200px;
white-space: nowrap;
overflow: hidden;
text-overflow: ellipsis;
  margin: 0 0 6px;
  color: #FFF;
  font-family: "Noto Sans Georgian";
  font-size: 16px;
  font-style: normal;
  font-weight: 700;
  line-height: normal;
  text-transform: uppercase;
}

.team-salary-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  margin-bottom: 5px;
  color: #FFF;
  text-align: justify;
  font-family: "Noto Sans Georgian";
  font-size: 12px;
  font-style: normal;
  font-weight: 400;
  line-height: 20px; /* 166.667% */
  text-transform: capitalize;
}

.team-divider {
    width: 100%;
    height: 2px;
    background: var(--line);
    opacity: 0.9;
    margin-bottom: 6px;
}

.team-price {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 5px;
    color: var(--text-main);
    font-size: 13px;
    font-weight: 700;
}

.team-price img {
    width: 18px;
    height: 18px;
    object-fit: contain;
    flex-shrink: 0;
}

.team-meta {
    list-style: none;
    padding: 0;
    margin: 0 0 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.team-meta li {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-soft);
    font-size: 12px;
    line-height: normal;
}

.team-meta img {
    width: 16px;
    height: 16px;
    object-fit: contain;
    flex-shrink: 0;
    opacity: 0.95;
}

.team-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 34px;
    border-radius: 4px;
    background: var(--button-bg);
    color: #fff;
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    transition: background 0.25s ease;
}

.team-btn:hover {
    background: var(--button-hover);
    color: #fff;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    padding: 28px 0 0;
}

.pagination {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0;
    margin: 0;
}

.page-item {
    display: inline-flex;
}

.page-link {
    min-width: 38px;
    height: 38px;
    padding: 0 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    border: 1px solid #1f3a52;
    background: #122638;
    color: #b6c7d6;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
}

.page-item.active .page-link {
    background: linear-gradient(180deg, #4da3ff, #1f6fd1);
    border-color: #4da3ff;
    color: #fff;
    font-weight: 700;
    cursor: default;
}

.page-item.disabled .page-link {
    color: #6d8090;
    pointer-events: none;
    background: transparent;
    border-color: #1f3a52;
}

/* Responsive */
@media (max-width: 1200px) {
  .container-team .team-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 991px) {
  .container-team  .team-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767px) {
    .container-team {
        padding: 0 16px;
    }

    .section-header h2 {
        font-size: 15px;
        margin-bottom: 20px;
    }

    .container-team .team-grid {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .team-card-thumb {
        height: 90px;
        margin:0px;
    }
    .team-card-badge img {
        margin-top: 5px;
    }
    .t-title {
        width: 150px;
        font-size: 13px;
    }
    .team-card-badge { 
        width: 40px;
        height: 40px;
    }
    .team-card-body {
        padding: 20px 18px 16px;
    }

    .team-card-badge {
        left: 18px;
    }

    .team-title {
        font-size: 13px;
    }

    .team-price {
        font-size: 12px;
    }

    .team-btn {
        font-size: 13px;
        min-height: 25px;
    }
}

.load-more-wrapper {
    text-align: center;
    margin-top: 30px;
}

.btn-load-more {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 999px;
    background: linear-gradient(135deg, #ff7a18, #ffb347);
    color: #fff;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(255, 122, 24, 0.3);
}

.btn-load-more:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(255, 122, 24, 0.4);
}

.btn-load-more.loading {
    opacity: 0.7;
    pointer-events: none;
}
</style>
<script>
    document.addEventListener("DOMContentLoaded", function () {

const loadMoreBtn = document.querySelector('.btn-load-more');
const teamGrid = document.querySelector('.team-grid');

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

async function loadMore() {
    if (isLoading) return;
    isLoading = true;
    var id = <?=isset($squad_id) ? $squad_id : 0 ?>;
    loadMoreBtn.innerText = "Đang tải...";

    const nextPage = parseInt(loadMoreBtn.getAttribute('data-next-page'));

    try {
        let response = await fetch('/api/get-squads?id='+id+'&type=3&page=' + nextPage);
        if(id > 0) {
            response = await fetch('/api/get-squads?type=1&page=' + nextPage);
        }
        const res = await response.json();

        const html = res.data.map(item => renderItem(item)).join('');
        teamGrid.insertAdjacentHTML('beforeend', html);

        // Update page
        if (res.data.length > 0) {
            loadMoreBtn.setAttribute('data-next-page', nextPage + 1);
            loadMoreBtn.setAttribute('href', '/api/get-squads?page=' + (parseInt(nextPage) + 1));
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
    loadMore();
});

});
</script>