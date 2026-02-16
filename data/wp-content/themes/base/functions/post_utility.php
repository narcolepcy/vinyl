<?php
/* ===============================================
#記事作成時
=============================================== */

//投稿内のimgタグの相対パスをテーマディレクトリへのリンクに置換
function replaceImagePath($arg) {
$content = str_replace('"images/', '"' . get_stylesheet_directory_uri() . '/assets/build/images/', $arg);
return $content;
}
add_action('the_content', 'replaceImagePath');

//マルチバイトでスラッグが設定されるのを防ぐ
function auto_post_slug( $slug, $post_ID, $post_status, $post_type ) {
	if ( preg_match( '/(%[0-9a-f]{2})+/', $slug ) ) {
		$slug = utf8_uri_encode( $post_type ) . '-' . $post_ID;
	}
	return $slug;
}
add_filter( 'wp_unique_post_slug', 'auto_post_slug', 10, 4 );

/* more-linkのハッシュ消し */
function remove_more_jump_link($link) {
$offset = strpos($link, '#more-');
	if ($offset) {
		$end = strpos($link, '"',$offset);
	}
	if ($end) {
		$link = substr_replace($link, '', $offset, $end-$offset);
	}
return $link;
}
add_filter('the_content_more_link', 'remove_more_jump_link');
/* ===============================================
#アイキャッチ周り
=============================================== */
//アイキャッチを有効化
add_theme_support('post-thumbnails');

//アイキャッチ画像のURL取得
function get_eyeCatch_url() {
	$image_id = get_post_thumbnail_id();
	$image_url = wp_get_attachment_image_src($image_id,'thumbnail', true);
	echo $image_url[0];
};

/* アイキャッチ画像をRSSに出力する*/
function do_post_thumbnail_feeds($content) {
	global $post;
	if(has_post_thumbnail($post->ID)) {
		$content = '<div>' . get_the_post_thumbnail($post->ID) . '</div>' . $content;
	}else{
		$content = '<div><img src="'.catch_that_image().'" alt="'.get_the_title().'" title="'.get_the_title().'" ></div>' . $content;
	};
	return $content;
}
add_filter('the_excerpt_rss', 'do_post_thumbnail_feeds');
add_filter('the_content_feed', 'do_post_thumbnail_feeds');

/* ===============================================
#記事出力時
=============================================== */
//絵文字の自動挿入を無効にする
function disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'disable_emoji' );

// 投稿内、最初の画像を取得する
function catch_that_image() {
	global $post, $posts;
	$first_img = '';
	$permalink = get_permalink();
	ob_start();
	ob_end_clean();
	$output = preg_match_all('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $post->post_content, $matches);
	$first_img = $matches [1] [0];

	if(empty( $matches [1] [0])){ //画像が無いときは表示しない
		$first_img ='';
	}
	return $first_img;
};
// 投稿内、最初の画像「サムネイル」を取得する
function catch_that_image_thumb() {
	global $post, $posts;
	$first_img = '';
	$permalink = get_permalink();
	ob_start();
	ob_end_clean();
	$output = preg_match_all('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $post->post_content, $matches);
	$first_img = $matches [1] [0];

	$str = $first_img;
	$Extensionstr = substr($str, -4);
	$Imagestr = substr($str, 0, -4);
	$first_img = $Imagestr.'-150x150'.$Extensionstr;

	if(empty( $matches [1] [0])){ //画像が無いときは表示しない
		$first_img ='';
	}
		return $first_img;
};

//文字数を決めて本文を出力
function winexcerpt($length = 100) {
	global $post;

	$content_f = get_the_content();
	$content_f = apply_filters('the_content', $content_f );
	$contentLength = mb_strlen($content_f);

	//その後加工。
	if($contentLength > $length){
		$content = mb_substr(strip_tags($content_f),0,$length);
		return $content.'...';
	}
 }

//文字数を決めてタイトルを出力
function winexcerptT($length = 100) {
	global $post;
	$titleLength = mb_strlen($post->post_title);
	$content = mb_substr(strip_tags($post->post_title),0,$length);

	if($titleLength>$length){
		return $content.'…';
	}else{
		return $content;
	}
}

/* ===============================================
#カテゴリ・タクソノミー
=============================================== */
//引数IDのカテゴリに以下に記事が含まれているかを真/偽で返す
function in_category_family( $parent ) {
	if ( empty($parent) )
	return false;

	if ( in_category($parent) )
	return true;

	$parent = get_category($parent);
	foreach ( (get_the_category()) as $child ) {
	$child = get_category($child->cat_ID);
	if ( cat_is_ancestor_of($parent, $child) )
	return true;
	}

	return false;
}

//アーカイブページ・シングルページでトップレベルのカテゴリを取得
function get_top_cat($tax = 'category'){
	global $post;
	if(is_category()){
		$data = get_queried_object();
		$cat_ID = $data ->cat_ID;
	}elseif(is_single()){
		$data = get_the_category($post->ID);
		$cat_ID =  $data[0]->term_id;
	}

	$ancestors = array_reverse(get_ancestors($cat_ID, $tax));

	if($ancestors){
		$top_cat = $ancestors[0];
	}else{
		$top_cat = $cat_ID ;
	}

	return $top_cat;
}

//アーカイブページで現在のタクソノミー情報をクラスオブジェクトで返す
function get_current_term(){
	$id;
	$tax_slug;

	if(is_category()){
	 $tax_slug = "category";
	 $id = get_query_var('cat');
	}else if(is_tag()){
	 $tax_slug = "post_tag";
	 $id = get_query_var('tag_id');
	}else if(is_tax()){
	 $tax_slug = get_query_var('taxonomy');
	 $term_slug = get_query_var('term');
	 $term = get_term_by("slug",$term_slug,$tax_slug);
	 $id = $term->term_id;
	}

	return get_term($id,$tax_slug);
}

//シングル記事の所属するタームを全てリンク付きhtmlを含んだ配列で出力
function get_current_term_link($tax){
	$term_data = get_the_terms( $post->ID, $tax);
	$this_ansester_link = '';
	$this_term_link = '';
	$this_term_link_array = array();
	$this_term_name = '';
	$this_term_array = array();

	$term_data = array_reverse($term_data);

	foreach($term_data as $term){
		 $this_term = $term->term_id;
		 //$this_term_array[] = $this_term;

		 $ans_array = get_ancestors( $this_term, $tax);

		 $this_term_data_link = get_term_link( $this_term, $tax );
		 $this_term_link_array[] = '<a href="' . esc_url( $this_term_data_link ) . '">' . $term->name . '</a>';
	}

	return $this_term_link_array;
}

/* ===============================================
#作品関連のヘルパー関数
=============================================== */

/**
 * 関連ニュースを取得する
 * NEWSの related_works フィールドから逆引き
 *
 * @param int $post_id 作品のID（comics または series）
 * @param int $limit 取得件数（デフォルト3件）
 * @return array WP_Postオブジェクトの配列
 */
function vinyl_get_related_news($post_id, $limit = 3) {
	$args = [
		'post_type'      => 'news',
		'posts_per_page' => $limit,
		'meta_query'     => [
			[
				'key'     => 'related_works',
				'value'   => sprintf(':"%d";', $post_id),
				'compare' => 'LIKE',
			],
		],
		'orderby'        => 'date',
		'order'          => 'DESC',
	];

	return get_posts($args);
}

/**
 * 関連ニュースの総数を取得
 *
 * @param int $post_id 作品のID
 * @return int ニュース件数
 */
function vinyl_get_related_news_count($post_id) {
	$args = [
		'post_type'      => 'news',
		'posts_per_page' => -1,
		'meta_query'     => [
			[
				'key'     => 'related_works',
				'value'   => sprintf(':"%d";', $post_id),
				'compare' => 'LIKE',
			],
		],
		'fields'         => 'ids',
	];

	$posts = get_posts($args);
	return count($posts);
}

/**
 * 著者の関連作品を取得する
 *
 * @param int $author_id 著者のID
 * @param string|array $post_type 投稿タイプ（デフォルト: comics, series）
 * @param int $limit 取得件数（デフォルト4件）
 * @param int $exclude_id 除外する投稿ID
 * @return array WP_Postオブジェクトの配列
 */
function vinyl_get_author_works($author_id, $post_type = ['comics', 'series'], $limit = 4, $exclude_id = 0) {
	$args = [
		'post_type'      => $post_type,
		'posts_per_page' => $limit,
		'meta_query'     => [
			[
				'key'     => 'author',
				'value'   => sprintf(':"%d";', $author_id),
				'compare' => 'LIKE',
			],
		],
		'post__not_in'   => $exclude_id ? [$exclude_id] : [],
		'orderby'        => 'date',
		'order'          => 'DESC',
	];

	return get_posts($args);
}

/**
 * 著者の表示名を取得（HTML可）
 * display_nameフィールドがあればそれを、なければタイトルを返す
 *
 * @param int|WP_Post $author 著者の投稿ID or オブジェクト
 * @return string HTML（rubyタグ許可）
 */
function vinyl_get_author_display_name($author) {
	if (is_numeric($author)) {
		$author = get_post($author);
	}

	if (!$author) {
		return '';
	}

	$display_name = get_field('display_name', $author->ID);

	if ($display_name) {
		return wp_kses($display_name, vinyl_allowed_ruby_tags());
	}

	return esc_html(get_the_title($author));
}

/**
 * 作品の表示タイトルを取得（HTML可）
 * display_titleフィールドがあればそれを、なければタイトルを返す
 *
 * @param int $post_id 投稿ID
 * @return string HTML（rubyタグ許可）
 */
function vinyl_get_display_title($post_id = null) {
	if (!$post_id) {
		$post_id = get_the_ID();
	}

	$display_title = get_field('display_title', $post_id);

	if ($display_title) {
		return wp_kses($display_title, vinyl_allowed_ruby_tags());
	}

	return esc_html(get_the_title($post_id));
}

/**
 * ルビ用に許可するHTMLタグ
 *
 * @return array wp_kses用の許可タグ配列
 */
function vinyl_allowed_ruby_tags() {
	return [
		'ruby' => [],
		'rt'   => [],
		'rp'   => [],
	];
}

/* ===============================================
#NEWバッジ判定
=============================================== */

/**
 * 単話がNEWかどうかを判定（全体で最新2件）
 *
 * @param int $episode_id 単話のID
 * @param int $new_count NEWとする件数（デフォルト2件）
 * @return bool NEWならtrue
 */
function vinyl_is_new_episode($episode_id, $new_count = 2) {
	static $new_episode_ids = null;

	if ($new_episode_ids === null) {
		$latest = get_posts([
			'post_type'      => 'episode',
			'posts_per_page' => $new_count,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
		]);
		$new_episode_ids = $latest;
	}

	return in_array($episode_id, $new_episode_ids);
}

/**
 * 連載作品の単話がNEWかどうかを判定（その作品内で最新2件）
 *
 * @param int $episode_id 単話のID
 * @param int $series_id 連載作品のID
 * @param int $new_count NEWとする件数（デフォルト2件）
 * @return bool NEWならtrue
 */
function vinyl_is_new_episode_in_series($episode_id, $series_id, $new_count = 2) {
	static $cache = [];

	if (!isset($cache[$series_id])) {
		$latest = get_posts([
			'post_type'      => 'episode',
			'posts_per_page' => $new_count,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
			'meta_query'     => [
				[
					'key'     => 'parent_series',
					'value'   => $series_id,
					'compare' => '=',
				],
			],
		]);
		$cache[$series_id] = $latest;
	}

	return in_array($episode_id, $cache[$series_id]);
}

/**
 * 単行本の巻がNEWかどうかを判定（全体で最新2件）
 *
 * @param int $volume_id 巻のID
 * @param int $new_count NEWとする件数（デフォルト2件）
 * @return bool NEWならtrue
 */
function vinyl_is_new_volume($volume_id, $new_count = 2) {
	static $new_volume_ids = null;

	if ($new_volume_ids === null) {
		$latest = get_posts([
			'post_type'      => 'comics_volume',
			'posts_per_page' => $new_count,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
		]);
		$new_volume_ids = $latest;
	}

	return in_array($volume_id, $new_volume_ids);
}

/**
 * 単行本の巻がNEWかどうかを判定（その単行本内で最新2件）
 *
 * @param int $volume_id 巻のID
 * @param int $comics_id 単行本のID
 * @param int $new_count NEWとする件数（デフォルト2件）
 * @return bool NEWならtrue
 */
function vinyl_is_new_volume_in_comics($volume_id, $comics_id, $new_count = 2) {
	static $cache = [];

	if (!isset($cache[$comics_id])) {
		$latest = get_posts([
			'post_type'      => 'comics_volume',
			'posts_per_page' => $new_count,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
			'meta_query'     => [
				[
					'key'     => 'parent_comics',
					'value'   => $comics_id,
					'compare' => '=',
				],
			],
		]);
		$cache[$comics_id] = $latest;
	}

	return in_array($volume_id, $cache[$comics_id]);
}

/* ===============================================
#サイト共通設定
=============================================== */

/**
 * ヘッダーロゴを取得
 *
 * @param string $size 画像サイズ（デフォルト: full）
 * @return array|false ACF画像配列 or false
 */
function vinyl_get_header_logo($size = 'full') {
	$logo = get_field('header_logo', 'site_settings');
	return $logo ?: false;
}

/**
 * フッターロゴを取得
 * 未設定の場合はヘッダーロゴを返す
 *
 * @param string $size 画像サイズ（デフォルト: full）
 * @return array|false ACF画像配列 or false
 */
function vinyl_get_footer_logo($size = 'full') {
	$logo = get_field('footer_logo', 'site_settings');
	if ($logo) {
		return $logo;
	}
	// フッターロゴ未設定の場合はヘッダーロゴを使用
	return vinyl_get_header_logo($size);
}

/**
 * ロゴのimgタグを出力
 *
 * @param string $type 'header' or 'footer'
 * @param string $size 画像サイズ
 * @param array $attr 追加属性
 * @return string imgタグ or 空文字
 */
function vinyl_logo_img($type = 'header', $size = 'full', $attr = []) {
	$logo = ($type === 'footer') ? vinyl_get_footer_logo($size) : vinyl_get_header_logo($size);

	if (!$logo) {
		return '';
	}

	$default_attr = [
		'src'    => esc_url($logo['url']),
		'alt'    => esc_attr($logo['alt'] ?: get_bloginfo('name')),
		'width'  => $logo['width'],
		'height' => $logo['height'],
	];

	$attributes = array_merge($default_attr, $attr);
	$attr_string = '';
	foreach ($attributes as $key => $value) {
		if ($value !== '') {
			$attr_string .= sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
		}
	}

	return '<img' . $attr_string . '>';
}
