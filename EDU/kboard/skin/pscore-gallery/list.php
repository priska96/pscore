<div id="kboard-ocean-gallery-list">
	<div class="kboard-header">
		<!-- 카테고리 시작 -->
		<?php
		if($board->use_category == 'yes'){
			if($board->isTreeCategoryActive()){
				$category_type = 'tree-select';
			}
			else{
				$category_type = 'default';
			}
			$category_type = apply_filters('kboard_skin_category_type', $category_type, $board, $boardBuilder);
			echo $skin->load($board->skin, "list-category-{$category_type}.php", $vars);
		}
		?>
		<!-- 카테고리 끝 -->
	</div>

	<!-- 리스트 시작 -->
	<div class="kboard-list">
	<?php while($content = $list->hasNextNotice()): $resize_img_src = $content->getThumbnail(220, 155);?>
		<div class="kboard-gallery-item">
			<a href="<?php echo $url->getDocumentURLWithUID($content->uid)?>">
				<div class="kboard-gallery-thumbnail">
					<?php if($resize_img_src):?>
					<img src="<?php echo $resize_img_src?>" alt="">
					<?php else:?>
					<div class="kboard-no-image"><i class="icon-picture"></i></div>
					<?php endif?>
					<div class="kboard-gallery-info"><span class="date"><?php echo date("Y.m.d", strtotime($content->date))?></span> <span class="views"><?php echo __('Views', 'kboard')?>  <?php echo $content->view?></span></div>
				</div>
				<div class="kboard-gallery-title">[<?php echo __('Notice', 'kboard')?>] <?php echo $content->title?></div>
				<div class="kboard-gallery-username"><?php echo date("Y.m.d", strtotime($content->date))?> | </div>
			</a>
		</div>
	<?php endwhile?>
	<?php while($content = $list->hasNext()): $resize_img_src = $content->getThumbnail(220, 155);?>
		<div class="kboard-gallery-item">
			<a href="<?php echo $url->getDocumentURLWithUID($content->uid)?>">
				<div class="kboard-gallery-thumbnail">
					<?php if($resize_img_src):?>
					<img src="<?php echo $resize_img_src?>" alt="">
					<?php else:?>
					<div class="kboard-no-image"><i class="icon-picture"></i></div>
					<?php endif?>
					</div>
				<div class="kboard-gallery-title"><?php echo $content->title?></div>
				<div class="kboard-gallery-info"><span class="date"><?php echo date("Y.m.d", strtotime($content->date))?></span> <span class="views"><?php echo __('Views', 'kboard')?>  <?php echo $content->view?></span></div>
			</a>
		</div>
	<?php endwhile?>
	</div>
	<!-- 리스트 끝 -->

	<!-- 페이징 시작 -->
	<div class="kboard-pagination">
		<ul class="kboard-pagination-pages">
			<?php echo kboard_pagination($list->page, $list->total, $list->rpp)?>
		</ul>
	</div>
	<!-- 페이징 끝 -->

	<?php if($board->isWriter()):?>
	<!-- 버튼 시작 -->
	<div class="kboard-control">
		<a href="<?php echo $url->getContentEditor()?>" class="kboard-ocean-gallery-button-small"><?php echo __('New', 'kboard')?></a>
	</div>
	<!-- 버튼 끝 -->
	<?php endif?>

</div>
