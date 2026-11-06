<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
	<label class="attr-name" for="kboard_option_region_name1"><span class="field-name"><?php echo esc_html($field_name)?></span> <!-- <span class="attr-required-text">*</span> --></label>
	<div class="attr-value">
		<div class="attr-field-one-third region-name1">
			<select name="kboard_option_region_name1" onchange="kboard_first_real_estate_admin_code(this, 'sido')">
				<option value="">시/도 선택</option>
				<?php foreach(kboard_first_real_estate_admin_sido() as $sido): $sido_summary = kboard_first_real_estate_admin_sido_summary($sido->lowestAdmCodeNm);?>
				<option value="<?php echo $sido_summary?>" data-code="<?php echo $sido->admCode?>"<?php if($content->option->region_name1 == $sido_summary):?> selected<?php endif?>><?php echo $sido_summary?></option>
				<?php endforeach?>
			</select>
			<input type="hidden" name="kboard_option_region_code1" value="<?php echo $content->option->region_code1?>">
		</div>
		<div class="attr-field-one-third region-name2">
			<select name="kboard_option_region_name2" onchange="kboard_first_real_estate_admin_code(this, 'sigoongu')">
				<option value="">시군구 선택</option>
				<?php if($content->option->region_code1):?>
					<?php foreach(kboard_first_real_estate_admin_sigoon2($content->option->region_code1) as $sigoongu):?>
						<option value="<?php echo $sigoongu->lowestAdmCodeNm?>" data-code="<?php echo $sigoongu->admCode?>"<?php if($content->option->region_name2 == $sigoongu->lowestAdmCodeNm):?> selected<?php endif?>><?php echo $sigoongu->lowestAdmCodeNm?></option>
					<?php endforeach?>
				<?php elseif($content->option->region_name2):?>
					<option value="<?php echo $content->option->region_name2?>" selected><?php echo $content->option->region_name2?></option>
				<?php endif?>
			</select>
			<input type="hidden" name="kboard_option_region_code2" value="<?php echo $content->option->region_code2?>">
		</div>
		<div class="attr-field-one-third region-name3">
			<select name="kboard_option_region_name3" onchange="kboard_first_real_estate_admin_code(this, 'dong')">
				<option value="">읍면동 선택</option>
				<?php if($content->option->region_code2):?>
					<?php foreach(kboard_first_real_estate_admin_dong2($content->option->region_code2) as $dong):?>
						<option value="<?php echo $dong->lowestAdmCodeNm?>" data-code="<?php echo $dong->admCode?>"<?php if($content->option->region_name3 == $dong->lowestAdmCodeNm):?> selected<?php endif?>><?php echo $dong->lowestAdmCodeNm?></option>
					<?php endforeach?>
				<?php elseif($content->option->region_name3):?>
					<option value="<?php echo $content->option->region_name3?>" selected><?php echo $content->option->region_name3?></option>
				<?php endif?>
			</select>
			<input type="hidden" name="kboard_option_region_code3" value="<?php echo $content->option->region_code3?>">
		</div>
	</div>
</div>