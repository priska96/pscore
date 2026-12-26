<div class="contactPara">
	<div class="smTit">
		<h2 class="smIco03"><?php echo __('Common input', 'cosmosfarm-members-registration-main')?></h2>
		<em><?php if (get_locale() === 'ko_KR') : ?>과외 희망요일과 수업가능시간에 대해 추가로 언급하실 내용이 있으시면 제일 하단에 있는 '신청동기 및 각오' 에 적어 주세요.<?php else : ?>Add any notes about your preferred days and times under “Motivation and goals” at the end of the form.<?php endif; ?></em>
	</div>
	<ul class="globalFormList type1">
		<li class="input-text wide essential">
			<label for="member_sex"><?php echo __('Gender', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<select name="member_sex" id="member_sex" class="dropdown" required="">
					<option value="남"<?php if($user->member_sex == '남'):?> selected<?php endif?>><?php echo __('Male', 'cosmosfarm-members-registration-main')?></option>
					<option value="여"<?php if($user->member_sex == '여'):?> selected<?php endif?>><?php echo __('Female', 'cosmosfarm-members-registration-main')?></option>
				</select>
			</div>
		</li>
		<li class="input-text wide essential">
			<label for="member_job"><?php echo __('Job', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<select name="member_job" id="member_job" class="dropdown" required="">
					<option value="대학생"<?php if($user->member_job == '대학생'):?> selected<?php endif?>><?php echo __('University student', 'cosmosfarm-members-registration-main')?></option>
					<option value="대학원생"<?php if($user->member_job == '대학원생'):?> selected<?php endif?>><?php echo __('Graduate student', 'cosmosfarm-members-registration-main')?></option>
					<option value="교사"<?php if($user->member_job == '교사'):?> selected<?php endif?>><?php echo __('Teacher', 'cosmosfarm-members-registration-main')?></option>
					<option value="직장인"<?php if($user->member_job == '직장인'):?> selected<?php endif?>><?php echo __('Office worker', 'cosmosfarm-members-registration-main')?></option>
					<option value="기타"<?php if($user->member_job == '기타'):?> selected<?php endif?>><?php echo __('Other', 'cosmosfarm-members-registration-main')?></option>
				</select>
			</div>
		</li>
		<li class="input-text">
			<label for="member_school"><?php echo __('School', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><input name="member_school" type="text" id="member_school" value="<?php echo $user->member_school?>" class="textbox"></div>
		</li>
		<li class="input-text essential">
			<label for="birthday1"><?php echo __('Birth date', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><input name="birthday1" type="date" id="birthday1" value="<?php echo $user->birthday1?>" class="textbox"></div>
		</li>
		<li class="input-text essential">
			<label for="member_student_level_chk"><?php echo __('Preferred Subject', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text multi_chk">
				<?php /*
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_english]" class="chk_member_reg2" data-target=".member_student_level_english" value="chk_member_reg2_english"<?php if(in_array('chk_member_reg2_english', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">영어</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_conversation]" class="chk_member_reg2" data-target=".member_student_level_conversation" value="chk_member_reg2_conversation"<?php if(in_array('chk_member_reg2_conversation', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">영어(회화)</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_grammar]" class="chk_member_reg2" data-target=".member_student_level_grammar" value="chk_member_reg2_grammar"<?php if(in_array('chk_member_reg2_grammar', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">영어(문법)</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_reading]" class="chk_member_reg2" data-target=".member_student_level_reading" value="chk_member_reg2_reading"<?php if(in_array('chk_member_reg2_reading', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">영어(읽기)</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_writing]" class="chk_member_reg2" data-target=".member_student_level_writing" value="chk_member_reg2_writing"<?php if(in_array('chk_member_reg2_writing', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">영어(쓰기)</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_toeic]" class="chk_member_reg2" data-target=".member_student_level_toeic" value="chk_member_reg2_toeic"<?php if(in_array('chk_member_reg2_toeic', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">영어(토익)</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_toefl]" class="chk_member_reg2" data-target=".member_student_level_toefl" value="chk_member_reg2_toefl"<?php if(in_array('chk_member_reg2_toefl', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">영어(토플)</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_science]" class="chk_member_reg2" data-target=".member_student_level_science" value="chk_member_reg2_science"<?php if(in_array('chk_member_reg2_science', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">과학</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_discuss]" class="chk_member_reg2" data-target=".member_student_level_discuss" value="chk_member_reg2_discuss"<?php if(in_array('chk_member_reg2_discuss', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">논술</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_computer]" class="chk_member_reg2" data-target=".member_student_level_computer" value="chk_member_reg2_computer"<?php if(in_array('chk_member_reg2_computer', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">컴퓨터</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_math]" class="chk_member_reg2" data-target=".member_student_level_math" value="chk_member_reg2_math"<?php if(in_array('chk_member_reg2_math', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">수학</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_korean]" class="chk_member_reg2" data-target=".member_student_level_korean" value="chk_member_reg2_korean"<?php if(in_array('chk_member_reg2_korean', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">국어</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_chinese]" class="chk_member_reg2" data-target=".member_student_level_chinese" value="chk_member_reg2_chinese"<?php if(in_array('chk_member_reg2_chinese', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">중국어</span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_etc]" class="chk_member_reg2" data-target=".member_student_level_etc" value="chk_member_reg2_etc"<?php if(in_array('chk_member_reg2_etc', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label">기타</span></label>
				*/?>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_english]" class="chk_member_reg2" data-target=".member_student_level_english" value="영어"<?php if(in_array('영어', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('English', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_conversation]" class="chk_member_reg2" data-target=".member_student_level_conversation" value="영어(회화)"<?php if(in_array('영어(회화)', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('English (Speaking)', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_grammar]" class="chk_member_reg2" data-target=".member_student_level_grammar" value="영어(문법)"<?php if(in_array('영어(문법)', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('English (Grammar)', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_reading]" class="chk_member_reg2" data-target=".member_student_level_reading" value="영어(읽기)"<?php if(in_array('영어(읽기)', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('English (Reading)', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_writing]" class="chk_member_reg2" data-target=".member_student_level_writing" value="영어(쓰기)"<?php if(in_array('영어(쓰기)', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('English (Writing)', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_toeic]" class="chk_member_reg2" data-target=".member_student_level_toeic" value="영어(토익)"<?php if(in_array('영어(토익)', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('English (TOEIC)', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_toefl]" class="chk_member_reg2" data-target=".member_student_level_toefl" value="영어(토플)"<?php if(in_array('영어(토플)', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('English (TOEFL)', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_science]" class="chk_member_reg2" data-target=".member_student_level_science" value="과학"<?php if(in_array('과학', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Science', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_discuss]" class="chk_member_reg2" data-target=".member_student_level_discuss" value="논술"<?php if(in_array('논술', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Essay Writing', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_computer]" class="chk_member_reg2" data-target=".member_student_level_computer" value="컴퓨터"<?php if(in_array('컴퓨터', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Computer', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_math]" class="chk_member_reg2" data-target=".member_student_level_math" value="수학"<?php if(in_array('수학', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Mathematics', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_korean]" class="chk_member_reg2" data-target=".member_student_level_korean" value="국어"<?php if(in_array('국어', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Korean', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_chinese]" class="chk_member_reg2" data-target=".member_student_level_chinese" value="중국어"<?php if(in_array('중국어', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Chinese', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_level_chk[]" type="checkbox" id="member_student_level_chk[chk_member_reg2_etc]" class="chk_member_reg2" data-target=".member_student_level_etc" value="기타"<?php if(in_array('기타', $member_student_level_chk)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Other', 'cosmosfarm-members-registration-main')?></span></label>
			</div>
		</li>
		<li class="input-text essential">
			<label for="member_day"><?php echo __('Preferred Days', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<label><input name="member_day[]" type="checkbox" id="member_day[member_mon]" value="월"<?php if(in_array('월', $member_day)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Monday', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_day[]" type="checkbox" id="member_day[member_tue]" value="화"<?php if(in_array('화', $member_day)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Tuesday', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_day[]" type="checkbox" id="member_day[member_wed]" value="수"<?php if(in_array('수', $member_day)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Wednesday', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_day[]" type="checkbox" id="member_day[member_thu]" value="목"<?php if(in_array('목', $member_day)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Thursday', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_day[]" type="checkbox" id="member_day[member_fri]" value="금"<?php if(in_array('금', $member_day)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Friday', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_day[]" type="checkbox" id="member_day[member_sat]" value="토"<?php if(in_array('토', $member_day)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Saturday', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_day[]" type="checkbox" id="member_day[member_sun]" value="일"<?php if(in_array('일', $member_day)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Sunday', 'cosmosfarm-members-registration-main')?></span></label>
			</div>
		</li>
		<li class="input-text short essential">
			<label for="member_lesson_start"><?php echo __('Possible Time', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<span class="txt eng-txt"><?php echo __('From', 'cosmosfarm-members-registration-main')?></span>
				<select name="member_lesson_start" id="member_lesson_start" class="dropdown" required="">
					<?php for($i=0; $i<=24; $i++): $num = sprintf('%02d',$i);?>
					<option value="<?php echo $num?>"<?php if($num == $user->member_lesson_start):?> selected<?php endif?>><?php echo $num?></option>
					<?php endfor?>
				</select>
				<span class="txt kor-txt"><?php echo __('From', 'cosmosfarm-members-registration-main')?></span>
				<span class="txt eng-txt"><?php echo __('To', 'cosmosfarm-members-registration-main')?></span>
				<select name="member_lesson_end" id="member_lesson_end" class="dropdown" required="">
					<?php for($i=0; $i<=24; $i++): $num = sprintf('%02d',$i);?>
					<option value="<?php echo $num?>"<?php if($num == $user->member_lesson_end):?> selected<?php endif?>><?php echo $num?></option>
					<?php endfor?>
				</select>
				<span class="txt kor-txt"><?php echo __('To', 'cosmosfarm-members-registration-main')?></span>
				<label for="member_lesson_consultation"><input name="member_lesson_consultation" type="checkbox" id="member_lesson_consultation" value="agree"<?php if($user->member_lesson_consultation):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Can be negotiated', 'cosmosfarm-members-registration-main')?></span></label>
			</div>
		</li>
		<li class="input-text essential">
			<label for="region_name"><?php echo __('Preferred Area', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text region_name">
				<div class="add-buttons"><input name="region_name1" type="text" id="region_name1" value="<?php echo $user->region_name1?>" onclick="pscore_reg_open_postcode('#region_name1')" class="textbox"><div class="add-buttons-wrap"><button type="button" onclick="jQuery('#region_name1').val('')"><?php echo __('Delete', 'cosmosfarm-members-registration-main')?></button></div></div>
				<div class="add-buttons"><input name="region_name2" type="text" id="region_name2" value="<?php echo $user->region_name2?>" onclick="pscore_reg_open_postcode('#region_name2')" class="textbox"><div class="add-buttons-wrap"><button type="button" onclick="jQuery('#region_name2').val('')"><?php echo __('Delete', 'cosmosfarm-members-registration-main')?></button></div></div>
				<div class="add-buttons"><input name="region_name3" type="text" id="region_name3" value="<?php echo $user->region_name3?>" onclick="pscore_reg_open_postcode('#region_name3')" class="textbox"><div class="add-buttons-wrap"><button type="button" onclick="jQuery('#region_name3').val('')"><?php echo __('Delete', 'cosmosfarm-members-registration-main')?></button></div></div>
				<div class="add-buttons"><input name="region_name4" type="text" id="region_name4" value="<?php echo $user->region_name4?>" onclick="pscore_reg_open_postcode('#region_name4')" class="textbox"><div class="add-buttons-wrap"><button type="button" onclick="jQuery('#region_name4').val('')"><?php echo __('Delete', 'cosmosfarm-members-registration-main')?></button></div></div>
			</div>
		</li>
	</ul>
</div>

<?php
wp_enqueue_script('daum-postcode');
?>
<script>
function pscore_reg_open_postcode(target){
	var width = 500;
	var height = 600;
	new daum.Postcode({
		width: width,
		height: height,
		oncomplete: function(data){
			console.log(data);
			jQuery(target).val(data.sido + ' '  + data.sigungu + ' ' + data.bname);
		}
	}).open({
		left: (screen.availWidth-width)*0.5,
		top: (screen.availHeight-height)*0.5
	});
	return false;
}
</script>
