/**
 * @author https://www.cosmosfarm.com/
 */

jQuery(document).ready(function(){
	jQuery('input[name="user_login"]', '.kboard-first-real-estate-search').on('keyup', function(e){
		var wrap = jQuery(this).parents('.kboard-first-real-estate-target');
		
		if(jQuery(this).val()){
			jQuery(wrap).find('.kboard-first-real-estate-type').addClass('active-button');
			jQuery(this).addClass('active-search');
		}
		else{
			jQuery(wrap).find('.kboard-first-real-estate-type').removeClass('active-button');
			jQuery(this).removeClass('active-search');
		}
	});
	
	jQuery('input[type="checkbox"]', '.kboard-first-real-estate-search').on('click', function(e){
		var wrap = jQuery(this).parents('.kboard-first-real-estate-target');
		var search_option = jQuery(this).parents('.kboard-first-real-estate-search-option');
		
		if(jQuery(wrap).find(jQuery('input[type="checkbox"]:checked')).length > 0){
			jQuery(wrap).find('.kboard-first-real-estate-type').addClass('active-button');
		}
		else{
			jQuery(wrap).find('.kboard-first-real-estate-type').removeClass('active-button');
		}
		
		if(jQuery(this).hasClass('active-search')){
			jQuery(this).removeClass('active-search');
		}
		else{
			jQuery(this).addClass('active-search');
		}
		
		if(jQuery(search_option, wrap).hasClass('all')){ // 과목 무관
			if(jQuery(this).prop('checked')){
				jQuery('.subject .CheckBox', wrap).addClass('disabled');
				jQuery('.subject input[type="checkbox"]', wrap).prop('disabled', true);
				jQuery('.subject input[type="checkbox"]', wrap).prop('checked', false);
			}
			else{
				jQuery('.subject .CheckBox', wrap).removeClass('disabled');
				jQuery('.subject input[type="checkbox"]', wrap).prop('disabled', false);
			}
		}
		else if(jQuery(search_option, wrap).hasClass('main')){ // 과목 영어 선택
			if(jQuery(this).prop('checked')){
				jQuery('.english .CheckBox', wrap).addClass('disabled');
				jQuery('.english input[type="checkbox"]', wrap).prop('disabled', true);
				jQuery('.english input[type="checkbox"]', wrap).prop('checked', false);
			}
			else{
				jQuery('.english .CheckBox', wrap).removeClass('disabled');
				jQuery('.english input[type="checkbox"]', wrap).prop('disabled', false);
			}
		}
		else if(jQuery(search_option, wrap).hasClass('english')){ // 영어 세부 항목 선택
			if(jQuery(this).prop('checked')){
				jQuery('.main .CheckBox', wrap).addClass('disabled');
				jQuery('.main input[type="checkbox"]', wrap).prop('disabled', true);
				jQuery('.main input[type="checkbox"]', wrap).prop('checked', false);
			}
			else if(jQuery('.english input[type="checkbox"]:checked', wrap).length <= 0){
				jQuery('.main .CheckBox', wrap).removeClass('disabled');
				jQuery('.main input[type="checkbox"]', wrap).prop('disabled', false);
			}
		}
		
//		jQuery('form', '.kboard-first-real-estate-search').submit();
	});
	
	jQuery('select', '.kboard-first-real-estate-search').on('change', function(e){
		var value = jQuery(this).val();
		var wrap = jQuery(this).parents('.kboard-first-real-estate-target');
		
		if(value){
			jQuery(wrap).find('.kboard-first-real-estate-type').addClass('active-button');
			jQuery(this).addClass('active-search');
		}
		else{
			jQuery(this).removeClass('active-search');
			if(jQuery(wrap).find('select.active-search').length <= 0){
				jQuery(wrap).find('.kboard-first-real-estate-type').removeClass('active-button');
			}
		}
	});
	
	jQuery('html').mousedown(function(e){
		var parent = jQuery(e.target).parents('.kboard-first-real-estate-target').length;
		
		if(!parent){
			jQuery('.kboard-first-real-estate-target').removeClass('active');
			jQuery('.kboard-first-real-estate-type').children('.kboard-spread').html('<i class="fas fa-chevron-down"></i>');
	    }
	});
	
	jQuery('.kboard-first-real-estate-type', '.kboard-first-real-estate-search').on('click', function(e){
		if(jQuery(this).parent().hasClass('active')){
			jQuery(this).parent().removeClass('active');
			jQuery(this).find('.kboard-spread').html('<i class="fas fa-chevron-down"></i>');
		}
		else{
			jQuery('.kboard-first-real-estate-target').removeClass('active');
			jQuery('.kboard-first-real-estate-target').find('.kboard-spread').html('<i class="fas fa-chevron-down"></i>');
			jQuery(this).parent().addClass('active');
			jQuery(this).find('.kboard-spread').html('<i class="fas fa-chevron-up"></i>');
			
			var kboard_first_real_estate_list = (jQuery(window).width() - (jQuery('#kboard-first-real-estate-list').offset().left + jQuery('#kboard-first-real-estate-list').outerWidth()));
			var search_option = (jQuery(window).width() - (jQuery(this).next().offset().left + jQuery(this).next().outerWidth()));
			if(kboard_first_real_estate_list > search_option){
				jQuery(this).next().css({right: '0', left: 'auto'});
			}
		}
	});
});

function kboard_real_esate_search_option_toggle(obj){
	if(jQuery(obj).hasClass('active')){
		jQuery(obj).removeClass('active');
		jQuery('.kboard-first-real-estat-filter').removeClass('active');
	}
	else{
		jQuery(obj).addClass('active');
		jQuery('.kboard-first-real-estat-filter').addClass('active');
	}
}

function kboard_real_esate_search_option_execute(form){
	jQuery(form, '.kboard-first-real-estate-search').submit();
}

function kboard_real_esate_search_option_reset(form){
	var reset = confirm('검색 옵션을 초기화 하시겠습니까?');

	if(reset){
		jQuery('#kboard-first-real-estate-deposit-price-slider').slider('values', [0, 100100]);
		jQuery('#kboard-first-real-estate-monthly-price-slider').slider('values', [0, 260]);
		jQuery('.kboard-first-real-estate-price.minimun-price').val('0원');
		jQuery('.kboard-first-real-estate-price.maximun-price').val('무제한');
		
		jQuery('.kboard-first-real-estate-type').removeClass('active-button');
		
		jQuery('.active-search', form).each(function(){
			jQuery(this).removeClass('active-search');
			if(jQuery(this).prop('checked')){
				jQuery(this).prop('checked', false);
			}
		});
		
		jQuery('select', '.kboard-first-real-estate-search').val('').prop('selected', '');
		jQuery('input[name="keyword"]', '#kboard-first-real-estate-list').val('');
		
		jQuery('form', '.kboard-first-real-estate-search').submit();
	}
}

function kboard_first_real_estate_sigoon(mod){
	var sido_code = jQuery('#region_name1 option:selected').data('code');
	if(sido_code){
		jQuery('select[name="region_name3"]').html('<option value="">읍면동 선택</option>');
		
		jQuery.post(kboard_settings.ajax_url, {action:'kboard_first_real_estate_sigoon', sido_code:sido_code, mod:mod, security:kboard_settings.ajax_security}, function(res){
			if(res.result == 'success'){
				jQuery('select[name="region_name2"]').html(res.html);
			}
			else{
				alert(res.message);
			}
		});
	}

	return false;
}

function kboard_first_real_estate_dong(mod){
	var dong_code = jQuery('#region_name2 option:selected').data('code');
	
	if(dong_code){
		jQuery.post(kboard_settings.ajax_url, {action:'kboard_first_real_estate_dong', dong_code:dong_code, mod:mod, security:kboard_settings.ajax_security}, function(res){
			if(res.result == 'success'){
				jQuery('select[name="region_name3"]').html(res.html);
			}
			else{
				alert(res.message);
			}
		});
	}
}

function kboard_first_real_estate_dong2(){
	jQuery('input[name="region_name3"]').removeClass('active-search');
	jQuery('input[name="region_name3"]:checked').addClass('active-search');
}

function kboard_first_real_estate_check_subject_etc(obj){
	if(jQuery(obj).prop('checked')){
		alert('기타과목의 신청은 전화로 문의주세요');
	}
}