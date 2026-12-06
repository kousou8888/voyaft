<?php
// admin/upload.php - メディアライブラリ（フォルダ別一覧・アップロード・トリミング・削除）
require_once __DIR__ . '/auth.php';
require_login();

$publicRoot = dirname(__DIR__); // voyaft/

// 管理対象フォルダのホワイトリスト定義
$folders = [
    'portfolio_article' => [
        'label'    => 'Portfolio 記事',
        'dir'      => $publicRoot . '/assets/images/article/',
        'web_path' => '../assets/images/article/',
        'rel_path' => 'assets/images/article/',
    ],
    'portfolio_works' => [
        'label'    => 'Portfolio 実績',
        'dir'      => $publicRoot . '/assets/images/works/',
        'web_path' => '../assets/images/works/',
        'rel_path' => 'assets/images/works/',
    ],
    'portfolio_root' => [
        'label'    => 'Portfolio 共通',
        'dir'      => $publicRoot . '/assets/images/',
        'web_path' => '../assets/images/',
        'rel_path' => 'assets/images/',
    ],
    'travel_article' => [
        'label'    => 'Travel 記事',
        'dir'      => $publicRoot . '/travel/assets/images/article/',
        'web_path' => '../travel/assets/images/article/',
        'rel_path' => '../travel/assets/images/article/',
    ],
    'travel_gallery' => [
        'label'    => 'Travel ギャラリー',
        'dir'      => $publicRoot . '/travel/assets/images/gallery/',
        'web_path' => '../travel/assets/images/gallery/',
        'rel_path' => '../travel/assets/images/gallery/',
    ],
    'travel_about' => [
        'label'    => 'Travel 共通・About',
        'dir'      => $publicRoot . '/travel/assets/images/about/',
        'web_path' => '../travel/assets/images/about/',
        'rel_path' => '../travel/assets/images/about/',
    ],
];

// ===== AJAX: トリミング保存 & 削除 API =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    header('Content-Type: application/json; charset=UTF-8');
    $payload = json_decode(file_get_contents('php://input'), true);
    $action  = $payload['action'] ?? '';
    $folderKey = $payload['folder'] ?? '';

    if (!isset($folders[$folderKey])) {
        echo json_encode(['ok' => false, 'error' => '不正なフォルダ指定です。']);
        exit;
    }

    $targetDir = $folders[$folderKey]['dir'];
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // 1. トリミング画像の保存（上書き or 別名）
    if ($action === 'save_crop') {
        $filename = basename($payload['filename'] ?? '');
        $mode     = $payload['mode'] ?? 'overwrite'; // overwrite | copy
        $dataUrl  = $payload['image_data'] ?? '';

        if ($filename === '' || !preg_match('#^data:image/(jpeg|jpg|png|webp);base64,#i', $dataUrl, $m)) {
            echo json_encode(['ok' => false, 'error' => '画像データが不正です。']);
            exit;
        }

        $base64 = preg_replace('#^data:image/[a-z]+;base64,#i', '', $dataUrl);
        $binary = base64_decode($base64, true);
        if ($binary === false || strlen($binary) === 0) {
            echo json_encode(['ok' => false, 'error' => '画像のデコードに失敗しました。']);
            exit;
        }

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $nameOnly = pathinfo($filename, PATHINFO_FILENAME);
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'jpg';
        }

        $saveName = ($mode === 'copy')
            ? $nameOnly . '_crop_' . date('His') . '.' . $ext
            : $filename;

        $savePath = $targetDir . $saveName;
        if (file_put_contents($savePath, $binary) === false) {
            echo json_encode(['ok' => false, 'error' => 'ファイルの保存に失敗しました。書き込み権限を確認してください。']);
            exit;
        }

        echo json_encode([
            'ok'       => true,
            'filename' => $saveName,
            'web_url'  => $folders[$folderKey]['web_path'] . rawurlencode($saveName) . '?v=' . time(),
        ]);
        exit;
    }

    // 2. 画像削除
    if ($action === 'delete_image') {
        $filename = basename($payload['filename'] ?? '');
        $fullPath = $targetDir . $filename;
        if ($filename !== '' && is_file($fullPath) && @unlink($fullPath)) {
            echo json_encode(['ok' => true]);
        } else {
            echo json_encode(['ok' => false, 'error' => 'ファイルの削除に失敗しました。']);
        }
        exit;
    }

    echo json_encode(['ok' => false, 'error' => '不明な操作です。']);
    exit;
}

// ===== 通常の画面表示・アップロード処理 =====
$currentKey = $_GET['folder'] ?? $_POST['folder'] ?? 'travel_article';
if (!isset($folders[$currentKey])) {
    $currentKey = 'travel_article';
}
$current = $folders[$currentKey];
if (!is_dir($current['dir'])) {
    mkdir($current['dir'], 0755, true);
}

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['images'])) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    $files = $_FILES['images'];
    $uploadedCount = 0;

    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
        $origName = $files['name'][$i];
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            $err = '許可されていないファイル形式が含まれています。';
            continue;
        }
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '', pathinfo($origName, PATHINFO_FILENAME));
        if ($safeBase === '') $safeBase = 'img';
        $newName = date('Ymd_His') . '_' . substr(uniqid(), -4) . '_' . $safeBase . '.' . $ext;
        if (move_uploaded_file($files['tmp_name'][$i], $current['dir'] . $newName)) {
            $uploadedCount++;
        }
    }

    if ($uploadedCount > 0) {
        $msg = $uploadedCount . ' 件の画像を「' . $current['label'] . '」にアップロードしました。';
    } elseif ($err === '') {
        $err = '画像のアップロードに失敗しました。';
    }
}

// 各フォルダの画像枚数をカウント
$folderCounts = [];
foreach ($folders as $k => $f) {
    if (!is_dir($f['dir'])) {
        $folderCounts[$k] = 0;
        continue;
    }
    $list = glob($f['dir'] . '*.{jpg,jpeg,png,gif,webp,svg,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
    $folderCounts[$k] = count($list);
}

// 選択中フォルダの画像一覧を取得（更新日時降順）
$rawImages = glob($current['dir'] . '*.{jpg,jpeg,png,gif,webp,svg,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
usort($rawImages, function($a, $b) {
    return filemtime($b) <=> filemtime($a);
});

$page_title = '画像ライブラリ';
require_once __DIR__ . '/header.php';
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<style>
    .ml-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 22px;
    }
    .ml-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid var(--admin-border);
        color: var(--admin-text);
        font-size: 0.86rem;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .ml-tab:hover {
        border-color: var(--admin-primary);
        color: var(--admin-primary);
    }
    .ml-tab.active {
        background: var(--admin-primary);
        border-color: var(--admin-primary);
        color: #ffffff;
    }
    .ml-tab-count {
        font-size: 0.74rem;
        padding: 1px 7px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.08);
    }
    .ml-tab.active .ml-tab-count {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    .ml-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 22px;
    }
    .ml-upload-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .ml-search {
        max-width: 260px;
        width: 100%;
    }

    .ml-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 18px;
    }
    .ml-card {
        background: #ffffff;
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: var(--admin-shadow);
        transition: transform 0.15s ease, border-color 0.15s ease;
    }
    .ml-card:hover {
        transform: translateY(-2px);
        border-color: rgba(79, 70, 229, 0.4);
    }
    .ml-thumb-wrap {
        aspect-ratio: 16 / 10;
        background: #0f172a;
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ml-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .ml-meta {
        padding: 12px 14px;
        flex: 1;
    }
    .ml-filename {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--admin-text);
        word-break: break-all;
        margin-bottom: 4px;
    }
    .ml-info {
        font-size: 0.74rem;
        color: var(--admin-muted);
    }
    .ml-actions {
        padding: 10px 12px;
        border-top: 1px solid var(--admin-border);
        background: #f8fafc;
        display: flex;
        gap: 6px;
    }
    .ml-actions button {
        flex: 1;
        padding: 6px 8px;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 6px;
        border: 1px solid var(--admin-border);
        background: #ffffff;
        color: var(--admin-text);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ml-actions button.btn-crop:hover {
        background: var(--admin-primary);
        border-color: var(--admin-primary);
        color: #ffffff;
    }
    .ml-actions button.btn-copy:hover {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    .ml-actions button.btn-del {
        color: var(--admin-danger);
    }
    .ml-actions button.btn-del:hover {
        background: var(--admin-danger);
        border-color: var(--admin-danger);
        color: #ffffff;
    }

    /* トリミングモーダル */
    .crop-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.75);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .crop-modal-backdrop.show {
        display: flex;
    }
    .crop-modal-box {
        background: #ffffff;
        border-radius: 16px;
        width: 100%;
        max-width: 960px;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
    }
    .crop-modal-head {
        padding: 16px 22px;
        border-bottom: 1px solid var(--admin-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .crop-modal-head h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1rem;
    }
    .crop-modal-body {
        padding: 18px 22px;
        overflow-y: auto;
        flex: 1;
    }
    .crop-stage {
        width: 100%;
        height: 460px;
        max-height: 55vh;
        background: #0f172a;
        border-radius: 10px;
        overflow: hidden;
    }
    .crop-stage img {
        max-width: 100%;
        display: block;
    }
    .crop-controls {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
        align-items: center;
    }
    .crop-controls button {
        padding: 6px 12px;
        border-radius: 6px;
        border: 1px solid var(--admin-border);
        background: #f8fafc;
        color: var(--admin-text);
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }
    .crop-controls button:hover,
    .crop-controls button.active {
        background: var(--admin-primary);
        border-color: var(--admin-primary);
        color: #ffffff;
    }
    .crop-modal-foot {
        padding: 14px 22px;
        border-top: 1px solid var(--admin-border);
        background: #f8fafc;
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
    }
</style>

<div class="page-header">
    <h2 class="page-title">画像ライブラリ（<?php echo htmlspecialchars($current['label']); ?>）</h2>
    <span class="text-muted small"><?php echo count($rawImages); ?> 件のファイル</span>
</div>

<?php if ($msg): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>
<?php if ($err): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
<?php endif; ?>

<!-- フォルダ切替タブ -->
<div class="ml-tabs">
    <?php foreach ($folders as $key => $f): ?>
        <a href="?folder=<?php echo urlencode($key); ?>" class="ml-tab <?php echo $key === $currentKey ? 'active' : ''; ?>">
            <span><?php echo htmlspecialchars($f['label']); ?></span>
            <span class="ml-tab-count"><?php echo $folderCounts[$key]; ?></span>
        </a>
    <?php endforeach; ?>
</div>

<!-- アップロード & 検索バー -->
<div class="card">
    <div class="ml-toolbar" style="margin-bottom: 0;">
        <form method="post" enctype="multipart/form-data" class="ml-upload-form">
            <input type="hidden" name="folder" value="<?php echo htmlspecialchars($currentKey); ?>">
            <input type="file" name="images[]" accept="image/*" multiple required style="padding: 6px; max-width: 280px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-cloud-upload-alt mr-1"></i> このフォルダにアップロード
            </button>
        </form>
        <input type="text" id="mlSearchInput" class="ml-search" placeholder="ファイル名で絞り込み...">
    </div>
</div>

<!-- 写真一覧グリッド -->
<?php if (empty($rawImages)): ?>
    <div class="card text-center py-5 text-muted">
        このフォルダにはまだ画像がありません。上のフォームからアップロードしてください。
    </div>
<?php else: ?>
    <div class="ml-grid" id="mlGrid">
        <?php foreach ($rawImages as $fullPath):
            $filename = basename($fullPath);
            $ext      = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $canCrop  = in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
            $mtime    = filemtime($fullPath);
            $sizeKb   = round(filesize($fullPath) / 1024);
            $dims     = ($ext !== 'svg') ? @getimagesize($fullPath) : false;
            $dimText  = $dims ? ($dims[0] . '×' . $dims[1]) : strtoupper($ext);
            $webUrl   = $current['web_path'] . rawurlencode($filename) . '?v=' . $mtime;
            $copyPath = $current['rel_path'] . $filename;
        ?>
            <div class="ml-card" data-filename="<?php echo htmlspecialchars(strtolower($filename)); ?>">
                <div class="ml-thumb-wrap">
                    <img src="<?php echo htmlspecialchars($webUrl); ?>" alt="<?php echo htmlspecialchars($filename); ?>" loading="lazy">
                </div>
                <div class="ml-meta">
                    <div class="ml-filename"><?php echo htmlspecialchars($filename); ?></div>
                    <div class="ml-info"><?php echo htmlspecialchars($dimText); ?> ・ <?php echo $sizeKb; ?> KB</div>
                </div>
                <div class="ml-actions">
                    <?php if ($canCrop): ?>
                        <button type="button" class="btn-crop" onclick="openCropModal('<?php echo htmlspecialchars($filename, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($webUrl, ENT_QUOTES); ?>', this)">
                            <i class="fas fa-crop-alt"></i> 切抜
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn-copy" onclick="copyImagePath('<?php echo htmlspecialchars($copyPath, ENT_QUOTES); ?>', this)">
                        <i class="fas fa-copy"></i> パス
                    </button>
                    <button type="button" class="btn-del" onclick="deleteLibraryImage('<?php echo htmlspecialchars($filename, ENT_QUOTES); ?>', this)">
                        <i class="fas fa-trash-alt"></i> 削除
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- トリミングモーダル -->
<div class="crop-modal-backdrop" id="cropModal">
    <div class="crop-modal-box">
        <div class="crop-modal-head">
            <h5><i class="fas fa-crop-alt text-primary mr-2"></i>画像をトリミング：<span id="cropFileName"></span></h5>
            <button type="button" class="btn btn-sm btn-light" onclick="closeCropModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="crop-modal-body">
            <div class="crop-stage">
                <img id="cropTargetImg" src="" alt="Crop Preview">
            </div>
            <div class="crop-controls">
                <span class="small text-muted font-weight-bold mr-1">比率:</span>
                <button type="button" class="active" onclick="setCropRatio(NaN, this)">自由</button>
                <button type="button" onclick="setCropRatio(16/9, this)">16:9（記事）</button>
                <button type="button" onclick="setCropRatio(16/10, this)">16:10（実績）</button>
                <button type="button" onclick="setCropRatio(4/3, this)">4:3</button>
                <button type="button" onclick="setCropRatio(1, this)">1:1（正方形）</button>
                <span class="small text-muted font-weight-bold ml-2 mr-1">回転:</span>
                <button type="button" onclick="rotateCrop(-90)"><i class="fas fa-undo"></i> -90°</button>
                <button type="button" onclick="rotateCrop(90)"><i class="fas fa-redo"></i> +90°</button>
                <button type="button" onclick="resetCrop()"><i class="fas fa-sync-alt"></i> リセット</button>
            </div>
        </div>
        <div class="crop-modal-foot">
            <button type="button" class="btn btn-secondary" onclick="closeCropModal()">キャンセル</button>
            <button type="button" class="btn btn-outline-primary" id="btnSaveCopy" onclick="saveCroppedImage('copy')">
                <i class="fas fa-clone mr-1"></i> 別名で保存
            </button>
            <button type="button" class="btn btn-primary" id="btnSaveOverwrite" onclick="saveCroppedImage('overwrite')">
                <i class="fas fa-save mr-1"></i> 上書き保存
            </button>
        </div>
    </div>
</div>

<script>
    var CURRENT_FOLDER = <?php echo json_encode($currentKey); ?>;
    var cropper = null;
    var activeCropFile = '';
    var activeCardElem = null;

    // 検索フィルター
    var searchInput = document.getElementById('mlSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var q = this.value.trim().toLowerCase();
            document.querySelectorAll('#mlGrid .ml-card').forEach(function(card) {
                var name = card.getAttribute('data-filename') || '';
                card.style.display = name.indexOf(q) !== -1 ? '' : 'none';
            });
        });
    }

    function openCropModal(filename, webUrl, btnElem) {
        activeCropFile = filename;
        activeCardElem = btnElem.closest('.ml-card');
        document.getElementById('cropFileName').textContent = filename;

        var img = document.getElementById('cropTargetImg');
        img.src = webUrl;

        var modal = document.getElementById('cropModal');
        modal.classList.add('show');

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        img.onload = function() {
            cropper = new Cropper(img, {
                viewMode: 1,
                autoCropArea: 0.9,
                responsive: true,
                background: false
            });
        };
    }

    function closeCropModal() {
        document.getElementById('cropModal').classList.remove('show');
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    }

    function setCropRatio(ratio, btn) {
        if (!cropper) return;
        cropper.setAspectRatio(ratio);
        btn.parentElement.querySelectorAll('button').forEach(function(b) {
            if (b.getAttribute('onclick') && b.getAttribute('onclick').indexOf('setCropRatio') !== -1) {
                b.classList.remove('active');
            }
        });
        btn.classList.add('active');
    }

    function rotateCrop(deg) { if (cropper) cropper.rotate(deg); }
    function resetCrop() { if (cropper) cropper.reset(); }

    function saveCroppedImage(mode) {
        if (!cropper || !activeCropFile) return;

        var ext = activeCropFile.split('.').pop().toLowerCase();
        var mime = (ext === 'png') ? 'image/png' : (ext === 'webp' ? 'image/webp' : 'image/jpeg');
        var canvas = cropper.getCroppedCanvas({ maxWidth: 2000, maxHeight: 2000 });
        if (!canvas) return;

        var dataUrl = canvas.toDataURL(mime, 0.9);
        var btnOver = document.getElementById('btnSaveOverwrite');
        var btnCopy = document.getElementById('btnSaveCopy');
        btnOver.disabled = true;
        btnCopy.disabled = true;

        fetch('upload.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'save_crop',
                folder: CURRENT_FOLDER,
                filename: activeCropFile,
                mode: mode,
                image_data: dataUrl
            })
        })
        .then(function(res) { return res.json(); })
        .then(function(res) {
            btnOver.disabled = false;
            btnCopy.disabled = false;
            if (!res.ok) {
                alert('保存に失敗しました: ' + (res.error || '不明なエラー'));
                return;
            }
            closeCropModal();
            if (mode === 'overwrite' && activeCardElem) {
                var imgEl = activeCardElem.querySelector('img');
                if (imgEl) imgEl.src = res.web_url;
                alert('トリミングして上書き保存しました！');
            } else {
                alert('別名「' + res.filename + '」で保存しました！');
                window.location.reload();
            }
        })
        .catch(function() {
            btnOver.disabled = false;
            btnCopy.disabled = false;
            alert('通信エラーが発生しました。');
        });
    }

    function copyImagePath(path, btn) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(path).then(function() {
                var orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> 済';
                setTimeout(function() { btn.innerHTML = orig; }, 1200);
            });
        } else {
            prompt('以下のパスをコピーしてください:', path);
        }
    }

    function deleteLibraryImage(filename, btn) {
        if (!confirm('「' + filename + '」をサーバーから完全に削除しますか？\n（※記事等で使用中の場合、画像が表示されなくなります）')) {
            return;
        }
        fetch('upload.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'delete_image',
                folder: CURRENT_FOLDER,
                filename: filename
            })
        })
        .then(function(res) { return res.json(); })
        .then(function(res) {
            if (res.ok) {
                var card = btn.closest('.ml-card');
                if (card) card.remove();
            } else {
                alert('削除に失敗しました: ' + (res.error || ''));
            }
        })
        .catch(function() {
            alert('通信エラーが発生しました。');
        });
    }
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
