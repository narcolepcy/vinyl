<?php

const VINYL_SNS_X_URL = 'https://x.com/';
const VINYL_KOBUNSHA_URL = 'https://www.kobunsha.com/';
const VINYL_NEWS_PER_PAGE = 9;
const VINYL_NEWS_WORK_QUERY_VAR = 'work';

/** 条件付きのクラス名を1つの文字列にまとめる（キーがクラス名・値が条件、または値だけ） */
function vinyl_cx(...$args) {
	$classes = [];
	foreach ($args as $arg) {
		if (is_string($arg) && $arg !== '') {
			$classes[] = $arg;
			continue;
		}
		if (!is_array($arg)) {
			continue;
		}
		foreach ($arg as $key => $value) {
			if (is_int($key) && is_string($value) && $value !== '') {
				$classes[] = $value;
			} elseif (is_string($key) && $value) {
				$classes[] = $key;
			}
		}
	}
	return esc_attr(implode(' ', $classes));
}

/** テーマ画像のURLを返す */
function vinyl_img($path) {
	return esc_url(IMG_PATH . ltrim($path, '/'));
}

/** グローバルナビの項目を返す */
function vinyl_get_nav_items() {
	$items = [
		['key' => 'top', 'ja' => 'トップ', 'url' => home_url('/'), 'current' => is_front_page()],
		['key' => 'news', 'ja' => 'ニュース', 'url' => get_post_type_archive_link('news'), 'current' => is_post_type_archive('news') || is_singular('news') || is_tax('news_category')],
		['key' => 'series', 'ja' => '連載作品', 'url' => get_post_type_archive_link('series'), 'current' => is_post_type_archive('series') || is_singular('series')],
		['key' => 'comics', 'ja' => '単行本', 'url' => get_post_type_archive_link('comics'), 'current' => is_post_type_archive('comics') || is_singular('comics')],
		['key' => 'contact', 'ja' => 'お問い合わせ', 'url' => home_url('/contact/'), 'current' => is_page('contact')],
	];

	return array_map(function ($item) {
		$item['url'] = $item['url'] ?: home_url('/');
		return $item;
	}, $items);
}

/** ニュースのカテゴリ（slug と表示ラベル）を返す */
function vinyl_get_news_category($post_id) {
	$terms = get_the_terms($post_id, 'news_category');
	if (!is_array($terms) || !$terms) {
		return ['slug' => 'news', 'label' => 'NEWS'];
	}

	return ['slug' => $terms[0]->slug, 'label' => strtoupper($terms[0]->slug)];
}

/** ニュースカード用のデータを返す */
function vinyl_get_news_card($post) {
	$category = vinyl_get_news_category($post->ID);
	$image = get_the_post_thumbnail_url($post, 'large');

	return [
		'url'      => get_permalink($post),
		'title'    => get_the_title($post),
		'date'     => get_the_date('Y.m.d', $post),
		'datetime' => get_the_date('c', $post),
		'category' => $category['label'],
		'image'    => $image ?: IMG_PATH . 'common/news_thumb-' . $category['label'] . '.png',
	];
}

/** 単話カード（TOP の SERIES）用のデータを返す */
function vinyl_get_episode_card($episode) {
	$series = get_field('parent_series', $episode->ID);
	$series_id = $series ? $series->ID : 0;
	$image = get_the_post_thumbnail_url($episode, 'large');
	if (!$image && $series_id) {
		$image = get_the_post_thumbnail_url($series_id, 'large');
	}

	return [
		'url'         => $series_id ? get_permalink($series_id) : '',
		'preview_url' => get_field('preview_url', $episode->ID) ?: ($series_id ? get_permalink($series_id) : ''),
		'title'       => $series_id ? vinyl_get_display_title($series_id) : '',
		'episode'     => get_the_title($episode),
		'date'        => get_field('episode_date', $episode->ID) ?: get_the_date('Y.m.d', $episode),
		'image'       => $image ?: IMG_PATH . 'home/series_thumb.png',
		'is_new'      => vinyl_is_new_episode($episode->ID),
	];
}

/** 最新の単話を返す */
function vinyl_get_latest_episodes($limit) {
	return get_posts([
		'post_type'      => 'episode',
		'posts_per_page' => $limit,
		'orderby'        => 'date',
		'order'          => 'DESC',
	]);
}

/** 単行本の著者名（ルビ可）を「、」区切りで返す */
function vinyl_get_work_authors($post_id) {
	$authors = get_field('author', $post_id);
	if (!$authors) {
		return '';
	}

	$authors = is_array($authors) ? $authors : [$authors];
	return implode('、', array_filter(array_map('vinyl_get_author_display_name', $authors)));
}

/** 最新刊が出た順に単行本カード（TOP の COMICS）用のデータを返す */
function vinyl_get_latest_comics_cards($limit) {
	$volumes = get_posts([
		'post_type'      => 'comics_volume',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	]);

	$cards = [];
	foreach ($volumes as $volume) {
		$comics = get_field('parent_comics', $volume->ID);
		if (!$comics || isset($cards[$comics->ID])) {
			continue;
		}

		$image = get_the_post_thumbnail_url($volume, 'large') ?: get_the_post_thumbnail_url($comics, 'large');
		$cards[$comics->ID] = [
			'url'    => get_permalink($comics),
			'title'  => vinyl_get_display_title($comics->ID),
			'author' => vinyl_get_work_authors($comics->ID),
			'image'  => $image ?: IMG_PATH . 'home/thumb_comics.png',
			'is_new' => vinyl_is_new_volume($volume->ID),
		];

		if (count($cards) >= $limit) {
			break;
		}
	}

	return array_values($cards);
}

/** TOP の FV スライドを返す（管理画面の設定ができるまではデモ画像） */
function vinyl_get_fv_slides() {
	$titles = [
		'ヒズ・リトル・アンバー／ナツメカズキ',
		'作品タイトル2／作者名2',
		'作品タイトル3／作者名3',
		'作品タイトル4／作者名4',
		'作品タイトル5／作者名5',
	];

	return array_map(function ($title) {
		return [
			'title'  => $title,
			'image'  => IMG_PATH . 'home/fv_slide_01.jpg',
			'width'  => 800,
			'height' => 1026,
		];
	}, $titles);
}

/** ニュース一覧のカテゴリ絞り込みタグを返す */
function vinyl_get_news_category_filters() {
	$current_id = is_tax('news_category') ? (int) get_queried_object_id() : 0;
	$filters = [[
		'label'  => 'ALL',
		'url'    => get_post_type_archive_link('news'),
		'active' => $current_id === 0 && !vinyl_get_news_work_filter(),
	]];

	$terms = get_terms(['taxonomy' => 'news_category', 'hide_empty' => true, 'orderby' => 'term_order']);
	if (is_wp_error($terms)) {
		return $filters;
	}

	foreach ($terms as $term) {
		$filters[] = [
			'label'  => strtoupper($term->slug),
			'url'    => get_term_link($term),
			'active' => $current_id === (int) $term->term_id,
		];
	}

	return $filters;
}

/** ニュース一覧で絞り込み中の作品IDを返す */
function vinyl_get_news_work_filter() {
	return absint(get_query_var(VINYL_NEWS_WORK_QUERY_VAR));
}

/** ニュース一覧の作品絞り込みタグを返す */
function vinyl_get_news_work_filters() {
	$current = vinyl_get_news_work_filter();
	$works = get_posts([
		'post_type'      => ['comics', 'series'],
		'posts_per_page' => -1,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	]);

	return array_map(function ($work) use ($current) {
		return [
			'label'  => get_the_title($work),
			'url'    => add_query_arg(VINYL_NEWS_WORK_QUERY_VAR, $work->ID, get_post_type_archive_link('news')),
			'active' => $current === $work->ID,
		];
	}, $works);
}

/** パンくずリストの項目を返す */
function vinyl_get_breadcrumb_items() {
	$items = [['label' => 'top', 'url' => home_url('/')]];

	if (is_post_type_archive('news') || is_tax('news_category') || is_singular('news')) {
		$items[] = ['label' => 'news', 'url' => get_post_type_archive_link('news')];
	}
	if (is_tax('news_category')) {
		$items[] = ['label' => strtoupper(get_queried_object()->slug), 'url' => ''];
	}
	$work_id = vinyl_get_news_work_filter();
	if ($work_id && get_post($work_id) && (is_post_type_archive('news') || is_tax('news_category'))) {
		$items[] = ['label' => get_the_title($work_id), 'url' => ''];
	}
	if (is_singular()) {
		$items[] = ['label' => get_the_title(), 'url' => ''];
	}

	$last = count($items) - 1;
	$items[$last]['url'] = '';
	return $items;
}

/** ページネーションの項目（番号・省略・前後）を返す */
function vinyl_get_pagination($query = null) {
	$query = $query ?: $GLOBALS['wp_query'];
	$total = (int) $query->max_num_pages;
	if ($total <= 1) {
		return null;
	}

	$current = max(1, (int) get_query_var('paged'));
	$start = max(1, $current - 2);
	$end = min($total, $current + 2);
	$numbers = [];

	if ($start > 1) {
		$numbers[] = ['type' => 'link', 'num' => 1];
		if ($start > 2) {
			$numbers[] = ['type' => 'ellipsis'];
		}
	}
	for ($i = $start; $i <= $end; $i++) {
		$numbers[] = ['type' => $i === $current ? 'current' : 'link', 'num' => $i];
	}
	if ($end < $total) {
		if ($end < $total - 1) {
			$numbers[] = ['type' => 'ellipsis'];
		}
		$numbers[] = ['type' => 'link', 'num' => $total];
	}

	$numbers = array_map(function ($item) {
		if (isset($item['num'])) {
			$item['url'] = get_pagenum_link($item['num']);
		}
		return $item;
	}, $numbers);

	return [
		'prev'    => $current > 1 ? get_pagenum_link($current - 1) : '',
		'next'    => $current < $total ? get_pagenum_link($current + 1) : '',
		'numbers' => $numbers,
	];
}

add_filter('query_vars', function ($vars) {
	$vars[] = VINYL_NEWS_WORK_QUERY_VAR;
	return $vars;
});

/** ニュース一覧の件数と作品絞り込みをメインクエリに反映する */
add_action('pre_get_posts', function ($query) {
	if (is_admin() || !$query->is_main_query()) {
		return;
	}
	if (!$query->is_post_type_archive('news') && !$query->is_tax('news_category')) {
		return;
	}

	$query->set('posts_per_page', VINYL_NEWS_PER_PAGE);

	$work_id = absint($query->get(VINYL_NEWS_WORK_QUERY_VAR));
	if ($work_id) {
		$query->set('meta_query', [[
			'key'     => 'related_works',
			'value'   => sprintf(':"%d";', $work_id),
			'compare' => 'LIKE',
		]]);
	}
});
