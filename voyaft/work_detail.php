<?php
// voyaft/work_detail.php - 制作実例 詳細ページ
require_once __DIR__ . '/includes/bootstrap.php';

$jsonFile = PORTFOLIO_DATA_DIR . '/works.json';
$worksData = file_exists($jsonFile) ? (json_decode(file_get_contents($jsonFile), true) ?: []) : [];

$id = $_GET['id'] ?? null;
$work = null;

if ($worksData && $id) {
    foreach ($worksData as $item) {
        if (isset($item['id']) && (string)$item['id'] === (string)$id) {
            $work = $item;
            break;
        }
    }
}

if (!$work) {
    header('Location: works.php');
    exit;
}

$page_title = $work['title'] ?? 'Work Detail';
require_once __DIR__ . '/includes/header.php';

$thumb = !empty($work['image']) ? $work['image'] : 'assets/images/bright_horizon.jpg';
$techs = array_filter(array_map('trim', explode(',', $work['tech_stack'] ?? '')));
$hasMockupImages = !empty($work['mockup_pc_image']) && !empty($work['mockup_sp_image']);
?>

<style>
    .vwd-hero {
        position: relative;
        background: linear-gradient(135deg, #070b14 0%, #0f172a 65%, #1e293b 100%);
        color: #ffffff;
        padding: 96px 24px 72px;
        overflow: hidden;
    }
    .vwd-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0.18;
        filter: blur(4px);
    }
    .vwd-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 920px;
        margin: 0 auto;
        text-align: center;
    }
    .vwd-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        color: #94a3b8;
        margin-bottom: 18px;
    }
    .vwd-breadcrumb a:hover { color: #ffffff; }
    .vwd-cat {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.4);
        color: #7dd3fc;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        margin-bottom: 16px;
    }
    .vwd-title {
        font-size: clamp(1.8rem, 3.6vw, 2.8rem);
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 16px;
        color: #ffffff;
    }
    .vwd-lead {
        font-size: 1rem;
        color: #cbd5e1;
        max-width: 700px;
        margin: 0 auto 28px;
        line-height: 1.8;
    }
    .vwd-body {
        padding: 56px 0 96px;
        background: var(--vh-bg-light);
    }
    .vwd-container {
        max-width: 960px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .vwd-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 36px;
    }
    .vwd-meta-card {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 14px;
        padding: 18px 20px;
    }
    .vwd-meta-label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--vh-muted);
        margin-bottom: 6px;
    }
    .vwd-meta-val {
        font-size: 0.94rem;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
    }
    .vwd-meta-val a {
        color: var(--vh-primary);
        text-decoration: underline;
    }
    .vwd-main-visual {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        margin-bottom: 40px;
    }
    .vwd-main-visual img {
        width: 100%;
        height: auto;
        display: block;
    }
    .vwd-section-card {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 18px;
        padding: 36px;
        margin-bottom: 28px;
    }
    .vwd-section-card h2 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .vwd-section-card h2 i {
        color: var(--vh-primary);
    }
    .vwd-text {
        font-size: 0.96rem;
        line-height: 2;
        color: #334155;
    }
    .vwd-tech-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .vwd-tech-tag {
        padding: 7px 16px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid var(--vh-border);
        color: #1e293b;
        font-size: 0.86rem;
        font-weight: 600;
    }
    .vwd-gallery-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .vwd-gallery-item {
        background: #f8fafc;
        border: 1px solid var(--vh-border);
        border-radius: 14px;
        overflow: hidden;
    }
    .vwd-gallery-item img {
        width: 100%;
        height: auto;
    }
    .vwd-gallery-caption {
        padding: 12px 16px;
        font-size: 0.84rem;
        color: var(--vh-muted);
        margin: 0;
    }
    .vwd-mockup-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        align-items: start;
    }
    .vwd-mockup-box {
        border: 1px solid var(--vh-border);
        border-radius: 14px;
        overflow: hidden;
        background: #0f172a;
        max-height: 520px;
        overflow-y: auto;
    }
    .vwd-cta {
        margin-top: 40px;
        padding: 40px 32px;
        border-radius: 20px;
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 70%, #0e7490 100%);
        color: #ffffff;
        text-align: center;
    }
    .vwd-cta h3 {
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0 0 10px;
    }
    .vwd-cta p {
        color: #cbd5e1;
        font-size: 0.92rem;
        margin: 0 0 24px;
    }
    .vwd-back-wrap {
        text-align: center;
        margin-top: 36px;
    }
    @media (max-width: 768px) {
        .vwd-meta-grid,
        .vwd-gallery-grid,
        .vwd-mockup-grid {
            grid-template-columns: 1fr;
        }
        .vwd-section-card {
            padding: 24px 20px;
        }
    }
</style>

<section class="vwd-hero">
    <div class="vwd-hero-bg" style="background-image: url('<?php echo htmlspecialchars($thumb); ?>');"></div>
    <div class="vwd-hero-inner">
        <div class="vwd-breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="works.php">Works</a>
            <span>/</span>
            <span>Detail</span>
        </div>
        <div><span class="vwd-cat"><?php echo htmlspecialchars($work['category'] ?? 'Works'); ?></span></div>
        <h1 class="vwd-title"><?php echo htmlspecialchars($work['title'] ?? ''); ?></h1>
        <?php if (!empty($work['description'])): ?>
            <p class="vwd-lead"><?php echo htmlspecialchars($work['description']); ?></p>
        <?php endif; ?>

        <?php if (!empty($work['url']) && $work['url'] !== '#'): ?>
            <a href="<?php echo htmlspecialchars($work['url']); ?>" target="_blank" rel="noopener noreferrer" class="vh-btn vh-btn-primary">
                公開サイトを見る <i class="fas fa-external-link-alt"></i>
            </a>
        <?php endif; ?>
    </div>
</section>

<main class="vwd-body">
    <div class="vwd-container">

        <div class="vwd-meta-grid">
            <div class="vwd-meta-card">
                <div class="vwd-meta-label">Category</div>
                <div class="vwd-meta-val"><?php echo htmlspecialchars($work['category'] ?? '-'); ?></div>
            </div>
            <div class="vwd-meta-card">
                <div class="vwd-meta-label">Role / 担当領域</div>
                <div class="vwd-meta-val"><?php echo htmlspecialchars($work['role'] ?? '-'); ?></div>
            </div>
            <div class="vwd-meta-card">
                <div class="vwd-meta-label">Website URL</div>
                <div class="vwd-meta-val">
                    <?php if (!empty($work['url']) && $work['url'] !== '#'): ?>
                        <a href="<?php echo htmlspecialchars($work['url']); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo htmlspecialchars($work['url']); ?>
                        </a>
                    <?php else: ?>
                        非公開 / デモ環境
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="vwd-main-visual">
            <img src="<?php echo htmlspecialchars($thumb); ?>" alt="<?php echo htmlspecialchars($work['title'] ?? ''); ?>">
        </div>

        <section class="vwd-section-card">
            <h2><i class="fas fa-compass"></i> Project Overview &amp; Approach</h2>
            <div class="vwd-text">
                <?php echo nl2br(htmlspecialchars($work['detail_text'] ?: ($work['description'] ?? ''))); ?>
            </div>
        </section>

        <?php if (!empty($techs)): ?>
            <section class="vwd-section-card">
                <h2><i class="fas fa-code"></i> Technologies</h2>
                <div class="vwd-tech-tags">
                    <?php foreach ($techs as $tech): ?>
                        <span class="vwd-tech-tag"><?php echo htmlspecialchars($tech); ?></span>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($hasMockupImages): ?>
            <section class="vwd-section-card">
                <h2><i class="fas fa-desktop"></i> Design Preview（スクロール確認可能）</h2>
                <div class="vwd-mockup-grid">
                    <div class="vwd-mockup-box">
                        <img src="<?php echo htmlspecialchars($work['mockup_pc_image']); ?>" alt="PC版デザイン">
                    </div>
                    <div class="vwd-mockup-box">
                        <img src="<?php echo htmlspecialchars($work['mockup_sp_image']); ?>" alt="SP版デザイン">
                    </div>
                </div>
            </section>
        <?php elseif (!empty($work['gallery']) && is_array($work['gallery'])): ?>
            <section class="vwd-section-card">
                <h2><i class="fas fa-images"></i> Gallery</h2>
                <div class="vwd-gallery-grid">
                    <?php foreach ($work['gallery'] as $item): ?>
                        <div class="vwd-gallery-item">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Gallery Image" loading="lazy">
                            <?php if (!empty($item['caption'])): ?>
                                <p class="vwd-gallery-caption"><?php echo htmlspecialchars($item['caption']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <div class="vwd-cta">
            <h3>同様のサイト構築・EC開発をご検討中ですか？</h3>
            <p>課題整理や要件定義の段階から、最適な構成と運用設計をご提案します。</p>
            <a href="contact.php" class="vh-btn vh-btn-primary">無料相談・お問い合わせ <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="vwd-back-wrap">
            <a href="works.php" class="vh-btn vh-btn-dark">
                <i class="fas fa-th-large"></i> 制作実例一覧に戻る
            </a>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
