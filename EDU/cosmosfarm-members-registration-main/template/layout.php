<div class="contactPara policy-service"<?php if($username):?> style="display:none"<?php endif?>>
	<h2 class="contactPara"><?php echo __('User Agreement', 'cosmosfarm-members-registration-main')?></h2>
	<?php
	$agreement_lang = (function_exists('pll_current_language') ? pll_current_language('slug') : '') ?: substr(get_locale(), 0, 2);
	$agreement_en = $agreement_lang === 'en';
	$agreement_id = function_exists('pll_get_post') ? pll_get_post(288, $agreement_lang) : 0;
	$agreement = get_post($agreement_id ?: ($agreement_en ? 4708 : 288));
	if (!$agreement || $agreement->post_type !== 'page' || $agreement->post_status !== 'publish' || post_password_required($agreement)) {
		echo '<p role="alert">'.esc_html($agreement_en ? 'The user agreement is currently unavailable. Please try again later.' : '현재 이용약관을 불러올 수 없습니다. 잠시 후 다시 시도해 주세요.').'</p></div>';
		return;
	}
	// Only include policy text. Rendering the entire page would duplicate the hero and menu.
	$agreement_blocks = static function ($blocks) use (&$agreement_blocks) {
		$html = '';
		foreach ($blocks as $block) {
			if (in_array($block['blockName'], array('core/group', 'core/columns', 'core/column'), true)) {
				if (!in_array('banner', explode(' ', $block['attrs']['className'] ?? ''), true)) {
					$html .= $agreement_blocks($block['innerBlocks']);
				}
			} elseif (in_array($block['blockName'], array('core/paragraph', 'core/list', 'core/heading', 'core/table', 'core/html'), true)) {
				$html .= render_block($block);
			}
		}
		return $html;
	};
	$agreement_text = $agreement_blocks(parse_blocks($agreement->post_content));
	?>
	<div class="frame" tabindex="0" style="word-break:keep-all;">
		<?php if (trim(wp_strip_all_tags($agreement_text)) !== ''): ?>
			<?php echo wp_kses_post($agreement_text); ?>
		<?php else: ?>
			<a href="<?php echo esc_url(get_permalink($agreement)); ?>" target="_blank" rel="noopener"><?php echo esc_html($agreement->post_title); ?></a>
		<?php endif; ?>
	</div>
	<br>
	<div class="right">
		<label><input type="checkbox" name="chk_member_reg_agree"> <?php echo __('I agree to the user agreement. (if under 14, agree upon the approval of the legal guardian)', 'cosmosfarm-members-registration-main')?></label>
	</div>
	<br>
	<div class="center choose-role">
		<ul>
			<li><a href="javascript:void(0);" id="btn_member_reg_go_reg2_teacher" class="btn_member_reg_go_reg2<?php if($user_type == 'teacher'):?> active<?php endif?>" onclick="cosmosfarm_members_registration_main(this, 'teacher'); return false;"><img src="/wp-content/uploads/2020/02/reg-img_01.png"/><span class="reg-txt"><?php echo __('Volunteer teacher', 'cosmosfarm-members-registration-main')?></span></a></li>
			<li><a href="javascript:void(0);" id="btn_member_reg_go_reg2_student" class="btn_member_reg_go_reg2<?php if($user_type == 'student'):?> active<?php endif?>" onclick="cosmosfarm_members_registration_main(this, 'student'); return false;"><img src="/wp-content/uploads/2020/02/reg-img_02.png"/><span class="reg-txt"><?php echo __('North Korean defector student', 'cosmosfarm-members-registration-main')?></span></a></li>
			<li><a href="javascript:void(0);" id="btn_member_reg_go_reg2_normal" class="btn_member_reg_go_reg2<?php if($user_type == 'normal'):?> active<?php endif?>" onclick="cosmosfarm_members_registration_main(this, 'normal'); return false;"><img src="/wp-content/uploads/2020/02/reg-img_03.png"/><span class="reg-txt"><?php echo __('General', 'cosmosfarm-members-registration-main')?></span></a></li>
		</ul>
	</div>
	<div class="btn-wrap">
		<a href="#" class="right-btn" onclick="cosmosfarm_members_registration_next(); return false;"><?php echo __('Next', 'cosmosfarm-members-registration-main')?></a>
	</div>
</div>

<div class="user-register-wrap midWrap<?php if($username):?> active<?php endif?>">
	<form id="pscore-user-register-form" name="form" method="post" action="<?php echo get_permalink()?>" onsubmit="return cosmosfarm_members_registration_submit(this);">
		<?php echo wp_nonce_field('wpmem_reg_nonce', '_wpnonce', true, false)?>
		<?php echo wp_nonce_field('wpmem_longform_nonce', '_wpmem_register_nonce', true, false)?>

		<div class="midInner">
			<div class="user-type-wrap">
				<div class="normal">
					<?php include 'normal.php';?>
				</div>
				<div class="common">
					<?php include 'common.php'; do_action('pscore_participation',0);?>
				</div>
				<div class="student">
					<?php include 'student.php';?>
				</div>
				<div class="teacher">
					<?php include 'teacher.php';?>
				</div>
			</div>
			<div class="btn-wrap">
				<a href="javascript:cosmosfarm_members_registration_prev();" class="left-btn"><?php echo __('Previous', 'cosmosfarm-members-registration-main')?></a>
				<button type="submit" class="right-btn"><?php echo __('Register Complete', 'cosmosfarm-members-registration-main')?></button>
			</div>
		</div>

		<input type="hidden" id="cosmosfarm_members_registration_id" name="user_type" value="<?php echo $user_type?>">
		<input type="hidden" name="pscore_registration_language" value="<?php echo esc_attr($agreement_lang); ?>">
		<input name="a" type="hidden" value="register">
		<input name="wpmem_reg_page" type="hidden" value="<?php echo wp_registration_url()?>">
	</form>
</div>

<script>
var normal = jQuery('.normal', '.user-type-wrap').clone();
var common = jQuery('.common', '.user-type-wrap').clone();
var teacher = jQuery('.teacher', '.user-type-wrap').clone();
var student = jQuery('.student', '.user-type-wrap').clone();

jQuery('.user-type-wrap').html('');

<?php if($username):?>
cosmosfarm_members_registration_next('load');
<?php endif?>

function cosmosfarm_members_registration_main(obj, value){
	jQuery('.btn_member_reg_go_reg2').removeClass('active');
	jQuery(obj).addClass('active');
	jQuery('#cosmosfarm_members_registration_id').val(value);
}

function cosmosfarm_members_registration_prev(){
	jQuery('.contactPara.policy-service').show();
	jQuery('.user-register-wrap').hide();

	// wp-members alert 메시지 숨기기
	jQuery('.cosmosfarm-members-form .message').hide();
}

function cosmosfarm_members_registration_next(load){
	var value = jQuery('#cosmosfarm_members_registration_id').val();

	if(!jQuery('input[name="chk_member_reg_agree"]').prop('checked') && !load){
		alert(<?php echo wp_json_encode($agreement_en ? 'Please agree to the user agreement to continue.' : '이용약관에 동의하셔야 합니다.'); ?>);
		return false;
	}
	else{
		jQuery('.contactPara.policy-service').hide();
		jQuery('.user-register-wrap').show();

		if(value == 'normal'){
			jQuery('.user-type-wrap').html(normal);
		}
		else if(value == 'teacher'){
			jQuery('.user-type-wrap').html(normal);
			jQuery('.user-type-wrap').append(common);
			jQuery('.user-type-wrap').append(teacher);
		}
		else if(value == 'student'){
			jQuery('.user-type-wrap').html(normal);
			jQuery('.user-type-wrap').append(common);
			jQuery('.user-type-wrap').append(student);

			setTimeout(function(){ // 학생입력 본인수준
				jQuery('.chk_member_reg2').change(function(){
					var target = jQuery(this).data('target');

					if(jQuery(this).prop('checked')){
						jQuery(target).removeClass('hidden');
					}
					else{
						jQuery(target).addClass('hidden');
					}
				});
			});
		}
	}
}

function cosmosfarm_members_registration_submit(form){
	var username = jQuery('#username', form).val();
	var english = username.search(/[a-z]/ig);
	var special = username.search(/[`~!@\#$%<>^&*\()\{\}\[\]\-=+_\,.?;'"|\\]/ig);

	var phone = jQuery('#billing_phone', form).val();
	var phone_number = phone.search(/[0-9]/g);
	var phone_english = phone.search(/[a-z]/ig);
	var phone_special = phone.search(/[`~!@\#$%<>^&*\()\{\}\[\]=+_\,.?;'"|\\]/ig);
	var phone_split = phone.split('-');

	if(special > 0){
		alert('아이디는 특수문자를 사용하실 수 없습니다.');
		return false;
	}

	if(english < 0){
		alert('아이디는 영문자가 포함되어 있어야 합니다.');
		return false;
	}

	if(phone_split.indexOf('') >= 0){
		alert('휴대전화를 올바르게 입력해주세요.');
		return false;
	}

	if(phone_number < 0){
		alert('휴대전화는 숫자와 특수문자 하이픈(-)만 사용하실 수 있습니다.');
		return false;
	}

	if(phone_english > 0){
		alert('휴대전화는 영문자를 사용하실 수 없습니다.');
		return false;
	}

	if(phone_special > 0){
		alert('휴대전화는 숫자와 특수문자 하이픈(-)만 사용하실 수 있습니다.');
		return false;
	}

	return true;
}
</script>
