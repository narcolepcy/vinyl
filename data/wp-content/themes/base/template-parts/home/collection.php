<?php
$vinyl_collection_links = [
	['label' => '連載作品', 'url' => get_post_type_archive_link('series')],
	['label' => '単行本', 'url' => get_post_type_archive_link('comics')],
];
?>
<section class="relative -mt-18 h-75 overflow-hidden bg-collection md:mt-0" aria-label="作品カテゴリ">
	<ul class="flex h-full items-start justify-center gap-10 pt-26.5 md:container-content md:items-center md:justify-between md:gap-6 md:pt-0">
		<?php foreach ($vinyl_collection_links as $vinyl_collection_link) : ?>
			<li class="md:w-100">
				<a class="flex h-34.5 w-25.5 items-center justify-center bg-ink font-ja text-lg leading-[1.2] font-medium tracking-[0.03em] text-paper mix-blend-overlay transition-opacity [writing-mode:vertical-rl] hover:opacity-80 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-paper md:h-25 md:w-full md:leading-[1.4] md:[writing-mode:horizontal-tb]" href="<?php echo esc_url($vinyl_collection_link['url']); ?>"><?php echo esc_html($vinyl_collection_link['label']); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
