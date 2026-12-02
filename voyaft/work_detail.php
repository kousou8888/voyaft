<?php
// works_detail.php

include 'includes/header.php';

// 1. JSONデータを読み込む
// パスは環境に合わせて調整してください
require_once dirname(__DIR__) . '/config/paths.php';
$jsonFile = PORTFOLIO_DATA_DIR . '/works.json';
$worksData = [];
if (file_exists($jsonFile)) {
    $worksData = json_decode(file_get_contents($jsonFile), true);
}

// 2. IDを取得・検索
$id = isset($_GET['id']) ? $_GET['id'] : null;
$work = null;

if ($worksData && $id) {
    foreach ($worksData as $item) {
        if (isset($item['id']) && $item['id'] == $id) {
            $work = $item;
            break; 
        }
    }
}

// 3. データが見つからない場合はトップへ
if (!$work) {
    echo "<script>location.href='index.php';</script>";
    exit;
}
?>

<main class="detail-page">
    
    <section class="detail-hero">
        <div class="hero-bg" style="background-image: url('<?php echo htmlspecialchars($work['image']); ?>');"></div>
        <div class="hero-overlay"></div>
        <div class="container hero-container js-fade">
            <span class="detail-cat"><?php echo htmlspecialchars($work['category']); ?></span>
            <h1 class="detail-title"><?php echo htmlspecialchars($work['title']); ?></h1>
            <p class="detail-role"><?php echo htmlspecialchars($work['role']); ?></p>

            <?php if (!empty($work['url']) && $work['url'] !== '#'): ?>
                <div class="visit-btn-wrapper">
                    <a href="<?php echo htmlspecialchars($work['url']); ?>" target="_blank" rel="noopener noreferrer" class="visit-btn">
                        Visit Website <i class="fas fa-external-link-alt"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="detail-content section">
        <div class="container narrow">
            
            <div class="content-block js-fade">
                <h2 class="block-title">Concept</h2>
                <div class="block-text">
                    <?php echo nl2br(htmlspecialchars($work['detail_text'] ?? $work['description'])); ?>
                </div>
            </div>
            
            <div class="content-block js-fade">
                <h2 class="block-title">Technologies</h2>
                <div class="tech-tags">
                    <?php 
                    // カンマ区切りなどで入力されている想定
                    $techs = explode(',', $work['tech_stack']);
                    foreach($techs as $tech): 
                        if(trim($tech) === '') continue;
                    ?>
                        <span class="tech-tag"><?php echo htmlspecialchars(trim($tech)); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </section>

    <section class="detail-gallery section">
        <div class="container narrow">
            <h3 class="section-title js-fade">Gallery</h3>
            
            <?php 
            // PC用とSP用の両方のモックアップ画像データがあるか確認
            // ※管理画面側で 'mockup_pc_image', 'mockup_sp_image' キーで保存されている前提
            $hasMockupImages = !empty($work['mockup_pc_image']) && !empty($work['mockup_sp_image']);
            
            if ($hasMockupImages): 
            ?>
                <p class="mockup-notice js-fade"><i class="fas fa-arrows-alt-v"></i> 画面内をスクロールしてご覧いただけます</p>

                <div class="mockup-showcase js-fade">
                    <div class="mockup-showcase__pc">
                        <div class="mockup-device-frame mockup-device-frame--pc">
                            <div class="mockup-scroll-container">
                                <img src="<?php echo htmlspecialchars($work['mockup_pc_image']); ?>" alt="PC版全ページデザイン">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mockup-showcase__sp">
                        <div class="mockup-device-frame mockup-device-frame--sp">
                            <div class="mockup-scroll-container">
                                <img src="<?php echo htmlspecialchars($work['mockup_sp_image']); ?>" alt="SP版全ページデザイン">
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
            // モックアップ画像がない場合は、既存のギャラリー表示、またはメインビジュアル表示にフォールバック
            // (既存コードのロジックを少し調整して維持)
            elseif (!empty($work['gallery']) && is_array($work['gallery'])): 
            ?>
                 <div class="gallery-grid">
                <?php foreach ($work['gallery'] as $item): ?>
                    <div class="gallery-item js-fade">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Gallery Image">
                        <?php if (!empty($item['caption'])): ?>
                            <p class="caption"><?php echo htmlspecialchars($item['caption']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="gallery-item js-fade">
                    <img src="<?php echo htmlspecialchars($work['image']); ?>" alt="Main Visual" style="border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                </div>
            <?php endif; ?>

        </div>
    </section>
    
    <div class="back-link-area">
        <a href="index.php#works" class="btn-back">
            <i class="fas fa-th-large"></i> Works一覧に戻る
        </a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>