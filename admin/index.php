<?php
require_once __DIR__ . '/auth.php';
require_login();

$page_title = 'ダッシュボード';
require_once __DIR__ . '/header.php';

function count_json_items($path) {
    if (!file_exists($path)) return 0;
    $data = json_decode(file_get_contents($path), true);
    return is_array($data) ? count($data) : 0;
}

$works_count       = count_json_items(__DIR__ . '/data/portfolio/works.json');
$blog_count        = count_json_items(__DIR__ . '/data/portfolio/blog.json');
$models_count      = count_json_items(__DIR__ . '/data/portfolio/3d_models.json');
$travel_blog_count = count_json_items(__DIR__ . '/data/travel/blog.json');
?>

<style>
    .dash-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }
    .stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        border: 1px solid var(--admin-border);
        border-radius: var(--admin-radius);
        padding: 20px 22px;
        text-decoration: none !important;
        color: var(--admin-text);
        box-shadow: var(--admin-shadow);
        transition: transform 0.15s ease, border-color 0.15s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        border-color: var(--admin-primary);
    }
    .stat-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--admin-muted);
        margin-bottom: 6px;
    }
    .stat-value {
        font-size: 1.85rem;
        font-weight: 700;
        line-height: 1;
        color: var(--admin-text);
    }
    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .stat-icon.indigo { background: rgba(79, 70, 229, 0.12); color: #4f46e5; }
    .stat-icon.emerald { background: rgba(16, 185, 129, 0.12); color: #059669; }
    .stat-icon.cyan { background: rgba(6, 182, 212, 0.12); color: #0891b2; }
    .stat-icon.amber { background: rgba(245, 158, 11, 0.12); color: #d97706; }

    .dash-quick {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 28px;
    }
    .quick-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 9px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .quick-btn.primary {
        background: var(--admin-primary);
        color: #ffffff;
    }
    .quick-btn.primary:hover {
        background: var(--admin-primary-hover);
        color: #ffffff;
    }
    .quick-btn.outline {
        background: #ffffff;
        color: var(--admin-text);
        border: 1px solid var(--admin-border);
    }
    .quick-btn.outline:hover {
        border-color: var(--admin-primary);
        color: var(--admin-primary);
    }

    .dash-sections {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 22px;
    }
    .dash-section-card {
        background: #ffffff;
        border: 1px solid var(--admin-border);
        border-radius: var(--admin-radius);
        padding: 24px;
        box-shadow: var(--admin-shadow);
    }
    .dash-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--admin-border);
    }
    .dash-section-head h2 {
        font-size: 1.05rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .dash-menu-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .dash-menu-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid transparent;
        color: var(--admin-text);
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .dash-menu-item:hover {
        background: #ffffff;
        border-color: var(--admin-primary);
        color: var(--admin-primary);
    }
    .dash-menu-item-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .dash-menu-item-left i {
        width: 20px;
        text-align: center;
        color: var(--admin-muted);
    }
    .dash-menu-item:hover .dash-menu-item-left i {
        color: var(--admin-primary);
    }
    .dash-menu-item-title {
        font-weight: 600;
        font-size: 0.92rem;
    }
    .dash-menu-item-desc {
        font-size: 0.78rem;
        color: var(--admin-muted);
    }
</style>

<div class="dash-quick">
    <a href="works_form.php" class="quick-btn primary"><i class="fas fa-plus"></i> 新規実績を追加</a>
    <a href="blog_form.php" class="quick-btn outline"><i class="fas fa-pen-nib"></i> ポートフォリオ記事を書く</a>
    <a href="travel_blog.php" class="quick-btn outline"><i class="fas fa-plane"></i> 旅ブログを書く</a>
    <a href="upload.php" class="quick-btn outline"><i class="fas fa-cloud-upload-alt"></i> 画像をアップロード</a>
</div>

<div class="dash-stats">
    <a href="works_list.php" class="stat-card">
        <div>
            <div class="stat-label">ポートフォリオ実績</div>
            <div class="stat-value"><?php echo $works_count; ?></div>
        </div>
        <div class="stat-icon indigo"><i class="fas fa-briefcase"></i></div>
    </a>

    <a href="blog_form.php" class="stat-card">
        <div>
            <div class="stat-label">ポートフォリオ記事</div>
            <div class="stat-value"><?php echo $blog_count; ?></div>
        </div>
        <div class="stat-icon emerald"><i class="fas fa-pen-nib"></i></div>
    </a>

    <a href="3d_models.php" class="stat-card">
        <div>
            <div class="stat-label">3D物件データ</div>
            <div class="stat-value"><?php echo $models_count; ?></div>
        </div>
        <div class="stat-icon cyan"><i class="fas fa-cube"></i></div>
    </a>

    <a href="travel_blog.php" class="stat-card">
        <div>
            <div class="stat-label">旅ブログ記事</div>
            <div class="stat-value"><?php echo $travel_blog_count; ?></div>
        </div>
        <div class="stat-icon amber"><i class="fas fa-book-open"></i></div>
    </a>
</div>

<div class="dash-sections">
    <section class="dash-section-card">
        <div class="dash-section-head">
            <h2><i class="fas fa-layer-group text-primary"></i> Portfolio Site</h2>
            <a href="../index.php" target="_blank" rel="noopener" class="small text-muted">公開ページ <i class="fas fa-external-link-alt"></i></a>
        </div>
        <div class="dash-menu-list">
            <a href="works_list.php" class="dash-menu-item">
                <div class="dash-menu-item-left">
                    <i class="fas fa-briefcase"></i>
                    <div>
                        <div class="dash-menu-item-title">実績一覧・編集</div>
                        <div class="dash-menu-item-desc">制作事例の追加・更新・TOP表示切替</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="blog_form.php" class="dash-menu-item">
                <div class="dash-menu-item-left">
                    <i class="fas fa-pen-nib"></i>
                    <div>
                        <div class="dash-menu-item-title">ブログ記事管理</div>
                        <div class="dash-menu-item-desc">ポートフォリオ用ブログの執筆・編集</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="3d_models.php" class="dash-menu-item">
                <div class="dash-menu-item-left">
                    <i class="fas fa-cube"></i>
                    <div>
                        <div class="dash-menu-item-title">3D物件管理</div>
                        <div class="dash-menu-item-desc">3Dビューワー用モデル・物件情報の管理</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="hero_settings.php" class="dash-menu-item">
                <div class="dash-menu-item-left">
                    <i class="fas fa-photo-video"></i>
                    <div>
                        <div class="dash-menu-item-title">トップ背景設定</div>
                        <div class="dash-menu-item-desc">ヒーローエリアの動画・スライド・画像設定</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="upload.php" class="dash-menu-item">
                <div class="dash-menu-item-left">
                    <i class="fas fa-images"></i>
                    <div>
                        <div class="dash-menu-item-title">画像ライブラリ</div>
                        <div class="dash-menu-item-desc">サイト共通画像のアップロード・削除</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
        </div>
    </section>

    <section class="dash-section-card">
        <div class="dash-section-head">
            <h2><i class="fas fa-plane-departure text-warning"></i> Travel Site</h2>
            <a href="../travel/index.php" target="_blank" rel="noopener" class="small text-muted">公開ページ <i class="fas fa-external-link-alt"></i></a>
        </div>
        <div class="dash-menu-list">
            <a href="travel_blog.php" class="dash-menu-item">
                <div class="dash-menu-item-left">
                    <i class="fas fa-book-open"></i>
                    <div>
                        <div class="dash-menu-item-title">旅ブログ記事管理</div>
                        <div class="dash-menu-item-desc">旅記事の作成・編集・公開管理</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="travel_gallery.php" class="dash-menu-item">
                <div class="dash-menu-item-left">
                    <i class="fas fa-th-large"></i>
                    <div>
                        <div class="dash-menu-item-title">ギャラリー管理</div>
                        <div class="dash-menu-item-desc">旅サイトの写真グリッドを管理</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="travel_hero.php" class="dash-menu-item">
                <div class="dash-menu-item-left">
                    <i class="fas fa-film"></i>
                    <div>
                        <div class="dash-menu-item-title">トップ背景設定</div>
                        <div class="dash-menu-item-desc">旅サイトトップの動画・画像を設定</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
