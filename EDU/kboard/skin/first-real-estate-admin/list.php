<div id="kboard-first-real-estate-admin-list">
	<div class="kboard-first-real-estate-admin-search">
		<form method="get" action="<?php echo $url->toString()?>">
			<?php echo $url->set('pageid', '1')->set('target', '')->set('keyword', '')->set('mod', 'list')->toInput()?>

			<div class="kboard-first-real-estate-admin-target-wrap">
				<div class="kboard-first-real-estate-admin-title">
					<?php if($board->id == '1'):?>
					<a href="/?page_id=9" class="title-on">선생님 찾기</a>
					<a href="/?page_id=129" class="title-off">학생 찾기</a>
					<?php elseif($board->id == '6'):?>
					<a href="/?page_id=9" class="title-off">선생님 찾기</a>
					<a href="/?page_id=129" class="title-on">학생 찾기</a>
					<?php endif?>
				</div>
				<div class="kboard-first-real-estate-admin-header">
					<div class="kboard-search-wrap">
					<div class="kboard-search-row kboard-first-real-estat-filter">
						<div class="kboard-first-real-estat-filter">
							<?php
							$kboard_search_option = kboard_search_option();
							$subject_name = isset($kboard_search_option['subject_name']['value']) ? $kboard_search_option['subject_name']['value'] : array();
							$subject_name_english = array_intersect(array('회화', '문법', '읽기', '쓰기', '토익', '토플'), $subject_name);
							?>
							<div class="kboard-first-real-estate-admin-target">
								<button type="button" class="kboard-first-real-estate-admin-type<?php if($subject_name):?> active-button<?php endif?>">과목 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-admin-search-option-wrap">
									<input type="hidden" name="kboard_search_option[subject_name][key]" value="subject_name">
									<input type="hidden" name="kboard_search_option[subject_name][compare]" value="IN">
									<div class="kboard-first-real-estate-admin-search-option-title">과목종류</div>
									<div class="kboard-first-real-estate-admin-search-option all"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="무관" class="custom-checkbox<?php if(in_array('무관', $subject_name)):?> active<?php endif?>"<?php if(in_array('무관', $subject_name)):?> checked<?php endif?>><span class="CheckBox"></span><span class="option-txt">무관</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject main"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="영어" class="custom-checkbox<?php if(in_array('영어', $subject_name)):?> active<?php endif?>"<?php if(in_array('영어', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name) || $subject_name_english):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name) || $subject_name_english):?> disabled<?php endif?>"></span><span class="option-txt">영어</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject english"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="회화" class="custom-checkbox<?php if(in_array('회화', $subject_name)):?> active<?php endif?>"<?php if(in_array('회화', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">영어(회화)</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject english"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="문법" class="custom-checkbox<?php if(in_array('문법', $subject_name)):?> active<?php endif?>"<?php if(in_array('문법', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">영어(문법)</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject english"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="읽기" class="custom-checkbox<?php if(in_array('읽기', $subject_name)):?> active<?php endif?>"<?php if(in_array('읽기', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">영어(읽기)</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject subject english"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="쓰기" class="custom-checkbox<?php if(in_array('쓰기', $subject_name)):?> active<?php endif?>"<?php if(in_array('쓰기', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">영어(쓰기)</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject english"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="토익" class="custom-checkbox<?php if(in_array('토익', $subject_name)):?> active<?php endif?>"<?php if(in_array('토익', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">영어(토익)</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject english"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="토플" class="custom-checkbox<?php if(in_array('토플', $subject_name)):?> active<?php endif?>"<?php if(in_array('토플', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name) || in_array('영어', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">영어(토플)</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="과학" class="custom-checkbox<?php if(in_array('과학', $subject_name)):?> active<?php endif?>"<?php if(in_array('과학', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">과학</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="논술" class="custom-checkbox<?php if(in_array('논술', $subject_name)):?> active<?php endif?>"<?php if(in_array('논술', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">논술</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="컴퓨터" class="custom-checkbox<?php if(in_array('컴퓨터', $subject_name)):?> active<?php endif?>"<?php if(in_array('컴퓨터', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">컴퓨터</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="수학" class="custom-checkbox<?php if(in_array('수학', $subject_name)):?> active<?php endif?>"<?php if(in_array('수학', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">수학</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="국어" class="custom-checkbox<?php if(in_array('국어', $subject_name)):?> active<?php endif?>"<?php if(in_array('국어', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">국어</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="중국어" class="custom-checkbox<?php if(in_array('중국어', $subject_name)):?> active<?php endif?>"<?php if(in_array('중국어', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">중국어</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[subject_name][value][]" value="기타" class="custom-checkbox<?php if(in_array('기타', $subject_name)):?> active<?php endif?>"<?php if(in_array('기타', $subject_name)):?> checked<?php endif?><?php if(in_array('무관', $subject_name)):?> disabled<?php endif?> onchange="kboard_first_real_estate_admin_check_subject_etc(this)"><span class="CheckBox<?php if(in_array('무관', $subject_name)):?> disabled<?php endif?>"></span><span class="option-txt">기타</span></label></div>
								</div>
							</div>

							<?php
							$region_name1 = isset($kboard_search_option['region_name1']['value']) ? $kboard_search_option['region_name1']['value'] : array();
							$currrent_region_name = '';
							$region_name2 = isset($kboard_search_option['region_name2']['value']) ? $kboard_search_option['region_name2']['value'] : array();
							$currrent_region_name2 = '';
							$region_name3 = isset($kboard_search_option['region_name3']['value']) ? $kboard_search_option['region_name3']['value'] : array();
							?>
							<div class="kboard-first-real-estate-admin-target">
								<button type="button" class="kboard-first-real-estate-admin-type<?php if($region_name1):?> active-button<?php endif?>">지역 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-admin-search-option-wrap">
									<input type="hidden" name="kboard_search_option[region_name1][key]" value="region_name1">
									<input type="hidden" name="kboard_search_option[region_name1][compare]" value="=">
									<div class="kboard-first-real-estate-admin-search-option-title">지역선택</div>
									<div class="kboard-first-real-estate-admin-search-option">
										<label class="select-label" for="kboard_option_region_name1">시/도</label>
										<select id="kboard_option_region_name1" name="kboard_search_option[region_name1][value]" class="region" onchange="kboard_first_real_estate_admin_sigoon('list')">
											<option value="">시/도 선택</option>
											<?php foreach(kboard_first_real_estate_admin_sido() as $sido): $sido_summary = kboard_first_real_estate_admin_sido_summary($sido->lowestAdmCodeNm);?>
												<?php
												if($region_name1 == $sido_summary){
													$currrent_region_name = $sido->admCode;
												}
												?>
												<option value="<?php echo $sido_summary?>" data-code="<?php echo $sido->admCode?>" <?php if($region_name1 == $sido_summary):?> selected<?php endif?>><?php echo $sido_summary?></option>
											<?php endforeach?>
										</select>
									</div>
									<div class="kboard-first-real-estate-admin-search-option">
										<input type="hidden" name="kboard_search_option[region_name2][key]" value="region_name2">
										<input type="hidden" name="kboard_search_option[region_name2][compare]" value="=">
										<label class="select-label" for="kboard_option_region_name2">시군구</label>
										<select id="kboard_option_region_name2" name="kboard_search_option[region_name2][value]" class="region" onchange="kboard_first_real_estate_admin_dong('list')">
											<option value="">시군구 선택</option>
											<?php if($currrent_region_name):?>
												<?php foreach(kboard_first_real_estate_admin_sigoon($currrent_region_name) as $item):?>
													<?php
													if($region_name2 == $item->lowestAdmCodeNm){
														$currrent_region_name2 = $item->admCode;
													}
													?>
													<option value="<?php echo $item->lowestAdmCodeNm?>" data-code="<?php echo $item->admCode?>" <?php if($region_name2 == $item->lowestAdmCodeNm):?> selected<?php endif?>><?php echo $item->lowestAdmCodeNm?></option>
												<?php endforeach?>
											<?php endif?>
										</select>
									</div>
									<div class="kboard-first-real-estate-admin-search-option">
										<input type="hidden" name="kboard_search_option[region_name3][key]" value="region_name3">
										<input type="hidden" name="kboard_search_option[region_name3][compare]" value="=">
										<label class="select-label" for="kboard_option_region_name3">읍면동</label>
										<select id="kboard_option_region_name3" name="kboard_search_option[region_name3][value]" class="region">
											<option value="">읍면동 선택</option>
											<?php if($currrent_region_name2):?>
												<?php foreach(kboard_first_real_estate_admin_dong($currrent_region_name2) as $item):?>
													<?php
													if($region_name3 == $item->lowestAdmCodeNm){
														$currrent_region_name3 = $item->admCode;
													}
													?>
													<option value="<?php echo $item->lowestAdmCodeNm?>" data-code="<?php echo $item->admCode?>" <?php if($region_name3 == $item->lowestAdmCodeNm):?> selected<?php endif?>><?php echo $item->lowestAdmCodeNm?></option>
												<?php endforeach?>
											<?php endif?>
										</select>
									</div>
									<?php /*
									<?php foreach(kboard_first_real_estate_admin_sido() as $sido): $sido_summary = kboard_first_real_estate_admin_sido_summary($sido->lowestAdmCodeNm);?>
										<label onclick="kboard_first_real_estate_admin_sigoon('<?php echo $sido->admCode?>', 'list')">
											<input type="radio" name="region_name1" value="<?php echo $sido_summary?>" data-compare="equal" data-type="" data-name="region_name1" class="custom-checkbox">
											<span class="CheckBox"></span>
											<span class="option-txt"><?php echo $sido_summary?></span>
										</label>
									<?php endforeach?>
									*/?>
									<!-- <div class="kboard-first-real-estate-admin-search one-third">
										<div class="kboard-first-real-estate-admin-search-option-title">시군구</div>
										<div class="kboard-first-real-estate-admin-search-option-sigoon"></div>
									</div>
									<div class="kboard-first-real-estate-admin-search one-third">
										<div class="kboard-first-real-estate-admin-search-option-title">읍면동</div>
										<div class="kboard-first-real-estate-admin-search-option-dong"></div>
									</div> -->
								</div>
							</div>

							<?php
							$member_week = isset($kboard_search_option['member_week']['value']) ? $kboard_search_option['member_week']['value'] : array();
							?>
							<div class="kboard-first-real-estate-admin-target">
								<input type="hidden" name="kboard_search_option[member_week][key]" value="member_week">
								<input type="hidden" name="kboard_search_option[member_week][compare]" value="IN">
								<button type="button" class="kboard-first-real-estate-admin-type<?php if($member_week):?> active-button<?php endif?>">과외가능요일 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-admin-search-option-wrap">
									<div class="kboard-first-real-estate-admin-search-option-title">과외가능요일</div>
									<div class="kboard-first-real-estate-admin-search-option all"><label><input type="checkbox" name="kboard_search_option[member_week][value][]" value="무관" class="custom-checkbox<?php if(in_array('무관', $member_week)):?> active<?php endif?>"<?php if(in_array('무관', $member_week)):?> checked<?php endif?>><span class="CheckBox"></span><span class="option-txt">무관</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_week][value][]" value="월요일" class="custom-checkbox<?php if(in_array('월요일', $member_week)):?> active<?php endif?>"<?php if(in_array('월요일', $member_week)):?> checked<?php endif?><?php if(in_array('무관', $member_week)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_week)):?> disabled<?php endif?>"></span><span class="option-txt">월요일</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_week][value][]" value="화요일" class="custom-checkbox<?php if(in_array('화요일', $member_week)):?> active<?php endif?>"<?php if(in_array('화요일', $member_week)):?> checked<?php endif?><?php if(in_array('무관', $member_week)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_week)):?> disabled<?php endif?>"></span><span class="option-txt">화요일</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_week][value][]" value="수요일" class="custom-checkbox<?php if(in_array('수요일', $member_week)):?> active<?php endif?>"<?php if(in_array('수요일', $member_week)):?> checked<?php endif?><?php if(in_array('무관', $member_week)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_week)):?> disabled<?php endif?>"></span><span class="option-txt">수요일</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_week][value][]" value="목요일" class="custom-checkbox<?php if(in_array('목요일', $member_week)):?> active<?php endif?>"<?php if(in_array('목요일', $member_week)):?> checked<?php endif?><?php if(in_array('무관', $member_week)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_week)):?> disabled<?php endif?>"></span><span class="option-txt">목요일</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_week][value][]" value="금요일" class="custom-checkbox<?php if(in_array('금요일', $member_week)):?> active<?php endif?>"<?php if(in_array('금요일', $member_week)):?> checked<?php endif?><?php if(in_array('무관', $member_week)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_week)):?> disabled<?php endif?>"></span><span class="option-txt">금요일</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_week][value][]" value="토요일" class="custom-checkbox<?php if(in_array('토요일', $member_week)):?> active<?php endif?>"<?php if(in_array('토요일', $member_week)):?> checked<?php endif?><?php if(in_array('무관', $member_week)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_week)):?> disabled<?php endif?>"></span><span class="option-txt">토요일</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_week][value][]" value="일요일" class="custom-checkbox<?php if(in_array('일요일', $member_week)):?> active<?php endif?>"<?php if(in_array('일요일', $member_week)):?> checked<?php endif?><?php if(in_array('무관', $member_week)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_week)):?> disabled<?php endif?>"></span><span class="option-txt">일요일</span></label></div>
								</div>
							</div>

							<?php
							$member_lesson_start = isset($kboard_search_option['member_lesson_start']['value']) ? $kboard_search_option['member_lesson_start']['value'] : array();
							$member_lesson_end = isset($kboard_search_option['member_lesson_end']['value']) ? $kboard_search_option['member_lesson_end']['value'] : array();
							?>
							<div class="kboard-first-real-estate-admin-target">
								<input type="hidden" name="kboard_search_option[member_lesson_start][key]" value="member_lesson_start">
								<input type="hidden" name="kboard_search_option[member_lesson_start][compare]" value="=">
								<input type="hidden" name="kboard_search_option[member_lesson_end][key]" value="member_lesson_end">
								<input type="hidden" name="kboard_search_option[member_lesson_end][compare]" value="=">
								<button type="button" class="kboard-first-real-estate-admin-type<?php if($member_lesson_start):?> active-button<?php endif?>">과외가능시간 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-admin-search-option-wrap half">
									<div class="kboard-first-real-estate-admin-search-option-title">과외가능시간</div>
									<div class="kboard-first-real-estate-admin-search-option">
										<label class="select-label" for="member_lesson_start">시작 시간</label>
										<select id="member_lesson_start" name="kboard_search_option[member_lesson_start][value]" class="member-lesson">
											<option value="">무관</option>
											<?php for($i=0; $i<=24; $i++):?>
											<option value="<?php echo sprintf('%02d', $i)?>"<?php if($member_lesson_start == sprintf('%02d', $i)):?> selected<?php endif?>><?php echo sprintf('%02d', $i)?></option>
											<?php endfor?>
										</select>
									</div>
									<div class="kboard-first-real-estate-admin-search-option">
										<label class="select-label" for="member_lesson_end">종료 시간</label>
										<select id="member_lesson_start" name="kboard_search_option[member_lesson_end][value]" class="member-lesson">
											<option value="">무관</option>
											<?php for($i=0; $i<=24; $i++):?>
											<option value="<?php echo sprintf('%02d', $i)?>"<?php if($member_lesson_end == sprintf('%02d', $i)):?> selected<?php endif?>><?php echo sprintf('%02d', $i)?></option>
											<?php endfor?>
										</select>
									</div>
								</div>
							</div>

							<?php
							$member_student_teacher_age = isset($kboard_search_option['member_student_teacher_age']['value']) ? $kboard_search_option['member_student_teacher_age']['value'] : array();
							?>
							<div class="kboard-first-real-estate-admin-target">
								<input type="hidden" name="kboard_search_option[member_student_teacher_age][key]" value="member_student_teacher_age">
								<input type="hidden" name="kboard_search_option[member_student_teacher_age][compare]" value="IN">
								<button type="button" class="kboard-first-real-estate-admin-type<?php if($member_student_teacher_age):?> active-button<?php endif?>">희망대상나이 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-admin-search-option-wrap">
									<div class="kboard-first-real-estate-admin-search-option-title">희망대상나이</div>
									<div class="kboard-first-real-estate-admin-search-option all"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="무관" class="custom-checkbox<?php if(in_array('무관', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('무관', $member_student_teacher_age)):?> checked<?php endif?>><span class="CheckBox"></span><span class="option-txt">무관</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="20대초반" class="custom-checkbox<?php if(in_array('20대초반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('20대초반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">20대초반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="20대중반" class="custom-checkbox<?php if(in_array('20대중반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('20대중반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">20대중반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="20대후반" class="custom-checkbox<?php if(in_array('20대후반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('20대후반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">20대후반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="30대초반" class="custom-checkbox<?php if(in_array('30대초반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('30대초반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">30대초반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="30대중반" class="custom-checkbox<?php if(in_array('30대중반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('30대중반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">30대중반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="30대후반" class="custom-checkbox<?php if(in_array('30대후반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('30대후반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">30대후반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="40대초반" class="custom-checkbox<?php if(in_array('40대초반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('40대초반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">40대초반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="40대중반" class="custom-checkbox<?php if(in_array('40대중반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('40대중반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">40대중반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="40대후반" class="custom-checkbox<?php if(in_array('40대후반', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('40대후반', $member_student_teacher_age)):?> checked<?php endif?><?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_student_teacher_age)):?> disabled<?php endif?>"></span><span class="option-txt">40대후반</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="본인보다 적은나이" class="custom-checkbox<?php if(in_array('본인보다 적은나이', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('본인보다 적은나이', $member_student_teacher_age)):?> checked<?php endif?>><span class="CheckBox"></span><span class="option-txt">본인보다 적은나이</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_student_teacher_age][value][]" value="본인보다 많은나이" class="custom-checkbox<?php if(in_array('본인보다 많은나이', $member_student_teacher_age)):?> active<?php endif?>"<?php if(in_array('본인보다 많은나이', $member_student_teacher_age)):?> checked<?php endif?>><span class="CheckBox"></span><span class="option-txt">본인보다 많은나이</span></label></div>
								</div>
							</div>

							<?php
							$member_teacher_student_sex = isset($kboard_search_option['member_teacher_student_sex']['value']) ? $kboard_search_option['member_teacher_student_sex']['value'] : array();
							?>
							<div class="kboard-first-real-estate-admin-target">
								<input type="hidden" name="kboard_search_option[member_teacher_student_sex][key]" value="member_teacher_student_sex">
								<input type="hidden" name="kboard_search_option[member_teacher_student_sex][compare]" value="IN">
								<button type="button" class="kboard-first-real-estate-admin-type<?php if($member_teacher_student_sex):?> active-button<?php endif?>">희망대상성별 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-admin-search-option-wrap">
									<div class="kboard-first-real-estate-admin-search-option-title">희망대상성별</div>
									<div class="kboard-first-real-estate-admin-search-option all"><label><input type="checkbox" name="kboard_search_option[member_teacher_student_sex][value][]" value="무관" class="custom-checkbox<?php if(in_array('무관', $member_teacher_student_sex)):?> active<?php endif?>"<?php if(in_array('무관', $member_teacher_student_sex)):?> checked<?php endif?>><span class="CheckBox"></span><span class="option-txt">무관</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_teacher_student_sex][value][]" value="남" class="custom-checkbox<?php if(in_array('남', $member_teacher_student_sex)):?> active<?php endif?>"<?php if(in_array('남', $member_teacher_student_sex)):?> checked<?php endif?><?php if(in_array('무관', $member_teacher_student_sex)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_teacher_student_sex)):?> disabled<?php endif?>"></span><span class="option-txt">남</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_teacher_student_sex][value][]" value="여" class="custom-checkbox<?php if(in_array('여', $member_teacher_student_sex)):?> active<?php endif?>"<?php if(in_array('여', $member_teacher_student_sex)):?> checked<?php endif?><?php if(in_array('무관', $member_teacher_student_sex)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_teacher_student_sex)):?> disabled<?php endif?>"></span><span class="option-txt">여</span></label></div>
								</div>
							</div>

							<?php
							$member_nation = isset($kboard_search_option['member_nation']['value']) ? $kboard_search_option['member_nation']['value'] : array();
							?>
							<div class="kboard-first-real-estate-admin-target">
								<input type="hidden" name="kboard_search_option[member_nation][key]" value="member_nation">
								<input type="hidden" name="kboard_search_option[member_nation][compare]" value="IN">
								<button type="button" class="kboard-first-real-estate-admin-type<?php if($member_nation):?> active-button<?php endif?>">국적 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-admin-search-option-wrap nation">
									<div class="kboard-first-real-estate-admin-search-option-title">국적</div>
									<div class="kboard-first-real-estate-admin-search-option all"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="무관" class="custom-checkbox<?php if(in_array('무관', $member_nation)):?> active<?php endif?>"<?php if(in_array('무관', $member_nation)):?> checked<?php endif?>><span class="CheckBox"></span><span class="option-txt">무관</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Uinted States of America" class="custom-checkbox<?php if(in_array('Uinted States of America', $member_nation)):?> active<?php endif?>"<?php if(in_array('Uinted States of America', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">미국</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="United Kingdom" class="custom-checkbox<?php if(in_array('United Kingdom', $member_nation)):?> active<?php endif?>"<?php if(in_array('United Kingdom', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">영국</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Canada" class="custom-checkbox<?php if(in_array('Canada', $member_nation)):?> active<?php endif?>"<?php if(in_array('Canada', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">캐나다</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Australia" class="custom-checkbox<?php if(in_array('Australia', $member_nation)):?> active<?php endif?>"<?php if(in_array('Australia', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">호주</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="New zealand" class="custom-checkbox<?php if(in_array('New zealand', $member_nation)):?> active<?php endif?>"<?php if(in_array('New zealand', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">뉴질랜드</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Ireland" class="custom-checkbox<?php if(in_array('Ireland', $member_nation)):?> active<?php endif?>"<?php if(in_array('Ireland', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">아일랜드</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="South Africa" class="custom-checkbox<?php if(in_array('South Africa', $member_nation)):?> active<?php endif?>"<?php if(in_array('South Africa', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">남아프리카 공화국</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Korea" class="custom-checkbox<?php if(in_array('Korea', $member_nation)):?> active<?php endif?>"<?php if(in_array('Korea', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">대한민국</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Aruba" class="custom-checkbox<?php if(in_array('Aruba', $member_nation)):?> active<?php endif?>"<?php if(in_array('Aruba', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">아루바섬</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Austria" class="custom-checkbox<?php if(in_array('Austria', $member_nation)):?> active<?php endif?>"<?php if(in_array('Austria', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">오스트리아</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Bahamas" class="custom-checkbox<?php if(in_array('Bahamas', $member_nation)):?> active<?php endif?>"<?php if(in_array('Bahamas', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">바하마</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Barbados" class="custom-checkbox<?php if(in_array('Barbados', $member_nation)):?> active<?php endif?>"<?php if(in_array('Barbados', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">바베이도스</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Belgium" class="custom-checkbox<?php if(in_array('Belgium', $member_nation)):?> active<?php endif?>"<?php if(in_array('Belgium', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">벨기에</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Bermuda" class="custom-checkbox<?php if(in_array('Bermuda', $member_nation)):?> active<?php endif?>"<?php if(in_array('Bermuda', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">버뮤다</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Brazil" class="custom-checkbox<?php if(in_array('Brazil', $member_nation)):?> active<?php endif?>"<?php if(in_array('Brazil', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">브라질</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Cayman Islands" class="custom-checkbox<?php if(in_array('Cayman Islands', $member_nation)):?> active<?php endif?>"<?php if(in_array('Cayman Islands', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">케이맨 제도</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Chile" class="custom-checkbox<?php if(in_array('Chile', $member_nation)):?> active<?php endif?>"<?php if(in_array('Chile', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">칠레</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="China" class="custom-checkbox<?php if(in_array('China', $member_nation)):?> active<?php endif?>"<?php if(in_array('China', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">중국</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Costa Rica" class="custom-checkbox<?php if(in_array('Costa Rica', $member_nation)):?> active<?php endif?>"<?php if(in_array('Costa Rica', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">코스타리카</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Cyprus" class="custom-checkbox<?php if(in_array('Cyprus', $member_nation)):?> active<?php endif?>"<?php if(in_array('Cyprus', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">키프로스</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Denmark" class="custom-checkbox<?php if(in_array('Denmark', $member_nation)):?> active<?php endif?>"<?php if(in_array('Denmark', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">덴마크</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Egypt" class="custom-checkbox<?php if(in_array('Egypt', $member_nation)):?> active<?php endif?>"<?php if(in_array('Egypt', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">이집트</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Fiji" class="custom-checkbox<?php if(in_array('Fiji', $member_nation)):?> active<?php endif?>"<?php if(in_array('Fiji', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">피지</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Finland" class="custom-checkbox<?php if(in_array('Finland', $member_nation)):?> active<?php endif?>"<?php if(in_array('Finland', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">핀란드</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="France" class="custom-checkbox<?php if(in_array('France', $member_nation)):?> active<?php endif?>"<?php if(in_array('France', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">프랑스</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Germany" class="custom-checkbox<?php if(in_array('Germany', $member_nation)):?> active<?php endif?>"<?php if(in_array('Germany', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">독일</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Greece" class="custom-checkbox<?php if(in_array('Greece', $member_nation)):?> active<?php endif?>"<?php if(in_array('Greece', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">그리스</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Greenland" class="custom-checkbox<?php if(in_array('Greenland', $member_nation)):?> active<?php endif?>"<?php if(in_array('Greenland', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">그린란드</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Guam" class="custom-checkbox<?php if(in_array('Guam', $member_nation)):?> active<?php endif?>"<?php if(in_array('Guam', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">괌</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Guatmale" class="custom-checkbox<?php if(in_array('Guatmale', $member_nation)):?> active<?php endif?>"<?php if(in_array('Guatmale', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">과테말라</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Hong Kong" class="custom-checkbox<?php if(in_array('Hong Kong', $member_nation)):?> active<?php endif?>"<?php if(in_array('Hong Kong', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">홍콩</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Iceland" class="custom-checkbox<?php if(in_array('Iceland', $member_nation)):?> active<?php endif?>"<?php if(in_array('Iceland', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">아이슬란드</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Isreal" class="custom-checkbox<?php if(in_array('Isreal', $member_nation)):?> active<?php endif?>"<?php if(in_array('Isreal', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">이스라엘</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Italy" class="custom-checkbox<?php if(in_array('Italy', $member_nation)):?> active<?php endif?>"<?php if(in_array('Italy', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">이탈리아</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Japan" class="custom-checkbox<?php if(in_array('Japan', $member_nation)):?> active<?php endif?>"<?php if(in_array('Japan', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">일본</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Kuwait" class="custom-checkbox<?php if(in_array('Kuwait', $member_nation)):?> active<?php endif?>"<?php if(in_array('Kuwait', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">쿠웨이트</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Luxumbourg" class="custom-checkbox<?php if(in_array('Luxumbourg', $member_nation)):?> active<?php endif?>"<?php if(in_array('Luxumbourg', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">룩셈부르크</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Macau" class="custom-checkbox<?php if(in_array('Macau', $member_nation)):?> active<?php endif?>"<?php if(in_array('Macau', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">마카오</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Malawi" class="custom-checkbox<?php if(in_array('Malawi', $member_nation)):?> active<?php endif?>"<?php if(in_array('Malawi', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">말라위</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Monaco" class="custom-checkbox<?php if(in_array('Monaco', $member_nation)):?> active<?php endif?>"<?php if(in_array('Monaco', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">모나코</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="netherlands" class="custom-checkbox<?php if(in_array('netherlands', $member_nation)):?> active<?php endif?>"<?php if(in_array('netherlands', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">네덜란드</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Netherlands Antilles" class="custom-checkbox<?php if(in_array('Netherlands Antilles', $member_nation)):?> active<?php endif?>"<?php if(in_array('Netherlands Antilles', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">네덜란드령 안틸 제도</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="New Caledonia" class="custom-checkbox<?php if(in_array('New Caledonia', $member_nation)):?> active<?php endif?>"<?php if(in_array('New Caledonia', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">뉴칼레도니아</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Nor folk Island" class="custom-checkbox<?php if(in_array('Nor folk Island', $member_nation)):?> active<?php endif?>"<?php if(in_array('Nor folk Island', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">노퍽 섬</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Nor way" class="custom-checkbox<?php if(in_array('Nor way', $member_nation)):?> active<?php endif?>"<?php if(in_array('Nor way', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">노르웨이</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Panama" class="custom-checkbox<?php if(in_array('Panama', $member_nation)):?> active<?php endif?>"<?php if(in_array('Panama', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">파나마</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Papua New Guinea" class="custom-checkbox<?php if(in_array('Papua New Guinea', $member_nation)):?> active<?php endif?>"<?php if(in_array('Papua New Guinea', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">파푸아뉴기니</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Peru" class="custom-checkbox<?php if(in_array('Peru', $member_nation)):?> active<?php endif?>"<?php if(in_array('Peru', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">페루</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Philippines" class="custom-checkbox<?php if(in_array('Philippines', $member_nation)):?> active<?php endif?>"<?php if(in_array('Philippines', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">필리핀</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Poland" class="custom-checkbox<?php if(in_array('Poland', $member_nation)):?> active<?php endif?>"<?php if(in_array('Poland', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">폴란드</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Portugal" class="custom-checkbox<?php if(in_array('Portugal', $member_nation)):?> active<?php endif?>"<?php if(in_array('Portugal', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">포르투갈</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Puerto Rico" class="custom-checkbox<?php if(in_array('Puerto Rico', $member_nation)):?> active<?php endif?>"<?php if(in_array('Puerto Rico', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">푸에르토리코</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Saudi Arabia" class="custom-checkbox<?php if(in_array('Saudi Arabia', $member_nation)):?> active<?php endif?>"<?php if(in_array('Saudi Arabia', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">사우디 아라비아</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Singapare" class="custom-checkbox<?php if(in_array('Singapare', $member_nation)):?> active<?php endif?>"<?php if(in_array('Singapare', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">싱가포르</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Spain" class="custom-checkbox<?php if(in_array('Spain', $member_nation)):?> active<?php endif?>"<?php if(in_array('Spain', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">스페인</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Sweden" class="custom-checkbox<?php if(in_array('Sweden', $member_nation)):?> active<?php endif?>"<?php if(in_array('Sweden', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">스웨덴</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Switzerland" class="custom-checkbox<?php if(in_array('Switzerland', $member_nation)):?> active<?php endif?>"<?php if(in_array('Switzerland', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">스위스</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Taiwan" class="custom-checkbox<?php if(in_array('Taiwan', $member_nation)):?> active<?php endif?>"<?php if(in_array('Taiwan', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">대만</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Thailand" class="custom-checkbox<?php if(in_array('Thailand', $member_nation)):?> active<?php endif?>"<?php if(in_array('Thailand', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">태국</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Trinidad and Tobago" class="custom-checkbox<?php if(in_array('Trinidad and Tobago', $member_nation)):?> active<?php endif?>"<?php if(in_array('Trinidad and Tobago', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">트리니다드토바고</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Turkey" class="custom-checkbox<?php if(in_array('Turkey', $member_nation)):?> active<?php endif?>"<?php if(in_array('Turkey', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">터키</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="US Minor Outlying Islands" class="custom-checkbox<?php if(in_array('US Minor Outlying Islands', $member_nation)):?> active<?php endif?>"<?php if(in_array('US Minor Outlying Islands', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">미국령 제도</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="United Arab Emirates" class="custom-checkbox<?php if(in_array('United Arab Emirates', $member_nation)):?> active<?php endif?>"<?php if(in_array('United Arab Emirates', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">아랍 에미리트 연합국</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Venezuela" class="custom-checkbox<?php if(in_array('Venezuela', $member_nation)):?> active<?php endif?>"<?php if(in_array('Venezuela', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">베네수엘라</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Virgin Islands(U.S.)" class="custom-checkbox<?php if(in_array('Virgin Islands(U.S.)', $member_nation)):?> active<?php endif?>"<?php if(in_array('Virgin Islands(U.S.)', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">미국령 버진 제도</span></label></div>
									<div class="kboard-first-real-estate-admin-search-option subject"><label><input type="checkbox" name="kboard_search_option[member_nation][value][]" value="Other Not Shown" class="custom-checkbox<?php if(in_array('Other Not Shown', $member_nation)):?> active<?php endif?>"<?php if(in_array('Other Not Shown', $member_nation)):?> checked<?php endif?><?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>><span class="CheckBox<?php if(in_array('무관', $member_nation)):?> disabled<?php endif?>"></span><span class="option-txt">기타</span></label></div>
								</div>
							</div>

							<?php
							$user_login = isset($kboard_search_option['user_login']['value']) ? $kboard_search_option['user_login']['value'] : '';
							?>
							<div class="kboard-first-real-estate-admin-target">
								<input type="hidden" name="kboard_search_option[user_login][key]" value="user_login">
								<input type="hidden" name="kboard_search_option[user_login][compare]" value="LIKE">
								<input type="hidden" name="kboard_search_option[user_login][wildcard]" value="both">
								<button type="button" class="kboard-first-real-estate-admin-type<?php if($user_login):?> active-button<?php endif?>">아이디 찾기 <span class="kboard-spread"><i class="fas fa-chevron-down"></i></span></button>
								<div class="kboard-first-real-estate-admin-search-option-wrap find-id">
									<div class="kboard-first-real-estate-admin-search-option-title">아이디 찾기</div>
									<div class="kboard-first-real-estate-admin-search-option all"><input type="text" name="kboard_search_option[user_login][value]" class="text-input" value="<?php echo $user_login?>"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="kboard-search-row">
						<div class="kboard-search">
							<?php /*
							<input type="text" name="keyword" value="<?php echo kboard_first_real_estate_admin_keyword()?>" placeholder="예) 서울 중구 태평로2가" autocomplete="off">
							<button type="button" class="kboard-first-real-estate-admin-search-option-button" onclick="kboard_real_esate_admin_search_option_toggle(this)"><img src="<?php echo $skin_path?>/images/toggle-switch.png"/></button>
							*/?>
						</div>
						<div class="kboard-first-real-estate-admin-reset">
							<button type="button" class="kboard-first-real-estate-admin-search-button" onclick="kboard_real_esate_admin_search_option_execute(this.form)">검색하기</button>
							<button type="button" class="kboard-first-real-estate-admin-reset-button" onclick="kboard_real_esate_admin_search_option_reset(this.form, '<?php echo site_url('?page_id=2640')?>')">검색 초기화</button>
						</div>
					</div>
				</div>
				</div>
			</div>
		</form>
	</div>

	<div id="kboard-first-real-estate-admin-wrap" style="display:block">
		<?php if(current_user_can('manage_options') && function_exists('PSCORE\\plan')): ?>
        <p><a class="button button-primary" target="_top" href="<?php echo esc_url(admin_url('edit.php?post_type=pscore_matching&page=pscore-pairing')); ?>"><?php echo esc_html(\PSCORE\tr('Match planner','매칭 추천')); ?></a></p>
        <?php endif; ?>
        <?php if(current_user_can('manage_kboard')): ?>
        <div id="kboard-first-real-estate-admin-canvas" style="height:320px;position:relative;width:100%"></div>
        <?php endif; ?>
		<div class="kboard-list-wrap" style="display:block;width:100%">
			<div class="kboard-list-header">
				<div class="kboard-total-count">
				<?php if($board->id == '10'):?>
				매칭중인 선생님 수
				<?php elseif($board->id == '11'):?>
				매칭중인 학생 수
				<?php else:?>
				게시글 수
				<?php endif?>
				<?php echo $list->total?>
				</div>
				<div class="kboard-page">
				<?php if($list->total):?>
				페이지: <?php echo $list->page?>/<?php echo ceil($list->total/$list->rpp)?>페이지
				<?php endif?>
				</div>
			</div>
			<div class="kboard-list-box">
				<table class="kboard-list-table">
					<tr>
						<th class="num">등록번호</th>
						<th class="user_id">아이디</th>
						<th class="sex">성별</th>
						<th class="country">국적</th>
						<th class="subject">과목</th>
						<th class="location">지역</th>
						<?php if($board->isAdmin()):?>
						<th class="apply-btn"></th>
						<?php endif?>
					</tr>
					<tbody class="kboard-list">
					<?php while($content = $list->hasNext()):?>
						<?php include 'list1.php'?>
					<?php endwhile?>
					</tbody>
				</table>
				<div class="kboard-pagination">
					<div class="kboard-pagination-pages">
						<?php echo kboard_pagination($list->page, $list->total, $list->rpp)?>
					</div>
				</div>
			</div>
		</div>
		<!-- 리스트 끝 -->
	</div>

	<?php if($board->isWriter()):?>
	<!-- 버튼 시작 -->
	<div class="kboard-control">
		<a href="<?php echo $url->getContentEditor()?>" class="kboard-first-real-estate-admin-button-small">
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
	request_uri:<?php echo wp_json_encode(admin_url('admin-ajax.php'))?>,
	kboard_mod:'<?php echo kboard_mod('list')?>',
	rpp:'<?php echo intval($board->page_rpp)?>',
	pageid:'<?php echo intval(kboard_pageid())?>',
	default_location:'<?php echo esc_js(kboard_first_real_estate_admin_default_location($board))?>',
	default_zoom:'<?php echo esc_js(kboard_first_real_estate_admin_default_zoom($board, 'list'))?>',
	skin_path: '<?php echo $skin_path?>',
	security:'<?php echo wp_create_nonce('kboard_first_real_estate_admin_get_gps_list')?>'
	,gps_action:'kboard_first_real_estate_admin_get_gps_list'
	,geocode_action:'kboard_first_real_estate_admin_geocode'
	,geocode_security:'<?php echo wp_create_nonce('kboard_first_real_estate_admin_geocode')?>'
	,geocode_url:<?php echo wp_json_encode(admin_url('admin-ajax.php'))?>
	,tile_url:'<?php echo esc_js(apply_filters('kboard_first_real_estate_tile_url', 'https://tile.openstreetmap.org/{z}/{x}/{y}.png', $board))?>'
	,tile_attribution:<?php echo wp_json_encode('&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors')?>
	,address_not_found:'<?php echo esc_js(__('Address could not be found.', 'kboard-first-real-estate-admin'))?>'
}
</script>
<?php endif?>
<?php
wp_enqueue_script('jquery-touch-punch');
wp_enqueue_script('jquery-ui-slider');
wp_enqueue_script('kboard-first-real-estate-admin-list', "{$skin_path}/list.js", array(), KBOARD_VERSION, true);
kboard_first_real_estate_admin_enqueue_leaflet($skin_path);
wp_enqueue_script('kboard-first-real-estate-admin-map', "{$skin_path}/leaflet-map.js", array('jquery', 'kboard-first-real-estate-admin-leaflet-cluster'), filemtime(__DIR__.'/leaflet-map.js'), true);
?>
