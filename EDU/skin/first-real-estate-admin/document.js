/**
 * @author https://www.cosmosfarm.com/
 */

jQuery(document).ready(function(){
	jQuery('.kboard-first-real-estate-image-gallery').lightSlider({
		gallery: true,
		item: 1,
		loop: true,
		thumbItem: 6,
		slideMargin: 0,
		adaptiveHeight: false,
		enableDrag: true,
		addClass: 'kboard-first-real-estate-lightslider',
		enableTouch: true
	});
	
	jQuery('.kboard-first-real-estate-image-gallery').lightGallery({
		download: false,
		getCaptionFromTitleOrAlt: false,
	});
});

jQuery(window.parent).scroll(function(){
	if(jQuery('#kboard-first-real-estate-document').width() <= 600){
		jQuery('.kboard-document-wrap').removeClass('contact-scroll-active');
	}
	else{
		jQuery('.kboard-document-wrap').addClass('contact-scroll-active');
	}
	
	if(jQuery('.kboard-document-wrap').hasClass('contact-scroll-active')){
		kboard_first_real_estate_admin_document_scroll();
	}
});

function kboard_first_real_estate_admin_document_scroll(){
	var top = parseInt(first_real_estate.contact_top);
	var scroll_top = jQuery(window.parent).scrollTop();
	var offset_top = jQuery('#kboard-first-real-estate-document').offset().top;
	var outer_height = jQuery('#kboard-first-real-estate-document').outerHeight(true);
	var box_height = jQuery('#kboard-first-real-estate-document .kboard-detail').outerHeight(true);
	
	if(scroll_top - (offset_top-top) > 0 && (((offset_top-top)+outer_height) > (scroll_top+box_height+top))){
		var position = jQuery(window.parent).scrollTop() - jQuery('#kboard-first-real-estate-document').offset().top;
		jQuery('.kboard-detail').css({'top':(position + top)+'px'});
	}
	
	if(jQuery(window.parent).scrollTop() <= offset_top){
		jQuery('.kboard-detail').css({'top':0});
	}	
}

function kboard_first_real_estate_admin_contact(){
	if(jQuery('#kboard-phone-wrapper').hasClass('active')){
		jQuery('#kboard-background').hide();
		jQuery('#kboard-phone-wrapper').removeClass('active');
	}
	else{
		jQuery('#kboard-background').show();
		jQuery('#kboard-phone-wrapper').addClass('active');
	}
}