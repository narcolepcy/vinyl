<?php
$vinyl_cards = vinyl_get_latest_comics_cards($args['limit']);
if (!$vinyl_cards) {
	return;
}
?>
<section class="mt-12.5 md:mt-25">
	<?php get_template_part('template-parts/section-header', null, ['title' => 'COMICS', 'sub' => 'new collection']); ?>
	<div class="container-content">
		<ul class="mt-5.75 grid grid-cols-2 gap-x-2.5 gap-y-6 md:mx-auto md:mt-18.75 md:max-w-207.5 md:grid-cols-3 md:gap-x-17.5 md:gap-y-8.25" role="list">
			<?php foreach ($vinyl_cards as $vinyl_card) : ?>
				<li>
					<?php get_template_part('template-parts/card-comics', null, $vinyl_card); ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="mt-12.5">
			<?php get_template_part('template-parts/section-btn', null, ['label' => '単行本一覧', 'url' => get_post_type_archive_link('comics')]); ?>
		</div>
	</div>
</section>
