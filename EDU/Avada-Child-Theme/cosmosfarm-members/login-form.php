<?php if(!defined('ABSPATH')) exit;?>

<?php if(get_locale() == 'ko_KR'):?>

<!-- 한국어 -->
<div class="cosmosfarm-members-custom-form custom-signin-form <?php echo esc_attr($option->skin)?>">
	<form method="post" action="<?php echo esc_url($login_action_url)?>">
		<input type="hidden" name="redirect_to" value="<?php echo esc_url($redirect_to)?>">
		<input type="hidden" name="a" value="login">

		<div class="login-body">
			<p class="login-txt">성통만사는 회원제로 운영됩니다.<br><b>로그인</b> 후 이용 부탁드립니다.</p>
			<div class="login-form">
				<?php if($option->allow_email_login):?>
					<div class="div_text">
						<input name="log" type="text" id="log" class="username input_none poplogin_textbox" placeholder="이메일">
					</div>
				<?php else:?>
					<div class="div_text">
						<input name="log" type="text" id="log" class="username input_none poplogin_textbox" placeholder="아이디">
					</div>
				<?php endif?>
				<div class="div_text">
					<input name="pwd" type="password" id="pwd" class="password input_none poplogin_textbox" placeholder="비번">
				</div>
				<input type="submit" class="buttons submit" value="로그인">
			</div>
			<div class="login-save">
				<input name="rememberme" type="checkbox" id="rememberme" value="forever"><label for="rememberme">자동로그인</label>
				<p>
					<?php if(get_cosmosfarm_members_profile_url()):?>
						<a href="<?php echo esc_url(get_permalink('521'))?>" class="btn-find-id">아이디 찾기</a>
						<a href="<?php echo esc_url(get_permalink('523'))?>" class="btn-find-pw">비밀번호 찾기</a>
					<?php endif?>
				</p>
			</div>
		</div>
		<div class="login-join-info">
		<div class="login-join-text">
			<strong>아직 회원이 아니신가요?</strong><br>
			회원으로 가입하시면 다양한 서비스를 받으실 수 있습니다.
		</div>
		<?php if(wp_registration_url()):?>
			<a href="<?php echo esc_url(wp_registration_url())?>">회원가입</a>
		<?php endif?>
		</div>
	</form>
</div>

<?php else:?>

<!-- 영문 -->
<div class="cosmosfarm-members-custom-form custom-signin-form <?php echo esc_attr($option->skin)?>">
	<form method="post" action="<?php echo esc_url($login_action_url)?>">
		<input type="hidden" name="redirect_to" value="<?php echo esc_url($redirect_to)?>">
		<input type="hidden" name="a" value="login">

		<div class="login-body">
			<p class="login-txt"><?php echo __('PSCORE is operated by a membership system ', 'cosmosfarm-members')?><br><?php echo __('Please access after <b>logging in</b>.', 'cosmosfarm-members')?></p>
			<div class="login-form">
				<?php if($option->allow_email_login):?>
					<div class="div_text">
						<input name="log" type="text" id="log" class="username input_none poplogin_textbox" placeholder="<?php echo __('E-mail', 'cosmosfarm-members')?>">
					</div>
				<?php else:?>
					<div class="div_text">
						<input name="log" type="text" id="log" class="username input_none poplogin_textbox" placeholder="<?php echo __('ID', 'cosmosfarm-members')?>">
					</div>
				<?php endif?>
				<div class="div_text">
					<input name="pwd" type="password" id="pwd" class="password input_none poplogin_textbox" placeholder="<?php echo __('Password', 'cosmosfarm-members')?>">
				</div>
				<input type="submit" class="buttons submit" value="<?php echo __('Log In', 'cosmosfarm-members')?>">
			</div>
			<div class="login-save">
				<input name="rememberme" type="checkbox" id="rememberme" value="forever"><label for="rememberme"><?php echo __('Keep me signed in', 'cosmosfarm-members')?></label>
				<p>
					<?php if(get_cosmosfarm_members_profile_url()):?>
						<a href="<?php echo esc_url(get_permalink('521'))?>" class="btn-find-id"><?php echo __('Forgot Username', 'cosmosfarm-members')?></a>
						<a href="<?php echo esc_url(get_permalink('523'))?>" class="btn-find-pw"><?php echo __('Forgot Password', 'cosmosfarm-members')?></a>
					<?php endif?>
				</p>
			</div>
		</div>
		<div class="login-join-info">
		<div class="login-join-text">
			<strong><?php echo __('Not a Member of PSCORE?', 'cosmosfarm-members')?></strong><br>
			<?php echo __('If you register as a member, you will be able to utilize various services.', 'cosmosfarm-members')?>
		</div>
		<?php if(wp_registration_url()):?>
			<a href="<?php echo esc_url(wp_registration_url())?>"><?php echo __('Register', 'cosmosfarm-members')?></a>
		<?php endif?>
		</div>
	</form>
</div>

<?php endif?>
