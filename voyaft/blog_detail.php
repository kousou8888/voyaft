<?php
// voyaft/blog_detail.php - Insights / 記事詳細ページ
require_once __DIR__ . '/includes/bootstrap.php';

$jsonFile = PORTFOLIO_DATA_DIR . '/blog.json';
$articles = file_exists($jsonFile) ? (json_decode(file_get_contents($jsonFile), true) ?: []) : [];

// 日付順（新しい順）
usort($articles, function($a, $b) {
    return strtotime($b['date'] ?? '1970-01-01') - strtotime($a['date'] ?? '1970-01-01');
});

// ID 検索
$id = $_GET['id'] ?? null;
$post = null;
$currentIndex = -1;

if ($articles && $id) {
    foreach ($articles as $index => $art) {
        if (isset($art['id']) && (string)$art['id'] === (string)$id) {
            $post = $art;
            $currentIndex = $index;
            break;
        }
    }
}

if (!$post) {
    header('Location: blog.php');
    exit;
}

// 前後の記事
$prevPost = ($currentIndex !== -1 && isset($articles[$currentIndex + 1])) ? $articles[$currentIndex + 1] : null;
$nextPost = ($currentIndex !== -1 && isset($articles[$currentIndex - 1])) ? $articles[$currentIndex - 1] : null;

// 関連記事抽出
$relatedPosts = [];
$currentCats = array_filter(array_map('trim', explode(',', $post['category'] ?? '')));
$scored = [];
foreach ($articles as $art) {
    if (($art['id'] ?? '') === ($post['id'] ?? '')) continue;
    $artCats = array_filter(array_map('trim', explode(',', $art['category'] ?? '')));
    $score = count(array_intersect($currentCats, $artCats));
    $scored[] = ['score' => $score, 'post' => $art];
}
usort($scored, function($a, $b) {
    if ($b['score'] !== $a['score']) return $b['score'] <=> $a['score'];
    return strtotime($b['post']['date'] ?? '1970-01-01') - strtotime($a['post']['date'] ?? '1970-01-01');
});
foreach (array_slice($scored, 0, 3) as $item) {
    $relatedPosts[] = $item['post'];
}

$page_title = $post['title'] ?? 'Insights';
require_once __DIR__ . '/includes/header.php';

$thumb = !empty($post['thumbnail']) ? str_replace('../assets/', 'assets/', $post['thumbnail']) : '';
$content = str_replace('../assets/', 'assets/', $post['content'] ?? '');
?>

<style>
    .vbd-hero {
        background: linear-gradient(135deg, #070b14 0%, #0f172a 65%, #1e293b 100%);
        color: #ffffff;
        padding: 92px 24px 68px;
    }
    .vbd-hero-inner {
        max-width: 860px;
        margin: 0 auto;
    }
    .vbd-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        color: #94a3b8;
        margin-bottom: 18px;
    }
    .vbd-breadcrumb a:hover { color: #ffffff; }
    .vbd-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
    }
    .vbd-date {
        font-size: 0.85rem;
        font-weight: 600;
        color: #94a3b8;
    }
    .vbd-cat {
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.38);
        color: #7dd3fc;
        font-size: 0.74rem;
        font-weight: 700;
    }
    .vbd-title {
        font-size: clamp(1.65rem, 3.2vw, 2.45rem);
        font-weight: 800;
        line-height: 1.4;
        margin: 0;
        color: #ffffff;
    }
    .vbd-main {
        padding: 48px 0 96px;
        background: var(--vh-bg-light);
    }
    .vbd-container {
        max-width: 860px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .vbd-cover {
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid var(--vh-border);
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.08);
        margin-bottom: 32px;
        background: #0f172a;
    }
    .vbd-cover img {
        width: 100%;
        height: auto;
        display: block;
    }
    .vbd-article {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 20px;
        padding: 44px 42px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }
    /* 本文タイポグラフィ */
    .vbd-content {
        font-size: 1rem;
        line-height: 1.95;
        color: #1e293b;
    }
    .vbd-content h2 {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        margin: 44px 0 16px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }
    .vbd-content h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #0f172a;
        margin: 36px 0 14px;
        padding-left: 14px;
        border-left: 4px solid var(--vh-primary);
    }
    .vbd-content p {
        margin: 0 0 20px;
    }
    .vbd-content ul,
    .vbd-content ol {
        margin: 0 0 24px;
        padding-left: 24px;
    }
    .vbd-content ul { list-style: disc; }
    .vbd-content ol { list-style: decimal; }
    .vbd-content li {
        margin-bottom: 8px;
        color: #334155;
    }
    .vbd-content a {
        color: var(--vh-primary);
        text-decoration: underline;
        font-weight: 600;
    }
    .vbd-content code {
        background: #f1f5f9;
        color: #4338ca;
        padding: 2px 7px;
        border-radius: 5px;
        font-size: 0.9em;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }
    .vbd-content blockquote {
        margin: 24px 0;
        padding: 18px 22px;
        background: #f8fafc;
        border-left: 4px solid #94a3b8;
        border-radius: 0 10px 10px 0;
        color: #475569;
    }
    .vbd-content img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 18px 0;
    }
    /* Summernote グリッド互換 */
    .vbd-content .row {
        display: flex;
        flex-wrap: wrap;
        margin: 20px -10px;
    }
    .vbd-content [class*="col-"] {
        padding: 0 10px;
        box-sizing: border-box;
    }
    .vbd-content .col-md-6, .vbd-content .col-6 { flex: 0 0 50%; max-width: 50%; }
    .vbd-content .col-4 { flex: 0 0 33.333%; max-width: 33.333%; }
    .vbd-content .col-3 { flex: 0 0 25%; max-width: 25%; }

    /* 前後ナビ */
    .vbd-nav {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-top: 32px;
    }
    .vbd-nav-card {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 14px;
        padding: 18px 20px;
        text-decoration: none;
        color: inherit;
        transition: border-color 0.18s ease, transform 0.18s ease;
    }
    .vbd-nav-card:hover {
        border-color: var(--vh-primary);
        transform: translateY(-2px);
    }
    .vbd-nav-card.next { text-align: right; }
    .vbd-nav-label {
        display: block;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--vh-muted);
        margin-bottom: 6px;
    }
    .vbd-nav-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    /* 関連記事 */
    .vbd-related {
        margin-top: 48px;
    }
    .vbd-related h3 {
        font-size: 1.15rem;
        font-weight: 800;
        margin: 0 0 18px;
        color: #0f172a;
    }
    .vbd-related-list {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 16px;
        overflow: hidden;
    }
    .vbd-related-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 22px;
        border-bottom: 1px solid var(--vh-border);
        text-decoration: none;
        color: inherit;
    }
    .vbd-related-item:last-child { border-bottom: none; }
    .vbd-related-item:hover { background: #f8fafc; }

    .vbd-back {
        text-align: center;
        margin-top: 40px;
    }
    @media (max-width: 768px) {
        .vbd-article { padding: 28px 20px; }
        .vbd-nav { grid-template-columns: 1fr; }
        .vbd-content .col-md-6, .vbd-content .col-6 { flex: 0 0 100%; max-width: 100%; margin-bottom: 16px; }
        .vbd-content .col-4, .vbd-content .col-3 { flex: 0 0 50%; max-width: 50%; }
    }
</style>

<section class="vbd-hero">
    <div class="vbd-hero-inner">
        <div class="vbd-breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="blog.php">Insights</a>
            <span>/</span>
            <span>Article</span>
        </div>
        <div class="vbd-meta">
            <time class="vbd-date"><?php echo htmlspecialchars($post['date'] ?? ''); ?></time>
            <?php foreach ($currentCats as $c): ?>
                <span class="vbd-cat"><?php echo htmlspecialchars($c); ?></span>
            <?php endforeach; ?>
        </div>
        <h1 class="vbd-title"><?php echo htmlspecialchars($post['title'] ?? ''); ?></h1>
    </div>
</section>

<main class="vbd-main">
    <div class="vbd-container">
        <?php if ($thumb !== ''): ?>
            <div class="vbd-cover">
                <img src="<?php echo htmlspecialchars($thumb); ?>" alt="<?php echo htmlspecialchars($post['title'] ?? ''); ?>">
            </div>
        <?php endif; ?>

        <article class="vbd-article">
            <div class="vbd-content">
                <?php echo $content; ?>
            </div>
        </article>

        <?php if ($prevPost || $nextPost): ?>
            <nav class="vbd-nav">
                <div>
                    <?php if ($prevPost): ?>
                        <a href="blog_detail.php?id=<?php echo urlencode($prevPost['id']); ?>" class="vbd-nav-card" style="display:block;">
                            <span class="vbd-nav-label"><i class="fas fa-arrow-left"></i> 前の記事</span>
                            <p class="vbd-nav-title"><?php echo htmlspecialchars($prevPost['title']); ?></p>
                        </a>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if ($nextPost): ?>
                        <a href="blog_detail.php?id=<?php echo urlencode($nextPost['id']); ?>" class="vbd-nav-card next" style="display:block;">
                            <span class="vbd-nav-label">次の記事 <i class="fas fa-arrow-right"></i></span>
                            <p class="vbd-nav-title"><?php echo htmlspecialchars($nextPost['title']); ?></p>
                        </a>
                    <?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>

        <?php if (!empty($relatedPosts)): ?>
            <section class="vbd-related">
                <h3>関連する記事</h3>
                <div class="vbd-related-list">
                    <?php foreach ($relatedPosts as $rel): ?>
                        <a href="blog_detail.php?id=<?php echo urlencode($rel['id'] ?? ''); ?>" class="vbd-related-item">
                            <div>
                                <span style="font-size:0.78rem; color:var(--vh-muted); margin-right:12px;"><?php echo htmlspecialchars($rel['date'] ?? ''); ?></span>
                                <strong style="font-size:0.94rem; color:#0f172a;"><?php echo htmlspecialchars($rel['title'] ?? ''); ?></strong>
                            </div>
                            <i class="fas fa-arrow-right" style="color:var(--vh-muted);"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <div class="vbd-back">
            <a href="blog.php" class="vh-btn vh-btn-dark">
                <i class="fas fa-th-large"></i> 記事一覧に戻る
            </a>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
