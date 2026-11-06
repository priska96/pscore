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
									<div class="kboard-first-real-estate-search-option subject subject english"><label><input type="checkbox" name="subject_name" value="쓰기" data-compare="equal" data-type="" data-name="subject_name" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('English (writing)', 'kboard-first-real-estate')?></span></label></div>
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
								<div class="kboard-first-real-estate-search-option-wrap">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Choose Area', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option">
										<label class="select-label" for="region_name1"><?php echo __('City/Province', 'kboard-first-real-estate')?></label>
										<select id="region_name1" name="region_name1" class="region" data-compare="equal" data-type="" data-name="region_name1" onchange="kboard_first_real_estate_sigoon('list')">
											<option value=""><?php echo __('Choose City/Province', 'kboard-first-real-estate')?></option>
											<?php foreach(kboard_first_real_estate_sido() as $sido): $sido_summary = kboard_first_real_estate_sido_summary($sido->lowestAdmCodeNm);?>
												<option value="<?php echo $sido_summary?>" data-code="<?php echo $sido->admCode?>"><?php echo $sido_summary?></option>
											<?php endforeach?>
										</select>
									</div>
									<div class="kboard-first-real-estate-search-option">
										<label class="select-label" for="region_name2"><?php echo __('Province/City/County', 'kboard-first-real-estate')?></label>
										<select id="region_name2" name="region_name2" class="region" data-compare="equal" data-type="" data-name="region_name2" onchange="kboard_first_real_estate_dong('list')">
											<option value=""><?php echo __('Choose Province/City/County', 'kboard-first-real-estate')?></option>
										</select>
									</div>
									<div class="kboard-first-real-estate-search-option">
										<label class="select-label" for="region_name3"><?php echo __('Town/Township/Neighborhood', 'kboard-first-real-estate')?></label>
										<select id="region_name3" name="region_name3" class="region" data-compare="equal" data-type="" data-name="region_name3">
											<option value=""><?php echo __('Choose Town/Township/Neighborhood', 'kboard-first-real-estate')?></option>
										</select>
									</div>
									<?php /*
									<?php foreach(kboard_first_real_estate_sido() as $sido): $sido_summary = kboard_first_real_estate_sido_summary($sido->lowestAdmCodeNm);?>
										<label onclick="kboard_first_real_estate_sigoon('<?php echo $sido->admCode?>', 'list')">
											<input type="radio" name="region_name1" value="<?php echo $sido_summary?>" data-compare="equal" data-type="" data-name="region_name1" class="custom-checkbox">
											<span class="CheckBox"></span>
											<span class="option-txt"><?php echo $sido_summary?></span>
										</label>
									<?php endforeach?>
									*/?>
									<!-- <div class="kboard-first-real-estate-search one-third">
										<div class="kboard-first-real-estate-search-option-title">시군구</div>
										<div class="kboard-first-real-estate-search-option-sigoon"></div>
									</div>
									<div class="kboard-first-real-estate-search one-third">
										<div class="kboard-first-real-estate-search-option-title">읍면동</div>
										<div class="kboard-first-real-estate-search-option-dong"></div>
									</div> -->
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
											<?php for($i=0; $i<=24; $i++):?>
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
									<div class="kboard-first-real-estate-search-option all"><label><input type="checkbox" name="member_student_teacher_age" value="무관" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('N/A', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="20대초반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Early 20s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="20대중반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Mid 20s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="20대후반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Late 20s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="30대초반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Early 30s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="30대중반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Mid 30s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="30대후반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Late 30s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="40대초반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Early 40s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="40대중반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Mid 40s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="40대후반" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Late 40s', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="본인보다 적은나이" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Younger than yourself', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_student_teacher_age" value="본인보다 많은나이" data-compare="equal" data-type="" data-name="member_student_teacher_age" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Older than yourself', 'kboard-first-real-estate')?></span></label></div>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Preferred Gender', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Preferred Gender', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option all"><label><input type="checkbox" name="member_teacher_student_sex" value="무관" data-compare="equal" data-type="" data-name="member_teacher_student_sex" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('N/A', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_teacher_student_sex" value="남" data-compare="equal" data-type="" data-name="member_teacher_student_sex" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Male', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_teacher_student_sex" value="여" data-compare="equal" data-type="" data-name="member_teacher_student_sex" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Female', 'kboard-first-real-estate')?></span></label></div>
								</div>
							</div>

							<div class="kboard-first-real-estate-target">
								<button type="button" class="kboard-first-real-estate-type"><?php echo __('Nationality', 'kboard-first-real-estate')?> <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-search-option-wrap nation">
									<div class="kboard-first-real-estate-search-option-title"><?php echo __('Nationality', 'kboard-first-real-estate')?></div>
									<div class="kboard-first-real-estate-search-option all"><label><input type="checkbox" name="member_nation" value="무관" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('N/A', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Uinted States of America" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('United States', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="United Kingdom" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('United Kingdom', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Canada" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Canada', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Australia" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Australia', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="New zealand" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('New Zealand', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Ireland" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Ireland', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="South Africa" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('South Africa', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Korea" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Korea', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Aruba" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Aruba', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Austria" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Austria', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Bahamas" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Bahamas', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Barbados" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Barbados', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Belgium" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Belgium', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Bermuda" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Bermuda', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Brazil" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Brazil', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Cayman Islands" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Cayman Islands', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Chile" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Chile', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="China" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('China', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Costa Rica" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Costa Rica', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Cyprus" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Cyprus', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Denmark" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Denmark', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Egypt" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Egypt', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Fiji" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Fiji', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Finland" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Finland', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="France" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('France', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Germany" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Germany', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Greece" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Greece', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Greenland" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Greenland', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Guam" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Guam', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Guatmale" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Guatmale', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Hong Kong" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Hong Kong', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Iceland" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Iceland', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Isreal" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Isreal', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Italy" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Italy', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Japan" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Japan', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Kuwait" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Kuwait', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Luxumbourg" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Luxumbourg', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Macau" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Macau', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Malawi" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Malawi', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Monaco" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Monaco', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="netherlands" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('netherlands', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Netherlands Antilles" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Netherlands Antilles', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="New Caledonia" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('New Caledonia', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Nor folk Island" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Nor folk Island', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Nor way" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Nor way', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Panama" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Panama', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Papua New Guinea" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Papua New Guinea', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Peru" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Peru', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Philippines" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Philippines', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Poland" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Poland', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Portugal" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Portugal', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Puerto Rico" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Puerto Rico', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Saudi Arabia" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Saudi Arabia', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Singapare" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Singapare', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Spain" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Spain', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Sweden" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Sweden', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Switzerland" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Switzerland', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Taiwan" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Taiwan', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Thailand" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Thailand', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Trinidad and Tobago" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Trinidad and Tobago', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Turkey" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Turkey', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="US Minor Outlying Islands" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('US Minor Outlying Islands', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="United Arab Emirates" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('United Arab Emirates', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Venezuela" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Venezuela', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Virgin Islands(U.S.)" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Virgin Islands(U.S.)', 'kboard-first-real-estate')?></span></label></div>
									<div class="kboard-first-real-estate-search-option subject"><label><input type="checkbox" name="member_nation" value="Other Not Shown" data-compare="equal" data-type="" data-name="member_nation" class="custom-checkbox"><span class="CheckBox"></span><span class="option-txt"><?php echo __('Other Not Shown', 'kboard-first-real-estate')?></span></label></div>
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
			</div>
			<div class="kboard-list-box">
				<table class="kboard-list-table">
					<tr>
						<th class="num"><?php echo __('Reg No.', 'kboard-first-real-estate')?></th>
						<th class="user_id"><?php echo __('ID', 'kboard-first-real-estate')?></th>
						<th class="sex"><?php echo __('Gender', 'kboard-first-real-estate')?></th>
						<th class="country"><?php echo __('Nationality', 'kboard-first-real-estate')?></th>
						<th class="subject"><?php echo __('Subject', 'kboard-first-real-estate')?></th>
						<th class="location"><?php echo __('Region', 'kboard-first-real-estate')?></th>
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

	<?php if($board->isWriter()):?>
	<!-- 버튼 시작 -->
	<div class="kboard-control">
		<a href="<?php echo $url->getContentEditor()?>" class="kboard-first-real-estate-button-small">
		<?php if($board->id == '1'):?>
		선생님 등록하기
		<?php elseif($board->id == '6'):?>
		학생 등록하기
		<?php else:?>
		등록하기
		<?php endif?>
		</a>
	</div>
	<!-- 버튼 끝 -->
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
wp_enqueue_script('kboard-first-real-estate-list', "{$skin_path}/list.js", array(), KBOARD_VERSION, true);
wp_enqueue_script('kboard-first-real-estate-marker-clusterer', "{$skin_path}/markerclusterer.js", array(), '1.0.3', true);
wp_enqueue_script('kboard-first-real-estate-script', "{$skin_path}/google-maps.js", array(), KBOARD_VERSION, true);
wp_enqueue_script('kboard-first-real-estate-google-maps', 'https://maps.googleapis.com/maps/api/js?key='.kboard_first_real_estate_google_maps_api_key($board).'&language='.get_locale().'&libraries=places&callback=kboard_first_real_estate_init_map', array(), KBOARD_VERSION, true);
?>
