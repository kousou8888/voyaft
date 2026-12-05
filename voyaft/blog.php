<?php
// voyaft/blog.php - Insights / ノウハウ・記事一覧
require_once __DIR__ . '/includes/bootstrap.php';

$jsonFile = PORTFOLIO_DATA_DIR . '/blog.json';
$blogList = [];
$allCategories = [];

if (file_exists($jsonFile)) {
    $blogList = json_decode(file_get_contents($jsonFile), true) ?: [];

    // 日付順（新しい順）
    usort($blogList, function($a, $b) {
        return strtotime($b['date'] ?? '1970-01-01') - strtotime($a['date'] ?? '1970-01-01');
    });

    // 全カテゴリ収集
    foreach ($blogList as $blog) {
        if (!empty($blog['category'])) {
            foreach (explode(',', $blog['category']) as $c) {
                $trimmed = trim($c);
                if ($trimmed !== '') {
                    $allCategories[] = $trimmed;
                }
            }
        }
    }
    $allCategories = array_unique($allCategories);
    sort($allCategories);
}

// 検索 & カテゴリ絞り込み
$search_query    = isset($_GET['q']) ? trim($_GET['q']) : '';
$category_filter = isset($_GET['cat']) ? trim($_GET['cat']) : '';

if ($search_query !== '' || $category_filter !== '') {
    $blogList = array_filter($blogList, function($blog) use ($search_query, $category_filter) {
        if ($category_filter !== '') {
            if (empty($blog['category'])) return false;
            $cats = array_map('trim', explode(',', $blog['category']));
            if (!in_array($category_filter, $cats, true)) return false;
        }
        if ($search_query !== '') {
            $content_text = strip_tags($blog['content'] ?? '');
            if (
                stripos($blog['title'] ?? '', $search_query) === false &&
                stripos($content_text, $search_query) === false
            ) {
                return false;
            }
        }
        return true;
    });
}

$page_title = 'Insights';
require_once __DIR__ . '/includes/header.php';
?>

<style>
    .vb-hero {
        background: linear-gradient(135deg, #070b14 0%, #0f172a 60%, #1e293b 100%);
        color: #ffffff;
        padding: 88px 24px 68px;
        text-align: center;
    }
    .vb-eyebrow {
        display: inline-block;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #38bdf8;
        margin-bottom: 10px;
    }
    .vb-hero h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 12px;
        color: #ffffff;
    }
    .vb-hero p {
        color: #cbd5e1;
        font-size: 0.98rem;
        max-width: 600px;
        margin: 0 auto;
    }
    .vb-main {
        padding: 56px 0 96px;
        background: var(--vh-bg-light);
    }
    .vb-toolbar {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 40px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .vb-search-form {
        display: flex;
        gap: 10px;
        max-width: 480px;
        width: 100%;
    }
    .vb-search-form input[type="text"] {
        flex: 1;
        padding: 10px 16px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        font-size: 0.92rem;
        background: #f8fafc;
        color: #0f172a;
    }
    .vb-search-form input[type="text"]:focus {
        outline: none;
        border-color: var(--vh-primary);
        background: #ffffff;
    }
    .vb-search-btn {
        padding: 10px 20px;
        border-radius: 999px;
        border: none;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.18s ease;
    }
    .vb-search-btn:hover { background: var(--vh-primary); }
    .vb-cats {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .vb-cat-pill {
        padding: 6px 15px;
        border-radius: 999px;
        border: 1px solid var(--vh-border);
        background: #f8fafc;
        color: var(--vh-muted);
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .vb-cat-pill:hover {
        border-color: var(--vh-primary);
        color: var(--vh-primary);
    }
    .vb-cat-pill.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    .vb-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
    }
    .vb-card {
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
    .vb-card:hover {
        transform: translateY(-5px);
        border-color: rgba(79, 70, 229, 0.35);
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
    }
    .vb-thumb {
        aspect-ratio: 16 / 9;
        background: linear-gradient(135deg, #0f172a, #1e293b);
        overflow: hidden;
        position: relative;
    }
    .vb-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.45s ease;
    }
    .vb-card:hover .vb-thumb img { transform: scale(1.04); }
    .vb-thumb-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.25);
        font-size: 2.2rem;
    }
    .vb-body {
        padding: 22px 24px 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .vb-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }
    .vb-date {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--vh-muted);
    }
    .vb-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 999px;
        background: rgba(79, 70, 229, 0.1);
        color: var(--vh-primary);
    }
    .vb-title {
        font-size: 1.08rem;
        font-weight: 700;
        line-height: 1.5;
        color: #0f172a;
        margin: 0 0 10px;
    }
    .vb-excerpt {
        font-size: 0.86rem;
        color: var(--vh-muted);
        line-height: 1.7;
        margin: 0 0 18px;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .vb-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--vh-primary);
    }
    .vb-empty {
        text-align: center;
        padding: 64px 24px;
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 18px;
        color: var(--vh-muted);
    }
    @media (max-width: 992px) {
        .vb-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .vb-grid { grid-template-columns: 1fr; }
    }
</style>

<section class="vb-hero">
    <div class="container">
        <span class="vb-eyebrow">Insights &amp; Articles</span>
        <h2>ノウハウ・記事発信</h2>
        <p>Web設計・EC構築・セキュリティ・運用改善に関する実践的な知見を発信しています。</p>
    </div>
</section>

<main class="vb-main">
    <div class="container">
        <div class="vb-toolbar">
            <form action="blog.php" method="get" class="vb-search-form">
                <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="キーワードで記事を検索...">
                <?php if ($category_filter !== ''): ?>
                    <input type="hidden" name="cat" value="<?php echo htmlspecialchars($category_filter); ?>">
                <?php endif; ?>
                <button type="submit" class="vb-search-btn"><i class="fas fa-search"></i> 検索</button>
            </form>

            <?php if (!empty($allCategories)): ?>
                <div class="vb-cats">
                    <a href="blog.php" class="vb-cat-pill <?php echo $category_filter === '' ? 'active' : ''; ?>">すべて</a>
                    <?php foreach ($allCategories as $cat): ?>
                        <a href="blog.php?cat=<?php echo urlencode($cat); ?>" class="vb-cat-pill <?php echo $category_filter === $cat ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (empty($blogList)): ?>
            <div class="vb-empty">
                <p style="margin-bottom: 18px;">条件に一致する記事が見つかりませんでした。</p>
                <a href="blog.php" class="vh-btn vh-btn-dark">すべての記事を表示</a>
            </div>
        <?php else: ?>
            <div class="vb-grid">
                <?php foreach ($blogList as $blog): ?>
                    <?php
                    $thumb = !empty($blog['thumbnail']) ? str_replace('../assets/', 'assets/', $blog['thumbnail']) : '';
                    $cats  = array_filter(array_map('trim', explode(',', $blog['category'] ?? '')));
                    $excerpt = trim(preg_replace('/\s+/', ' ', strip_tags($blog['content'] ?? '')));
                    if (mb_strlen($excerpt, 'UTF-8') > 110) {
                        $excerpt = mb_substr($excerpt, 0, 110, 'UTF-8') . '...';
                    }
                    ?>
                    <a href="blog_detail.php?id=<?php echo urlencode($blog['id'] ?? ''); ?>" class="vb-card">
                        <div class="vb-thumb">
                            <?php if ($thumb !== ''): ?>
                                <img src="<?php echo htmlspecialchars($thumb); ?>" alt="<?php echo htmlspecialchars($blog['title'] ?? ''); ?>" loading="lazy">
                            <?php else: ?>
                                <div class="vb-thumb-placeholder"><i class="fas fa-pen-nib"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="vb-body">
                            <div class="vb-meta">
                                <time class="vb-date"><?php echo htmlspecialchars($blog['date'] ?? ''); ?></time>
                                <?php foreach (array_slice($cats, 0, 2) as $c): ?>
                                    <span class="vb-badge"><?php echo htmlspecialchars($c); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <h3 class="vb-title"><?php echo htmlspecialchars($blog['title'] ?? ''); ?></h3>
                            <p class="vb-excerpt"><?php echo htmlspecialchars($excerpt); ?></p>
                            <div class="vb-foot">
                                <span>記事を読む</span>
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
