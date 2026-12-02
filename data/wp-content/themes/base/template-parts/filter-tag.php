<?php
$vinyl_args = wp_parse_args($args, ['label' => '', 'url' => '', 'active' => false, 'size' => 'category']);
$vinyl_is_work = $vinyl_args['size'] === 'work';
?>
<a class="<?php echo vinyl_cx(
	'relative inline-flex min-h-7 max-w-full items-center justify-center rounded-full border border-ink px-1.5 text-center md:px-2 transition-colors duration-300 after:absolute after:inset-x-0 after:-inset-y-2 hover:bg-ink hover:text-paper focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:ring-offset-surface focus-visible:outline-none motion-reduce:transition-none',
	[
		'bg-ink text-paper' => $vinyl_args['active'],
		'bg-paper' => !$vinyl_args['active'],
		'font-en text-sm md:text-xl' => !$vinyl_is_work,
		'font-ja text-sm md:min-h-5.5 md:text-base' => $vinyl_is_work,
	]
); ?>" href="<?php echo esc_url($vinyl_args['url']); ?>"<?php echo $vinyl_args['active'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html($vinyl_args['label']); ?></a>
