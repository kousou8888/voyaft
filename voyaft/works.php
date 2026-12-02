<?php
// JSONファイルを読み込む
require_once dirname(__DIR__) . '/config/paths.php';
$jsonFile = PORTFOLIO_DATA_DIR . '/works.json';
if (file_exists($jsonFile)) {
    $worksData = json_decode(file_get_contents($jsonFile), true);
    if (!$worksData) $worksData = [];
    
    // updated_at (更新日時) の新しい順（降順）にソート
    usort($worksData, function($a, $b) {
        $timeA = $a['updated_at'] ?? 0;
        $timeB = $b['updated_at'] ?? 0;
        return $timeB <=> $timeA;
    });
} else {
    $worksData = [];
}

include 'includes/header.php';
?>

<section class="page-header" style="background-color: #f8f9fa; color: #111; padding: 120px 0 60px;">
    <div class="container" style="text-align: center;">
        <h2 data-speed="0.1" style="font-size: 3rem; font-weight: 300; letter-spacing: 0.1em; margin-bottom: 10px;">All Works</h2>
        <p class="fade-in-text" style="color: #666; letter-spacing: 0.2em;">全制作実績一覧</p>
    </div>
</section>

<section class="works-section">
    <div class="container">
        <div class="works-grid">
            <?php foreach ($worksData as $index => $work): ?>
  
                <article class="work-item-wrapper parallax-item scroll-reveal" data-speed="<?php echo ($index % 2 == 0) ? '0.02' : '0.06'; ?>">
                    
                    <a href="work_detail.php?id=<?php echo $work['id']; ?>" class="work-card-inner">
                        
                        <div class="work-card-front">
                            <img src="<?php echo htmlspecialchars($work['image']); ?>" alt="<?php echo htmlspecialchars($work['title']); ?>">
                            <div class="card-overlay-gradient"></div>
                        </div>

                        <div class="work-card-back">
                            <div class="back-content">
                                <h4><?php echo htmlspecialchars($work['title']); ?></h4>
                                <p><?php echo htmlspecialchars($work['description']); ?></p>
                                <span class="btn-text">View Detail &rarr;</span>
                            </div>
                        </div>
                        
                    </a>
                </article>
                
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>