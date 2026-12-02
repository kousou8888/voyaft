<?php
// index.php

// --- 1. データ読み込み処理 ---
require_once dirname(__DIR__) . '/config/paths.php';
$works_json = PORTFOLIO_DATA_DIR . '/works.json';
$blog_json  = PORTFOLIO_DATA_DIR . '/blog.json';

// Worksデータの取得と振り分け（AI導入事例などを優先的に配置する想定）
$works_chat = []; // AIチャット導入の実績
$works_mail = []; // HTMLメールの実績
$works_lp   = []; // LP制作＋DXの実績

if (file_exists($works_json)) {
    $works_data = json_decode(file_get_contents($works_json), true) ?? [];
    
    foreach ($works_data as $work) {
        // TOPページ非表示設定の場合はスキップ（互換性のため未定義は表示）
        if (isset($work['show_on_top']) && $work['show_on_top'] === false) {
            continue;
        }

        $cat = strtolower($work['category'] ?? '');
        
        // JSONのカテゴリ名に応じて振り分け（※後述のJSON修正が必要です）
        if (strpos($cat, 'chat') !== false || strpos($cat, 'ai') !== false) {
            $works_chat[] = $work;
        } elseif (strpos($cat, 'mail') !== false || strpos($cat, 'crm') !== false) {
            $works_mail[] = $work;
        } else {
            // 上記以外、または「lp」「dx」が含まれるものをここに
            $works_lp[] = $work;
        }
    }
}

// Blogデータの取得
$blog_posts = [];
if (file_exists($blog_json)) {
    $blog_data = json_decode(file_get_contents($blog_json), true) ?? [];
    usort($blog_data, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    $blog_posts = array_slice($blog_data, 0, 5);
}

// ヘッダー読み込み
$page_title = 'ホーム';
require_once 'includes/header.php';
?>
    <style>
        html {scroll-behavior: smooth;}
    </style>



    <?php
    $hero_file = PORTFOLIO_DATA_DIR . '/hero.json';
    $hero_data = file_exists($hero_file) ? json_decode(file_get_contents($hero_file), true) : ['type' => 'image', 'media' => ['assets/images/bright_horizon.jpg']];
    $hero_type = $hero_data['type'] ?? 'image';
    $hero_media = $hero_data['media'] ?? ['assets/images/bright_horizon.jpg'];
    ?>
    <section id="hero" class="hero-light">
        <!-- Dynamic Background -->
        <?php if ($hero_type === 'video' && !empty($hero_media[0])): ?>
            <video class="hero-light-bg-video" src="<?php echo htmlspecialchars($hero_media[0]); ?>" autoplay loop muted playsinline></video>
        <?php elseif ($hero_type === 'slideshow' && !empty($hero_media)): ?>
            <div class="swiper heroSwiper hero-light-bg-slideshow">
                <div class="swiper-wrapper">
                    <?php foreach ($hero_media as $img): ?>
                        <div class="swiper-slide">
                            <div class="swiper-slide-bg" style="background-image: url('<?php echo htmlspecialchars($img); ?>');"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="hero-light-bg" style="background-image: url('<?php echo htmlspecialchars($hero_media[0] ?? 'assets/images/bright_horizon.jpg'); ?>');"></div>
        <?php endif; ?>
        
        <div class="hero-light-overlay"></div>

        <div class="container hero-light-content">
            <div class="hero-light-text bp-anim-item">
                <span class="hl-pre">WEB ENGINEERING & DIRECTION</span>
                <h2 class="hl-main">
                    Blueprint<br>
                    for Voyage.
                </h2>
                <p class="hl-desc">
                    ビジネスという終わりのない旅路に、極めて緻密な設計図を。<br>
                    洗練された技術と視点で、あなたの航海を導きます。
                </p>
            </div>
        </div>

        <div class="hl-scroll bp-anim-item">
            <span>SCROLL</span>
            <div class="hl-scroll-line"></div>
        </div>
    </section>

    <!-- Swiper JS & GSAP Scripts -->
    <!-- Swiper JS & GSAP Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assets/js/top.js?ver=<?= time() ?>"></script>

    <section id="packages" class="section dark-bg">
        <div class="container">
            <h3 class="section-title js-fade">Solutions / ご提供パッケージ</h3>
            <p class="center-text js-fade section-desc">クリックすると、下部にそれぞれの導入事例とサンプルが表示されます。</p>
            
            <div class="works-categories js-fade">
                <div class="category-card active" data-target="chat">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=600&auto=format&fit=crop" alt="AIチャット導入">
                    <div class="cat-overlay">
                        <h4>【24時間営業】<br>AI接客チャット導入</h4>
                        <p>事例・サンプルを見る ↓</p>
                    </div>
                </div>
                
                <div class="category-card" data-target="mail">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=600&auto=format&fit=crop" alt="HTMLメール運用">
                    <div class="cat-overlay">
                        <h4>【リピーター創出】<br>HTMLメール運用</h4>
                        <p>事例・サンプルを見る ↓</p>
                    </div>
                </div>
                
                <div class="category-card" data-target="lp">
                    <img src="https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=600&auto=format&fit=crop" alt="LP制作と自動化">
                    <div class="cat-overlay">
                        <h4>【DXの第一歩】<br>商品LP制作 ＋ 自動化</h4>
                        <p>事例・サンプルを見る ↓</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="works" class="section">
        <div class="container">
            <h3 class="section-title js-fade">Case Studies & Samples / 事例とデモ</h3>
            
            <div class="works-display-area js-fade">
                <?php 
                function renderSwiper($id, $works, $isHidden = false) {
                    $class = $isHidden ? 'hidden-swiper' : '';
                    echo '<div class="swiper mySwiper ' . $class . '" id="' . $id . '">';
                    echo '<div class="swiper-wrapper">';
                    
                    if (empty($works)) {
                        // 実績がない場合は「準備中」ではなく「デモ」への誘導などにすると前向きです
                        echo '<div class="swiper-slide"><div class="slide-content empty-demo">';
                        echo '<h4>現在、デモ環境を準備中です。</h4><p>詳細な仕様についてはお問い合わせください。</p>';
                        echo '</div></div>';
                    } else {
                        foreach ($works as $item) {
                            $img = !empty($item['image']) ? $item['image'] : 'https://placehold.co/600x400/333/fff?text=No+Image';
                            $work_id = isset($item['id']) ? $item['id'] : '#';
                            
                            echo '<div class="swiper-slide">';
                            echo '<a href="work_detail?id=' . htmlspecialchars($work_id) . '" class="work-link">';
                            echo '<div class="img-wrapper">';
                            echo '<img src="' . htmlspecialchars($img) . '" alt="' . htmlspecialchars($item['title']) . '">';
                            echo '</div>';
                            echo '<div class="slide-content">';
                            echo '<h4>' . htmlspecialchars($item['title']) . '</h4>';
                            echo '<p class="result-text">' . htmlspecialchars($item['category']) . '</p>'; 
                            echo '</div>';
                            echo '</a>';
                            echo '</div>';
                        }
                    }
                    echo '</div>';
                    echo '<div class="swiper-pagination"></div>';
                    echo '<div class="swiper-button-prev"></div>';
                    echo '<div class="swiper-button-next"></div>';
                    echo '</div>';
                }
                
                // 3つのカルーセルを出力（最初だけ表示、残りは隠す）
                // ★ ID名は `data-target` の値 + `-swiper` に合わせる
                renderSwiper('chat-swiper', $works_chat, false);
                renderSwiper('mail-swiper', $works_mail, true);
                renderSwiper('lp-swiper', $works_lp, true);
                ?>
                
                <div style="text-align:center; margin-top: 50px;">
                    <a href="works.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem; letter-spacing: 0.1em; background-color: #111; color: #fff; border: none; border-radius: 4px; text-decoration: none; display: inline-block; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        View All Works <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section dark-bg">
        <div class="container">
            <h3 class="section-title js-fade">Concept / 理念</h3>
            <div class="about-grid">
                <div class="about-text js-fade">
                    <h4 class="concept-subtitle">未知の世界を旅するように、<br>緻密な海図を描く。</h4>
                    <p>
                        新しいビジネスやプロジェクトは、まるで未知の海へ出航する「Voyage（旅）」のようです。私自身も旅を愛し、新しい景色に出会う高揚感を大切にしています。<br><br>
                        しかし、その航海を成功させるには、精巧なコンパスと「Draft（設計図）」が不可欠です。「VOYAFT」は、旅のワクワク感と、ミリ単位で組み上げるWeb制作の「Craft（技術）」を掛け合わせて生まれました。<br>
                        BtoBビジネスにおける信頼と成果を、確かな設計力でナビゲートします。
                    </p>
                    <ul class="tags concept-tags">
                        <li>#Webサイト設計</li>
                        <li>#HTMLメール構築</li>
                        <li>#システムデザイン</li>
                    </ul>
                </div>
                <div class="about-img concept-img-wrapper js-fade">
                    <div class="concept-deco-tl"></div>
                    <div class="concept-deco-br"></div>
                    <img src="assets/images/base/voyaft_concept.jpg" alt="Voyaft Concept" class="concept-img-filter">
                </div>
            </div>
        </div>
    </section>

    <section id="blog" class="section">
        <div class="container">
            <h3 class="section-title js-fade">Insights / ノウハウ発信</h3>
            <div class="blog-list js-fade">
                <?php if (empty($blog_posts)): ?>
                    <p>記事はまだありません。</p>
                <?php else: ?>
                    <?php foreach ($blog_posts as $post): ?>
                        <a href="blog_detail?id=<?php echo htmlspecialchars($post['id']); ?>">
                            <article class="blog-item">
                                <span class="date"><?php echo htmlspecialchars($post['date']); ?></span>
                                <p class="title"><?php echo htmlspecialchars($post['title']); ?></p>
                            </article>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <div class="blog-view-all">
                    <a href="blog.php">View All &gt;</a>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section dark-bg">
        <div class="container js-fade">
            <h3 class="section-title">無料相談・お問い合わせ</h3>
            <p class="center-text">「こんな業務は自動化できる？」「今のサイトをどう改善すればいい？」など、お気軽にご相談ください。</p>
            <div class="contact-wrapper center-wrapper">
                <a href="contact.php" class="btn-primary">無料相談に申し込む</a>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>