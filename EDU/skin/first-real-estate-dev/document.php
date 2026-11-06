<div id="kboard-first-real-estate-document">
	<?php if($board->isAdmin() && (!kboard_first_real_estate_google_maps_api_key($board) || !kboard_first_real_estate_google_geocoding_api_key($board))):?>
	<div class="kboard-first-real-estate-google-api-key">
		<p>※ 구글 API 키가 등록되어 있지 않습니다.</p>
		<p>구글 지도 자바스크립트 API, 구글 지오코딩 API 를 사용할 수 있어야 합니다.</p>
		<p>워드프레스 관리자 -> KBoard -> 게시판 목록 -> 게시판 선택 -> 확장설정 페이지에서 구글 API 키를 등록해주세요.</p>
		<p>또는 <code>kboard_first_real_estate_google_maps_api_key</code>, <code>kboard_first_real_estate_google_geocoding_api_key</code> 필터를 사용해서 구글 API 키를 입력하거나 편집할 수 있습니다.</p>
	</div>
	<?php endif?>
	
	<div class="kboard-document-wrap" itemscope itemtype="http://schema.org/Article">
		<div class="kboard-document">
			
			<?php $media_list = kboard_first_real_estate_get_media_list($content->uid)?>
			<?php /*
			<div class="kboard-first-real-estate-image-gallery-wrap pc-gallery">
				<?php if($media_list):?>
				<div class="kboard-first-real-estate-image-gallery">
					<!--<?php foreach($media_list as $media_item):?>
					<div data-thumb="<?php echo kboard_resize($media_item->file_path, 200, 150)?>" data-src="<?php echo site_url($media_item->file_path)?>">
						<img src="<?php echo kboard_resize($media_item->file_path, 800, 400)?>" alt="<?php echo esc_attr(basename($media_item->file_name))?>">
					</div>
					<?php endforeach?>
				</div>
				<?php else:?>
				<div class="kboard-first-real-estate-no-image"></div>
				<?php endif?>-->
			</div>
			*/?>
			
			<div class="kboard-title" itemprop="name">
				<h1><?php echo $content->title?></h1>
			</div>
			
			<div class="kboard-first-real-estate-image-gallery-wrap mobile-gallery">
				<?php if($media_list):?>
				<div class="kboard-first-real-estate-image-gallery">
					<?php foreach($media_list as $media_item):?>
					<div data-thumb="<?php echo kboard_resize($media_item->file_path, 200, 150)?>" data-src="<?php echo site_url($media_item->file_path)?>">
						<img src="<?php echo kboard_resize($media_item->file_path, 800, 400)?>" alt="<?php echo esc_attr(basename($media_item->file_name))?>">
					</div>
					<?php endforeach?>
				</div>
				<?php else:?>
				<div class="kboard-first-real-estate-no-image"></div>
				<?php endif?>
			</div>
			
			<div id="kboard-background"></div>
			<div id="kboard-phone-wrapper">
				<?php if($content->option->assistant_name):?>
				<div class="detail-attr detail-assistant-name">
					<div class="detail-avatar"><?php echo get_avatar($content->getUserID(), 50, '', $content->getUserName())?></div>
					<div class="detail-value">담당자 : <?php echo esc_html($content->option->assistant_name)?></div>
				</div>
				<?php endif?>
				<?php if($content->option->assistant_number):?>
				<div class="detail-attr detail-assistant-number">
					<div class="detail-value">연락처 : <a href="tel:<?php echo esc_attr($content->option->assistant_number)?>"><?php echo esc_html($content->option->assistant_number)?></a></div>
				</div>
				<?php endif?>
				
				<?php if($content->option->writer):?>
				<div class="detail-attr detail-writer">
					<div class="detail-avatar"><?php echo get_avatar($content->getUserID(), 50, '', $content->getUserName())?></div>
					<div class="detail-value">등록인 : <?php echo esc_html($content->option->writer)?></div>
				</div>
				<?php endif?>
				<?php if($content->option->personal_phone_number):?>
				<div class="detail-attr detail-personal-phone-number">
					<div class="detail-value">연락처 : <a href="tel:<?php echo esc_attr($content->option->personal_phone_number)?>"><?php echo esc_html($content->option->personal_phone_number)?></a></div>
				</div>
				<?php endif?>
			
				<div class="detail-attr detail-number">
					<div class="detail-value">매물번호 <?php echo $content->uid?></div>
				</div>
				
				<div class="detail-company">
					<hr>
					<?php if($content->option->name_of_brokerage):?>
					<div class="detail-attr detail-name-of-brokerage">
						<div class="detail-name">업체명</div>
						<div class="detail-value"><?php echo esc_html($content->option->name_of_brokerage)?></div>
					</div>
					<?php endif?>
					<?php if($content->option->ceo_name):?>
					<div class="detail-attr detail-ceo">
						<div class="detail-name">대표자명</div>
						<div class="detail-value"><?php echo esc_html($content->option->ceo_name)?></div>
					</div>
					<?php endif?>
					<?php if($content->option->representative_number):?>
					<div class="detail-attr detail-phone-number">
						<div class="detail-name">대표번호</div>
						<div class="detail-value"><a href="tel:<?php echo esc_attr($content->option->representative_number)?>"><?php echo esc_html($content->option->representative_number)?></a></div>
					</div>
					<?php endif?>
					<hr>
				</div>
				<button type="button" onclick="kboard_first_real_estate_contact()"><i class="fas fa-times"></i></button>
			</div>
			
			<div class="kboard-first-real-estate-contact-wrap" style="display:none;">
				<div class="kboard-detail">
					<div class="detail-attr detail-header">
						<div class="detail-name">
						<?php if($content->option->representative_number):?>
							중개
						<?php elseif($content->option->personal_phone_number):?>
							직거래
						<?php endif?>
						</div>
						<div class="detail-value">매물번호 <?php echo $content->uid?></div>
					</div>
					
					<div class="detail-attr detail-contract">
						<div class="detail-name <?php echo esc_attr(kboard_first_real_estate_price_color($content->option->contract, $content, $board))?>"><?php echo esc_html($content->option->contract)?></div>
						<div class="detail-value"><?php echo esc_html(kboard_first_real_estate_number_to_won($content->option->contract, $content))?></div>
					</div>
					
					<?php if($content->option->address):?>
					<div class="detail-attr detail-address">
						<div class="detail-name"><?php echo esc_html($content->option->address)?></div>
					</div>
					<?php endif?>
					
					<?php if($content->option->ceo_name):?>
					<div class="detail-attr detail-ceo">
						<div class="detail-name"><?php echo get_avatar($content->getUserID(), 50, '', $content->getUserName())?></div>
						<div class="detail-value"><?php echo esc_html($content->option->ceo_name)?></div>
					</div>
					<?php endif?>
					
					<div class="detail-attr detail-contact">
						<button type="button" onclick="kboard_first_real_estate_contact()">연락처 보기 <i class="fas fa-phone"></i></button>
					</div>
				</div>
			</div>
			
			<div class="kboard-first-real-estate-option-field">
				<table class="kboard-document-add-option-value-wrap">
					<tbody>
						<tr>
							<?php if($content->option->contract == '매매'):?>
							<th>매매</th>
							<td><?php echo kboard_first_real_estate_number_to_won('매매', $content)?></td>
							<?php else:?>
							<th>보증금</th>
							<td><?php echo kboard_first_real_estate_number_to_won('전세', $content)?></td>
							<?php endif?>
							<th>방 구조</th>
							<td>
								<?php echo $content->option->living_room?>
								<?php if($content->option->rooms):?>방 <?php echo $content->option->rooms?><?php endif?>
								<?php if($content->option->bathroom):?>욕실 <?php echo $content->option->bathroom?><?php endif?>
							</td>
						</tr>
						<tr>
							<th>월세</th>
							<td><?php echo $content->option->monthly_price?></td>
							<th>건물형태</th>
							<td><?php echo $content->option->room_type?></td>
						</tr>
						<tr>
							<th>등록번호</th>
							<td><?php echo $content->uid?></td>
							<th>층/건물층수</th>
							<td>
								<?php if($content->option->floor_number) echo $content->option->floor_number . '층/'?><?php if($content->option->whole_floor) echo $content->option->whole_floor . '층'?>
							</td>
						</tr>
						
						<?php if($content->option->administration_cost || $content->option->management_expenses_included):?>
						<tr>
							<th>관리비</th>
							<td><?php echo $content->option->administration_cost?>만원</td>
							<th>관리비 포함항목</th>
							<td><?php echo implode(', ', $content->option->management_expenses_included)?></td>
						</tr>
						<?php endif?>

						<?php if($content->option->dedicated_area || $content->option->supply_area):?>
						<tr>
							<th>전용면적</th>
							<td><?php echo $content->option->dedicated_area?>m<sup>2</sup> (<?php echo $content->option->dedicated_area1?>P)</td>
							<th>공급면적</th>
							<td><?php echo $content->option->supply_area?>m<sup>2</sup> (<?php echo $content->option->supply_area1?>P)</td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->direction || $content->option->front):?>
						<tr>
							<th>방향</th>
							<td><?php echo $content->option->direction?></td>
							<th>현관</th>
							<td><?php echo $content->option->front?></td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->heating_type):?>
						<tr>
							<th>난방방식</th>
							<td colspan="3">
							<?php
							if(is_array($content->option->heating_type)){
								echo implode(', ', $content->option->heating_type);
							}
							else{
								echo $content->option->heating_type;
							}
							?>
							</td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->cooling_facility):?>
						<tr>
							<th>냉방시설</th>
							<td colspan="3">
							<?php
							if(is_array($content->option->cooling_facility)){
								echo implode(', ', $content->option->cooling_facility);
							}
							else{
								echo $content->option->cooling_facility;
							}
							?>
							</td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->living_facilities):?>
						<tr>
							<th>생활시설</th>
							<td colspan="3">
							<?php
							if(is_array($content->option->living_facilities)){
								echo implode(', ', $content->option->living_facilities);
							}
							else{
								echo $content->option->living_facilities;
							}
							?>
							</td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->security_facility):?>
						<tr>
							<th>보안시설</th>
							<td colspan="3">
							<?php
							if(is_array($content->option->security_facility)){
								echo implode(', ', $content->option->security_facility);
							}
							else{
								echo $content->option->security_facility;
							}
							?>
							</td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->other_facilities):?>
						<tr>
							<th>기타시설</th>
							<td colspan="3">
							<?php
							if(is_array($content->option->other_facilities)){
								echo implode(', ', $content->option->other_facilities);
							}
							else{
								echo $content->option->other_facilities;
							}
							?>
							</td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->additional_options):?>
						<tr>
							<th>추가옵션</th>
							<td colspan="3">
							<?php
							if(is_array($content->option->additional_options)){
								echo implode(', ', $content->option->additional_options);
							}
							else{
								echo $content->option->additional_options;
							}
							?>
							</td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->moveable_date):?>
						<tr>
							<th>입주가능일</th>
							<td colspan="3"><?php echo $content->option->moveable_date?></td>
						</tr>
						<?php endif?>
						
						<tr>
							<th>상세설명</th>
							<td colspan="3">
								<div class="kboard-content" itemprop="description">
									<div class="content-view">
										<?php echo $content->content?>
									</div>
								</div>
							</td>
						</tr>
						
						<?php if($content->option->complete_date):?>
						<tr>
							<th>준공년월</th>
							<td colspan="3"><?php echo $content->option->complete_date?></td>
						</tr>
						<?php endif?>
						
						<?php if($content->option->address):?>
						<tr>
							<th>주소</th>
							<td colspan="3"><?php echo $content->option->address?></td>
						</tr>
						<?php endif?>
						
					</tbody>
				</table>
				<?php /*
				<?php echo $content->getDocumentOptionsHTML()?>
				*/?>
			</div>
			
			<div id="kboard-first-real-estate-wrap">
				<div id="kboard-first-real-estate-canvas" class="kboard-map"></div>
			</div>
			
			<div class="kboard-document-action">
				<div class="left">
					<button type="button" class="kboard-button-action kboard-button-like" onclick="kboard_document_like(this)" data-uid="<?php echo $content->uid?>" title="<?php echo __('Like', 'kboard')?>"><i class="far fa-thumbs-up"></i> <?php echo __('Like', 'kboard')?> <span class="kboard-document-like-count"><?php echo intval($content->like)?></span></button>
					<button type="button" class="kboard-button-action kboard-button-unlike" onclick="kboard_document_unlike(this)" data-uid="<?php echo $content->uid?>" title="<?php echo __('Unlike', 'kboard')?>"><i class="far fa-thumbs-down"></i> <?php echo __('Unlike', 'kboard')?> <span class="kboard-document-unlike-count"><?php echo intval($content->unlike)?></span></button>
				</div>
				<div class="right">
					<button type="button" class="kboard-button-action kboard-button-print" onclick="kboard_document_print('<?php echo $url->getDocumentPrint($content->uid)?>')" title="<?php echo __('Print', 'kboard')?>"><i class="fas fa-print"></i> <?php echo __('Print', 'kboard')?></button>
				</div>
			</div>
			
			<?php if($content->visibleComments()):?>
			<div class="kboard-comments-area"><?php echo $board->buildComment($content->uid)?></div>
			<?php endif?>
			
			<div class="kboard-document-navi">
				<div class="kboard-prev-document">
					<?php
					$bottom_content_uid = $content->getPrevUID();
					if($bottom_content_uid):
					$bottom_content = new KBContent();
					$bottom_content->initWithUID($bottom_content_uid);
					?>
					<a href="<?php echo $url->getDocumentURLWithUID($bottom_content_uid)?>">
						<span class="navi-arrow">«</span>
						<span class="navi-document-title kboard-first-real-estate-cut-strings"><?php echo $bottom_content->title?></span>
					</a>
					<?php endif?>
				</div>
				
				<div class="kboard-next-document">
					<?php
					$top_content_uid = $content->getNextUID();
					if($top_content_uid):
					$top_content = new KBContent();
					$top_content->initWithUID($top_content_uid);
					?>
					<a href="<?php echo $url->getDocumentURLWithUID($top_content_uid)?>">
						<span class="navi-document-title kboard-first-real-estate-cut-strings"><?php echo $top_content->title?></span>
						<span class="navi-arrow">»</span>
					</a>
					<?php endif?>
				</div>
			</div>
			
			<div class="kboard-control">
				<div class="left">
					<a href="<?php echo $url->set('mod', 'list')->toString()?>" class="kboard-first-real-estate-button-small"><i class="fas fa-th-large"></i> <?php echo __('List', 'kboard')?></a>
				</div>
				<?php if($content->isEditor() || $board->permission_write=='all'):?>
				<div class="right">
					<a href="<?php echo $url->getContentEditor($content->uid)?>" class="kboard-first-real-estate-button-small"><i class="fas fa-eraser"></i> <?php echo __('Edit', 'kboard')?></a>
					<a href="<?php echo $url->getContentRemove($content->uid)?>" class="kboard-first-real-estate-button-small" onclick="return confirm('<?php echo __('Are you sure you want to delete?', 'kboard')?>');"><i class="fas fa-trash"></i> <?php echo __('Delete', 'kboard')?></a>
				</div>
				<?php endif?>
			</div>
			
			<?php if($board->contribution() && !$board->meta->always_view_list):?>
			<div class="kboard-first-real-estate-poweredby">
				<a href="https://www.cosmosfarm.com/products/kboard" onclick="window.open(this.href);return false;" title="<?php echo __('KBoard is the best community software available for WordPress', 'kboard')?>">Powered by KBoard</a>
			</div>
			<?php endif?>
		</div>
	</div>
</div>

<script>
var first_real_estate = {
	board_id:'<?php echo intval($board->id)?>',
	request_uri:'<?php echo $_SERVER['REQUEST_URI']?>',
	kboard_mod:'<?php echo kboard_mod('document')?>',
	rpp:'<?php echo intval($board->page_rpp)?>',
	map_location_lat:'<?php echo esc_js($content->option->map_location_lat)?>',
	map_location_lng:'<?php echo esc_js($content->option->map_location_lng)?>',
	default_zoom:'<?php echo esc_js(kboard_first_real_estate_default_zoom($board, 'document'))?>',
	skin_path: '<?php echo $skin_path?>',
	contact_top: '<?php echo esc_js(apply_filters('kboard_first_real_estate_document_contact_top', '0', $content, $board))?>',
	security:'<?php echo wp_create_nonce('kboard_first_real_estate_get_gps_list')?>'
}
</script>
<?php
wp_enqueue_script('lightslider', KBOARD_URL_PATH . '/assets/lightslider/js/lightslider.js', array('jquery'), '1.1.6');
wp_enqueue_style('lightslider', KBOARD_URL_PATH . '/assets/lightslider/css/lightslider.css', array(), '1.1.6');
wp_enqueue_style('lightgallery', "{$skin_path}/lightgallery/css/lightgallery.min.css", array(), '1.6.11');
wp_enqueue_script('lightgallery', "{$skin_path}/lightgallery/js/lightgallery.min.js", array(), '1.6.11', true);
wp_enqueue_script('lg-zoom', "{$skin_path}/lightgallery/js/lg-zoom.min.js", array(), '1.1.0', true);
wp_enqueue_script('kboard-first-real-estate-document', "{$skin_path}/document.js", array(), KBOARD_VERSION, true);

if(!$board->meta->always_view_list){
	wp_enqueue_script('kboard-first-real-estate-script', "{$skin_path}/google-maps.js", array(), KBOARD_VERSION, true);
	wp_enqueue_script('kboard-first-real-estate-google-maps', 'https://maps.googleapis.com/maps/api/js?key='.kboard_first_real_estate_google_maps_api_key($board).'&language='.get_locale().'&libraries=places&callback=kboard_first_real_estate_init_map', array(), KBOARD_VERSION, true);
	wp_enqueue_script('kboard-first-real-estate-marker-clusterer', "{$skin_path}/markerclusterer.js", array(), '1.0.3', true);
}
?>