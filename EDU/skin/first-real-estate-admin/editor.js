/**
 * @author http://www.cosmosfarm.com/
 */

jQuery(document).ready(function(){
	jQuery('input[type="checkbox"]', '.kboard-attr-subject-name').on('click', function(e){
		var wrap = jQuery(this).parents('.kboard-attr-subject-name');
		var search_option = jQuery(this).parents('.attr-value-label');
		
		if(jQuery(search_option, wrap).hasClass('main')){
			if(jQuery(this).prop('checked')){
				jQuery('.english input[type="checkbox"]', wrap).prop('disabled', true);
				jQuery('.english input[type="checkbox"]', wrap).prop('checked', false);
			}
			else{
				jQuery('.english input[type="checkbox"]', wrap).prop('disabled', false);
			}
		}
		else if(jQuery(search_option, wrap).hasClass('english')){
			if(jQuery(this).prop('checked')){
				jQuery('.main input[type="checkbox"]', wrap).prop('disabled', true);
				jQuery('.main input[type="checkbox"]', wrap).prop('checked', false);
			}
			else if(jQuery('.english input[type="checkbox"]:checked', wrap).length <= 0){
				jQuery('.main input[type="checkbox"]', wrap).prop('disabled', false);
			}
		}
	});
});

function kboard_editor_execute(form){
	jQuery.fn.exists = function(){
		return this.length>0;
	};
	
	/*
	 * 잠시만 기다려주세요.
	 */
	if(jQuery(form).data('submitted')){
		alert(kboard_localize_strings.please_wait);
		return false;
	}
	
	/*
	 * 폼 유효성 검사
	 */
	var validation = '';
	kboard_fields_validation(form, function(fields){
		if(fields){
			validation = fields;
			jQuery(fields).focus();
		}
	});
	
	if(!validation){
		if(parseInt(jQuery('input[name=user_id]', form).val()) > 0){
			// 로그인 사용자의 경우 비밀글 체크시에만 비밀번호를 필수로 입력합니다.
			if(jQuery('input[name=secret]', form).prop('checked') && !jQuery('input[name=password]', form).val()){
				alert(kboard_localize_strings.please_enter_the_password);
				jQuery('input[name=password]', form).focus();
				return false;
			}
		}
		else{
			// 비로그인 사용자는 반드시 비밀번호를 입력해야 합니다.
			if(!jQuery('input[name=password]', form).val()){
				alert(kboard_localize_strings.please_enter_the_password);
				jQuery('input[name=password]', form).focus();
				return false;
			}
		}
		if(jQuery('input[name=captcha]', form).exists() && !jQuery('input[name=captcha]', form).val()){
			// 캡차 필드가 있을 경우 필수로 입력합니다.
			alert(kboard_localize_strings.please_enter_the_CAPTCHA);
			jQuery('input[name=captcha]', form).focus();
			return false;
		}
		
		jQuery(form).data('validation', 'ok');
	}
	
	if(jQuery(form).data('validation') == 'ok'){
		jQuery(form).data('submitted', 'submitted');
		jQuery('[type=submit]', form).text(kboard_localize_strings.please_wait);
		jQuery('[type=submit]', form).val(kboard_localize_strings.please_wait);
		return true;
	}
	
	return false;
}

function kboard_toggle_password_field(checkbox){
	var form = jQuery(checkbox).parents('.kboard-form');
	if(jQuery(checkbox).prop('checked')){
		jQuery('.secret-password-row', form).show();
		setTimeout(function(){
			jQuery('.secret-password-row input[name=password]', form).focus();
		}, 0);
	}
	else{
		jQuery('.secret-password-row', form).hide();
		jQuery('.secret-password-row input[name=password]', form).val('');
	}
}

function kboard_first_real_estate_admin_member_nation(){
	var text = jQuery('#member_nation option:selected').text();
	jQuery('input[name="kboard_option_member_nation_ko"]').val(text);
}

function kboard_first_real_estate_admin_postcode_address_search(){
	var width = 500;
	var height = 600;
	new daum.Postcode({
		width: width,
		height: height,
		oncomplete: function(data){
			var address = '';
			var jibunAddress = data.autoJibunAddress ? data.autoJibunAddress : data.jibunAddress;
			if(data.bname1){
				address = data.sido + ' ' + data.sigungu + ' ' + data.bname1 + ' ' + data.bname;
			}
			else{
				address = data.sido + ' ' + data.sigungu + ' ' + data.bname;
			}
			
			jQuery('#kboard_option_address').val(address);
			jQuery('#map_address').val(data.roadAddress);
			var form = jQuery('.kboard-form', '#kboard-first-real-estate-admin-editor');
			kboard_first_real_estate_admin_address_to_gps(form, jibunAddress);
			
			setTimeout(function(){
				jQuery('#map_address').focus();
			});
		}
	}).open({
		left: (screen.availWidth-width)*0.5,
		top: (screen.availHeight-height)*0.5
	});
}

var map;
var markers = [];
function kboard_first_real_estate_admin_init_map(){
	var map_div;
	var map_option = {
		zoom : 16,
		mapTypeControl : true,
		mapTypeId : google.maps.MapTypeId.ROADMAP,
		scrollwheel : true,
		gestureHandling : 'greedy'
	};
	var marker;
	
	map_div = jQuery('#kboard-first-real-estate-admin-canvas')[0];
	jQuery('#kboard-first-real-estate-admin-wrap').addClass('active');
	
	map_option.center = {lat: parseFloat(first_real_estate_editor.google_map_lat), lng: parseFloat(first_real_estate_editor.google_map_lng)};
	map_option.zoom = 16;

	map = new google.maps.Map(map_div, map_option);
	
	if(jQuery('input[name="uid"]', '#kboard-first-real-estate-admin-editor .kboard-form').val()){
		marker = new google.maps.Marker({
			position: {lat: parseFloat(first_real_estate_editor.google_map_lat), lng: parseFloat(first_real_estate_editor.google_map_lng)},
			map: map
		});
		markers.push(marker);
	}
	
	google.maps.event.addListener(map, 'click', function(event){
		kboard_first_real_estate_admin_remove_all_markers();
		
		var event_lat = event.latLng.lat();
		var event_lng = event.latLng.lng();
		
		marker = new google.maps.Marker({
			position: {lat: event_lat, lng: event_lng},
			map: map
		});
		
		markers.push(marker);
		
		var form = jQuery('.kboard-form', '#kboard-first-real-estate-admin-editor');
		jQuery('input[name=kboard_option_map_location_lat]', form).val(event.latLng.lat());
		jQuery('input[name=kboard_option_map_location_lng]', form).val(event.latLng.lng());
	});
}

function kboard_first_real_estate_admin_remove_all_markers(){
	for(i=0; i<markers.length; i++){
		markers[i].setMap(null);
    }
}

function kboard_first_real_estate_admin_address_to_gps(form, address){
	if(address){
		jQuery.get(first_real_estate_editor.permalink, {action:'kboard_first_real_estate_admin_geocode', board_id:first_real_estate_editor.board_id, address:address, security:first_real_estate_editor.security}, function(res){
			if(res.result == 'success'){
				jQuery('input[name=kboard_option_map_location_lat]', form).val(res.data[0].geometry.location.lat);
				jQuery('input[name=kboard_option_map_location_lng]', form).val(res.data[0].geometry.location.lng);

				kboard_first_real_estate_admin_remove_all_markers();
				
				var marker = new google.maps.Marker({
					position: {lat: res.data[0].geometry.location.lat, lng: res.data[0].geometry.location.lng},
					map: map
				});
				markers.push(marker);
				map.setCenter({lat: res.data[0].geometry.location.lat, lng: res.data[0].geometry.location.lng});
			}
		});
	}
	else{
		alert('지도 표시 주소를 입력해주세요.');
		jQuery('input[name=kboard_option_map_address]', form).focus();
	}
}

function kboard_first_real_estate_admin_auto_fill_square_meter(event, meta_key){
	var key_code = (event.which) ? event.which : event.keyCode;
	
	if((key_code >= 48 && key_code <= 57) || (key_code >= 96 && key_code <= 105) ||
		key_code == 8 || key_code == 46 ||
		key_code == 38 || key_code == 40 || key_code == 37 || key_code == 39){
		var pyeong = 3.305785;
		var target = parseFloat(jQuery('#kboard_option_'+meta_key+'1').val());
		var value = (target * pyeong).toFixed(2);
	
		if(target){
			jQuery('#kboard_option_'+meta_key).val(value);
		}
	}
}

function kboard_first_real_estate_admin_auto_fill_pyeong(event, meta_key){
	var key_code = (event.which) ? event.which : event.keyCode;
	
	if((key_code >= 48 && key_code <= 57) || (key_code >= 96 && key_code <= 105) ||
		key_code == 8 || key_code == 46 ||
		key_code == 38 || key_code == 40 || key_code == 37 || key_code == 39){
		var pyeong = 3.305785;
		var target = parseFloat(jQuery('#kboard_option_'+meta_key).val());
		
		jQuery('#kboard_option_'+meta_key).val(target);
		
		if(target){
			jQuery('#kboard_option_'+meta_key+'1').val(parseInt(target / pyeong));
		}
	}
}

function kboard_radio_reset(obj){
	jQuery(obj).parents('.kboard-attr-row').find('input[type=radio]').each(function(){
		jQuery(this).prop('checked',false);
	});
	jQuery(obj).parents('.kboard-attr-row').find('input[type=text]').each(function(){
		jQuery(this).val('');
	});
	jQuery(obj).parents('.kboard-attr-row').find('input[type=number]').each(function(){
		jQuery(this).val('');
	});
}

function kboard_first_real_estate_admin_hide_field(obj){
	if(!jQuery(obj).val()){
		jQuery('#kboard_option_floor_number').show();
	}
	else{
		jQuery('#kboard_option_floor_number').hide();
	}
}

jQuery(window).bind('beforeunload',function(e){
	e = e || window.event;
	if(jQuery('.kboard-form').data('submitted') != 'submitted'){
		var dialogText = kboard_localize_strings.changes_you_made_may_not_be_saved;
		e.returnValue = dialogText;
		return dialogText;
	}
});

function kboard_first_real_estate_admin_required_price(){
	var contract = jQuery('input[name="kboard_option_contract"]:checked').val();
	
	jQuery('.kboard-first-real-estate-admin-price-information', '#kboard-first-real-estate-admin-editor').removeClass('required');
	
	switch(contract){
		case '전세': jQuery('#kboard_option_price').addClass('required'); break;
		case '월세': jQuery('#kboard_option_monthly_price').addClass('required'); break;
		case '매매': jQuery('#kboard_option_selling_price').addClass('required'); break;
		case '단기임대': jQuery('#kboard_option_monthly_price').addClass('required'); break;
	}
}

jQuery(document).ready(function(){
	kboard_first_real_estate_admin_required_price();
	
	jQuery('input[name="kboard_option_contract"]', '#kboard-first-real-estate-admin-editor').on('click', function(){
		kboard_first_real_estate_admin_required_price();
	});
	
	if(first_real_estate_editor.locale == 'ko_KR'){
		jQuery('.datepicker').datepicker({
			closeText : '닫기',
			prevText : '이전달',
			nextText : '다음달',
			currentText : '오늘',
			monthNames : [ '1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월' ],
			monthNamesShort : [ '1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월' ],
			dayNames : [ '일', '월', '화', '수', '목', '금', '토' ],
			dayNamesShort : [ '일', '월', '화', '수', '목', '금', '토' ],
			dayNamesMin : [ '일', '월', '화', '수', '목', '금', '토' ],
			weekHeader : 'Wk',
			dateFormat: "yy년 mm월 dd일",
			changeMonth: true,
			changeYear: true,
			firstDay : 0,
			isRTL : false,
			duration : 0,
			showAnim : 'show',
			showMonthAfterYear : true,
			yearSuffix : '년'
		});
		
		jQuery('#kboard_option_complete_date').datepicker('option', 'yearRange', '1900:+10');
	}
	else{
		jQuery('.datepicker').datepicker();
	}
});

function kboard_first_real_estate_admin_code(select, type){
	var code = jQuery('option:selected', select).data('code');
	
	if(type == 'sido'){
		if(code){
			kboard_first_real_estate_admin_sigoon(code, 'editor');
		}
		else{
			jQuery('select[name="kboard_option_region_name2"]').html('<option value="">시군구 선택</option>');
			jQuery('select[name="kboard_option_region_name3"]').html('<option value="">읍면동 선택</option>');
			jQuery('input[name="kboard_option_region_code2"]').val('');
			jQuery('input[name="kboard_option_region_code3"]').val('');
		}
		jQuery('input[name="kboard_option_region_code1"]').val(code);
	}
	else if(type == 'sigoongu'){
		if(code){
			kboard_first_real_estate_admin_dong(code, 'editor');
		}
		else{
			jQuery('select[name="kboard_option_region_name3"]').html('<option value="">읍면동 선택</option>');
			jQuery('input[name="kboard_option_region_code3"]').val('');
		}
		
		jQuery('input[name="kboard_option_region_code2"]').val(code);
	}
	else{
		jQuery('input[name="kboard_option_region_code3"]').val(code);
	}
}

function kboard_first_real_estate_admin_sigoon(sido_code, mod){
	if(sido_code){
		jQuery('select[name="kboard_option_region_name3"]').html('<option value="">읍면동 선택</option>');
		jQuery.post(kboard_settings.ajax_url, {action:'kboard_first_real_estate_admin_sigoon', sido_code:sido_code, mod:mod, security:kboard_settings.ajax_security}, function(res){
			if(res.result == 'success'){
				jQuery('select[name="kboard_option_region_name2"]').html(res.html);
			}
			else{
				alert(res.message);
			}
		});
	}
	return false;
}

function kboard_first_real_estate_admin_dong(dong_code, mod){
	if(dong_code){
		jQuery.post(kboard_settings.ajax_url, {action:'kboard_first_real_estate_admin_dong', dong_code:dong_code, mod:mod, security:kboard_settings.ajax_security}, function(res){
			if(res.result == 'success'){
				jQuery('select[name="kboard_option_region_name3"]').html(res.html);
			}
			else{
				alert(res.message);
			}
		});
	}
}