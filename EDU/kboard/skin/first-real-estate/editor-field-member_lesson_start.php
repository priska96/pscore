<?php
$start_time = array();
$start_time[]['label'] = '무관';
for($i=0; $i<=24; $i++){
	$start_time[]['label'] = $i < 10 ? '0'.$i : $i;
}
?>
<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
	<label class="attr-name" for="kboard_option_start_time"><span class="field-name"><?php echo esc_html($field_name)?></span> <!-- <span class="attr-required-text">*</span> --></label>
	<div class="attr-value">
		<div class="attr-field-half">
			<select name="kboard_option_member_lesson_start">
				<option value="">선택</option>
				<?php foreach($start_time as $time):?>
				<option value="<?php echo $time['label']?>"<?php if($content->option->member_lesson_start == $time['label']):?> selected<?php endif?>><?php echo $time['label']?></option>
				<?php endforeach?>
			</select>
			~
		</div>
		<div class="attr-field-half">
			<select name="kboard_option_member_lesson_end">
				<option value="">선택</option>
				<?php foreach($start_time as $time):?>
				<option value="<?php echo $time['label']?>"<?php if($content->option->member_lesson_end == $time['label']):?> selected<?php endif?>><?php echo $time['label']?></option>
				<?php endforeach?>
			</select>
		</div>
		<div class="attr-field-half">
			<label>
				<input type="hidden" name="kboard_option_member_lesson_nego" value="">
				<input type="checkbox" name="kboard_option_member_lesson_nego" value="1"<?php if($content->option->member_lesson_nego):?> checked<?php endif?>>
				협의가능
			</label>
		</div>
	</div>
</div>