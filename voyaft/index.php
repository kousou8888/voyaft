<?php
// voyaft/index.php - VOYAFT Portfolio Top (AI × Web Engineering Studio)

require_once dirname(__DIR__) . '/config/paths.php';

// --- 1. データ読み込み処理（ドメイン外の data/portfolio/ を参照） ---
$works_json  = PORTFOLIO_DATA_DIR . '/works.json';
$blog_json   = PORTFOLIO_DATA_DIR . '/blog.json';
$hero_file   = PORTFOLIO_DATA_DIR . '/hero.json';
$models_json = PORTFOLIO_DATA_DIR . '/3d_models.json';

// ヒーロー背景設定
$hero_data  = file_exists($hero_file) ? (json_decode(file_get_contents($hero_file), true) ?: []) : [];
$hero_type  = $hero_data['type'] ?? 'image';
$hero_media = $hero_data['media'] ?? ['assets/images/bright_horizon.jpg'];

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

// 3D物件データ（デモ導線用）
$featured_3d_url = 'contact.php';
$featured_3d_label = '3Dビューワーについて相談する';
if (file_exists($models_json)) {
    $models_data = json_decode(file_get_contents($models_json), true) ?: [];
    if (!empty($models_data[0]['id'])) {
        $featured_3d_url = 'property_detail.php?id=' . urlencode($models_data[0]['id']);
        $featured_3d_label = '3D空間デモを体験する';
    }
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

// ヘッダー読み込み（トップ専用デザインを有効化）
$is_home_page = true;
$page_title   = 'AI × Web Engineering Studio';
require_once __DIR__ . '/includes/header.php';
?>

    <!-- ===== 1. HERO SECTION ===== -->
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
            <div class="vh-hero-bg" style="background-image: url('<?php echo htmlspecialchars($hero_media[0] ?? 'assets/images/bright_horizon.jpg'); ?>');"></div>
        <?php endif; ?>

        <div class="vh-hero-overlay"></div>
        <div class="vh-hero-grid"></div>

        <div class="container">
            <div class="vh-hero-content">
                <div class="vh-badge">
                    <span class="vh-badge-dot"></span>
                    AI-DRIVEN WEB ENGINEERING STUDIO
                </div>

                <h2 class="vh-hero-title">
                    AIとWeb技術で、<br>
                    <span class="vh-text-grad">ビジネスが自走する仕組み</span>を設計する。
                </h2>

                <p class="vh-hero-desc">
                    「作りました」を並べるだけでなく、「あなたのビジネスで何ができるか」を動くデモで提案します。
                    AI接客チャット、3D空間ビューワー、保守費ゼロの軽量独自CMS、AI駆動の高速Web開発まで一貫して構築します。
                </p>

                <div class="vh-hero-actions">
                    <a href="#lab" class="vh-btn vh-btn-primary">
                        <i class="fas fa-play-circle"></i> 動くデモを体験する
                    </a>
                    <a href="contact.php" class="vh-btn vh-btn-ghost">
                        無料相談・お問い合わせ <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="vh-hero-pillars">
                    <div class="vh-pillar-item">
                        <div class="vh-pillar-icon"><i class="fas fa-robot"></i></div>
                        <div class="vh-pillar-text">
                            <strong>AI接客・業務自動化</strong>
                            <span>24時間対応チャット・DX</span>
                        </div>
                    </div>
                    <div class="vh-pillar-item">
                        <div class="vh-pillar-icon"><i class="fas fa-cube"></i></div>
                        <div class="vh-pillar-text">
                            <strong>3D Web空間体験</strong>
                            <span>物件・店舗のWebGL表示</span>
                        </div>
                    </div>
                    <div class="vh-pillar-item">
                        <div class="vh-pillar-icon"><i class="fas fa-bolt"></i></div>
                        <div class="vh-pillar-text">
                            <strong>軽量・独自CMS構築</strong>
                            <span>DB不要・高速・低保守</span>
                        </div>
                    </div>
                    <div class="vh-pillar-item">
                        <div class="vh-pillar-icon"><i class="fas fa-code-branch"></i></div>
                        <div class="vh-pillar-text">
                            <strong>AI駆動の高速開発</strong>
                            <span>企画〜自動デプロイまで</span>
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
                    ただ見た目が綺麗なページを作るのではなく、「問い合わせが増える」「更新がラクになる」「業務が自動化する」実装をゴールに設計します。
                </p>
            </div>

            <div class="vh-cap-grid">
                <article class="vh-cap-card vh-reveal">
                    <div class="vh-cap-icon"><i class="fas fa-comments"></i></div>
                    <h3>24時間営業・AI接客チャット導入</h3>
                    <p>
                        よくある質問への自動回答や、見込み客のヒアリングをAIチャットが24時間対応。
                        既存サイトへの組み込みから、自社データに合わせたチューニングまで対応できます。
                    </p>
                    <div class="vh-cap-tags">
                        <span>AIチャットボット</span>
                        <span>問い合わせ自動化</span>
                        <span>既存サイト組込OK</span>
                    </div>
                    <a href="demo-chat.php" class="vh-cap-link">
                        チャットデモを試す <i class="fas fa-arrow-right"></i>
                    </a>
                </article>

                <article class="vh-cap-card cyan vh-reveal">
                    <div class="vh-cap-icon"><i class="fas fa-cubes"></i></div>
                    <h3>3D空間ビューワー・体験型Webサイト</h3>
                    <p>
                        不動産物件・ショールーム・店舗空間を、専用アプリ不要でブラウザ上からインタラクティブに閲覧できる3Dビューワーを構築。
                        写真だけでは伝わらない空間価値を届けます。
                    </p>
                    <div class="vh-cap-tags">
                        <span>Three.js / WebGL</span>
                        <span>3Dモデル管理</span>
                        <span>スマホ対応</span>
                    </div>
                    <a href="<?php echo htmlspecialchars($featured_3d_url); ?>" class="vh-cap-link">
                        <?php echo htmlspecialchars($featured_3d_label); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </article>

                <article class="vh-cap-card emerald vh-reveal">
                    <div class="vh-cap-icon"><i class="fas fa-sliders-h"></i></div>
                    <h3>保守費ゼロ・超軽量の独自管理システム</h3>
                    <p>
                        WordPress のような重いDB管理やプラグイン脆弱性対応が不要な、軽量JSONベースのオリジナルCMSを構築。
                        ドメイン外へのデータ分離などセキュリティ設計まで含めて提供します。
                    </p>
                    <div class="vh-cap-tags">
                        <span>DB不要・高速</span>
                        <span>直感的な管理画面</span>
                        <span>高セキュリティ分離</span>
                    </div>
                    <a href="#lab" class="vh-cap-link">
                        このサイトの仕組みを見る <i class="fas fa-arrow-right"></i>
                    </a>
                </article>

                <article class="vh-cap-card amber vh-reveal">
                    <div class="vh-cap-icon"><i class="fas fa-rocket"></i></div>
                    <h3>成果直結のLP制作・HTMLメール・運用自動化</h3>
                    <p>
                        商材の魅力を伝えるLP制作、開封率を意識したHTMLメール構築、GitHub Actions を用いたステージング検証〜本番運用の仕組み化まで一気通貫で支援します。
                    </p>
                    <div class="vh-cap-tags">
                        <span>LP / コーポレート</span>
                        <span>HTMLメール運用</span>
                        <span>CI/CD自動デプロイ</span>
                    </div>
                    <a href="contact.php" class="vh-cap-link">
                        制作・改善を相談する <i class="fas fa-arrow-right"></i>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- ===== 3. INTERACTIVE LAB（その場で触れるライブデモ） ===== -->
    <section id="lab" class="vh-section vh-section-dark">
        <div class="container">
            <div class="vh-section-head vh-reveal">
                <span class="vh-eyebrow">Interactive Lab</span>
                <h2 class="vh-section-title">言葉より先に、動くデモを体験してください</h2>
                <p class="vh-section-lead">
                    実際にブラウザ上で操作できるサンプルを公開しています。導入後のイメージをそのまま体感いただけます。
                </p>
            </div>

            <div class="vh-lab-grid">
                <div class="vh-lab-card vh-reveal">
                    <span class="vh-lab-label"><i class="fas fa-circle" style="font-size:0.5rem;"></i> LIVE DEMO 01</span>
                    <h3>AI 接客チャットボット</h3>
                    <p>
                        Webサイト右下に設置して24時間お客様対応を行うAIチャットUIの動作デモ。自然な会話フローと案内体験を確認できます。
                    </p>
                    <a href="demo-chat.php" class="vh-lab-cta">
                        <i class="fas fa-comments"></i> デモを動かしてみる
                    </a>
                </div>

                <div class="vh-lab-card vh-reveal">
                    <span class="vh-lab-label"><i class="fas fa-circle" style="font-size:0.5rem;"></i> LIVE DEMO 02</span>
                    <h3>3D 空間ビューワー（WebGL）</h3>
                    <p>
                        ブラウザ上で3D空間モデルをグリグリ操作できる物件・空間ビューワー。管理画面から3Dモデルを追加・更新できる仕組みも統合しています。
                    </p>
                    <a href="<?php echo htmlspecialchars($featured_3d_url); ?>" class="vh-lab-cta">
                        <i class="fas fa-cube"></i> <?php echo htmlspecialchars($featured_3d_label); ?>
                    </a>
                </div>

                <div class="vh-lab-card vh-reveal">
                    <span class="vh-lab-label"><i class="fas fa-circle" style="font-size:0.5rem;"></i> ARCHITECTURE 03</span>
                    <h3>このサイト自体が独自CMS</h3>
                    <p>
                        公開領域とデータ領域を物理分離した高セキュリティ構成、専用管理画面、GitHub Actionsによる自動ステージング反映で実際に運用しています。
                    </p>
                    <a href="contact.php" class="vh-lab-cta">
                        <i class="fas fa-envelope"></i> 同じ仕組みで相談する
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 4. HOW I WORK WITH AI（AIを使って、こんなことをしています） ===== -->
    <section id="ai-workflow" class="vh-section">
        <div class="container">
            <div class="vh-section-head vh-reveal">
                <span class="vh-eyebrow">How I Work with AI</span>
                <h2 class="vh-section-title">AIを使って、こんなことをしています</h2>
                <p class="vh-section-lead">
                    制作の裏側でも最新のAIエージェントをフル活用。従来の制作フローより圧倒的に速く、手戻りの少ない開発を実現しています。
                </p>
            </div>

            <div class="vh-ai-steps">
                <div class="vh-ai-step vh-reveal">
                    <span class="vh-step-num">STEP 01</span>
                    <h3>AI壁打ちによる要件整理</h3>
                    <p>
                        ヒアリングした課題やメモをAIで構造化。ターゲット設計・サイト構成案・コピーのたたき台を最短即日で可視化します。
                    </p>
                </div>

                <div class="vh-ai-step vh-reveal">
                    <span class="vh-step-num">STEP 02</span>
                    <h3>動くプロトタイプを即試作</h3>
                    <p>
                        静止画デザインだけで進めず、実際にブラウザで触れるプロトタイプを早期に共有。「思っていたのと違う」を防ぎます。
                    </p>
                </div>

                <div class="vh-ai-step vh-reveal">
                    <span class="vh-step-num">STEP 03</span>
                    <h3>AI駆動エンジニアリング</h3>
                    <p>
                        AIの実装スピードと、エンジニアのセキュリティ設計・保守性判断を掛け合わせ、品質を落とさず短納期で組み上げます。
                    </p>
                </div>

                <div class="vh-ai-step vh-reveal">
                    <span class="vh-step-num">STEP 04</span>
                    <h3>運用・検証の自動化</h3>
                    <p>
                        ステージング環境への自動デプロイや、公開後の記事更新・問い合わせ対応まで、運用負荷を下げる仕組みごと納品します。
                    </p>
                </div>
            </div>

            <div class="vh-ai-note vh-reveal">
                <i class="fas fa-shield-alt"></i>
                <div>
                    <strong>AI任せにしない、確かな設計品質。</strong>
                    認証情報のドメイン外分離、フォームのスパム対策、バックアップ保護など、実運用で事故を起こさない基盤設計はエンジニアの責任として徹底しています。
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 5. SELECTED WORKS（制作事例・裏付け） ===== -->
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
                <button type="button" class="vh-filter-btn" data-filter="ai">AI・自動化</button>
                <button type="button" class="vh-filter-btn" data-filter="mail">メール・CRM</button>
                <button type="button" class="vh-filter-btn" data-filter="web">Web・LP</button>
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
                    AI活用・Web制作・業務自動化に関する実践メモを発信しています。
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
                    AIチャット導入、3D空間ビューワー、既存サイトの刷新、業務自動化まで。
                    要件が固まっていない段階でも、実現方法と概算イメージを一緒に整理します。
                </p>
                <a href="contact.php" class="vh-btn vh-btn-primary">
                    無料相談・お問い合わせへ <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
