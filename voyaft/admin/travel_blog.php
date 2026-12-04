<?php
// admin/travel_blog.php

// 1. ログイン認証
require_once 'auth.php';
require_login();

// 設定
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$json_file = TRAVEL_DATA_DIR . '/blog.json';
$web_img_base  = '../travel/assets/images/article/'; 
$local_img_dir = dirname(__DIR__) . '/travel/assets/images/article/';

if (!file_exists($local_img_dir)) mkdir($local_img_dir, 0777, true);
if (!file_exists(dirname($json_file))) mkdir(dirname($json_file), 0777, true);

// データ読み込み
$articles = [];
if (file_exists($json_file)) {
    $json = file_get_contents($json_file);
    $articles = json_decode($json, true) ?? [];
}

// ▼▼▼ POST処理 ▼▼▼
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // PHPのエラー表示を一時的にオフ（JSON応答を壊さないため）
    ini_set('display_errors', 0);
    error_reporting(E_ALL);

    $input_json = file_get_contents('php://input');
    $post_data = json_decode($input_json, true);
    if (!$post_data) $post_data = $_POST;

    // A. 記事保存
    if (isset($post_data['action']) && $post_data['action'] === 'save_ajax') {
        while (ob_get_level()) ob_end_clean();
        $id = $post_data['id'];
        if (empty($id)) $id = uniqid();

        $reversed_encoded = $post_data['content'] ?? '';
        $normal_encoded = strrev($reversed_encoded);
        $content = base64_decode($normal_encoded);
        if ($content === false) $content = '';

        $input_data = [
            'id'      => $id,
            'date'    => $post_data['date'],
            'title'   => $post_data['title'],
            'content' => $content,
            'category' => $post_data['category'] ?? 'Travel',
            'thumbnail' => $post_data['thumbnail'] ?? '',
            'is_recommend' => !empty($post_data['is_recommend'])
        ];

        $is_update = false;
        foreach ($articles as $key => $art) {
            if ($art['id'] === $id) {
                $articles[$key] = $input_data;
                $is_update = true;
                break;
            }
        }
        if (!$is_update) array_unshift($articles, $input_data);
        
        file_put_contents($json_file, json_encode(array_values($articles)));
        echo "success";
        exit; 
    }

    // B. 記事削除
    if (isset($post_data['action']) && $post_data['action'] === 'delete') {
        $target_id = $post_data['id'];
        $articles = array_filter($articles, function($item) use ($target_id) {
            return $item['id'] !== $target_id;
        });
        file_put_contents($json_file, json_encode(array_values($articles)));
        echo "<script>location.href='travel_blog.php';</script>";
        exit;
    }

    // C. 画像削除
    if (isset($post_data['action']) && $post_data['action'] === 'delete_image') {
        while (ob_get_level()) ob_end_clean();
        $filename = basename($post_data['filename']);
        $target_path = $local_img_dir . $filename;
        if (file_exists($target_path) && unlink($target_path)) {
            echo "success";
        } else {
            echo "error";
        }
        exit;
    }

    // D. ★画像編集（サーバーサイド切り抜き・リサイズ）
    if (isset($post_data['action']) && $post_data['action'] === 'edit_image') {
        while (ob_get_level()) ob_end_clean();
        
        // メモリ上限を一時的に引き上げ（大きな画像の処理落ちを防ぐ）
        ini_set('memory_limit', '512M');

        $filename = basename($post_data['filename']);
        $path = $local_img_dir . $filename;
        
        if (!file_exists($path)) {
            echo "Error: File not found ($filename)";
            exit;
        }

        // GDライブラリの確認
        if (!extension_loaded('gd')) {
            echo "Error: GD library is not enabled on this server.";
            exit;
        }

        // パラメータ取得 (座標とサイズ)
        $x = intval($post_data['x']);
        $y = intval($post_data['y']);
        $w = intval($post_data['w']);
        $h = intval($post_data['h']);
        $tw = intval($post_data['targetW']); // リサイズ指定幅
        $th = intval($post_data['targetH']); // リサイズ指定高

        // 画像リソース取得
        $info = getimagesize($path);
        if (!$info) { echo "Error: Invalid image file"; exit; }
        $mime = $info['mime'];

        // 画像読み込み
        $src = null;
        switch($mime){
            case 'image/jpeg': $src = @imagecreatefromjpeg($path); break;
            case 'image/png':  $src = @imagecreatefrompng($path); break;
            case 'image/gif':  $src = @imagecreatefromgif($path); break;
            case 'image/webp': $src = @imagecreatefromwebp($path); break;
        }

        if (!$src) {
            echo "Error: Failed to read image. Format may not be supported.";
            exit;
        }

        // 1. 切り抜き (Crop)
        // 範囲指定が画像サイズを超えないように補正（念のため）
        if ($w <= 0 || $h <= 0) {
            echo "Error: Invalid crop dimensions.";
            exit;
        }
        
        $cropped = imagecrop($src, ['x' => $x, 'y' => $y, 'width' => $w, 'height' => $h]);
        if ($cropped === false) { 
            echo "Error: Crop operation failed."; 
            imagedestroy($src);
            exit; 
        }

        // 2. リサイズ (Resize)
        if ($tw > 0 && $th > 0) {
            $resized = imagecreatetruecolor($tw, $th);
            
            // 透過処理 (PNG/GIF/WebP)
            if ($mime == 'image/png' || $mime == 'image/gif' || $mime == 'image/webp') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
                imagefilledrectangle($resized, 0, 0, $tw, $th, $transparent);
            }

            // 再サンプリング
            imagecopyresampled($resized, $cropped, 0, 0, 0, 0, $tw, $th, $w, $h);
            imagedestroy($cropped); // 古いリソース破棄
            $cropped = $resized;    // 入れ替え
        }

        // 3. 上書き保存
        $result = false;
        switch($mime){
            case 'image/jpeg': $result = imagejpeg($cropped, $path, 90); break;
            case 'image/png':  
                imagealphablending($cropped, false);
                imagesavealpha($cropped, true);
                $result = imagepng($cropped, $path, 8); 
                break;
            case 'image/gif':  $result = imagegif($cropped, $path); break;
            case 'image/webp': $result = imagewebp($cropped, $path, 90); break;
        }

        imagedestroy($src);
        imagedestroy($cropped);

        if ($result) {
            // キャッシュ対策パラメータを付けて返す
            echo $web_img_base . $filename . '?t=' . time();
        } else {
            echo "Error: Could not save image. Permission denied?";
        }
        exit;
    }
}

// HTML開始
$page_title = 'Travel Blog Editor';
require_once 'header.php';

// 画像リスト取得
$saved_images = [];
if (is_dir($local_img_dir)) {
    $files = glob($local_img_dir . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
    if ($files) {
        usort($files, function($a, $b) { return filemtime($b) - filemtime($a); });
        foreach ($files as $f) {
            $saved_images[] = $web_img_base . basename($f);
        }
    }
}

// カテゴリ収集
$existing_categories = [];
foreach ($articles as $art) {
    if (!empty($art['category'])) {
        $cats = explode(',', $art['category']);
        foreach ($cats as $c) {
            $trimmed = trim($c);
            if ($trimmed !== '') $existing_categories[] = $trimmed;
        }
    }
}
$existing_categories = array_unique($existing_categories);
sort($existing_categories);

// 編集データ取得
$edit_id = $_GET['edit_id'] ?? null;
$edit_data = null;
if ($edit_id) {
    foreach ($articles as $art) {
        if ($art['id'] === $edit_id) {
            $edit_data = $art;
            break;
        }
    }
}
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<style>
    /* =========================================
       1. 全体レイアウト & 基本設定 (管理画面用)
       ========================================= */
    @media (min-width: 768px) { 
        .main-content { margin-left: 250px; padding: 30px; } 
    }

    /* 画像プレビュー（サイドバー用） */
    .thumb-preview { 
        width: 100%; 
        height: 150px; 
        object-fit: cover; 
        background: #eee; 
        border: 1px solid #ddd; 
        margin-top: 10px; 
        display: block; 
        border-radius: 4px; 
    }

    /* =========================================
       2. エディタ内部のデザイン (blog_detail.phpと統一)
       ========================================= */
    
    /* エディタのベース設定（フォント・行間・色を詳細ページに合わせる） */
    .note-editable {
        line-height: 1.8 !important;
        font-family: "Helvetica Neue", Arial, sans-serif !important; /* var(--font-body)の代用 */
        font-size: 1.05rem !important;
        color: #333 !important;
        padding: 30px !important; /* 詳細ページのpaddingに近い余白 */
    }

    /* --- 見出し --- */
    .note-editable h1, .note-editable h2, .note-editable h3, .note-editable h4 {
        text-transform: none;
        line-height: 1.4;
        margin-top: 30px;
        margin-bottom: 20px;
    }

    /* --- 画像スタイル (詳細ページに合わせる) --- */
    .note-editable img {
        max-width: 100%;
        height: auto;
        border-radius: 4px; /* 角丸 */
        /* margin: 30px auto;  ※エディタでの操作性を考慮しマージンは控えめに設定 */
        margin: 10px auto; 
        display: block;
    }

    /* --- グリッドシステム (詳細ページのCSSを完全移植) --- */
    .note-editable .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -10px;
        margin-left: -10px;
        margin-bottom: 30px;
    }

    /* カラム共通 */
    .note-editable .col-md-6, 
    .note-editable .col-6,
    .note-editable .col-4, 
    .note-editable .col-3 {
        position: relative;
        padding-right: 10px;
        padding-left: 10px;
        box-sizing: border-box;
        margin-bottom: 20px;
    }

    /* グリッド内の画像はマージンなし＆幅100%（詳細ページ仕様） */
    .note-editable .col-md-6 img, 
    .note-editable .col-6 img,
    .note-editable .col-4 img, 
    .note-editable .col-3 img {
        width: 100% !important; 
        margin: 0 !important;
        object-fit: cover;
    }

    /* 幅設定 (PC表示時) */
    .note-editable .col-md-6,
    .note-editable .col-6 { flex: 0 0 50%; max-width: 50%; }
    
    .note-editable .col-4 { flex: 0 0 33.3333%; max-width: 33.3333%; }
    
    .note-editable .col-3 { flex: 0 0 25%; max-width: 25%; }

    /* --- カルーセル (Swiper) の再現 --- */
    .note-editable .swiper {
        width: 100% !important;
        overflow: hidden;
        margin: 30px 0;
        border-radius: 4px;
        background-color: #eee;
    }
    /* エディタ上では横スクロールで擬似的に表示 */
    .note-editable .swiper-wrapper {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        gap: 0; /* 詳細ページはgapなしでスライド */
        padding-bottom: 10px; /* スクロールバー用 */
    }
    .note-editable .swiper-slide {
        min-width: 100%; /* 詳細ページ同様、1枚で100%幅 */
        height: 500px;   /* ★詳細ページと同じ高さに設定 */
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px dashed #ddd; /* エディタ上で境界がわかるように */
    }
    .note-editable .swiper-slide img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        margin: 0 !important;
    }

    /* --- Info Box --- */
    .note-editable .info-box {
        background: #f0f8ff;
        border: 1px solid #b6d4fe;
        border-left: 5px solid #0d6efd;
        padding: 20px;
        margin: 30px 0;
        border-radius: 4px;
        color: #084298;
    }
    .note-editable .info-box h4 { margin-top: 0; font-weight: bold; font-size: 1.1rem; }

    /* --- Spacer --- */
    .note-editable .spacer { display: block; width: 100%; clear: both; border: 1px dashed #ccc; opacity: 0.5; }

    /* =========================================
       3. 編集画面レイアウト (左エディタ・右サイドバー)
       ========================================= */
    .editor-area { position: relative; }
    
    /* Summernoteのツールバー */
    .note-toolbar {
        position: -webkit-sticky;
        position: sticky;
        top: 50px; 
        z-index: 1010;
        background: #f5f5f5;
        border-bottom: 1px solid #ddd;
    }
    .note-fullscreen { z-index: 9999 !important; top: 0 !important; }

    /* 固定ツールバー */
    .sticky-tools-bar {
        position: -webkit-sticky;
        position: sticky;
        top: 0;
        z-index: 1020;
        background: #fff;
        padding: 10px;
        border-bottom: 1px solid #ddd;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 0;
        border-top-left-radius: 4px;
        border-top-right-radius: 4px;
    }

    /* 右サイドバー */
    .settings-sidebar {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #ddd;
        position: -webkit-sticky;
        position: sticky;
        top: 20px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
    }
    .sidebar-group { margin-bottom: 15px; }
    .sidebar-group label { font-weight: bold; font-size: 0.9rem; margin-bottom: 5px; color: #555; }
    .sidebar-group .form-control { font-size: 0.95rem; }
    .btn-save-fixed { width: 100%; padding: 12px; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }

    /* =========================================
       4. モーダル (画像管理)
       ========================================= */
    .image-modal {
        display: none; position: fixed; z-index: 100000; left: 0; top: 0;
        width: 100%; height: 100%; overflow: hidden;
        background-color: rgba(0,0,0,0.6); backdrop-filter: blur(2px);
    }
    .modal-content-lib {
        background-color: #fefefe; 
        margin: 2vh auto;
        padding: 20px;
        border: 1px solid #888; 
        width: 95%; max-width: 900px;
        height: 90vh;
        display: flex; flex-direction: column;
        border-radius: 8px; position: relative; box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .close-lib { position: absolute; top: 10px; right: 15px; font-size: 28px; font-weight: bold; cursor: pointer; color: #aaa; z-index: 10; }
    
    #image-list-container, #image-editor-container { flex: 1; overflow-y: auto; padding: 5px; }
    
    #editor-wrapper { 
        width: 100%; height: 55vh; min-height: 300px;
        background-color: #222; margin-bottom: 15px;
        display: flex; align-items: center; justify-content: center; overflow: hidden;
    }
    #image-to-edit { display: block; max-width: 100%; max-height: 100%; }
    .cropper-container { width: 100% !important; height: 100% !important; }
    
    .editor-controls { display: flex; justify-content: center; align-items: center; gap: 15px; flex-wrap: wrap; background: #f1f3f5; padding: 10px; border-radius: 4px; margin-bottom: 10px; }
    .editor-controls input[type="number"] { width: 80px; padding: 4px; border: 1px solid #ccc; border-radius: 3px; }
    .checkbox-label { display: flex; align-items: center; cursor: pointer; user-select: none; }
    .checkbox-label input { margin-right: 5px; }

    .upload-area { background: #f8f9fa; border: 2px dashed #dee2e6; padding: 20px; text-align: center; margin-bottom: 20px; border-radius: 8px; flex-shrink: 0; }
    .lib-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 15px; margin-top: 20px; }
    .lib-img-item { position: relative; border: 2px solid #eee; cursor: pointer; height: 120px; overflow: hidden; border-radius: 4px; transition: 0.2s; }
    .lib-img-item:hover { border-color: #4e73df; transform: translateY(-2px); box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
    .lib-img-item img { width: 100%; height: 100%; object-fit: cover; }
    .lib-actions { position: absolute; bottom: 0; left: 0; width: 100%; background: rgba(0,0,0,0.7); display: flex; justify-content: space-around; padding: 5px 0; opacity: 0; transition: 0.2s; }
    .lib-img-item:hover .lib-actions { opacity: 1; }
    .lib-action-btn { color: #fff; font-size: 0.85rem; padding: 2px 5px; }
    .lib-action-btn:hover { color: #4e73df; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 text-gray-800"><?php echo $edit_data ? 'Travel Blog 編集' : 'Travel Blog 新規作成'; ?></h1>
    <?php if ($edit_data): ?>
        <a href="travel_blog.php" class="btn btn-sm btn-secondary">一覧に戻る</a>
    <?php endif; ?>
</div>

<form id="articleForm">
    <input type="hidden" id="article_id" value="<?php echo htmlspecialchars($edit_data['id'] ?? ''); ?>">

    <div class="row">
        <div class="col-lg-9 mb-4">
            <div class="card shadow h-100">
                <div class="sticky-tools-bar d-flex justify-content-between align-items-center">
                    <span class="font-weight-bold text-primary"><i class="fas fa-pen-nib"></i> 本文エディタ</span>
                    <button type="button" class="btn btn-info btn-sm" onclick="openImageModal('insert')">
                        <i class="fas fa-plus"></i> 新規画像を挿入
                    </button>
                </div>
                
                <div class="card-body p-0">
                    <textarea id="summernote"><?php echo $edit_data['content'] ?? ''; ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="settings-sidebar shadow-sm">
                <h5 class="mb-3 border-bottom pb-2"><i class="fas fa-cog"></i> 記事設定</h5>

                <div class="sidebar-group">
                    <button type="button" class="btn btn-primary btn-save-fixed" onclick="saveArticleAjax()">
                        <i class="fas fa-save"></i> <?php echo $edit_data ? '変更を保存' : '公開する'; ?>
                    </button>
                </div>

                <hr>

                <div class="sidebar-group">
                    <label>日付</label>
                    <input type="text" id="article_date" class="form-control" value="<?php echo htmlspecialchars($edit_data['date'] ?? date('Y.m.d')); ?>" required>
                </div>

                <div class="sidebar-group">
                    <label>タイトル</label>
                    <input type="text" id="article_title" class="form-control" placeholder="記事タイトル" value="<?php echo htmlspecialchars($edit_data['title'] ?? ''); ?>" required>
                </div>

                <div class="sidebar-group">
                    <label>カテゴリ</label>
                    <input type="text" id="category" class="form-control" list="category-list" 
                           placeholder="例: Hotel" 
                           value="<?php echo htmlspecialchars($edit_data['category'] ?? ''); ?>">
                    <datalist id="category-list">
                        <?php foreach($existing_categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>

                <div class="sidebar-group">
                    <label>サムネイル (一覧用)</label>
                    <div class="mb-2">
                        <?php $thumbUrl = $edit_data['thumbnail'] ?? ''; ?>
                        <img src="<?php echo $thumbUrl ?: 'https://via.placeholder.com/300x200?text=No+Image'; ?>" id="thumb-preview" class="thumb-preview" onclick="openImageModal('thumbnail')" style="cursor:pointer;" title="クリックして変更">
                    </div>
                    <div class="input-group input-group-sm">
                        <input type="text" id="thumbnail" class="form-control" placeholder="URL" value="<?php echo htmlspecialchars($edit_data['thumbnail'] ?? ''); ?>">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" onclick="openImageModal('thumbnail')">選択</button>
                        </div>
                    </div>
                </div>

                <div class="sidebar-group bg-white p-2 border rounded">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_recommend" value="1" <?php echo !empty($edit_data['is_recommend']) ? 'checked' : ''; ?>>
                        <label class="form-check-label text-warning font-weight-bold" style="cursor:pointer;" for="is_recommend">
                            <i class="fas fa-star"></i> おすすめ記事
                        </label>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>

<div class="card shadow mt-5">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">記事一覧</h6>
    </div>
    <div class="card-body">
        <div class="list-group">
            <?php foreach ($articles as $art): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted"><?php echo htmlspecialchars($art['date']); ?></small>
                        <h5 class="mb-1"><?php echo htmlspecialchars($art['title']); ?></h5>
                        <span class="badge badge-secondary"><?php echo htmlspecialchars($art['category'] ?? 'Travel'); ?></span>
                        <?php if(!empty($art['thumbnail'])): ?>
                            <span class="badge badge-info">サムネあり</span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <a href="travel_blog.php?edit_id=<?php echo $art['id']; ?>" class="btn btn-sm btn-primary">編集</a>
                        <form method="post" onsubmit="return confirm('削除しますか？');" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $art['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">削除</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div id="image-modal" class="image-modal" style="display: none;">
    <div class="modal-content-lib">
        <span class="close-lib" onclick="closeImageModal()">&times;</span>
        <h4 id="modal-title">画像管理</h4>
        
        <div id="image-editor-container" style="display:none;">
            <div id="editor-wrapper">
                <img id="image-to-edit" src="" style="max-width:100%; display:block;">
            </div>
            <div class="editor-controls">
                <label>幅(px): <input type="number" id="edit-width"></label>
                <label>高さ(px): <input type="number" id="edit-height"></label>
                <label class="checkbox-label">
                    <input type="checkbox" id="lock-ratio"> 縦横比を固定
                </label>
            </div>
            <div class="mt-3 text-center">
                <button class="btn btn-secondary mr-2" onclick="cancelEdit()">キャンセル</button>
                <button class="btn btn-primary" onclick="saveEditedImage()">編集を保存 (上書き)</button>
            </div>
        </div>

        <div id="image-list-container">
            <div class="upload-area">
                <h5><i class="fas fa-cloud-upload-alt"></i> 新しい画像をアップロード</h5>
                <input type="file" id="new-image-upload" class="form-control-file" style="max-width:300px; margin:10px auto;">
                <p class="text-muted small mt-2">選択すると自動的にアップロードされ、選択/置換されます。</p>
            </div>
            <hr>
            <h5>保存済み画像から選択 (ホバーで編集・削除)</h5>
            <div class="lib-grid">
                <?php if(empty($saved_images)): ?>
                    <p>保存されている画像はありません。</p>
                <?php else: ?>
                    <?php foreach($saved_images as $img_url): ?>
                        <div class="lib-img-item">
                            <img src="<?php echo $img_url; ?>" loading="lazy" onclick="selectImage('<?php echo $img_url; ?>')">
                            <div class="lib-actions">
                                <span class="lib-action-btn" onclick="startEditImage('<?php echo $img_url; ?>')">
                                    <i class="fas fa-crop-alt"></i> 編集
                                </span>
                                <span class="lib-action-btn" onclick="deleteImage(event, '<?php echo basename($img_url); ?>')">
                                    <i class="fas fa-trash"></i> 削除
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div id="gallery-settings-modal" class="image-modal" style="display: none;">
    <div class="modal-content-lib" style="max-width:400px;">
        <span class="close-lib" onclick="$('#gallery-settings-modal').hide()">&times;</span>
        <h4 id="gallery-modal-title">ギャラリー設定</h4>
        
        <div id="gallery-insert-mode">
            <div class="form-group mt-3">
                <label>列数（横並びの数）</label>
                <select id="gallery-cols" class="form-control">
                    <option value="2">2枚 (50%)</option>
                    <option value="3" selected>3枚 (33%)</option>
                    <option value="4">4枚 (25%)</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>画像の高さ (px)</label>
            <input type="number" id="gallery-height" class="form-control" value="200" step="10">
        </div>
        <div id="gallery-edit-actions" style="display:none;">
            <button type="button" class="btn btn-info btn-block mb-3" onclick="addGalleryImage()">
                <i class="fas fa-plus"></i> 画像枠を追加する
            </button>
            <hr>
        </div>
        <button type="button" class="btn btn-primary btn-block" onclick="applyGallerySettings()">適用</button>
    </div>
</div>

<?php require_once 'footer.php'; ?>

<script>
// --- グローバル変数 ---
var $latestClickedImage = null; 
var currentMode = 'insert';     
var $targetImage = null;
var $targetRow = null;
var cropper = null;
var currentEditUrl = '';

$(document).ready(function() {
    // 画像クリック時の選択処理
    $(document).on('mousedown', '.note-editable img', function(e) {
        $latestClickedImage = $(this);
        $('.note-editable img').css({'outline': 'none'});
        $(this).css({'outline': '3px solid #4e73df'});
        // 選択状態を維持
        setTimeout(function(){ $('#summernote').summernote('editor.saveRange'); }, 50);
    });

    // 画像以外をクリックしたら選択解除
    $(document).on('mousedown', '.note-editable', function(e) {
        if (!$(e.target).is('img')) { $('.note-editable img').css({'outline': 'none'}); }
    });

    // --- カスタムボタン定義（★スクロール対策済み） ---

    // 1. 画像置換
    var ReplaceImageButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-sync-alt"/> <b>画像を置換</b>',
            tooltip: '画像を置換',
            click: function () {
                var scrollPos = $(window).scrollTop(); // ★位置記憶
                if ($latestClickedImage && $latestClickedImage.length) {
                    $targetImage = $latestClickedImage;
                    openImageModal('replace');
                } else {
                    alert("画像をクリックしてから押してください。");
                }
                $(window).scrollTop(scrollPos); // ★位置復帰
            }
        }).render();
    }

    // 2. ギャラリー設定
    var EditGalleryButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-th-large"/> ギャラリー設定',
            tooltip: '横並び設定',
            click: function () {
                var scrollPos = $(window).scrollTop(); // ★位置記憶
                if ($latestClickedImage && $latestClickedImage.length) {
                    var $row = $latestClickedImage.closest('.row');
                    if ($row.length > 0) openGallerySettings($row);
                    else alert("これはギャラリー画像ではありません。");
                } else {
                    alert("画像をクリックしてください。");
                }
                $(window).scrollTop(scrollPos); // ★位置復帰
            }
        }).render();
    }

    // 3. スライド追加
    var AddSlideButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-plus-square"/> スライド追加',
            click: function () {
                var scrollPos = $(window).scrollTop(); // ★位置記憶
                if (!$latestClickedImage) return;
                var $currentSlide = $latestClickedImage.closest('.swiper-slide');
                if ($currentSlide.length > 0) {
                    var $newSlide = $currentSlide.clone();
                    $newSlide.find('img').attr('src', 'https://via.placeholder.com/800x450/ccc/999?text=New+Slide');
                    $currentSlide.after($newSlide);
                }
                $(window).scrollTop(scrollPos); // ★位置復帰
            }
        }).render();
    }

    // 4. スライド削除
    var RemoveSlideButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-minus-square" style="color:red;"/> 削除',
            click: function () {
                var scrollPos = $(window).scrollTop(); // ★位置記憶
                if (!$latestClickedImage) return;
                var $currentSlide = $latestClickedImage.closest('.swiper-slide');
                if ($currentSlide.length > 0) {
                    if ($currentSlide.siblings('.swiper-slide').length === 0) {
                        alert('最後の1枚は削除不可'); return;
                    }
                    if(confirm('スライドを削除しますか？')) {
                        $currentSlide.remove();
                        $latestClickedImage = null;
                    }
                }
                $(window).scrollTop(scrollPos); // ★位置復帰
            }
        }).render();
    }

    // 5. Info Box
    var InfoBoxButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-info-circle"/> Info',
            click: function () {
                var scrollPos = $(window).scrollTop();
                var html = `<div class="info-box"><h4><i class="fa fa-map-marker-alt"></i> Point</h4><p>テキスト...</p></div><p><br></p>`;
                context.invoke('editor.pasteHTML', html);
                $(window).scrollTop(scrollPos);
            }
        }).render();
    }

    // 6. ギャラリー挿入
    var InsertGalleryButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-images"/> 横並び',
            click: function () {
                var scrollPos = $(window).scrollTop();
                openGallerySettings(null);
                // モーダルが開くのでスクロール復帰はモーダル閉じる時などに任せるが念のため
                $(window).scrollTop(scrollPos); 
            }
        }).render();
    }

    // 7. カルーセル挿入
    var CarouselButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-play-circle"/> スライド',
            click: function () {
                var scrollPos = $(window).scrollTop();
                var imgStyle = 'width: 100%; display: block; cursor: pointer; min-height:200px; background:#eee;';
                var html = `<div class="swiper mySwiper my-4"><div class="swiper-wrapper"><div class="swiper-slide"><img src="https://via.placeholder.com/800x450/333/fff?text=Slide+1" style="${imgStyle}"></div><div class="swiper-slide"><img src="https://via.placeholder.com/800x450/555/fff?text=Slide+2" style="${imgStyle}"></div><div class="swiper-slide"><img src="https://via.placeholder.com/800x450/777/fff?text=Slide+3" style="${imgStyle}"></div></div><div class="swiper-pagination"></div><div class="swiper-button-next"></div><div class="swiper-button-prev"></div></div><p><br></p>`;
                context.invoke('editor.pasteHTML', html);
                $(window).scrollTop(scrollPos);
            }
        }).render();
    }

    // 8. 2列カラム
    var TwoColumnButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-columns"/> 2列',
            click: function () {
                var scrollPos = $(window).scrollTop();
                // 画像スタイルを強制適用
                var imgStyle = 'width: 100%; height: auto; object-fit: cover; display: block; border-radius: 4px;';
                var html = `<div class="row my-3"><div class="col-md-6 col-6 mb-3"><p>左カラム</p><img src="https://via.placeholder.com/600x400/eee/999?text=Image+Left" style="${imgStyle}"><p><br></p></div><div class="col-md-6 col-6 mb-3"><p>右カラム</p><img src="https://via.placeholder.com/600x400/eee/999?text=Image+Right" style="${imgStyle}"><p><br></p></div></div><p><br></p>`;
                context.invoke('editor.pasteHTML', html);
                $(window).scrollTop(scrollPos);
            }
        }).render();
    }

    // 9. その他ツール
    var SpacerButton = function (context) { var ui = $.summernote.ui; return ui.button({ contents: '<i class="fa fa-arrows-v"/> 余白', click: function () { var s = $(window).scrollTop(); var node = $('<div class="spacer" style="height: 30px; clear:both;"></div><p><br></p>')[0]; context.invoke('editor.insertNode', node); $(window).scrollTop(s); } }).render(); }
    var AddParagraphButton = function (context) { var ui = $.summernote.ui; return ui.button({ contents: '<i class="fa fa-level-down-alt"/> 行追加', click: function () { var s = $(window).scrollTop(); var rng = context.invoke('editor.getLastRange'); var $target = $(rng.sc).closest('.row, .swiper'); if ($target.length > 0) { $('<p><br></p>').insertAfter($target); } else { context.invoke('editor.insertParagraph'); } $(window).scrollTop(s); } }).render(); }
    
    // 10. ★削除ボタン（ここが一番上に戻る原因になりやすい箇所）
    var DeleteBlockButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fa fa-trash" style="color:#d9534f;"/> 削除',
            tooltip: '選択枠を削除',
            click: function () {
                var scrollPos = $(window).scrollTop(); // ★削除前に位置を記憶
                
                var rng = context.invoke('editor.getLastRange');
                if (rng.sc) {
                    var $target = $(rng.sc).closest('.row, .swiper, .spacer, .info-box');
                    if ($target.length > 0 && confirm('削除しますか？')) {
                        $target.remove();
                        // 削除後に位置を復元
                        $(window).scrollTop(scrollPos);
                    } else {
                        // ターゲットが見つからない場合のアラート
                        // alert('削除枠内にカーソルを置いてください'); 
                        // ↑頻繁に出ると邪魔なのでコメントアウトまたはコンソールログへ
                    }
                }
            }
        }).render();
    }

    // 11. ★追加：任意サイズ変更ボタン
    var ResizeCustomButton = function (context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="fas fa-expand-arrows-alt"/> 幅(%)',
            tooltip: '画像の幅を%で指定',
            click: function () {
                var scrollPos = $(window).scrollTop(); // 位置記憶
                
                if ($latestClickedImage && $latestClickedImage.length) {
                    // 現在の幅を取得（%でなければ計算、簡易的に空欄初期値にする）
                    var currentWidth = $latestClickedImage[0].style.width || '100%';
                    var val = prompt("画像の幅を%で入力してください (半角数字)", currentWidth.replace('%',''));
                    
                    if (val !== null) {
                        // 数字以外を除去
                        val = val.replace(/[^0-9.]/g, '');
                        if (val) {
                            $latestClickedImage.css('width', val + '%');
                            // 幅を変えたら高さは自動調整にする（比率維持のため）
                            $latestClickedImage.css('height', 'auto');
                        }
                    }
                } else {
                    alert("画像をクリックしてから押してください。");
                }
                
                $(window).scrollTop(scrollPos); // 位置復帰
            }
        }).render();
    }

    // --- Summernote Init ---
    $('#summernote').summernote({
        height: 600, lang: 'ja-JP',
        toolbar: [ 
            ['history', ['undo', 'redo']], 
            ['style', ['style', 'clear']], 
            ['font', ['bold', 'underline', 'color']], 
            ['para', ['ul', 'ol', 'paragraph']], 
            ['table', ['table']], 
            ['insert', ['link', 'picture', 'video', 'hr']], 
            // ▼ customグループの最後に resizeCustom は入れなくてもよいが、popover側で重要
            ['custom', ['twoCol', 'gallery', 'carousel', 'infoBox', 'addPara', 'delBlock']] 
            , ['view', ['fullscreen', 'codeview']] 
        ],
        popover: { 
            image: [ 
                ['custom', ['replaceImage', 'editGallery', 'addSlide', 'removeSlide']], 
                // ▼ ここに 'resizeCustom' を追加します
                ['resize', ['resizeCustom', 'resizeFull', 'resizeHalf', 'resizeQuarter']], 
                ['float', ['floatLeft', 'floatRight', 'floatNone']], 
                ['remove', ['removeMedia']] 
            ], 
            table: [ ['add', ['addRowDown', 'addRowUp', 'addColLeft', 'addColRight']], ['delete', ['deleteRow', 'deleteCol', 'deleteTable']] ] 
        },
        buttons: { 
            // ▼ ここに ResizeCustomButton を登録
            resizeCustom: ResizeCustomButton,
            replaceImage: ReplaceImageButton, editGallery: EditGalleryButton, addSlide: AddSlideButton, removeSlide: RemoveSlideButton, twoCol: TwoColumnButton, gallery: InsertGalleryButton, carousel: CarouselButton, infoBox: InfoBoxButton, spacer: SpacerButton, addPara: AddParagraphButton, delBlock: DeleteBlockButton 
        },
        callbacks: { onImageUpload: function(files) { currentMode = 'insert'; uploadArticleImage(files[0]); } }
    });
});

// --- Gallery Functions ---
function openGallerySettings($row) { if ($row) { $targetRow = $row; $('#gallery-modal-title').text('ギャラリー設定（編集中）'); $('#gallery-insert-mode').hide(); $('#gallery-edit-actions').show(); var currentHeight = $row.find('img').first().css('height'); $('#gallery-height').val(parseInt(currentHeight) || 200); } else { $targetRow = null; $('#gallery-modal-title').text('ギャラリー新規作成'); $('#gallery-insert-mode').show(); $('#gallery-edit-actions').hide(); $('#gallery-height').val(200); } $('#gallery-settings-modal').show(); }
function applyGallerySettings() {
    var scrollPos = $(window).scrollTop(); // 位置記憶
    var height = $('#gallery-height').val();
    if ($targetRow) { $targetRow.find('img').css('height', height + 'px'); } 
    else { 
        var cols = $('#gallery-cols').val(); 
        var colClass = 'col-4'; 
        if (cols == '2') colClass = 'col-6'; 
        if (cols == '4') colClass = 'col-3'; 
        var imgStyle = `width: 100%; height: ${height}px; object-fit: cover; display:block;`; 
        var html = `<div class="row my-3">`; 
        for(var i=0; i<cols; i++) { html += `<div class="${colClass} p-1"><img src="https://via.placeholder.com/400x400/eee/999?text=Image+${i+1}" style="${imgStyle}"></div>`; } 
        html += `</div><p><br></p>`; 
        $('#summernote').summernote('editor.pasteHTML', html); 
    } 
    $('#gallery-settings-modal').hide();
    $(window).scrollTop(scrollPos); // 位置復帰
}
function addGalleryImage() {
    var scrollPos = $(window).scrollTop();
    if (!$targetRow) return;
    var $existingImg = $targetRow.find('img').first();
    var style = $existingImg.attr('style') || 'width: 100%; height: 200px; object-fit: cover; display:block;';
    var html = `<div class="col-4 p-1"><img src="https://via.placeholder.com/400x400/ccc/999?text=New" style="${style}"></div>`;
    $targetRow.append(html);
    updateGalleryColumns($targetRow);
    $('#gallery-settings-modal').hide();
    $(window).scrollTop(scrollPos);
}
function updateGalleryColumns($row) { var $cols = $row.children('div[class*="col-"]'); var count = $cols.length; var newClass = 'col-4'; if (count === 2) newClass = 'col-6'; if (count === 4) newClass = 'col-3'; if (count >= 5) newClass = 'col-3'; $cols.removeClass('col-6 col-4 col-3 col-md-6').addClass(newClass); }

// --- Image Functions ---
function openImageModal(mode) { currentMode = mode; $('#modal-title').text('画像管理'); $('#image-list-container').show(); $('#image-editor-container').hide(); if(cropper) { cropper.destroy(); cropper = null; } document.getElementById('image-modal').style.display = 'block'; }
function closeImageModal() { document.getElementById('image-modal').style.display = 'none'; if(cropper) { cropper.destroy(); cropper = null; } }
function selectImage(url) { if ($('#image-editor-container').is(':visible')) return; applyImage(url); closeImageModal(); }
function applyImage(url) {
    var scrollPos = $(window).scrollTop(); // 位置記憶
    if (currentMode === 'thumbnail') { $('#thumbnail').val(url); $('#thumb-preview').attr('src', url); } 
    else if (currentMode === 'replace' && $targetImage) { $targetImage.attr('src', url); } 
    else { $('#summernote').summernote('insertImage', url); }
    $(window).scrollTop(scrollPos); // 位置復帰
}

/* ▼▼▼ アップロード監視と処理関数 ▼▼▼ */
// 1. ファイル選択時のイベント（強力な書き方に変更）
// ※ $(document).ready の外に書いても動作します
$(document).on('change', '#new-image-upload', function() {
    if (this.files && this.files[0]) {
        // アップロード処理開始
        uploadArticleImage(this.files[0]);
        // 同じファイルを連続で選べるようにリセット
        $(this).val(''); 
    }
});

// 2. アップロード実行関数
function uploadArticleImage(file) {
    var data = new FormData();
    data.append("file", file);
    
    // マウスカーソルを待機状態に
    $('body').css('cursor', 'wait');

    $.ajax({
        url: 'travel_blog_upload.php',
        cache: false,
        contentType: false,
        processData: false,
        data: data,
        type: "post",
        success: function(url) {
            $('body').css('cursor', 'default');

            if (url.indexOf('Error:') === 0) {
                alert(url);
            } else {
                // A. ライブラリ一覧の先頭に新しい画像を追加
                addImgToLibraryGrid(url);

                // B. エディタやサムネイルに即時適用（置換モードなら置換）
                applyImage(url);

                // C. 完了メッセージとモーダル閉じる
                // ※置換モードの場合はわかりやすくメッセージを出す
                if (currentMode === 'replace' || currentMode === 'insert') {
                     // 必要ならここで alert('画像を挿入しました'); と入れてもOK
                }
                closeImageModal();
            }
        },
        error: function(xhr) {
            $('body').css('cursor', 'default');
            alert("アップロード失敗: " + xhr.status + "\n通信エラーが発生しました。");
        }
    });
}

// 3. ライブラリへの追加表示関数
function addImgToLibraryGrid(url) {
    var filename = url.substring(url.lastIndexOf('/') + 1);
    
    var html = `
    <div class="lib-img-item" style="display:none;">
        <img src="${url}" loading="lazy" onclick="selectImage('${url}')">
        <div class="lib-actions">
            <span class="lib-action-btn" onclick="startEditImage('${url}')">
                <i class="fas fa-crop-alt"></i> 編集
            </span>
            <span class="lib-action-btn" onclick="deleteImage(event, '${filename}')">
                <i class="fas fa-trash"></i> 削除
            </span>
        </div>
    </div>`;

    var $newItem = $(html);
    $('.lib-grid').prepend($newItem);
    $newItem.fadeIn(500);
    
    // 「画像はありません」の表示があれば消す
    var noImgMsg = $('.lib-grid p');
    if (noImgMsg.text().indexOf('画像はありません') !== -1) {
        noImgMsg.remove();
    }
}

function deleteImage(event, filename) { event.stopPropagation(); if (!confirm("画像を削除しますか？")) return; var dataObj = { action: 'delete_image', filename: filename }; $.ajax({ url: 'travel_blog.php', type: 'POST', data: JSON.stringify(dataObj), contentType: 'application/json', success: function(response) { if (response.trim() === 'success') { $(event.target).closest('.lib-img-item').fadeOut(300, function(){ $(this).remove(); }); } else { alert('削除失敗'); } }, error: function(xhr) { alert('通信エラー: ' + xhr.status + ' (削除処理への接続失敗)'); } }); }

// --- サーバーサイド切り抜き送信 ---
function startEditImage(url) {
    currentEditUrl = url;
    $('#image-list-container').hide(); $('#image-editor-container').show();
    var image = document.getElementById('image-to-edit');
    image.src = url;
    $('#lock-ratio').prop('checked', false);
    $('#edit-width').val(''); $('#edit-height').val('');
    if (cropper) { cropper.destroy(); }
    setTimeout(function() {
        cropper = new Cropper(image, {
            viewMode: 1, autoCropArea: 0.8, responsive: true,
            checkCrossOrigin: false,
            crop: function(event) {
                if (document.activeElement.id !== 'edit-width' && document.activeElement.id !== 'edit-height') {
                    $('#edit-width').val(Math.round(event.detail.width));
                    $('#edit-height').val(Math.round(event.detail.height));
                }
            }
        });
    }, 200);
}
function cancelEdit() { if (cropper) { cropper.destroy(); cropper = null; } $('#image-editor-container').hide(); $('#image-list-container').show(); }

function saveEditedImage() {
    if (!cropper) return;
    var cropData = cropper.getData(true);
    var dataObj = { action: 'edit_image', filename: currentEditUrl.split('/').pop().split('?')[0], x: cropData.x, y: cropData.y, w: cropData.width, h: cropData.height, targetW: $('#edit-width').val(), targetH: $('#edit-height').val() };
    $('body').css('cursor', 'wait');
    $.ajax({
        url: 'travel_blog.php', type: 'POST', data: JSON.stringify(dataObj), contentType: 'application/json',
        success: function(newUrl) {
            $('body').css('cursor', 'default');
            if (newUrl.indexOf('Error') !== -1) { alert('保存失敗: ' + newUrl); } 
            else { 
                alert('画像を保存しました！'); 
                var cleanName = dataObj.filename; 
                $('img[src*="' + cleanName + '"]').each(function(){ var src = $(this).attr('src').split('?')[0]; $(this).attr('src', src + '?t=' + new Date().getTime()); }); 
                cancelEdit(); 
            }
        },
        error: function(xhr) { $('body').css('cursor', 'default'); alert('通信エラー: ' + xhr.status + ' ' + xhr.statusText + '\n' + xhr.responseText); }
    });
}

function saveArticleAjax() { var rawContent = $('#summernote').summernote('code'); var base64Content = btoa(unescape(encodeURIComponent(rawContent))); var reversedContent = base64Content.split("").reverse().join(""); var dataObj = { action: 'save_ajax', id: $('#article_id').val(), date: $('#article_date').val(), title: $('#article_title').val(), category: $('#category').val(), thumbnail: $('#thumbnail').val(), is_recommend: $('#is_recommend').is(':checked') ? 1 : 0, content: reversedContent }; $.ajax({ url: 'travel_blog.php', type: 'POST', data: JSON.stringify(dataObj), contentType: 'application/json', success: function(response) { if (response.trim() === 'success') { alert('保存しました！'); window.location.href = 'travel_blog.php'; } else { alert('保存失敗: ' + response); } }, error: function(xhr) { alert('通信エラー: ' + xhr.status + ' (保存処理への接続に失敗)'); } }); }

window.onclick = function(event) { if (event.target == document.getElementById('image-modal') || event.target == document.getElementById('gallery-settings-modal')) { closeImageModal(); $('#gallery-settings-modal').hide(); } }
</script>