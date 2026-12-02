<?php
$vinyl_slides = vinyl_get_fv_slides();
if (!$vinyl_slides) {
	return;
}
$vinyl_slide_count = count($vinyl_slides);
?>
<section class="relative z-10 h-190 overflow-hidden bg-fv-dark [clip-path:circle(475px_at_50%_284px)] md:h-182.5 md:[clip-path:none]" aria-label="メインビジュアル" data-fv>
	<div class="absolute top-84 left-[calc(50%+1.5px)] h-100.75 w-78.5 -translate-1/2 -rotate-20 bg-paper md:top-85.25 md:left-[calc(50%-4.5px)] md:h-128.25 md:w-100 md:rotate-[17.71deg]" aria-hidden="true"></div>

	<div class="absolute top-86.5 left-[calc(50%+4.5px)] h-99.25 w-77.5 -translate-1/2 -rotate-10 md:top-87 md:left-[calc(50%-1px)] md:h-128.25 md:w-100 md:rotate-10">
		<div class="swiper size-full" data-fv-slider>
			<div class="swiper-wrapper">
				<?php foreach ($vinyl_slides as $vinyl_slide) : ?>
					<div class="swiper-slide bg-[#d4d4d4]" data-title="<?php echo esc_attr($vinyl_slide['title']); ?>">
						<img class="size-full object-cover" src="<?php echo esc_url($vinyl_slide['image']); ?>" alt="<?php echo esc_attr($vinyl_slide['title']); ?>" width="<?php echo esc_attr($vinyl_slide['width'] ?? 800); ?>" height="<?php echo esc_attr($vinyl_slide['height'] ?? 1026); ?>">
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<picture class="pointer-events-none absolute top-19.5 left-[calc(50%+48.5px)] block size-32 md:top-19 md:left-[calc(50%+99px)] md:size-37.5" aria-hidden="true">
		<source srcset="<?php echo vinyl_img('home/star_static.png'); ?>" media="(prefers-reduced-motion: reduce)">
		<img class="size-full" src="<?php echo vinyl_img('home/star.gif'); ?>" alt="" width="150" height="150">
	</picture>

	<h1 class="absolute top-125 left-1/2 h-19 w-85 -translate-x-1/2 overflow-hidden md:top-125.75 md:h-36.5 md:w-162.5">
		<picture class="relative -left-[2.15%] block w-full">
			<source srcset="<?php echo vinyl_img('home/logo_fv_static.png'); ?>" media="(prefers-reduced-motion: reduce)">
			<img class="block h-auto w-full" src="<?php echo vinyl_img('home/logo_fv.webp'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="648" height="146">
		</picture>
	</h1>

	<p class="absolute right-6 left-6 top-150.5 text-center font-ja text-sm leading-3.5 font-medium text-paper mix-blend-difference md:right-auto md:top-87.5 md:left-[max(2.5rem,calc(50%-538px))] md:text-left md:text-base md:leading-4.5" aria-live="polite" data-fv-title><?php echo esc_html($vinyl_slides[0]['title']); ?></p>

	<p class="absolute right-0 left-0 top-158.5 text-center font-en text-[10px] leading-5 font-medium text-paper mix-blend-difference md:right-auto md:top-51.75 md:left-[calc(50%+544px)] md:text-xs md:leading-5 md:[writing-mode:vertical-rl]">Copyright © 2021 Kobunsha Co,Ltd. All Rights Reserved.</p>

	<div class="absolute top-174.5 left-[calc(50%-100.5px)] h-1.5 w-50 bg-paper font-en text-[15px] leading-[1.7] md:top-62 md:left-[calc(50%+266px)] md:h-50 md:w-1.5" style="--fv-count: <?php echo esc_attr((string) $vinyl_slide_count); ?>; --fv-index: 0;" aria-hidden="true" data-fv-progress>
		<span class="absolute -top-6.75 left-3.25 text-fv-muted mix-blend-exclusion md:hidden">01</span>
		<div class="absolute top-0 left-0 h-full w-[calc(100%/var(--fv-count))] translate-x-[calc(var(--fv-index)*100%)] bg-fv-accent motion-safe:transition-transform motion-safe:duration-500 md:h-[calc(100%/var(--fv-count))] md:w-full md:translate-x-0 md:translate-y-[calc(var(--fv-index)*100%)]">
			<span class="absolute -top-6.75 left-3 text-fv-accent md:top-1.75 md:left-5" data-fv-current>01</span>
		</div>
		<span class="absolute -top-6.75 left-42.75 text-fv-muted mix-blend-exclusion md:top-41.75 md:left-5"><?php echo esc_html(sprintf('%02d', $vinyl_slide_count)); ?></span>
	</div>
</section>
