/**
 * @author http://www.cosmosfarm.com/
 */

jQuery(document).ready(function(){
	jQuery('#kboard-first-real-estate-admin-latest .kboard-list').each(function(){
		var list = jQuery(this);
		list.owlCarousel({
			loop: true,
			margin: 10,
			nav: true,
			navText: [
				'<span aria-label="' + 'Previous' + '"><i class="fas fa-angle-left"></i></span>',
				'<span aria-label="' + 'Next' + '"><i class="fas fa-angle-right"></i></span>'
			],
			/*
			navText: [
				'<span aria-label="' + 'Previous' + '">&#x2039;</span>',
				'<span aria-label="' + 'Next' + '">&#x203a;</span>'
			]
			*/
			items: 4,
			itemClass: 'kboard-list-item',
			responsiveBaseElement: list,
			responsive: {
				600: {
					items: 3
				},
				400: {
					items: 2
				},
				0: {
					items: 1
				}
			}
		});
		
		list.on('mousewheel', '.owl-stage', function(e){
			var deltaY;
			if(typeof e.deltaY !== 'undefined'){
				deltaY = e.deltaY;
			}
			else{
				deltaY = e.originalEvent.wheelDelta;
			}
			
			if(deltaY>0){
				list.trigger('next.owl');
			}
			else{
				list.trigger('prev.owl');
			}
			e.preventDefault();
		});
	});
});