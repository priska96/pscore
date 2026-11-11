<div id="kboard-pscore-class-list">

	<!-- 리스트 시작 -->
	<div class="kboard-list">
		<table>
			<thead>
				<tr>
					<td class="kboard-list-uid"><?php echo __('Number', 'kboard-pscore-class')?></td>
					<td class="kboard-list-student"><?php echo __('Student', 'kboard-pscore-class')?></td>
					<td class="kboard-list-tutor"><?php echo __('Tutor', 'kboard-pscore-class')?></td>
					<td class="kboard-list-subject"><?php echo __('Subject', 'kboard-pscore-class')?></td>
					<td class="kboard-list-date"><?php echo __('Date', 'kboard-pscore-class')?></td>
					<td class="kboard-list-session"><?php echo __('Session', 'kboard-pscore-class')?></td>
					<td class="kboard-list-location"><?php echo __('Place', 'kboard-pscore-class')?></td>
					<td class="kboard-list-duration"><?php echo __('Time', 'kboard-pscore-class')?></td>
					<td class="kboard-list-more"><?php echo __('Detail', 'kboard-pscore-class')?></td>
				</tr>
			</thead>
			<tbody>
				<?php while($content = $list->hasNextNotice()):?>
				<tr class="kboard-list-notice<?php if($content->uid == kboard_uid()):?> kboard-list-selected<?php endif?>">
					<td class="kboard-list-uid"><?php echo __('Notice', 'kboard')?></td>
					<td class="kboard-list-title" style= "display:none;">
						<div class="kboard-mobile-contents">
							<div class="kboard-row">
							<span class="contents-item kboard-student"><strong><?php echo __('Student', 'kboard-pscore-class')?></strong><?php echo $content->option->{'student'}?></span>
							<span class="contents-separator">|</span>
							<span class="contents-item kboard-tutor"><strong><?php echo __('Tutor', 'kboard-pscore-class')?></strong><?php echo $content->option->{'tutor'}?></span>
							</div>
							<div class="kboard-row">
							<span class="contents-item kboard-subject"><?php echo is_array($content->option->subject) ? implode(', ', $content->option->subject) : $content->option->subject?></span>
							<span class="contents-item kboard-location"><?php echo $content->option->{'location'}?></span>
							</div>
							<div class="kboard-row">
							<span class="contents-item kboard-date"><?php echo $content->option->{'date'}?></span>
							<span class="contents-separator">|</span>
							<span class="contents-item kboard-session"><strong><?php echo __('Session', 'kboard-pscore-class')?></strong><?php echo $content->option->{'sessions'}?></span>
							<span class="contents-separator">|</span>
							<span class="contents-item kboard-duration"><strong><?php echo __('Time', 'kboard-pscore-class')?></strong><?php echo $content->option->{'duration'}?></span>
							</div>
						</div>
					</td>
					<td class="kboard-list-student"><?php echo $content->option->{'student'}?></td>
					<td class="kboard-list-tutor"><?php echo $content->option->{'tutor'}?></td>
					<td class="kboard-list-subject"><?php echo is_array($content->option->subject) ? implode(', ', $content->option->subject) : $content->option->subject?></td>
					<td class="kboard-list-date"><?php echo $content->option->{'date'}?></td>
					<td class="kboard-list-session"><?php echo $content->option->{'sessions'}?></td>
					<td class="kboard-list-location"><?php echo $content->option->{'location'}?></td>
					<td class="kboard-list-duration"><?php echo $content->option->{'duration'}?></td>
					<td class="kboard-list-more"><a href="<?php echo $url->getDocumentURLWithUID($content->uid)?>"><?php echo __('Detail', 'kboard-pscore-class')?></a></td>
				</tr>
				<?php endwhile?>
				<?php while($content = $list->hasNext()):?>
				<tr class="<?php if($content->uid == kboard_uid()):?>kboard-list-selected<?php endif?>">
					<td class="kboard-list-uid"><?php echo $list->index()?></td>
					<td class="kboard-list-title" style= "display:none;">
						<div class="kboard-mobile-contents">
							<div class="kboard-row">
							<span class="contents-item kboard-student"><strong><?php echo __('Student', 'kboard-pscore-class')?></strong><?php echo $content->option->{'student'}?></span>
							<span class="contents-separator">|</span>
							<span class="contents-item kboard-tutor"><strong><?php echo __('Tutor', 'kboard-pscore-class')?></strong><?php echo $content->option->{'tutor'}?></span>
							</div>
							<div class="kboard-row">
							<span class="contents-item kboard-subject"><?php echo is_array($content->option->subject) ? implode(', ', $content->option->subject) : $content->option->subject?></span>
							<span class="contents-item kboard-location"><?php echo $content->option->{'location'}?></span>
							</div>
							<div class="kboard-row">
							<span class="contents-item kboard-date"><?php echo $content->option->{'date'}?></span>
							<span class="contents-separator">|</span>
							<span class="contents-item kboard-session"><strong><?php echo __('Session', 'kboard-pscore-class')?></strong><?php echo $content->option->{'sessions'}?></span>
							<span class="contents-separator">|</span>
							<span class="contents-item kboard-duration"><strong><?php echo __('Time', 'kboard-pscore-class')?></strong><?php echo $content->option->{'duration'}?></span>
							</div>
						</div>
					</td>
					<td class="kboard-list-student"><?php echo $content->option->{'student'}?></td>
					<td class="kboard-list-tutor"><?php echo $content->option->{'tutor'}?></td>
					<td class="kboard-list-subject"><?php echo is_array($content->option->subject) ? implode(', ', $content->option->subject) : $content->option->subject?></td>
					<td class="kboard-list-date"><?php echo $content->option->{'date'}?></td>
					<td class="kboard-list-session"><?php echo $content->option->{'sessions'}?></td>
					<td class="kboard-list-location"><?php echo $content->option->{'location'}?></td>
					<td class="kboard-list-duration"><?php echo $content->option->{'duration'}?></td>
					<td class="kboard-list-more">
						<?php $user_id = get_current_user_id();?>
						<?php if($user_id == $content->member_uid):?>
							<a href="<?php echo $url->getDocumentURLWithUID($content->uid)?>"><?php echo __('Detail', 'kboard-pscore-class')?></a>
						<?php elseif($user_id):?>
							<a href="#" onclick="alert('권한이 없습니다.'); return false;"><?php echo __('Detail', 'kboard-pscore-class')?></a>
						<?php else:?>
							<a href="<?php echo wp_login_url('?page_id=332')?>" onclick="alert('로그인 하셔야 사용할 수 있습니다.');"><?php echo __('Detail', 'kboard-pscore-class')?></a>
						<?php endif?>
					</td>
				</tr>
				<?php $boardBuilder->builderReply($content->uid)?>
				<?php endwhile?>
			</tbody>
		</table>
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
		<a href="<?php echo $url->getContentEditor()?>" class="kboard-default-button-small"><?php echo __('New', 'kboard')?></a>
	</div>
	<!-- 버튼 끝 -->
	<?php endif?>

</div>
