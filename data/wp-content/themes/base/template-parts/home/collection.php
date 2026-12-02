<?php
$vinyl_collection_links = [
	['label' => '連載作品', 'url' => get_post_type_archive_link('series')],
	['label' => '単行本', 'url' => get_post_type_archive_link('comics')],
];
?>
<section class="relative isolate -mt-18 h-75 overflow-hidden bg-surface [clip-path:circle(475px_at_50%_-182px)] md:mt-0 md:[clip-path:none]" aria-label="作品カテゴリ">
	<picture class="absolute inset-0 block" aria-hidden="true">
		<source srcset="<?php echo vinyl_img('home/collection_wave_static.webp'); ?>" media="(prefers-reduced-motion: reduce)">
		<img class="size-full object-cover" src="<?php echo vinyl_img('home/collection_wave.webp'); ?>" alt="" width="1280" height="300">
	</picture>
	<img class="pointer-events-none absolute -top-5.5 left-0 hidden h-[343px] w-[705px] max-w-none mix-blend-saturation md:block" src="<?php echo vinyl_img('home/vinyl.svg'); ?>" alt="" width="705" height="344" aria-hidden="true">
	<ul class="relative flex h-full items-start justify-center gap-10 pt-26.5 md:container-content md:items-center md:justify-between md:gap-6 md:pt-0">
		<?php foreach ($vinyl_collection_links as $vinyl_collection_link) : ?>
			<li class="md:w-100">
				<a class="flex h-34.5 w-25.5 items-center justify-center bg-ink font-ja text-lg leading-[1.2] font-medium tracking-[0.03em] text-paper mix-blend-overlay [writing-mode:vertical-rl] hover:mix-blend-normal focus-visible:mix-blend-normal focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-paper md:h-25 md:w-full md:leading-[1.4] md:[writing-mode:horizontal-tb]" href="<?php echo esc_url($vinyl_collection_link['url']); ?>"><?php echo esc_html($vinyl_collection_link['label']); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
