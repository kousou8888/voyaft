<?php
// travel/blog.php
mb_internal_encoding("UTF-8");
$page_title = 'Journal';

// 1. データ読み込み
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$jsonFile = TRAVEL_DATA_DIR . '/blog.json';
$blogList = [];
$allCategories = [];

if (file_exists($jsonFile)) {
    $blogList = json_decode(file_get_contents($jsonFile), true);
    if (!$blogList) $blogList = [];

    // 日付順
    usort($blogList, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    // 全カテゴリ収集
    foreach ($blogList as $blog) {
        if (!empty($blog['category'])) {
            $cats = explode(',', $blog['category']);
            foreach ($cats as $c) {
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

// 2. 検索 & カテゴリ絞り込み処理
$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$category_filter = isset($_GET['cat']) ? $_GET['cat'] : '';

if ($search_query !== '' || $category_filter !== '') {
    $blogList = array_filter($blogList, function($blog) use ($search_query, $category_filter) {
        // カテゴリ判定
        if ($category_filter !== '') {
            $current_cats = isset($blog['category']) ? array_map('trim', explode(',', $blog['category'])) : [];
            if (!in_array($category_filter, $current_cats)) {
                return false;
            }
        }
        
        // キーワード検索判定
        if ($search_query !== '') {
            // ★修正: デコードせずそのまま使用
            $content_text = strip_tags($blog['content']);
            
            if (
                stripos($blog['title'], $search_query) === false &&
                stripos($content_text, $search_query) === false
            ) {
                return false;
            }
        }
        return true;
    });
}

include 'includes/header.php';
?>

<!-- <header class="journal-page-header">
    <div class="container">
        <h1>The Journal</h1>
        <p>Stories from the road less traveled.</p>
    </div>
</header> -->

<header class="hero-slider sub_pages">
    <div class="parallax-bg hero-item active">
            <img src="assets/images/about/journal_hero.jpg" alt="Hero Image">
    </div>
                            
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-title">
            <h1>The Journal</h1>
            <p class="hero-subtitle">Stories from the road less traveled.</p>
        </div>
    </div>
</header>

<section style="padding: 40px 5%; background: #f4f1ea; border-bottom: 1px solid #e0e0e0;">
    <div style="max-width: 1000px; margin: 0 auto;">
        
        <form action="blog.php" method="get" style="display:flex; gap:10px; margin-bottom: 20px;">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search keywords..." 
                   class="form-control" style="flex:1; border-color:#ccc;">
            <?php if ($category_filter): ?>
                <input type="hidden" name="cat" value="<?php echo htmlspecialchars($category_filter); ?>">
            <?php endif; ?>
            <button type="submit" class="btn-rust" style="padding: 10px 30px; border:none; cursor:pointer;">SEARCH</button>
        </form>

        <div class="category-list" style="display:flex; flex-wrap:wrap; gap:10px; justify-content:center;">
            <a href="blog.php" class="cat-pill <?php echo $category_filter === '' ? 'active' : ''; ?>">All</a>
            <?php foreach ($allCategories as $cat): ?>
                <a href="blog.php?cat=<?php echo urlencode($cat); ?>" class="cat-pill <?php echo $category_filter === $cat ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="journal-container">
    
    <?php if (empty($blogList)): ?>
        <div style="text-align:center; padding:50px; color:#888;">
            <p>No stories found.</p>
            <a href="blog.php" style="color:var(--accent-rust); text-decoration:underline;">View All Posts</a>
        </div>
    <?php else: ?>
        <div class="journal-grid">
            <?php foreach ($blogList as $blog): ?>
                <?php 
                    // サムネイル処理
                    $thumb = !empty($blog['thumbnail']) ? $blog['thumbnail'] : '';
                    
                    // ★修正: デコード処理(base64_decode/strrev)を削除
                    $rawContent = $blog['content'];

                    if (empty($thumb)) {
                        if (preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"].*>/i', $rawContent, $image)) {
                            $thumb = $image['src'];
                        }
                    }
                    
                    if (!empty($thumb)) {
                        $thumb = str_replace('../travel/', '', $thumb);
                        if (strpos($thumb, '../') === 0) $thumb = str_replace('../', '', $thumb);
                    } else {
                        $thumb = 'assets/images/default.jpg';
                    }

                    // 抜粋 (文字化け対策済み)
                    $plainContent = strip_tags($rawContent);
                    $excerpt = mb_substr($plainContent, 0, 80, 'UTF-8') . '...';
                    
                    // カテゴリ表示用
                    $cats = explode(',', $blog['category'] ?? '');
                    $mainCat = trim($cats[0]);
                ?>
                
                <a href="blog_detail.php?id=<?php echo $blog['id']; ?>" class="journal-card">
                    <div class="journal-thumb">
                        <img src="<?php echo htmlspecialchars($thumb); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>">
                    </div>
                    <div class="journal-info">
                        <div class="journal-meta">
                            <?php echo htmlspecialchars($blog['date']); ?> | <?php echo htmlspecialchars($mainCat); ?>
                        </div>
                        <h3 class="journal-title"><?php echo htmlspecialchars($blog['title']); ?></h3>
                        <p class="journal-excerpt"><?php echo $excerpt; ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<style>
.cat-pill {
    display: inline-block; padding: 6px 16px; border: 1px solid #ccc; color: #666;
    text-decoration: none; font-family: var(--font-head); font-size: 0.85rem;
    letter-spacing: 0.05em; transition: 0.3s; background: #fff;
}
.cat-pill:hover, .cat-pill.active {
    background: var(--accent-rust); color: #fff; border-color: var(--accent-rust);
}
</style>

<?php include 'includes/footer.php'; ?>