<?php
$vinyl_nav_items = vinyl_get_nav_items();
$vinyl_footer_logo = vinyl_logo_img('footer', 'full', ['class' => 'h-15 w-auto']);
?>
<footer class="bg-footer text-footer-logo">
	<div class="md:mx-auto md:max-w-[calc(var(--container-site)+5rem)] md:px-10">
		<div class="flex flex-col items-center pt-10.5 pb-9.25 md:pt-31.5 md:pb-0">
			<img class="h-auto w-78 md:w-176" src="<?php echo vinyl_img('common/logo_vinyl_large.svg'); ?>" alt="VINYL" width="705" height="343" loading="lazy">
			<p class="mt-5.75 text-center font-en text-layout-copyright font-medium tracking-normal md:mt-8.75">Copyright © 2021 Kobunsha Co,Ltd. All Rights Reserved.</p>
		</div>

		<div class="grid grid-cols-[1fr_auto] border-footer-logo md:mt-43.5">
			<nav class="border-y border-inherit pt-7.5 pb-13.5 pl-8.25 md:col-start-1 md:row-start-2 md:border-b-0 md:pt-6.75 md:pb-9 md:pl-0" aria-label="フッターナビゲーション">
				<ul class="flex flex-col gap-0.5 md:flex-row md:gap-7.5">
					<?php foreach ($vinyl_nav_items as $item) : ?>
						<li>
							<a class="inline-block py-1 font-en text-layout-nav tracking-normal line-through decoration-transparent transition-colors hover:decoration-current focus-visible:outline-current motion-reduce:transition-none md:-my-2.5 md:py-2.5" href="<?php echo esc_url($item['url']); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html($item['key']); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="flex flex-col items-center gap-7.5 border-y border-inherit pt-7.5 pr-12.75 pb-13.5 md:col-start-2 md:row-start-1 md:flex-row md:gap-10 md:self-end md:border-0 md:pt-0 md:pr-0 md:pb-6.25">
				<a class="block transition-opacity hover:opacity-70 focus-visible:outline-current motion-reduce:transition-none" href="<?php echo esc_url(home_url('/')); ?>">
					<?php if ($vinyl_footer_logo) : ?>
						<?php echo $vinyl_footer_logo; ?>
					<?php else : ?>
						<img class="h-15 w-auto" src="<?php echo vinyl_img('common/logo_vinyl_partner.png'); ?>" alt="Vinyl" width="124" height="59" loading="lazy">
					<?php endif; ?>
				</a>
				<a class="block transition-opacity hover:opacity-70 focus-visible:outline-current motion-reduce:transition-none" href="<?php echo esc_url(VINYL_KOBUNSHA_URL); ?>" target="_blank" rel="noopener">
					<img class="h-7.5 w-auto md:h-10" src="<?php echo vinyl_img('common/logo_kobunsha.svg'); ?>" alt="光文社（外部サイト）" width="198" height="40" loading="lazy">
				</a>
				<a class="flex size-11 items-center justify-center transition-opacity hover:opacity-70 focus-visible:outline-current motion-reduce:transition-none md:size-11" href="<?php echo esc_url(VINYL_SNS_X_URL); ?>" target="_blank" rel="noopener">
					<img class="size-8 md:size-10" src="<?php echo vinyl_img('common/icon_x.svg'); ?>" alt="X（外部サイト）" width="40" height="40" loading="lazy">
				</a>
			</div>

			<div class="col-span-2 flex items-start justify-center gap-3.5 border-b border-inherit py-7.5 md:col-span-1 md:col-start-1 md:row-start-1 md:justify-start md:self-end md:border-0 md:pt-0 md:pb-8.25">
				<img class="h-auto w-25 shrink-0" src="<?php echo vinyl_img('common/abj_mark.png'); ?>" alt="ABJマーク 10371038" width="248" height="204" loading="lazy">
				<p class="w-32 font-ja text-layout-abj tracking-layout-wide">ABJマークは、この電子書店・電子書籍配信サービスが、著作権者からコンテンツ使用許諾を得た正規版配信サービスであることを示す登録商標（登録番号 第6091713号）です。</p>
			</div>

			<p class="col-span-2 mx-auto max-w-71 pt-4 pb-3.5 text-center font-ja text-base/6 tracking-layout-wide md:col-span-1 md:col-start-2 md:row-start-2 md:mx-0 md:max-w-none md:border-t md:border-inherit md:pt-6.75 md:pb-9 md:text-right">イラスト等のすべてのコンテンツの無断複写・転載を禁じます。</p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
