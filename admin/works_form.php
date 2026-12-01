<?php
require 'auth.php';
require_login();

$jsonFile = __DIR__ . '/data/portfolio/works.json';
$works = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];
if (!$works) $works = [];

// サーバー内の画像一覧を取得
$images = glob(UPLOAD_DIR . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
$imageList = [];
foreach ($images as $img) {
    $imageList[] = 'assets/images/' . basename($img);
}

// データ取得・初期化
$id = isset($_GET['id']) ? $_GET['id'] : null;
$data = [
    'id' => uniqid(),
    'title' => '',
    'category' => '',
    'image' => '', // メインサムネイル
    'url' => '',
    'description' => '',
    'detail_text' => '',
    'tech_stack' => '',
    'role' => '',
    // ★追加: モックアップ用画像フィールド初期化
    'mockup_pc_image' => '', 
    'mockup_sp_image' => '',
    'gallery' => [],
    'show_on_top' => true,
    'updated_at' => time()
];

if ($id) {
    foreach ($works as $work) {
        if (isset($work['id']) && $work['id'] == $id) {
            $data = array_merge($data, $work);
            break;
        }
    }
}

// 保存処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST;

    $upload_dir = __DIR__ . '/../assets/images/portfolio/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    // 画像アップロード処理ヘルパー
    $handleUpload = function($fileKey) use ($upload_dir) {
        if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION);
            $filename = uniqid('img_') . '.' . $ext;
            if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $upload_dir . $filename)) {
                return 'assets/images/portfolio/' . $filename;
            }
        }
        return false;
    };

    // 古い画像の削除ヘルパー
    $deleteOldFile = function($old_path) {
        if (!empty($old_path) && strpos($old_path, 'assets/images/portfolio/') !== false) {
            $full_path = __DIR__ . '/../' . ltrim($old_path, '/');
            if (file_exists($full_path)) unlink($full_path);
        }
    };

    // メイン画像
    if (isset($_POST['delete_main'])) {
        $input['image'] = '';
        $deleteOldFile($_POST['old_main'] ?? '');
    } else {
        $uploaded = $handleUpload('upload_main');
        if ($uploaded) $deleteOldFile($_POST['old_main'] ?? '');
        $input['image'] = $uploaded ? $uploaded : ($_POST['old_main'] ?? '');
    }

    // PCモックアップ画像
    if (isset($_POST['delete_pc'])) {
        $input['mockup_pc_image'] = '';
        $deleteOldFile($_POST['old_pc'] ?? '');
    } else {
        $uploaded = $handleUpload('upload_pc');
        if ($uploaded) $deleteOldFile($_POST['old_pc'] ?? '');
        $input['mockup_pc_image'] = $uploaded ? $uploaded : ($_POST['old_pc'] ?? '');
    }

    // SPモックアップ画像
    if (isset($_POST['delete_sp'])) {
        $input['mockup_sp_image'] = '';
        $deleteOldFile($_POST['old_sp'] ?? '');
    } else {
        $uploaded = $handleUpload('upload_sp');
        if ($uploaded) $deleteOldFile($_POST['old_sp'] ?? '');
        $input['mockup_sp_image'] = $uploaded ? $uploaded : ($_POST['old_sp'] ?? '');
    }

    // ★ギャラリーデータの整形とアップロード処理
    $galleryData = [];
    if (isset($_POST['old_gallery'])) {
        for ($i = 0; $i < count($_POST['old_gallery']); $i++) {
            // 削除フラグがあればスキップ
            if (isset($_POST['delete_gallery'][$i])) {
                $deleteOldFile($_POST['old_gallery'][$i] ?? '');
                continue;
            }
            
            // 新規アップロードがあれば置換、なければ古いまま
            $imagePath = $_POST['old_gallery'][$i];
            if (isset($_FILES['upload_gallery']['error'][$i]) && $_FILES['upload_gallery']['error'][$i] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['upload_gallery']['name'][$i], PATHINFO_EXTENSION);
                $filename = uniqid('gal_') . '.' . $ext;
                if (move_uploaded_file($_FILES['upload_gallery']['tmp_name'][$i], $upload_dir . $filename)) {
                    $deleteOldFile($_POST['old_gallery'][$i] ?? '');
                    $imagePath = 'assets/images/portfolio/' . $filename;
                }
            }
            
            if (!empty($imagePath)) {
                $galleryData[] = [
                    'image' => $imagePath,
                    'caption' => $_POST['gallery_captions'][$i] ?? ''
                ];
            }
        }
    }
    $input['gallery'] = $galleryData;

    // 不要なキーを削除
    unset($input['old_main'], $input['delete_main']);
    unset($input['old_pc'], $input['delete_pc']);
    unset($input['old_sp'], $input['delete_sp']);
    unset($input['old_gallery'], $input['delete_gallery'], $input['gallery_captions']);

    // booleanフラグの設定と更新日時の保存
    $input['show_on_top'] = isset($_POST['show_on_top']) ? true : false;
    $input['updated_at'] = time();

    // 保存ロジック（更新 or 新規）
    $isUpdate = false;
    foreach ($works as $key => $work) {
        if ($work['id'] == $input['id']) {
            $works[$key] = $input;
            $isUpdate = true;
            break;
        }
    }
    if (!$isUpdate) $works[] = $input;

    save_json($jsonFile, array_values($works));
    header('Location: works_list.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Work Editor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="sidebar">
        <a href="index.php" class="sidebar-brand">Admin Panel</a>
        <nav class="sidebar-nav">
            <a href="index.php">Dashboard</a>
            <a href="works_list.php" style="background:rgba(255,255,255,0.1);">Works (実績)</a>
            <a href="upload.php">Media (画像)</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">実績の編集 / 追加</h1>
            <a href="works_list.php" class="btn btn-secondary">一覧に戻る</a>
        </div>

        <div class="card">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                
                <div style="background:#f0f8ff; padding:15px; border-radius:8px; margin-bottom:20px; border:1px solid #b0d4f1;">
                    <label style="margin:0; font-weight:bold; display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="checkbox" name="show_on_top" value="1" <?php echo ($data['show_on_top'] ?? true) ? 'checked' : ''; ?> style="width:auto; margin:0;">
                        TOPページに表示する (Show on Top Page)
                    </label>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                    <div>
                        <label>Title (タイトル)</label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($data['title']); ?>" required>
                    </div>
                    <div>
                        <label>Category (カテゴリ)</label>
                        <input type="text" name="category" value="<?php echo htmlspecialchars($data['category']); ?>">
                    </div>
                </div>

                <label>Main Thumbnail (一覧用サムネイル)</label>
                <div style="background:#f9f9f9; padding:15px; border-radius:8px; margin-bottom: 20px; border:1px solid #eee;">
                    <div style="display:flex; gap:20px; align-items:flex-start;">
                        <?php if (!empty($data['image'])): ?>
                            <div>
                                <img src="../<?php echo htmlspecialchars($data['image']); ?>" style="width:120px; height:80px; object-fit: cover; border-radius:4px;">
                                <div style="margin-top:5px;">
                                    <label style="font-size:0.8rem; color:red;"><input type="checkbox" name="delete_main" value="1"> 削除する</label>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div style="flex:1;">
                            <input type="hidden" name="old_main" value="<?php echo htmlspecialchars($data['image']); ?>">
                            <input type="file" name="upload_main" accept="image/*">
                            <p style="font-size:0.8rem; color:#666; margin-top:5px;">新しいファイルを選ぶと上書きされます</p>
                        </div>
                    </div>
                </div>

                <div style="background:#f9f9f9; padding:20px; border-radius:8px; margin-bottom:30px; border:1px solid #eee;">
                    <h3 style="margin-top:0; font-size:1.1rem; border-bottom:1px solid #ddd; padding-bottom:10px; margin-bottom:15px;">Mockup Scroll Images (スクロール表示用)</h3>
                    <p style="font-size:0.85rem; color:#666; margin-bottom:15px;">※PCとSP両方の画像を設定すると、詳細ページでスクロール可能なモックアップが表示されます。</p>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                        <div>
                            <label>PC Scroll Image (縦長)</label>
                            <?php if (!empty($data['mockup_pc_image'])): ?>
                                <div style="margin-bottom:10px;">
                                    <img src="../<?php echo htmlspecialchars($data['mockup_pc_image']); ?>" style="max-width:100%; height:100px; object-fit:contain; background:#ddd;">
                                    <div><label style="font-size:0.8rem; color:red;"><input type="checkbox" name="delete_pc" value="1"> 削除する</label></div>
                                </div>
                            <?php endif; ?>
                            <input type="hidden" name="old_pc" value="<?php echo htmlspecialchars($data['mockup_pc_image'] ?? ''); ?>">
                            <input type="file" name="upload_pc" accept="image/*">
                        </div>

                        <div>
                            <label>SP Scroll Image (縦長)</label>
                            <?php if (!empty($data['mockup_sp_image'])): ?>
                                <div style="margin-bottom:10px;">
                                    <img src="../<?php echo htmlspecialchars($data['mockup_sp_image']); ?>" style="max-width:100%; height:100px; object-fit:contain; background:#ddd;">
                                    <div><label style="font-size:0.8rem; color:red;"><input type="checkbox" name="delete_sp" value="1"> 削除する</label></div>
                                </div>
                            <?php endif; ?>
                            <input type="hidden" name="old_sp" value="<?php echo htmlspecialchars($data['mockup_sp_image'] ?? ''); ?>">
                            <input type="file" name="upload_sp" accept="image/*">
                        </div>
                    </div>
                </div>
                <label>Website URL</label>
                <input type="text" name="url" value="<?php echo htmlspecialchars($data['url']); ?>" placeholder="https://...">

                <label>Short Description (一覧用)</label>
                <textarea name="description" style="height:80px;"><?php echo htmlspecialchars($data['description']); ?></textarea>

                <label>Detail Concept (詳細ページ用)</label>
                <textarea name="detail_text"><?php echo htmlspecialchars($data['detail_text']); ?></textarea>
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                    <div>
                        <label>Tech Stack</label>
                        <input type="text" name="tech_stack" value="<?php echo htmlspecialchars($data['tech_stack']); ?>">
                    </div>
                    <div>
                        <label>Role</label>
                        <input type="text" name="role" value="<?php echo htmlspecialchars($data['role']); ?>">
                    </div>
                </div>

                <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">

                <h3>Detail Gallery (Sub Images)</h3>
                <p style="font-size:0.9rem; color:#666;">モックアップ画像を設定しない場合、または追加で画像を見せたい場合に使用します。</p>
                
                <div id="gallery-container">
                    <?php 
                    if (!empty($data['gallery'])): 
                        foreach ($data['gallery'] as $index => $item): 
                    ?>
                    <div class="gallery-row" style="background:#f9f9f9; padding:15px; border-radius:4px; margin-bottom:10px; border:1px solid #eee; display:flex; gap:20px; align-items:flex-start;">
                        <img src="../<?php echo htmlspecialchars($item['image']); ?>" style="width:100px; height:70px; object-fit:cover; border-radius:4px;">
                        <div style="flex:1;">
                            <input type="hidden" name="old_gallery[]" value="<?php echo htmlspecialchars($item['image']); ?>">
                            <div style="margin-bottom:10px;">
                                <input type="file" name="upload_gallery[]" accept="image/*">
                                <label style="font-size:0.8rem; color:red; margin-left:10px;">
                                    <input type="checkbox" name="delete_gallery[<?php echo $index; ?>]" value="1"> この画像を削除
                                </label>
                            </div>
                            <input type="text" name="gallery_captions[]" value="<?php echo htmlspecialchars($item['caption']); ?>" placeholder="キャプション" style="width:100%;">
                        </div>
                    </div>
                    <?php 
                        endforeach; 
                    endif; 
                    ?>
                </div>
                
                <button type="button" class="btn btn-secondary" onclick="addGalleryRow()">＋ 画像を追加する</button>

                <div style="margin-top:40px; text-align:center;">
                    <button type="submit" class="btn btn-primary" style="width:200px; padding:15px;">保存する</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function addGalleryRow() {
            const container = document.getElementById('gallery-container');
            const index = container.children.length; // 簡易的なインデックス
            
            const html = `
            <div class="gallery-row" style="background:#f9f9f9; padding:15px; border-radius:4px; margin-bottom:10px; border:1px solid #eee; display:flex; gap:20px; align-items:flex-start;">
                <div style="flex:1;">
                    <input type="hidden" name="old_gallery[]" value="">
                    <div style="margin-bottom:10px;">
                        <input type="file" name="upload_gallery[]" accept="image/*">
                        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.gallery-row').remove()" style="margin-left:10px;">枠を削除</button>
                    </div>
                    <input type="text" name="gallery_captions[]" placeholder="キャプション" style="width:100%;">
                </div>
            </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }
    </script>
</body>
</html>