<?php
require 'auth.php';
require_login();
require_once 'header.php';

$jsonFile = __DIR__ . '/data/portfolio/works.json';

// データ読み込み
$works = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];
if (!$works) $works = [];

// 削除処理
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    // IDが一致しないものだけ残す（フィルタリング）
    $works = array_filter($works, function($work) use ($deleteId) {
        return $work['id'] != $deleteId;
    });
    // 配列のキーを振り直して保存
    save_json($jsonFile, array_values($works));
    header('Location: works_list.php');
    exit;
}
?>
<style>
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
    th { background: #eee; }
    .thumb { width: 60px; height: 40px; object-fit: cover; background: #ccc; }
    .action-link { margin-right: 10px; color: #007bff; }
    .delete-link { color: red; }
</style>

<div class="main-content">
    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <h2>実績一覧</h2>
        <a href="works_form.php" class="btn" style="background:#007bff; color:#fff; padding:10px 20px; text-decoration:none; border-radius:4px;">＋ 新規追加</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($works as $work): ?>
            <tr>
                <td>
                    <img src="../<?php echo htmlspecialchars($work['image'] ?? ''); ?>" class="thumb" alt="">
                </td>
                <td><?php echo htmlspecialchars($work['title']); ?></td>
                <td><?php echo htmlspecialchars($work['category']); ?></td>
                <td>
                    <a href="works_form.php?id=<?php echo $work['id']; ?>" class="action-link">編集</a>
                    <a href="?delete_id=<?php echo $work['id']; ?>" class="delete-link" onclick="return confirm('本当に削除しますか？');">削除</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'footer.php'; ?>