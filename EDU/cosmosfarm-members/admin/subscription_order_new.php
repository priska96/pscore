<?php if(!defined('ABSPATH')) exit;?>
<div class="wrap">
	<div style="float:left;margin:7px 8px 0 0;width:36px;height:34px;background:url(<?php echo COSMOSFARM_MEMBERS_URL . '/images/icon-big.png'?>) left top no-repeat;"></div>
	<h1 class="wp-heading-inline"><?php echo esc_html(edu_members_label('코스모스팜 회원관리')); ?></h1>
	<a href="<?php echo admin_url('admin.php?page=cosmosfarm_subscription_order&action=order_new')?>" class="page-title-action"><?php echo esc_html(edu_members_label('주문 추가하기')); ?></a>
	<a href="https://www.cosmosfarm.com/" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('홈페이지')); ?></a>
	<a href="https://www.cosmosfarm.com/threads" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('커뮤니티')); ?></a>
	<a href="https://www.cosmosfarm.com/support" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('고객지원')); ?></a>
	<a href="https://blog.cosmosfarm.com/" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('블로그')); ?></a>
	<p><?php echo esc_html(edu_members_label('코스모스팜 회원관리는 한국형 회원가입 레이아웃과 기능을 제공합니다.')); ?></p>
	
	<hr class="wp-header-end">
	
	<form method="post" action="<?php echo admin_url('admin-post.php')?>">
		<?php wp_nonce_field('cosmosfarm-members-order-new', 'cosmosfarm-members-order-new-nonce')?>
		<input type="hidden" name="action" value="cosmosfarm_members_order_new">
		<table class="form-table">
			<tbody>			
				<tr valign="top">
					<th scope="row"><label for="order_title"><?php echo esc_html(edu_members_label('상품')); ?></label></th>
					<td>
						<select id="order_title" name="product_id" onchange="cosmosfarm_members_search_product(this.value)">
							<option value=""><?php echo esc_html(edu_members_label('상품 선택')); ?></option>
							<?php foreach($product_list->posts as $item):?>
							<option value="<?php echo $item->ID?>"><?php echo $item->post_title?></option>
							<?php endforeach?>
						</select>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_price"><?php echo esc_html(edu_members_label('가격')); ?></label></th>
					<td>
						<input type="number" id="order_price" name="order_price" value="0"><?php echo esc_html(edu_members_label('원')); ?>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_start_datetime"><?php echo esc_html(edu_members_label('시작일')); ?></label></th>
					<td>
						<input type="text" name="order_start_year" size="4" maxlength="4" value="<?php echo date('Y', current_time('timestamp'))?>"><?php echo esc_html(edu_members_label('년')); ?>
						<input type="text" name="order_start_month" size="2" maxlength="2" value="<?php echo date('m', current_time('timestamp'))?>"><?php echo esc_html(edu_members_label('월')); ?>
						<input type="text" name="order_start_day" size="2" maxlength="2" value="<?php echo date('d', current_time('timestamp'))?>"><?php echo esc_html(edu_members_label('일')); ?>
						<input type="text" name="order_start_hour" size="2" maxlength="2" value="<?php echo date('H', current_time('timestamp'))?>"><?php echo esc_html(edu_members_label('시')); ?>
						<input type="text" name="order_start_minute" size="2" maxlength="2" value="<?php echo date('i', current_time('timestamp'))?>"><?php echo esc_html(edu_members_label('분')); ?>
					</td>
				</tr>
				<tr valign="top" class="order_end_datetime">
					<th scope="row"><label for="order_end_datetime"><?php echo esc_html(edu_members_label('만료일')); ?></label></th>
					<td>
						<input type="text" name="order_end_year" size="4" maxlength="4" value=""><?php echo esc_html(edu_members_label('년')); ?>
						<input type="text" name="order_end_month" size="2" maxlength="2" value=""><?php echo esc_html(edu_members_label('월')); ?>
						<input type="text" name="order_end_day" size="2" maxlength="2" value=""><?php echo esc_html(edu_members_label('일')); ?>
						<input type="text" name="order_end_hour" size="2" maxlength="2" value=""><?php echo esc_html(edu_members_label('시')); ?>
						<input type="text" name="order_end_minute" size="2" maxlength="2" value=""><?php echo esc_html(edu_members_label('분')); ?>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="user_login"><?php echo esc_html(edu_members_label('사용자 아이디')); ?></label></th>
					<td>
						<input type="text" id="user_login" name="user_login" placeholder="<?php echo esc_attr(edu_members_label('사용자 검색')); ?>" autocomplete="off">
						<p class="description"><?php echo esc_html(edu_members_label('사용자의 아이디(user_login) 또는 이메일(user_email)로 검색할 수 있습니다.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_subscription_role"><?php echo esc_html(edu_members_label('사용자 역할(Role)')); ?></label></th>
					<td>
						<select id="order_subscription_role" name="order_subscription_role">
							<option value=""><?php echo esc_html(edu_members_label('역할 변경 없음')); ?></option>
							<?php foreach(get_editable_roles() as $key=>$value): if($key == 'administrator') continue;?>
							<option value="<?php echo $key?>"><?php echo edu_members_label(_x($value['name'], 'User role'))?></option>
							<?php endforeach?>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('이용기간 동안 사용자의 역할(Role)을 변경합니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('역할(Role) 관리는')); ?> <a href="https://ko.wordpress.org/plugins/user-role-editor/" onclick="window.open(this.href);return false;">User Role Editor</a> <?php echo esc_html(edu_members_label('플러그인으로 가능합니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('역할(Role) 변경은 다른 상품 혹은 다른 기능과 충돌에 유의해주세요.')); ?></p>
					</td>
				</tr>
			</tbody>
		</table>
		<p class="submit">
			<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_members_label('주문 추가하기')); ?>">
		</p>
	</form>
</div>
<div class="clear"></div>
<script>
jQuery(document).ready(function(){
	var order_end_year = jQuery('input[name="order_end_year"]').val();
	var order_end_month = jQuery('input[name="order_end_month"]').val();
	var order_end_day = jQuery('input[name="order_end_day"]').val();
	
	if(!(order_end_year && order_end_month && order_end_day)){
		jQuery('.order_end_datetime').hide();
	}
	
	jQuery('#user_login').autocomplete({
		minLength: 0,
		source: function(request, response){
			var keyword = request.term;
			jQuery.post(cosmosfarm_members_admin_settings.post_url, {action:'cosmosfarm_members_search_users', keyword:keyword, security:cosmosfarm_members_admin_settings.ajax_nonce}, function(res){
				response(jQuery.ui.autocomplete.filter(res, keyword));
			});
		},
		focus: function(event, ui){
			return true;
		},
		select: function(event, ui){
			this.value = ui.item.value;
			return false;
		}
	});
	jQuery('#user_login').focus(function(){
		jQuery(this).autocomplete('search', jQuery(this).val());
	});
});

function cosmosfarm_members_search_product(product_id){
	if(product_id){
		jQuery.post(cosmosfarm_members_admin_settings.post_url,{action:'cosmosfarm_members_search_product', product_id:product_id, security:cosmosfarm_members_admin_settings.ajax_nonce}, function(res){
			jQuery('input[name="order_price"]').val(res.order_price);
			
			if(typeof res.order_end_date === 'undefined'){
				jQuery('input[name="order_end_year"]').val('');
				jQuery('input[name="order_end_month"]').val('');
				jQuery('input[name="order_end_minute"]').val('');
				jQuery('input[name="order_end_hour"]').val('');
				jQuery('input[name="order_end_day"]').val('');
				jQuery('.order_end_datetime').hide();
			}
			else{
				jQuery('.order_end_datetime').show();
				jQuery('input[name="order_end_year"]').val(res.order_end_date.order_end_year);
				jQuery('input[name="order_end_month"]').val(res.order_end_date.order_end_month);
				jQuery('input[name="order_end_minute"]').val(res.order_end_date.order_end_minute);
				jQuery('input[name="order_end_hour"]').val(res.order_end_date.order_end_hour);
				jQuery('input[name="order_end_day"]').val(res.order_end_date.order_end_day);
			}
			
			jQuery('select[name="order_subscription_role"]').val(res.order_subscription_role);
		});
	}
	else{
		jQuery('input[name="order_price"]').val(0);
		
		jQuery('input[name="order_end_year"]').val('');
		jQuery('input[name="order_end_month"]').val('');
		jQuery('input[name="order_end_minute"]').val('');
		jQuery('input[name="order_end_hour"]').val('');
		jQuery('input[name="order_end_day"]').val('');
		jQuery('.order_end_datetime').hide();
		
		jQuery('select[name="order_subscription_role"]').val('');
	}
}
</script>