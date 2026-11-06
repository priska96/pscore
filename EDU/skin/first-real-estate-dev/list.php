<div id="kboard-first-real-estate-list">
	<?php if($board->isAdmin() && (!kboard_first_real_estate_google_maps_api_key($board) || !kboard_first_real_estate_google_geocoding_api_key($board))):?>
	<div class="kboard-first-real-estate-google-api-key">
		<div class="kboard-first-real-estate-google-api-key-alert">
		<h3>구글 API 키가 등록되어 있지 않습니다.</h3>
		<p>구글 지도 자바스크립트 API, 구글 지오코딩 API 를 사용할 수 있어야 합니다.</p>
		<p>워드프레스 관리자 > KBoard > 게시판 목록 > 게시판 선택 > 확장설정 페이지에서 구글 API 키를 등록해주세요.</p>
		<p>또는 <code>kboard_first_real_estate_google_maps_api_key</code>, <code>kboard_first_real_estate_google_geocoding_api_key</code> 필터를 사용해서 구글 API 키를 입력하거나 편집할 수 있습니다.</p>
		</div>
	</div>
	<?php endif?>

	<?php if(kboard_mod() != 'document'):?>
	<div class="kboard-first-real-estate-search">
		<form method="get" action="<?php echo $url->toString()?>">
			<div class="kboard-first-real-estate-target-wrap">
				<div class="kboard-search">
					<i class="fas fa-search"></i><input type="text" name="keyword" value="" placeholder="검색하시고자 하는 지역 입력 후 엔터" autocomplete="off">
				</div>
				<div class="kboard-first-real-estat-filter">
				<div class="kboard-first-real-estate-target">
					<button type="button" class="kboard-first-real-estate-type">과목 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
					<div class="kboard-first-real-estate-search-option-wrap">
						<div class="kboard-first-real-estate-search-option-title">과목종류</div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_none" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">무관</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_english" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">영어</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_speaking" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">회화</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_vocabulary" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">문법</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_read" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">읽기</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_write" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">쓰기</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_toeic" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">토익</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_toefl" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">토플</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_science" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">과학</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_discuss" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">논술</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_computer" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">컴퓨터</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_math" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">수학</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_language" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">국어</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_chinese" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">중국어</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="subject_type" value="" data-compare="is_not_null" data-type="number" data-name="subject_etc" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">기타</span></label></div>
					</div>
				</div>

				<div class="kboard-first-real-estate-target">
					<button type="button" class="kboard-first-real-estate-type">과외가능요일 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
					<div class="kboard-first-real-estate-search-option-wrap">
						<div class="kboard-first-real-estate-search-option-title">과외가능요일</div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="date_type" value="월요일" data-compare="equal" data-type="" data-name="room_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">빌라</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="date_type" value="화요일" data-compare="equal" data-type="" data-name="room_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">단독주택</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="date_type" value="수요일" data-compare="equal" data-type="" data-name="room_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">다가구주택</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="date_type" value="목요일" data-compare="equal" data-type="" data-name="room_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">오피스텔</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="date_type" value="금요일" data-compare="equal" data-type="" data-name="room_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">아파트</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="date_type" value="토요일" data-compare="equal" data-type="" data-name="room_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">상가</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="date_type" value="일요일" data-compare="equal" data-type="" data-name="room_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">사무실</span></label></div>
					</div>
				</div>

				<div class="kboard-first-real-estate-target">
					<button type="button" class="kboard-first-real-estate-type">희망대상나이 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
					<div class="kboard-first-real-estate-search-option-wrap">
						<div class="kboard-first-real-estate-search-option-title">희망대상나이</div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="무관" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">무관</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="20대초반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">20대초반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="20대중반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">20대중반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="20대후반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">20대후반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="30대초반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">30대초반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="30대중반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">30대중반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="30대후반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">30대후반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="40대초반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">40대초반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="40대중반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">40대중반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="40대후반" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">40대후반</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="본인보다 적은나이" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">본인보다 적은나이</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="contract" value="본인보다 많은나이" data-compare="equal" data-type="" data-name="contract" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">본인보다 많은나이</span></label></div>
					</div>
				</div>

				<div class="kboard-first-real-estate-target">
					<button type="button" class="kboard-first-real-estate-type"><span class="kboard-first-real-estate-deposit-price">희망대상나이</span> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
					<div class="kboard-first-real-estate-price-range-wrap">
						<div class="kboard-first-real-estate-deposit-price">
							<div class="kboard-first-real-estate-search-option-title">보증금/전세가<span class="subtxt">단위: 만원</span></div>
							<input type="hidden" name="deposit_price" class="kboard-first-real-estate-search-price" value="0 AND 999999" data-compare="between" data-type="number" data-name="price">
							<div id="kboard-first-real-estate-deposit-price-slider" class="kboard-first-real-estate-slider"></div>
							<div class="kboard-first-real-estate-price-range">
								<div class="kboard-first-real-estate-price-wrap">
									<input type="text" id="kboard-first-real-estate-deposit-minimum"  class="kboard-first-real-estate-price minimun-price" value="0">
								</div>
								<div class="kboard-first-real-estate-price-wave">~</div>
								<div class="kboard-first-real-estate-price-wrap">
									<input type="text" id="kboard-first-real-estate-deposit-maximum"  class="kboard-first-real-estate-price maximun-price" value="무제한">
								</div>
							</div>
						</div>

						<div class="kboard-first-real-estate-monthly-price">
							<div class="kboard-first-real-estate-search-option-title">월세<span class="subtxt">단위: 만원</span></div>
							<input type="hidden" name="monthly_price" class="kboard-first-real-estate-search-price" value="0 AND 999999" data-compare="between" data-type="number" data-name="monthly_price">
							<div id="kboard-first-real-estate-monthly-price-slider"  class="kboard-first-real-estate-slider"></div>
							<div class="kboard-first-real-estate-price-range">
								<div class="kboard-first-real-estate-price-wrap">
									<input type="text" id="kboard-first-real-estate-monthly-minimum"  class="kboard-first-real-estate-price minimun-price" value="0">
								</div>
								<div class="kboard-first-real-estate-price-wave">~</div>
								<div class="kboard-first-real-estate-price-wrap">
									<input type="text" id="kboard-first-real-estate-monthly-maximum"  class="kboard-first-real-estate-price maximun-price" value="무제한">
								</div>
							</div>
						</div>

						<div class="kboard-first-real-estate-selling-price">
							<div class="kboard-first-real-estate-search-option-title">매매가<span class="subtxt">단위: 만원</span></div>
							<input type="hidden" name="selling_price" class="kboard-first-real-estate-search-price" value="0 AND 999999" data-compare="between" data-type="number" data-name="selling_price">
							<div id="kboard-first-real-estate-selling-price-slider" class="kboard-first-real-estate-slider"></div>
							<div class="kboard-first-real-estate-price-range">
								<div class="kboard-first-real-estate-price-wrap">
									<input type="text" id="kboard-first-real-estate-selling-price-minimum"  class="kboard-first-real-estate-price minimun-price" value="0">
								</div>
								<div class="kboard-first-real-estate-price-wave">~</div>
								<div class="kboard-first-real-estate-price-wrap">
									<input type="text" id="kboard-first-real-estate-selling-price-maximum"  class="kboard-first-real-estate-price maximun-price" value="무제한">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="kboard-first-real-estate-target">
					<button type="button" class="kboard-first-real-estate-type">방 개수 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
					<div class="kboard-first-real-estate-search-option-wrap">
						<div class="kboard-first-real-estate-search-option-title">방 개수</div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="rooms" value="1" data-compare="equal" data-type="number" data-name="rooms" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">원룸</span></label><input type="hidden" class="compare" value="equal"></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="rooms" value="2" data-compare="equal" data-type="number" data-name="rooms" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">투룸</span></label><input type="hidden" class="compare" value="equal"></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="rooms" value="3" data-compare="greater" data-type="number" data-name="rooms" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">쓰리룸 이상</span></label><input type="hidden" class="compare" value="greater"></div>
					</div>
				</div>

				<div class="kboard-first-real-estate-target">
					<button type="button" class="kboard-first-real-estate-type">층수 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
					<div class="kboard-first-real-estate-search-option-wrap">
						<div class="kboard-first-real-estate-search-option-title">층수</div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="floor_number" value="5" data-compare="less" data-type="number" data-name="floor_number" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">1층 ~ 5층</span></label><input type="hidden" class="compare" value="less"></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="floor_number" value="6" data-compare="greater" data-type="number" data-name="floor_number" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">6층 이상</span></label><input type="hidden" class="compare" value="greater"></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="floor_number" value="반지층" data-compare="equal" data-type="" data-name="floor_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">반지층</span></label><input type="hidden" class="compare" value="equal"></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="floor_number" value="옥탑방" data-compare="equal" data-type="" data-name="floor_type" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">옥탑</span></label><input type="hidden" class="compare" value="equal"></div>
					</div>
				</div>

				<div class="kboard-first-real-estate-target">
					<button type="button" class="kboard-first-real-estate-type">평수 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
					<div class="kboard-first-real-estate-search-option-wrap">
						<div class="kboard-first-real-estate-search-option-title">평수</div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="dedicated_area1" value="5" data-compare="less" data-type="number" data-name="dedicated_area1" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">5평 이하</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="dedicated_area1" value="6 AND 10" data-compare="between" data-type="number" data-name="dedicated_area1" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">6평 ~ 10평</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="dedicated_area1" value="11" data-compare="greater" data-type="number" data-name="dedicated_area1" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">11평 이상</span></label></div>
					</div>
				</div>

				<div class="kboard-first-real-estate-target">
					<button type="button" class="kboard-first-real-estate-type">추가옵션 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
					<div class="kboard-first-real-estate-search-option-wrap">
						<div class="kboard-first-real-estate-search-option-title">추가옵션</div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="additional_options1" value="신축" data-compare="equal" data-type="" data-name="additional_options" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">신축</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="additional_options2" value="풀옵션" data-compare="equal" data-type="" data-name="additional_options" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">풀옵션</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="additional_options3" value="주차가능" data-compare="equal" data-type="" data-name="additional_options" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">주차가능</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="additional_options4" value="엘리베이터" data-compare="equal" data-type="" data-name="additional_options" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">엘리베이터</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="additional_options5" value="반려동물" data-compare="equal" data-type="" data-name="additional_options" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">반려동물</span></label></div>
						<div class="kboard-first-real-estate-search-option"><label><input type="checkbox" name="additional_options6" value="전세자금대출" data-compare="equal" data-type="" data-name="additional_options" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt">전세자금대출</span></label></div>
					</div>
				</div>
				</div>
				<div class="kboard-first-real-estate-reset">
					<button type="button" class="kboard-first-real-estate-reset-button" onclick="kboard_real_esate_search_option_reset()"><i class="fas fa-sync-alt"></i> 초기화</button>
				</div>
			</div>
		</form>
	</div>

	<div id="kboard-first-real-estate-wrap">
		<!-- 리스트 시작 -->
		<div class="kboard-list-wrap">
			<div class="kboard-total-count"></div>
				<?php if($board->isWriter()):?>
				<!-- 버튼 시작 -->
				<div class="kboard-control">
					<a href="<?php echo $url->getContentEditor()?>" class="kboard-first-real-estate-button-small">매물 등록하기</a>
				</div>
				<!-- 버튼 끝 -->
				<?php endif?>
			<div class="kboard-list-box">
				<div class="kboard-list"></div>
				<div class="kboard-pagination">
					<div class="kboard-pagination-pages"></div>
				</div>
			</div>
		</div>
		<!-- 리스트 끝 -->

		<div class="kboard-first-real-estate-canvas-wrap">
			<div id="kboard-first-real-estate-canvas" class="kboard-map"></div>
		</div>
	</div>
	<?php endif?>

</div>

<?php if(kboard_mod() != 'document'):?>
<script>
var first_real_estate = {
	board_id:'<?php echo intval($board->id)?>',
	request_uri:'<?php echo $_SERVER['REQUEST_URI']?>',
	kboard_mod:'<?php echo kboard_mod('list')?>',
	rpp:'<?php echo intval($board->page_rpp)?>',
	pageid:'<?php echo intval(kboard_pageid())?>',
	default_location:'<?php echo esc_js(kboard_first_real_estate_default_location($board))?>',
	default_zoom:'<?php echo esc_js(kboard_first_real_estate_default_zoom($board, 'list'))?>',
	skin_path: '<?php echo $skin_path?>',
	security:'<?php echo wp_create_nonce('kboard_first_real_estate_get_gps_list')?>'
}
</script>
<?php endif?>
<?php
wp_enqueue_script('jquery-touch-punch');
wp_enqueue_script('jquery-ui-slider');
wp_enqueue_script('kboard-first-real-estate-list', "{$skin_path}/list.js", array(), KBOARD_VERSION, true);
wp_enqueue_script('kboard-first-real-estate-script', "{$skin_path}/google-maps.js", array(), KBOARD_VERSION, true);
wp_enqueue_script('kboard-first-real-estate-google-maps', 'https://maps.googleapis.com/maps/api/js?key='.kboard_first_real_estate_google_maps_api_key($board).'&language='.get_locale().'&libraries=places&callback=kboard_first_real_estate_init_map', array(), KBOARD_VERSION, true);
wp_enqueue_script('kboard-first-real-estate-marker-clusterer', "{$skin_path}/markerclusterer.js", array(), '1.0.3', true);
?>
