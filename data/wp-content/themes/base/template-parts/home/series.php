<?php
$vinyl_episodes = vinyl_get_latest_episodes($args['limit']);
if (!$vinyl_episodes) {
	return;
}
?>
<section class="mt-7.25 md:mt-15">
	<?php get_template_part('template-parts/section-header', null, ['title' => 'SERIES', 'sub' => 'new upload']); ?>
	<div class="container-content">
		<ul class="mt-4.5 grid gap-5 md:mt-7 md:grid-cols-4 md:gap-8.25" role="list">
			<?php foreach ($vinyl_episodes as $vinyl_episode) : ?>
				<li>
					<?php get_template_part('template-parts/card-series', null, vinyl_get_episode_card($vinyl_episode)); ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="mt-4.5 md:mt-30">
			<?php get_template_part('template-parts/section-btn', null, ['label' => '連載作品一覧', 'url' => get_post_type_archive_link('series')]); ?>
		</div>
	</div>
</section>
