<div id="kboard-first-real-estate-admin-latest">
	<ul class="kboard-list owl-carousel owl-theme">
		<?php while($content = $list->hasNext()):?>
		<li class="kboard-list-item<?php if($content->uid == kboard_uid()):?> kboard-list-selected<?php endif?>">
			<a href="<?php echo $url->set('uid', $content->uid)->set('mod', 'document')->toStringWithPath($board_url)?>" title="<?php echo esc_attr($content->title)?>">
				<div class="kboard-list-thumbnail-wrap">
					<div class="kboard-list-thumbnail">
						<?php if($content->getThumbnail(500, 280)):?>
						<div class="kboard-list-thumbnail-child" style="background-image:url(<?php echo $content->getThumbnail(500, 281)?>)"></div>
						<?php endif?>
					</div>
					<?php if($content->like > 0):?>
					<div class="kboard-list-heart"><i class="fas fa-heart"></i> <?php echo number_format($content->like)?></div>
					 <?php endif?>
				</div>
			</a>
			<div class="kboard-first-real-estate-admin-info">
				<a href="<?php echo $url->set('uid', $content->uid)->set('mod', 'document')->toStringWithPath($board_url)?>" title="<?php echo esc_attr($content->title)?>">
					<?php if($content->option->room_type):?>
					<div class="kboard-real-estate-contents kboard-first-real-estate-admin-room-type kboard-first-real-estate-admin-cut-strings"><?php echo esc_html($content->option->room_type)?></div>
					<?php endif?>
					
					<?php if($content->option->contract || $content->option->price):?>
					<div class="kboard-first-real-estate-admin-price-contents kboard-first-real-estate-admin-cut-strings"><?php echo esc_html($content->option->contract)?> <?php echo esc_html(kboard_first_real_estate_admin_number_to_won($content->option->contract, $content))?></div>
					<?php endif?>
					
					<?php if($content->option->floor_number || $content->option->dedicated_area || $content->option->administration_cost):?>
					<div class="kboard-real-estate-contents kboard-first-real-estate-admin-room-contents kboard-first-real-estate-admin-cut-strings">
						<?php if($content->option->floor_number):?>
						<span class="contents-item kboard-floor-number"><?php echo esc_html($content->option->floor_number)?>층</span>
						<?php endif?>
						<?php if($content->option->dedicated_area):?>
						<span class="contents-separator kboard-administration-cost">|</span>
						<span class="contents-item kboard-dedicated-area"><?php echo esc_html($content->option->dedicated_area)?>m<sup>2</sup></span>
						<?php endif?>
						<?php if($content->option->administration_cost):?>
						<span class="contents-separator kboard-administration-cost">|</span>
						<span class="contents-item kboard-administration-cost">관리비 <?php echo esc_html($content->option->administration_cost)?>만원</span>
						<?php endif?>
					</div>
					<?php endif?>
					
					<div class="kboard-real-estate-contents kboard-first-real-estate-admin-title kboard-first-real-estate-admin-cut-strings">
						<?php if($content->isNew()):?><span class="kboard-first-real-estate-admin-new-notify">New</span><?php endif?>
						<?php if($content->secret):?><img src="<?php echo $skin_path?>/images/icon-lock.png" alt="<?php echo __('Secret', 'kboard')?>"><?php endif?>
						<?php echo $content->title?>
					</div>
				</a>
			</div>
		</li>
		<?php endwhile?>
	</ul>
</div>

<?php
wp_enqueue_style('owl-carousel', "{$skin_path}/owl-carousel/assets/owl.carousel.min.css", array(), '2.3.4');
wp_enqueue_style('owl-theme-default', "{$skin_path}/owl-carousel/assets/owl.theme.default.min.css", array(), '2.3.4');
wp_enqueue_script('owl-carousel', "{$skin_path}/owl-carousel/owl.carousel.js", array('jquery'), '2.3.4', true);
wp_enqueue_script('kboard-first-real-estate-admin-latest', "{$skin_path}/latest.js", array(), KBOARD_VERSION, true);
?>