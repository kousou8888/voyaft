<?php
// voyaft/index.php - VOYAFT Portfolio Top (Web Engineering & Direction)

require_once dirname(__DIR__) . '/config/paths.php';

// --- 1. データ読み込み処理（ドメイン外の data/portfolio/ を参照） ---
$works_json  = PORTFOLIO_DATA_DIR . '/works.json';
$blog_json   = PORTFOLIO_DATA_DIR . '/blog.json';
$hero_file   = PORTFOLIO_DATA_DIR . '/hero.json';

// ヒーロー背景設定（未設定時は元のKV画像 asian_voyaft_kv.jpeg を使用）
$default_kv = file_exists(__DIR__ . '/assets/images/asian_voyaft_kv.jpeg')
    ? 'assets/images/asian_voyaft_kv.jpeg'
    : 'assets/images/bright_horizon.jpg';

$hero_data  = file_exists($hero_file) ? (json_decode(file_get_contents($hero_file), true) ?: []) : [];
$hero_type  = $hero_data['type'] ?? 'image';
$hero_media = !empty($hero_data['media']) ? $hero_data['media'] : [$default_kv];

// Worksデータ取得
$top_works = [];
if (file_exists($works_json)) {
    $works_data = json_decode(file_get_contents($works_json), true) ?: [];
    foreach ($works_data as $work) {
        if (isset($work['show_on_top']) && $work['show_on_top'] === false) {
            continue;
        }
        $cat = strtolower($work['category'] ?? '');
        if (strpos($cat, 'chat') !== false || strpos($cat, 'ai') !== false) {
            $work['_group'] = 'ai';
        } elseif (strpos($cat, 'mail') !== false || strpos($cat, 'crm') !== false) {
            $work['_group'] = 'mail';
        } else {
            $work['_group'] = 'web';
        }
        $top_works[] = $work;
    }
    $top_works = array_slice($top_works, 0, 6);
}

// Blogデータ取得（最新5件）
$blog_posts = [];
if (file_exists($blog_json)) {
    $blog_data = json_decode(file_get_contents($blog_json), true) ?: [];
    usort($blog_data, function($a, $b) {
        return strtotime($b['date'] ?? '1970-01-01') - strtotime($a['date'] ?? '1970-01-01');
    });
    $blog_posts = array_slice($blog_data, 0, 5);
}

// ヘッダー読み込み
$is_home_page = true;
$page_title   = 'Web Engineering & Direction';
require_once __DIR__ . '/includes/header.php';
?>

    <!-- ===== 1. HERO SECTION（元のKV画像＋VOYAFTコンセプト） ===== -->
    <section id="hero" class="vh-hero">
        <?php if ($hero_type === 'video' && !empty($hero_media[0])): ?>
            <video class="vh-hero-video" src="<?php echo htmlspecialchars($hero_media[0]); ?>" autoplay loop muted playsinline></video>
        <?php elseif ($hero_type === 'slideshow' && !empty($hero_media)): ?>
            <div class="swiper heroSwiper vh-hero-slideshow">
                <div class="swiper-wrapper">
                    <?php foreach ($hero_media as $img): ?>
                        <div class="swiper-slide">
                            <div class="swiper-slide-bg" style="background-image: url('<?php echo htmlspecialchars($img); ?>');"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="vh-hero-bg" style="background-image: url('<?php echo htmlspecialchars($hero_media[0] ?? $default_kv); ?>');"></div>
        <?php endif; ?>

        <div class="vh-hero-overlay"></div>

        <div class="container">
            <div class="vh-hero-content">
                <div class="vh-badge">
                    <span class="vh-badge-dot"></span>
                    WEB ENGINEERING &amp; DIRECTION
                </div>

                <h2 class="vh-hero-title">
                    Blueprint<br>
                    for <span class="vh-text-grad">Voyage.</span>
                </h2>

                <p class="vh-hero-desc">
                    ビジネスという終わりのない旅路に、極めて緻密な設計図を。<br>
                    Webサイト構築・軽量CMS・3D表現・業務効率化まで、確かな技術と視点で「成果につながる仕組み」を設計します。
                </p>

                <div class="vh-hero-actions">
                    <a href="#capabilities" class="vh-btn vh-btn-primary">
                        できることを見る <i class="fas fa-arrow-down"></i>
                    </a>
                    <a href="contact.php" class="vh-btn vh-btn-ghost">
                        無料相談・お問い合わせ <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="vh-hero-pillars">
                    <div class="vh-pillar-item">
                        <div class="vh-pillar-icon"><i class="fas fa-drafting-compass"></i></div>
                        <div class="vh-pillar-text">
                            <strong>Webサイト設計・開発</strong>
                            <span>コーポレート・LP・CRM</span>
                        </div>
                    </div>
                    <div class="vh-pillar-item">
                        <div class="vh-pillar-icon"><i class="fas fa-sliders-h"></i></div>
                        <div class="vh-pillar-text">
                            <strong>軽量・独自CMS構築</strong>
                            <span>DB不要・高セキュリティ</span>
                        </div>
                    </div>
                    <div class="vh-pillar-item">
                        <div class="vh-pillar-icon"><i class="fas fa-cube"></i></div>
                        <div class="vh-pillar-text">
                            <strong>3D空間・体験設計</strong>
                            <span>物件・店舗のWebGL表示</span>
                        </div>
                    </div>
                    <div class="vh-pillar-item">
                        <div class="vh-pillar-icon"><i class="fas fa-cogs"></i></div>
                        <div class="vh-pillar-text">
                            <strong>業務効率化・AI活用</strong>
                            <span>問い合わせ自動化・運用改善</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 2. CAPABILITIES（こういうサイト・仕組みが作れます） ===== -->
    <section id="capabilities" class="vh-section">
        <div class="container">
            <div class="vh-section-head vh-reveal">
                <span class="vh-eyebrow">Capabilities</span>
                <h2 class="vh-section-title">こういうサイト・仕組みが作れます</h2>
                <p class="vh-section-lead">
                    見た目の美しさだけでなく、「運用のしやすさ」「保守コストの最適化」「問い合わせや成果への導線」まで見据えたWeb構築を行います。
                </p>
            </div>

            <div class="vh-cap-grid">
                <article class="vh-cap-card vh-reveal">
                    <div class="vh-cap-icon"><i class="fas fa-laptop-code"></i></div>
                    <h3>成果を見据えたWebサイト・LP・HTMLメール構築</h3>
                    <p>
                        コーポレートサイトや商材LPの設計・実装から、顧客との継続接点をつくるHTMLメール運用まで対応。
                        情報整理からレスポンシブ実装、検証環境を使った安全な運用体制まで整えます。
                    </p>
                    <div class="vh-cap-tags">
                        <span>コーポレート / LP</span>
                        <span>HTMLメール構築</span>
                        <span>レスポンシブ設計</span>
                    </div>
                    <a href="works.php" class="vh-cap-link">
                        関連する事例を見る <i class="fas fa-arrow-right"></i>
                    </a>
                </article>

                <article class="vh-cap-card emerald vh-reveal">
                    <div class="vh-cap-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>保守費を抑える軽量・独自CMSと管理画面</h3>
                    <p>
                        WordPressのプラグイン更新やDB保守に悩まされない、軽量JSONベースのオリジナル管理システムを構築。
                        認証情報や運用データをドメイン外へ分離するなど、実運用に耐えるセキュリティ設計を標準で行います。
                    </p>
                    <div class="vh-cap-tags">
                        <span>DB不要・高速動作</span>
                        <span>オリジナル管理画面</span>
                        <span>ドメイン外データ分離</span>
                    </div>
                    <a href="contact.php" class="vh-cap-link">
                        構成について相談する <i class="fas fa-arrow-right"></i>
                    </a>
                </article>

                <article class="vh-cap-card cyan vh-reveal">
                    <div class="vh-cap-icon"><i class="fas fa-cubes"></i></div>
                    <h3>3D空間ビューワー・インタラクティブ表現</h3>
                    <p>
                        不動産物件・ショールーム・店舗空間などを、専用アプリ不要でブラウザ上から自由に閲覧できる3Dビューワーを構築。
                        写真だけでは伝わりにくい空間の魅力や奥行きを直感的に届けます。
                    </p>
                    <div class="vh-cap-tags">
                        <span>Three.js / WebGL</span>
                        <span>3Dモデル管理連携</span>
                        <span>PC・スマホ対応</span>
                    </div>
                    <a href="contact.php" class="vh-cap-link">
                        導入イメージを相談する <i class="fas fa-arrow-right"></i>
                    </a>
                </article>

                <article class="vh-cap-card amber vh-reveal">
                    <div class="vh-cap-icon"><i class="fas fa-comments"></i></div>
                    <h3>問い合わせ効率化・AIチャット導入支援</h3>
                    <p>
                        よくある質問への一次対応を自動化するチャットUIの導入や、フォーム運用・デプロイ作業の自動化など、日々の業務負荷を下げる仕組みづくりに対応。
                        必要な箇所に的確にAIや自動化技術を取り入れます。
                    </p>
                    <div class="vh-cap-tags">
                        <span>チャットUI導入</span>
                        <span>運用フロー自動化</span>
                        <span>既存サイト組込可</span>
                    </div>
                    <a href="contact.php" class="vh-cap-link">
                        業務改善を相談する <i class="fas fa-arrow-right"></i>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- ===== 3. CONCEPT（VOYAFTの理念） ===== -->
    <section id="concept" class="vh-section vh-section-dark">
        <div class="container">
            <div class="vh-section-head vh-reveal">
                <span class="vh-eyebrow">Concept</span>
                <h2 class="vh-section-title">VOYAFT の理念</h2>
            </div>

            <div class="vh-concept-grid">
                <div class="vh-concept-text vh-reveal">
                    <h3 class="vh-concept-subtitle">未知の世界を旅するように、<br>緻密な海図を描く。</h3>
                    <p>
                        新しいビジネスやプロジェクトは、まるで未知の海へ出航する「Voyage（旅）」のようです。私自身も旅を愛し、新しい景色に出会う高揚感を大切にしています。<br><br>
                        しかし、その航海を成功させるには、精巧なコンパスと「Draft（設計図）」が不可欠です。「VOYAFT」は、旅のワクワク感と、ミリ単位で組み上げるWeb制作の「Craft（技術）」を掛け合わせて生まれました。<br>
                        BtoBビジネスにおける信頼と成果を、確かな設計力でナビゲートします。
                    </p>
                    <ul class="vh-concept-tags">
                        <li>#Webサイト設計</li>
                        <li>#HTMLメール構築</li>
                        <li>#システムデザイン</li>
                        <li>#運用改善</li>
                    </ul>
                    <a href="about.php" class="vh-btn vh-btn-ghost">
                        VOYAFT について詳しく見る <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="vh-concept-img-wrap vh-reveal">
                    <img src="assets/images/voyaft_concept.jpg" alt="VOYAFT Concept">
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 4. PROCESS（制作の進め方・品質とスピードの両立） ===== -->
    <section id="process" class="vh-section">
        <div class="container">
            <div class="vh-section-head vh-reveal">
                <span class="vh-eyebrow">Process</span>
                <h2 class="vh-section-title">確かな設計力と、効率的な制作プロセス</h2>
                <p class="vh-section-lead">
                    要件定義から実装・公開後の運用まで、手戻りの少ない透明性の高いプロセスで進めます。
                </p>
            </div>

            <div class="vh-ai-steps">
                <div class="vh-ai-step vh-reveal">
                    <span class="vh-step-num">STEP 01</span>
                    <h3>課題整理・情報設計</h3>
                    <p>
                        ヒアリングをもとに目的とターゲットを整理し、サイトの構成案や導線設計（海図）を明確に描きます。
                    </p>
                </div>

                <div class="vh-ai-step vh-reveal">
                    <span class="vh-step-num">STEP 02</span>
                    <h3>プロトタイプで早期合意</h3>
                    <p>
                        早い段階でブラウザ上で確認できるプロトタイプを共有し、認識のズレを防ぎながら細部を詰めます。
                    </p>
                </div>

                <div class="vh-ai-step vh-reveal">
                    <span class="vh-step-num">STEP 03</span>
                    <h3>堅実な設計・実装</h3>
                    <p>
                        保守性やセキュリティ（データ分離・スパム対策等）を重視して実装。必要に応じてAIツールも補助的に活用し、検証精度とスピードを高めます。
                    </p>
                </div>

                <div class="vh-ai-step vh-reveal">
                    <span class="vh-step-num">STEP 04</span>
                    <h3>テスト環境検証・運用定着</h3>
                    <p>
                        ステージング環境で事前確認を行ったうえで本番反映。公開後の更新や改善がスムーズに回る体制を整えます。
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 5. SELECTED WORKS（制作事例） ===== -->
    <section id="works" class="vh-section" style="background: #ffffff; border-top: 1px solid var(--vh-border); border-bottom: 1px solid var(--vh-border);">
        <div class="container">
            <div class="vh-section-head vh-reveal">
                <span class="vh-eyebrow">Selected Works</span>
                <h2 class="vh-section-title">制作事例・サンプル</h2>
                <p class="vh-section-lead">
                    これまでの制作・実装の一部です。カテゴリで絞り込んでご覧いただけます。
                </p>
            </div>

            <div class="vh-filter-bar vh-reveal">
                <button type="button" class="vh-filter-btn active" data-filter="all">すべて</button>
                <button type="button" class="vh-filter-btn" data-filter="web">Web・LP</button>
                <button type="button" class="vh-filter-btn" data-filter="mail">メール・CRM</button>
                <button type="button" class="vh-filter-btn" data-filter="ai">AI・自動化</button>
            </div>

            <?php if (empty($top_works)): ?>
                <p style="color: var(--vh-muted);">現在、事例を準備中です。詳細は<a href="contact.php" style="color: var(--vh-primary); text-decoration: underline;">お問い合わせ</a>ください。</p>
            <?php else: ?>
                <div class="vh-works-grid">
                    <?php foreach ($top_works as $item): ?>
                        <?php
                        $img = !empty($item['image']) ? $item['image'] : 'assets/images/bright_horizon.jpg';
                        $work_id = $item['id'] ?? '';
                        ?>
                        <a href="work_detail.php?id=<?php echo urlencode($work_id); ?>" class="vh-work-card vh-reveal" data-group="<?php echo htmlspecialchars($item['_group']); ?>">
                            <div class="vh-work-thumb">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($item['title'] ?? ''); ?>" loading="lazy">
                            </div>
                            <div class="vh-work-body">
                                <span class="vh-work-cat"><?php echo htmlspecialchars($item['category'] ?? 'Works'); ?></span>
                                <h3><?php echo htmlspecialchars($item['title'] ?? ''); ?></h3>
                                <?php if (!empty($item['description'])): ?>
                                    <p class="vh-work-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div style="text-align: center; margin-top: 44px;">
                <a href="works.php" class="vh-btn vh-btn-dark">
                    すべての事例を見る <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ===== 6. INSIGHTS（ブログ・ノウハウ発信） ===== -->
    <section id="blog" class="vh-section">
        <div class="container">
            <div class="vh-section-head vh-reveal">
                <span class="vh-eyebrow">Insights</span>
                <h2 class="vh-section-title">ノウハウ・記事発信</h2>
                <p class="vh-section-lead">
                    Web設計・運用改善・技術検証に関する記事を発信しています。
                </p>
            </div>

            <div class="vh-blog-list vh-reveal">
                <?php if (empty($blog_posts)): ?>
                    <div class="vh-blog-item">
                        <p class="vh-blog-title" style="color: var(--vh-muted);">記事はまだありません。</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($blog_posts as $post): ?>
                        <a href="blog_detail.php?id=<?php echo urlencode($post['id'] ?? ''); ?>" class="vh-blog-item">
                            <div class="vh-blog-left">
                                <span class="vh-blog-date"><?php echo htmlspecialchars($post['date'] ?? ''); ?></span>
                                <p class="vh-blog-title"><?php echo htmlspecialchars($post['title'] ?? ''); ?></p>
                            </div>
                            <i class="fas fa-arrow-right vh-blog-arrow"></i>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div style="text-align: right; margin-top: 18px;">
                <a href="blog.php" class="vh-cap-link">すべての記事を見る <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ===== 7. CONTACT CTA ===== -->
    <section id="contact" class="vh-section" style="padding-top: 20px;">
        <div class="container">
            <div class="vh-cta-box vh-reveal">
                <h2>「こんな仕組み作れる？」から<br>お気軽にご相談ください。</h2>
                <p>
                    Webサイトの新規構築やリニューアル、軽量CMSの導入、3D表現や業務の自動化まで。
                    要件が固まっていない段階でも、最適な進め方を一緒に整理します。
                </p>
                <a href="contact.php" class="vh-btn vh-btn-primary">
                    無料相談・お問い合わせへ <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
