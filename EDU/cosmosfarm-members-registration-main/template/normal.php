<div class="contactPara">
	<div class="smTit">
		<h2 class="smIco03"><?php echo __('Basic information', 'cosmosfarm-members-registration-main')?></h2>
		<em><span class="mark">*</span> <?php echo __('is mandatory', 'cosmosfarm-members-registration-main')?> </em>
	</div>
	<ul class="globalFormList type1">
		<li class="input-text essential">
			<label for="username"><?php echo __('ID', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text">
				<div class="add-buttons">
					<input name="username" type="text" id="username" value="<?php echo $username?>" class="textbox" required="" placeholder="<?php echo __('Only English and numeric combinations are allowed', 'cosmosfarm-members-registration-main')?>">
					<div class="add-buttons-wrap">
						<button type="button" onclick="cosmosfarm_members_exists_check('username')"><?php echo __('Duplication check', 'cosmosfarm-members-registration-main')?></button>
					</div>
				</div>
			</div>
		</li>
		<li class="input-text essential">
			<label for="password"><?php echo __('Password', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><input name="password" type="password" id="password" class="textbox" required=""></div>
		</li>
		<li class="input-text essential">
			<label for="confirm_password"><?php echo __('Confirm Password', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><input name="confirm_password" type="password" id="confirm_password" class="textbox" required=""></div>
		</li>
		<li class="input-text essential">
			<label for="first_name"><?php echo __('Name', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><input name="first_name" type="text" id="first_name" value="<?php echo $first_name?>" class="textbox" required=""></div>
		</li>
		<li class="input-text essential">
			<label for="display_name"><?php echo __('Nickname', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><input name="display_name" type="text" id="display_name" value="<?php echo $display_name?>" class="textbox" required=""></div>
		</li>
		<li class="input-text essential">
			<label for="user_email"><?php echo __('E-mail', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><div class="add-buttons"><input name="user_email" type="email" id="user_email" value="<?php echo $user_email?>" class="textbox" required=""><div class="add-buttons-wrap"><button type="button" onclick="cosmosfarm_members_exists_check('user_email')"><?php echo __('Duplication check', 'cosmosfarm-members-registration-main')?></button></div></div></div>
		</li>
		<li class="input-text">
			<label for="newsletter"><?php echo __('Newsletter', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><label for="newsletter"><input name="newsletter" type="checkbox" id="newsletter" value="agree"<?php if($newsletter):?> checked<?php endif?>><span class="checkbox-label"><?php echo __('Subscribe to our e-mail newsletter, if this is not checked, you will not receive our group e-mails', 'cosmosfarm-members-registration-main')?></span></label></div>
		</li>
		<li class="input-text essential">
			<label for="billing_phone"><?php echo __('Phone Number', 'cosmosfarm-members-registration-main')?></label>
			<div class="div_text"><input name="billing_phone" type="text" id="billing_phone" value="<?php echo $newsletter?>" class="textbox" required=""></div>
		</li>
	</ul>
</div>
