<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> meta-key-<?php echo esc_attr($meta_key)?> <?php echo esc_attr($required)?>">
	<label class="attr-name" for="<?php echo esc_attr($meta_key)?>"><span class="field-name"><?php echo esc_html($field_name)?></span><?php if($required):?> <span class="attr-required-text">*</span><?php endif?></label>
	<div class="attr-value">
		<select id="<?php echo esc_attr($meta_key)?>" name="<?php echo esc_attr($fields->getOptionFieldName($meta_key))?>" class="<?php echo esc_attr($required)?>" onchange="kboard_first_real_estate_admin_member_nation()">
			<option value=""><?php echo __('Select', 'kboard')?></option>
			<?php $saved = \PSCORE\Countries::canonical((string)($content->option->member_nation ?: $default_value)); ?>
			<?php foreach (\PSCORE\Countries::choices(null, true) as $country => $label): ?>
				<option value="<?php echo esc_attr($country); ?>" data-ko="<?php echo esc_attr(\PSCORE\Countries::label($country, 'ko')); ?>"<?php selected($saved, $country); ?>><?php echo esc_html($label); ?></option>
			<?php endforeach; ?>
		</select>
		<input type="hidden" name="kboard_option_<?php echo $meta_key?>_ko" value="<?php echo esc_attr(\PSCORE\Countries::label($saved, 'ko'))?>">
		<?php if(isset($field['description']) && $field['description']):?><div class="description"><?php echo esc_html($field['description'])?></div><?php endif?>
	</div>
</div>