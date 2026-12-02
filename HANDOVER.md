# VINYL サイト構築 引き継ぎ資料

- 作成日：2026-12-02
- 引き継ぎ：武田 → 杉江
- 対象：このリポジトリ（WordPress 一式 + テーマ `data/wp-content/themes/base`）
- 経緯：2026-02-16 で案件停止 → 2026-12-02 に再開準備（環境の更新・フロントの作り直し・作成済みページへの最新デザイン反映）

コーディングの手順と決まりは [CLAUDE.md](CLAUDE.md) にまとめている。Claude Code はこのファイルを自動で読むので、Claude に下層ページを組ませるときもこの決まりで書く。

---

## 1. まず結論（現状サマリー）

| 領域 | 状態 |
| --- | --- |
| 環境 | WordPress **7.1.5**・PHP **8.3**・プラグインすべて最新（2026-12-02） |
| フロントの構成 | **Vite 8 + Tailwind CSS 4 + TypeScript** に作り直し。pug / SCSS は廃止し、PHP テンプレートに Tailwind のクラスを直接書く |
| バックエンド（CPT・ACF・管理画面） | **ほぼ完成**。運用マニュアルあり |
| 作成済みページ | **ヘッダー・SP メニュー・フッター・TOP・NEWS 一覧**。最新デザイン（0522）を反映済み |
| 未作成ページ | NEWS 詳細・連載（一覧・詳細）・単行本（一覧・詳細）・お問い合わせ・ポリシー・404 → **杉江さん担当** |

進め方：

1. `docker compose up -d` と `npm run dev` で立ち上げる（「4. 立ち上げ手順」）
2. 下層ページを 1 ページずつ、Figma → `template_data.php` にデータ → テンプレートに Tailwind で組む（[CLAUDE.md](CLAUDE.md)「下層ページを作る流れ」）
3. 作成済みのパーツ（見出し・ボタン・カード・パンくず・ページ送り・絞り込みタグ）を使い回す

---

## 2. 資料

### Figma

| 種類 | 元ファイル（クライアント共有） | 手元コピー（武田作業用） |
| --- | --- | --- |
| ワイヤー（2/6 光文社様確認済み） | [vinyl / 268-772](https://www.figma.com/design/zo9KOy8wyD5pcUhrl46GzW/vinyl?node-id=268-772) | [作業用 / 1183-4193](https://www.figma.com/design/2WuOuPdzGm7MzZkQ05xrs4/?node-id=1183-4193) |
| 最新デザイン（0522デザイン） | [vinyl / 304-1548](https://www.figma.com/design/zo9KOy8wyD5pcUhrl46GzW/vinyl?node-id=304-1548) | [作業用 / 1183-4195](https://www.figma.com/design/2WuOuPdzGm7MzZkQ05xrs4/?node-id=1183-4195) |

リンク先は見出し用のフレーム。実際の画面はその**下に横並び**で配置されている。手元コピー（ページ「vinyl」）の主なフレーム：

**最新デザイン（実装の基準）**

| 画面 | node-id | 実装 |
| --- | --- | --- |
| PC TOP（☆背景色_採用_PC_TOP） | `1183:238` | ✅ |
| SP TOP（背景明るめグレー） | `1183:2843` | ✅ |
| SP メニュー | `1183:4202` | ✅ |
| PC ニュース一覧 | `1183:556` | ✅ |
| PC ニュース詳細 | `1183:1011` | |
| PC 連載（配信）一覧 | `1183:737` | |
| PC 連載（配信）作品 詳細 | `1183:1147` | |
| PC 単行本一覧 | `1183:874` | |
| PC 単行本 詳細 | `1183:1823` | |
| PC お問い合わせ | `1183:2445` | |
| character 確認用 | `1183:1505` | |
| ロゴ素材 | `1183:541` / `1183:3131` | |

> `1183:34`（PC_TOP）・`1183:2620`（SP_TOP）は旧案。上の「☆背景色_採用」が採用版。

**ワイヤー（構成・要件の確認用）**

| 画面 | node-id |
| --- | --- |
| TOP（1/27 更新） | `1183:3777` |
| お問い合わせ v2 | `1183:3605` |
| 作品一覧 | `1183:3265` / `1183:3336` |
| 配信作品 | `1183:3419` |
| 単行本 | `1183:3938` |
| ニュース一覧 | `1183:3641` |
| ニュース詳細 | `1183:3746` |
| CTA デザインの申し送り（2/6 早見） | `1183:4189` |
| お知らせ記事のコンポーネント | `1183:4199` |

### デザイン上の要件メモ（Figma 上の注記から）

- **TOP の FV**：ロゴは全 15 種（PC・SP 共通、形も色もパターンごとに違う）。背景は黒・白・灰色の 3 種。1 回に出るバリエーションは最大 5 個。ロゴは高さ固定
  - PC TOP は「黒背景 + 青ロゴ」、SP TOP は「灰色背景 + 黄色の筆記体ロゴ」のパターンで描かれている。今の実装は PC・SP とも黒背景 + 青ロゴの 1 パターン（「7. 残課題」）
- 星のアニメーション・背景・ロゴは APNG か GIF で支給（動画は不可）
- 共通ロゴ（ヘッダー・フッター）は管理画面から変更できるようにする → 「サイト共通設定」で対応済み
- ニュースのサムネイルはカテゴリ（NEWS / MEDIA / EVENT / GOODS）ごとに決まったデザイン → アイキャッチがないときに `assets/images/common/news_thumb-*.png` を出す
- SP デザインは **TOP とメニューのみ**。NEWS 一覧の SP は TOP の SP に合わせて組んだ。ほかの下層ページも同じ方針でよいかクライアントに確認する

### その他のドキュメント

- コーディングの手順・決まり：[CLAUDE.md](CLAUDE.md)
- 運用マニュアル（管理画面の入力方法）：[data/wp-content/themes/base/docs/OPERATION_MANUAL.md](data/wp-content/themes/base/docs/OPERATION_MANUAL.md)

---

## 3. 環境構成

```
vinyl/
├── CLAUDE.md                   # コーディングの手順・決まり
├── docker-compose.yml          # php / mysql / wordpress / wp-cli
├── docker/
│   ├── php/                    # PHP 8.3 + Apache の Dockerfile（ポート 80）
│   └── mysql/data/             # MySQL のデータ（DB ごと Git 管理）
└── data/                       # WordPress 一式（コアも Git 管理）
    └── wp-content/
        ├── mu-plugins/         # 自動更新の停止
        ├── plugins/
        └── themes/base/        # ★ 作業対象のテーマ
            ├── *.php           # テンプレート
            ├── template-parts/ # パーツ
            ├── functions/      # CPT・管理画面・データ組み立て・Vite 読み込み
            ├── acf-json/       # ACF フィールド定義（JSON 同期）
            ├── docs/           # 運用マニュアル
            └── assets/         # フロント（Vite + Tailwind）
                ├── images/     # 静的画像
                ├── src/        # main.ts・css・modules
                └── dist/       # ビルド結果（Git 管理外）
```

| 項目 | 内容 |
| --- | --- |
| WordPress | 7.1.5（コアをリポジトリに含む）。自動更新は `mu-plugins/disable-auto-update.php` で停止 |
| PHP | 8.3（`docker/php/Dockerfile` からイメージ `vinyl-php:8.3` を作る。gd・intl・zip・exif 入り） |
| MySQL | 5.7（ポート 3306、DB 名 `vinyl`） |
| URL | http://localhost/ ・管理画面 http://localhost/wp-admin/ |
| フロント | Vite 8.3 + Tailwind CSS 4.3（`@tailwindcss/vite`）+ TypeScript 6 + Swiper 14 |
| Node | 22.12 以上（v24 で確認）。パッケージ管理は **npm**（yarn は廃止） |

有効なプラグイン（すべて最新）：Advanced Custom Fields PRO 6.8 / Yoast SEO 28.9 / WP-PageNavi 3.0 / Intuitive Custom Post Order / Duplicate Post 4.7 / Admin Menu Editor / Show Current Template

---

## 4. 立ち上げ手順

```bash
docker compose up -d --build
```

初回は PHP 8.3 のイメージを作るので数分かかる。

```bash
cd data/wp-content/themes/base/assets
npm install
npm run dev
```

http://localhost/ を開く。管理画面のログイン情報は武田に確認。URL が 404 になるときは `docker compose run --rm wp-cli wp rewrite flush`。

- **開発中**：`npm run dev` の間は `assets/dist/hot` ができ、WordPress は Vite の dev サーバー（localhost:5173）から CSS / JS を読む。Tailwind のクラスを PHP に書いて保存すれば、その場で反映されてブラウザが再読み込みされる
- **ビルド**：`npm run build`（dev は止めてから）。`dist/.vite/manifest.json` を `functions/vite.php` が読んで enqueue する。`dist/` は Git 管理外なので、clone 直後や本番に上げる前は必ずビルドする
- dev を異常終了して `dist/hot` が残ると CSS が当たらなくなる。そのときは `dist/hot` を消す
- `docker/mysql/data` を Git で管理しているため、起動するだけで DB ファイルに差分が出る。DB の変更をコミットするかは都度判断する
- `wordpress` コンテナは同じ `data/` をマウントしているがポート非公開で、実質使っていない
- WP-CLI：`docker compose run --rm wp-cli wp <コマンド>`（DB のパスワードをコマンドに書かない）

---

## 5. バックエンド（実装済み）

### カスタム投稿タイプ（`functions/custom_post.php`）

| スラッグ | 名称 | URL | 備考 |
| --- | --- | --- | --- |
| `news` | NEWS | `/news/` | ブロックエディタ。タクソノミー `news_category`（news / event / media / goods を自動作成） |
| `comics` | 単行本 | `/comics/` | |
| `comics_volume` | 単行本の巻 | 非公開 | 親 `comics` に紐付け。最新刊の表示用 |
| `series` | 連載作品 | `/series/` | |
| `episode` | 単話 | 非公開 | 親 `series` に紐付け。最新話の表示用 |
| `author` | 著者 | `/author/` | |

### ACF（`acf-json/`）

| グループ | 対象 | 主なフィールド |
| --- | --- | --- |
| 作品基本情報 | comics / series | `display_title`（ルビ HTML 可）, `author`, `publish_date`, `preview_url`, `related_series` / `related_comics` |
| サブ画像 | comics | `sub_images`（ギャラリー） |
| 購入はこちら | comics | `digital_purchase_links` / `store_purchase_links`（logo, url, name） |
| 購入はこちら | series | `purchase_links`（logo, url, name） |
| キャラクター | comics / series | `characters`（image, name, description） |
| 特典 | comics | `store_benefits` / `digital_benefits` |
| イベント | comics | `event_banner`, `event_url`, `event_title`, `event_text` |
| グッズ | comics | `goods_banner`, `goods_banner_url`, `goods_list` |
| 巻情報 | comics_volume | `parent_comics`, `release_date`, `description`, `preview_url` |
| 単話情報 | episode | `parent_series`, `episode_date`, `preview_url` |
| ニュース設定 | news | `related_works`（関連作品） |
| 著者情報 | author | `display_name`, `author_profile` |
| サイト共通設定 | オプションページ | `header_logo`, `footer_logo` |

### テンプレートで使えるヘルパー

- `functions/post_utility.php`：`vinyl_get_display_title()` / `vinyl_get_author_display_name()` / `vinyl_allowed_ruby_tags()` / `vinyl_get_related_news()` / `vinyl_get_author_works()` / `vinyl_is_new_episode()`・`vinyl_is_new_volume()`（NEW バッジ = 最新 2 件）/ `vinyl_logo_img()`
- `functions/template_data.php`：`vinyl_cx()`（条件付きクラス）/ `vinyl_img()`（画像 URL）/ `vinyl_get_nav_items()` / `vinyl_get_news_card()` / `vinyl_get_episode_card()` / `vinyl_get_latest_comics_cards()` / `vinyl_get_fv_slides()` / `vinyl_get_news_category_filters()` / `vinyl_get_news_work_filters()` / `vinyl_get_breadcrumb_items()` / `vinyl_get_pagination()`

### DB の中身

ダミーデータ投入済み（単行本 2・連載 2・著者 3・NEWS 5、巻・単話あり）。固定ページ：`lineup` / `policy` / `contact`。
管理画面「ツール → ダミーデータ投入」で投入・削除できる（`functions/admin.php` の一時ツール。公開前に削除）。
単行本が 2 件しかないため、TOP の COMICS は 1 行しか出ない（デザインは 3 列 × 2 行）。

---

## 6. ページごとの構築状況

| ページ | デザイン | テンプレート | 状態 |
| --- | --- | --- | --- |
| ヘッダー・SP メニュー・フッター | ✅ PC / SP | `header.php` / `footer.php` | ✅ 最新デザイン反映済み |
| TOP | ✅ PC / SP | `home.php` + `template-parts/home/*` | ✅ 最新デザイン反映済み（FV は「7. 残課題」） |
| NEWS 一覧 | ✅ PC のみ | `archive-news.php` | ✅ 最新デザイン反映済み。カテゴリ・作品で絞り込み、9 件ごとにページ送り |
| NEWS 詳細 | ✅ | `single-news.php`（仮組み・旧クラス） | ❌ 杉江さん |
| 連載一覧 | ✅ | `archive-series.php` なし | ❌ 杉江さん |
| 連載詳細 | ✅ | `single-series.php` なし | ❌ 杉江さん |
| 単行本一覧 | ✅ | `archive-comics.php` なし | ❌ 杉江さん |
| 単行本詳細 | ✅ | `single-comics.php` なし | ❌ 杉江さん |
| お問い合わせ | ✅ | `page-contact.php`（本文を出すだけ）。フォーム未導入 | ❌ 杉江さん |
| プライバシーポリシー | — | `page-policy.php` | ❌ 杉江さん |
| 404 | — | `404.php`（旧） | ❌ 杉江さん |
| 作品一覧 `/lineup/` | ワイヤーのみ | `page-lineup.php`（旧仕様） | **500 エラー**（「7. 残課題」） |

### 作成済みのパーツ（下層ページで使い回す）

| パーツ | 引数 | 使っている所 |
| --- | --- | --- |
| `template-parts/section-header.php` | `title`, `sub`, `tag`（h1 / h2） | TOP 各セクション、NEWS 一覧 |
| `template-parts/section-btn.php` | `label`, `url` | TOP の一覧ボタン |
| `template-parts/card-news.php` | `vinyl_get_news_card()` の戻り値 | TOP・NEWS 一覧 |
| `template-parts/card-series.php` | `vinyl_get_episode_card()` の戻り値 | TOP SERIES |
| `template-parts/card-comics.php` | `vinyl_get_latest_comics_cards()` の要素 | TOP COMICS |
| `template-parts/breadcrumb.php` | なし（`vinyl_get_breadcrumb_items()` を読む） | NEWS 一覧 |
| `template-parts/pagination.php` | なし（メインクエリ） | NEWS 一覧 |
| `template-parts/filter-tag.php` | `label`, `url`, `active`, `size` | NEWS 一覧の絞り込み |

### JS（`assets/src/modules/`）

| ファイル | 内容 | 目印の属性 |
| --- | --- | --- |
| `spNav.ts` | SP メニューの開閉（Esc・リンクで閉じる、スクロール固定、フォーカス移動） | `data-sp-nav` / `data-sp-nav-toggle` |
| `fvSlider.ts` | FV のスライダー（Swiper の fade・自動再生、番号・進捗バー・作品名の更新。動きを減らす設定では自動再生しない） | `data-fv` / `data-fv-slider` ほか |
| `accordion.ts` | NEWS 一覧の「作品で探す」の開閉 | `data-accordion-trigger` |

---

## 7. 既知の問題・残課題

### 2026-12-02 にやったこと

- WordPress 6.9.1 → 7.1.5、PHP 7.4 → 8.3、プラグイン・翻訳をすべて最新に更新。自動更新を mu-plugin で停止
- フロントを pug / SCSS / Vite 2 / Tailwind 3 から Vite 8 + Tailwind 4 に作り直し。静的 HTML をやめて PHP に直接書く構成にした
- ヘッダー・SP メニュー・フッター・TOP・NEWS 一覧に最新デザイン（0522）を反映
- `/news/category/〇〇/` の 404 を修正（`news_category` を投稿タイプより先に登録）
- テクスチャ画像を縮小（`texture_w.jpg` 6.5MB → 0.84MB、`texture_b.jpg` 7.3MB → 1.24MB）。`logo_fv.gif`（927KB）を WebP（112KB）に変換
- 確認：PC（1280・1440）・タブレット（768・1024）・SP（375）で横スクロールなし、コンソールエラーなし、PHP の警告なし

### 不具合

1. **`/lineup/` が 500 エラー**：`page-lineup.php`・`single-book_work.php`・`single-series_work.php` が旧仕様（投稿タイプ `book_work` / `series_work`）を参照している。最新デザインでは連載一覧・単行本一覧に分かれているので、下層ページを作るときに削除または置き換える

### デザインとの差分・未対応（作成済みページ）

- **FV のパターン**：デザインでは「ロゴ 15 種 × 背景 3 種（黒・白・灰色）」をスライドごとに切り替える。今は黒背景 + 青ロゴの 1 パターンで、SP も同じ見た目（SP の Figma は灰色背景 + 黄色ロゴだが、PC と帯との統一を優先して黒のままにすると決めた）。スライドの画像・作品名も `vinyl_get_fv_slides()` のデモデータ。管理画面で設定する ACF と素材の支給が必要
- **FV・作品カテゴリ帯の背景アニメーション**：プレビューの GIF から WebP に変換して使っている（`fv_grain.webp`・`collection_wave.webp`、動きを減らす設定では `*_static.webp`）。正式な素材が支給されたら差し替える
- フッターのナビの並びは、Figma（top / comics / series / contact / news）ではなくヘッダーと同じ並びにそろえた
- NEWS 一覧のページ番号の灰色は、コントラスト確保のため Figma の #969696 より濃い #6b6b6b にした
- SP TOP の見出し「COMIX」は誤字と判断して「COMICS」にした

### 未対応の機能

- TOP FV を管理画面から設定する仕組み（上記）
- お問い合わせフォーム（`functions/plugin_extend.php` に Contact Form 7 用のフィルターだけある。プラグイン未導入）
- 作品から関連ニュース・関連作品を出す部分（ヘルパーはあるがテンプレートなし）

### 公開前に片付けるもの

- `functions/admin.php` の一時ツール（ダミーデータ投入・ACF クリーンアップ）
- 画像の容量：`star.gif` 1.9MB（WebP にすると大きくなるので GIF のまま）、`spnav_bg.gif` 4.3MB、`bg2.gif` 48MB（WebP に変換して `collection_wave.webp` 1.3MB にしたので、元の GIF は削除してよい）
- **本番サーバーの PHP バージョンを確認**（最新プラグインは PHP 8.2 以上が必要）
- 本番へは `npm run build` した `assets/dist/` を含めて上げる（Git 管理外）
- `.env` が `.gitignore` に入っているのに Git 管理されている（ローカル用の DB 接続情報のみ）
- 不要テーマ（twentytwenty*）・未使用プラグイン（akismet, classic-editor, svg-support, wp-optimize）の整理
- `git stash` に WordPress 自動更新の退避（2026-12-02）が残っている。今回 wp-cli で正式に更新したので不要。`git stash drop` してよい

### 確認が必要なこと（クライアント・デザイナー）

- 下層ページの SP デザイン（現状は TOP とメニューのみ）
- FV のロゴ 15 種・背景・星アニメーションの素材（APNG / GIF）の支給状況
- `/lineup/`（作品一覧）は最新デザインでは連載一覧・単行本一覧に分かれている。固定ページ `lineup` を残すか

---

## 8. コミットのルール

これまでのコミットメッセージは `fix` だけのものが多い。今後は Conventional Commits で、作業ごとに分けてコミットする。

```
feat(series): 連載一覧ページを追加
fix(news): ページ送りの現在ページの色を修正
```

ブランチは `feature/xxx` を切って作業し、`main` に直接コミットしない。
