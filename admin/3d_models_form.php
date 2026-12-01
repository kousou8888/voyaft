<?php
require_once 'auth.php';
require_login();
require_once 'header.php';

$json_file = __DIR__ . '/data/portfolio/3d_models.json';
$models = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];

$id = isset($_GET['id']) ? $_GET['id'] : null;
$model_data = null;
$msg = "";

if ($id) {
    foreach ($models as $m) {
        if ($m['id'] === $id) {
            $model_data = $m;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $brightness = $_POST['brightness'] ?? 4.5;
    $photos = $model_data['photos'] ?? [];
    $glb_file = $model_data['glb_file'] ?? '';

    // Handle GLB Upload
    if (isset($_FILES['glb_file']) && $_FILES['glb_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['glb_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext === 'glb') {
            $filename = date('Ymd_His_') . 'model.glb';
            $target_dir = '../assets/models/';
            
            // ディレクトリが存在しない場合は自動作成
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            if (move_uploaded_file($file['tmp_name'], $target_dir . $filename)) {
                $glb_file = $filename;
            } else {
                $msg = "3Dモデルの保存に失敗しました。サーバーの assets/models/ フォルダの書き込み権限をご確認ください。";
            }
        } else {
            $msg = "3Dモデルは .glb 形式のみ許可されています。";
        }
    }

    // Handle Photos Upload (Multiple)
    if (isset($_FILES['photos'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $count = count($_FILES['photos']['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed)) {
                    $filename = date('Ymd_His_') . uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['photos']['tmp_name'][$i], UPLOAD_DIR . $filename);
                    $photos[] = $filename; // Add to existing photos
                }
            }
        }
    }

    // Save Data
    if (empty($msg)) {
        $new_data = [
            'id' => $id ? $id : uniqid('3d_'),
            'title' => $title,
            'description' => $description,
            'brightness' => (float)$brightness,
            'glb_file' => $glb_file,
            'photos' => $photos
        ];

        if ($id) {
            // Update
            foreach ($models as $key => $m) {
                if ($m['id'] === $id) {
                    $models[$key] = $new_data;
                }
            }
        } else {
            // Create
            $models[] = $new_data;
        }

        file_put_contents($json_file, json_encode($models, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        header("Location: 3d_models.php?msg=" . ($id ? 'updated' : 'added'));
        exit;
    }
}
?>

<div class="main-content" style="padding: 30px;">
    <h2><?php echo $id ? 'Edit' : 'Add New'; ?> 3D Property</h2>
    
    <?php if($msg): ?>
        <div class="alert alert-danger"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="bg-white p-4 border rounded shadow-sm">
        <div class="form-group">
            <label>物件名 (Title)</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($model_data['title'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>詳細情報 (Description)</label>
            <textarea name="description" class="form-control" rows="5"><?php echo htmlspecialchars($model_data['description'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label>明るさ (Brightness) : <strong id="bright-val" class="text-primary"><?php echo htmlspecialchars($model_data['brightness'] ?? '4.5'); ?></strong></label>
            <input type="range" name="brightness" class="form-control-range" min="0" max="10" step="0.1" 
                   value="<?php echo htmlspecialchars($model_data['brightness'] ?? '4.5'); ?>" 
                   oninput="document.getElementById('bright-val').innerText = this.value">
            <small class="form-text text-muted">※通常は 4.5 前後が最適です。暗い場合は数値を上げてください。</small>
        </div>

        <hr>

        <div class="form-group">
            <label>3Dモデル (.glbファイル)</label><br>
            <?php if(!empty($model_data['glb_file'])): ?>
                <div class="mb-2"><span class="badge badge-success">登録中: <?php echo htmlspecialchars($model_data['glb_file']); ?></span></div>
            <?php endif; ?>
            <input type="file" name="glb_file" class="form-control-file" accept=".glb">
            <small class="form-text text-muted">※新しく上書きする場合のみファイルを選択してください（最大アップロード容量にご注意ください）</small>
        </div>

        <hr>

        <div class="form-group">
            <label>関連写真 (複数選択可能)</label><br>
            <?php if(!empty($model_data['photos'])): ?>
                <div class="d-flex flex-wrap mb-3 p-3 bg-light rounded">
                <?php foreach($model_data['photos'] as $photo): ?>
                    <div style="margin-right:10px; margin-bottom:10px; text-align:center;">
                        <img src="../assets/images/<?php echo htmlspecialchars($photo); ?>" style="width:120px; height:120px; object-fit:cover; border-radius:8px; border:2px solid #ddd;"><br>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <input type="file" name="photos[]" class="form-control-file" accept="image/*" multiple>
            <small class="form-text text-muted">※複数選択可能です。既存の写真に新しく追加されます。</small>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> 保存する</button>
            <a href="3d_models.php" class="btn btn-secondary btn-lg ml-2">キャンセル</a>
        </div>
    </form>
</div>

<?php require_once 'footer.php'; ?>
