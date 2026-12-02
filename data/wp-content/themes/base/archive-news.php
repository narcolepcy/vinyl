<?php get_header(); ?>
<?php
$vinyl_works = vinyl_get_news_work_filters();
$vinyl_work_open = vinyl_get_news_work_filter() > 0;
?>

<main class="pt-4 pb-20 md:pt-7.5 md:pb-25">
	<div class="container-site">
		<?php get_template_part('template-parts/breadcrumb'); ?>
	</div>

	<div class="mt-3 md:mt-1.25">
		<?php get_template_part('template-parts/section-header', null, ['title' => 'NEWS', 'sub' => 'news', 'tag' => 'h1']); ?>
	</div>

	<div class="container-content">
		<div class="mt-9 md:mt-8.75 md:pl-1.25">
			<div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-10">
				<p class="font-ja text-base md:text-xl" id="newsCategoryLabel">カテゴリ</p>
				<ul class="flex flex-wrap items-center gap-x-1.5 gap-y-4 md:gap-x-5" aria-labelledby="newsCategoryLabel">
					<?php foreach (vinyl_get_news_category_filters() as $vinyl_filter) : ?>
						<li class="flex"><?php get_template_part('template-parts/filter-tag', null, $vinyl_filter + ['size' => 'category']); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<?php if ($vinyl_works) : ?>
				<div class="mt-6 md:mt-6.25">
					<button class="group relative inline-flex items-center gap-2.5 font-ja text-base after:absolute after:inset-x-0 after:-inset-y-2 focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:outline-none md:gap-3 md:text-xl" type="button" aria-expanded="<?php echo $vinyl_work_open ? 'true' : 'false'; ?>" aria-controls="newsWorkFilters" data-accordion-trigger>
						<svg class="h-5.5 w-10 shrink-0 transition-transform duration-300 group-aria-expanded:rotate-180 motion-reduce:transition-none md:h-7 md:w-12.5" viewBox="0 0 50 28" fill="none" aria-hidden="true" focusable="false">
							<ellipse cx="25" cy="14" rx="24.5" ry="13.5" class="fill-paper stroke-ink"/>
							<path class="fill-ink" d="M25 21L33.6603 10.5H16.3397L25 21Z"/>
						</svg>
						作品で探す
					</button>
					<ul class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-4 md:mt-2.5 md:gap-y-3" id="newsWorkFilters"<?php echo $vinyl_work_open ? '' : ' hidden'; ?>>
						<?php foreach ($vinyl_works as $vinyl_filter) : ?>
							<li class="flex max-w-full"><?php get_template_part('template-parts/filter-tag', null, $vinyl_filter + ['size' => 'work']); ?></li>
						<?php endforeach; ?>
					</ul>
					<noscript><style>#newsWorkFilters[hidden]{display:flex}</style></noscript>
				</div>
			<?php endif; ?>
		</div>

		<?php if (have_posts()) : ?>
			<ul class="mt-10 grid gap-y-6 md:mt-12.5 md:grid-cols-3 md:gap-x-5 md:gap-y-11.5">
				<?php while (have_posts()) : the_post(); ?>
					<li><?php get_template_part('template-parts/card-news', null, vinyl_get_news_card(get_post())); ?></li>
				<?php endwhile; ?>
			</ul>
		<?php else : ?>
			<p class="mt-10 py-10 text-center font-ja text-base md:mt-12.5 md:py-20 md:text-lg">該当するニュースはありません。</p>
		<?php endif; ?>

		<?php if (vinyl_get_pagination()) : ?>
			<div class="mt-15 md:mt-27.5">
				<?php get_template_part('template-parts/pagination'); ?>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
