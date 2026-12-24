<?php if(!defined('ABSPATH')) exit;?>
<div class="wrap">
	<div style="float:left;margin:7px 8px 0 0;width:36px;height:34px;background:url(<?php echo COSMOSFARM_MEMBERS_URL . '/images/icon-big.png'?>) left top no-repeat;"></div>
	<h1 class="wp-heading-inline"><?php echo esc_html(edu_members_label('코스모스팜 회원관리')); ?></h1>
	<a href="https://www.cosmosfarm.com/" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('홈페이지')); ?></a>
	<a href="https://www.cosmosfarm.com/threads" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('커뮤니티')); ?></a>
	<a href="https://www.cosmosfarm.com/support" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('고객지원')); ?></a>
	<a href="https://blog.cosmosfarm.com/" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('블로그')); ?></a>
	<p><?php echo esc_html(edu_members_label('코스모스팜 회원관리는 한국형 회원가입 레이아웃과 기능을 제공합니다.')); ?></p>
	
	<hr class="wp-header-end">
	
	<form method="post" action="<?php echo admin_url('admin-post.php')?>">
		<?php wp_nonce_field('cosmosfarm-members-subscription-save', 'cosmosfarm-members-subscription-save-nonce')?>
		<input type="hidden" name="action" value="cosmosfarm_members_subscription_save">
		<table class="form-table">
			<tbody>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_builtin_pg"><?php echo esc_html(edu_members_label('PG사 선택')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_builtin_pg" name="cosmosfarm_members_builtin_pg">
							<option value=""><?php echo esc_html(edu_members_label('선택하세요')); ?></option>
							<option value="inicis"<?php if($option->builtin_pg == 'inicis'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('이니시스')); ?></option>
							<option value="iamport"<?php if($option->builtin_pg == 'iamport'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('아임포트')); ?></option>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('정기결제 기능을 사용하기 위해서는 빌링결제를 선택해주세요.')); ?></p>
						<p class="description"><a href="https://blog.cosmosfarm.com/?p=170" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('PG 가입시 일반결제와 빌링결제 차이 알아보기')); ?></a></p>
					</td>
				</tr>
				<?php
				$pg = cosmosfarm_members_load_pg('inicis');
				?>
				<?php if($option->builtin_pg == 'inicis'):?>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_builtin_pg_inicis_mid"><?php echo esc_html(edu_members_label('상점아이디(MID)')); ?></label></th>
					<td>
						<input type="text" id="cosmosfarm_members_builtin_pg_inicis_mid" name="cosmosfarm_members_builtin_pg_inicis_mid" class="regular-text" value="<?php echo get_option('cosmosfarm_members_builtin_pg_inicis_mid', '')?>">
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_builtin_pg_inicis_sign_key">Sign Key</label></th>
					<td>
						<input type="text" id="cosmosfarm_members_builtin_pg_inicis_sign_key" name="cosmosfarm_members_builtin_pg_inicis_sign_key" class="regular-text" value="<?php echo get_option('cosmosfarm_members_builtin_pg_inicis_sign_key', '')?>">
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_builtin_pg_inicis_merchant_key">Merchant Key</label></th>
					<td>
						<input type="text" id="cosmosfarm_members_builtin_pg_inicis_merchant_key" name="cosmosfarm_members_builtin_pg_inicis_merchant_key" class="regular-text" value="<?php echo get_option('cosmosfarm_members_builtin_pg_inicis_merchant_key', '')?>">
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_builtin_pg_inicis_api_key">API Key</label></th>
					<td>
						<input type="text" id="cosmosfarm_members_builtin_pg_inicis_api_key" name="cosmosfarm_members_builtin_pg_inicis_api_key" class="regular-text" value="<?php echo get_option('cosmosfarm_members_builtin_pg_inicis_api_key', '')?>">
					</td>
				</tr>
				<?php elseif($option->builtin_pg == 'iamport'):?>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_policy_privacy"><?php echo esc_html(edu_members_label('아임포트')); ?></label></th>
					<td>
						<p class="description"><?php echo esc_html(edu_members_label('아임포트는 국내외 주요 PG사와의 연동을 지원합니다.')); ?><br>
<?php echo esc_html(edu_members_label('코스모스팜은 아임포트 서비스와 연동해 쉽고 편리하게 정기결제 기능을 제공합니다.')); ?><br>
<?php echo esc_html(edu_members_label('실제 정기결제 기능을 사용하기 위해서 아임포트와 PG사 가입이 필요합니다.')); ?><br>
<?php echo esc_html(edu_members_label('PG사 가입은 아임포트에 문의해주세요.')); ?> <a href="https://www.iamport.kr/" onclick="window.open(this.href);return false;">https://www.iamport.kr/</a><br>
<?php echo esc_html(edu_members_label('아임포트에 로그인 후')); ?> <a href="https://admin.iamport.kr/settings" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('시스템설정')); ?></a><?php echo esc_html(edu_members_label('에 있는 정보를 입력해주세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_iamport_id"><?php echo esc_html(edu_members_label('가맹점 식별코드')); ?></label> <span style="font-size:12px;color:red;"><?php echo esc_html(edu_members_label('(필수)')); ?></span></th>
					<td>
						<input type="text" id="cosmosfarm_members_iamport_id" name="cosmosfarm_members_iamport_id" class="regular-text" value="<?php echo $option->iamport_id?>">
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_iamport_api_key"><?php echo esc_html(edu_members_label('REST API 키')); ?></label> <span style="font-size:12px;color:red;"><?php echo esc_html(edu_members_label('(필수)')); ?></span></th>
					<td>
						<input type="text" id="cosmosfarm_members_iamport_api_key" name="cosmosfarm_members_iamport_api_key" class="regular-text" value="<?php echo $option->iamport_api_key?>">
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_iamport_api_secret">REST API secret</label> <span style="font-size:12px;color:red;"><?php echo esc_html(edu_members_label('(필수)')); ?></span></th>
					<td>
						<input type="text" id="cosmosfarm_members_iamport_api_secret" name="cosmosfarm_members_iamport_api_secret" class="regular-text" value="<?php echo $option->iamport_api_secret?>">
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_iamport_pg_mid"><?php echo esc_html(edu_members_label('PG상점아이디')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
					<td>
						<input type="text" id="cosmosfarm_members_iamport_pg_mid" name="cosmosfarm_members_iamport_pg_mid" class="regular-text" value="<?php echo $option->iamport_pg_mid?>">
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_pg_type"><?php echo esc_html(edu_members_label('결제방식(Beta)')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_pg_type" name="cosmosfarm_members_subscription_pg_type">
							<option value=""><?php echo esc_html(edu_members_label('빌링결제')); ?></option>
							<option value="general"<?php if($option->subscription_pg_type == 'general'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('일반결제 (실험적인 기능)')); ?></option>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('정기결제 기능을 사용하기 위해서는 빌링결제를 선택해주세요.')); ?></p>
						<p class="description"><a href="https://blog.cosmosfarm.com/?p=170" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('PG 가입시 일반결제와 빌링결제 차이 알아보기')); ?></a></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_pg"><?php echo esc_html(edu_members_label('빌링결제 PG사')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_pg" name="cosmosfarm_members_subscription_pg">
							<option value=""><?php echo esc_html(edu_members_label('사용안함')); ?></option>
							<option value="nice"<?php if($option->subscription_pg == 'nice'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('나이스정보통신')); ?></option>
							<option value="jtnet"<?php if($option->subscription_pg == 'jtnet'):?> selected<?php endif?>>JTNet(tPay)</option>
							<option value="html5_inicis"<?php if($option->subscription_pg == 'html5_inicis'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('KG이니시스(웹표준결제창)')); ?></option>
							<option value="kcp_billing"<?php if($option->subscription_pg == 'kcp_billing'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('NHN KCP 빌링결제(엔에이치엔한국사이버결제)')); ?></option>
							<option value="kakaopay"<?php if($option->subscription_pg == 'kakaopay'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('[간편결제] 카카오페이')); ?></option>
							<option value="kakao"<?php if($option->subscription_pg == 'kakao'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('[간편결제] 카카오페이(삭제예정)')); ?></option>
							<option value="danal_tpay"<?php if($option->subscription_pg == 'danal_tpay'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('다날-신용카드/계좌이체/가상계좌')); ?></option>
							<option value="danal"<?php if($option->subscription_pg == 'danal'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('다날-휴대폰소액결제')); ?></option>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('사전에 가입된 PG사를 선택해주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('나이스정보통신을 선택하면 보안 프로그램 설치 없이 PC, 맥, 모바일에서 결제 진행이 가능합니다.')); ?></p>
						<p class="description"><a href="https://docs.iamport.kr/admin/test-mode" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('정기결제 테스트모드 설정 방법')); ?></a></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_general_pg"><?php echo esc_html(edu_members_label('일반결제 PG사')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_general_pg" name="cosmosfarm_members_subscription_general_pg">
							<option value=""><?php echo esc_html(edu_members_label('사용안함')); ?></option>
							<option value="html5_inicis"<?php if($option->subscription_general_pg == 'html5_inicis'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('KG이니시스(웹표준결제창)')); ?></option>
							<option value="kcp"<?php if($option->subscription_general_pg == 'kcp'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('NHN KCP(엔에이치엔한국사이버결제)')); ?></option>
							<option value="nice"<?php if($option->subscription_general_pg == 'nice'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('나이스정보통신')); ?></option>
							<option value="jtnet"<?php if($option->subscription_general_pg == 'jtnet'):?> selected<?php endif?>>JTNet(tPay)</option>
							<option value="uplus"<?php if($option->subscription_general_pg == 'uplus'):?> selected<?php endif?>>LGU+</option>
							<option value="kakaopay"<?php if($option->subscription_general_pg == 'kakaopay'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('[간편결제] 카카오페이')); ?></option>
							<option value="kakao"<?php if($option->subscription_general_pg == 'kakao'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('[간편결제] 카카오페이(삭제예정)')); ?></option>
							<option value="danal_tpay"<?php if($option->subscription_general_pg == 'danal_tpay'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('다날-신용카드/계좌이체/가상계좌')); ?></option>
							<option value="danal"<?php if($option->subscription_general_pg == 'danal'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('다날-휴대폰소액결제')); ?></option>
							<option value="paypal"<?php if($option->subscription_general_pg == 'paypal'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('페이팔-Express Checkout')); ?></option>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('사전에 가입된 PG사를 선택해주세요.')); ?></p>
					</td>
				</tr>
				<?php endif?>
				<tr valign="top">
					<th scope="row"></th>
					<td>
						<p class="description"><?php echo esc_html(edu_members_label('※ 반드시 서버에 SSL인증서가 설치되어 있고 항상 https로 접속되어야 합니다. 홈페이지를 https로 접속할 수 없다면 정기결제 기능을 사용해선 안됩니다.')); ?></p>
						<p class="description">※ <a href="https://blog.cosmosfarm.com/?p=906" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('웹호스팅 무료 SSL 인증서 설치하기 방법')); ?></a><?php echo esc_html(edu_members_label('을 참고해서 웹호스팅에 SSL 인증서를 설치해주세요.')); ?></p>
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
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_checkout_page_id"><?php echo esc_html(edu_members_label('정기결제 주문 페이지')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_checkout_page_id" name="cosmosfarm_members_subscription_checkout_page_id">
							<option value=""><?php echo esc_html(edu_members_label('사용안함')); ?></option>
							<?php foreach(get_pages() as $page):?>
							<option value="<?php echo $page->ID?>"<?php if($option->subscription_checkout_page_id == $page->ID):?> selected<?php endif?>><?php echo $page->post_title?></option>
							<?php endforeach?>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('사용자가 상품을 결제하기 위해 표시되는 결제 페이지입니다.')); ?></p>
						<p class="description"><code>[cosmosfarm_members_subscription_checkout]</code> <?php echo esc_html(edu_members_label('숏코드가 삽입된 페이지를 선택해주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('다른 페이지와 겹치지 않게 새로운 페이지를 만들어주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('레이아웃은')); ?> <code><?php echo esc_html(edu_members_label('/wp-content/plugins/cosmosfarm-members/skin/사용중인스킨/subscription-checkout.php')); ?></code> <?php echo esc_html(edu_members_label('파일을 편집해주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('또는 테마에')); ?> <code><?php echo esc_html(edu_members_label('/wp-content/themes/사용중인테마/cosmosfarm-members/subscription-checkout.php')); ?></code> <?php echo esc_html(edu_members_label('파일을 추가해서 편집해주세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_checkout_view_mode"><?php echo esc_html(edu_members_label('비회원 주문시 동작')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_checkout_view_mode" name="cosmosfarm_members_subscription_checkout_view_mode">
							<option value=""><?php echo esc_html(edu_members_label('회원가입 및 로그인 사용자만 결제 가능')); ?></option>
							<option value="view_reg"<?php if($option->subscription_checkout_view_mode == 'view_reg'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('결제 페이지에 회원가입 폼 표시')); ?></option>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('비회원이 주문 페이지에 접근하면 어떻게 동작할지 선택합니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('회원가입 폼을 표시하면 결제를 빠르게 진행할 수 있지만 회원가입 시 필수 정보를 받지 못할 수 있습니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('장단점을 비교해보고 선택하세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_orders_page_id"><?php echo esc_html(edu_members_label('주문 목록 페이지')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_orders_page_id" name="cosmosfarm_members_subscription_orders_page_id">
							<option value=""><?php echo esc_html(edu_members_label('사용안함')); ?></option>
							<?php foreach(get_pages() as $page):?>
							<option value="<?php echo $page->ID?>"<?php if($option->subscription_orders_page_id == $page->ID):?> selected<?php endif?>><?php echo $page->post_title?></option>
							<?php endforeach?>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('사용자 본인이 결제한 내역을 확인할 수 있는 페이지입니다.')); ?></p>
						<p class="description"><code>[cosmosfarm_members_orders]</code> <?php echo esc_html(edu_members_label('숏코드가 삽입된 페이지를 선택해주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('다른 페이지와 겹치지 않게 새로운 페이지를 만들어주세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_product_list_page_id"><?php echo esc_html(edu_members_label('상품 목록 페이지')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_product_list_page_id" name="cosmosfarm_members_subscription_product_list_page_id">
							<option value=""><?php echo esc_html(edu_members_label('사용안함')); ?></option>
							<?php foreach(get_pages() as $page):?>
							<option value="<?php echo $page->ID?>"<?php if($option->subscription_product_list_page_id == $page->ID):?> selected<?php endif?>><?php echo $page->post_title?></option>
							<?php endforeach?>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('등록된 상품의 전체 목록이 표시되는 상점 페이지입니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('상품 각각의 숏코드를 사용할 경우 상품 목록 페이지는 사용하지 않을 수 있습니다.')); ?></p>
						<p class="description"><code>[cosmosfarm_members_subscription_product_list posts_per_page="6"]</code> <?php echo esc_html(edu_members_label('숏코드가 삽입된 페이지를 선택해주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('다른 페이지와 겹치지 않게 새로운 페이지를 만들어주세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_cancellation_refund_policy_page_id"><?php echo esc_html(edu_members_label('취소 및 환불 규정 페이지')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_cancellation_refund_policy_page_id" name="cosmosfarm_members_subscription_cancellation_refund_policy_page_id">
							<option value=""><?php echo esc_html(edu_members_label('사용안함')); ?></option>
							<?php foreach(get_pages() as $page):?>
							<option value="<?php echo $page->ID?>"<?php if($option->subscription_cancellation_refund_policy_page_id == $page->ID):?> selected<?php endif?>><?php echo $page->post_title?></option>
							<?php endforeach?>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('상품 상세 페이지, 결제 페이지 등에 내용이 표시됩니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('필요한 경우 메뉴에도 해당 페이지를 추가해주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('다른 페이지와 겹치지 않게 새로운 페이지를 만들어주세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="cosmosfarm_members_subscription_payment_completed_page_id"><?php echo esc_html(edu_members_label('결제 완료 페이지')); ?></label></th>
					<td>
						<select id="cosmosfarm_members_subscription_payment_completed_page_id" name="cosmosfarm_members_subscription_payment_completed_page_id">
							<option value=""><?php echo esc_html(edu_members_label('이전 페이지로 되돌아가기')); ?></option>
							<?php foreach(get_pages() as $page):?>
							<option value="<?php echo $page->ID?>"<?php if($option->subscription_payment_completed_page_id == $page->ID):?> selected<?php endif?>><?php echo $page->post_title?></option>
							<?php endforeach?>
						</select>
						<p class="description"><?php echo esc_html(edu_members_label('결제 완료 후 이동할 페이지를 선택합니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('다른 페이지와 겹치지 않게 새로운 페이지를 만들어주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('구글과 페이스북의 결제 전환 전환추적 코드가 자동으로 삽입됩니다.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"></th>
					<td>
						<p class="description"><?php echo esc_html(edu_members_label('※ 반드시 서버에 SSL인증서가 설치되어 있고 항상 https로 접속되어야 합니다. 홈페이지를 https로 접속할 수 없다면 정기결제 기능을 사용해선 안됩니다.')); ?></p>
						<p class="description">※ <a href="https://blog.cosmosfarm.com/?p=906" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('웹호스팅 무료 SSL 인증서 설치하기 방법')); ?></a><?php echo esc_html(edu_members_label('을 참고해서 웹호스팅에 SSL 인증서를 설치해주세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"></th>
					<td>
						<ul class="cosmosfarm-members-news-list">
							<?php
							foreach(get_cosmosfarm_members_news_list() as $news_item):?>
							<li>
								<a href="<?php echo esc_url($news_item->url)?>" target="<?php echo esc_attr($news_item->target)?>" style="text-decoration:none"><?php echo esc_html($news_item->title)?></a>
							</li>
							<?php endforeach?>
						</ul>
					</td>
				</tr>
			</tbody>
		</table>
		
		<p class="submit">
			<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_members_label('변경 사항 저장')); ?>">
		</p>
	</form>
</div>
<div class="clear"></div>