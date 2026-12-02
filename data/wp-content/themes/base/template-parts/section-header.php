<?php
$vinyl_args = wp_parse_args($args, ['title' => '', 'sub' => '', 'tag' => 'h2']);
$vinyl_tag = in_array($vinyl_args['tag'], ['h1', 'h2'], true) ? $vinyl_args['tag'] : 'h2';
?>
<div class="container-site">
	<div class="relative border-b-3 border-ink">
		<span class="absolute bottom-1 left-0 font-en text-2xs font-medium md:bottom-2 md:text-label">vinyl</span>
		<span class="absolute right-0 bottom-1 text-right font-en text-2xs font-medium md:bottom-2 md:text-label"><?php echo esc_html($vinyl_args['sub']); ?></span>
		<div class="container-content">
			<<?php echo $vinyl_tag; ?> class="-mb-5 ml-2 font-en text-display-sp font-medium md:-mb-7 md:ml-0 md:text-display md:max-[68.75rem]:ml-10"><?php echo esc_html($vinyl_args['title']); ?></<?php echo $vinyl_tag; ?>>
		</div>
	</div>
</div>
