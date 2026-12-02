<?php
// blog.php

// 共通ヘッダー読み込み
include 'includes/header.php';

// ==========================================
// 1. データ読み込み & ロジック
// ==========================================
require_once dirname(__DIR__) . '/config/paths.php';
$jsonFile = PORTFOLIO_DATA_DIR . '/blog.json';
$blogList = [];
$allCategories = [];

if (file_exists($jsonFile)) {
    $blogList = json_decode(file_get_contents($jsonFile), true);
    if (!$blogList) $blogList = [];

    // 日付順（新しい順）に並び替え
    usort($blogList, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    // 全カテゴリをカンマ区切りで分解して収集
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

// ==========================================
// 2. 検索 & カテゴリ絞り込み処理
// ==========================================
$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$category_filter = isset($_GET['cat']) ? $_GET['cat'] : '';

if ($search_query !== '' || $category_filter !== '') {
    $blogList = array_filter($blogList, function($blog) use ($search_query, $category_filter) {
        // カテゴリ判定
        if ($category_filter !== '') {
            if (empty($blog['category'])) return false;
            // カンマ区切りに対応して検索
            $cats = array_map('trim', explode(',', $blog['category']));
            if (!in_array($category_filter, $cats)) {
                return false;
            }
        }
        
        // キーワード検索判定 (タイトル or 本文)
        if ($search_query !== '') {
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
?>

<section class="blog-hero">
    <div class="container js-fade">
        <h2 class="hero-title">Blog & News</h2>
        <p class="hero-subtitle">Design, Engineering, and Thoughts.</p>
    </div>
</section>

<section class="blog-filter-section">
    <div class="container narrow">
        <div class="filter-wrapper">
            
            <form action="blog.php" method="get" class="search-form">
                <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search keywords...">
                <?php if ($category_filter): ?>
                    <input type="hidden" name="cat" value="<?php echo htmlspecialchars($category_filter); ?>">
                <?php endif; ?>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>

            <div class="category-list">
                <a href="blog.php" class="cat-tag <?php echo $category_filter === '' ? 'active' : ''; ?>">All</a>
                <?php foreach ($allCategories as $cat): ?>
                    <a href="blog.php?cat=<?php echo urlencode($cat); ?>" class="cat-tag <?php echo $category_filter === $cat ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="blog-archive-section">
    <div class="container narrow">
        
        <?php if (empty($blogList)): ?>
            <div class="no-result js-fade">
                <p>記事が見つかりませんでした。</p>
                <a href="blog.php" class="btn-back">全記事を表示</a>
            </div>
        <?php else: ?>
            <div class="archive-list">
                <?php foreach ($blogList as $index => $blog): ?>
                    <article class="archive-item js-fade" style="transition-delay: <?php echo $index * 0.1; ?>s;">
                        <a href="blog_detail.php?id=<?php echo $blog['id']; ?>" class="archive-link">
                            
                            <div class="archive-header">
                                <time class="archive-date"><?php echo htmlspecialchars($blog['date']); ?></time>
                                <div class="badges">
                                    <?php if (!empty($blog['is_recommend'])): ?>
                                        <span class="badge rec-badge"><i class="fas fa-star"></i> Recommended</span>
                                    <?php endif; ?>
                                    
                                    <?php 
                                    if (!empty($blog['category'])):
                                        $cats = explode(',', $blog['category']);
                                        foreach ($cats as $cat):
                                            $cat = trim($cat);
                                            if($cat === '') continue;
                                    ?>
                                        <span class="badge cat-badge"><?php echo htmlspecialchars($cat); ?></span>
                                    <?php 
                                        endforeach;
                                    endif; 
                                    ?>
                                </div>
                            </div>

                            <h3 class="archive-title"><?php echo htmlspecialchars($blog['title']); ?></h3>
                            
                            <div class="archive-arrow">
                                <span class="text">Read More</span>
                                <span class="icon">→</span>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* --- 変数定義 (style.cssと連動) --- */
:root {
    --primary-color: #0F2C25;
    --accent-color: #C5A059;
    --text-color: #333;
    --bg-color: #F9F9F9;
    --white: #ffffff;
}

/* --- Hero Area --- */
.blog-hero {
    background-color: var(--primary-color);
    color: var(--white);
    padding: 120px 0 80px;
    text-align: center;
    position: relative;
}
/* コンセプトであるゴールドのライン */
.blog-hero::after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background-color: var(--accent-color);
    margin: 20px auto 0;
}
.hero-title {
    font-family: 'Montserrat', sans-serif;
    font-size: 2.5rem;
    margin: 0;
    letter-spacing: 0.1em;
}
.hero-subtitle {
    margin-top: 10px;
    font-size: 0.9rem;
    opacity: 0.8;
}

/* --- Filter Section (Sticky) --- */
.blog-filter-section {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(255, 255, 255, 0.95); /* 半透明の白 */
    backdrop-filter: blur(10px);
    border-bottom: 1px solid #eee;
    padding: 20px 0;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.narrow { max-width: 800px; margin: 0 auto; }

.filter-wrapper {
    display: flex;
    flex-direction: column;
    gap: 15px;
    align-items: center;
}

/* 検索フォーム */
.search-form {
    display: flex;
    width: 100%;
    max-width: 500px;
    border-bottom: 1px solid #ddd;
    transition: 0.3s;
}
.search-form:focus-within {
    border-color: var(--primary-color);
}
.search-form input {
    flex: 1;
    border: none;
    padding: 10px;
    font-size: 1rem;
    background: transparent;
    outline: none;
}
.search-form button {
    background: transparent;
    border: none;
    color: var(--primary-color);
    cursor: pointer;
    font-size: 1.1rem;
}

/* カテゴリタグ */
.category-list {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
}
.cat-tag {
    display: inline-block;
    padding: 6px 16px;
    border: 1px solid var(--primary-color);
    border-radius: 20px;
    color: var(--primary-color);
    text-decoration: none;
    font-size: 0.85rem;
    transition: all 0.3s;
    font-family: 'Montserrat', sans-serif;
}
.cat-tag:hover, .cat-tag.active {
    background: var(--primary-color);
    color: var(--white);
}

/* --- Archive List --- */
.blog-archive-section {
    padding: 60px 0 100px;
    background-color: var(--bg-color);
    min-height: 60vh;
}

.archive-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.archive-item {
    background: var(--white);
    border-radius: 4px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
    overflow: hidden;
    /* 左側のアクセントライン (Logic) */
    border-left: 4px solid transparent; 
}

.archive-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    border-left-color: var(--accent-color); /* ホバーでゴールドに */
}

.archive-link {
    display: block;
    padding: 30px;
    text-decoration: none;
    color: var(--text-color);
}

.archive-header {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 10px;
}

.archive-date {
    font-family: 'Montserrat', sans-serif;
    color: #888;
    font-size: 0.9rem;
}

.badges { display: flex; gap: 8px; flex-wrap: wrap; }
.badge {
    padding: 3px 10px;
    font-size: 0.75rem;
    border-radius: 4px;
    font-weight: 600;
}
.rec-badge {
    background: var(--accent-color);
    color: var(--white);
}
.cat-badge {
    background: #eee;
    color: #666;
}

.archive-title {
    font-size: 1.4rem;
    margin: 0 0 20px;
    line-height: 1.5;
    transition: color 0.3s;
}
.archive-item:hover .archive-title {
    color: var(--primary-color);
}

.archive-arrow {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    color: var(--primary-color);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.archive-arrow .icon {
    transition: transform 0.3s;
}
.archive-item:hover .archive-arrow .icon {
    transform: translateX(5px);
}

/* アニメーション用クラス（JSで制御する場合は不要だが念のため定義） */
.js-fade {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.8s, transform 0.8s;
}
.js-fade.visible {
    opacity: 1;
    transform: translateY(0);
}

/* No Result */
.no-result { text-align: center; padding: 50px; color: #666; }

/* SP対応 */
@media (max-width: 768px) {
    .hero-title { font-size: 2rem; }
    .filter-wrapper { gap: 20px; }
    .archive-header { flex-direction: column; align-items: flex-start; gap: 5px; }
    .archive-title { font-size: 1.2rem; }
}
</style>

<?php include 'includes/footer.php'; ?>