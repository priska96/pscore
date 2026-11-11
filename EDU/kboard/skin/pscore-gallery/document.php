<div id="kboard-document">
	<div id="kboard-ocean-gallery-document">
		<div class="kboard-document-wrap" itemscope itemtype="http://schema.org/Article">
			<div class="kboard-title" itemprop="name">
				<h1><?php echo $content->title?></h1>
			</div>

			<div class="kboard-detail top-contents">
				<div class="detail-attr detail-date">
					<div class="detail-name"><?php echo __('Date', 'kboard')?></div>
					<div class="detail-value"><?php echo date('Y-m-d', strtotime($content->date))?></div>
				</div>
				<div class="detail-attr detail-view">
					<div class="detail-name"><?php echo __('Views', 'kboard')?></div>
					<div class="detail-value"><?php echo $content->view?></div>
				</div>
				<div class="detail-attr detail-writer">
					<div class="detail-name"><?php echo __('Author', 'kboard')?></div>
					<div class="detail-value"><?php echo $content->getUserDisplay()?></div>
				</div>
				<?php
				$share_title = esc_attr(wp_strip_all_tags($content->title));
				$share_title = str_replace('[', '&#91;', $share_title);
				$share_title = str_replace(']', '&#93;', $share_title);
				$share_url = esc_url($url->getDocumentRedirect($content->uid));
				?>
				<?php echo do_shortcode(sprintf('[pscore_share_buttons url="%s" title="%s" align="left"]', $share_url, $share_title))?>
				<div class="detail-attr print-btn">
				<button type="button" class="kboard-button-action kboard-button-print" onclick="kboard_document_print('<?php echo $url->getDocumentPrint($content->uid)?>')" title="<?php echo __('Print', 'kboard')?>"><img src="<?php echo $skin_path?>/images/print.png" /></button>
				</div>
			</div>

			<div class="kboard-content" itemprop="description">
				<div class="content-view">
					<?php foreach($content->getAttachmentList() as $key=>$attach): $extension = strtolower(pathinfo($attach[0], PATHINFO_EXTENSION));?>
						<?php if(in_array($extension, array('gif','jpg','jpeg','png'))):?>
							<p class="thumbnail-area"><img src="<?php echo site_url($attach[0])?>" alt="<?php echo $attach[1]?>"></p>
						<?php else: $download[$key] = $attach; endif?>
					<?php endforeach?>

					<?php echo $content->content?>
				</div>
			</div>

			<?php if($content->isAttached()):?>
			<div class="kboard-attach">
				<?php foreach($content->getAttachmentList() as $key=>$attach):?>
				<button type="button" class="kboard-button-action kboard-button-download" onclick="window.location.href='<?php echo $url->getDownloadURLWithAttach($content->uid, $key)?>'" title="<?php echo sprintf(__('Download %s', 'kboard'), $attach[1])?>"><?php echo $attach[1]?></button>
				<?php endforeach?>
			</div>
			<?php endif?>
		</div>

		<div class="kboard-detail">
			<div class="detail-copyright">Copyright ⓒ PSCORE 무단전재 및 재배포 금지</div>
		</div>

		<div class="kboard-document-navi">
			<div class="kboard-prev-document">
				<?php
				$bottom_content_uid = $content->getPrevUID();
				if($bottom_content_uid):
				$bottom_content = new KBContent();
				$bottom_content->initWithUID($bottom_content_uid);
				?>
				<a href="<?php echo $url->getDocumentURLWithUID($bottom_content_uid)?>">
					<span class="navi-arrow"><?php echo __('Prev', 'kboard')?></span>
					<span class="navi-document-title kboard-ask-one-cut-strings"><?php echo $bottom_content->title?></span>
				</a>
				<?php endif?>
			</div>

			<div class="kboard-next-document">
				<?php
				$top_content_uid = $content->getNextUID();
				if($top_content_uid):
				$top_content = new KBContent();
				$top_content->initWithUID($top_content_uid);
				?>
				<a href="<?php echo $url->getDocumentURLWithUID($top_content_uid)?>"  <?php if($bottom_content_uid): echo 'class="d_border_line"';  endif;?>>
					<span class="navi-arrow"><?php echo __('Next', 'kboard')?></span>
					<span class="navi-document-title kboard-ask-one-cut-strings"><?php echo $top_content->title?></span>
				</a>
				<?php endif?>
			</div>
		</div>

		<div class="kboard-control">
			<div class="left">
				<a href="<?php echo $url->getBoardList()?>" class="kboard-default-button-small"><?php echo __('List', 'kboard')?></a>
				</div>
			<?php if($content->isEditor() || $board->permission_write=='all'):?>
			<div class="right">
				<a href="<?php echo $url->getContentEditor($content->uid)?>" class="kboard-default-button-small"><?php echo __('Edit', 'kboard')?></a>
				<a href="<?php echo $url->getContentRemove($content->uid)?>" class="kboard-default-button-small" onclick="return confirm('<?php echo __('Are you sure you want to delete?', 'kboard')?>');"><?php echo __('Delete', 'kboard')?></a>
			</div>
			<?php endif?>
		</div>

				<?php if($content->visibleComments()):?>
				<div class="kboard-comments-area"><?php echo $board->buildComment($content->uid)?></div>
				<?php endif?>
	</div>
</div>
