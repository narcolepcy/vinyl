<?php get_header(); ?>

<main class="p-home">
	<?php get_template_part('template-parts/home/fv'); ?>
	<?php get_template_part('template-parts/home/collection'); ?>
	<div class="bg-texture-light pt-5.5 pb-12.5 md:pt-19.5 md:pb-25">
		<?php get_template_part('template-parts/home/news', null, ['limit' => 3]); ?>
		<?php get_template_part('template-parts/home/series', null, ['limit' => 4]); ?>
		<?php get_template_part('template-parts/home/comics', null, ['limit' => 6]); ?>
	</div>
</main>

<?php get_footer(); ?>
