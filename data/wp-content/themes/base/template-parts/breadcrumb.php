<?php
$vinyl_items = vinyl_get_breadcrumb_items();
$vinyl_last = count($vinyl_items) - 1;
?>
<nav aria-label="パンくずリスト">
	<ol class="flex flex-wrap items-center justify-end gap-x-2.5 font-en text-xs md:gap-x-3.75 md:text-sm">
		<?php foreach ($vinyl_items as $vinyl_index => $vinyl_item) : ?>
			<li class="flex items-center gap-x-2.5 md:gap-x-3.75">
				<?php if ($vinyl_item['url']) : ?>
					<a class="-my-3 inline-block py-3 underline decoration-transparent transition-colors hover:decoration-current motion-reduce:transition-none" href="<?php echo esc_url($vinyl_item['url']); ?>"><?php echo esc_html($vinyl_item['label']); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html($vinyl_item['label']); ?></span>
				<?php endif; ?>
				<?php if ($vinyl_index < $vinyl_last) : ?>
					<img class="h-2.5 w-auto md:h-3.5" src="<?php echo vinyl_img('common/bread_arrow.svg'); ?>" alt="" width="21" height="17">
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
