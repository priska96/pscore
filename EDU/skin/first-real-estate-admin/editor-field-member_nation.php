<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> meta-key-<?php echo esc_attr($meta_key)?> <?php echo esc_attr($required)?>">
	<label class="attr-name" for="<?php echo esc_attr($meta_key)?>"><span class="field-name"><?php echo esc_html($field_name)?></span><?php if($required):?> <span class="attr-required-text">*</span><?php endif?></label>
	<div class="attr-value">
		<select id="<?php echo esc_attr($meta_key)?>" name="<?php echo esc_attr($fields->getOptionFieldName($meta_key))?>"class="<?php echo esc_attr($required)?>" onchange="kboard_first_real_estate_member_nation()">
			<option value=""><?php echo __('Select', 'kboard')?></option>
			<?php foreach($field['row'] as $option_key=>$option_value):?>
				<?php if($option_key):?>
					<?php if($content->option->member_nation_ko):?>
						<option value="<?php echo esc_attr($option_key)?>"<?php if($fields->isSavedOption($content->option->member_nation_ko, $option_value['label'])):?> selected<?php endif?>><?php echo esc_html($option_value['label'])?></option>
					<?php else:?>
						<option value="<?php echo esc_attr($option_key)?>"<?php if($default_value && $default_value==$option_key):?> selected<?php endif?>><?php echo esc_html($option_value['label'])?></option>
					<?php endif?>
				<?php endif?>
			<?php endforeach?>
		</select>
		<input type="hidden" name="kboard_option_<?php echo $meta_key?>_ko" value="<?php echo $content->option->{$meta_key.'_ko'}?>">
		<?php if(isset($field['description']) && $field['description']):?><div class="description"><?php echo esc_html($field['description'])?></div><?php endif?>
	</div>
</div>