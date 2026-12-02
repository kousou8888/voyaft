# VOYAFT（ポートフォリオサイト / voyaft）プロジェクト開発・配置規約

本ドキュメントは、本プロジェクトにおけるディレクトリ構成、ファイルの格納ルール、および開発・運用時の重要事項を定義したものです。  
人間およびAIアシスタント（Antigravity）は、新規ページの作成やコード変更を行う際、**必ず本規約に従うこと**。

---

## 1. ディレクトリ構造の基本方針

Webサーバーの公開領域（DocumentRoot = `voyaft/`）と、セキュリティ上保護すべき非公開領域（`config/`・`data/`・`_no_upload/`・開発ソース）を明確に分離します。  
**APIキー・JSONデータ・ログイン認証情報は、`main` / `staging` を問わず絶対に公開ドメイン直下（`voyaft/` 内）に置かないこと。**

```text
[プロジェクトルート]  ← サーバー上のプロジェクト配置先（例: /home/<アカウント>/www/voyaft/）
├── config/                  【非公開・ドメイン外】設定・APIキー・共通パス定義
│   ├── paths.php            共通パス定数定義（PROJECT_ROOT, CONFIG_DIR, DATA_DIR, PUBLIC_DIR 等）
│   ├── secrets.php          【Git除外】APIキー・メール設定等の機密情報
│   └── secrets.sample.php   機密設定の見本ファイル
│
├── data/                    【非公開・ドメイン外】運用JSON・認証データ（Git除外・自動デプロイ除外）
│   ├── auth/
│   │   ├── users.json       管理者認証情報（パスワードハッシュ）
│   │   └── tokens.json      パスワードリセット用トークン
│   ├── portfolio/           ポートフォリオ用データ（works.json, blog.json, 3d_models.json, hero.json）
│   └── travel/              トラベル用データ（blog.json, gallery.json, hero.json）
│
├── 3d-space-viewer/         【非公開・ドメイン外】React + Vite 開発ソース（ビルド成果物のみ公開側へ配置）
├── _no_upload/              【非公開・Git除外】開発用メモ・バックアップ・ローカル作業ファイル
├── PROJECT_RULES.md         【非公開・管理】本ドキュメント
├── .gitignore               【非公開・管理】Git除外定義
├── .github/                 【非公開・管理】GitHub Actions（staging自動デプロイ）
│
└── voyaft/                  【公開領域 / DocumentRoot】★ドメインの公開フォルダをここに指定
    ├── .htaccess            【サーバー固有】リダイレクト・PHP設定（自動デプロイ保護）
    ├── .htaccess.staging    ステージング環境用 .htaccess テンプレート
    ├── index.php            トップページ
    ├── about.php            Aboutページ
    ├── works.php / work_detail.php      制作実績一覧・詳細
    ├── blog.php / blog_detail.php       ブログ一覧・詳細
    ├── contact.php / contact_thanks.php お問い合わせ・完了画面
    ├── send_mail.php        メール送信処理
    ├── property_detail.php  3D物件詳細ページ
    ├── api_3d_property.php  3D物件データAPI
    ├── demo-chat.php        チャットデモ
    ├── includes/            共通パーツ（header.php, footer.php）
    ├── assets/              サイト共通アセット（css/, js/, images/, models/）
    ├── admin/               管理画面（データはすべてドメイン外の data/ を定数経由で参照）
    └── travel/              トラベルサイト（サブドメイン travel.hirotaka.net の公開フォルダを voyaft/travel に指定）
```

---

## 2. フォルダごとの役割と格納ルール

### ① 【非公開・ドメイン外】`config/`（設定・機密情報）
* **役割**: 共通パス定義（`paths.php`）、APIキー（OpenAI / Stripe / reCAPTCHA 等）、外部連携トークン（`secrets.php`）。
* **ルール**:
  * Webブラウザから直接URLを叩いてもアクセスできない階層（`voyaft/` の外側）に置く。
  * **`config/secrets.php` は Git には絶対にコミットしない（`.gitignore` 必須）**。
  * 設定見本は `config/secrets.sample.php` として共有する。

### ② 【非公開・ドメイン外】`data/`（運用JSON・認証データ）
* **役割**: 管理者認証情報（`data/auth/`）、ポートフォリオ・トラベル各JSONデータ（`data/portfolio/`, `data/travel/`）。
* **ルール**:
  * Webから直接アクセス不可の場所に置く。
  * **Git の追跡および自動デプロイから除外する**（本番・ステージングデータの巻き戻り事故・認証情報流出を防止）。

### ③ 【公開】`voyaft/`（Web公開領域 / DocumentRoot）
* Webブラウザからアクセスされる PHP、HTML、アセット類、管理画面UI、旅サイトをすべてここに集約する。
* さくらのレンタルサーバーのドメイン設定では、公開フォルダを **`.../voyaft`**（旅サブドメインは **`.../voyaft/travel`**）に指定する。

---

## 3. 新規ページ・新規機能を作成する時の配置ルール

### A. 単一のシンプルな下層ページ（例: `service.php`, `faq.php`）
* **配置場所**: `voyaft/{ページ名}.php`
* **スタイル**: `voyaft/assets/css/` 配下
* **画像**: `voyaft/assets/images/` 配下（点数が多い場合は `voyaft/assets/images/{ページ名}/`）

### B. 独立したLP・サブサイト・SPA機能
* **配置場所**: `voyaft/{機能名}/index.php`（専用の `includes/`, `assets/` を内部に持つ）
* Vite 等のビルドが必要な開発ソースはプロジェクトルート直下（`voyaft/` の外）に置き、ビルド成果物のみ `voyaft/` 配下へ出力する。

### C. 共通パーツの呼び出し規約
ヘッダー・フッターは必ず `voyaft/includes/` から読み込む。
```php
<?php
require_once dirname(__DIR__) . '/config/paths.php';
$page_title = 'ページタイトル';
require_once __DIR__ . '/includes/header.php';
?>
```

---

## 4. パス指定の重要ルール（★フォルダ移動に強いコードにする）

ファイル内で階層を直接数えて `data/` へアクセスする記述（`../admin/data/...` 等）は禁止し、**必ず `config/paths.php` の定数を使用する**。

```php
// 推奨例（voyaft/ 直下のPHP）:
require_once dirname(__DIR__) . '/config/paths.php';
$works_file = PORTFOLIO_DATA_DIR . '/works.json';

// 推奨例（voyaft/admin/ や voyaft/travel/ 配下のPHP）:
require_once dirname(__DIR__, 2) . '/config/paths.php';
$blog_file = TRAVEL_DATA_DIR . '/blog.json';
```

---

## 5. Git運用・環境分離ルール

* **リモートリポジトリ**: `git@github.com:kousou8888/voyaft.git`
* **`main` ブランチ**: 本番稼働中の安定コード。
* **`staging` ブランチ**: テスト・ステージング確認用コード。
* **開発フロー**:
  1. 普段の開発・修正は `staging` ブランチで行う（GitHub へのプッシュでさくらのステージング環境へ自動デプロイ）。
  2. ステージング環境で表示・動作を確認。
  3. 問題なければ `main` にマージして履歴を確定。本番サーバーへの反映は誤爆・事故防止のため**手動で慎重に行う（本番自動デプロイは無効）**。
* **サーバー同期・デプロイ時の保護対象**:
  * `data/`（認証情報・運用JSON）
  * `config/secrets.php`（APIキー等）
  * `voyaft/.htaccess` / `voyaft/.htpasswd`（環境固有のリダイレクト・ベーシック認証設定）

---

## 6. AIアシスタント向け動作規約（クレジット・トークン消費削減）

AIアシスタント（Antigravity等）は、クレジットおよびトークンを無駄に消費しないため、**以下のファイル・フォルダを調査・検索・自動読み込みの対象外（完全無視）とすること**。

### ① 【完全探索禁止】外部ライブラリ・依存パッケージ・ビルド成果物
* `node_modules/`, `*/node_modules/`（特に `3d-space-viewer/node_modules/`）
* `3d-space-viewer/dist/`
* `package-lock.json`, `composer.lock`
* `vendor/`, `*/vendor/`

### ② 【読み込み禁止】圧縮コード・ソースマップ・フォント
* `*.min.js`, `*.min.css`, `*.map`
* `*.woff`, `*.woff2`, `*.ttf`, `*.eot`, `*.otf`

### ③ 【読み込み禁止】メディア・3Dモデル・バイナリファイル
* 画像: `*.jpg`, `*.jpeg`, `*.png`, `*.webp`, `*.gif`, `*.ico`, `*.svg`（`voyaft/assets/images/`, `voyaft/travel/assets/images/` 等）
* 動画・音声: `*.mp4`, `*.mov`, `*.mp3`, `*.wav`, `*.ogg`
* 3Dモデル・バイナリ: `*.glb`, `*.gltf`, `*.bin`, `*.db`, `*.sqlite`, `*.sqlite3`

### ④ 【全件読み込み禁止】運用データ・作業フォルダ
* `data/` 配下の全 JSON ファイル（明示的にデータ修正を指示されない限り、中身を全件読み込まないこと）
* `_no_upload/` 配下のスクラッチ・作業メモ・バックアップ
* `config/secrets.php`

### ⑤ AIのコマンド実行・探索ルール
* コード検索（grep / find）を実行する際は、必ず `--exclude-dir={node_modules,dist,.git,images,models,data,_no_upload}` を指定すること。
* ファイルを閲覧する際は、対象行や関数を絞り込んで部分読み込みを行うこと。
