<?php
$vinyl_card = $args;
?>
<a class="group block" href="<?php echo esc_url($vinyl_card['url']); ?>">
	<div class="relative">
		<div class="aspect-230/327 overflow-hidden border border-ink">
			<img class="size-full object-cover transition-transform group-hover:scale-105 motion-reduce:transition-none" src="<?php echo esc_url($vinyl_card['image']); ?>" alt="" width="230" height="327" loading="lazy">
		</div>
		<?php if ($vinyl_card['is_new']) : ?>
			<span class="absolute -top-3.75 -left-px flex size-10 items-center justify-center rounded-full bg-ink font-en text-top-caption font-medium text-paper md:-top-12.5 md:-left-6 md:size-25.25 lg:-left-12.75 md:text-2xl">NEW</span>
		<?php endif; ?>
	</div>
	<h3 class="mt-1.5 font-ja text-xl font-bold underline decoration-transparent transition-colors group-hover:decoration-current motion-reduce:transition-none md:mt-2"><?php echo wp_kses($vinyl_card['title'], vinyl_allowed_ruby_tags()); ?></h3>
	<p class="mt-1 font-ja text-base font-bold"><?php echo wp_kses($vinyl_card['author'], vinyl_allowed_ruby_tags()); ?></p>
</a>
