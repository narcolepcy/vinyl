<?php
/**
 * カスタム投稿タイプ・タクソノミー定義
 *
 * CPT一覧:
 * - news: ニュース（ブロックエディタ使用）
 * - comics: 単行本
 * - comics_volume: 単行本の巻（親comicsに紐付け、最新巻取得用）
 * - series: 連載作品
 * - episode: 単話（親seriesに紐付け、最新話取得用）
 * - author: 著者
 *
 * タクソノミー一覧:
 * - news_category: ニュースカテゴリ
 */

// ===== CPT定義 =====
$vinyl_cpt = [
  // ニュース
  [
    'slug'         => 'news',
    'label'        => 'NEWS',
    'rewrite_slug' => 'news',
    'has_archive'  => 'news',
    'public'       => true,
    'menu_icon'    => 'dashicons-megaphone',
    'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
  ],
  // 単行本
  [
    'slug'         => 'comics',
    'label'        => '単行本',
    'rewrite_slug' => 'comics',
    'has_archive'  => 'comics',
    'public'       => true,
    'menu_icon'    => 'dashicons-book',
    'supports'     => ['title', 'thumbnail'],
  ],
  // 単行本の巻（親comicsに紐付け）
  [
    'slug'         => 'comics_volume',
    'label'        => '単行本の巻',
    'rewrite_slug' => 'comics/volume',
    'has_archive'  => false,
    'public'       => false,
    'menu_icon'    => 'dashicons-index-card',
    'supports'     => ['title', 'thumbnail'],
  ],
  // 連載作品
  [
    'slug'         => 'series',
    'label'        => '連載作品',
    'rewrite_slug' => 'series',
    'has_archive'  => 'series',
    'public'       => true,
    'menu_icon'    => 'dashicons-playlist-audio',
    'supports'     => ['title', 'thumbnail'],
  ],
  // 単話（親seriesに紐付け）
  [
    'slug'         => 'episode',
    'label'        => '単話',
    'rewrite_slug' => 'series/episode',
    'has_archive'  => false,
    'public'       => false,
    'menu_icon'    => 'dashicons-media-text',
    'supports'     => ['title', 'thumbnail'],
  ],
  // 著者
  [
    'slug'         => 'author',
    'label'        => '著者',
    'rewrite_slug' => 'author',
    'has_archive'  => false,
    'public'       => true,
    'menu_icon'    => 'dashicons-admin-users',
    'supports'     => ['title', 'thumbnail'],
  ],
];

add_action('init', function () use ($vinyl_cpt) {
  // --- ニュースカテゴリ ---
  // カテゴリ: ニュース / イベント / メディア化 / グッズ
  register_taxonomy('news_category', ['news'], [
    'labels' => [
      'name'          => __('ニュースカテゴリ'),
      'singular_name' => __('ニュースカテゴリ'),
      'add_new_item'  => __('カテゴリを追加'),
      'edit_item'     => __('カテゴリを編集'),
    ],
    'public'            => true,
    'show_ui'           => true,
    'show_in_rest'      => true,
    'hierarchical'      => true,
    'show_admin_column' => true,
    'rewrite'           => ['slug' => 'news/category', 'with_front' => false],
  ]);

  foreach ($vinyl_cpt as $item) {
    $slug = $item['slug'];
    $name = $item['label'];

    $args = [
      'labels' => [
        'name'               => __($name),
        'singular_name'      => __($name),
        'add_new'            => __('新規追加'),
        'add_new_item'       => __($name . 'を追加'),
        'edit_item'          => __($name . 'を編集'),
        'new_item'           => __('新規' . $name),
        'view_item'          => __($name . 'を表示'),
        'search_items'       => __($name . 'を検索'),
        'not_found'          => __($name . 'が見つかりません'),
        'not_found_in_trash' => __('ゴミ箱に' . $name . 'はありません'),
      ],
      'public'             => $item['public'],
      'publicly_queryable' => $item['public'],
      'show_ui'            => true,
      'show_in_rest'       => true,
      'has_archive'        => $item['has_archive'],
      'rewrite'            => ['slug' => $item['rewrite_slug'], 'with_front' => false],
      'hierarchical'       => false,
      'menu_position'      => 4,
      'menu_icon'          => $item['menu_icon'],
      'supports'           => $item['supports'],
    ];

    register_post_type($slug, $args);
  }

}, 9);


/**
 * デフォルトのニュースカテゴリを作成
 */
add_action('init', function() {
  $default_categories = [
    'news'       => 'ニュース',
    'event'      => 'イベント',
    'media'      => 'メディア化',
    'goods'      => 'グッズ',
  ];

  foreach ($default_categories as $slug => $name) {
    if (!term_exists($slug, 'news_category')) {
      wp_insert_term($name, 'news_category', ['slug' => $slug]);
    }
  }
}, 11);


/**
 * カスタム投稿と紐付いたカスタムタクソノミーを管理画面で表示
 */
class RelatedTAX {
  private $relation = [];
  private $pt;

  public function __construct($excludes_category = []) {
    $this->pt = get_post_type();

    $taxonomy = get_object_taxonomies($this->pt, 'objects');
    foreach ($taxonomy as $tax) {
      if (isset($excludes_category[$this->pt]) && in_array($tax->name, $excludes_category[$this->pt])) {
        continue;
      }
      $this->relation[$tax->name] = $tax;
    }

    add_filter('manage_edit-' . $this->pt . '_columns', [$this, 'addColumn'], 1);
    add_action('manage_' . $this->pt . '_posts_custom_column', [$this, 'add_custom_tax_columns'], 10, 2);
    add_action('restrict_manage_posts', [$this, 'restrict_manage_posts']);
  }

  public function addColumn($columns) {
    foreach ($this->relation as $t) {
      $columns[$t->name] = $t->labels->singular_name;
    }
    return $columns;
  }

  public function add_custom_tax_columns($column, $postid) {
    if (isset($this->relation[$column])) {
      $name = $this->relation[$column]->name;
      $terms = get_the_terms($postid, $name);
      if (is_array($terms) && count($terms) > 0) {
        $term_names = array_map(function($t) {
          return $t->name;
        }, $terms);
        echo esc_html(implode(', ', $term_names));
      }
    }
  }

  public function restrict_manage_posts() {
    global $pagenow;
    if ($pagenow !== 'edit.php') {
      return;
    }

    foreach ($this->relation as $taxonomy) {
      $terms = get_terms([
        'taxonomy'   => $taxonomy->name,
        'hide_empty' => false,
      ]);

      if (empty($terms) || is_wp_error($terms)) {
        continue;
      }

      $selected = isset($_GET[$taxonomy->name]) ? sanitize_text_field($_GET[$taxonomy->name]) : '';

      echo "<select name='" . esc_attr($taxonomy->name) . "' id='" . esc_attr($taxonomy->name) . "' class='postform'>";
      echo "<option value=''>すべての" . esc_html($taxonomy->labels->singular_name) . "</option>";
      foreach ($terms as $term) {
        printf(
          '<option value="%s"%s>%s (%d)</option>',
          esc_attr($term->slug),
          selected($selected, $term->slug, false),
          esc_html($term->name),
          intval($term->count)
        );
      }
      echo "</select>";
    }
  }
}

add_action('admin_head', function() {
  $excludes_category = [
    'post' => ['category', 'post_tag', 'post_format']
  ];
  new RelatedTAX($excludes_category);
});


/**
 * ニュースカテゴリのアーカイブテンプレート
 */
add_filter('template_include', function($template) {
  if (is_tax('news_category')) {
    $alt = locate_template('archive-news.php');
    if ($alt) {
      return $alt;
    }
  }
  return $template;
});


/**
 * 管理画面: 著者カラムを作品一覧に表示
 */
add_action('admin_init', function() {
  // comics投稿一覧に著者カラムを追加
  add_filter('manage_comics_posts_columns', 'vinyl_add_author_column');
  add_action('manage_comics_posts_custom_column', 'vinyl_show_author_column', 10, 2);

  // series投稿一覧に著者カラムを追加
  add_filter('manage_series_posts_columns', 'vinyl_add_author_column');
  add_action('manage_series_posts_custom_column', 'vinyl_show_author_column', 10, 2);
});

function vinyl_add_author_column($columns) {
  $new_columns = [];
  foreach ($columns as $key => $value) {
    $new_columns[$key] = $value;
    if ($key === 'title') {
      $new_columns['work_author'] = '著者';
    }
  }
  return $new_columns;
}

function vinyl_show_author_column($column, $post_id) {
  if ($column === 'work_author') {
    $author = get_field('author', $post_id);
    if ($author) {
      $author_names = [];
      if (is_array($author)) {
        foreach ($author as $a) {
          $author_names[] = get_the_title($a);
        }
      } else {
        $author_names[] = get_the_title($author);
      }
      echo esc_html(implode(', ', $author_names));
    } else {
      echo '—';
    }
  }
}


/**
 * 管理画面: 親投稿カラムを子投稿一覧に表示
 */
add_action('admin_init', function() {
  // comics_volume一覧に親単行本カラムを追加
  add_filter('manage_comics_volume_posts_columns', 'vinyl_add_parent_comics_column');
  add_action('manage_comics_volume_posts_custom_column', 'vinyl_show_parent_comics_column', 10, 2);

  // episode一覧に親連載作品カラムを追加
  add_filter('manage_episode_posts_columns', 'vinyl_add_parent_series_column');
  add_action('manage_episode_posts_custom_column', 'vinyl_show_parent_series_column', 10, 2);
});

function vinyl_add_parent_comics_column($columns) {
  $new_columns = [];
  foreach ($columns as $key => $value) {
    $new_columns[$key] = $value;
    if ($key === 'title') {
      $new_columns['parent_comics'] = '単行本';
    }
  }
  return $new_columns;
}

function vinyl_show_parent_comics_column($column, $post_id) {
  if ($column === 'parent_comics') {
    $parent = get_field('parent_comics', $post_id);
    if ($parent) {
      $edit_link = get_edit_post_link($parent->ID);
      echo '<a href="' . esc_url($edit_link) . '">' . esc_html(get_the_title($parent)) . '</a>';
    } else {
      echo '—';
    }
  }
}

function vinyl_add_parent_series_column($columns) {
  $new_columns = [];
  foreach ($columns as $key => $value) {
    $new_columns[$key] = $value;
    if ($key === 'title') {
      $new_columns['parent_series'] = '連載作品';
    }
  }
  return $new_columns;
}

function vinyl_show_parent_series_column($column, $post_id) {
  if ($column === 'parent_series') {
    $parent = get_field('parent_series', $post_id);
    if ($parent) {
      $edit_link = get_edit_post_link($parent->ID);
      echo '<a href="' . esc_url($edit_link) . '">' . esc_html(get_the_title($parent)) . '</a>';
    } else {
      echo '—';
    }
  }
}
