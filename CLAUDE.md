# VINYL（光文社）WordPress サイト

Figma のデザインを WordPress テーマ（PHP テンプレート + Tailwind CSS v4）に起こすリポジトリ。全体の状況・残課題は `HANDOVER.md` を参照。

## 構成

| 項目 | 内容 |
| --- | --- |
| WordPress | 7.1.5（`data/` にコアごと管理）。自動更新は `data/wp-content/mu-plugins/disable-auto-update.php` で停止 |
| PHP | 8.3（`docker/php/Dockerfile` → イメージ `vinyl-php:8.3`）。最新プラグインは PHP 8.2 以上が必要 |
| DB | MySQL 5.7（`docker/mysql/data` を Git 管理） |
| テーマ | `data/wp-content/themes/base` |
| フロント | `themes/base/assets`：Vite 8 + Tailwind CSS 4（`@tailwindcss/vite`）+ TypeScript + Swiper。Node 22.12 以上、npm |

## コマンド

```bash
docker compose up -d                                   # http://localhost
docker compose run --rm wp-cli wp <command>            # WP-CLI（パスワードをコマンドに書かない）
cd data/wp-content/themes/base/assets && npm install
npm run dev                                            # 開発。dist/hot ができ、WordPress が localhost:5173 から CSS/JS を読む。PHP を保存するとブラウザが再読み込み
npm run build                                          # 本番ビルド（tsc → vite build → dist/.vite/manifest.json）。dev を止めてから実行
```

- `dist/hot` があれば dev サーバー、なければ `dist/.vite/manifest.json` を `functions/vite.php` が読んで enqueue する
- dev を Ctrl+C で止めると `dist/hot` は消える。異常終了で残った場合は手で消す（残っていると CSS が当たらない）

## テーマのファイル

```
themes/base/
├── header.php / footer.php / home.php / archive-news.php …   ページテンプレート（WP のテンプレート階層どおり）
├── template-parts/
│   ├── section-header.php   セクション見出し（args: title, sub, tag）
│   ├── section-btn.php      黒い一覧ボタン（args: label, url）
│   ├── card-news.php        NEWS カード（SP 横並び / PC 縦）
│   ├── card-series.php / card-comics.php / breadcrumb.php / pagination.php
│   └── home/                TOP の各セクション
├── functions/
│   ├── vite.php             Vite の dev / manifest 切り替え
│   ├── template_data.php    テンプレートに渡すデータの組み立て（vinyl_get_*）と vinyl_cx / vinyl_img
│   ├── custom_post.php      CPT・タクソノミー
│   └── init.php / admin.php / post_utility.php / plugin_extend.php
├── acf-json/                ACF フィールド定義（管理画面で変更すると自動で書き出される）
└── assets/
    ├── images/              静的画像（PHP からは vinyl_img('dir/file.png')）
    └── src/
        ├── main.ts          エントリ（CSS の読み込みとモジュールの初期化）
        ├── modules/         画面ごとの TS（data-* 属性で要素を取る）
        └── css/
            ├── app.css      エントリ CSS（@import と @source）
            ├── theme.css    デザイントークン（@theme）と共通ユーティリティ
            ├── base.css     要素の初期スタイル
            └── sections/    Tailwind で書けない部分だけ（Swiper の上書き、マスク、keyframes など）
```

## 下層ページを作る流れ

1. Figma で対象フレームを確認する（下記「Figma」）。PC と SP のフレームを両方見る。SP がないページは TOP の SP の作りに合わせる
2. 必要なデータを `functions/template_data.php` に `vinyl_get_xxx()` として用意する（WP_Query・ACF の取得はテンプレートに直接書かず、配列にして渡す）
3. テンプレート（例 `single-series.php`・`archive-comics.php`）を書き、Tailwind のクラスを直接付ける。繰り返す塊は `template-parts/` に分ける（`get_template_part('template-parts/xxx', null, $args)`）
4. 画像は Figma からダウンロードして `assets/images/<ページ>/` に置く（Figma の一時 URL を本番で参照しない。大きい画像は縮小する）
5. `npm run dev` で http://localhost を PC（1440）と SP（375）で見て、Figma のスクリーンショットと並べて差を詰める
6. 最後に `npm run build` が通ることを確認する

Claude Code で進める場合は「comp-coding」スキル（カンプをコーディング）を使い、Figma MCP の `get_design_context` で取得したコードは参考として、このテーマのトークンとパーツに置き換える。

## Tailwind の決まり

- **モバイルファースト**：クラスなし = SP（375 デザイン）、`md:`（768px〜）= PC（1280 デザイン）
- **値はトークンから**：色 `ink / paper / surface / footer / footer-logo`、文字 `text-2xs(8) xs(10) label(13) sm(14) base(16) lg(18) xl(20) display-sp(60) display(80)`、フォント `font-en`（Bricolage Grotesque）`font-ja`（Noto Sans JP）。デザイン全体で使う値は `theme.css` の `@theme` に足してから使う。任意値（`w-[555px]`）は 1 か所だけの値に限る
- **余白**は 4px 刻みが基本。Figma の実寸に合わせる必要があれば `gap-6.25`（25px）のような v4 の数値指定でよい
- **幅の箱**：`container-site`（1200 + 左右 40、SP 左右 11）、`container-content`（本文 900、左右 24）
- **背景テクスチャ**：`bg-texture-light` / `bg-texture-dark`
- 文字の既定（Bricolage の opsz 14・行間 1.4・字間 0.03em）は body に設定済み。個別に書かない
- 状態は `hover:` `focus-visible:` `aria-expanded:` `data-[state=open]:` などのバリアントで書く。フォーカスは必ず見えるようにする。タップ領域 44px 以上。アニメーションは `motion-safe:` / `motion-reduce:` で分ける
- ホバーで変わる要素には `transition-opacity` / `transition-colors` などと `motion-reduce:transition-none` を付ける。時間は `theme.css` の `--default-transition-duration`（0.3 秒）で共通にしているので `duration-*` は書かない。下線・取り消し線は `underline decoration-transparent hover:decoration-current` のように線の色で出す
- クラス名を文字列連結で組み立てない。条件付きのクラスは `vinyl_cx('基本のクラス', ['追加クラス' => $条件])`
- 同じクラスの組み合わせが 3 回以上出たら `template-parts/` に切り出す

## PHP・TS の決まり

- 出力は必ずエスケープ（`esc_html` / `esc_url` / `esc_attr`、ルビを含むタイトルは `wp_kses($v, vinyl_allowed_ruby_tags())`）
- テンプレート内の変数は `$vinyl_` で始める。template-part への入力は `$args`
- TS は `any` / `unknown` / `class` を使わない。要素はスタイル用のクラスではなく `data-*` 属性で取る
- コメントは関数の 1 行の Doc Block とツール用の指示だけ。説明・区切り線・コメントアウト・TODO は書かない

## Figma

- 元ファイル（クライアント共有）：`zo9KOy8wyD5pcUhrl46GzW`
  - ワイヤーフレーム：node `268-772`
  - 最新デザイン「0522デザイン」：node `304-1548`
- 作業用コピー：`2WuOuPdzGm7MzZkQ05xrs4`（ページ `vinyl` = node `1183:7`）
  - ワイヤーフレーム：node `1183-4193`
  - 最新デザイン：node `1183-4195`
  - PC TOP：`1183:238`（ヘッダー `1183:514`、フッター `1183:432`）
  - SP メニュー：`1183:4202`
  - SP ヘッダー：`1183:3114`
  - SP フッター：`1183:3054`
- Figma に変数（Variables）はない。トークンは `theme.css` にまとめてある
- 下層ページのフレームは、ページ `1183:7` を `get_metadata` で見て名前から探す

## 作成済み / 未作成

- 作成済み（最新デザイン反映済み）：ヘッダー、SP メニュー、フッター、TOP、NEWS 一覧
- 未作成：NEWS 詳細、連載作品（一覧・作品・話）、単行本（一覧・詳細）、作家、お問い合わせ、ポリシー、404。`page-lineup.php` / `single-book_work.php` / `single-series_work.php` は旧仕様の残りで、作り直すときに置き換える
