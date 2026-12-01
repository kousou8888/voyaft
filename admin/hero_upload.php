<?php
// admin/hero_upload.php
session_start();
require_once __DIR__ . '/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: hero_settings.php');
    exit;
}

$hero_type = $_POST['hero_type'] ?? 'image';
$upload_dir = __DIR__ . '/../assets/images/hero/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Current data
$hero_file = __DIR__ . '/data/portfolio/hero.json';
$hero_data = file_exists($hero_file) ? json_decode(file_get_contents($hero_file), true) : ['type' => 'image', 'media' => ['assets/images/bright_horizon.jpg']];

$new_media = [];

if ($hero_type === 'image') {
    if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['hero_image']['name'], PATHINFO_EXTENSION);
        $filename = 'hero_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $upload_dir . $filename)) {
            $new_media[] = 'assets/images/hero/' . $filename;
        } else {
            header('Location: hero_settings.php?error=画像アップロードに失敗しました');
            exit;
        }
    } else {
        // Keep old if not changed
        $new_media = $hero_data['type'] === 'image' ? $hero_data['media'] : [];
    }
} elseif ($hero_type === 'slideshow') {
    if (isset($_FILES['hero_slideshow']) && !empty($_FILES['hero_slideshow']['name'][0])) {
        foreach ($_FILES['hero_slideshow']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['hero_slideshow']['error'][$key] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['hero_slideshow']['name'][$key], PATHINFO_EXTENSION);
                $filename = 'slide_' . time() . '_' . $key . '.' . $ext;
                if (move_uploaded_file($tmp_name, $upload_dir . $filename)) {
                    $new_media[] = 'assets/images/hero/' . $filename;
                }
            }
        }
    } else {
        $new_media = $hero_data['type'] === 'slideshow' ? $hero_data['media'] : [];
    }
} elseif ($hero_type === 'video') {
    if (isset($_FILES['hero_video']) && $_FILES['hero_video']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['hero_video']['name'], PATHINFO_EXTENSION);
        $filename = 'hero_video_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['hero_video']['tmp_name'], $upload_dir . $filename)) {
            $new_media[] = 'assets/images/hero/' . $filename;
        } else {
            header('Location: hero_settings.php?error=動画アップロードに失敗しました');
            exit;
        }
    } else {
        $new_media = $hero_data['type'] === 'video' ? $hero_data['media'] : [];
    }
}

// Ensure there is at least something if changing type without uploading
if (empty($new_media)) {
    if ($hero_type === 'image') $new_media[] = 'assets/images/bright_horizon.jpg';
    // If video/slideshow selected without upload, keep old logic or fallback
}

$save_data = [
    'type' => $hero_type,
    'media' => $new_media
];

// Clean up old media from server
if (isset($hero_data['media']) && is_array($hero_data['media'])) {
    foreach ($hero_data['media'] as $old_file) {
        if (!in_array($old_file, $new_media)) {
            $full_path = __DIR__ . '/../' . ltrim($old_file, '/');
            // Only delete files generated in hero/ to protect default assets
            if (strpos($old_file, 'assets/images/hero/') !== false && file_exists($full_path)) {
                unlink($full_path);
            }
        }
    }
}

file_put_contents($hero_file, json_encode($save_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header('Location: hero_settings.php?status=success');
exit;
