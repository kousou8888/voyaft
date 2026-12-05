<?php
session_start();

// 言語設定
mb_language("uni");
mb_internal_encoding("UTF-8");

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';
$honeypot = $_POST['honeypot'] ?? '';
$privacy_agree = $_POST['privacy_agree'] ?? ''; // ★追加: 同意チェック
$source = $_POST['source'] ?? '';
$contact_redirect = ($source === 'travel_site') ? 'travel/contact.php' : 'contact.php';

// ▼▼▼ 設定変更箇所（必ず変更してください） ▼▼▼
$admin_email = "hirotaka@hirotaka.net"; // ★あなたの受信メールアドレス
$site_name   = "hirotaka.net";      // ★メールの送信者名
// ▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲

// 1. バリデーション
if (empty($name) || empty($email) || empty($message)) {
    header("Location: " . $contact_redirect);
    exit;
}

// ★追加: 同意チェック確認
if (empty($privacy_agree)) {
    $_SESSION['form_inputs'] = ['name' => $name, 'email' => $email, 'message' => $message];
    $_SESSION['error_message'] = "個人情報の取り扱いに同意していただく必要があります。";
    header("Location: " . $contact_redirect);
    exit;
}

// 2. スパム対策
// ハニーポット
if (!empty($honeypot)) exit;

// HTMLタグ禁止
if (preg_match('/<|>/', $name) || preg_match('/http/i', $name)) {
    $_SESSION['form_inputs'] = ['name' => $name, 'email' => $email, 'message' => $message];
    $_SESSION['error_message'] = "お名前に記号やURLは使用できません。";
    header("Location: " . $contact_redirect);
    exit;
}

// 日本語チェック
if (!preg_match('/[ぁ-ん]/u', $message)) {
    $_SESSION['form_inputs'] = ['name' => $name, 'email' => $email, 'message' => $message];
    $_SESSION['error_message'] = "お問い合わせ内容は日本語で入力してください。\n（ひらがなを含めてください）";
    header("Location: " . $contact_redirect);
    exit;
}

// 3. NGワードチェック (営業メールブロック)
$ng_words = [
    '売上アップ', '売り上げアップ', '集客', 'コスト削減', '対策', '営業', '勧誘', 'セールス', '販売促進',
    '協業', 'パートナーシップ', '未公開株', 'SEO', '助成金', '我々',
    '貴社', '御社', 'marketing', 'ビジネスチャンス', '副業', '起業', '投資', 'local', 'business', 'customer',
    '宣伝', '広告', '広告掲載', '広告出稿', '広告, ', 'PR', 'アフィリエイト', 'ad', 'マーケティング',
    'コンサル', 'solution'
];

foreach ($ng_words as $word) {
    if (strpos($message, $word) !== false) {
        $_SESSION['form_inputs'] = ['name' => $name, 'email' => $email, 'message' => $message];
        $_SESSION['error_message'] = "営業・勧誘を目的としたお問い合わせはお断りしております。";
        // ★修正: index.phpではなくcontact.phpに戻す
        header("Location: " . $contact_redirect);
        exit;
    }
}

// ====================================================
//  メール送信処理
// ====================================================

$from_header_value = mb_encode_mimeheader($site_name, "UTF-8", "B") . " <" . $admin_email . ">";

// --- 管理者宛 ---
$subject_admin = "【お問い合わせ】" . $name . "様より";
$body_admin = "ウェブサイトよりお問い合わせがありました。\n\n";
$body_admin .= "お名前： $name\n";
$body_admin .= "メール： $email\n";
$body_admin .= "--------------------------------------------------\n";
$body_admin .= "内　容：\n$message\n";
$body_admin .= "--------------------------------------------------\n";
$body_admin .= "※個人情報の同意： 確認済み\n";

$headers_admin  = "MIME-Version: 1.0\r\n";
$headers_admin .= "Content-Transfer-Encoding: 8bit\r\n";
$headers_admin .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers_admin .= "From: " . $from_header_value . "\r\n";
$headers_admin .= "Reply-To: " . $email . "\r\n";
$headers_admin .= "X-Mailer: PHP/" . phpversion();

// --- お客様宛（自動返信） ---
$subject_user = "【" . $site_name . "】お問い合わせありがとうございます";
$body_user = $name . " 様\n\n";
$body_user .= "この度はお問い合わせいただき、誠にありがとうございます。\n";
$body_user .= "以下の内容で受け付けいたしました。\n\n";
$body_user .= "内容を確認次第、ご連絡させていただきますので、\n";
$body_user .= "今しばらくお待ちくださいませ。\n\n";
$body_user .= "--------------------------------------------------\n";
$body_user .= "お問い合わせ内容：\n";
$body_user .= $message . "\n";
$body_user .= "--------------------------------------------------\n\n";
$body_user .= "※このメールは自動送信されています。\n";
$body_user .= $site_name . "\n";

$headers_user  = "MIME-Version: 1.0\r\n";
$headers_user .= "Content-Transfer-Encoding: 8bit\r\n";
$headers_user .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers_user .= "From: " . $from_header_value . "\r\n";
$headers_user .= "Reply-To: " . $admin_email . "\r\n";
$headers_user .= "X-Mailer: PHP/" . phpversion();

// 送信実行
if (mb_send_mail($admin_email, $subject_admin, $body_admin, $headers_admin)) {
    // 成功時、お客様にも自動返信
    mb_send_mail($email, $subject_user, $body_user, $headers_user);
    
    // セッションクリア
    unset($_SESSION['form_inputs']);
    unset($_SESSION['error_message']);
    
    header("Location: contact_thanks.php");
    exit;
} else {
    $_SESSION['error_message'] = "メール送信に失敗しました。サーバーの設定をご確認ください。";
    header("Location: contact.php");
    exit;
}
?>