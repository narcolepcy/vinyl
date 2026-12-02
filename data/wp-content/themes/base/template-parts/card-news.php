<?php
$vinyl_card = $args;
?>
<a class="group flex items-start gap-3.25 md:flex-col md:gap-6.25" href="<?php echo esc_url($vinyl_card['url']); ?>">
	<div class="size-20 shrink-0 md:aspect-square md:size-auto md:w-full">
		<img class="size-full object-cover transition-transform group-hover:scale-105 motion-reduce:transition-none" src="<?php echo esc_url($vinyl_card['image']); ?>" alt="" width="285" height="285" loading="lazy">
	</div>
	<div class="flex min-w-0 flex-col gap-1.5 md:gap-3.5">
		<div class="flex items-center gap-1 md:gap-2.5">
			<time class="font-en text-sm md:text-base" datetime="<?php echo esc_attr($vinyl_card['datetime']); ?>"><?php echo esc_html($vinyl_card['date']); ?></time>
			<span class="rounded-tag-sp border border-ink bg-paper px-1.5 font-en text-xs md:rounded-tag md:px-2 md:text-sm"><?php echo esc_html($vinyl_card['category']); ?></span>
		</div>
		<p class="font-ja text-sm font-bold underline decoration-transparent transition-colors group-hover:decoration-current motion-reduce:transition-none md:text-xl"><?php echo esc_html($vinyl_card['title']); ?></p>
	</div>
</a>
