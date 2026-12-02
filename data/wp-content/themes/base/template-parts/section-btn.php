<?php
$vinyl_args = wp_parse_args($args, ['label' => '', 'url' => '']);
?>
<a class="mx-auto flex h-25 w-full max-w-150 items-center justify-center bg-ink font-ja text-lg font-medium text-paper mix-blend-hard-light transition-opacity duration-300 hover:opacity-80 focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:outline-none motion-reduce:transition-none" href="<?php echo esc_url($vinyl_args['url']); ?>">
	<?php echo esc_html($vinyl_args['label']); ?>
</a>
