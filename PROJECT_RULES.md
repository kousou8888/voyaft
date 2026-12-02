# VOYAFT（ポートフォリオサイト / voyaft）プロジェクト開発・配置規約

本ドキュメントは、本プロジェクトにおけるディレクトリ構成、ファイルの格納ルール、および開発・運用時の重要事項を定義したものです。  
人間およびAIアシスタント（Antigravity）は、新規ページの作成やコード変更を行う際、**必ず本規約に従うこと**。

---

## 1. ディレクトリ構造の基本方針

本プロジェクトは Web サーバーの公開ルート（DocumentRoot）直下に各コンテンツを配置する構成をとります。管理画面・運用データ・サブサイト（`travel/`）・3Dビューワーアプリ（`3d-space-viewer/`）の役割を明確に分けて管理します。

```text
[プロジェクトルート / DocumentRoot]
├── PROJECT_RULES.md         【管理】本ドキュメント
├── .gitignore               【管理】Git除外定義
├── .htaccess                【サーバー固有】リダイレクト・PHP設定（デプロイ時保護）
│
├── index.php                トップページ
├── about.php                Aboutページ
├── works.php / work_detail.php      制作実績一覧・詳細
├── blog.php / blog_detail.php       ブログ一覧・詳細
├── contact.php / contact_thanks.php お問い合わせ・完了画面
├── send_mail.php            メール送信処理
├── property_detail.php      3D物件詳細ページ
├── api_3d_property.php      3D物件データAPI
├── demo-chat.php            チャットデモ
│
├── includes/                共通パーツ（header.php, footer.php）
├── assets/                  サイト共通アセット
│   ├── css/                 スタイルシート（base.css, style.css, about.css, detail.css）
│   ├── js/                  JavaScript（top.js, scroll-anim.js, three-bg.js 等）
│   ├── images/              サイト共通の画像・動画アセット
│   └── models/              3Dモデル配置用
│
├── admin/                   管理画面（ログイン・コンテンツ更新）
│   └── data/                運用JSONデータ
│       ├── users.json       【機密・Git除外】管理者認証情報・パスワードハッシュ
│       ├── tokens.json      【機密・Git除外】パスワードリセット用トークン
│       ├── portfolio/       ポートフォリオ用データ（works.json, blog.json, 3d_models.json）
│       └── travel/          トラベル用データ（blog.json）
│
├── travel/                  トラベルサイト（独立セクション / サブドメイン運用）
│   ├── index.php / about.php / blog.php / blog_detail.php / contact.php
│   ├── includes/            トラベル専用共通パーツ
│   └── assets/              トラベル専用CSS・画像・JS
│
└── 3d-space-viewer/         3D空間ビューワー（React + Vite アプリ）
    ├── src/                 ソースコード
    ├── public/              静的アセット・3Dモデル（*.glb）
    ├── dist/                【Git除外】ビルド成果物
    └── node_modules/        【Git除外】依存パッケージ
```

---

## 2. フォルダごとの役割と格納ルール

### ① 機密情報・認証データ（Git除外対象）
* **対象**: `.env`, `.env.*`, `admin/data/users.json`, `admin/data/tokens.json`
* **ルール**:
  * **Gitには絶対にコミットしない（`.gitignore` 必須）**。
  * パスワードハッシュ、メールアドレス、APIキー、リセットトークン等をソースコード内に直書きしない。
  * サーバー側で管理画面から更新される運用データ（`admin/data/` 配下）は、自動デプロイ時に上書きされないよう転送対象から除外する。

### ② 共通パーツ・アセット（`includes/`, `assets/`）
* メインサイト全体で共通利用するヘッダー・フッターは `includes/` に集約する。
* メインサイト用の CSS・JS・画像は `assets/` 配下の該当フォルダに整理して格納する。

### ③ 独立セクション（`travel/`）
* サブドメイン（`travel.hirotaka.net` 等）や独立コンテンツとして運用する領域。
* 専用の `includes/` と `assets/` を内部に持ち、メインサイト側と疎結合に保つ。

### ④ 3Dビューワーアプリ（`3d-space-viewer/`）
* React + Vite によるフロントエンドアプリ。
* 編集は `src/` や `public/` に対して行い、`node_modules/` およびビルド成果物 `dist/` は Git 管理外とする。

---

## 3. 新規ページ・新規機能を作成する時の配置ルール

今後新しいページやLPを追加する際は、以下のルールに沿って配置します。

### A. 単一のシンプルな下層ページ（例: `service.php`, `faq.php`）
* **配置場所**: プロジェクトルート直下 `{ページ名}.php`
* **スタイル**: `assets/css/` 配下（既存の `style.css` へ追記、または新規 `{ページ名}.css` を作成）
* **画像**: `assets/images/` 配下（点数が多い場合は `assets/images/{ページ名}/`）

### B. 独立したLP・サブサイト・SPA機能（専用画像や専用JSが多い場合）
1つのフォルダに完結させてカプセル化（独立）します。
* **PHP / HTML本体**: `{機能名}/index.php`（または Vite 等でビルドするアプリ構成）
* **専用パーツ**: `{機能名}/includes/`
* **専用アセット**: `{機能名}/assets/{css,js,images}/`

### C. 共通パーツの呼び出し規約
ヘッダー・フッターは車輪の再発明をせず、必ず `includes/` から読み込みます。
```php
<?php
$page_title = 'ページタイトル';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ページ固有コンテンツ -->

<?php
require_once __DIR__ . '/includes/footer.php';
?>
```

---

## 4. パス指定の重要ルール

フォルダ移動や環境差（ローカル・ステージング・本番）によるリンク切れや読み込みエラーを防ぐため、以下に注意します。

* **PHPのファイル読み込み**: 必ず `__DIR__` を起点に記述する（例: `require_once __DIR__ . '/includes/header.php';`）。
* **データファイルの参照**: `admin/auth.php` のように定数（`__DIR__ . '/data/...'`）で定義し、複数箇所に相対パスを散らさない。
* **ハードコードされた本番ドメイン**: リンクやAPI呼び出しに本番ドメインを直接書かず、相対パスまたは環境に応じた設定を使用する（`.htaccess` のリダイレクト設定を除く）。

---

## 5. Git運用・環境分離ルール

* **リモートリポジトリ**: `git@github.com:kousou8888/voyaft.git`
* **`main` ブランチ**: 本番稼働中の安定コード。
* **`staging` ブランチ**: テスト・ステージング確認用コード。
* **開発フロー**:
  1. 普段の開発・修正は `staging` ブランチで行う（GitHub へのプッシュでさくらのレンタルサーバーのステージング環境へ自動デプロイ）。
  2. ステージング環境で表示・動作を確認。
  3. 問題なければ `main` にマージして履歴を確定。本番サーバーへの反映は誤爆・事故防止のため**手動で慎重に行う（本番自動デプロイは行わない）**。
* **サーバー同期・デプロイ時の注意**:
  * **`.htaccess` の保護**: ステージング環境のベーシック認証や本番固有のリダイレクト設定が上書き消去されないよう、自動デプロイでは `.htaccess` を転送対象外（保護）とする。
  * **`admin/data/` の保護**: サーバー上の管理画面から更新されたブログ・実績データや認証情報（`users.json`）がローカルの古いデータで巻き戻らないよう、自動デプロイでは `admin/data/` を除外する。
  * バックアップコピーファイル（`index copy.php`、`travel/about copy.php` 等）は新規作成せず、バージョン管理は Git ブランチ・コミットで行う。

---

## 6. AIアシスタント向け動作規約（クレジット・トークン消費削減）

AIアシスタント（Antigravity等）は、クレジットおよびトークンを無駄に消費しないため、**以下のファイル・フォルダを調査・検索・自動読み込みの対象外（完全無視）とすること**。

### ① 【完全探索禁止】外部ライブラリ・依存パッケージ・ビルド成果物
数千〜数万ファイルにおよび、変更も不要なため、コード検索（grep）や参照の対象から完全に除外する。
* `node_modules/`, `*/node_modules/`（特に `3d-space-viewer/node_modules/`）
* `3d-space-viewer/dist/`
* `package-lock.json`（巨大な自動生成ロックファイル）
* `vendor/`, `*/vendor/`

### ② 【読み込み禁止】圧縮コード・ソースマップ・フォント
1行に数万文字が圧縮されており、読み込むとトークンを激しく消費するため除外する。
* `*.min.js`, `*.min.css`
* `*.map`
* `*.woff`, `*.woff2`, `*.ttf`, `*.eot`, `*.otf`

### ③ 【読み込み禁止】メディア・3Dモデル・バイナリファイル
テキストとして解釈できず、読み込みコストが高いため除外する。
* 画像アセット: `*.jpg`, `*.jpeg`, `*.png`, `*.webp`, `*.gif`, `*.ico`, `*.svg`（`assets/images/`, `travel/assets/images/` 等）
* 動画・音声: `*.mp4`, `*.mov`, `*.mp3`, `*.wav`, `*.ogg`
* 3Dモデル・バイナリ: `*.glb`, `*.gltf`, `*.bin`, `*.db`, `*.sqlite`, `*.sqlite3`

### ④ 【全件読み込み禁止】運用データ・機密ファイル
* `admin/data/users.json`, `admin/data/tokens.json`
* `admin/data/portfolio/*.json`, `admin/data/travel/*.json`（明示的にデータ修正を指示されない限り、中身を全件読み込まないこと）

### ⑤ AIのコマンド実行・探索ルール
* コード検索（grep / find）を実行する際は、必ず `--exclude-dir={node_modules,dist,.git,images,models,data}` 等を指定すること。
* ファイルを閲覧する際は、ファイル全体を無暗に読まず、対象行や関数を絞り込んで部分読み込みを行うこと。
