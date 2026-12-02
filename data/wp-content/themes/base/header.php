<!DOCTYPE html>
<html <?php language_attributes(); ?> class="data-sp-nav-open:overflow-hidden">
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<?php $vinyl_is_front = is_front_page(); ?>
<body id="top" <?php body_class($vinyl_is_front ? '' : 'bg-texture-light'); ?>>
<?php wp_body_open(); ?>
<?php
$vinyl_nav_items = vinyl_get_nav_items();
$vinyl_site_name = get_bloginfo('name');
$vinyl_header_logo = vinyl_logo_img('header', 'full', ['class' => 'h-8.5 w-auto']);
?>
<header class="<?php echo vinyl_cx('inset-x-0 top-0 z-40', ['absolute text-white mix-blend-difference' => $vinyl_is_front, 'relative text-ink [&_img]:invert' => !$vinyl_is_front]); ?>">
	<div class="flex items-start justify-between pt-5 pr-7.5 pb-2 pl-6 md:items-center md:pr-9.5 md:pb-3 md:pl-6.25">
		<a class="block focus-visible:outline-current" href="<?php echo esc_url(home_url('/')); ?>">
			<img class="h-auto w-37.5 md:hidden" src="<?php echo vinyl_img('common/logo_header_sp.svg'); ?>" alt="<?php echo esc_attr($vinyl_site_name); ?>" width="150" height="67">
			<span class="hidden md:block">
				<?php if ($vinyl_header_logo) : ?>
					<?php echo $vinyl_header_logo; ?>
				<?php else : ?>
					<img class="h-8.5 w-auto" src="<?php echo vinyl_img('common/logo_header.svg'); ?>" alt="<?php echo esc_attr($vinyl_site_name); ?>" width="152" height="34">
				<?php endif; ?>
			</span>
		</a>
		<nav class="hidden md:block" aria-label="グローバルナビゲーション">
			<ul class="flex items-center gap-7.5">
				<?php foreach ($vinyl_nav_items as $item) : ?>
					<li>
						<a class="<?php echo vinyl_cx('block py-2.5 font-en text-layout-nav tracking-normal line-through transition-colors focus-visible:outline-current motion-reduce:transition-none', ['decoration-current' => $item['current'], 'decoration-transparent hover:decoration-current' => !$item['current']]); ?>" href="<?php echo esc_url($item['url']); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html($item['key']); ?></a>
					</li>
				<?php endforeach; ?>
				<li>
					<a class="-mx-3 flex size-11 items-center justify-center transition-opacity hover:opacity-70 focus-visible:outline-current motion-reduce:transition-none" href="<?php echo esc_url(VINYL_SNS_X_URL); ?>" target="_blank" rel="noopener">
						<img class="size-5" src="<?php echo vinyl_img('common/icon_x.svg'); ?>" alt="X（外部サイト）" width="20" height="20">
					</a>
				</li>
			</ul>
		</nav>
		<button class="-mt-1 flex h-11 w-15 items-center focus-visible:outline-current md:hidden" type="button" aria-label="メニューを開く" aria-expanded="false" aria-controls="sp-nav" data-sp-nav-toggle>
			<span class="flex w-full flex-col gap-1.5" aria-hidden="true">
				<span class="h-0.5 bg-current"></span>
				<span class="h-0.5 bg-current"></span>
				<span class="h-0.5 bg-current"></span>
			</span>
		</button>
	</div>
</header>

<div class="invisible fixed inset-0 z-50 overflow-y-auto overscroll-contain bg-ink text-white opacity-0 data-open:visible data-open:bg-layout-spnav data-open:opacity-100 motion-safe:transition-[opacity,visibility] motion-safe:data-open:transition-opacity md:hidden" id="sp-nav" role="dialog" aria-modal="true" aria-label="メニュー" data-sp-nav>
	<div class="flex items-start justify-between pt-5 pr-7.5 pl-6">
		<a class="block focus-visible:outline-white" href="<?php echo esc_url(home_url('/')); ?>" data-sp-nav-link>
			<img class="h-auto w-37.5" src="<?php echo vinyl_img('common/logo_header_sp.svg'); ?>" alt="<?php echo esc_attr($vinyl_site_name); ?>" width="150" height="67">
		</a>
		<button class="relative -mt-1 h-11 w-15 focus-visible:outline-white" type="button" aria-label="メニューを閉じる" aria-controls="sp-nav" data-sp-nav-close>
			<span class="absolute top-1/2 left-0 h-0.5 w-full rotate-15 bg-current" aria-hidden="true"></span>
			<span class="absolute top-1/2 left-0 h-0.5 w-full -rotate-15 bg-current" aria-hidden="true"></span>
		</button>
	</div>
	<nav class="px-7 pt-11 pb-15" aria-label="メニュー">
		<ul class="flex flex-col gap-7.5">
			<?php foreach ($vinyl_nav_items as $item) : ?>
				<li>
					<a class="inline-block focus-visible:outline-white" href="<?php echo esc_url($item['url']); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?> data-sp-nav-link>
						<span class="block font-en text-layout-menu font-bold tracking-normal" lang="en"><?php echo esc_html($item['key']); ?></span>
						<span class="mt-1.5 block font-ja text-base font-bold tracking-normal"><?php echo esc_html($item['ja']); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
</div>
