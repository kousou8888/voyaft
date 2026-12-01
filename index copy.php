<?php
// index.php

// 1. データ読み込み処理
// -----------------------------------------

// パス設定 (admin/data/portfolio/ へのパス)
// ※ adminフォルダと同じ階層に index.php がある想定です
$works_json = __DIR__ . '/admin/data/portfolio/works.json';
$blog_json  = __DIR__ . '/admin/data/portfolio/blog.json';

// Worksデータの取得と振り分け
$web_works = [];
$marketing_works = [];
$graphic_works = [];

if (file_exists($works_json)) {
    $works_data = json_decode(file_get_contents($works_json), true) ?? [];
    
    // 新しい順に並び替え（必要であれば）
    // $works_data = array_reverse($works_data); 

    foreach ($works_data as $work) {
        // カテゴリ判定（大文字小文字区別なし）
        $cat = strtolower($work['category'] ?? '');
        
        // "web" という文字が含まれていれば Webカテゴリへ
        if (strpos($cat, 'web') !== false || strpos($cat, 'site') !== false) {
            $web_works[] = $work;
        } 
        // "marketing", "ad", "lp" が含まれていれば Marketingカテゴリへ
        elseif (strpos($cat, 'marketing') !== false || strpos($cat, 'ad') !== false || strpos($cat, 'lp') !== false) {
            $marketing_works[] = $work;
        } 
        // その他は Graphic/Others へ
        else {
            $graphic_works[] = $work;
        }
    }
}

// Blogデータの取得
$blog_posts = [];
if (file_exists($blog_json)) {
    $blog_data = json_decode(file_get_contents($blog_json), true) ?? [];
    
    // 日付順にソート (新しい順)
    usort($blog_data, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    // 最新5件を取得
    $blog_posts = array_slice($blog_data, 0, 5);
}

// ヘッダー読み込み
$page_title = 'Home';
require_once 'includes/header.php'; // パスは適宜調整 (includes/header.phpなら修正)
?>

    <section class="hero">
        <div class="hero-content js-fade">
            <h2>Design with Logic,<br>Create with Passion.</h2>
            <p>WEB Designer / Marketer</p>
        </div>
    </section>

    <section id="about" class="section">
        <div class="container">
            <h3 class="section-title js-fade">About Me</h3>
            <div class="about-grid">
                <div class="about-text js-fade">
                    <p>工学部出身の論理的思考と、旅で培った感性をWeb制作に活かしています。<br>
                    「整理整頓された美しさ」と「ユーザーの心に残る体験」を大切にしています。</p>
                    <ul class="tags">
                        <li>#Engineering</li>
                        <li>#Traveler</li>
                        <li>#Marketing</li>
                    </ul>
                </div>
                <div class="about-img js-fade">
                    <img src="https://images.unsplash.com/photo-1528181304800-259b08848526?q=80&w=1000&auto=format&fit=crop" alt="Travel Image">
                </div>
            </div>
        </div>
    </section>

    <section id="works" class="section dark-bg">
        <div class="container">
            <h3 class="section-title js-fade">Works</h3>
            <p class="center-text js-fade" style="margin-bottom: 40px; color:#ddd;">Select Category</p>
            
            <div class="works-categories js-fade">
                <div class="category-card active" data-target="web">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=600&auto=format&fit=crop" alt="Web Creative">
                    <div class="cat-overlay">
                        <h4>Web Creative</h4>
                        <p>Design / Coding</p>
                    </div>
                </div>
                <div class="category-card" data-target="marketing">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=600&auto=format&fit=crop" alt="Marketing">
                    <div class="cat-overlay">
                        <h4>Marketing</h4>
                        <p>Analytics / Strategy</p>
                    </div>
                </div>
                <div class="category-card" data-target="graphic">
                    <img src="https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=600&auto=format&fit=crop" alt="Graphic">
                    <div class="cat-overlay">
                        <h4>Graphic / Photo</h4>
                        <p>Logo / Photography</p>
                    </div>
                </div>
            </div>

            <div class="works-display-area js-fade">
                
                <?php 
                // カルーセル生成関数（重複コードを避けるため）
                function renderSwiper($id, $works, $isHidden = false) {
                    $class = $isHidden ? 'hidden-swiper' : '';
                    echo '<div class="swiper mySwiper ' . $class . '" id="' . $id . '">';
                    echo '<div class="swiper-wrapper">';
                    
                    if (empty($works)) {
                        echo '<div class="swiper-slide"><div class="slide-content"><p>No works yet.</p></div></div>';
                    } else {
                        foreach ($works as $item) {
                            $img = !empty($item['image']) ? $item['image'] : 'https://placehold.co/600x400/333/fff?text=No+Image';
                            $work_id = isset($item['id']) ? $item['id'] : '#';
                            
                            echo '<div class="swiper-slide">';
                            // ★変更点: リンクで囲む
                            echo '<a href="work_detail?id=' . htmlspecialchars($work_id) . '" class="work-link">';
                            
                            echo '<div class="img-wrapper">'; // 画像拡大エフェクト用のラッパー
                            echo '<img src="' . htmlspecialchars($img) . '" alt="' . htmlspecialchars($item['title']) . '">';
                            echo '</div>';
                            
                            echo '<div class="slide-content">';
                            echo '<h4>' . htmlspecialchars($item['title']) . '</h4>';
                            echo '<p>' . htmlspecialchars($item['category']) . '</p>';
                            echo '</div>';
                            
                            echo '</a>'; // リンク終了
                            echo '</div>'; // slide終了
                        }
                    }
                    echo '</div>'; // end wrapper
                    echo '<div class="swiper-pagination"></div>';
                    echo '<div class="swiper-button-prev"></div>';
                    echo '<div class="swiper-button-next"></div>';
                    echo '</div>'; // end swiper
                }
                
                // 3つのカルーセルを出力
                renderSwiper('web-swiper', $web_works, false);       // 最初は表示
                renderSwiper('marketing-swiper', $marketing_works, true); // 隠す
                renderSwiper('graphic-swiper', $graphic_works, true);     // 隠す
                ?>

            </div>
        </div>
    </section>

    <section id="blog" class="section">
        <div class="container">
            <h3 class="section-title js-fade">Blog</h3>
            <div class="blog-list js-fade">
                <?php if (empty($blog_posts)): ?>
                    <p>記事はまだありません。</p>
                <?php else: ?>
                    <?php foreach ($blog_posts as $post): ?>
                        <a href="blog_detail?id=<?php echo htmlspecialchars($post['id']); ?>">
                            <article class="blog-item">
                                <span class="date"><?php echo htmlspecialchars($post['date']); ?></span>
                                <p class="title">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </p>
                            </article>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <div style="text-align:right; margin-top:20px;">
                    <a href="blog.php" style="font-size:0.9rem; font-weight:bold;">View All ></a>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section dark-bg">
        <div class="container js-fade">
            <h3 class="section-title">Contact</h3>
            <p class="center-text">お仕事のご依頼やご相談はこちらからお願いします。</p>
            <div class="contact-wrapper" style="text-align:center;">
                <a href="contact.php" class="btn-primary">お問い合わせフォームへ</a>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; // パス調整 ?>