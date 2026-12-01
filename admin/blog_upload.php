<?php
// admin/blog_upload.php
require 'auth.php';
require_login();

// 保存先ディレクトリ (admin/blog_form.php と合わせる)
$upload_dir = '../assets/images/article/';

if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if ($_FILES['file']['name']) {
    $file = $_FILES['file'];
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed)) {
        // ファイル名衝突防止
        $filename = date('Ymd_His_') . uniqid() . '.' . $ext;
        $destination = $upload_dir . $filename;
        
        move_uploaded_file($file['tmp_name'], $destination);
        
        // エディタに返すURL (相対パス)
        echo $destination; 
    } else {
        echo 'error: invalid file type';
    }
}
?>