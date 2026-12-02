<?php
define('VINYL_ASSETS_DIR', get_template_directory() . '/assets/');
define('VINYL_ASSETS_URI', get_template_directory_uri() . '/assets/');
define('IMG_PATH', VINYL_ASSETS_URI . 'images/');

get_template_part( 'functions/init' );//全体的な設定
get_template_part( 'functions/vite' );
get_template_part( 'functions/custom_post' );//カスタム投稿まとめ
get_template_part( 'functions/admin' );//管理画面カスタマイズ
get_template_part( 'functions/post_utility');//記事作成時やテンプレート作成時に便利な機能
get_template_part( 'functions/template_data');
//get_template_part( 'functions/walker');//walkerのextendがあればここで。
//get_template_part( 'functions/comments' );//コメント設定
get_template_part( 'functions/plugin_extend');//プラグイン機能拡張
