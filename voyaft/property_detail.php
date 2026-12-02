<?php
$page_title = "物件詳細 | Virtual Tours";
require_once 'includes/header.php';

require_once dirname(__DIR__) . '/config/paths.php';
$json_file = PORTFOLIO_DATA_DIR . '/3d_models.json';
$models = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];
$id = $_GET['id'] ?? null;
$property = null;

if ($id) {
    foreach ($models as $m) {
        if ($m['id'] === $id) {
            $property = $m;
            break;
        }
    }
}

// idがない、または見つからない場合は最新のものを表示
if (!$property && !empty($models)) {
    $property = end($models);
}

if (!$property) {
    echo "<div style='padding:150px 20px; text-align:center;'><h3>物件データが見つかりません。</h3></div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<style>
.property-header {
    background: #1a1a24;
    color: #fff;
    padding: 120px 0 60px;
    text-align: center;
}
.property-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 60px 20px;
}
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 50px;
}
.gallery-item {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.gallery-item:hover {
    transform: scale(1.02);
}
.property-info {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    margin-bottom: 50px;
    border-top: 5px solid #d4af37;
}
.property-title {
    font-size: 2.2rem;
    font-weight: bold;
    margin-bottom: 25px;
    color: #222;
}
.property-desc {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #444;
    white-space: pre-wrap;
}
.btn-3d {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    max-width: 450px;
    margin: 0 auto;
    padding: 20px;
    background: linear-gradient(135deg, #d4af37, #aa7c11);
    color: #fff;
    text-align: center;
    font-size: 1.3rem;
    font-weight: bold;
    border-radius: 50px;
    text-decoration: none;
    box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
    transition: all 0.3s ease;
}
.btn-3d:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 25px rgba(212, 175, 55, 0.4);
    color: #fff;
    text-decoration: none;
}
.btn-3d svg {
    margin-right: 15px;
    width: 24px;
    height: 24px;
}
</style>

<div class="property-header">
    <div class="container">
        <h1><?php echo htmlspecialchars($property['title']); ?></h1>
        <p style="color:#d4af37; font-weight:bold; letter-spacing:2px;">Premium Virtual Tour</p>
    </div>
</div>

<div class="property-container">
    
    <div class="property-info">
        <h2 class="property-title">物件詳細</h2>
        <div class="property-desc"><?php echo htmlspecialchars($property['description']); ?></div>
    </div>

    <?php if(!empty($property['photos'])): ?>
    <h3 style="margin-bottom: 20px; font-weight:bold; color:#222;">フォトギャラリー</h3>
    <div class="gallery-grid">
        <?php foreach($property['photos'] as $photo): ?>
            <img src="assets/images/<?php echo htmlspecialchars($photo); ?>" class="gallery-item" alt="物件写真">
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if(!empty($property['glb_file'])): ?>
    <div style="margin-top: 60px; text-align:center;">
        <a href="3d-space-viewer/index.html?id=<?php echo htmlspecialchars($property['id']); ?>" class="btn-3d">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            3Dバーチャル内見をはじめる
        </a>
        <p style="margin-top:15px; color:#777; font-size:0.95rem;">※専用の高画質3D空間へ移動します</p>
    </div>
    <?php else: ?>
    <div style="margin-top: 60px; text-align:center; padding: 30px; background:#f9f9f9; border-radius:10px;">
        <p style="color:#666;">現在、3Dデータは準備中です。</p>
    </div>
    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>
