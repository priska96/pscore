<div class="user-edit-wrap">
	<form id="pscore-user-register-form" name="form" method="post" action="<?php echo get_permalink()?>" onsubmit="return cosmosfarm_members_update_submit(this);">
		<?php echo wp_nonce_field('wpmem_reg_nonce', '_wpnonce', true, false)?>
		<?php echo wp_nonce_field('wpmem_longform_nonce', '_wpmem_update_nonce', true, false)?>

		<?php include 'user-edit-normal.php';?>
		<?php if(in_array($user->roles[0], array('teacher', 'student'))):?>
			<?php include 'user-edit-common.php'; do_action('pscore_participation',$user->ID);?>
		<?php endif?>
		<?php if($user->roles[0] == 'teacher'):?>
			<?php include 'user-edit-teacher.php';?>
		<?php endif?>
		<?php if($user->roles[0] == 'student'):?>
			<?php include 'user-edit-student.php';?>
		<?php endif?>

		<input name="a" type="hidden" value="update">
		<input name="wpmem_reg_page" type="hidden" value="<?php echo wp_registration_url()?>">

		<div class="btn-wrap">
			<button type="submit" class="right-btn"><?php echo __('Edit Membership Info', 'cosmosfarm-members-registration-main')?></button>
		</div>

	</form>
</div>

<script>
function cosmosfarm_members_update_submit(form){
	var phone = jQuery('#billing_phone', form).val();
	var number = phone.search(/[0-9]/g);
	var english = phone.search(/[a-z]/ig);
	var special = phone.search(/[`~!@\#$%<>^&*\()\{\}\[\]=+_\,.?;'"|\\]/ig);
	var phone_split = phone.split('-');

	if(phone_split.indexOf('') >= 0){
		alert('휴대전화를 올바르게 입력해주세요.');
		return false;
	}

	if(number < 0){
		alert('휴대전화는 숫자와 특수문자 하이픈(-)만 사용하실 수 있습니다.');
		return false;
	}

	if(english > 0){
		alert('휴대전화는 영문자를 사용하실 수 없습니다.');
		return false;
	}

	if(special > 0){
		alert('휴대전화는 숫자와 특수문자 하이픈(-)만 사용하실 수 있습니다.');
		return false;
	}

	return true;
}
</script>
