<?php
require 'auth.php';
require_login();
// エラーを表示させる設定（デバッグ用）
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 保存先の定義
// adminフォルダの1つ上の階層(root) -> travel -> assets -> ...
$base_dir = dirname(__DIR__); 
$upload_dir = $base_dir . '/travel/assets/images/article/';
$web_path   = '../travel/assets/images/article/';

// 1. ディレクトリの存在確認と作成
if (!file_exists($upload_dir)) {
    // 再帰的にディレクトリを作成 (権限 0777)
    if (!mkdir($upload_dir, 0777, true)) {
        http_response_code(500);
        echo "Error: Failed to create directory. Permission denied. Path: " . $upload_dir;
        exit;
    }
}

// 2. ファイルアップロード処理
if (isset($_FILES['file']['name'])) {
    if (!$_FILES['file']['error']) {
        // セキュリティのため拡張子をチェック
        $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array(strtolower($ext), $allowed)) {
            http_response_code(400);
            echo "Error: Invalid file type.";
            exit;
        }

        // ファイル名をランダム生成
        $name = md5(uniqid(rand(), true));
        $filename = $name . '.' . $ext;
        $destination = $upload_dir . $filename;
        $location = $_FILES["file"]["tmp_name"];
        
        if (move_uploaded_file($location, $destination)) {
            // 成功：Web用のパスを返す
            echo $web_path . $filename; 
        } else {
            http_response_code(500);
            echo "Error: Failed to move uploaded file. Check folder permissions.";
        }
    } else {
        http_response_code(500);
        echo 'Error: Upload error code: ' . $_FILES['file']['error'];
    }
} else {
    http_response_code(400);
    echo "Error: No file received.";
}
?>