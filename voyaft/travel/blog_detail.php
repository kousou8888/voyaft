<?php
// travel/blog_detail.php
mb_internal_encoding("UTF-8");

// 1. データ読み込み
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$jsonFile = TRAVEL_DATA_DIR . '/blog.json';
$articles = [];
if (file_exists($jsonFile)) {
    $articles = json_decode(file_get_contents($jsonFile), true);
}

// 日付順ソート
usort($articles, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});

// 2. 現在の記事特定
$id = $_GET['id'] ?? null;
$post = null;
$currentIndex = -1;

if ($articles && $id) {
    foreach ($articles as $index => $art) {
        if (isset($art['id']) && $art['id'] === $id) {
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

// 3. 前後の記事取得
$prevPost = $articles[$currentIndex + 1] ?? null;
$nextPost = $articles[$currentIndex - 1] ?? null;

// 4. 関連記事ロジック
$relatedPosts = [];
if ($articles) {
    $scores = [];
    $currentCats = array_map('trim', explode(',', $post['category'] ?? ''));

    foreach ($articles as $art) {
        if ($art['id'] === $post['id']) continue;

        $score = 0;
        $targetCats = array_map('trim', explode(',', $art['category'] ?? ''));
        $common = array_intersect($currentCats, $targetCats);
        $score += count($common) * 20;

        $percent = 0;
        similar_text($post['title'], $art['title'], $percent);
        $score += $percent;

        if ($score > 0) {
            $scores[] = ['data' => $art, 'score' => $score];
        }
    }
    usort($scores, fn($a, $b) => $b['score'] <=> $a['score']);
    
    $top3 = array_slice($scores, 0, 3);
    foreach ($top3 as $s) $relatedPosts[] = $s['data'];

    if (count($relatedPosts) < 3) {
        foreach ($articles as $art) {
            if (count($relatedPosts) >= 3) break;
            if ($art['id'] === $post['id']) continue;
            
            $ids = array_column($relatedPosts, 'id');
            if (!in_array($art['id'], $ids)) {
                $relatedPosts[] = $art;
            }
        }
    }
}

$page_title = $post['title'];
include 'includes/header.php';

// 本文のパス修正
$content = $post['content'];
// エディタで保存されたパスの補正
$content = str_replace('../travel/', '', $content);
$content = str_replace('../assets/', 'assets/', $content); //念のため

// ▼▼▼ サムネイル・ヒーロー画像の抽出ロジック ▼▼▼
$heroImage = '';
if (!empty($post['thumbnail'])) {
    $heroImage = $post['thumbnail'];
}
if (empty($heroImage)) {
    if (preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"].*>/i', $content, $matches)) {
        $heroImage = $matches['src'];
    }
}
if (!empty($heroImage)) {
    $heroImage = str_replace('../travel/', '', $heroImage);
    if (strpos($heroImage, '../') === 0) {
        $heroImage = preg_replace('/^\.\.\//', '', $heroImage);
    }
} else {
    $heroImage = 'assets/images/about/backg_img1.jpg'; // デフォルト
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<style>
/* --- 共通設定 --- */
h1, h2, h3, h4 { text-transform: none; line-height: 1.4; }

/* 記事全体のコンテナ設定 */
.container {
    max-width: 1200px; /* PCでは広めに */
    margin: 0 auto;
    padding-left: 20px;
    padding-right: 20px;
    box-sizing: border-box;
    width: 100%;       /* 幅を確定させる */
    overflow-x: hidden; /* ★重要：カルーセルなどがはみ出しても、コンテナで強制的にカットする */
}

/* --- 記事本文エリア --- */
.post-content {
    line-height: 1.8;
    font-family: var(--font-body);
    font-size: 1.05rem;
    color: #333;
    overflow-wrap: break-word;
    width: 100%;
    max-width: 100%; /* 親を超えない */
}

/* 1. 画像・動画の強制リサイズ */
.post-content img,
.post-content video,
.post-content iframe {
    width: 100%;
    max-width: 100% !important;
    height: auto;
    display: block;
    margin: 30px auto;
    border-radius: 4px;
    box-sizing: border-box;
}

/* グリッド内の画像はマージンなし */
.post-content .row img { margin: 0; }

/* 2. カルーセル (Swiper) のはみ出し防止 ★修正箇所 */
.swiper {
    width: 100% !important;
    max-width: 100% !important; /* 親要素（.post-content）の幅を超えない */
    overflow: hidden;           /* はみ出た部分は強制的に隠す */
    margin: 30px 0;
    border-radius: 4px;
    background-color: #eee;
}
.swiper-slide {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 500px;
    width: 100%;
    box-sizing: border-box; /* パディング等を含める */
}
.swiper-slide img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover;
    object-position: center;
    margin: 0;
}

/* 3. Info Box */
.info-box {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    background: #f0f8ff;
    border: 1px solid #b6d4fe;
    border-left: 5px solid #0d6efd;
    padding: 20px;
    margin: 30px 0;
    border-radius: 4px;
    color: #084298;
}
.info-box h4 { margin-top: 0; font-weight: bold; font-size: 1.1rem; }

/* 4. テーブル */
.post-content table {
    display: block;
    width: 100%;
    overflow-x: auto; /* 横スクロール許可 */
    -webkit-overflow-scrolling: touch;
    border-collapse: collapse;
    margin: 30px 0;
}
.post-content table th,
.post-content table td {
    border: 1px solid #ddd;
    padding: 12px 15px;
    vertical-align: top;
    white-space: nowrap;
}
.post-content table th { background-color: #f4f4f4; font-weight: bold; color: #333; }
.post-content table tr:nth-child(even) { background-color: #fafafa; }

/* 5. グリッドシステム */
.post-content .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -10px;
    margin-left: -10px;
    margin: 30px 0;
    width: auto;
}

/* カラム共通 */
.post-content .col-md-6, 
.post-content .col-6,  /* ★ここを追加 */
.post-content .col-4, 
.post-content .col-3 {
    position: relative;
    padding-right: 10px;
    padding-left: 10px;
    box-sizing: border-box;
}

/* 幅設定 (PC) */
.post-content .col-md-6,
.post-content .col-6 { /* ★ここを追加 (2列強制) */
    flex: 0 0 50%; 
    max-width: 50%; 
}

.post-content .col-4 { 
    flex: 0 0 33.3333%; 
    max-width: 33.3333%; 
}

/* 4枚設定（PCでは横4列） */
.post-content .col-3 {
    flex: 0 0 25%; 
    max-width: 25%;
}

/* --- スマホ・タブレット時の調整 --- */
@media (max-width: 768px) {
    /* 2列レイアウト -> 1列に */
    .post-content .col-md-6,
    .post-content .col-6 { 
        flex: 0 0 100%; 
        max-width: 100%; 
    }
    
    /* 3列ギャラリー -> 2列に */
    .post-content .col-4 { 
        flex: 0 0 50%; 
        max-width: 50%; 
    }
    
    /* 4枚設定 -> 2列に折り返す */
    .post-content .col-3 { 
        flex: 0 0 50%; 
        max-width: 50%; 
    }
    
    .swiper-slide { height: 250px; }
}

/* カラム共通 */
.post-content .col-md-6, 
.post-content .col-4, 
.post-content .col-3 {
    position: relative;
    padding-right: 10px;
    padding-left: 10px;
    box-sizing: border-box;
}
.post-content .col-md-6:first-child,
.post-content .col-6:first-child, 
.post-content .col-4:first-child, 
.post-content .col-3:first-child {
    padding-left: 0px;
}
.post-content .col-md-6:last-child,
.post-content .col-6:last-child,
.post-content .col-4:last-child, 
.post-content .col-3:last-child {
    padding-right: 0px;
}

/* 幅設定 (PC) */
.post-content .col-md-6 { flex: 0 0 50%; max-width: 50%; } /* 2列 */
.post-content .col-4    { flex: 0 0 33.3333%; max-width: 33.3333%; } /* 3列 */

/* PCでは 4枚画像（.col-3）を 25%（4列）で表示 */
.post-content .col-3 {
    flex: 0 0 25%; 
    max-width: 25%;
}

/* --- スマホ・タブレット時の調整 --- */
@media (max-width: 768px) {
    /* 2列レイアウト -> 1列に */
    .post-content .col-md-6 { flex: 0 0 100%; max-width: 100%; }
    
    /* 3列ギャラリー -> 2列に */
    .post-content .col-4 { flex: 0 0 50%; max-width: 50%; }
    
    /* 4枚設定(4列) -> スマホでは2列に折り返す */
    .post-content .col-3 { flex: 0 0 50%; max-width: 50%; }
    
    /* カルーセル高さ調整 */
    .swiper-slide { height: 250px; }
}

/* その他パーツ */
.post-content blockquote {
    border-left: 4px solid var(--accent-rust);
    padding-left: 20px; margin: 30px 0; font-style: italic; color: #666; background: #fafafa; padding: 20px;
}
.spacer { display: block; width: 100%; clear: both; }

/* ナビゲーション周り */
.post-nav-container { border-top: 1px solid #ddd; padding: 60px 0; margin-top: 80px; }
.post-nav-wrapper { max-width: 1000px; margin: 0 auto; display: flex; justify-content: space-between; gap: 30px; }
.post-nav-link { flex: 1; text-decoration: none; display: flex; flex-direction: column; transition: 0.3s; color: inherit; }
.post-nav-link:hover { opacity: 0.7; }
.post-nav-link.next { text-align: right; align-items: flex-end; }
.post-nav-link .label { font-family: var(--font-head); font-size: 0.85rem; color: #888; margin-bottom: 10px; letter-spacing: 0.1em; }
.post-nav-link .title { font-family: var(--font-head); font-size: 1.2rem; color: var(--accent-dark); font-weight: 600; line-height: 1.3; }
@media (max-width: 768px) { .post-nav-wrapper { flex-direction: column; gap: 40px; } .post-nav-link.next { text-align: left; align-items: flex-start; } }
</style>

<header class="hero-slider article_pages">
    <div class="parallax-bg hero-item active">
            <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-title">
            <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        </div>
    </div>
</header>

<article class="container" style="padding: 50px 3% 50px; max-width: 880px; margin: 0 auto;">
    <div style="color:var(--accent-rust); margin-bottom:15px; font-family:var(--font-head); letter-spacing:0.1em; text-transform:uppercase; text-align:center;">
        <?php echo htmlspecialchars($post['date']); ?>
        <span style="color:#ccc; margin:0 10px;">|</span>
        <?php echo htmlspecialchars($post['category'] ?? 'Travel'); ?>
    </div>

    <div class="post-content" style="line-height:1.8; font-family:var(--font-body); font-size:1.05rem; color:#333;">
        <?php echo $content; ?>
    </div>
</article>

<nav class="post-nav-container">
    <div class="post-nav-wrapper">
        <?php if ($prevPost): ?>
            <a href="blog_detail.php?id=<?php echo $prevPost['id']; ?>" class="post-nav-link prev">
                <span class="label"><i class="fas fa-long-arrow-alt-left"></i> OLDER STORY</span>
                <span class="title"><?php echo htmlspecialchars($prevPost['title']); ?></span>
            </a>
        <?php else: ?>
            <div class="post-nav-link"></div>
        <?php endif; ?>

        <?php if ($nextPost): ?>
            <a href="blog_detail.php?id=<?php echo $nextPost['id']; ?>" class="post-nav-link next">
                <span class="label">NEWER STORY <i class="fas fa-long-arrow-alt-right"></i></span>
                <span class="title"><?php echo htmlspecialchars($nextPost['title']); ?></span>
            </a>
        <?php else: ?>
            <div class="post-nav-link"></div>
        <?php endif; ?>
    </div>
</nav>

<?php if (!empty($relatedPosts)): ?>
<section style="background:#f4f1ea; padding: 80px 5%;">
    <div class="container" style="max-width:1200px; margin:0 auto;">
        <h3 style="text-align:center; margin-bottom:40px; color:var(--accent-dark);">You Might Also Like</h3>
        
        <div class="journal-grid">
            <?php foreach ($relatedPosts as $rel): ?>
                <?php 
                    $thumb = !empty($rel['thumbnail']) ? $rel['thumbnail'] : '';
                    if (empty($thumb)) {
                        $raw = $rel['content'];
                        if (preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"].*>/i', $raw, $img)) $thumb = $img['src'];
                    }
                    if (!empty($thumb)) {
                        $thumb = str_replace('../travel/', '', $thumb);
                        if (strpos($thumb, '../') === 0) $thumb = str_replace('../', '', $thumb);
                    } else {
                        $thumb = 'assets/images/default.jpg';
                    }
                ?>
                <a href="blog_detail.php?id=<?php echo $rel['id']; ?>" class="journal-card">
                    <div class="journal-thumb" style="height:200px;">
                        <img src="<?php echo htmlspecialchars($thumb); ?>" alt="img">
                    </div>
                    <div class="journal-info" style="text-align:center;">
                        <h4 class="journal-title" style="font-size:1.2rem;"><?php echo htmlspecialchars($rel['title']); ?></h4>
                        <div class="journal-meta" style="font-size:0.75rem;">
                            <?php echo htmlspecialchars($rel['date']); ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div style="text-align:center; margin-top:50px;">
        <a href="blog.php" class="btn-rust">BACK TO POSTS</a>
    </div>
</section>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 記事内に .mySwiper クラスがある場合のみ起動
        if (document.querySelector('.mySwiper')) {
            var swiper = new Swiper(".mySwiper", {
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                loop: true, // ループさせる
                autoplay: {
                    delay: 4000, // 4秒ごとに切り替え
                    disableOnInteraction: false,
                },
            });
        }
    });
</script>

<?php include 'includes/footer.php'; ?>