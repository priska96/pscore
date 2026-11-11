/**
 * @author https://www.cosmosfarm.com/
 */

jQuery(document).ready(function(){
	kboard_first_real_estate_init_slider();
	
	jQuery('input[type="checkbox"]', '.kboard-first-real-estate-search').on('click', function(e){
		var wrap = jQuery(this).parents('.kboard-first-real-estate-target');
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
		
		jQuery('form', '.kboard-first-real-estate-search').submit();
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
	
	jQuery('.kboard-first-real-estate-price', '.kboard-first-real-estate-search').keyup(function(event){
		var obj = jQuery(this);
		var wrap = jQuery(obj).parents('.kboard-first-real-estate-target');
		
		jQuery(obj).val(jQuery(obj).val().replace(/[^0-9]/g,''));
		
		var key_code = (event.which) ? event.which : event.keyCode;
		
		// 숫자, backspace, delete 허용
		if((key_code >= 48 && key_code <= 57) || (key_code >= 96 && key_code <= 105) || key_code == 8 || key_code == 46){
			jQuery(obj).val(jQuery(obj).val().replace(/(^0+)/, ''));
			if(jQuery(obj).val() < 0 || jQuery(obj).val() == ''){
				jQuery(obj).val(0);
			}
			
			if(jQuery(obj).val() > 999999){
				jQuery(obj).val(999999);
			}
			
			var search_price = jQuery(obj).parents('.kboard-first-real-estate-price-range').siblings('.kboard-first-real-estate-search-price');
			var minimum_price = jQuery(obj).parents('.kboard-first-real-estate-price-range').find('.minimun-price');
			var maximum_price = jQuery(obj).parents('.kboard-first-real-estate-price-range').find('.maximun-price');
			var siblings = jQuery(obj).parents('.kboard-first-real-estate-price-range').siblings('.kboard-first-real-estate-slider');
			
			var min_value = kboard_real_esate_won_to_number(jQuery(minimum_price).val());
			var max_value = kboard_real_esate_won_to_number(jQuery(maximum_price).val());
			
			jQuery(siblings).slider('values', '0', min_value);
			jQuery(siblings).slider('values', '1', max_value);
			
			jQuery(search_price).val(min_value + ' AND ' + max_value);
			jQuery(search_price).addClass('active-search');
		}
		
		if(key_code == 13){
			var wrap = jQuery(this).parents('.kboard-first-real-estate-target');
			
			if(jQuery('input[name="deposit_price"]').val() == '0 AND 999999' && jQuery('input[name="monthly_price"]').val() == '0 AND 999999'){
				jQuery(wrap).find('.kboard-first-real-estate-type').removeClass('active-button');
			}
			else{
				jQuery(wrap).find('.kboard-first-real-estate-type').addClass('active-button');
			}
			
			if(jQuery('input[name="deposit_price"]').val() == '0 AND 999999'){
				jQuery('input[name="deposit_price"]').removeClass('active-search');
			}
			if(jQuery('input[name="monthly_price"]').val() == '0 AND 999999'){
				jQuery('input[name="monthly_price"]').removeClass('active-search');
			}
			
			jQuery('form', '.kboard-first-real-estate-search').submit();
		}
		
	});
	
	jQuery('.kboard-first-real-estate-price', '.kboard-first-real-estate-search').focus(function(){
		var text = kboard_real_esate_won_to_number(jQuery(this).val());
		jQuery(this).val(text);
	});
	
	jQuery('.kboard-first-real-estate-price', '.kboard-first-real-estate-search').blur(function(){
		var text = kboard_real_esate_number_to_won(jQuery(this).val());
		jQuery(this).val(text);
		
		if(jQuery('input[name="deposit_price"]').val() == '0 AND 999999'){
			jQuery('input[name="deposit_price"]').removeClass('active-search');
		}
		if(jQuery('input[name="monthly_price"]').val() == '0 AND 999999'){
			jQuery('input[name="monthly_price"]').removeClass('active-search');
		}
		jQuery('form', '.kboard-first-real-estate-search').submit();
	});
});

function kboard_first_real_estate_init_slider(){
	jQuery('#kboard-first-real-estate-deposit-price-slider').slider({
		range: true,
		min: 0,
		max: 100100,
		step: 100,
		values: [0, 100100],
		slide: function(event, ui){
			var obj1 = jQuery('#kboard-first-real-estate-deposit-minimum');
			var obj2 = jQuery('#kboard-first-real-estate-deposit-maximum');
			var obj3 = jQuery('input[name="deposit_price"]');
			
			kboard_first_real_estate_slider_change_price(ui.values[0], ui.values[1], '100000', obj1, obj2, obj3);
		},
		stop: function(event, ui){
			var wrap = jQuery(ui.handle).parents('.kboard-first-real-estate-target');
			
			if(ui.values[0] > 0 || ui.values[1] < 100000){
				jQuery('input[name="deposit_price"]').addClass('active-search');
				jQuery(wrap).find('.kboard-first-real-estate-type').addClass('active-button');
			}
			else{
				jQuery('input[name="deposit_price"]').removeClass('active-search');
				if(jQuery('input[name="monthly_price"]').val() == '0 AND 999999'){
					jQuery(wrap).find('.kboard-first-real-estate-type').removeClass('active-button');
				}
			}
			
			jQuery('form', '.kboard-first-real-estate-search').submit();
		}
	});
	
	jQuery('#kboard-first-real-estate-monthly-price-slider').slider({
		range: true,
		min: 0,
		max: 260,
		values: [0, 260],
		step: 10,
		slide: function(event, ui){
			var obj1 = jQuery('#kboard-first-real-estate-monthly-minimum');
			var obj2 = jQuery('#kboard-first-real-estate-monthly-maximum');
			var obj3 = jQuery('input[name="monthly_price"]');
			kboard_first_real_estate_slider_change_price(ui.values[0], ui.values[1], '250', obj1, obj2, obj3);
		},
		stop: function(event, ui){
			var wrap = jQuery(ui.handle).parents('.kboard-first-real-estate-target');
			
			if(ui.values[0] > 0 || ui.values[1] < 260){
				jQuery('input[name="monthly_price"]').addClass('active-search');
				jQuery(wrap).find('.kboard-first-real-estate-type').addClass('active-button');
			}
			else{
				jQuery('input[name="monthly_price"]').removeClass('active-search');
				if(jQuery('input[name="deposit_price"]').val() == '0 AND 999999'){
					jQuery(wrap).find('.kboard-first-real-estate-type').removeClass('active-button');
				}
			}
			
			jQuery('form', '.kboard-first-real-estate-search').submit();
		}
	});
	
	jQuery('#kboard-first-real-estate-selling-price-slider').slider({
		range: true,
		min: 0,
		max: 100100,
		step: 100,
		values: [0, 100100],
		slide: function(event, ui){
			var obj1 = jQuery('#kboard-first-real-estate-selling-price-minimum');
			var obj2 = jQuery('#kboard-first-real-estate-selling-price-maximum');
			var obj3 = jQuery('input[name="selling_price"]');
			
			kboard_first_real_estate_slider_change_price(ui.values[0], ui.values[1], '100000', obj1, obj2, obj3);
		},
		stop: function(event, ui){
			var wrap = jQuery(ui.handle).parents('.kboard-first-real-estate-target');
			
			if(ui.values[0] > 0 || ui.values[1] < 100000){
				jQuery('input[name="selling_price"]').addClass('active-search');
				jQuery(wrap).find('.kboard-first-real-estate-type').addClass('active-button');
			}
			else{
				jQuery('input[name="selling_price"]').removeClass('active-search');
				if(jQuery('input[name="monthly_price"]').val() == '0 AND 999999'){
					jQuery(wrap).find('.kboard-first-real-estate-type').removeClass('active-button');
				}
			}
			
			jQuery('form', '.kboard-first-real-estate-search').submit();
		}
	});
}

function kboard_first_real_estate_slider_change_price(min_value, max_value, max_limit, obj1, obj2, obj3){
	var min_text = min_value;
	var max_text = max_value;
	
	var min_value_length = min_value.toString().length;
	var max_value_length = max_value.toString().length;
	
	if(min_value == 0){
		min_text = '0';
	}
	if(min_value > max_limit){
		min_text = '999999';
		min_value = '999999';
	}
	if(max_value == 0){
		max_text = '0';
	}
	if(max_value > max_limit){
		max_text = '999999';
		max_value = '999999';
	}
	
	min_text = kboard_real_esate_number_to_won(min_text);
	max_text = kboard_real_esate_number_to_won(max_text);
	
	jQuery(obj1).val(min_text);
	jQuery(obj2).val(max_text);
	jQuery(obj3).val(min_value + ' AND ' + max_value);
}

function kboard_real_esate_search_option_reset(){
	var reset = confirm('검색 옵션을 초기화 하시겠습니까?');

	if(reset){
		jQuery('#kboard-first-real-estate-deposit-price-slider').slider('values', [0, 100100]);
		jQuery('#kboard-first-real-estate-monthly-price-slider').slider('values', [0, 260]);
		jQuery('.kboard-first-real-estate-price.minimun-price').val('0원');
		jQuery('.kboard-first-real-estate-price.maximun-price').val('무제한');
		
		jQuery('.kboard-first-real-estate-type').removeClass('active-button');
		
		jQuery('.active-search', '.kboard-first-real-estate-search').each(function(){
			jQuery(this).removeClass('active-search');
			if(jQuery(this).prop('checked')){
				jQuery(this).prop('checked', false);
			}
			else{
				jQuery(this).val('0 AND 999999');
			}
		});
		
		jQuery('form', '.kboard-first-real-estate-search').submit();
	}
}

function kboard_real_esate_number_to_won(price){
	// 숫자 -> 원화
	var price_length = price.toString().length;
	var text = price;
	
	if(price > 100000) return '무제한';
	if(price == 0) return '0원';
	
	if(price_length > 4){
		var hundred_million = price.toString().slice(0, -4);
		var ten_thounsand_won = price.toString().substring(price_length - 4);
		
		text = hundred_million + '억';
		if(ten_thounsand_won != '0000'){
			if(ten_thounsand_won < '1000'){
				ten_thounsand_won = ten_thounsand_won.replace(/(^0+)/, '');
			}
			text += ten_thounsand_won + '만';
		}
	}
	else{
		text = text + '만';
	}
	return text;
}

function kboard_real_esate_won_to_number(price){
	// 원화 -> 숫자
	if(price == '무제한') return '999999';
	if(price.indexOf('억') >= 0){
		if(price.toString().length < 4){
			price += '0000';
		}
		var ten_thousand = price.substring(price.indexOf('억')+1).replace(/[^0-9\.]+/g, '');
		if(ten_thousand.length < 4){
			var hundred_million = price.substring(0, price.indexOf('억'));
			price = hundred_million + '0' + ten_thousand;
		}
	}
	
	price = price.replace(/[^0-9\.]+/g, '');
	return price;
}