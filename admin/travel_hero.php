<?php
// admin/travel_hero.php

// 1. ログイン認証
require_once 'auth.php';
require_login();

$page_title = 'Travel Hero Manager';
require_once 'header.php'; 

// 設定
$json_file = __DIR__ . '/data/travel/hero.json';
// 保存先: travel/assets/images/hero/
$upload_dir = dirname(__DIR__) . '/travel/assets/images/hero/';
$upload_url_base = '../travel/assets/images/hero/';

// ディレクトリ作成
if (!file_exists(dirname($json_file))) mkdir(dirname($json_file), 0777, true);
if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);

// 読み込み
$data = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];

// --- POST処理 ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $type = $_POST['type'];
        $url = $_POST['url'] ?? '';

        // アップロード判定
        // typeがvideoなら hero_video、imageなら hero_file を見る
        $file_key = ($type === 'video') ? 'hero_video' : 'hero_file';

        // ファイルが送信されているか確認
        if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] !== UPLOAD_ERR_NO_FILE) {
            
            // エラーチェック
            if ($_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES[$file_key]['tmp_name'];
                $name = basename($_FILES[$file_key]['name']);
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                
                // 接頭辞
                $prefix = ($type === 'video') ? 'hero_vid_' : 'hero_img_';
                $new_name = uniqid($prefix) . '.' . $ext;
                
                // 移動実行
                if (move_uploaded_file($tmp_name, $upload_dir . $new_name)) {
                    $url = $upload_url_base . $new_name;
                } else {
                    echo "<script>alert('ファイルの移動に失敗しました。フォルダの書き込み権限を確認してください。');</script>";
                }
            } elseif ($_FILES[$file_key]['error'] === UPLOAD_ERR_INI_SIZE) {
                // 容量オーバーエラー
                echo "<script>alert('エラー: ファイルサイズが大きすぎます。php.iniの upload_max_filesize を確認してください。');</script>";
            } else {
                echo "<script>alert('アップロードエラーが発生しました。Error Code: " . $_FILES[$file_key]['error'] . "');</script>";
            }
        }

        // URLがあれば保存（URL手入力 または アップロード成功時）
        if ($url) {
            $newItem = [
                'id' => uniqid(),
                'type' => $type,
                'url' => $url
            ];
            $data[] = $newItem;
            file_put_contents($json_file, json_encode($data));
        }
    } elseif ($action === 'delete') {
        $target_id = $_POST['id'];
        
        // ファイル実体削除
        foreach ($data as $item) {
            if ($item['id'] === $target_id) {
                $filepath = str_replace($upload_url_base, $upload_dir, $item['url']);
                if (file_exists($filepath)) @unlink($filepath);
            }
        }

        $data = array_filter($data, fn($i) => $i['id'] !== $target_id);
        file_put_contents($json_file, json_encode(array_values($data)));
    }

    echo "<script>location.href='travel_hero.php';</script>";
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
        <h6 class="m-0 font-weight-bold text-primary">Add Hero Content</h6>
    </div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Content Type</label>
                        <select name="type" class="form-control" id="contentType" onchange="toggleInput()">
                            <option value="image">Image</option>
                            <option value="video">Video</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-7">
                    <div class="form-group" id="inputImage">
                        <label>Image File</label>
                        <div class="custom-file">
                            <input type="file" name="hero_file" class="custom-file-input" id="heroFile" accept="image/*">
                            <label class="custom-file-label" for="heroFile">Choose image...</label>
                        </div>
                    </div>
                    
                    <div class="form-group" id="inputVideo" style="display:none;">
                        <label>Video File (MP4)</label>
                        <div class="custom-file">
                            <input type="file" name="hero_video" class="custom-file-input" id="heroVideo" accept="video/mp4,video/webm">
                            <label class="custom-file-label" for="heroVideo">Choose video...</label>
                        </div>
                        <small class="text-muted">Or enter URL manually:</small>
                        <input type="text" name="url" class="form-control mt-2" placeholder="https://... (Optional)">
                    </div>
                </div>

                <div class="col-md-2 d-flex align-items-center">
                    <button type="submit" class="btn btn-primary btn-block mt-3">Add</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <?php foreach ($data as $item): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div style="height:200px; overflow:hidden; background:#000; display:flex; align-items:center; justify-content:center;">
                <?php if ($item['type'] === 'video'): ?>
                    <video src="<?php echo htmlspecialchars($item['url']); ?>" style="width:100%; height:100%; object-fit:cover;" controls></video>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars($item['url']); ?>" style="width:100%; height:100%; object-fit:cover;">
                <?php endif; ?>
            </div>
            <div class="card-body text-center">
                <span class="badge badge-<?php echo $item['type'] === 'video' ? 'danger' : 'success'; ?> mb-2">
                    <?php echo $item['type']; ?>
                </span>
                
                <form method="post" class="d-inline" onsubmit="return confirm('削除しますか？');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'footer.php'; ?>

<script>
$(document).ready(function() {
    // ファイル名表示
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        if(fileName){
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        }
    });
});

function toggleInput() {
    var type = document.getElementById('contentType').value;
    if (type === 'image') {
        document.getElementById('inputImage').style.display = 'block';
        document.getElementById('inputVideo').style.display = 'none';
    } else {
        document.getElementById('inputImage').style.display = 'none';
        document.getElementById('inputVideo').style.display = 'block';
    }
}
</script>