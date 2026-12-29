/**
 * @author https://www.cosmosfarm.com/
 */

jQuery(document).ready(function(){
	jQuery('input[name="user_login"]', '.kboard-first-real-estate-search').on('input', function(e){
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
				jQuery('.subject .CheckBox, .main .CheckBox, .english .CheckBox', wrap).addClass('disabled');
				jQuery('input:checkbox', wrap).not(this).prop('disabled', true);
				jQuery('input:checkbox', wrap).not(this).prop('checked', false);
			}
			else{
				jQuery('.subject .CheckBox, .main .CheckBox, .english .CheckBox', wrap).removeClass('disabled');
				jQuery('input:checkbox', wrap).not(this).prop('disabled', false);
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
	var root = jQuery(form);
	root.find('input:checkbox').prop({checked:false,disabled:false});
	root.find('select, input[type="text"]').val('');
	root.find('.active-search, .active-button, .CheckBox.disabled').removeClass('active-search active-button disabled');
	root.find('#region_name1').trigger('change');
	root.trigger('submit');
}

jQuery(function ($) {
	$('.kboard-first-real-estate-search .edu-area').each(function () {
		const panel = $(this);
		const province = panel.find('[name="region_name1"]');
		const district = panel.find('[name="region_name2"]');
		const town = panel.find('[name="region_name3"]');
		const areas = province.data('areas') || {};
		const en = first_real_estate.lang === 'en';
		const label = name => en ? first_real_estate.places[name] || name : name;
		const button = panel.prev('button');
		const title = button.text().trim();
		const caption = $('<span>').text(title);
		button.contents().filter(function () { return this.nodeType === 3; }).remove();
		button.prepend(caption);
		function populate(select, items, prompt) {
			const keys = Object.keys(items || {}).sort((a,b) => label(a).localeCompare(label(b), en ? 'en' : 'ko'));
			const placeholder = items ? (en ? 'All' : '전체') : prompt;
			select.empty().append(new Option(placeholder, '')).prop('disabled', !keys.length).removeClass('active-search');
			keys.forEach(name => select.append(new Option(label(name), name)));
		}
		province.on('change', function () {
			populate(district, areas[this.value], en ? 'Choose a city first' : '시·도 먼저 선택');
			populate(town, null, en ? 'Choose a district first' : '시·군·구 먼저 선택');
		});
		district.on('change', function () {
			populate(town, (areas[province.val()] || {})[this.value], en ? 'Choose a district first' : '시·군·구 먼저 선택');
		});
		panel.on('change', 'select', function (event) {
			const selected = town.val() || district.val() || province.val();
			caption.text(selected ? label(selected) : title);
			button.toggleClass('active-button', !!selected);
			if (event.originalEvent) $(this.form).trigger('submit');
		});
	});
});

function kboard_first_real_estate_dong2(){
	jQuery('input[name="region_name3"]').removeClass('active-search');
	jQuery('input[name="region_name3"]:checked').addClass('active-search');
}

function kboard_first_real_estate_check_subject_etc(obj){
	if(jQuery(obj).prop('checked')){
		alert('기타과목의 신청은 전화로 문의주세요');
	}
}
// Rows are replaced by the map search after each filter change.
jQuery(function ($) {
    const group = '.kboard-list-item .directory-values';
    const trigger = group + ' button.item-value-count';
    function close() {
        $(trigger + '[aria-expanded="true"]').attr('aria-expanded', 'false');
    }
    $(document).on('pointerenter pointerleave', group, function (event) {
        if (event.originalEvent.pointerType !== 'mouse') return;
        $(this).find('button.item-value-count').attr('aria-expanded', String(event.type === 'pointerenter'));
    }).on('click', function (event) {
        const button = $(event.target).closest(trigger);
        const open = button.attr('aria-expanded') === 'true';
        close();
        if (button.length) button.attr('aria-expanded', String(!open || event.originalEvent?.pointerType === 'mouse'));
    }).on('keydown', function (event) {
        if (event.key === 'Escape') close();
    }).on('focusout', trigger, close);
});
