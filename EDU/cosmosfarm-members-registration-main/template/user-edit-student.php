<style>
.hidden { display: none !important; }
</style>
<script>
jQuery(document).ready(function(){
	jQuery('.chk_member_reg2').change(function(){
		var target = jQuery(this).data('target');

		if(jQuery(this).prop('checked')){
			jQuery(target).removeClass('hidden');
		}
		else{
			jQuery(target).addClass('hidden');
		}
	});

	jQuery('.chk_member_reg2').each(function(){
		var target = jQuery(this).data('target');

		if(jQuery(this).prop('checked')){
			jQuery(target).removeClass('hidden');
		}
		else{
			jQuery(target).addClass('hidden');
		}
	});
});
</script>
<div class="contactPara">
	<div class="smTit">
		<h2 class="smIco03"><?php echo __('Student Infomation', 'cosmosfarm-members-registration-main')?></h2>
	</div>
	<ul class="globalFormList type1">
		<li class="input-text member_level" style="min-height:66px;">
			<label><?php echo __('Self-level', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<span class="hidden member_student_level_english">
				<?php echo __('English', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_english">
					<option value="무관"<?php if($user->member_student_level_english == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_english == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_english == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_english == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_conversation">
				<?php echo __('Speaking', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_conversation">
					<option value="무관"<?php if($user->member_student_level_conversation == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_conversation == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_conversation == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_conversation == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_grammar">
				<?php echo __('Grammar', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_grammar">
					<option value="무관"<?php if($user->member_student_level_grammar == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_grammar == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_grammar == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_grammar == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_reading">
				<?php echo __('Reading', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_reading">
					<option value="무관"<?php if($user->member_student_level_reading == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_reading == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_reading == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_reading == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_writing">
				<?php echo __('Writing', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_writing">
					<option value="무관"<?php if($user->member_student_level_writing == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_writing == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_writing == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_writing == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<br>
				<span class="hidden member_student_level_toeic">
				<?php echo __('TOEIC', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_toeic">
					<option value="무관"<?php if($user->member_student_level_toeic == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_toeic == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_toeic == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_toeic == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_toefl">
				<?php echo __('TOEFL', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_toefl">
					<option value="무관"<?php if($user->member_student_level_toefl == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_toefl == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_toefl == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_toefl == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_science">
				<?php echo __('Science', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_science">
					<option value="무관"<?php if($user->member_student_level_science == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_science == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_science == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_science == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_discuss">
				<?php echo __('Essay Writing', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_discuss">
					<option value="무관"<?php if($user->member_student_level_discuss == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_discuss == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_discuss == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_discuss == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_computer">
				<?php echo __('Computer', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_computer">
					<option value="무관"<?php if($user->member_student_level_computer == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_computer == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_computer == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_computer == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<br>
				<span class="hidden member_student_level_math">
				<?php echo __('Mathematics', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_math">
					<option value="무관"<?php if($user->member_student_level_math == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_math == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_math == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_math == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_korean">
				<?php echo __('Korean', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_korean">
					<option value="무관"<?php if($user->member_student_level_korean == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_korean == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_korean == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_korean == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_chinese">
				<?php echo __('Chinese', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_chinese">
					<option value="무관"<?php if($user->member_student_level_chinese == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_chinese == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_chinese == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_chinese == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
				<span class="hidden member_student_level_etc">
				<?php echo __('Other', 'cosmosfarm-members-registration-main')?>
				<select name="member_student_level_etc">
					<option value="무관"<?php if($user->member_student_level_etc == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="상"<?php if($user->member_student_level_etc == '상'):?> selected<?php endif?>><?php echo __('High', 'cosmosfarm-members-registration-main')?></option>
					<option value="중"<?php if($user->member_student_level_etc == '중'):?> selected<?php endif?>><?php echo __('Medium', 'cosmosfarm-members-registration-main')?></option>
					<option value="하"<?php if($user->member_student_level_etc == '하'):?> selected<?php endif?>><?php echo __('Low', 'cosmosfarm-members-registration-main')?></option>
				</select>
				</span>
			</div>
		</li>
		<li class="input-text">
			<label for="member_student_place"><?php echo __('Preferred Meeting Place', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><input type="text" name="member_student_place" class="member_student_place" value="<?php echo $user->member_student_place?>" placeholder="<?php esc_attr_e('e.g. a café, the student’s home, a school or the PSCORE office', 'cosmosfarm-members-registration-main'); ?>"></div>
		</li>
		<li class="input-text">
			<label for=""><?php echo __('Class period', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<?php if(!is_array($member_student_period)) $member_student_period=array()?>
				<label><input name="member_student_period[]" type="checkbox" id="" value="2개월"<?php if(in_array('2개월', $member_student_period)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('2month', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_period[]" type="checkbox" id="" value="4개월"<?php if(in_array('4개월', $member_student_period)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('4month', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_period[]" type="checkbox" id="" value="6개월"<?php if(in_array('6개월', $member_student_period)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('6month', 'cosmosfarm-members-registration-main')?></span></label><br>
				<label><input name="member_student_period[]" type="checkbox" id="" value="6개월 이상"<?php if(in_array('6개월 이상', $member_student_period)):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('More than 6month', 'cosmosfarm-members-registration-main')?></span></label>
			</div>
		</li>
		<li class="input-text short">
			<label><?php echo __('Preferred Teacher', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<span class="txt tit-txt"><?php echo __('Nationality', 'cosmosfarm-members-registration-main')?></span>
				<select name="member_student_teacher_nation" id="member_student_teacher_nation" class="dropdown">
					<option value=""><?php echo __('Choose', 'cosmosfarm-members-registration-main')?></option>
					<?php \PSCORE\Countries::renderOptions((string)($user->member_student_teacher_nation ?? ''), true); ?>
				</select>
				<span class="txt tit-txt"><?php echo __('Age', 'cosmosfarm-members-registration-main')?></span>
				<select name="member_student_teacher_age">
					<option value="무관"<?php if($user->member_student_teacher_age == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="20대초반"<?php if($user->member_student_teacher_age == '20대초반'):?> selected<?php endif?>><?php echo __('Early 20s', 'cosmosfarm-members-registration-main')?></option>
					<option value="20대중반"<?php if($user->member_student_teacher_age == '20대중반'):?> selected<?php endif?>><?php echo __('Mid 20s', 'cosmosfarm-members-registration-main')?></option>
					<option value="20대후반"<?php if($user->member_student_teacher_age == '20대후반'):?> selected<?php endif?>><?php echo __('Late 20s', 'cosmosfarm-members-registration-main')?></option>
					<option value="30대초반"<?php if($user->member_student_teacher_age == '30대초반'):?> selected<?php endif?>><?php echo __('Early 30s', 'cosmosfarm-members-registration-main')?></option>
					<option value="30대중반"<?php if($user->member_student_teacher_age == '30대중반'):?> selected<?php endif?>><?php echo __('Mid 30s', 'cosmosfarm-members-registration-main')?></option>
					<option value="30대후반"<?php if($user->member_student_teacher_age == '30대후반'):?> selected<?php endif?>><?php echo __('Late 30s', 'cosmosfarm-members-registration-main')?></option>
					<option value="40대초반"<?php if($user->member_student_teacher_age == '40대초반'):?> selected<?php endif?>><?php echo __('Early 40s', 'cosmosfarm-members-registration-main')?></option>
					<option value="40대중반"<?php if($user->member_student_teacher_age == '40대중반'):?> selected<?php endif?>><?php echo __('Mid 40s', 'cosmosfarm-members-registration-main')?></option>
					<option value="40대후반이상"<?php if($user->member_student_teacher_age == '40대후반이상'):?> selected<?php endif?>><?php echo __('Late 40s', 'cosmosfarm-members-registration-main')?></option>
					<option value="본인보다 적은나이"<?php if($user->member_student_teacher_age == '본인보다 적은나이'):?> selected<?php endif?>><?php echo __('Younger than yourself', 'cosmosfarm-members-registration-main')?></option>
					<option value="본인보다 많은나이"<?php if($user->member_student_teacher_age == '본인보다 많은나이'):?> selected<?php endif?>><?php echo __('Older than yourself', 'cosmosfarm-members-registration-main')?></option>
				</select>
				<span class="txt tit-txt"><?php echo __('Gender', 'cosmosfarm-members-registration-main')?></span>
				<select name="member_student_teacher_sex" id="member_student_teacher_sex" class="dropdown">
					<option value="무관"<?php if($user->member_student_teacher_sex == '무관'):?> selected<?php endif?>><?php echo __('N/A', 'cosmosfarm-members-registration-main')?></option>
					<option value="남"<?php if($user->member_student_teacher_sex == '남'):?> selected<?php endif?>><?php echo __('Male', 'cosmosfarm-members-registration-main')?></option>
					<option value="여"<?php if($user->member_student_teacher_sex == '여'):?> selected<?php endif?>><?php echo __('Female', 'cosmosfarm-members-registration-main')?></option>
				</select>
			</div>
		</li>
		<li class="input-text">
			<label for="member_teacher_motive"><?php esc_html_e('Motivation and goals', 'cosmosfarm-members-registration-main'); ?></label>
			<div class="div_text"><textarea cols="20" rows="5" name="member_teacher_motive" id="member_teacher_motive" class="textarea"><?php echo $user->member_teacher_motive?></textarea></div>
		</li>
	</ul>
</div>
