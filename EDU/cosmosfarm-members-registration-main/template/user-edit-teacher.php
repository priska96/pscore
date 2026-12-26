<div class="contactPara">
	<div class="smTit">
		<h2 class="smIco03"><?php echo __('Teacher Infomation', 'cosmosfarm-members-registration-main')?></h2>
	</div>
	<ul class="globalFormList type1">
		<li class="input-text short">
			<label><?php echo __('Preferred Student', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<span class="txt tit-txt"><?php echo __('Gender', 'cosmosfarm-members-registration-main')?></span>
				<select name="member_teacher_student_sex" id="member_teacher_student_sex" class="dropdown">
					<option value="무관"<?php if($user->member_teacher_student_sex == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="남"<?php if($user->member_teacher_student_sex == '남'):?> selected<?php endif?>><?php echo __('Male', 'cosmosfarm-members-registration-main')?></option>
					<option value="여"<?php if($user->member_teacher_student_sex == '여'):?> selected<?php endif?>><?php echo __('Female', 'cosmosfarm-members-registration-main')?></option>
				</select>
				<span class="txt tit-txt"><?php echo __('Level', 'cosmosfarm-members-registration-main')?></span>
				<select name="member_teacher_student_level" id="member_teacher_student_level" class="dropdown">
					<option value="무관"<?php if($user->member_teacher_student_level == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_teacher_student_level == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_teacher_student_level == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_teacher_student_level == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				<span class="txt tit-txt"><?php echo __('Age', 'cosmosfarm-members-registration-main')?></span>
				<select name="member_teacher_student_age" id="member_teacher_student_age" class="dropdown">
					<option value="무관"<?php if($user->member_teacher_student_age == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="20대초반"<?php if($user->member_teacher_student_age == '20대초반'):?> selected<?php endif?>><?php echo __('Early 20s', 'cosmosfarm-members-registration-main')?></option>
					<option value="20대중반"<?php if($user->member_teacher_student_age == '20대중반'):?> selected<?php endif?>><?php echo __('Mid 20s', 'cosmosfarm-members-registration-main')?></option>
					<option value="20대후반"<?php if($user->member_teacher_student_age == '20대후반'):?> selected<?php endif?>><?php echo __('Late 20s', 'cosmosfarm-members-registration-main')?></option>
					<option value="30대초반"<?php if($user->member_teacher_student_age == '30대초반'):?> selected<?php endif?>><?php echo __('Early 30s', 'cosmosfarm-members-registration-main')?></option>
					<option value="30대중반"<?php if($user->member_teacher_student_age == '30대중반'):?> selected<?php endif?>><?php echo __('Mid 30s', 'cosmosfarm-members-registration-main')?></option>
					<option value="30대후반"<?php if($user->member_teacher_student_age == '30대후반'):?> selected<?php endif?>><?php echo __('Late 30s', 'cosmosfarm-members-registration-main')?></option>
					<option value="40대초반"<?php if($user->member_teacher_student_age == '40대초반'):?> selected<?php endif?>><?php echo __('Early 40s', 'cosmosfarm-members-registration-main')?></option>
					<option value="40대중반"<?php if($user->member_teacher_student_age == '40대중반'):?> selected<?php endif?>><?php echo __('Mid 40s', 'cosmosfarm-members-registration-main')?></option>
					<option value="40대후반이상"<?php if($user->member_teacher_student_age == '40대후반이상'):?> selected<?php endif?>><?php echo __('Late 40s', 'cosmosfarm-members-registration-main')?></option>
					<option value="본인보다 적은나이"<?php if($user->member_teacher_student_age == '본인보다 적은나이'):?> selected<?php endif?>><?php echo __('Younger than yourself', 'cosmosfarm-members-registration-main')?></option>
					<option value="본인보다 많은나이"<?php if($user->member_teacher_student_age == '본인보다 많은나이'):?> selected<?php endif?>><?php echo __('Older than yourself', 'cosmosfarm-members-registration-main')?></option>
				</select>
			</div>
		</li>
		<li class="input-text">
			<label for=""><?php echo __('Education availability period', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<label for="member_teacher_period" id=""><input type="checkbox" name="member_teacher_period[]" id="" value="2개월"<?php if(in_array('2개월', $member_teacher_period)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('2month', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label for="member_teacher_period" id=""><input type="checkbox" name="member_teacher_period[]" id="" value="4개월"<?php if(in_array('4개월', $member_teacher_period)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('4month', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label for="member_teacher_period" id=""><input type="checkbox" name="member_teacher_period[]" id="" value="6개월"<?php if(in_array('6개월', $member_teacher_period)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('6month', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label for="member_teacher_period" id=""><input type="checkbox" name="member_teacher_period[]" id="" value="6개월 이상"<?php if(in_array('6개월 이상', $member_teacher_period)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('More than 6month', 'cosmosfarm-members-registration-main')?></span></label>
			</div>
		</li>
		<li class="input-text wide">
			<label for="member_nation"><?php echo __('Nationality', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<select name="member_nation" id="member_nation" class="dropdown">
					<option value=""><?php echo __('Choose', 'cosmosfarm-members-registration-main')?></option>
					<option value="United States"<?php if($user->member_nation == 'United States'):?> selected<?php endif?>><?php echo __('United States', 'cosmosfarm-members-registration-main')?></option>
					<option value="United Kingdom"<?php if($user->member_nation == 'United Kingdom'):?> selected<?php endif?>><?php echo __('United Kingdom', 'cosmosfarm-members-registration-main')?></option>
					<option value="Canada"<?php if($user->member_nation == 'Canada'):?> selected<?php endif?>><?php echo __('Canada', 'cosmosfarm-members-registration-main')?></option>
					<option value="Australia"<?php if($user->member_nation == 'Australia'):?> selected<?php endif?>><?php echo __('Australia', 'cosmosfarm-members-registration-main')?></option>
					<option value="New zealand"<?php if($user->member_nation == 'New zealand'):?> selected<?php endif?>><?php echo __('New zealand', 'cosmosfarm-members-registration-main')?></option>
					<option value="Ireland"<?php if($user->member_nation == 'Ireland'):?> selected<?php endif?>><?php echo __('Ireland', 'cosmosfarm-members-registration-main')?></option>
					<option value="South Africa"<?php if($user->member_nation == 'South Africa'):?> selected<?php endif?>><?php echo __('South Africa', 'cosmosfarm-members-registration-main')?></option>
					<option value="Korea"<?php if($user->member_nation == 'Korea'):?> selected<?php endif?>><?php echo __('Korea', 'cosmosfarm-members-registration-main')?></option>
					<option value="Aruba"<?php if($user->member_nation == 'Aruba'):?> selected<?php endif?>><?php echo __('Aruba', 'cosmosfarm-members-registration-main')?></option>
					<option value="Austria"<?php if($user->member_nation == 'Austria'):?> selected<?php endif?>><?php echo __('Austria', 'cosmosfarm-members-registration-main')?></option>
					<option value="Bahamas"<?php if($user->member_nation == 'Bahamas'):?> selected<?php endif?>><?php echo __('Bahamas', 'cosmosfarm-members-registration-main')?></option>
					<option value="Barbados"<?php if($user->member_nation == 'Barbados'):?> selected<?php endif?>><?php echo __('Barbados', 'cosmosfarm-members-registration-main')?></option>
					<option value="Belgium"<?php if($user->member_nation == 'Belgium'):?> selected<?php endif?>><?php echo __('Belgium', 'cosmosfarm-members-registration-main')?></option>
					<option value="Bermuda"<?php if($user->member_nation == 'Bermuda'):?> selected<?php endif?>><?php echo __('Bermuda', 'cosmosfarm-members-registration-main')?></option>
					<option value="Brazil"<?php if($user->member_nation == 'Brazil'):?> selected<?php endif?>><?php echo __('Brazil', 'cosmosfarm-members-registration-main')?></option>
					<option value="Cayman Islands"<?php if($user->member_nation == 'Cayman Islands'):?> selected<?php endif?>><?php echo __('Cayman Islands', 'cosmosfarm-members-registration-main')?></option>
					<option value="Chile"<?php if($user->member_nation == 'Chile'):?> selected<?php endif?>><?php echo __('Chile', 'cosmosfarm-members-registration-main')?></option>
					<option value="China"<?php if($user->member_nation == 'China'):?> selected<?php endif?>><?php echo __('China', 'cosmosfarm-members-registration-main')?></option>
					<option value="Costa Rica"<?php if($user->member_nation == 'Costa Rica'):?> selected<?php endif?>><?php echo __('Costa Rica', 'cosmosfarm-members-registration-main')?></option>
					<option value="Cyprus"<?php if($user->member_nation == 'Cyprus'):?> selected<?php endif?>><?php echo __('Cyprus', 'cosmosfarm-members-registration-main')?></option>
					<option value="Denmark"<?php if($user->member_nation == 'Denmark'):?> selected<?php endif?>><?php echo __('Denmark', 'cosmosfarm-members-registration-main')?></option>
					<option value="Egypt"<?php if($user->member_nation == 'Egypt'):?> selected<?php endif?>><?php echo __('Egypt', 'cosmosfarm-members-registration-main')?></option>
					<option value="Fiji"<?php if($user->member_nation == 'Fiji'):?> selected<?php endif?>><?php echo __('Fiji', 'cosmosfarm-members-registration-main')?></option>
					<option value="Finland"<?php if($user->member_nation == 'Finland'):?> selected<?php endif?>><?php echo __('Finland', 'cosmosfarm-members-registration-main')?></option>
					<option value="France"<?php if($user->member_nation == 'France'):?> selected<?php endif?>><?php echo __('France', 'cosmosfarm-members-registration-main')?></option>
					<option value="Germany"<?php if($user->member_nation == 'Germany'):?> selected<?php endif?>><?php echo __('Germany', 'cosmosfarm-members-registration-main')?></option>
					<option value="Greece"<?php if($user->member_nation == 'Greece'):?> selected<?php endif?>><?php echo __('Greece', 'cosmosfarm-members-registration-main')?></option>
					<option value="Greenland"<?php if($user->member_nation == 'Greenland'):?> selected<?php endif?>><?php echo __('Greenland', 'cosmosfarm-members-registration-main')?></option>
					<option value="Guam"<?php if($user->member_nation == 'Guam'):?> selected<?php endif?>><?php echo __('Guam', 'cosmosfarm-members-registration-main')?></option>
					<option value="Guatmale"<?php if($user->member_nation == 'Guatmale'):?> selected<?php endif?>><?php echo __('Guatmale', 'cosmosfarm-members-registration-main')?></option>
					<option value="Hong Kong"<?php if($user->member_nation == 'Hong Kong'):?> selected<?php endif?>><?php echo __('Hong Kong', 'cosmosfarm-members-registration-main')?></option>
					<option value="Iceland"<?php if($user->member_nation == 'Iceland'):?> selected<?php endif?>><?php echo __('Iceland', 'cosmosfarm-members-registration-main')?></option>
					<option value="Isreal"<?php if($user->member_nation == 'Isreal'):?> selected<?php endif?>><?php echo __('Isreal', 'cosmosfarm-members-registration-main')?></option>
					<option value="Italy"<?php if($user->member_nation == 'Italy'):?> selected<?php endif?>><?php echo __('Italy', 'cosmosfarm-members-registration-main')?></option>
					<option value="Japan"<?php if($user->member_nation == 'Japan'):?> selected<?php endif?>><?php echo __('Japan', 'cosmosfarm-members-registration-main')?></option>
					<option value="Kuwait"<?php if($user->member_nation == 'Kuwait'):?> selected<?php endif?>><?php echo __('Kuwait', 'cosmosfarm-members-registration-main')?></option>
					<option value="Luxumbourg"<?php if($user->member_nation == 'Luxumbourg'):?> selected<?php endif?>><?php echo __('Luxumbourg', 'cosmosfarm-members-registration-main')?></option>
					<option value="Macau"<?php if($user->member_nation == 'Macau'):?> selected<?php endif?>><?php echo __('Macau', 'cosmosfarm-members-registration-main')?></option>
					<option value="Malawi"<?php if($user->member_nation == 'Malawi'):?> selected<?php endif?>><?php echo __('Malawi', 'cosmosfarm-members-registration-main')?></option>
					<option value="Monaco"<?php if($user->member_nation == 'Monaco'):?> selected<?php endif?>><?php echo __('Monaco', 'cosmosfarm-members-registration-main')?></option>
					<option value="netherlands"<?php if($user->member_nation == 'netherlands'):?> selected<?php endif?>><?php echo __('netherlands', 'cosmosfarm-members-registration-main')?></option>
					<option value="Netherlands Antilles"<?php if($user->member_nation == 'Netherlands Antilles'):?> selected<?php endif?>><?php echo __('Netherlands Antilles', 'cosmosfarm-members-registration-main')?></option>
					<option value="New Caledonia"<?php if($user->member_nation == 'New Caledonia'):?> selected<?php endif?>><?php echo __('New Caledonia', 'cosmosfarm-members-registration-main')?></option>
					<option value="Nor folk Island"<?php if($user->member_nation == 'Nor folk Island'):?> selected<?php endif?>><?php echo __('Nor folk Island', 'cosmosfarm-members-registration-main')?></option>
					<option value="Nor way"<?php if($user->member_nation == 'Nor way'):?> selected<?php endif?>><?php echo __('Nor way', 'cosmosfarm-members-registration-main')?></option>
					<option value="Panama"<?php if($user->member_nation == 'Panama'):?> selected<?php endif?>><?php echo __('Panama', 'cosmosfarm-members-registration-main')?></option>
					<option value="Papua New Guinea"<?php if($user->member_nation == 'Papua New Guinea'):?> selected<?php endif?>><?php echo __('Papua New Guinea', 'cosmosfarm-members-registration-main')?></option>
					<option value="Peru"<?php if($user->member_nation == 'Peru'):?> selected<?php endif?>><?php echo __('Peru', 'cosmosfarm-members-registration-main')?></option>
					<option value="Philippines"<?php if($user->member_nation == 'Philippines'):?> selected<?php endif?>><?php echo __('Philippines', 'cosmosfarm-members-registration-main')?></option>
					<option value="Poland"<?php if($user->member_nation == 'Poland'):?> selected<?php endif?>><?php echo __('Poland', 'cosmosfarm-members-registration-main')?></option>
					<option value="Portugal"<?php if($user->member_nation == 'Portugal'):?> selected<?php endif?>><?php echo __('Portugal', 'cosmosfarm-members-registration-main')?></option>
					<option value="Puerto Rico"<?php if($user->member_nation == 'Puerto Rico'):?> selected<?php endif?>><?php echo __('Puerto Rico', 'cosmosfarm-members-registration-main')?></option>
					<option value="Saudi Arabia"<?php if($user->member_nation == 'Saudi Arabia'):?> selected<?php endif?>><?php echo __('Saudi Arabia', 'cosmosfarm-members-registration-main')?></option>
					<option value="Singapare"<?php if($user->member_nation == 'Singapare'):?> selected<?php endif?>><?php echo __('Singapare', 'cosmosfarm-members-registration-main')?></option>
					<option value="Spain"<?php if($user->member_nation == 'Spain'):?> selected<?php endif?>><?php echo __('Spain', 'cosmosfarm-members-registration-main')?></option>
					<option value="Sweden"<?php if($user->member_nation == 'Sweden'):?> selected<?php endif?>><?php echo __('Sweden', 'cosmosfarm-members-registration-main')?></option>
					<option value="Switzerland"<?php if($user->member_nation == 'Switzerland'):?> selected<?php endif?>><?php echo __('Switzerland', 'cosmosfarm-members-registration-main')?></option>
					<option value="Taiwan"<?php if($user->member_nation == 'Taiwan'):?> selected<?php endif?>><?php echo __('Taiwan', 'cosmosfarm-members-registration-main')?></option>
					<option value="Thailand"<?php if($user->member_nation == 'Thailand'):?> selected<?php endif?>><?php echo __('Thailand', 'cosmosfarm-members-registration-main')?></option>
					<option value="Trinidad and Tobago"<?php if($user->member_nation == 'Trinidad and Tobago'):?> selected<?php endif?>><?php echo __('Trinidad and Tobago', 'cosmosfarm-members-registration-main')?></option>
					<option value="Turkey"<?php if($user->member_nation == 'Turkey'):?> selected<?php endif?>><?php echo __('Turkey', 'cosmosfarm-members-registration-main')?></option>
					<option value="US Minor Outlying Islands"<?php if($user->member_nation == 'US Minor Outlying Islands'):?> selected<?php endif?>><?php echo __('US Minor Outlying Islands', 'cosmosfarm-members-registration-main')?></option>
					<option value="United Arab Emirates"<?php if($user->member_nation == 'United Arab Emirates'):?> selected<?php endif?>><?php echo __('United Arab Emirates', 'cosmosfarm-members-registration-main')?></option>
					<option value="Venezuela"<?php if($user->member_nation == 'Venezuela'):?> selected<?php endif?>><?php echo __('Venezuela', 'cosmosfarm-members-registration-main')?></option>
					<option value="Virgin Islands(U.S.)"<?php if($user->member_nation == 'Virgin Islands(U.S.)'):?> selected<?php endif?>><?php echo __('Virgin Islands(U.S.)', 'cosmosfarm-members-registration-main')?></option>
					<option value="Other Not Shown"<?php if($user->member_nation == 'Other Not Shown'):?> selected<?php endif?>><?php echo __('Other Not Shown', 'cosmosfarm-members-registration-main')?></option>
				</select>
			</div>
		</li>
		<li class="input-text">
			<label for="member_teacher_motive"><?php echo get_locale() === 'ko_KR' ? '신청동기 및 각오' : 'Motivation and goals'; ?></label>
			<div class="div_text"><textarea cols="20" rows="5" name="member_teacher_motive" id="member_teacher_motive" class="textarea"><?php echo $user->member_teacher_motive?></textarea></div>
		</li>
	</ul>
</div>
