<div class="kboard-list-item<?php if($content->uid == kboard_uid()):?> kboard-list-selected<?php endif?>" data-lat="<?php echo esc_attr($content->option->map_location_lat)?>" data-lng="<?php echo esc_attr($content->option->map_location_lng)?>">
	<a href="<?php echo $url->getDocumentURLWithUID($content->uid)?>" title="<?php echo esc_attr($content->title)?>" target="_blank">
		<div class="kboard-first-real-estate-item-wrap">
			<div class="kboard-first-real-estate-thumbnail">
				<div class="kboard-list-thumbnail-wrap">
					<div class="kboard-list-thumbnail">
						<?php if($content->getThumbnail(500, 280)):?>
						<div class="kboard-list-thumbnail-child" style="background-image:url(<?php echo $content->getThumbnail(500, 281)?>)"></div>
						<?php endif?>
						<?php if($content->isNew()):?><span class="kboard-first-real-estate-new-notify">NEW<?php endif?>
					</div>
				</div>
			</div>

			<div class="kboard-first-real-estate-info">
				<?php if($content->option->room_type || $content->option->contract || $content->option->price):?>
				<div class="kboard-first-real-estate-price-contents kboard-first-real-estate-cut-strings">
					<?php if($content->option->room_type):?>
					<span class="contents-item kboard-room-type"><?php echo esc_html($content->option->room_type)?></span>
					<?php endif?>
					<span class="kboard-info-separator">|</span>
					<span class="kboard-first-real-estate-contract <?php echo esc_attr(kboard_first_real_estate_price_color($content->option->contract, $content, $board))?>"><?php echo esc_html($content->option->contract)?></span>
					<span class="kboard-first-real-estate-list-price <?php echo kboard_first_real_estate_price_color($content->option->contract, $content, $board)?>"><?php echo kboard_first_real_estate_number_to_won($content->option->contract, $content)?></span>
				</div>
				<?php endif?>
				<?php if($content->like > 0):?>
					<div class="kboard-list-heart"><i class="fas fa-heart"></i> +<?php echo number_format($content->like)?></div>
					 <?php endif?>
				<!--<?php if($content->option->address):?>
				<div class="kboard-real-estate-contents kboard-address kboard-first-real-estate-cut-strings"><i class="fas fa-map-marker-alt"></i> <?php echo esc_html($content->option->address)?></div>
				<?php endif?>-->
				<div class="kboard-real-estate-contents kboard-title kboard-first-real-estate-cut-strings">
					<?php if($content->secret):?><img src="<?php echo $skin_path?>/images/icon-lock.png" alt="<?php echo __('Secret', 'kboard')?>"><?php endif?>
					<?php echo esc_html($content->title)?>
				</div>

				<?php if($content->option->rooms || $content->option->floor_number || $content->option->floor_type || $content->option->administration_cost):?>
				<div class="kboard-real-estate-contents kboard-rooms-contents kboard-first-real-estate-cut-strings">
					<?php if($content->option->rooms|| $content->option->rooms):?>
					<span class="contents-item kboard-rooms">방 <?php echo $content->option->rooms ? esc_html($content->option->rooms) : esc_html($content->option->rooms)?></span>
					<?php endif?>
					<?php if($content->option->floor_number|| $content->option->floor_type):?>
					<span class="contents-item kboard-floor-number"><?php echo $content->option->floor_type ? esc_html($content->option->floor_type) : esc_html($content->option->floor_number)?>층</span>
					<?php endif?>
					<?php if($content->option->dedicated_area):?>
					<span class="contents-item kboard-dedicated-area"><?php echo esc_html($content->option->dedicated_area)?>m<sup>2</sup></span>
					<?php endif?>
					<?php if($content->option->administration_cost):?>
					<span class="contents-item kboard-administration-cost">관리비 <?php echo esc_html($content->option->administration_cost)?>만원</span>
					<?php endif?>
				</div>
				<?php endif?>
			</div>
		</div>
	</a>
</div>