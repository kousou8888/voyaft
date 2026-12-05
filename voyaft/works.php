<?php
// voyaft/works.php - 制作実例・サンプル一覧
require_once __DIR__ . '/includes/bootstrap.php';

$jsonFile = PORTFOLIO_DATA_DIR . '/works.json';
$worksData = [];
if (file_exists($jsonFile)) {
    $worksData = json_decode(file_get_contents($jsonFile), true) ?: [];
    usort($worksData, function($a, $b) {
        return ($b['updated_at'] ?? 0) <=> ($a['updated_at'] ?? 0);
    });
}

// カテゴリ一覧を動的に抽出
$categories = [];
foreach ($worksData as $work) {
    $cat = trim($work['category'] ?? '');
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}

$page_title = 'Works';
require_once __DIR__ . '/includes/header.php';
?>

<style>
    .vw-hero {
        background: linear-gradient(135deg, #070b14 0%, #0f172a 60%, #1e293b 100%);
        color: #ffffff;
        padding: 88px 24px 68px;
        text-align: center;
    }
    .vw-eyebrow {
        display: inline-block;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #38bdf8;
        margin-bottom: 10px;
    }
    .vw-hero h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 12px;
        color: #ffffff;
    }
    .vw-hero p {
        color: #cbd5e1;
        font-size: 0.98rem;
        max-width: 600px;
        margin: 0 auto;
    }
    .vw-main {
        padding: 64px 0 96px;
        background: var(--vh-bg-light);
    }
    .vw-filters {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-bottom: 40px;
    }
    .vw-filter-btn {
        padding: 9px 20px;
        border-radius: 999px;
        border: 1px solid var(--vh-border);
        background: #ffffff;
        color: var(--vh-muted);
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .vw-filter-btn:hover {
        border-color: var(--vh-primary);
        color: var(--vh-primary);
    }
    .vw-filter-btn.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    .vw-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
    }
    .vw-card {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .vw-card:hover {
        transform: translateY(-5px);
        border-color: rgba(79, 70, 229, 0.35);
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.09);
    }
    .vw-thumb {
        position: relative;
        aspect-ratio: 16 / 10;
        background: #0f172a;
        overflow: hidden;
    }
    .vw-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.45s ease;
    }
    .vw-card:hover .vw-thumb img {
        transform: scale(1.04);
    }
    .vw-cat-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(6px);
        color: #f8fafc;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 5px 12px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.14);
    }
    .vw-body {
        padding: 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .vw-title {
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.45;
        color: #0f172a;
        margin: 0 0 10px;
    }
    .vw-desc {
        font-size: 0.88rem;
        color: var(--vh-muted);
        line-height: 1.7;
        margin: 0 0 18px;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .vw-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 18px;
    }
    .vw-tags span {
        font-size: 0.73rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
    }
    .vw-card-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--vh-primary);
    }
    .vw-card-foot i {
        transition: transform 0.18s ease;
    }
    .vw-card:hover .vw-card-foot i {
        transform: translateX(4px);
    }
    .vw-empty {
        text-align: center;
        padding: 64px 24px;
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 18px;
        color: var(--vh-muted);
    }
    @media (max-width: 992px) {
        .vw-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .vw-grid { grid-template-columns: 1fr; }
    }
</style>

<section class="vw-hero">
    <div class="container">
        <span class="vw-eyebrow">Works &amp; Case Studies</span>
        <h2>制作実例</h2>
        <p>課題整理から設計・実装・運用体制づくりまで手掛けたプロジェクト事例をご紹介します。</p>
    </div>
</section>

<main class="vw-main">
    <div class="container">
        <?php if (!empty($categories)): ?>
            <div class="vw-filters">
                <button type="button" class="vw-filter-btn active" data-cat="all">すべて (<?php echo count($worksData); ?>)</button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="vw-filter-btn" data-cat="<?php echo htmlspecialchars($cat); ?>">
                        <?php echo htmlspecialchars($cat); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($worksData)): ?>
            <div class="vw-empty">
                <p style="margin-bottom: 16px;">現在、公開中の制作実例を準備しています。</p>
                <a href="contact.php" class="vh-btn vh-btn-primary">お問い合わせはこちら</a>
            </div>
        <?php else: ?>
            <div class="vw-grid" id="worksGrid">
                <?php foreach ($worksData as $work): ?>
                    <?php
                    $thumb = !empty($work['image']) ? $work['image'] : 'assets/images/bright_horizon.jpg';
                    $cat   = trim($work['category'] ?? 'Web Engineering');
                    $techs = array_filter(array_map('trim', explode(',', $work['tech_stack'] ?? '')));
                    $techs = array_slice($techs, 0, 3);
                    ?>
                    <a href="work_detail.php?id=<?php echo urlencode($work['id'] ?? ''); ?>" class="vw-card" data-cat="<?php echo htmlspecialchars($cat); ?>">
                        <div class="vw-thumb">
                            <img src="<?php echo htmlspecialchars($thumb); ?>" alt="<?php echo htmlspecialchars($work['title'] ?? ''); ?>" loading="lazy">
                            <span class="vw-cat-badge"><?php echo htmlspecialchars($cat); ?></span>
                        </div>
                        <div class="vw-body">
                            <h3 class="vw-title"><?php echo htmlspecialchars($work['title'] ?? ''); ?></h3>
                            <p class="vw-desc"><?php echo htmlspecialchars($work['description'] ?? ''); ?></p>

                            <?php if (!empty($techs)): ?>
                                <div class="vw-tags">
                                    <?php foreach ($techs as $t): ?>
                                        <span><?php echo htmlspecialchars($t); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="vw-card-foot">
                                <span>詳細を見る</span>
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var btns = document.querySelectorAll('.vw-filter-btn');
        var cards = document.querySelectorAll('#worksGrid .vw-card');
        btns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var target = btn.getAttribute('data-cat');
                btns.forEach(function(b) { b.classList.remove('active'); });
                btn.classList.add('active');
                cards.forEach(function(card) {
                    var c = card.getAttribute('data-cat');
                    card.style.display = (target === 'all' || c === target) ? '' : 'none';
                });
            });
        });
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
