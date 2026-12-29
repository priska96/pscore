<?php
$gender = (string)($genders[$content->uid]??'');
$nation = (string)($nations[$content->uid]??'');
$nation = $nation === '무관' ? '' : \PSCORE\Countries::label($nation, $lang);
$addresses=[];
foreach ($locations as $area) {
    $parts=[];
    foreach (['region_name1','region_name2','region_name3'] as $field) {
        if ($area[$field]) $parts[]=\PSCORE\Directory\place($area[$field],$lang);
    }
    $addresses[]=implode($lang==='en'?', ':' ',$parts);
}
$addresses=array_values(array_unique(array_filter($addresses)));
$subjects = \PSCORE\Directory\subject_labels($open_subjects ?? $content->option->subject_name,$lang);

if ($lang === 'en') {
    $gender = ['남'=>'Male','여'=>'Female'][$gender] ?? $gender;
}
if (!$gender) $gender = '—';
if (!$nation) $nation = '—';
?>
<tr class="kboard-list-item<?php if($content->uid == kboard_uid()):?> kboard-list-selected<?php endif?>" data-lat="<?php echo esc_attr($locations[0]['map_location_lat'])?>" data-lng="<?php echo esc_attr($locations[0]['map_location_lng'])?>">
	<td class="kboard-uid">
		<div class="item-value"><?php echo $content->uid?></div>
	</td>
	<td class="kboard-userid">
		<div class="item-value"><?php echo $content->option->user_login?></div>
	</td>
	<td class="kboard-sex">
		<div class="item-value"><?php echo esc_html($gender)?></div>
	</td>
	<td class="kboard-nation">
		<div class="item-value"><?php echo esc_html($nation)?></div>
	</td>
	<td class="subject-name">
		<div class="item-value directory-values subject-name"><?php \PSCORE\Directory\compact_labels($subjects, $lang==='en' ? 'More subjects' : '추가 과목'); ?></div>
	</td>
	<td class="kboard-region">
		<div class="item-value directory-values kboard-region"><?php \PSCORE\Directory\compact_labels($addresses, $lang==='en' ? 'More areas' : '추가 지역'); ?></div>
	</td>
	<td class="kboard-mobile">
		<div class="kboard-mobile-contents">
			<div class="kboard-row">
			<span class="contents-item kboard-userid"><?php echo $content->option->user_login?></span>
			</div>
			<div class="kboard-row">
			<span class="contents-item kboard-sex"><strong><?php echo __('Gender', 'kboard-first-real-estate')?></strong><?php echo esc_html($gender)?></span>
			<span class="contents-separator">|</span>
			<span class="contents-item kboard-nation"><strong><?php echo __('Nationality', 'kboard-first-real-estate')?></strong><?php echo esc_html($nation)?></span>
			</div>
			<div class="kboard-row">
			<span class="contents-item directory-values kboard-region"><?php \PSCORE\Directory\compact_labels($addresses, $lang==='en' ? 'More areas' : '추가 지역'); ?></span>
			</div>
			<div class="kboard-row">
			<span class="contents-item directory-values subject-name"><?php \PSCORE\Directory\compact_labels($subjects, $lang==='en' ? 'More subjects' : '추가 과목'); ?></span>
			</div>
		</div>
	</td>
	<td class="kboard-submitbtn">
		<div class="item-value">
			<?php $user = wp_get_current_user()?>
			<?php if($board->isAdmin()):?>
			<a class="edit-link" href="<?php echo esc_url(function_exists('PSCORE\\profile_url') && current_user_can('manage_options') ? \PSCORE\profile_url($content->member_uid) : $url->getContentEditor($content->uid))?>" ><?php echo __('Edit', 'kboard-first-real-estate')?></a>
			<?php elseif(is_user_logged_in()):?>
				<?php if(($board->id == '1' && in_array('teacher', $user->roles)) || ($board->id == '6' && in_array('student', $user->roles))):?>
					<button type="button" class="submit invalid-btn" onclick="alert('신청 불가합니다.'); return false;"><?php echo __('Unable to Register', 'kboard-first-real-estate')?></button>
				<?php else:?>
					<button type="button" class="submit" data-apply-url="<?php echo esc_url(add_query_arg('content_uid', (int)$content->uid, $application_url)); ?>" onclick="window.open(this.dataset.applyUrl, '_blank', 'noopener')"><?php echo __('Apply for Tutoring', 'kboard-first-real-estate')?></button>
				<?php endif?>
			<?php else:?>
			<a class="edit-link" href="<?php echo esc_url(wp_login_url())?>"><?php echo __('Apply for Tutoring', 'kboard-first-real-estate')?></a>
			<?php endif?>
		</div>
	</td>
</tr>
