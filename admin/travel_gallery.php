<?php
// admin/travel_gallery.php

// 1. ログイン認証
require_once 'auth.php';
require_login();

$page_title = 'Travel Gallery Manager';
require_once 'header.php';

// 設定
$json_file = __DIR__ . '/data/travel/gallery.json';
$upload_dir = dirname(__DIR__) . '/travel/assets/images/gallery/';
$upload_url_base = '../travel/assets/images/gallery/';

// ディレクトリ作成
if (!file_exists(dirname($json_file))) mkdir(dirname($json_file), 0777, true);
if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);

// 読み込み
$data = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];

// --- POST処理 ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $text = $_POST['text'] ?? '';
        $url = '';

        // 画像アップロード
        if (isset($_FILES['gallery_file']) && $_FILES['gallery_file']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['gallery_file']['tmp_name'];
            $name = basename($_FILES['gallery_file']['name']);
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $new_name = uniqid('gal_') . '.' . $ext;
            
            if (move_uploaded_file($tmp_name, $upload_dir . $new_name)) {
                $url = $upload_url_base . $new_name;
            }
        } elseif (!empty($_POST['image_url'])) {
            $url = $_POST['image_url'];
        }

        if ($url) {
            $newItem = [
                'id' => uniqid(),
                'image' => $url,
                'text' => $text
            ];
            array_unshift($data, $newItem); 
            file_put_contents($json_file, json_encode($data));
        }

    } elseif ($action === 'delete') {
        $target_id = $_POST['id'];
        
        foreach ($data as $item) {
            if ($item['id'] === $target_id) {
                $filepath = str_replace($upload_url_base, $upload_dir, $item['image']);
                if (file_exists($filepath)) @unlink($filepath);
            }
        }

        $data = array_filter($data, fn($i) => $i['id'] !== $target_id);
        file_put_contents($json_file, json_encode(array_values($data)));
    }
    
    echo "<script>location.href='travel_gallery.php';</script>";
    exit;
}
?>

<style>
    @media (min-width: 768px) {
        .main-content { margin-left: 250px; padding: 30px; }
    }
</style>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Add Photo to Gallery</h6>
    </div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Select Image</label>
                        <div class="custom-file">
                            <input type="file" name="gallery_file" class="custom-file-input" id="galFile" accept="image/*">
                            <label class="custom-file-label" for="galFile">Choose file...</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Description (Hover Text)</label>
                        <textarea name="text" class="form-control" rows="3" required placeholder="場所や思い出など..."></textarea>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary px-5">Post Photo</button>
        </form>
    </div>
</div>

<div class="card-columns">
    <?php foreach ($data as $item): ?>
    <div class="card">
        <img src="<?php echo htmlspecialchars($item['image']); ?>" class="card-img-top" alt="img" style="max-height:300px; object-fit:cover;">
        <div class="card-body">
            <p class="card-text small"><?php echo nl2br(htmlspecialchars($item['text'])); ?></p>
            <form method="post" onsubmit="return confirm('削除しますか？');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                <button class="btn btn-sm btn-outline-danger btn-block">Delete</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'footer.php'; ?>

<script>
$(document).ready(function() {
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        if(fileName){
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        }
    });
});
</script>