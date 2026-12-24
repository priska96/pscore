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
		<?php wp_nonce_field('cosmosfarm-members-order-save', 'cosmosfarm-members-order-save-nonce')?>
		<input type="hidden" name="action" value="cosmosfarm_members_order_save">
		<input type="hidden" name="order_id" value="<?php echo $order->ID()?>">
		<table class="form-table subscription-order">
			<tbody>
				<tr valign="top">
					<th scope="row"><label for="order_post_date"><?php echo esc_html(edu_members_label('날짜')); ?></label></th>
					<td>
						<?php echo $order->post_date?>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_product_id"><?php echo esc_html(edu_members_label('상품')); ?></label></th>
					<td>
						<select id="order_product_id" name="order_product_id">
							<option value=""><?php echo esc_html(edu_members_label('상품 선택')); ?></option>
							<?php foreach($product_list->posts as $item):?>
							<option value="<?php echo $item->ID?>"<?php if($item->ID == $product->ID()):?> selected<?php endif?>><?php echo $item->post_title?></option>
							<?php endforeach?>
						</select>
						<p><?php echo $order->title()?> <a class="button" href="<?php echo admin_url("admin.php?page=cosmosfarm_subscription_product&product_id=".$product->ID())?>"><?php echo esc_html(edu_members_label('상품편집')); ?></a></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_title"><?php echo esc_html(edu_members_label('사용자')); ?></label></th>
					<td>
						<?php echo $user->display_name?>(<?php echo $user->user_login?>)
						<p><a class="button" href="mailto:<?php echo $user->user_email?>" target="_blank" title="<?php echo esc_attr(edu_members_label('이메일 보내기')); ?>"><?php echo $user->user_email?></a> <a class="button" href="<?php echo admin_url("user-edit.php?user_id={$user->ID}")?>"><?php echo esc_html(edu_members_label('사용자 편집')); ?></a></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_title"><?php echo esc_html(edu_members_label('주문자명')); ?></label></th>
					<td>
						<?php echo $order->buyer_name?>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_title"><?php echo esc_html(edu_members_label('이메일')); ?></label></th>
					<td>
						<?php if($order->buyer_email):?><a href="mailto:<?php echo $order->buyer_email?>" target="_blank" title="<?php echo esc_attr(edu_members_label('이메일 보내기')); ?>"><?php echo $order->buyer_email?></a><?php endif?>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_title"><?php echo esc_html(edu_members_label('전화번호')); ?></label></th>
					<td>
						<?php echo $order->buyer_tel?>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_price"><?php echo esc_html(edu_members_label('가격')); ?></label></th>
					<td>
						<?php
						if($order->pay_count() == '1'){
							if($order->subscription_first_free()){
								echo edu_members_label('0원 (첫 결제 무료)');
							}
							else{
								echo cosmosfarm_members_currency_format($order->first_price());
							}
						}
						else{
							echo cosmosfarm_members_currency_format($order->price());
						}
						?>
						<p><input type="number" id="order_price" name="order_price" value="<?php echo floatval(get_post_meta($order->ID(), 'price', true))?>"></p>
						<p class="description"><?php echo esc_html(edu_members_label('실제 저장된 가격을 변경할 수 있습니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('정기결제의 경우 다음 정기결제에 영향을 줄 수 있기 때문에 이유가 없다면 변경하지 마세요.')); ?></p>
						<?php if($order->receipt_url):?>
						<p><a class="button" href="<?php echo $order->receipt_url?>" target="_blank" title="<?php echo esc_attr(edu_members_label('영수증')); ?>"><?php echo esc_html(edu_members_label('영수증')); ?></a></p>
						<?php endif?>
					</td>
				</tr>
				<?php if($order->imp_uid):?>
				<tr valign="top">
					<th scope="row"><label for="order_status"><?php echo esc_html(edu_members_label('결제 상태')); ?></label></th>
					<td>
						<select name="order_status">
							<option value="paid"<?php if($order->status() == 'paid'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('결제됨')); ?></option>
							<option value="cancelled"<?php if($order->status() == 'cancelled'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('취소됨')); ?></option>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('결제 상태를 바꿔도 금액은 환불되지 않기 때문에 특별한 경우가 아니라면 임의로 변경하지 마세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('실제 금액을 환불하고 주문을 취소하시려면 \'환불하기\' 버튼을 눌러주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('아임포트에서 환불된 주문이라서 \'환불하기\'가 동작하지 않는다면 만료일을 현재 시간으로 변경하세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('부분 환불이 필요한 경우 아임포트 웹사이트에서 진행해주세요. (워드프레스 내에서는 업데이트 예정)')); ?></p>
						<p><button type="button" class="button" onclick="cosmosfarm_members_order_cancel('<?php echo $order->ID()?>')"><?php echo esc_html(edu_members_label('전액 환불하기')); ?></button></p>
					</td>
				</tr>
				<?php endif?>
				<tr valign="top">
					<th scope="row"><label for="order_subscription_type"><?php echo esc_html(edu_members_label('이용기간')); ?></label></th>
					<td>
						<?php if($order->subscription_type() == 'onetime'):?><?php echo esc_html(edu_members_label('계속사용')); ?><?php endif?>
						<?php if($order->subscription_type() == 'daily'):?><?php echo esc_html(edu_members_label('1일')); ?><?php endif?>
						<?php if($order->subscription_type() == 'weekly'):?><?php echo esc_html(edu_members_label('1주일')); ?><?php endif?>
						<?php if($order->subscription_type() == 'monthly'):?><?php echo esc_html(edu_members_label('1개월')); ?><?php endif?>
					</td>
				</tr>
				<?php if($order->subscription_type() != 'onetime'):?>
				<tr valign="top">
					<th scope="row"><label for="order_subscription_active"><?php echo esc_html(edu_members_label('정기결제')); ?></label></th>
					<td>
						<select id="order_subscription_active" name="order_subscription_active">
							<option value=""><?php echo esc_html(edu_members_label('자동 결제 없음')); ?></option>
							<option value="1"<?php if($order->subscription_active()):?> selected<?php endif?>><?php echo esc_html(edu_members_label('이용기간 만료 후 자동 결제')); ?></option>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('결제 상태가 \'결제됨\' 상태일 경우에 동작합니다.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_subscription_next"><?php echo esc_html(edu_members_label('정기결제 상태')); ?></label></th>
					<td>
						<span class="subscription-next-<?php echo $order->subscription_next()?>"><?php echo $order->subscription_next_format()?></span>
						<p>
							<select id="order_subscription_next" name="order_subscription_next">
								<option value="wait"<?php if($order->subscription_next() == 'wait'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('진행중')); ?></option>
								<option value="cancel"<?php if($order->subscription_next() == 'cancel'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('취소됨')); ?></option>
								<option value="expiry"<?php if($order->subscription_next() == 'expiry'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('만료됨')); ?></option>
							</select>
						</p>
						<p class="description"><?php echo esc_html(edu_members_label('만료된 상태를 진행중으로 변경하면 다시 정기결제가 실행될 수 있습니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('정기결제가 중복으로 실행될 수 있기 때문에 이유가 없다면 상태를 변경하지 마세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_pay_count"><?php echo esc_html(edu_members_label('정기결제 회차')); ?></label></th>
					<td>
						<p><input type="number" id="order_pay_count" name="order_pay_count" value="<?php echo $order->pay_count()?>"> <?php echo esc_html(edu_members_label('회차')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('일반결제는 1로 표시되며 빌링결제(정기결제)는 몇 번 자동 결제했는지 회차를 표시합니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('설정을 변경하면 다음 정기결제 시 이어서 적용됩니다.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_start_datetime"><?php echo esc_html(edu_members_label('시작일')); ?></label></th>
					<td>
						<?php if($order->end_datetime()):?>
						<?php echo date('Y-m-d H:i', strtotime($order->start_datetime()))?>
						<?php else:?>
						<?php echo esc_html(edu_members_label('제한없음')); ?>
						<?php endif?>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_end_datetime"><?php echo esc_html(edu_members_label('만료일')); ?></label></th>
					<td>
						<?php if($order->end_datetime()):?>
						<input type="text" name="order_end_year" size="4" maxlength="4" value="<?php echo date('Y', strtotime($order->end_datetime()))?>"><?php echo esc_html(edu_members_label('년')); ?>
						<input type="text" name="order_end_month" size="2" maxlength="2" value="<?php echo date('m', strtotime($order->end_datetime()))?>"><?php echo esc_html(edu_members_label('월')); ?>
						<input type="text" name="order_end_day" size="2" maxlength="2" value="<?php echo date('d', strtotime($order->end_datetime()))?>"><?php echo esc_html(edu_members_label('일')); ?>
						<input type="text" name="order_end_hour" size="2" maxlength="2" value="<?php echo date('H', strtotime($order->end_datetime()))?>"><?php echo esc_html(edu_members_label('시')); ?>
						<input type="text" name="order_end_minute" size="2" maxlength="2" value="<?php echo date('i', strtotime($order->end_datetime()))?>"><?php echo esc_html(edu_members_label('분')); ?>
						<p class="description"><?php echo esc_html(edu_members_label('만료일을 현재시간 혹은 이전 시간으로 변경하면 정기결제 상태가 만료됩니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('정기결제 상태가 만료될 경우 자동 결제를 사용하고 있다면 자동으로 결제되고 연장됩니다.')); ?></p>
						<?php else:?>
						<?php echo esc_html(edu_members_label('제한없음')); ?>
						<?php endif?>
					</td>
				</tr>
				<?php endif?>
				<tr valign="top">
					<th scope="row"><label for=""><?php echo esc_html(edu_members_label('사용자 역할(Role)')); ?></label></th>
					<td>
						<?php if($order->subscription_role()):?>
						<?php echo esc_html(edu_members_label('결제전')); ?>
						<select id="order_subscription_prev_role" name="order_subscription_prev_role">
							<?php foreach(get_editable_roles() as $key=>$value): if($key == 'administrator') continue;?>
							<option value="<?php echo $key?>"<?php if($order->subscription_prev_role() == $key):?> selected<?php endif?>><?php echo edu_members_label(_x($value['name'], 'User role'))?></option>
							<?php endforeach?>
						</select>
						→
						<?php echo esc_html(edu_members_label('결제후')); ?>
						<select id="order_subscription_role" name="order_subscription_role">
							<?php foreach(get_editable_roles() as $key=>$value): if($key == 'administrator') continue;?>
							<option value="<?php echo $key?>"<?php if($order->subscription_role() == $key):?> selected<?php endif?>><?php echo edu_members_label(_x($value['name'], 'User role'))?></option>
							<?php endforeach?>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('설정을 변경하면 다음 정기결제 시 이어서 적용됩니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('정기결제가 종료되면 결제전 역할로 되돌아갑니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('정기결제 상태가 \'만료됨\'인 경우에는 무시됩니다.')); ?></p>
						<?php else:?>
						<?php echo esc_html(edu_members_label('역할 변경 없음')); ?>
						<?php endif?>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="order_comment"><?php echo esc_html(edu_members_label('결제 메모')); ?></label></th>
					<td>
						<textarea id="order_comment" name="order_comment" rows="3" class="regular-text"><?php echo esc_textarea($order->order_comment())?></textarea>
						<p class="description"><?php echo esc_html(edu_members_label('결제 관련해서 메모를 입력해두세요.')); ?></p>
					</td>
				</tr>
			</tbody>
		</table>
		
		<p class="submit">
			<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_members_label('변경 사항 저장')); ?>">
		</p>
		
		<hr>
		
		<table class="form-table">
			<tbody>
				<?php
				$fields = $product->fields();
				$fields_count = count($fields);
				for($index=0; $index<$fields_count; $index++){
					if($fields[$index]['type'] == 'hr') continue;
					if($fields[$index]['type'] == 'zip'){
						echo $order->get_order_field_template($fields[$index++], $fields[$index++], $fields[$index]);
					}
					else{
						echo $order->get_order_field_template($fields[$index]);
					}
				}
				?>
			</tbody>
		</table>
		
		<p class="submit">
			<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_members_label('변경 사항 저장')); ?>">
		</p>
	</form>
	
	<ul class="cosmosfarm-members-news-list">
		<?php
		foreach(get_cosmosfarm_members_news_list() as $news_item):?>
		<li>
			<a href="<?php echo esc_url($news_item->url)?>" target="<?php echo esc_attr($news_item->target)?>" style="text-decoration:none"><?php echo esc_html($news_item->title)?></a>
		</li>
		<?php endforeach?>
	</ul>
</div>
<div class="clear"></div>