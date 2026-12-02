<?php
// blog_detail.php

// 共通ヘッダー（パスは環境に合わせて調整してください）
include 'includes/header.php';

// ==========================================
// 1. データ読み込み・ロジック処理 (変更なし)
// ==========================================
require_once dirname(__DIR__) . '/config/paths.php';
$jsonFile = PORTFOLIO_DATA_DIR . '/blog.json';
$articles = [];
if (file_exists($jsonFile)) {
    $articles = json_decode(file_get_contents($jsonFile), true);
}

// 日付順（新しい順）にソート
usort($articles, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});

// ID取得・検索
$id = isset($_GET['id']) ? $_GET['id'] : null;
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

// 記事がない場合はトップへ
if (!$post) {
    echo "<script>location.href='index.php';</script>";
    exit;
}

// 前後の記事を取得
$prevPost = null; // 古い記事 (index + 1)
$nextPost = null; // 新しい記事 (index - 1)

if ($currentIndex !== -1) {
    if (isset($articles[$currentIndex + 1])) {
        $prevPost = $articles[$currentIndex + 1];
    }
    if (isset($articles[$currentIndex - 1])) {
        $nextPost = $articles[$currentIndex - 1];
    }
}

// 関連記事（レコメンド）抽出ロジック
$relatedPosts = [];
if ($articles) {
    $scores = [];
    $currentCats = [];
    if (!empty($post['category'])) {
        $currentCats = array_map('trim', explode(',', $post['category']));
    }

    foreach ($articles as $art) {
        if ($art['id'] === $post['id']) continue;
        $score = 0;
        $targetCats = [];
        if (!empty($art['category'])) {
            $targetCats = array_map('trim', explode(',', $art['category']));
        }
        $commonCats = array_intersect($currentCats, $targetCats);
        $score += count($commonCats) * 20;

        $percent = 0;
        similar_text($post['title'], $art['title'], $percent);
        $score += $percent;

        $contentSim = 0;
        $desc1 = mb_substr(strip_tags($post['content']), 0, 200);
        $desc2 = mb_substr(strip_tags($art['content']), 0, 200);
        similar_text($desc1, $desc2, $contentSim);
        $score += ($contentSim * 0.5);

        if ($score > 0) {
            $scores[] = ['data' => $art, 'score' => $score];
        }
    }

    usort($scores, function($a, $b) { return $b['score'] <=> $a['score']; });
    $top3 = array_slice($scores, 0, 3);
    foreach ($top3 as $item) { $relatedPosts[] = $item['data']; }
    
    // 3件未満の場合の埋め合わせ
    if (count($relatedPosts) < 3) {
        foreach ($articles as $art) {
            if (count($relatedPosts) >= 3) break;
            if ($art['id'] === $post['id']) continue;
            
            $alreadyAdded = false;
            foreach ($relatedPosts as $r) {
                if ($r['id'] === $art['id']) { $alreadyAdded = true; break; }
            }
            if (!$alreadyAdded) { $relatedPosts[] = $art; }
        }
    }
}
?>

<style>
/* --- 高機能ブログ用スタイル (Travel Blog互換) --- */
.post-content .row { display: flex; flex-wrap: wrap; margin: 0 -10px 30px; }
.post-content .col-md-6, .post-content .col-6 { flex: 0 0 50%; max-width: 50%; padding: 0 10px; box-sizing: border-box; }
.post-content .col-4 { flex: 0 0 33.3333%; max-width: 33.3333%; padding: 0 10px; box-sizing: border-box; }
.post-content .col-3 { flex: 0 0 25%; max-width: 25%; padding: 0 10px; box-sizing: border-box; }

.post-content img { max-width: 100%; height: auto; border-radius: 4px; display: block; }

/* Swiper (記事内) */
.post-content .swiper { width: 100%; margin: 30px 0; border-radius: 4px; overflow: hidden; background: #eee; }
.post-content .swiper-slide { height: auto; display: flex; justify-content: center; align-items: center; }
.post-content .swiper-slide img { width: 100%; height: 100%; object-fit: cover; }

/* Info Box */
.info-box { background: #f0f8ff; border: 1px solid #b6d4fe; border-left: 5px solid #0d6efd; padding: 20px; margin: 30px 0; border-radius: 4px; color: #084298; }
.info-box h4 { margin-top: 0; font-weight: bold; font-size: 1.1rem; }

/* スマホ対応 */
@media (max-width: 768px) {
    .post-content .col-md-6, .post-content .col-6 { flex: 0 0 100%; max-width: 100%; margin-bottom: 20px; }
    .post-content .col-4 { flex: 0 0 50%; max-width: 50%; } /* スマホでは2列に */
    .post-content .col-3 { flex: 0 0 50%; max-width: 50%; }
}
</style>

<div class="blog-hero js-fade">
    <div class="container">
        <div class="blog-meta">
            <span class="blog-date"><?php echo htmlspecialchars($post['date']); ?></span>
            <span class="blog-cat"><?php echo htmlspecialchars($post['category'] ?? 'General'); ?></span>
        </div>
        <h1 class="blog-title">
            <?php echo htmlspecialchars($post['title']); ?>
        </h1>
    </div>
</div>

<article class="section container blog-container">
    <div class="post-content js-fade">
        <?php 
            $content = $post['content'];
            // 相対パスの調整などがあればここで行う
            $content = str_replace('../assets/', 'assets/', $content);
            echo $content;
        ?>
    </div>

    <div class="blog-footer-actions">
        <a href="index.php#blog" class="btn-back">
            <i class="fas fa-th-large"></i> 一覧に戻る
        </a>
    </div>
</article>

<section class="post-navigation dark-bg">
    <div class="container nav-grid">
        <div class="nav-item prev">
            <?php if($prevPost): ?>
                <a href="blog_detail.php?id=<?php echo $prevPost['id']; ?>">
                    <span class="nav-label"><i class="fas fa-arrow-left"></i> Previous</span>
                    <h4 class="nav-title"><?php echo htmlspecialchars($prevPost['title']); ?></h4>
                </a>
            <?php else: ?>
                <div class="empty-nav">Oldest Post</div>
            <?php endif; ?>
        </div>
        
        <div class="nav-item next">
            <?php if($nextPost): ?>
                <a href="blog_detail.php?id=<?php echo $nextPost['id']; ?>">
                    <span class="nav-label">Next <i class="fas fa-arrow-right"></i></span>
                    <h4 class="nav-title"><?php echo htmlspecialchars($nextPost['title']); ?></h4>
                </a>
            <?php else: ?>
                <div class="empty-nav">Newest Post</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if(!empty($relatedPosts)): ?>
<section class="section container">
    <h3 class="section-title">Related Posts</h3>
    <div class="blog-list">
        <?php foreach ($relatedPosts as $rel): ?>
            <a href="blog_detail.php?id=<?php echo htmlspecialchars($rel['id']); ?>" class="js-fade">
                <article class="blog-item">
                    <span class="date"><?php echo htmlspecialchars($rel['date']); ?></span>
                    <p class="title">
                        <?php echo htmlspecialchars($rel['title']); ?>
                    </p>
                </article>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>


<script>
// Logic & Nature コンセプトに合わせたパララックス制御
// style.css で .parallax-scroll-low などを定義している前提で動作します
document.addEventListener('scroll', function() {
    const scrollY = window.pageYOffset;
    const windowHeight = window.innerHeight;

    const lowElements = document.querySelectorAll('.parallax-scroll-low');
    const highElements = document.querySelectorAll('.parallax-scroll-high');
    const textElements = document.querySelectorAll('.parallax-text');

    function isInViewport(el) {
        const rect = el.getBoundingClientRect();
        // 画面内、あるいは少し上下に入っているか
        return (rect.top < windowHeight && rect.bottom >= 0);
    }

    // 動きの係数を調整し、より自然に
    lowElements.forEach(el => {
        if (isInViewport(el)) {
            // 中心からの距離ではなく単純なスクロール量で制御する場合
            const offset = (scrollY - el.offsetTop) * 0.1; 
            el.style.transform = `translateY(${offset}px)`;
        }
    });

    highElements.forEach(el => {
        if (isInViewport(el)) {
            const offset = (scrollY - el.offsetTop) * 0.2;
            el.style.transform = `translateY(${offset}px)`;
        }
    });

    textElements.forEach(el => {
        if (isInViewport(el)) {
            // テキストは逆に動くなど、少し浮遊感を出す
            const offset = (scrollY - el.offsetTop) * -0.05;
            el.style.transform = `translateY(${offset}px)`;
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>