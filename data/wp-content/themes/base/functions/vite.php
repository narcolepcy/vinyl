<?php

define('VINYL_DIST_DIR', VINYL_ASSETS_DIR . 'dist/');
define('VINYL_DIST_URI', VINYL_ASSETS_URI . 'dist/');
define('VINYL_VITE_HOT_FILE', VINYL_DIST_DIR . 'hot');
define('VINYL_VITE_MANIFEST', VINYL_DIST_DIR . '.vite/manifest.json');

/** Vite の dev サーバーが動いていればそのURLを返す */
function vinyl_vite_dev_origin() {
	if (!file_exists(VINYL_VITE_HOT_FILE)) {
		return '';
	}
	return untrailingslashit(trim((string) file_get_contents(VINYL_VITE_HOT_FILE)));
}

/** ビルド済みの manifest.json を読み込む */
function vinyl_vite_manifest() {
	static $manifest = null;
	if ($manifest !== null) {
		return $manifest;
	}

	$manifest = [];
	if (file_exists(VINYL_VITE_MANIFEST)) {
		$decoded = json_decode((string) file_get_contents(VINYL_VITE_MANIFEST), true);
		$manifest = is_array($decoded) ? $decoded : [];
	}
	return $manifest;
}

/** エントリーと、その import 先の CSS を集める */
function vinyl_vite_collect_css($manifest, $key, $seen = []) {
	if (!isset($manifest[$key]) || in_array($key, $seen, true)) {
		return [];
	}

	$seen[] = $key;
	$chunk = $manifest[$key];
	$css = $chunk['css'] ?? [];
	foreach ($chunk['imports'] ?? [] as $import) {
		$css = array_merge($css, vinyl_vite_collect_css($manifest, $import, $seen));
	}
	return array_unique($css);
}

/** Vite のエントリーを読み込む（dev サーバー起動中はそちらから、それ以外はビルド結果から） */
function vinyl_vite_enqueue($entry) {
	$origin = vinyl_vite_dev_origin();
	if ($origin) {
		wp_enqueue_script_module('vite-client', $origin . '/@vite/client', [], null);
		wp_enqueue_script_module('vinyl-' . sanitize_key($entry), $origin . '/' . $entry, [], null);
		return;
	}

	$manifest = vinyl_vite_manifest();
	if (!isset($manifest[$entry])) {
		return;
	}

	foreach (vinyl_vite_collect_css($manifest, $entry) as $index => $css) {
		wp_enqueue_style('vinyl-' . sanitize_key($entry) . '-' . $index, VINYL_DIST_URI . $css, [], null);
	}
	wp_enqueue_script_module('vinyl-' . sanitize_key($entry), VINYL_DIST_URI . $manifest[$entry]['file'], [], null);
}
