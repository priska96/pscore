<tr class="kboard-list-item<?php if($content->uid == kboard_uid()):?> kboard-list-selected<?php endif?>" data-lat="<?php echo esc_attr($content->option->map_location_lat)?>" data-lng="<?php echo esc_attr($content->option->map_location_lng)?>">
	<td>
		<div class="item-value"><?php echo $content->uid?></div>
	</td>
	<td>
		<div class="item-value"><?php echo $content->option->user_login?></div>
	</td>
	<td>
		<div class="item-value"><?php echo $content->option->member_teacher_student_sex?></div>
	</td>
	<td>
		<div class="item-value"><?php echo esc_html(\PSCORE\Countries::label((string)$content->option->member_nation))?></div>
	</td>
	<td>
		<div class="item-value subject-name">
			<?php echo kboard_first_real_estate_get_subject_name($content->option->subject_name)?>

			<?php if(kboard_first_real_estate_subject_name_count($content->option->subject_name)):?>
				<span class="item-value-count">
					+<?php echo kboard_first_real_estate_subject_name_count($content->option->subject_name)?>
				</span>
			<?php endif?>

			<?php if(kboard_first_real_estate_subject_name_tooltip($content->option->subject_name)):?>
				<div class="item-value-tooltip">
					<?php echo kboard_first_real_estate_subject_name_tooltip($content->option->subject_name)?>
				</div>
			<?php endif?>
		</div>
	</td>
	<td>
		<div class="item-value"><?php echo $content->option->region_name1?> <?php echo $content->option->region_name2?> <?php echo $content->option->region_name3?></div>
	</td>
	<?php if($board->isAdmin()):?>
	<td>
		<div class="item-value">
			<a class="edit-link" href="<?php $member=get_user_by('login',$login); echo esc_url($member && function_exists('PSCORE\\profile_url') && current_user_can('manage_options') ? \PSCORE\profile_url($member->ID) : $url->getContentEditor($content->uid))?>" >수정</a>
			<a class="edit-link" href="<?php echo $url->getContentRemove($content->uid)?>" onclick="return confirm('<?php echo __('Are you sure you want to delete?', 'kboard')?>');">삭제</a>
		</div>
	</td>
	<?php endif?>
</tr>