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
					<?php \PSCORE\Countries::renderOptions((string)($user->member_nation ?? ''), false); ?>
				</select>
			</div>
		</li>
		<li class="input-text">
			<label for="member_teacher_motive"><?php esc_html_e('Motivation and goals', 'cosmosfarm-members-registration-main'); ?></label>
			<div class="div_text"><textarea cols="20" rows="5" name="member_teacher_motive" id="member_teacher_motive" class="textarea"><?php echo $user->member_teacher_motive?></textarea></div>
		</li>
	</ul>
</div>
