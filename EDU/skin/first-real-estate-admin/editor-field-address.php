<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
	<label class="attr-name" for="kboard_option_address"><span class="field-name"><?php echo esc_html($field_name)?></span></label>
	<div class="attr-value">
		<input type="text" id="kboard_option_address" class="<?php echo esc_attr($required)?>" name="kboard_option_address" value="<?php echo esc_attr($content->option->address)?>" onclick="kboard_first_real_estate_admin_postcode_address_search()" readonly>
		<button type="button" class="kboard-first-real-estate-button-small" onclick="kboard_first_real_estate_admin_postcode_address_search()"> 주소 검색</button>
		<div class="description">※ 주소 검색으로 소재지 입력 시 본문 연락처에 표시되며 지도 표시 좌표가 자동으로 입력됩니다.</div>
	</div>
</div>