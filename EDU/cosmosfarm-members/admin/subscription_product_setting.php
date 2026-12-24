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
	
	<form method="post" action="<?php echo admin_url('admin-post.php')?>" onsubmit="return cosmosfarm_members_product_save_submit(this)">
		<?php wp_nonce_field('cosmosfarm-members-product-save', 'cosmosfarm-members-product-save-nonce')?>
		<input type="hidden" name="action" value="cosmosfarm_members_product_save">
		<input type="hidden" name="product_id" value="<?php echo $product->ID()?>">
		<input type="hidden" name="cosmosfarm_subscription_product_setting" value="">
		
		<?php if($product->ID()):?>
		<table class="form-table">
			<tbody>
				<tr valign="top">
					<th scope="row"><label for="product_title"><?php echo esc_html(edu_members_label('숏코드')); ?></label></th>
					<td>
						<code>[cosmosfarm_members_subscription_product id="<?php echo $product->ID()?>"]</code>
						<p class="description"><?php echo esc_html(edu_members_label('숏코드를 페이지 혹은 글에 삽입해주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('레이아웃은')); ?> <code><?php echo esc_html(edu_members_label('/wp-content/plugins/cosmosfarm-members/skin/사용중인스킨/subscription-product.php')); ?></code> <?php echo esc_html(edu_members_label('파일을 편집해주세요.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('또는 테마에')); ?> <code><?php echo esc_html(edu_members_label('/wp-content/themes/사용중인테마/cosmosfarm-members/subscription-product.php')); ?></code> <?php echo esc_html(edu_members_label('파일을 추가해서 편집해주세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for="product_title"><?php echo esc_html(edu_members_label('결제 페이지 주소')); ?></label></th>
					<td>
						<code><?php echo $product->get_order_url_without_redirect()?></code>
						<p class="description"><?php echo esc_html(edu_members_label('상품의 결제 페이지로 연결되는 주소입니다.')); ?></p>
						<p class="description"><?php echo esc_html(edu_members_label('특별한 경우가 아니라면 숏코드를 사용해주세요.')); ?></p>
					</td>
				</tr>
			</tbody>
		</table>
		
		<hr>
		<?php endif?>
		
		<h2 class="nav-tab-wrapper">
			<a href="#cosmosfarm-subscription-product-setting-0" class="cosmosfarm-subscription-product-setting-tab nav-tab nav-tab-active" onclick="cosmosfarm_members_product_setting_tab_chnage(0);"><?php echo esc_html(edu_members_label('상품 내용')); ?></a>
			<a href="#cosmosfarm-subscription-product-setting-1" class="cosmosfarm-subscription-product-setting-tab nav-tab" onclick="cosmosfarm_members_product_setting_tab_chnage(1);"><?php echo esc_html(edu_members_label('결제 정보')); ?></a>
			<a href="#cosmosfarm-subscription-product-setting-2" class="cosmosfarm-subscription-product-setting-tab nav-tab" onclick="cosmosfarm_members_product_setting_tab_chnage(2);"><?php echo esc_html(edu_members_label('결제 필드')); ?></a>
			<?php if(cosmosfarm_members_is_advanced()):?>
			<a href="#cosmosfarm-subscription-product-setting-3" class="cosmosfarm-subscription-product-setting-tab nav-tab" onclick="cosmosfarm_members_product_setting_tab_chnage(3);"><?php echo esc_html(edu_members_label('고급 기능')); ?></a>
			<?php endif?>
		</h2>
		
		<div class="cosmosfarm-subscription-product-setting cosmosfarm-subscription-product-setting-active">
			<table class="form-table">
				<tbody>
					<tr valign="top">
						<th scope="row"><label for="product_title"><?php echo esc_html(edu_members_label('상품 이름')); ?></label> <span style="font-size:12px;color:red;"><?php echo esc_html(edu_members_label('(필수)')); ?></span></th>
						<td>
							<input type="text" id="product_title" name="product_title" class="regular-text" value="<?php echo $product->title()?>">
							<p class="description"><?php echo esc_html(edu_members_label('상품의 이름을 입력해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_content"><?php echo esc_html(edu_members_label('상세 설명')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<?php if(cosmosfarm_members_is_elementor_support()):?>
								<a style="display:inline-block" href="<?php echo add_query_arg(array('post'=>$product->ID(), 'action'=>'elementor'), admin_url('post.php'))?>">
									<div id="elementor-editor-button" class="button button-primary button-hero"><?php echo esc_html(edu_members_label('Elementor 사용')); ?></div>
								</a>
							<?php else:?>
								<?php echo wp_editor($product->content(), 'product_content', array('editor_height'=>300))?>
							<?php endif?>
							<p class="description"><?php echo esc_html(edu_members_label('상품의 상세 설명을 입력해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_excerpt"><?php echo esc_html(edu_members_label('요약 설명')); ?></label> <span style="font-size:12px;color:red;"><?php echo esc_html(edu_members_label('(필수)')); ?></span></th>
						<td>
							<textarea name="product_excerpt" rows="3" cols="30" style="width:100%"><?php echo $product->excerpt()?></textarea>
							<p class="description"><?php echo esc_html(edu_members_label('상품의 요약 설명을 간략하게 입력해주세요.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('요약 설명이 없다면 상세 설명이 대신 표시될 수 있습니다.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for=""><?php echo esc_html(edu_members_label('썸네일')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<div id="product-thumbnail-img">
								<?php echo get_the_post_thumbnail($product->ID(), 'thumbnail')?>
							</div>
							<input type="hidden" id="product-thumbnail-id" name="product_thumbnail_id" value="<?php echo get_post_thumbnail_id($product->ID())?>">
							<button type="button" id="product-thumbnail-button" class="button"><?php echo esc_html(edu_members_label('이미지 선택')); ?></button>
							<button type="button" id="product-thumbnail-clear-button" class="button"><?php echo esc_html(edu_members_label('이미지 삭제')); ?></button> 
							<p class="description"><?php echo esc_html(edu_members_label('상품의 대표 이미지를 설정해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for=""><?php echo esc_html(edu_members_label('이미지 갤러리')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<ul id="product-gallery-img">
								<?php foreach($product->gallery_images() as $attachment_id):?>
								<li>
									<input type="hidden" name="product_gallery_images[]" value="<?php echo $attachment_id?>">
									<?php echo wp_get_attachment_image($attachment_id, 'thumbnail')?>
								</li>
								<?php endforeach?>
							</ul>
							<button type="button" id="product-gallery-button" class="button"><?php echo esc_html(edu_members_label('이미지 추가')); ?></button> 
							<p class="description"><?php echo esc_html(edu_members_label('이미지가 있을 경우 상품 상세 페이지에서 갤러리가 표시됩니다.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_tags"><?php echo esc_html(edu_members_label('상품 태그')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<input type="text" id="product_tags" name="product_tags" class="regular-text" value="<?php echo $product->tags_to_string()?>">
							<p class="description"><?php echo esc_html(edu_members_label('상품의 태그를 입력해주세요.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('특수문자는 사용할 수 없습니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('콤마(,)를 기준으로 분리됩니다.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_name"><?php echo esc_html(edu_members_label('고유주소')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<input type="text" id="product_name" name="product_name" class="regular-text" value="<?php echo urldecode($product->name())?>">
							<p class="description"><?php echo esc_html(edu_members_label('상세페이지를 사용할 경우 페이지 주소로 사용됩니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('직접 입력하지 않을 경우 자동으로 입력됩니다.')); ?></p>
						</td>
					</tr>
				</tbody>
			</table>
			
			<?php if($meta_fields = $product->get_meta_fields()):?>
			<h3><?php echo esc_html(edu_members_label('추가 상품 내용')); ?></h3>
			<table class="form-table">
				<tbody>
					<?php foreach($meta_fields as $field):?>
					<tr valign="top">
						<th scope="row"><label for="product-meta-key-<?php echo esc_attr($field['meta_key'])?>"><?php echo $field['label']?></label></th>
						<td>
							<input type="<?php echo esc_attr($field['type'])?>" id="product-meta-key-<?php echo esc_attr($field['meta_key'])?>" name="<?php echo esc_attr($field['meta_key'])?>"<?php if(in_array($field['type'], array('text', 'email'))):?> class="regular-text"<?php endif?> value="<?php echo esc_attr($product->get_meta_value($field['meta_key']))?>" placeholder="<?php echo esc_attr($field['placeholder'])?>">
							<?php if($field['description']):?><p class="description"><?php echo esc_attr($field['description'])?></p><?php endif?>
						</td>
					</tr>
					<?php endforeach?>
				</tbody>
			</table>
			<?php endif?>
			
			<p class="submit">
				<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_members_label('변경 사항 저장')); ?>">
			</p>
		</div>
		
		<div class="cosmosfarm-subscription-product-setting">
			<table class="form-table">
				<tbody>
					<tr valign="top">
						<th scope="row"><label for="product_subscription_pg_type"><?php echo esc_html(edu_members_label('결제방식')); ?></label> <span style="font-size:12px;color:red;"><?php echo esc_html(edu_members_label('(필수)')); ?></span></th>
						<td>
							<?php
							$subscription_pg_type = get_post_meta($product->ID(), 'subscription_pg_type', true);
							?>
							<select id="product_subscription_pg_type" name="product_subscription_pg_type">
								<option value=""><?php echo esc_html(edu_members_label('설정에 의해 결정 (')); ?><?php echo get_cosmosfarm_members_subscription_pg_type()=='general' ? edu_members_label('일반결제') : edu_members_label('빌링결제');?> <?php echo esc_html(edu_members_label('설정됨)')); ?></option>
								<option value="billing"<?php if($subscription_pg_type == 'billing'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('빌링결제')); ?></option>
								<option value="general"<?php if($subscription_pg_type == 'general'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('일반결제')); ?></option>
							</select>
							<p class="description"><?php echo esc_html(edu_members_label('상품마다 결제방식을 선택할 수 있습니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('설정에 의해 결정을 선택한 경우에는')); ?> <a href="<?php echo admin_url('admin.php?page=cosmosfarm_subscription_settting')?>" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_members_label('정기결제 설정')); ?></a> <?php echo esc_html(edu_members_label('페이지에서 결제방식을 변경할 수 있습니다.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_price"><?php echo esc_html(edu_members_label('가격')); ?></label> <span style="font-size:12px;color:red;"><?php echo esc_html(edu_members_label('(필수)')); ?></span></th>
						<td>
							<input type="number" id="product_price" name="product_price" value="<?php echo $product->price()?>"><?php echo esc_html(edu_members_label('원')); ?>
							<p class="description"><?php echo esc_html(edu_members_label('0원 이상의 가격을 입력해주세요. 특수문자 제외하고 숫자만 입력해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_first_price"><?php echo esc_html(edu_members_label('첫 결제 가격')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<input type="number" id="product_first_price" name="product_first_price" value="<?php echo intval($product->first_price)?>"><?php echo esc_html(edu_members_label('원')); ?>
							<p class="description"><?php echo esc_html(edu_members_label('정기결제 상품에만 적용됩니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('0원일 경우 기본 가격으로 결제됩니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('첫 결제시 비용을 받지 않으시려면')); ?> <label for="product_subscription_first_free" style="font-weight:bold"><?php echo esc_html(edu_members_label('첫 결제 무료 이용기간')); ?></label><?php echo esc_html(edu_members_label('설정을 사용해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_subscription_type"><?php echo esc_html(edu_members_label('이용기간')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<select id="product_subscription_type" name="product_subscription_type">
								<option value="onetime"<?php if($product->subscription_type() == 'onetime'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('제한없음')); ?></option>
								<option value="daily"<?php if($product->subscription_type() == 'daily'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('1일')); ?></option>
								<option value="weekly"<?php if($product->subscription_type() == 'weekly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('1주일')); ?></option>
								<option value="2weekly"<?php if($product->subscription_type() == '2weekly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('2주일')); ?></option>
								<option value="3weekly"<?php if($product->subscription_type() == '3weekly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('3주일')); ?></option>
								<option value="4weekly"<?php if($product->subscription_type() == '4weekly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('4주일')); ?></option>
								<option value="monthly"<?php if($product->subscription_type() == 'monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('1개월')); ?></option>
								<option value="2monthly"<?php if($product->subscription_type() == '2monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('2개월')); ?></option>
								<option value="3monthly"<?php if($product->subscription_type() == '3monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('3개월')); ?></option>
								<option value="4monthly"<?php if($product->subscription_type() == '4monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('4개월')); ?></option>
								<option value="5monthly"<?php if($product->subscription_type() == '5monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('5개월')); ?></option>
								<option value="6monthly"<?php if($product->subscription_type() == '6monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('6개월')); ?></option>
								<option value="7monthly"<?php if($product->subscription_type() == '7monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('7개월')); ?></option>
								<option value="8monthly"<?php if($product->subscription_type() == '8monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('8개월')); ?></option>
								<option value="9monthly"<?php if($product->subscription_type() == '9monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('9개월')); ?></option>
								<option value="10monthly"<?php if($product->subscription_type() == '10monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('10개월')); ?></option>
								<option value="11monthly"<?php if($product->subscription_type() == '11monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('11개월')); ?></option>
								<option value="12monthly"<?php if($product->subscription_type() == '12monthly'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('1년')); ?></option>
							</select>
							<p class="description"><?php echo esc_html(edu_members_label('멜론, 유튜브 프리미엄 등과 같은 정기구독 서비스, 정기배송 등 결제 후 다음 결제가 필요한 때까지의 기간입니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('이용기간이 제한없음일 경우 자동 결제가 실행되지 않고 계속 상태가 유지됩니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('최대 이용기간은 PG사 계약에 따라서 달라집니다. PG사와 협의 후 설정해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_subscription_active"><?php echo esc_html(edu_members_label('정기결제')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<select id="product_subscription_active" name="product_subscription_active">
								<option value=""><?php echo esc_html(edu_members_label('자동 결제 없음')); ?></option>
								<option value="1"<?php if($product->subscription_active()):?> selected<?php endif?>><?php echo esc_html(edu_members_label('이용기간 만료 후 자동 결제')); ?></option>
							</select>
							<p class="description"><label for="product_subscription_type" style="font-weight:bold"><?php echo esc_html(edu_members_label('이용기간')); ?></label><?php echo esc_html(edu_members_label('이 제한없음일 경우 자동 결제가 실행되지 않습니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('※ 반드시 빌링결제를 사용할 수 있는 경우에만 사용해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_pay_count_limit"><?php echo esc_html(edu_members_label('정기결제 만료 횟수')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<select id="product_pay_count_limit" name="product_pay_count_limit">
								<option value=""><?php echo esc_html(edu_members_label('자동 만료 없음')); ?></option>
								<option value="2"<?php if($product->pay_count_limit() == 2):?> selected<?php endif?>><?php echo esc_html(edu_members_label('2회')); ?></option>
								<option value="3"<?php if($product->pay_count_limit() == 3):?> selected<?php endif?>><?php echo esc_html(edu_members_label('3회')); ?></option>
								<option value="4"<?php if($product->pay_count_limit() == 4):?> selected<?php endif?>><?php echo esc_html(edu_members_label('4회')); ?></option>
								<option value="5"<?php if($product->pay_count_limit() == 5):?> selected<?php endif?>><?php echo esc_html(edu_members_label('5회')); ?></option>
								<option value="6"<?php if($product->pay_count_limit() == 6):?> selected<?php endif?>><?php echo esc_html(edu_members_label('6회')); ?></option>
								<option value="7"<?php if($product->pay_count_limit() == 7):?> selected<?php endif?>><?php echo esc_html(edu_members_label('7회')); ?></option>
								<option value="8"<?php if($product->pay_count_limit() == 8):?> selected<?php endif?>><?php echo esc_html(edu_members_label('8회')); ?></option>
								<option value="9"<?php if($product->pay_count_limit() == 9):?> selected<?php endif?>><?php echo esc_html(edu_members_label('9회')); ?></option>
								<option value="10"<?php if($product->pay_count_limit() == 10):?> selected<?php endif?>><?php echo esc_html(edu_members_label('10회')); ?></option>
								<option value="11"<?php if($product->pay_count_limit() == 11):?> selected<?php endif?>><?php echo esc_html(edu_members_label('11회')); ?></option>
								<option value="12"<?php if($product->pay_count_limit() == 12):?> selected<?php endif?>><?php echo esc_html(edu_members_label('12회')); ?></option>
								<option value="13"<?php if($product->pay_count_limit() == 13):?> selected<?php endif?>><?php echo esc_html(edu_members_label('13회')); ?></option>
								<option value="14"<?php if($product->pay_count_limit() == 14):?> selected<?php endif?>><?php echo esc_html(edu_members_label('14회')); ?></option>
								<option value="15"<?php if($product->pay_count_limit() == 15):?> selected<?php endif?>><?php echo esc_html(edu_members_label('15회')); ?></option>
								<option value="16"<?php if($product->pay_count_limit() == 16):?> selected<?php endif?>><?php echo esc_html(edu_members_label('16회')); ?></option>
								<option value="17"<?php if($product->pay_count_limit() == 17):?> selected<?php endif?>><?php echo esc_html(edu_members_label('17회')); ?></option>
								<option value="18"<?php if($product->pay_count_limit() == 18):?> selected<?php endif?>><?php echo esc_html(edu_members_label('18회')); ?></option>
								<option value="19"<?php if($product->pay_count_limit() == 19):?> selected<?php endif?>><?php echo esc_html(edu_members_label('19회')); ?></option>
								<option value="20"<?php if($product->pay_count_limit() == 20):?> selected<?php endif?>><?php echo esc_html(edu_members_label('20회')); ?></option>
								<option value="21"<?php if($product->pay_count_limit() == 21):?> selected<?php endif?>><?php echo esc_html(edu_members_label('21회')); ?></option>
								<option value="22"<?php if($product->pay_count_limit() == 22):?> selected<?php endif?>><?php echo esc_html(edu_members_label('22회')); ?></option>
								<option value="23"<?php if($product->pay_count_limit() == 23):?> selected<?php endif?>><?php echo esc_html(edu_members_label('23회')); ?></option>
								<option value="24"<?php if($product->pay_count_limit() == 24):?> selected<?php endif?>><?php echo esc_html(edu_members_label('24회')); ?></option>
								<option value="25"<?php if($product->pay_count_limit() == 25):?> selected<?php endif?>><?php echo esc_html(edu_members_label('25회')); ?></option>
								<option value="26"<?php if($product->pay_count_limit() == 26):?> selected<?php endif?>><?php echo esc_html(edu_members_label('26회')); ?></option>
								<option value="27"<?php if($product->pay_count_limit() == 27):?> selected<?php endif?>><?php echo esc_html(edu_members_label('27회')); ?></option>
								<option value="28"<?php if($product->pay_count_limit() == 28):?> selected<?php endif?>><?php echo esc_html(edu_members_label('28회')); ?></option>
								<option value="29"<?php if($product->pay_count_limit() == 29):?> selected<?php endif?>><?php echo esc_html(edu_members_label('29회')); ?></option>
								<option value="30"<?php if($product->pay_count_limit() == 30):?> selected<?php endif?>><?php echo esc_html(edu_members_label('30회')); ?></option>
								<option value="31"<?php if($product->pay_count_limit() == 31):?> selected<?php endif?>><?php echo esc_html(edu_members_label('31회')); ?></option>
								<option value="32"<?php if($product->pay_count_limit() == 32):?> selected<?php endif?>><?php echo esc_html(edu_members_label('32회')); ?></option>
								<option value="33"<?php if($product->pay_count_limit() == 33):?> selected<?php endif?>><?php echo esc_html(edu_members_label('33회')); ?></option>
								<option value="34"<?php if($product->pay_count_limit() == 34):?> selected<?php endif?>><?php echo esc_html(edu_members_label('34회')); ?></option>
								<option value="35"<?php if($product->pay_count_limit() == 35):?> selected<?php endif?>><?php echo esc_html(edu_members_label('35회')); ?></option>
								<option value="36"<?php if($product->pay_count_limit() == 36):?> selected<?php endif?>><?php echo esc_html(edu_members_label('36회')); ?></option>
							</select>
							
							<p class="description"><label for="product_subscription_active" style="font-weight:bold"><?php echo esc_html(edu_members_label('정기결제')); ?></label><?php echo esc_html(edu_members_label('가 이용기간 만료 후 자동 결제인 경우에 적용됩니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('첫 결제를 포함해서 모든 결제 횟수가 설정된 횟수가 될때 까지만 정기결제가 실행됩니다. (횟수가 지나면 결제되지 않습니다.)')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('만료 횟수가 2회일 경우 "첫 결제 + 정기결제 1회" 까지만 결제되고 중단됩니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('예를 들어')); ?> <label for="product_subscription_type" style="font-weight:bold"><?php echo esc_html(edu_members_label('이용기간')); ?></label><?php echo esc_html(edu_members_label('이 1개월인 경우 "1년=12달=12회" 기준을 참고해서 설정해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_subscription_first_free"><?php echo esc_html(edu_members_label('첫 결제 무료 이용기간')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<select id="product_subscription_first_free" name="product_subscription_first_free">
								<option value=""><?php echo esc_html(edu_members_label('무료 이용기간 없음')); ?></option>
								<option value="1day"<?php if($product->subscription_first_free() == '1day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('1일')); ?></option>
								<option value="2day"<?php if($product->subscription_first_free() == '2day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('2일')); ?></option>
								<option value="3day"<?php if($product->subscription_first_free() == '3day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('3일')); ?></option>
								<option value="4day"<?php if($product->subscription_first_free() == '4day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('4일')); ?></option>
								<option value="5day"<?php if($product->subscription_first_free() == '5day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('5일')); ?></option>
								<option value="6day"<?php if($product->subscription_first_free() == '6day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('6일')); ?></option>
								<option value="7day"<?php if($product->subscription_first_free() == '7day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('7일')); ?></option>
								<option value="8day"<?php if($product->subscription_first_free() == '8day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('8일')); ?></option>
								<option value="9day"<?php if($product->subscription_first_free() == '9day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('9일')); ?></option>
								<option value="10day"<?php if($product->subscription_first_free() == '10day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('10일')); ?></option>
								<option value="11day"<?php if($product->subscription_first_free() == '11day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('11일')); ?></option>
								<option value="12day"<?php if($product->subscription_first_free() == '12day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('12일')); ?></option>
								<option value="13day"<?php if($product->subscription_first_free() == '13day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('13일')); ?></option>
								<option value="14day"<?php if($product->subscription_first_free() == '14day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('14일')); ?></option>
								<option value="15day"<?php if($product->subscription_first_free() == '15day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('15일')); ?></option>
								<option value="16day"<?php if($product->subscription_first_free() == '16day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('16일')); ?></option>
								<option value="17day"<?php if($product->subscription_first_free() == '17day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('17일')); ?></option>
								<option value="18day"<?php if($product->subscription_first_free() == '18day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('18일')); ?></option>
								<option value="19day"<?php if($product->subscription_first_free() == '19day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('19일')); ?></option>
								<option value="20day"<?php if($product->subscription_first_free() == '20day'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('20일')); ?></option>
								<option value="1month"<?php if($product->subscription_first_free() == '1month'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('1개월')); ?></option>
								<option value="2month"<?php if($product->subscription_first_free() == '2month'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('2개월')); ?></option>
								<option value="3month"<?php if($product->subscription_first_free() == '3month'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('3개월')); ?></option>
							</select>
							<p class="description"><?php echo esc_html(edu_members_label('실제 사용 가능한 카드인지 확인하기 위해서 실제로 결제 후 성공시 다시 결제를 취소하게 됩니다.')); ?></p>
							<p class="description"><label for="product_subscription_type" style="font-weight:bold"><?php echo esc_html(edu_members_label('이용기간')); ?></label><?php echo esc_html(edu_members_label('이 제한없음 또는')); ?> <label for="product_subscription_active" style="font-weight:bold"><?php echo esc_html(edu_members_label('정기결제')); ?></label><?php echo esc_html(edu_members_label('가 자동 결제 없음일 경우에는 적용되지 않습니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('사용자의 동일 상품의 과거 결제 내역이 존재하면 적용되지 않습니다.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_subscription_again_price_type"><?php echo esc_html(edu_members_label('정기결제 기준 가격')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<select id="product_subscription_again_price_type" name="product_subscription_again_price_type">
								<option value=""><?php echo esc_html(edu_members_label('상품에 설정된 가격으로 결제')); ?></option>
								<option value="old_order"<?php if($product->subscription_again_price_type() == 'old_order'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('이전 결제된 가격으로 결제')); ?></option>
							</select>
							<p class="description"><?php echo esc_html(edu_members_label('정기결제 상품의 가격이 바뀔 때 기존 사용자의 경우 정기결제 가격을 유지할 때 사용됩니다.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_subscription_role"><?php echo esc_html(edu_members_label('사용자 역할(Role)')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<select id="product_subscription_role" name="product_subscription_role">
								<option value=""><?php echo esc_html(edu_members_label('역할 변경 없음')); ?></option>
								<?php foreach(get_editable_roles() as $key=>$value): if($key == 'administrator') continue;?>
								<option value="<?php echo $key?>"<?php if($product->subscription_role() == $key):?> selected<?php endif?>><?php echo edu_members_label(_x($value['name'], 'User role'))?></option>
								<?php endforeach?>
							</select>
							<p class="description"><?php echo esc_html(edu_members_label('이용기간 동안 사용자의 역할(Role)을 변경합니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('역할(Role) 관리는')); ?> <a href="https://ko.wordpress.org/plugins/user-role-editor/" onclick="window.open(this.href);return false;">User Role Editor</a> <?php echo esc_html(edu_members_label('플러그인으로 가능합니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('역할(Role) 변경은 다른 상품 혹은 다른 기능과 충돌에 유의해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><label for="product_subscription_multiple_pay"><?php echo esc_html(edu_members_label('여러번 결제 가능')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<select id="product_subscription_multiple_pay" name="product_subscription_multiple_pay">
								<option value=""><?php echo esc_html(edu_members_label('비활성화')); ?></option>
								<option value="1"<?php if($product->subscription_multiple_pay() == '1'):?> selected<?php endif?>><?php echo esc_html(edu_members_label('활성화')); ?></option>
							</select>
							<p class="description"><?php echo esc_html(edu_members_label('사용자 역할(Role) 변경이 없을 경우에만 활성화됩니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_members_label('상품의 성격에 따라서 선택해주세요.')); ?></p>
						</td>
					</tr>
					
				</tbody>
			</table>
			
			<p class="submit">
				<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_members_label('변경 사항 저장')); ?>">
			</p>
		</div>
		
		<div class="cosmosfarm-subscription-product-setting">	
			<?php $table->search_box('Search', 'search')?>
			<?php $table->display()?>
			
			<p class="description"><?php echo esc_html(edu_members_label('라벨은 필드의 이름입니다.')); ?></p>
			<p class="description"><?php echo esc_html(edu_members_label('Meta Key는 DB저장시 사용되는 필드의 고유한 키값으로 공백(스페이스)와 특수문자는 입력할 수 없으며 영문 소문자, 언더바(_)만 사용이 가능합니다.')); ?></p>
			<p class="description"><?php echo esc_html(edu_members_label('데이터는 셀렉트, 라디오, 체크박스에서 사용됩니다. 콤마(,)로 값을 구분합니다.')); ?></p>
			<p class="description"><?php echo esc_html(edu_members_label('User Meta Key는 사용자 정보를 자동으로 입력하기 위해서 사용됩니다.')); ?></p>
			<hr>
			<p class="description"><?php echo esc_html(edu_members_label('결제 필드의 레이아웃은')); ?> <code><?php echo esc_html(edu_members_label('/wp-content/plugins/cosmosfarm-members/skin/사용중인스킨/subscription-checkout-fields.php')); ?></code> <?php echo esc_html(edu_members_label('파일을 편집해주세요.')); ?></p>
			<p class="description"><?php echo esc_html(edu_members_label('또는 테마에')); ?> <code><?php echo esc_html(edu_members_label('/wp-content/themes/사용중인테마/cosmosfarm-members/subscription-checkout-fields.php')); ?></code> <?php echo esc_html(edu_members_label('파일을 추가해서 편집해주세요.')); ?></p>
			
			<p class="submit">
				<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_members_label('변경 사항 저장')); ?>">
			</p>
		</div>
		
		<?php if(cosmosfarm_members_is_advanced()):?>
		<div class="cosmosfarm-subscription-product-setting">
			<h3><?php echo esc_html(edu_members_label('고급 기능')); ?></h3>
			<table class="form-table">
				<tbody>
					<tr valign="top">
						<th scope="row"><label for="product_subscription_item_active"><?php echo esc_html(edu_members_label('확장된 정기결제 기능')); ?></label> <span style="font-size:12px;color:gray;"><?php echo esc_html(edu_members_label('(선택)')); ?></span></th>
						<td>
							<select id="product_subscription_item_active" name="product_subscription_item_active">
								<option value=""><?php echo esc_html(edu_members_label('비활성화')); ?></option>
								<option value="1"<?php if($product->is_subscription_item_active()):?> selected<?php endif?>><?php echo esc_html(edu_members_label('활성화')); ?></option>
							</select>
							<p class="description"><?php echo esc_html(edu_members_label('확장된 정기결제 기능에 대해서는 코스모스팜 커뮤니티 또는 고객지원으로 문의해주세요.')); ?></p>
						</td>
					</tr>
				</tbody>
			</table>
			
			<p class="submit">
				<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_members_label('변경 사항 저장')); ?>">
			</p>
		</div>
		<?php endif?>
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

<?php foreach($product->get_admin_field_template_list() as $key=>$value):?>
<table style="display:none">
	<tbody class="cosmosfarm-members-field-<?php echo $key?>">
		<tr class="cosmosfarm-members-subscription-fields">
			<?php echo $product->get_admin_field_template(array('type'=>$key))?>
		</tr>
	</tbody>
</table>
<?php endforeach?>

<script>
jQuery(document).ready(function(){
	jQuery('#product-thumbnail-button').click(function(e){
		e.preventDefault();
		
		var frame = wp.media({
			library: {type: 'image'}
		});
		
		frame.on('select', function(){
			var attachment = frame.state().get('selection').first().toJSON();
			var img = jQuery('<img width="150" height="150" class="attachment-thumbnail size-thumbnail wp-post-image" alt="">').attr('src', attachment.sizes.thumbnail.url);
			jQuery('#product-thumbnail-id').val(attachment.id);
			jQuery('#product-thumbnail-img').html('').append(img);
		});
		
		frame.open();
	});

	jQuery('#product-thumbnail-clear-button').click(function(){
		jQuery('#product-thumbnail-id').val('');
		jQuery('#product-thumbnail-img').html('');
	});
	
	jQuery('#product-gallery-button').click(function(e){
		e.preventDefault();
		
		var frame = wp.media({
			library: {type: 'image'}
		});
		
		frame.on('select', function(){
			var attachment = frame.state().get('selection').first().toJSON();
			var img = jQuery('<img width="150" height="150" class="attachment-thumbnail size-thumbnail wp-post-image" alt="">').attr('src', attachment.sizes.thumbnail.url);
			var input = jQuery('<input type="hidden" name="product_gallery_images[]">').val(attachment.id);
			var li = jQuery('<li></li>').append(input).append(img);
			li.click(function(){
				jQuery(this).remove();
			});
			jQuery('#product-gallery-img').append(li);
		});
		
		frame.open();
	});
	
	jQuery('#product-gallery-img li').each(function(){
		jQuery(this).attr('title', '<?php echo esc_js(edu_members_label('삭제')); ?>').click(function(){
			jQuery(this).remove();
		});
	});
});
function cosmosfarm_members_product_setting_tab_init(){
	var index = location.hash.slice(1).replace('cosmosfarm-subscription-product-setting-', '');
	cosmosfarm_members_product_setting_tab_chnage(index);
}
cosmosfarm_members_product_setting_tab_init();
function cosmosfarm_members_product_setting_tab_chnage(index){
	jQuery('.cosmosfarm-subscription-product-setting-tab').removeClass('nav-tab-active').eq(index).addClass('nav-tab-active');
	jQuery('.cosmosfarm-subscription-product-setting').removeClass('cosmosfarm-subscription-product-setting-active').eq(index).addClass('cosmosfarm-subscription-product-setting-active');
	jQuery('input[name=cosmosfarm_subscription_product_setting]').val(index);
}

jQuery(function(){
	jQuery('#the-list').sortable();
	jQuery('#the-list').disableSelection();
});
function cosmosfarm_members_product_field_new(){
	var new_field_type = jQuery('select[name=new_field_type]').val();
	jQuery('#the-list').append(jQuery('.cosmosfarm-members-field-'+new_field_type).html());

	jQuery('#the-list .no-items').hide();
}
function cosmosfarm_members_product_field_delete(obj){
	jQuery(obj).parent().parent().remove();

	if(jQuery('#the-list tr').not('.no-items').length < 1){
		jQuery('#the-list .no-items').show();
	}
}

function cosmosfarm_members_product_save_submit(form){
	if(!jQuery('#product_title', form).val()){
		alert('<?php echo esc_js(edu_members_label('상품 이름은 필수입니다.')); ?>');
		cosmosfarm_members_product_setting_tab_chnage(0);
		jQuery('#product_title', form).focus();
		return false;
	}
	if(!jQuery('#product_price', form).val()){
		alert('<?php echo esc_js(edu_members_label('가격은 필수입니다.')); ?>');
		cosmosfarm_members_product_setting_tab_chnage(1);
		jQuery('#product_price', form).focus();
		return false;
	}
	return true;
}
</script>