<?php
require 'auth.php';
require_login();
require_once 'header.php';
?>

<style>
    body { margin: 0; background: #f4f4f4; font-family: sans-serif; }
    .container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
    .card { background: #fff; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    h2 { margin-top: 0; }
    .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: #fff; text-decoration: none; border-radius: 4px; }
    .btn-sub { background: #6c757d; }
</style>


<div class="container">
    <div class="card">
        <h2>Media Library</h2>
        <p>サイト内で使用する画像のアップロード・削除を行います。</p>
        <a href="upload.php" class="btn btn-sub">画像管理を開く</a>
    </div>

    <div class="card">
        <h2>Portfolio Site</h2>
        <p>メインポートフォリオの実績とブログを管理します。</p>
        <a href="works_form" class="btn">実績を編集</a>
        <a href="blog_form" class="btn">ブログを編集</a>
    </div>

    <div class="card" style="opacity: 0.6;">
        <h2>Tech Blog (Subdomain)</h2>
        <p>準備中...</p>
        </div>
</div>

<?php require_once 'footer.php'; ?>