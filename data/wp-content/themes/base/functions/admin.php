<?php
//カスタムメニューのエリア定義
//出力はこんな感じで。
//wp_nav_menu(array('theme_location' => 'nav'));

register_nav_menus(array('gnavi' => 'グローバル'));
register_nav_menus(array('sitemap' => 'サイトマップ'));

//ログイン画面のロゴ変更 設定内容は適宜変更
function login_logo() {
	echo '<style type="text/css">
	  body.login { background-color:#fff!important;}
		.login h1 a {
			background-image: url('.get_stylesheet_directory_uri().'/assets/build/images/logo.png)!important;
			width:100px;
			height:100px;
			background-size:100px 100px;
			display:block;
			margin-left:auto;
			margin-right:auto;
		}
		</style>';
}
add_action('login_head', 'login_logo');

/* ビジュアルエディタにオリジナルのcssを読ませる */
add_editor_style('css/editor-style.css');
function custom_editor_settings( $initArray ){
	$initArray['body_class'] = 'editor-area';
	 return $initArray;
}
add_filter( 'tiny_mce_before_init', 'custom_editor_settings' );

/* ビジュアルエディタからｈ3までを除去 */
function custom_editor_settingsp( $initArray ){
	$initArray['theme_advanced_blockformats'] = 'p,address,pre,code,h4,h5,h6';
	return $initArray;
}
add_filter( 'tiny_mce_before_init', 'custom_editor_settingsp' );




//-----------------------------------------------------
// WebPのアップロードを許可
//-----------------------------------------------------
function add_upload_mines($mines) {
	$mines['webp'] = 'image/webp';
	return $mines;
}
add_filter('mime_types', 'add_upload_mines');

//-----------------------------------------------------
// 投稿メニューを非表示
//-----------------------------------------------------
function remove_menus () {
	remove_menu_page( 'edit.php' );
}
add_action('admin_menu', 'remove_menus');


//-----------------------------------------------------
// ニュースにブロックエディタを有効化
// （Classic Editorプラグイン有効時でもGutenbergを使用）
// ※他のCPTはcustom_post.phpでeditorサポートなしに設定済み
//-----------------------------------------------------
add_filter('use_block_editor_for_post_type', function($use_block_editor, $post_type) {
    if ($post_type === 'news') {
        return true;
    }
    return $use_block_editor;
}, 10, 2);


//-----------------------------------------------------
// オプションメニュー
//-----------------------------------------------------
// オプションページの定義
if ( function_exists( 'acf_add_options_page' ) ) {
    acf_add_options_page( [
      'page_title' => 'サイト共通設定',
      'menu_title' => 'サイト共通設定',
      'menu_slug' => 'site_settings',
      'capability' => 'edit_posts',
      'parent_slug' => '',
      'position' => 3,
      'icon_url' => 'dashicons-admin-site-alt3',
      'redirect' => false,
      'post_id' => 'site_settings'
    ] );
}


//-----------------------------------------------------
// 【一時ツール】DB内のACFフィールドグループを削除
// 使用後は削除してください
//-----------------------------------------------------
add_action('admin_menu', function() {
    add_management_page(
        'ACFフィールド整理',
        'ACFフィールド整理',
        'manage_options',
        'acf-cleanup',
        'vinyl_acf_cleanup_page'
    );
});

function vinyl_acf_cleanup_page() {
    // 削除処理
    if (isset($_POST['delete_acf_groups']) && check_admin_referer('acf_cleanup_nonce')) {
        $groups_to_delete = isset($_POST['acf_groups']) ? array_map('intval', $_POST['acf_groups']) : [];
        foreach ($groups_to_delete as $post_id) {
            wp_delete_post($post_id, true);
        }
        echo '<div class="notice notice-success"><p>' . count($groups_to_delete) . '件のフィールドグループを削除しました。</p></div>';
    }

    // JSON管理されているキーを取得
    $json_keys = [];
    $json_dir = get_stylesheet_directory() . '/acf-json';
    if (is_dir($json_dir)) {
        $files = glob($json_dir . '/*.json');
        foreach ($files as $file) {
            $data = json_decode(file_get_contents($file), true);
            if (isset($data['key'])) {
                $json_keys[] = $data['key'];
            }
        }
    }

    // DB内のACFフィールドグループを取得
    $db_groups = get_posts([
        'post_type' => 'acf-field-group',
        'posts_per_page' => -1,
        'post_status' => ['publish', 'acf-disabled'],
    ]);

    echo '<div class="wrap">';
    echo '<h1>ACFフィールドグループ整理</h1>';
    echo '<p>チェックしたフィールドグループを削除します。<strong>JSON管理されているものは削除対象外</strong>です。</p>';

    if (empty($db_groups)) {
        echo '<p>DBにフィールドグループがありません。</p>';
    } else {
        echo '<form method="post">';
        wp_nonce_field('acf_cleanup_nonce');
        echo '<table class="widefat striped">';
        echo '<thead><tr><th><input type="checkbox" id="check-all"></th><th>タイトル</th><th>キー</th><th>状態</th></tr></thead>';
        echo '<tbody>';

        foreach ($db_groups as $group) {
            $key = get_post_meta($group->ID, '_acf_field_group_key', true);
            if (!$key) {
                // 古い形式のキー取得
                $content = maybe_unserialize($group->post_content);
                $key = is_array($content) && isset($content['key']) ? $content['key'] : '';
            }
            $is_json = in_array($key, $json_keys);
            $status = $is_json ? '<span style="color:green;">JSON管理</span>' : '<span style="color:orange;">DB管理</span>';

            echo '<tr>';
            echo '<td>';
            if (!$is_json) {
                echo '<input type="checkbox" name="acf_groups[]" value="' . esc_attr($group->ID) . '" class="acf-group-checkbox">';
            } else {
                echo '-';
            }
            echo '</td>';
            echo '<td>' . esc_html($group->post_title) . '</td>';
            echo '<td><code>' . esc_html($key) . '</code></td>';
            echo '<td>' . $status . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
        echo '<p><input type="submit" name="delete_acf_groups" class="button button-primary" value="選択したフィールドグループを削除" onclick="return confirm(\'本当に削除しますか？\')">';
        echo '</p></form>';

        echo '<script>document.getElementById("check-all").addEventListener("change",function(){document.querySelectorAll(".acf-group-checkbox").forEach(function(cb){cb.checked=this.checked}.bind(this))});</script>';
    }

    echo '<hr><h2>JSON管理中のフィールドグループ</h2>';
    echo '<ul>';
    foreach ($json_keys as $key) {
        echo '<li><code>' . esc_html($key) . '</code></li>';
    }
    echo '</ul>';

    echo '</div>';
}


//-----------------------------------------------------
// 【一時ツール】ダミーデータ投入
// 使用後は削除してください
//-----------------------------------------------------
add_action('admin_menu', function() {
    add_management_page(
        'ダミーデータ投入',
        'ダミーデータ投入',
        'manage_options',
        'vinyl-dummy-data',
        'vinyl_dummy_data_page'
    );
});

function vinyl_dummy_data_page() {
    echo '<div class="wrap">';
    echo '<h1>ダミーデータ投入</h1>';

    // 投入処理
    if (isset($_POST['insert_dummy_data']) && check_admin_referer('vinyl_dummy_nonce')) {
        $result = vinyl_insert_dummy_data();
        echo '<div class="notice notice-success"><p>ダミーデータを投入しました。</p>';
        echo '<ul>';
        foreach ($result as $type => $count) {
            echo '<li>' . esc_html($type) . ': ' . intval($count) . '件</li>';
        }
        echo '</ul></div>';
    }

    // 削除処理
    if (isset($_POST['delete_dummy_data']) && check_admin_referer('vinyl_dummy_nonce')) {
        $result = vinyl_delete_dummy_data();
        echo '<div class="notice notice-warning"><p>ダミーデータを削除しました。</p>';
        echo '<ul>';
        foreach ($result as $type => $count) {
            echo '<li>' . esc_html($type) . ': ' . intval($count) . '件削除</li>';
        }
        echo '</ul></div>';
    }

    echo '<p>テスト用のダミーデータを投入します。すべてのカスタム投稿タイプとACFフィールドにサンプルデータが入ります。</p>';
    echo '<p><strong>注意:</strong> 本番環境では使用しないでください。</p>';

    echo '<form method="post" style="margin-top:20px;">';
    wp_nonce_field('vinyl_dummy_nonce');
    echo '<p>';
    echo '<input type="submit" name="insert_dummy_data" class="button button-primary" value="ダミーデータを投入" onclick="return confirm(\'ダミーデータを投入しますか？\')">';
    echo ' ';
    echo '<input type="submit" name="delete_dummy_data" class="button button-secondary" value="ダミーデータを削除" onclick="return confirm(\'ダミーデータをすべて削除しますか？\')" style="margin-left:10px;">';
    echo '</p>';
    echo '</form>';

    // 現在のダミーデータ数を表示
    echo '<hr><h2>現在のダミーデータ</h2>';
    $dummy_counts = vinyl_count_dummy_data();
    echo '<table class="widefat striped" style="max-width:400px;">';
    echo '<thead><tr><th>投稿タイプ</th><th>件数</th></tr></thead>';
    echo '<tbody>';
    foreach ($dummy_counts as $type => $count) {
        echo '<tr><td>' . esc_html($type) . '</td><td>' . intval($count) . '</td></tr>';
    }
    echo '</tbody></table>';

    echo '</div>';
}

function vinyl_count_dummy_data() {
    $types = ['author', 'news', 'comics', 'comics_volume', 'series', 'episode'];
    $counts = [];
    foreach ($types as $type) {
        $posts = get_posts([
            'post_type' => $type,
            'posts_per_page' => -1,
            'meta_key' => '_vinyl_dummy_data',
            'meta_value' => '1',
            'post_status' => 'any',
        ]);
        $counts[$type] = count($posts);
    }
    return $counts;
}

function vinyl_delete_dummy_data() {
    $types = ['episode', 'comics_volume', 'news', 'comics', 'series', 'author'];
    $counts = [];
    foreach ($types as $type) {
        $posts = get_posts([
            'post_type' => $type,
            'posts_per_page' => -1,
            'meta_key' => '_vinyl_dummy_data',
            'meta_value' => '1',
            'post_status' => 'any',
        ]);
        $counts[$type] = count($posts);
        foreach ($posts as $post) {
            wp_delete_post($post->ID, true);
        }
    }
    return $counts;
}

function vinyl_insert_dummy_data() {
    $counts = [
        'author' => 0,
        'comics' => 0,
        'comics_volume' => 0,
        'series' => 0,
        'episode' => 0,
        'news' => 0,
    ];

    // ===== 著者 =====
    $authors_data = [
        [
            'title' => '山田太郎',
            'display_name' => '<ruby>山田<rt>やまだ</rt></ruby><ruby>太郎<rt>たろう</rt></ruby>',
            'profile' => "2010年デビュー。代表作「異世界転生ファンタジー」シリーズ。\n趣味は読書とゲーム。"
        ],
        [
            'title' => '鈴木花子',
            'display_name' => '<ruby>鈴木<rt>すずき</rt></ruby><ruby>花子<rt>はなこ</rt></ruby>',
            'profile' => "少女漫画誌で活躍中。繊細なタッチと心理描写が持ち味。\n「恋する乙女」シリーズが大ヒット。"
        ],
        [
            'title' => '佐藤健一',
            'display_name' => '<ruby>佐藤<rt>さとう</rt></ruby><ruby>健一<rt>けんいち</rt></ruby>',
            'profile' => "バトル漫画を得意とするベテラン作家。\n週刊連載を20年以上続けている。"
        ],
    ];

    $author_ids = [];
    foreach ($authors_data as $data) {
        $post_id = wp_insert_post([
            'post_type' => 'author',
            'post_title' => $data['title'],
            'post_status' => 'publish',
        ]);
        if ($post_id) {
            update_post_meta($post_id, '_vinyl_dummy_data', '1');
            update_field('display_name', $data['display_name'], $post_id);
            update_field('author_profile', $data['profile'], $post_id);
            $author_ids[] = $post_id;
            $counts['author']++;
        }
    }

    // ===== 単行本 =====
    $comics_data = [
        [
            'title' => '異世界転生ファンタジー',
            'display_title' => '<ruby>異世界<rt>いせかい</rt></ruby><ruby>転生<rt>てんせい</rt></ruby>ファンタジー',
            'author' => $author_ids[0] ?? null,
            'publish_date' => '2023.04.15',
            'preview_url' => 'https://example.com/preview/isekai',
            'volumes' => [
                ['title' => '1巻', 'date' => '2023.04.15', 'desc' => '主人公が異世界に転生！新たな冒険が始まる。'],
                ['title' => '2巻', 'date' => '2023.08.15', 'desc' => '魔王との出会い。運命の歯車が動き出す。'],
                ['title' => '3巻', 'date' => '2024.01.15', 'desc' => '最終決戦へ！感動のクライマックス。'],
            ],
            'characters' => [
                ['name' => 'ユウキ', 'desc' => '異世界に転生した主人公。正義感が強い。'],
                ['name' => 'リナ', 'desc' => 'エルフの魔法使い。ユウキの仲間。'],
            ],
        ],
        [
            'title' => '恋する乙女',
            'display_title' => '<ruby>恋<rt>こい</rt></ruby>する<ruby>乙女<rt>おとめ</rt></ruby>',
            'author' => $author_ids[1] ?? null,
            'publish_date' => '2022.09.01',
            'preview_url' => 'https://example.com/preview/koi-otome',
            'volumes' => [
                ['title' => '1巻', 'date' => '2022.09.01', 'desc' => '高校生活、恋の始まり。'],
                ['title' => '2巻', 'date' => '2023.02.01', 'desc' => '三角関係!? 揺れる想い。'],
            ],
            'characters' => [
                ['name' => 'さくら', 'desc' => '主人公の女子高生。明るく元気。'],
                ['name' => 'ハルト', 'desc' => 'クラスメイトの男子。クールだけど優しい。'],
            ],
        ],
    ];

    $comics_ids = [];
    foreach ($comics_data as $data) {
        $post_id = wp_insert_post([
            'post_type' => 'comics',
            'post_title' => $data['title'],
            'post_status' => 'publish',
        ]);
        if ($post_id) {
            update_post_meta($post_id, '_vinyl_dummy_data', '1');
            update_field('display_title', $data['display_title'], $post_id);
            if ($data['author']) {
                update_field('author', [$data['author']], $post_id);
            }
            update_field('publish_date', $data['publish_date'], $post_id);
            update_field('preview_url', $data['preview_url'], $post_id);

            // キャラクター
            $characters = [];
            foreach ($data['characters'] as $char) {
                $characters[] = [
                    'name' => $char['name'],
                    'description' => $char['desc'],
                ];
            }
            update_field('characters', $characters, $post_id);

            // 購入リンク
            $digital_links = [
                ['url' => 'https://example.com/kindle', 'name' => 'Kindle'],
                ['url' => 'https://example.com/kobo', 'name' => '楽天Kobo'],
            ];
            update_field('digital_purchase_links', $digital_links, $post_id);

            $store_links = [
                ['url' => 'https://example.com/amazon', 'name' => 'Amazon'],
                ['url' => 'https://example.com/bookstore', 'name' => '書店'],
            ];
            update_field('store_purchase_links', $store_links, $post_id);

            $comics_ids[$data['title']] = $post_id;
            $counts['comics']++;

            // 各巻を登録
            foreach ($data['volumes'] as $vol) {
                $vol_id = wp_insert_post([
                    'post_type' => 'comics_volume',
                    'post_title' => $data['title'] . ' ' . $vol['title'],
                    'post_status' => 'publish',
                ]);
                if ($vol_id) {
                    update_post_meta($vol_id, '_vinyl_dummy_data', '1');
                    update_field('parent_comics', $post_id, $vol_id);
                    update_field('release_date', $vol['date'], $vol_id);
                    update_field('description', $vol['desc'], $vol_id);
                    update_field('preview_url', $data['preview_url'], $vol_id);
                    $counts['comics_volume']++;
                }
            }
        }
    }

    // ===== 連載作品 =====
    $series_data = [
        [
            'title' => '熱血バトルロード',
            'display_title' => '<ruby>熱血<rt>ねっけつ</rt></ruby>バトルロード',
            'author' => $author_ids[2] ?? null,
            'publish_date' => '2024.01.01',
            'preview_url' => 'https://example.com/preview/battle-road',
            'episodes' => [
                ['title' => '第1話 始まりの日', 'date' => '2024.01.01'],
                ['title' => '第2話 宿命の対決', 'date' => '2024.01.15'],
                ['title' => '第3話 覚醒', 'date' => '2024.02.01'],
                ['title' => '第4話 新たなる敵', 'date' => '2024.02.15'],
            ],
            'characters' => [
                ['name' => 'ケンジ', 'desc' => '主人公。最強を目指す熱血少年。'],
                ['name' => 'ライバル・シン', 'desc' => 'ケンジの永遠のライバル。'],
            ],
        ],
        [
            'title' => '日常コメディ学園',
            'display_title' => '<ruby>日常<rt>にちじょう</rt></ruby>コメディ<ruby>学園<rt>がくえん</rt></ruby>',
            'author' => $author_ids[1] ?? null,
            'publish_date' => '2023.10.01',
            'preview_url' => 'https://example.com/preview/nichijo',
            'episodes' => [
                ['title' => '第1話 入学式', 'date' => '2023.10.01'],
                ['title' => '第2話 部活動見学', 'date' => '2023.10.15'],
                ['title' => '第3話 文化祭準備', 'date' => '2023.11.01'],
            ],
            'characters' => [
                ['name' => 'ミキ', 'desc' => 'ボケ担当の主人公。天然。'],
                ['name' => 'ユカ', 'desc' => 'ツッコミ担当の親友。'],
            ],
        ],
    ];

    $series_ids = [];
    foreach ($series_data as $data) {
        $post_id = wp_insert_post([
            'post_type' => 'series',
            'post_title' => $data['title'],
            'post_status' => 'publish',
        ]);
        if ($post_id) {
            update_post_meta($post_id, '_vinyl_dummy_data', '1');
            update_field('display_title', $data['display_title'], $post_id);
            if ($data['author']) {
                update_field('author', [$data['author']], $post_id);
            }
            update_field('publish_date', $data['publish_date'], $post_id);
            update_field('preview_url', $data['preview_url'], $post_id);

            // キャラクター
            $characters = [];
            foreach ($data['characters'] as $char) {
                $characters[] = [
                    'name' => $char['name'],
                    'description' => $char['desc'],
                ];
            }
            update_field('characters', $characters, $post_id);

            // 購入リンク
            $purchase_links = [
                ['url' => 'https://example.com/store1', 'name' => 'コミックウォーカー'],
                ['url' => 'https://example.com/store2', 'name' => 'ニコニコ漫画'],
            ];
            update_field('purchase_links', $purchase_links, $post_id);

            $series_ids[$data['title']] = $post_id;
            $counts['series']++;

            // 各話を登録
            foreach ($data['episodes'] as $ep) {
                $ep_id = wp_insert_post([
                    'post_type' => 'episode',
                    'post_title' => $ep['title'],
                    'post_status' => 'publish',
                ]);
                if ($ep_id) {
                    update_post_meta($ep_id, '_vinyl_dummy_data', '1');
                    update_field('parent_series', $post_id, $ep_id);
                    update_field('episode_date', $ep['date'], $ep_id);
                    update_field('preview_url', $data['preview_url'] . '/' . sanitize_title($ep['title']), $ep_id);
                    $counts['episode']++;
                }
            }
        }
    }

    // ===== ニュース =====
    // ニュースカテゴリのterm_idを取得
    $news_term = get_term_by('slug', 'news', 'news_category');
    $event_term = get_term_by('slug', 'event', 'news_category');
    $media_term = get_term_by('slug', 'media', 'news_category');
    $goods_term = get_term_by('slug', 'goods', 'news_category');

    $news_data = [
        [
            'title' => '「異世界転生ファンタジー」第3巻発売決定！',
            'content' => '<p>大人気シリーズ「異世界転生ファンタジー」の第3巻が2024年1月15日に発売決定！</p><p>今回は感動のクライマックス。見逃せない展開が待っています。</p>',
            'category' => $news_term ? $news_term->term_id : null,
            'related' => [$comics_ids['異世界転生ファンタジー'] ?? null],
        ],
        [
            'title' => '「熱血バトルロード」連載開始のお知らせ',
            'content' => '<p>新連載「熱血バトルロード」が2024年1月より連載開始！</p><p>毎週月曜日更新。熱いバトルをお見逃しなく！</p>',
            'category' => $news_term ? $news_term->term_id : null,
            'related' => [$series_ids['熱血バトルロード'] ?? null],
        ],
        [
            'title' => '作者サイン会開催のお知らせ',
            'content' => '<p>山田太郎先生のサイン会を開催します。</p><p>日時：2024年3月1日 14:00〜<br>場所：渋谷書店本店</p>',
            'category' => $event_term ? $event_term->term_id : null,
            'related' => [$comics_ids['異世界転生ファンタジー'] ?? null],
        ],
        [
            'title' => '「恋する乙女」アニメ化決定！',
            'content' => '<p>大人気少女漫画「恋する乙女」のTVアニメ化が決定しました！</p><p>2025年春放送開始予定。続報をお待ちください。</p>',
            'category' => $media_term ? $media_term->term_id : null,
            'related' => [$comics_ids['恋する乙女'] ?? null],
        ],
        [
            'title' => '「異世界転生ファンタジー」グッズ発売中',
            'content' => '<p>アクリルスタンド、クリアファイル、Tシャツなど多数のグッズが発売中！</p><p>詳しくは公式ショップをチェック。</p>',
            'category' => $goods_term ? $goods_term->term_id : null,
            'related' => [$comics_ids['異世界転生ファンタジー'] ?? null],
        ],
    ];

    foreach ($news_data as $data) {
        $post_id = wp_insert_post([
            'post_type' => 'news',
            'post_title' => $data['title'],
            'post_content' => $data['content'],
            'post_status' => 'publish',
        ]);
        if ($post_id) {
            update_post_meta($post_id, '_vinyl_dummy_data', '1');

            // カテゴリ設定
            if ($data['category']) {
                wp_set_object_terms($post_id, [$data['category']], 'news_category');
            }

            // 関連作品
            $related = array_filter($data['related']);
            if (!empty($related)) {
                update_field('related_works', $related, $post_id);
            }

            $counts['news']++;
        }
    }

    return $counts;
}
