<?php
$vinyl_news = get_posts([
	'post_type'      => 'news',
	'posts_per_page' => $args['limit'],
	'orderby'        => 'date',
	'order'          => 'DESC',
]);
if (!$vinyl_news) {
	return;
}
?>
<section>
	<?php get_template_part('template-parts/section-header', null, ['title' => 'NEWS', 'sub' => 'news']); ?>
	<div class="container-content">
		<ul class="mt-4 flex flex-col gap-2 md:mt-7 md:grid md:grid-cols-3 md:gap-5" role="list">
			<?php foreach ($vinyl_news as $vinyl_post) : ?>
				<li>
					<?php get_template_part('template-parts/card-news', null, vinyl_get_news_card($vinyl_post)); ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="mt-5 md:mt-12.5">
			<?php get_template_part('template-parts/section-btn', null, ['label' => 'ニュース一覧', 'url' => get_post_type_archive_link('news')]); ?>
		</div>
	</div>
</section>
