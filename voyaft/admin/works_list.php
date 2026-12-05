<?php
require_once __DIR__ . '/auth.php';
require_login();

$jsonFile = PORTFOLIO_DATA_DIR . '/works.json';

// データ読み込み
$works = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];
if (!$works) $works = [];

// 削除処理（header.php 出力前に実行してリダイレクトを安全に行う）
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    $deletedWork = null;
    $remainingWorks = [];

    foreach ($works as $work) {
        if (isset($work['id']) && (string)$work['id'] === (string)$deleteId) {
            $deletedWork = $work;
        } else {
            $remainingWorks[] = $work;
        }
    }

    // 紐づく画像ファイルを安全に削除（他実績で使用中・共通アセットは保護）
    if ($deletedWork) {
        $collectImages = function($w) {
            $paths = [];
            foreach (['image', 'mockup_pc_image', 'mockup_sp_image'] as $k) {
                if (!empty($w[$k])) $paths[] = $w[$k];
            }
            if (!empty($w['gallery']) && is_array($w['gallery'])) {
                foreach ($w['gallery'] as $g) {
                    if (!empty($g['image'])) $paths[] = $g['image'];
                }
            }
            return $paths;
        };

        $usedElsewhere = [];
        foreach ($remainingWorks as $rw) {
            $usedElsewhere = array_merge($usedElsewhere, $collectImages($rw));
        }

        $protectedNames = ['bright_horizon.jpg', 'asian_voyaft_kv.jpeg', 'voyaft_concept.jpg', 'logo.png'];
        foreach ($collectImages($deletedWork) as $relPath) {
            if (in_array($relPath, $usedElsewhere, true)) continue;
            if (strpos($relPath, 'assets/images/') !== 0) continue;
            if (strpos($relPath, 'assets/images/base/') === 0) continue;
            if (in_array(basename($relPath), $protectedNames, true)) continue;

            $fullPath = dirname(__DIR__) . '/' . ltrim($relPath, '/');
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    save_json($jsonFile, array_values($remainingWorks));
    header('Location: works_list.php');
    exit;
}

$page_title = '実績一覧（Portfolio）';
require_once __DIR__ . '/header.php';
?>
<style>
    .works-thumb {
        width: 72px;
        height: 48px;
        object-fit: cover;
        background: #e2e8f0;
        border-radius: 6px;
        display: block;
    }
    .table-wrap {
        overflow-x: auto;
    }
    .status-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .status-badge.visible {
        background: rgba(16, 185, 129, 0.14);
        color: #059669;
    }
    .status-badge.hidden {
        background: rgba(100, 116, 139, 0.15);
        color: #475569;
    }
    .action-btns {
        display: flex;
        gap: 8px;
        flex-wrap: nowrap;
    }
</style>

<div class="page-header">
    <h2 class="page-title">実績一覧（<?php echo count($works); ?>件）</h2>
    <a href="works_form.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> 新規追加</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th style="width:96px;">画像</th>
                <th>タイトル</th>
                <th>カテゴリ</th>
                <th style="width:110px;">TOP表示</th>
                <th style="width:160px;">操作</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($works)): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:36px; color:#64748b;">
                        まだ実績が登録されていません。「新規追加」から登録してください。
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($works as $work): ?>
                <?php $showOnTop = !isset($work['show_on_top']) || $work['show_on_top'] !== false; ?>
                <tr>
                    <td>
                        <img src="../<?php echo htmlspecialchars($work['image'] ?? ''); ?>" class="works-thumb" alt="">
                    </td>
                    <td style="font-weight:600;"><?php echo htmlspecialchars($work['title'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($work['category'] ?? ''); ?></td>
                    <td>
                        <span class="status-badge <?php echo $showOnTop ? 'visible' : 'hidden'; ?>">
                            <?php echo $showOnTop ? '表示' : '非表示'; ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="works_form.php?id=<?php echo urlencode($work['id']); ?>" class="btn btn-sm btn-outline-primary">編集</a>
                            <a href="?delete_id=<?php echo urlencode($work['id']); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('「<?php echo htmlspecialchars($work['title'] ?? '', ENT_QUOTES); ?>」を本当に削除しますか？');">削除</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
