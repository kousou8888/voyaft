<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // Reactからのアクセスを許可

require_once dirname(__DIR__) . '/config/paths.php';
$json_file = PORTFOLIO_DATA_DIR . '/3d_models.json';
if (!file_exists($json_file)) {
    echo json_encode(['error' => 'Data not found']);
    exit;
}

$models = json_decode(file_get_contents($json_file), true) ?: [];
$id = $_GET['id'] ?? null;

if ($id) {
    foreach ($models as $m) {
        if ($m['id'] === $id) {
            echo json_encode($m);
            exit;
        }
    }
    echo json_encode(['error' => 'Property not found']);
} else {
    // IDが指定されていない場合は一番新しいものを返す
    if (!empty($models)) {
        echo json_encode(end($models));
    } else {
        echo json_encode(['error' => 'No properties available']);
    }
}
