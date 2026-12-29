<?php $directory_en=(function_exists('pll_current_language') ? pll_current_language('slug') : substr(get_locale(),0,2))==='en';
if (!\PSCORE\Directory\available()) {
    echo '<p role="status">'.esc_html($directory_en ? 'The tutoring directory is temporarily unavailable.' : '현재 과외 목록을 이용할 수 없습니다.').'</p>';
    return;
}
?>
<div id="kboard-first-real-estate-list">
	<?php if(kboard_mod() != 'document'):?>
	<div class="kboard-first-real-estate-canvas-wrap">
		<div class="map-info" style="display:none;">
			<ul>
				<li class="wating">대기중</li>
				<li class="matched">매칭완료</li>
			</ul>
		</div>
		<div id="kboard-first-real-estate-canvas" class="kboard-map"></div>
	</div>
	<div class="kboard-first-real-estate-search">
		<form method="get" action="<?php echo $url->toString()?>">
			<div class="kboard-first-real-estate-target-wrap">
				<div class="kboard-first-real-estate-title">
					<?php if($board->id == '1'):?>
					<a href="<?php echo __('/en/find-a-teacher/', 'kboard-first-real-estate')?>" class="title-on"><?php echo __('Find a Teacher', 'kboard-first-real-estate')?></a>
					<a href="<?php echo __('/en/find-a-student/', 'kboard-first-real-estate')?>" class="title-off"><?php echo __('Find a Student', 'kboard-first-real-estate')?></a>
					<?php elseif($board->id == '6'):?>
					<a href="<?php echo __('/en/find-a-teacher/', 'kboard-first-real-estate')?>" class="title-off"><?php echo __('Find a Teacher', 'kboard-first-real-estate')?></a>
					<a href="<?php echo __('/en/find-a-student/', 'kboard-first-real-estate')?>" class="title-on"><?php echo __('Find a Student', 'kboard-first-real-estate')?></a>
					<?php endif?>
				</div>
				<div class="kboard-first-real-estate-header">
					<div class="kboard-search-wrap">
						<div class="kboard-search-row">
							<div class="kboard-search-text"><?php echo __('Search Address', 'kboard-first-real-estate')?></div>
							<div class="kboard-search">
								<input type="text" name="keyword" value="<?php echo kboard_first_real_estate_keyword()?>" placeholder="<?php echo __('ex) Taepyeongno 1(il)-ga, Jung-gu, Seoul, South Korea', 'kboard-first-real-estate')?>" autocomplete="off">
								<?php /*
								<button type="button" class="kboard-first-real-estate-search-option-button" onclick="kboard_real_esate_search_option_toggle(this)"><img src="<?php echo $skin_path?>/images/toggle-switch.png"/></button>
								*/?>
							</div>
							<div class="kboard-first-real-estate-reset mobile-hidden">
								<button type="button" class="kboard-first-real-estate-search-button" onclick="kboard_real_esate_search_option_execute(this.form)"><?php echo __('Search', 'kboard-first-real-estate')?></button>
								<button type="button" class="kboard-first-real-estate-reset-button" onclick="kboard_real_esate_search_option_reset(this.form)"><?php echo __('Clear Search', 'kboard-first-real-estate')?></button>
							</div>
						</div>
					</div>
					<div class="kboard-search-row kboard-first-real-estat-filter">
						<div class="kboard-first-real-estat-filter">
							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Subject', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Types of Subject', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option all"><label><input type="checkbox" name="subject_name" value="무관" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('N/A', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject main"><label><input type="checkbox" name="subject_name" value="영어" data-compare="equal" data-type="english" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('English', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject english"><label><input type="checkbox" name="subject_name" value="회화" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('English (Speaking)', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject english"><label><input type="checkbox" name="subject_name" value="문법" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('English (Grammar)', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject english"><label><input type="checkbox" name="subject_name" value="읽기" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('English (Reading)', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject subject english"><label><input type="checkbox" name="subject_name" value="쓰기" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo $directory_en ? 'English (Writing)' : __('English (writing)', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject english"><label><input type="checkbox" name="subject_name" value="토익" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('English (TOEIC)', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject english"><label><input type="checkbox" name="subject_name" value="토플" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('English (TOEFL)', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="subject_name" value="과학" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Science', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="subject_name" value="논술" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Essay Writing', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="subject_name" value="컴퓨터" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Computer', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="subject_name" value="수학" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Mathematics', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="subject_name" value="국어" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Korean', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="subject_name" value="중국어" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Chinese', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="subject_name" value="기타" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox" onchange="kboard_first_real_estate_check_subject_etc(this)"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Other', 'kboard-first-real-estate')?></span></label></div>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Area', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap edu-area">
									<div class="kboard-first-real-estate-search-option-title"><?php echo $directory_en ? 'Choose an area' : '지역 선택'?></div>
									<div class="kboard-first-real-estate-search-option">
										<label class="select-label" for="region_name1"><?php echo $directory_en ? 'City or province' : '시·도'?></label>
										<?php $areas=\PSCORE\Directory\regions((int)$board->id); ?><select id="region_name1" name="region_name1" class="region" data-compare="equal" data-type="" data-name="region_name1" data-areas="<?php echo esc_attr(wp_json_encode($areas))?>">
											<option value=""><?php echo $directory_en ? 'All areas' : '전체 지역'?></option>
											<?php foreach(array_keys($areas) as $area):?>
                                                <option value="<?php echo esc_attr($area)?>"><?php echo esc_html(\PSCORE\Directory\place($area,$directory_en?'en':'ko'))?></option>
                                            <?php endforeach?>
										</select>
									</div>
									<div class="kboard-first-real-estate-search-option">
										<label class="select-label" for="region_name2"><?php echo $directory_en ? 'District or county' : '시·군·구'?></label>
										<select disabled id="region_name2" name="region_name2" class="region" data-compare="equal" data-type="" data-name="region_name2">
											<option value=""><?php echo $directory_en ? 'Choose a city first' : '시·도 먼저 선택'?></option>
										</select>
									</div>
									<div class="kboard-first-real-estate-search-option">
										<label class="select-label" for="region_name3"><?php echo $directory_en ? 'Neighborhood' : '읍·면·동'?></label>
										<select disabled id="region_name3" name="region_name3" class="region" data-compare="equal" data-type="" data-name="region_name3">
											<option value=""><?php echo $directory_en ? 'Choose a district first' : '시·군·구 먼저 선택'?></option>
										</select>
									</div>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Possible Days', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Possible Days', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option all"><label><input type="checkbox" name="member_week" value="무관" data-compare="equal" data-type="" data-name="member_week" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('N/A', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_week" value="월요일" data-compare="equal" data-type="" data-name="member_week" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Monday', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_week" value="화요일" data-compare="equal" data-type="" data-name="member_week" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Tuesday', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_week" value="수요일" data-compare="equal" data-type="" data-name="member_week" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Wednesday', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_week" value="목요일" data-compare="equal" data-type="" data-name="member_week" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Thursday', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_week" value="금요일" data-compare="equal" data-type="" data-name="member_week" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Friday', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_week" value="토요일" data-compare="equal" data-type="" data-name="member_week" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Saturday', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_week" value="일요일" data-compare="equal" data-type="" data-name="member_week" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Sunday', 'kboard-first-real-estate')?></span></label></div>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Possible Time', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap half">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Possible Time', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option">
										<label class="select-label" for="member_lesson_start"><?php echo __('Start', 'kboard-first-real-estate')?></label>
										<select id="member_lesson_start" name="member_lesson_start" class="member-lesson" data-compare="equal" data-type="" data-name="member_lesson_start">
											<option value=""><?php echo __('N/A', 'kboard-first-real-estate')?></option>
											<?php for($i=0; $i<24; $i++):?>
											<option value="<?php if($i < 10):?>0<?php echo $i?><?php else:?><?php echo $i?><?php endif?>"><?php if($i < 10):?>0<?php echo $i?><?php else:?><?php echo $i?><?php endif?></option>
											<?php endfor?>
										</select>
									</div>
									<div class="kboard-first-real-estate-search-option">
										<label class="select-label" for="member_lesson_end"><?php echo __('End', 'kboard-first-real-estate')?></label>
										<select id="member_lesson_end" name="member_lesson_end" class="member-lesson" data-compare="equal" data-type="" data-name="member_lesson_end">
											<option value=""><?php echo __('N/A', 'kboard-first-real-estate')?></option>
											<?php for($i=0; $i<=24; $i++):?>
											<option value="<?php if($i < 10):?>0<?php echo $i?><?php else:?><?php echo $i?><?php endif?>"><?php if($i < 10):?>0<?php echo $i?><?php else:?><?php echo $i?><?php endif?></option>
											<?php endfor?>
										</select>
									</div>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Preferred Age', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Preferred Age', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option all"><label><input type="checkbox" name="member_age" value="무관" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('N/A', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="under20" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo \PSCORE\tr('Under 20','20세 미만')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="20대초반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Early 20s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="20대중반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Mid 20s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="20대후반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Late 20s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="30대초반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Early 30s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="30대중반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Mid 30s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="30대후반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Late 30s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="40대초반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Early 40s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="40대중반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Mid 40s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="40대후반" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Late 40s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="50plus" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo \PSCORE\tr('50 and over','50세 이상')?></span></label></div>
                                    <?php if (is_user_logged_in() && \PSCORE\Pairing::age((string)wp_get_current_user()->birthday1,wp_date('Y-m-d'))!==null):?>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="본인보다 적은나이" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Younger than yourself', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_age" value="본인보다 많은나이" data-compare="equal" data-type="" data-name="member_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Older than yourself', 'kboard-first-real-estate')?></span></label></div>
                                    <?php endif?>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Preferred Gender', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Preferred Gender', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option all"><label><input type="checkbox" name="member_sex" value="무관" data-compare="equal" data-type="" data-name="member_sex" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('N/A', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_sex" value="남" data-compare="equal" data-type="" data-name="member_sex" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Male', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_sex" value="여" data-compare="equal" data-type="" data-name="member_sex" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Female', 'kboard-first-real-estate')?></span></label></div>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Nationality', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap nation">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Nationality', 'kboard-first-real-estate')?></div>
									<?php foreach (\PSCORE\Countries::choices($directory_en ? 'en' : 'ko', true) as $country => $label): ?>
									<div class="kboard-first-real-estate-search-option <?php echo $country === '무관' ? 'all' : 'subject'; ?>">
										<label>
											<input type="checkbox" name="member_nation" value="<?php echo esc_attr($country); ?>" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox">
											<span class="CheckBox"></span><span class="option-txt"><?php echo esc_html($label); ?></span>
										</label>
									</div>
									<?php endforeach; ?>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Find ID', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap find-id">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Find ID', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option all"><input type="text" name="user_login" data-compare="both" data-type="id" data-name="user_login" class="text-input"></div>
								</div>
							</div>
							<div class="kboard-first-real-estate-reset only-mobile">
								<button type="button" class="kboard-first-real-estate-search-button" onclick="kboard_real_esate_search_option_execute(this.form)"><?php echo __('Search', 'kboard-first-real-estate')?></button>
								<button type="button" class="kboard-first-real-estate-reset-button" onclick="kboard_real_esate_search_option_reset(this.form)"><?php echo __('Clear Search', 'kboard-first-real-estate')?></button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>
	</div>

	<div id="kboard-first-real-estate-wrap">
		<!-- 리스트 시작 -->
		<div class="kboard-list-wrap">
			<div class="kboard-list-header">
				<div class="kboard-total-count"></div>
				<div class="kboard-page"></div>
				<?php require_once dirname(__DIR__,2).'/edu-actions.php'; \PscoreBoard\create_button($board,$url); ?>
			</div>
			<div class="kboard-list-box">
				<table class="kboard-list-table">
					<tr>
						<th class="num"><?php echo __('Reg No.', 'kboard-first-real-estate')?></th>
						<th class="user_id"><?php echo __('ID', 'kboard-first-real-estate')?></th>
						<th class="sex"><?php echo __('Gender', 'kboard-first-real-estate')?></th>
						<th class="country"><?php echo __('Nationality', 'kboard-first-real-estate')?></th>
						<th class="subject"><?php echo __('Subject', 'kboard-first-real-estate')?></th>
						<th class="location"><?php echo esc_html__('Area', 'kboard-first-real-estate')?></th>
						<th class="apply-btn"></th>
					</tr>
					<tbody class="kboard-list"></tbody>
				</table>
				<div class="kboard-pagination">
					<div class="kboard-pagination-pages"></div>
				</div>
			</div>
		</div>
		<!-- 리스트 끝 -->
	</div>
	<?php endif?>

	

</div>

<?php if(kboard_mod() != 'document'):?>
<script>
var first_real_estate = {
    places:<?php echo wp_json_encode(\PSCORE\Directory\place_labels()); ?>,
    lang:<?php echo wp_json_encode((function_exists('pll_current_language') ? pll_current_language('slug') : substr(get_locale(),0,2)) === 'en' ? 'en' : 'ko'); ?>,
	board_id:'<?php echo intval($board->id)?>',
	request_uri:<?php echo wp_json_encode(admin_url('admin-ajax.php'))?>,
	kboard_mod:'<?php echo kboard_mod('list')?>',
	rpp:'<?php echo intval($board->page_rpp)?>',
	pageid:'<?php echo intval(kboard_pageid())?>',
	default_location:'<?php echo esc_js(kboard_first_real_estate_default_location($board))?>',
	default_zoom:'<?php echo esc_js(kboard_first_real_estate_default_zoom($board, 'list'))?>',
	skin_path: '<?php echo $skin_path?>',
	security:'<?php echo wp_create_nonce('kboard_first_real_estate_get_gps_list')?>'
	,geocode_security:'<?php echo wp_create_nonce('kboard_first_real_estate_geocode')?>'
	,geocode_url:<?php echo wp_json_encode(admin_url('admin-ajax.php'))?>
	,tile_url:'<?php echo esc_js(apply_filters('kboard_first_real_estate_tile_url', 'https://tile.openstreetmap.org/{z}/{x}/{y}.png', $board))?>'
	,tile_attribution:<?php echo wp_json_encode('&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors')?>
	,address_not_found:'<?php echo esc_js(__('Address could not be found.', 'kboard-first-real-estate'))?>'
}
var first_real_estate_list_lang = {
	number_of_teachers_matching:'<?php echo __('Number of teachers matching: ', 'kboard-first-real-estate')?>',
	number_of_students_matching:'<?php echo __('Number of students matching: ', 'kboard-first-real-estate')?>',
	people:'<?php echo __(' People', 'kboard-first-real-estate')?>',
	page:'<?php echo __('Page:', 'kboard-first-real-estate')?>'
}
</script>
<?php endif?>
<?php
wp_enqueue_script('jquery-touch-punch');
wp_enqueue_script('jquery-ui-slider');
wp_enqueue_script('kboard-first-real-estate-list', "{$skin_path}/list.js", array('jquery'), filemtime(__DIR__.'/list.js'), true);
kboard_first_real_estate_enqueue_leaflet($skin_path);
wp_enqueue_script('kboard-first-real-estate-map', "{$skin_path}/leaflet-map.js", array('jquery', 'kboard-first-real-estate-leaflet-cluster'), filemtime(__DIR__.'/leaflet-map.js'), true);
?>
