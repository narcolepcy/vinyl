<?php
$vinyl_pagination = vinyl_get_pagination();
if (!$vinyl_pagination) {
	return;
}
$vinyl_arrow = vinyl_img('common/bread_arrow.svg');
$vinyl_cell = 'inline-flex h-11 w-7 items-center justify-center md:w-11';
$vinyl_link_focus = 'focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none';
?>
<nav aria-label="ページ送り">
	<ul class="flex items-center justify-center font-en text-lg font-medium">
		<li>
			<?php if ($vinyl_pagination['prev']) : ?>
				<a class="<?php echo vinyl_cx($vinyl_cell, $vinyl_link_focus, 'transition-opacity duration-300 hover:opacity-60 motion-reduce:transition-none'); ?>" href="<?php echo esc_url($vinyl_pagination['prev']); ?>" aria-label="前のページ"><img class="h-3.5 w-auto rotate-180" src="<?php echo $vinyl_arrow; ?>" alt="" width="21" height="17"></a>
			<?php else : ?>
				<span class="<?php echo vinyl_cx($vinyl_cell, 'opacity-30'); ?>" aria-hidden="true"><img class="h-3.5 w-auto rotate-180" src="<?php echo $vinyl_arrow; ?>" alt="" width="21" height="17"></span>
			<?php endif; ?>
		</li>
		<?php foreach ($vinyl_pagination['numbers'] as $vinyl_item) : ?>
			<li class="md:mx-0.75">
				<?php if ($vinyl_item['type'] === 'ellipsis') : ?>
					<span class="<?php echo vinyl_cx($vinyl_cell, 'text-news-muted'); ?>" aria-hidden="true">…</span>
				<?php elseif ($vinyl_item['type'] === 'current') : ?>
					<span class="<?php echo vinyl_cx($vinyl_cell); ?>" aria-current="page"><?php echo esc_html($vinyl_item['num']); ?></span>
				<?php else : ?>
					<a class="<?php echo vinyl_cx($vinyl_cell, $vinyl_link_focus, 'text-news-muted transition-colors duration-300 hover:text-ink motion-reduce:transition-none'); ?>" href="<?php echo esc_url($vinyl_item['url']); ?>"><?php echo esc_html($vinyl_item['num']); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
		<li>
			<?php if ($vinyl_pagination['next']) : ?>
				<a class="<?php echo vinyl_cx($vinyl_cell, $vinyl_link_focus, 'transition-opacity duration-300 hover:opacity-60 motion-reduce:transition-none'); ?>" href="<?php echo esc_url($vinyl_pagination['next']); ?>" aria-label="次のページ"><img class="h-3.5 w-auto" src="<?php echo $vinyl_arrow; ?>" alt="" width="21" height="17"></a>
			<?php else : ?>
				<span class="<?php echo vinyl_cx($vinyl_cell, 'opacity-30'); ?>" aria-hidden="true"><img class="h-3.5 w-auto" src="<?php echo $vinyl_arrow; ?>" alt="" width="21" height="17"></span>
			<?php endif; ?>
		</li>
	</ul>
</nav>
