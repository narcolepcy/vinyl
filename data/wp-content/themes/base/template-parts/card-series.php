<?php
$vinyl_card = $args;
$vinyl_title = wp_strip_all_tags($vinyl_card['title']);
?>
<article class="flex h-full flex-col">
	<div class="grid flex-1 grid-cols-[165px_1fr] gap-x-3.25 md:flex md:flex-col">
		<a class="group relative block h-30 overflow-hidden md:h-100" href="<?php echo esc_url($vinyl_card['url']); ?>">
			<img class="size-full object-cover object-[50%_20%] md:object-center" src="<?php echo esc_url($vinyl_card['image']); ?>" alt="<?php echo esc_attr($vinyl_title); ?>" width="200" height="400" loading="lazy">
			<span class="absolute inset-0 bg-series-shade mix-blend-multiply transition-opacity duration-300 group-hover:opacity-0 motion-reduce:transition-none" aria-hidden="true"></span>
			<span class="absolute inset-x-0 top-[58%] bottom-0 bg-linear-to-b from-paper/0 to-paper opacity-0 transition-opacity duration-300 group-hover:opacity-100 motion-reduce:transition-none" aria-hidden="true"></span>
			<?php if ($vinyl_card['is_new']) : ?>
				<span class="absolute top-1.5 left-2.75 font-en text-base font-bold text-paper transition-colors duration-300 group-hover:text-ink motion-reduce:transition-none md:top-2.75 md:left-3.25 md:text-xl">NEW</span>
			<?php endif; ?>
			<span class="absolute right-0 bottom-0 hidden h-[83px] w-[94px] md:block" aria-hidden="true">
				<img class="absolute top-[12px] left-[11px] transition-opacity duration-300 group-hover:opacity-0 motion-reduce:transition-none" src="<?php echo vinyl_img('common/border.svg'); ?>" alt="" width="74" height="59">
				<img class="absolute top-[12px] left-[11px] opacity-0 transition-opacity duration-300 group-hover:opacity-100 motion-reduce:transition-none" src="<?php echo vinyl_img('common/border_hover.svg'); ?>" alt="" width="74" height="59">
				<img class="absolute top-[34px] left-[39px] transition-opacity duration-300 group-hover:opacity-0 motion-reduce:transition-none" src="<?php echo vinyl_img('common/arrow.svg'); ?>" alt="" width="16" height="16">
				<img class="absolute top-[34px] left-[39px] opacity-0 transition-opacity duration-300 group-hover:opacity-100 motion-reduce:transition-none" src="<?php echo vinyl_img('common/arrow_hover.svg'); ?>" alt="" width="16" height="16">
			</span>
		</a>
		<div class="flex min-w-0 flex-col md:mt-2.5">
			<p class="border-b border-ink">
				<span class="-mb-px inline-block border-b-3 border-ink font-en text-sm md:text-base"><?php echo esc_html($vinyl_card['date']); ?></span>
			</p>
			<h3 class="min-h-14 border-b border-ink pt-1.5 pb-2.5 font-ja text-sm font-bold md:min-h-19.75 md:pt-4 md:pb-1.75 md:text-xl"><?php echo wp_kses($vinyl_card['title'], vinyl_allowed_ruby_tags()); ?></h3>
			<p class="pt-1.5 font-ja text-top-caption font-medium md:pt-4 md:text-base"><?php echo esc_html($vinyl_card['episode']); ?></p>
		</div>
	</div>
	<a class="group relative mt-2.5 flex h-10 items-center justify-center gap-1.25 overflow-hidden bg-ink font-ja text-base font-medium text-paper focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:outline-none md:mt-4 md:h-15" href="<?php echo esc_url($vinyl_card['preview_url']); ?>" target="_blank" rel="noopener">
		<span class="absolute inset-0 bg-series-btn-hover opacity-0 transition-opacity duration-300 group-hover:opacity-100 motion-reduce:transition-none" aria-hidden="true"></span>
		<span class="relative">無料試し読み<span class="sr-only">（<?php echo esc_html($vinyl_title); ?>・新しいタブで開く）</span></span>
		<img class="relative size-4" src="<?php echo vinyl_img('common/arrow.svg'); ?>" alt="" width="16" height="16">
	</a>
</article>
