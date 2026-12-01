<?php
// admin/hero_settings.php
$page_title = 'Hero Settings';
require_once __DIR__ . '/header.php';

$hero_file = __DIR__ . '/data/portfolio/hero.json';
$hero_data = file_exists($hero_file) ? json_decode(file_get_contents($hero_file), true) : ['type' => 'image', 'media' => ['assets/images/bright_horizon.jpg']];

$type = $hero_data['type'] ?? 'image';
$media = $hero_data['media'] ?? [];
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Portfolio Hero Settings</h2>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alert alert-success">設定を保存しました。</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="hero_upload.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold">表示タイプ (Display Type)</label>
                    <div class="d-flex gap-4">
                        <div class="custom-control custom-radio custom-control-inline mr-3">
                            <input type="radio" id="typeImage" name="hero_type" class="custom-control-input" value="image" <?php echo $type === 'image' ? 'checked' : ''; ?> onchange="toggleInputs()">
                            <label class="custom-control-label" for="typeImage">単一画像 (Image)</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline mr-3">
                            <input type="radio" id="typeSlideshow" name="hero_type" class="custom-control-input" value="slideshow" <?php echo $type === 'slideshow' ? 'checked' : ''; ?> onchange="toggleInputs()">
                            <label class="custom-control-label" for="typeSlideshow">スライドショー (Slideshow)</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="typeVideo" name="hero_type" class="custom-control-input" value="video" <?php echo $type === 'video' ? 'checked' : ''; ?> onchange="toggleInputs()">
                            <label class="custom-control-label" for="typeVideo">動画 (Video - MP4)</label>
                        </div>
                    </div>
                </div>

                <!-- 単一画像アップロード -->
                <div id="inputImage" class="form-group bg-light p-3 rounded" style="display: <?php echo $type === 'image' ? 'block' : 'none'; ?>;">
                    <label>画像をアップロード (Upload Image)</label>
                    <input type="file" name="hero_image" class="form-control-file mb-2" accept="image/jpeg, image/png, image/webp">
                    <small class="text-muted">※新しいファイルをアップロードすると上書きされます。</small>
                    <?php if ($type === 'image' && !empty($media)): ?>
                        <div class="mt-2">
                            <strong>現在の画像:</strong><br>
                            <img src="../<?php echo htmlspecialchars($media[0]); ?>" alt="Current Hero" style="max-height: 150px; border-radius: 4px; margin-top:10px;">
                        </div>
                    <?php endif; ?>
                </div>

                <!-- スライドショーアップロード -->
                <div id="inputSlideshow" class="form-group bg-light p-3 rounded" style="display: <?php echo $type === 'slideshow' ? 'block' : 'none'; ?>;">
                    <label>スライドショー画像をアップロード (Upload Slideshow Images - 複数選択可)</label>
                    <input type="file" name="hero_slideshow[]" class="form-control-file mb-2" accept="image/jpeg, image/png, image/webp" multiple>
                    <small class="text-muted">※新しくアップロードすると、現在のスライドショー画像はすべて置き換わります。</small>
                    <?php if ($type === 'slideshow' && !empty($media)): ?>
                        <div class="mt-2">
                            <strong>現在の画像 (<?php echo count($media); ?>枚):</strong><br>
                            <div class="d-flex" style="gap:10px; flex-wrap:wrap; margin-top:10px;">
                            <?php foreach($media as $img): ?>
                                <img src="../<?php echo htmlspecialchars($img); ?>" alt="Slide" style="max-height: 80px; border-radius: 4px;">
                            <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 動画アップロード -->
                <div id="inputVideo" class="form-group bg-light p-3 rounded" style="display: <?php echo $type === 'video' ? 'block' : 'none'; ?>;">
                    <label>動画をアップロード (Upload MP4 Video)</label>
                    <input type="file" name="hero_video" class="form-control-file mb-2" accept="video/mp4, video/webm">
                    <small class="text-muted">※10MB以下の軽量なループ動画を推奨します。音声はミュートされます。</small>
                    <?php if ($type === 'video' && !empty($media)): ?>
                        <div class="mt-2">
                            <strong>現在の動画:</strong><br>
                            <video src="../<?php echo htmlspecialchars($media[0]); ?>" autoplay loop muted playsinline style="max-height: 150px; border-radius: 4px; margin-top:10px;"></video>
                        </div>
                    <?php endif; ?>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save"></i> 設定を保存</button>

            </form>
        </div>
    </div>
</div>

<script>
function toggleInputs() {
    var type = document.querySelector('input[name="hero_type"]:checked').value;
    document.getElementById('inputImage').style.display = (type === 'image') ? 'block' : 'none';
    document.getElementById('inputSlideshow').style.display = (type === 'slideshow') ? 'block' : 'none';
    document.getElementById('inputVideo').style.display = (type === 'video') ? 'block' : 'none';
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
