<?php
require 'auth.php';
require_login(); // ログイン必須
require_once 'header.php';

$msg = "";

// アップロード処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    // 許可する拡張子
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($ext, $allowed)) {
        // ファイル名衝突防止（日時をつける）
        $filename = date('Ymd_His_') . $file['name'];
        move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename);
        $msg = "画像をアップロードしました。";
    } else {
        $msg = "許可されていないファイル形式です。";
    }
}

// 削除処理
if (isset($_GET['delete'])) {
    $target = UPLOAD_DIR . basename($_GET['delete']);
    if (file_exists($target)) {
        unlink($target);
        $msg = "画像を削除しました。";
    }
}

// 画像一覧取得
$images = glob(UPLOAD_DIR . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
?>

<style>
    .image-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 20px; margin-top: 20px; }
    .image-item { border: 1px solid #ddd; padding: 10px; text-align: center; background: #fff; }
    .image-item img { max-width: 100%; height: 100px; object-fit: cover; }
    .btn-delete { color: red; font-size: 0.8rem; text-decoration: underline; cursor: pointer; }
</style>
</head>


<div class="main-content" style="padding: 20px;">
    <p style="color:green;"><?php echo $msg; ?></p>
    
    <div style="background:#fff; padding:20px; margin-bottom:20px;">
        <h3>新規アップロード</h3>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="image" required>
            <button type="submit">Upload</button>
        </form>
    </div>

    <h3>保存済み画像</h3>
    <div class="image-grid">
        <?php foreach ($images as $img): 
            $filename = basename($img);
        ?>
        <div class="image-item">
            <img src="<?php echo $img; ?>" alt="">
            <p style="font-size:0.7rem; overflow:hidden;"><?php echo $filename; ?></p>
            <a href="?delete=<?php echo $filename; ?>" class="btn-delete" onclick="return confirm('本当に削除しますか？');">削除</a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>