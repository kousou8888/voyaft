<?php
require_once 'auth.php';
require_login();
require_once 'header.php';

$json_file = __DIR__ . '/data/portfolio/3d_models.json';
$models = [];
if (file_exists($json_file)) {
    $models = json_decode(file_get_contents($json_file), true) ?: [];
}

// 削除処理
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $new_models = [];
    foreach ($models as $m) {
        if ($m['id'] === $id) {
            // ファイルも削除する
            if (!empty($m['glb_file']) && file_exists(UPLOAD_DIR . $m['glb_file'])) {
                unlink(UPLOAD_DIR . $m['glb_file']);
            }
            if (!empty($m['photos'])) {
                foreach ($m['photos'] as $photo) {
                    if (file_exists(UPLOAD_DIR . $photo)) {
                        unlink(UPLOAD_DIR . $photo);
                    }
                }
            }
        } else {
            $new_models[] = $m;
        }
    }
    file_put_contents($json_file, json_encode($new_models, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    header("Location: 3d_models.php?msg=deleted");
    exit;
}

$msg = "";
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $msg = "物件を削除しました。";
}
?>

<div class="main-content" style="padding: 30px;">
    <h2>3D Property Management (3D物件管理)</h2>
    <p>3D内見用の物件データや関連写真を管理します。</p>
    
    <?php if($msg): ?>
        <div class="alert alert-success"><?php echo $msg; ?></div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="3d_models_form.php" class="btn btn-primary">新規3D物件を追加</a>
    </div>

    <table class="table table-bordered table-hover" style="background:#fff;">
        <thead class="thead-dark">
            <tr>
                <th>画像</th>
                <th>物件名</th>
                <th>明るさ設定</th>
                <th>3Dモデル</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($models)): ?>
                <tr>
                    <td colspan="5" class="text-center">登録されている物件はありません。</td>
                </tr>
            <?php else: ?>
                <?php foreach (array_reverse($models) as $model): ?>
                <tr>
                    <td style="width:120px;">
                        <?php if(!empty($model['photos'][0])): ?>
                            <img src="../assets/images/<?php echo htmlspecialchars($model['photos'][0]); ?>" style="width:100px; height:70px; object-fit:cover;">
                        <?php else: ?>
                            <span class="text-muted">No Image</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?php echo htmlspecialchars($model['title']); ?></strong>
                    </td>
                    <td><?php echo htmlspecialchars($model['brightness'] ?? '4.5'); ?></td>
                    <td>
                        <?php if(!empty($model['glb_file'])): ?>
                            <span class="badge badge-success">登録済 (.glb)</span>
                        <?php else: ?>
                            <span class="badge badge-danger">未登録</span>
                        <?php endif; ?>
                    </td>
                    <td style="width:200px;">
                        <a href="3d_models_form.php?id=<?php echo htmlspecialchars($model['id']); ?>" class="btn btn-sm btn-info">編集</a>
                        <a href="3d_models.php?delete=1&id=<?php echo htmlspecialchars($model['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('本当に削除しますか？\n（関連する画像や3Dデータもすべて削除されます）');">削除</a>
                        <br>
                        <a href="../property_detail.php?id=<?php echo htmlspecialchars($model['id']); ?>" class="btn btn-sm btn-outline-secondary mt-1" target="_blank">公開ページ確認</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'footer.php'; ?>
