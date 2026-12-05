<?php
// travel/index.php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$heroData = json_decode(@file_get_contents(TRAVEL_DATA_DIR . '/hero.json') ?: '[]', true);
$galleryData = json_decode(@file_get_contents(TRAVEL_DATA_DIR . '/gallery.json') ?: '[]', true);
$blogData = json_decode(@file_get_contents(TRAVEL_DATA_DIR . '/blog.json') ?: '[]', true);

usort($blogData, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
$latestBlogs = array_slice($blogData, 0, 3); // デザイン的に3つが綺麗なので3つに変更

function fixImagePath($path) {
    if (empty($path)) return 'assets/images/default.jpg'; // 画像がない場合のダミー
    // 1. "../travel/" を削除
    $path = str_replace('../travel/', '', $path);
    // 2. まだ "../" が残っていたら削除 (例: "../assets/..." の場合)
    $path = str_replace('../', '', $path); 
    // 3. 先頭の "/" を削除 (例: "/assets/..." になっている場合)
    $path = ltrim($path, '/');
    // もし画像の実体が「メインドメイン(hirotaka.net)」のassetsフォルダにある場合は、
    // 以下のコメントアウトを外して有効にしてください。
    // $path = 'https://hirotaka.net/' . $path;
    return $path;
}

include 'includes/header.php';
?>

    <header class="hero-slider">
        <?php if(empty($heroData)): ?>
            <div class="hero-item active">
                <div style="width:100%; height:100%; background:#333;"></div>
            </div>
        <?php else: ?>
            <?php foreach ($heroData as $index => $item): ?>
                <?php 
                    // ★関数を使ってパス修正
                    $item['url'] = fixImagePath($item['url']);
                ?>
                <div class="hero-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <?php if ($item['type'] === 'video'): ?>
                        <video autoplay loop muted playsinline webkit-playsinline preload="auto">
                            <source src="<?php echo htmlspecialchars($item['url']); ?>" type="video/mp4">
                        </video>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($item['url']); ?>" alt="hero">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-title">
                <h1>WAYFAHIRO</h1>
                <p class="hero-subtitle">The Journey is the Destination.</p>
            </div>
        </div>
    </header>

    <section class="intro-section">
        <div class="section-head">
            <h2>Discover the Unseen</h2>
        </div>
        <p class="intro-text">
            日常を飛び出し、まだ見ぬ世界へ。<br>
            WAYFAHIROは、旅と自由、そして新しい発見を記録する場所です。<br>
            カメラを通して見た景色と、そこにある物語をお届けします。
        </p>
        <a href="about" class="btn-rust">READ MORE</a>
    </section>

    <section class="gallery-section">
        <div class="section-head">
            <h2>Adventures</h2>
            <p>Recent Moments</p>
        </div>
        <div class="masonry-grid">
            <?php 
            // データがある場合のみ処理
            if (!empty($galleryData)) {
                // 画像データをシャッフル
                shuffle($galleryData);

                // ループ処理開始
                foreach ($galleryData as $item): 
                    $item['image'] = fixImagePath($item['image']);
                    // サイズ決定ロジック
                    $rand = rand(1, 100);
                    $sizeClass = '';
                    
                    // 確率調整（PC用）
                    if ($rand > 90) {
                        $sizeClass = 'big'; 
                    } elseif ($rand > 75) {
                        $sizeClass = 'tall'; 
                    } elseif ($rand > 60) {
                        $sizeClass = 'wide'; 
                    }
                    // 残りは標準サイズ(クラスなし)
            ?>
                <div class="gallery-item <?php echo $sizeClass; ?>">
                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="gallery" loading="lazy">
                    <div class="gallery-overlay">
                        <p><?php echo nl2br(htmlspecialchars($item['text'])); ?></p>
                    </div>
                </div>
            <?php 
                endforeach; 
            } // end if
            ?>
        </div>
    </section>

    <section class="latest-blog">
        <div class="section-head">
            <h2>Journal</h2>
            <p>Travel Logs & Tips</p>
        </div>
        <div class="blog-list-container">
            <?php foreach ($latestBlogs as $blog): ?>
                <?php 
                    $thumb = !empty($blog['thumbnail']) ? $blog['thumbnail'] : '';
                    
                    // ★修正: データはそのまま使う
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
                ?>
                <a href="blog_detail?id=<?php echo $blog['id']; ?>" class="t-blog-card">
                    <div class="t-blog-thumb">
                        <img src="<?php echo htmlspecialchars($thumb); ?>" alt="thumb">
                    </div>
                    <div class="t-blog-info">
                        <div class="t-blog-date"><?php echo htmlspecialchars($blog['date']); ?></div>
                        <h3 class="t-blog-title"><?php echo htmlspecialchars($blog['title']); ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center; margin-top:50px;">
            <a href="blog" class="btn-rust">VIEW ALL POSTS</a>
        </div>
    </section>

    <div id="galleryModal" class="gallery-modal">
        <div class="gallery-modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-img-wrapper">
                <img id="modalImg" src="" alt="Detail">
            </div>
            <div class="modal-caption" id="modalCaption"></div>
        </div>
    </div>

    <script>
        // Hero Slider & Video Autoplay Guarantee
        document.querySelectorAll('.hero-item video').forEach(function(v) {
            v.muted = true;
            v.playsInline = true;
            var p = v.play();
            if (p !== undefined) {
                p.catch(function() {});
            }
        });

        const slides = document.querySelectorAll('.hero-item');
        let currentSlide = 0;
        if(slides.length > 1){
            setInterval(() => {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }, 6000); // 6秒に変更
        }

        // ▼▼▼ 変更: モーダル機能 ▼▼▼
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('galleryModal');
            const modalImg = document.getElementById('modalImg');
            const modalCaption = document.getElementById('modalCaption');
            const closeBtn = document.querySelector('.close-modal');
            const galleryItems = document.querySelectorAll('.gallery-item');

            // 1. 画像クリックでモーダルを開く
            galleryItems.forEach(item => {
                item.addEventListener('click', function() {
                    const img = this.querySelector('img');
                    const text = this.querySelector('.gallery-overlay p').innerText;

                    // 画像とテキストをセット
                    modalImg.src = img.src;
                    modalCaption.innerText = text;

                    // モーダル表示
                    modal.classList.add('show');
                    document.body.style.overflow = 'hidden'; // 背景スクロール禁止
                });
            });

            // 2. 閉じるボタンで閉じる
            closeBtn.addEventListener('click', closeModal);

            // 3. 背景クリックで閉じる
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });

            function closeModal() {
                modal.classList.remove('show');
                document.body.style.overflow = ''; // スクロール解除
                // アニメーション完了後にsrcをクリア（チラつき防止）
                setTimeout(() => { modalImg.src = ''; }, 300);
            }
        });
    </script>

<?php include 'includes/footer.php'; ?>