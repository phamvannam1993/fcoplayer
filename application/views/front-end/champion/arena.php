<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head') ?>
<link rel="stylesheet" href="/assets/css/champoin_detail.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/arena.css?v=<?= time() ?>">

<?php
$arenaHeader   = $buildData['header'] ?? [];
$arenaStats    = $buildData['stats'] ?? [];
$arenaItems    = $buildData['items'] ?? [];
$arenaAugments = $buildData['augments'] ?? [];

$name = $arenaHeader['champion_alt'] ?? $arenaHeader['name'] ?? $champ_name ?? 'Champion';
$cleanName = preg_replace('/[^A-Za-z0-9]/', '', $name);
$fileName = $cleanName . '_0.jpg';

$tierAlt     = $arenaHeader['tier_alt'] ?? '';
$tierText    = trim(str_replace('Tier', '', $tierAlt));
$patch       = $arenaStats['Patch'] ?? '';
$avgPlace    = $arenaStats['Avg. Place'] ?? '';
$firstPlace  = $arenaStats['1st Place'] ?? '';
$top4        = $arenaStats['Top 4'] ?? '';
$pickRate    = $arenaStats['Pick Rate'] ?? '';
$appearances = $arenaStats['Apperances'] ?? '';

$dataTier = ['', 'S', 'A', 'B', 'C', 'D'];

$prismatics    = $arenaItems['Prismatics'] ?? [];
$startingBoots = $arenaItems['Starting & Boots'] ?? [];
$commonItems   = $arenaItems['Common Items'] ?? [];


$tierBadgeMeta = function ($tierAltValue) {
    $tierNumber = (int) trim(str_replace('Tier', '', (string) $tierAltValue));
    $classMap = [
        1 => 's',
        2 => 'a',
        3 => 'b',
        4 => 'c',
        5 => 'd',
    ];
    $textMap = [
        1 => 'S',
        2 => 'A',
        3 => 'B',
        4 => 'C',
        5 => 'D',
    ];

    return [
        'class' => $classMap[$tierNumber] ?? 'd',
        'text'  => $textMap[$tierNumber] ?? 'D',
    ];
};

$renderArenaCard = function ($item, $isMini = false) use ($tierBadgeMeta) {
    $name = $item['name'] ?? '';
    $image = $item['image'] ?? '';
    $pickrate = $item['pickrate'] ?? '';
    $tier = $item['tier'] ?? '';
    $badge = $tierBadgeMeta($tier);

    $tooltipTitle = $name;
    $tooltipDesc = $pickrate ? 'Tỷ lệ chọn: ' . $pickrate : 'Chưa có dữ liệu.';
    $tooltipStats = array_values(array_filter([
        $tier ? 'Xếp hạng: ' . $tier : null,
    ]));

    if ($isMini):
?>
    <div class="mini-card arena-tooltip-wrap"
         data-title="<?= htmlspecialchars($tooltipTitle) ?>"
         data-desc="<?= htmlspecialchars($tooltipDesc) ?>"
         data-stats='<?= htmlspecialchars(json_encode($tooltipStats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>'>
        <div class="mini-card__thumb-wrap">
            <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($name) ?>" class="mini-card__thumb" loading="lazy">
            <span class="mini-card__badge badge-<?= $badge['class'] ?>"><?= $badge['text'] ?></span>
        </div>
        <div class="mini-card__name"><?= htmlspecialchars($name) ?></div>
        <div class="arena-tooltip"></div>
    </div>
<?php
    else:
?>
    <div class="card arena-tooltip-wrap"
         data-title="<?= htmlspecialchars($tooltipTitle) ?>"
         data-desc="<?= htmlspecialchars($tooltipDesc) ?>"
         data-stats='<?= htmlspecialchars(json_encode($tooltipStats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>'>
        <div class="thumb-wrap">
            <img class="thumb" src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
            <span class="tier-badge tier-<?= $badge['class'] ?>"><?= $badge['text'] ?></span>
        </div>
        <div class="card-name"><?= htmlspecialchars($name) ?></div>
        <div class="arena-tooltip"></div>
    </div>
<?php
    endif;
};

$renderArenaPanel = function ($title, $items) use ($renderArenaCard) {
    if (empty($items)) return;
?>
    <section class="panel">
        <h2 class="panel-tit"><?= htmlspecialchars($title) ?></h2>
        <div class="panel-divider"></div>
        <div class="card-grid">
            <?php foreach ($items as $item): ?>
                <?php $renderArenaCard($item, false); ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php
};
?>

<style>

.section-bg::before {
    background: url('/assets/images/champion_splash/<?= htmlspecialchars($fileName) ?>') no-repeat center;
}

</style>

<body>
<?php $this->load->view('includes/header') ?>
<div class="section-bg"></div>

<section class="champion-hero" aria-labelledby="champion-title">
    <div class="champion-hero__overlay"></div>

    <div class="container champion-hero-container">
        <header class="champion-hero__header">
            <div class="champion-hero__thumb-wrap">
                <?php if (!empty($arenaHeader['tier_alt'])): ?>
                    <span class="champion-hero__tier" aria-label="<?= htmlspecialchars($arenaHeader['tier_alt']) ?>">
                        <?= htmlspecialchars($dataTier[(int)$tierText] ?? '') ?>
                    </span>
                <?php endif; ?>

                <?php if (!empty($arenaHeader['champion_image'])): ?>
                    <img
                        class="champion-hero__thumb"
                        src="<?= htmlspecialchars($arenaHeader['champion_image']) ?>"
                        alt="<?= htmlspecialchars($arenaHeader['champion_alt'] ?? $arenaHeader['name'] ?? 'Champion image') ?>"
                        width="160"
                        height="160"
                        loading="eager"
                    />
                <?php endif; ?>
            </div>

            <div class="champion-hero__content">
                <?php if (!empty($des_header)): ?>
                    <p class="champion-hero__eyebrow">
                        <strong><?= htmlspecialchars($champ_name) ?></strong>
                    </p>
                <?php endif; ?>

                <?php if (!empty($des_header2)): ?>
                    <p class="champion-hero__desc">
                        <?= htmlspecialchars($des_header2) ?>
                    </p>
                <?php endif; ?>
            </div>
        </header>

        <?php $this->load->view('front-end/champion/nav') ?>
    </div>
</section>

<section class="champion-stats" aria-label="Chỉ số tổng quan arena">
    <div class="container">
        <div class="champion-stats__grid">
            <article class="stat-card">
                <h2 class="stat-card__label">Hạng</h2>
                <div class="stat-card__value stat-card__value--tier">
                    <?php if (!empty($tierAlt)): ?>
                        <img
                            src="/assets/images/icon_<?= strtolower($dataTier[(int)$tierText] ?? 'd') ?>.svg"
                            alt="<?= htmlspecialchars($tierAlt) ?>"
                            width="36"
                            height="36"
                            class="tier-icon"
                            loading="eager"
                        >
                    <?php endif; ?>
                </div>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Patch</h2>
                <p class="stat-card__value"><?= htmlspecialchars($patch) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Vị trí trung bình</h2>
                <p class="stat-card__value"><?= htmlspecialchars($avgPlace) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Top 1</h2>
                <p class="stat-card__value"><?= htmlspecialchars($firstPlace) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Top 4</h2>
                <p class="stat-card__value"><?= htmlspecialchars($top4) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Tỷ lệ chọn</h2>
                <p class="stat-card__value"><?= htmlspecialchars($pickRate) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Số lần xuất hiện</h2>
                <p class="stat-card__value"><?= htmlspecialchars($appearances) ?></p>
            </article>
        </div>
    </div>
</section>

<div class="page-wrap">
    <div class="main-layout">
        <div class="column">
            <?php $renderArenaPanel('Prismatics', $prismatics); ?>
            <?php $renderArenaPanel('Khởi đầu & Giày', $startingBoots); ?>
        </div>

        <div class="column">
            <?php $renderArenaPanel('Trang bị phổ biến', $commonItems); ?>
        </div>
    </div>

    <?php if (!empty($arenaAugments)): ?>
        <section class="wide-panel">
            <h2 class="wide-panel__title">Augments</h2>
            <div class="wide-panel__divider"></div>

            <div class="wide-panel__grid">
                <?php foreach ($arenaAugments as $item): ?>
                    <?php $renderArenaCard($item, true); ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php $this->load->view('includes/footer') ?>

<script>
function createArenaTooltipContent(title = '', desc = '', stats = []) {
    return `
        <div class="tooltip-header">
            <h4 class="tooltip-title">${title}</h4>
        </div>
        ${desc ? `<div class="tooltip-desc">${desc}</div>` : ''}
        ${
            Array.isArray(stats) && stats.length
                ? `<div class="tooltip-stats">
                    ${stats.map(stat => `<span class="tooltip-stat">${stat}</span>`).join('')}
                   </div>`
                : ''
        }
    `;
}

function initArenaTooltips() {
    const wraps = document.querySelectorAll('.arena-tooltip-wrap');

    wraps.forEach(wrap => {
        const tooltipBox = wrap.querySelector('.arena-tooltip');
        if (!tooltipBox) return;

        const title = wrap.dataset.title || '';
        const desc = wrap.dataset.desc || '';
        let stats = [];

        try {
            stats = JSON.parse(wrap.dataset.stats || '[]');
        } catch (e) {
            stats = [];
        }

        tooltipBox.innerHTML = createArenaTooltipContent(title, desc, stats);
    });

    const isMobile = window.matchMedia('(max-width: 768px)');

    function closeAllArenaTooltips() {
        document.querySelectorAll('.arena-tooltip-wrap.is-open').forEach(el => el.classList.remove('is-open'));
        document.body.classList.remove('tooltip-mobile-open');
    }

    wraps.forEach(wrap => {
        wrap.addEventListener('click', function (e) {
            if (!isMobile.matches) return;

            e.preventDefault();
            e.stopPropagation();

            const isOpen = wrap.classList.contains('is-open');
            closeAllArenaTooltips();

            if (!isOpen) {
                wrap.classList.add('is-open');
                document.body.classList.add('tooltip-mobile-open');
            }
        });
    });

    document.addEventListener('click', function () {
        if (!isMobile.matches) return;
        closeAllArenaTooltips();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllArenaTooltips();
        }
    });
}

document.addEventListener('DOMContentLoaded', initArenaTooltips);
</script>
</body>
</html>