/**
 * @author https://www.cosmosfarm.com/
 */

var markers = [];
var markerClusterer;

function kboard_first_real_estate_init_map(){
	var kboard_mod = first_real_estate.kboard_mod;
	var lat;
	var lng;
	
	if(kboard_mod == 'list'){
		var default_location = first_real_estate.default_location.split(',');
		lat = parseFloat(jQuery.trim(default_location[0]));
		lng = parseFloat(jQuery.trim(default_location[1]));
	}
	else if(kboard_mod == 'document'){
		lat = first_real_estate.map_location_lat;
		lng = first_real_estate.map_location_lng;
	}
	
	var map_center = {lat: parseFloat(lat), lng: parseFloat(lng)};
	var map_div;
	var map_option = {
		center: map_center,
		zoom : parseInt(first_real_estate.default_zoom),
		maxZoom: 19,
		mapTypeControl : true,
		mapTypeControlOptions: {
            position: google.maps.ControlPosition.LEFT_BOTTOM
		},
		fullscreenControl : true,
		fullscreenControlOptions: {
            position: google.maps.ControlPosition.RIGHT_BOTTOM
		},
		scrollwheel : true,
		gestureHandling : 'greedy'
	};
	
	var marker;
	
	map_div = jQuery('#kboard-first-real-estate-canvas')[0];
	jQuery('#kboard-first-real-estate-wrap').addClass('active');
	
	map = new google.maps.Map(map_div, map_option);
	
	google.maps.event.addListenerOnce(map, 'idle', function(){
		if(kboard_mod == 'document'){
			kboard_first_real_estate_get_marker_list(map, map_center, '1', []);
		}
		else{
			kboard_first_real_estate_get_current_location(map_center, function(location){
				map.setCenter(location.latLng);
				kboard_first_real_estate_get_marker_list(map, map_center, '1', []);
			});
			
			kboard_first_real_estate_google_maps_autocomplete(map, first_real_estate.pageid, '');
		}
		
		google.maps.event.addListener(map, 'zoom_changed', function(){
			if(map.getZoom() > 8 && map.getZoom() < 19){
				if(kboard_mod == 'list'){
					jQuery('form', '.kboard-first-real-estate-search').submit();
				}
				else{
					kboard_first_real_estate_get_marker_list(map, map_center, '1', []);
				}
			}
		});
    });
	
	jQuery('form', '.kboard-first-real-estate-search').submit(function(e){
		var search_option = {};
		
		jQuery('.active-search', '.kboard-first-real-estate-search').each(function(i, o){
			var name = jQuery(this).attr('name');
			var value = jQuery(this).val();
			var compare = jQuery(this).data('compare');
			var type = jQuery(this).data('type');
			
			var new_name = jQuery(this).data('name');
			
			if(typeof search_option[name] === 'undefined'){
				search_option[name] = [];
			}
			
			search_option[name].push({name:new_name, value:value, compare:compare, type:type});
		});

		kboard_first_real_estate_get_marker_list(map, map_center, first_real_estate.pageid, search_option);
		return false;
	});
	
	google.maps.event.addListener(map, 'dragend', function(){
		if(map.getZoom() > 8 && map.getZoom() < 19){
			if(kboard_mod == 'list'){
				jQuery('form', '.kboard-first-real-estate-search').submit();
			}
			else{
				kboard_first_real_estate_get_marker_list(map, map_center, '1', []);
			}
		}
	});
}

function kboard_first_real_estate_get_marker_list(map, map_center, pageid, search_option){
	var lat = map.getCenter().lat();
	var lng = map.getCenter().lng();
	var bounds = map.getBounds();
    var south_east = bounds.getSouthWest();
    var south_east_lat = south_east.lat();
    var south_east_lng = south_east.lng();
	var rpp = first_real_estate.rpp;
	
	if(lat && lng && pageid){
		jQuery.post(first_real_estate.request_uri, {action:'kboard_first_real_estate_get_gps_list', board_id:kboard_current.board_id, search_option:search_option, lat:lat, lng:lng, south_east_lat:south_east_lat, south_east_lng:south_east_lng, rpp:first_real_estate.rpp, pageid:pageid, security:first_real_estate.security}, function(results){
			if(results){
				var content_list = results.list;
				var total = results.total;

				jQuery('#kboard-first-real-estate-wrap .kboard-total-count').text('조건에 맞는 방 ' + total + '개');
				jQuery('#kboard-first-real-estate-wrap .kboard-pagination-pages').html(results.paging);
				
				jQuery('li', '.kboard-pagination-pages').on('click', function(){
					if(pageid != jQuery(this).find('a').data('pageid')){
						first_real_estate.pageid = jQuery(this).find('a').data('pageid');
						jQuery('form', '.kboard-first-real-estate-search').submit();
					}
				});
				
				var list = [];
				
				jQuery('#kboard-first-real-estate-wrap .kboard-list').html('');
				if(typeof content_list !== 'undefined'){
					for(var key in content_list){
						if(!content_list.hasOwnProperty(key)) continue;
						
						var lat = parseFloat(content_list[key].lat);
						var lng = parseFloat(content_list[key].lng);

						list.push(content_list[key]);
					}
				}
				
				kboard_first_real_estate_add_marker(map, map_center, list);
				kboard_first_real_estate_list_item_hover();
			}
		});
	}
}

function kboard_first_real_estate_list_item_hover(){
	jQuery('.kboard-list-item', '#kboard-first-real-estate-list').hover(function(event){
		if(event.type == 'mouseenter'){
			var lat = jQuery(this).data('lat');
			var lng = jQuery(this).data('lng');
			
			var icon = {
				url: first_real_estate.skin_path + '/images/hover-marker.png',
			};
			
			var marker = new google.maps.Marker({
				map: map,
				position: {lat:parseFloat(lat), lng:parseFloat(lng)},
				icon: icon,
			});
			
			markers.push(marker);
		}
		else if(event.type == 'mouseleave'){
			markers[markers.length-1].setMap(null);
		}
	});
}

function kboard_first_real_estate_get_current_location(map_center, callback){
	var location;
	var default_zoom = first_real_estate.default_zoom;
	
	if(navigator.geolocation.getCurrentPosition === 'function'){
		navigator.geolocation.getCurrentPosition(function(position){
			location = {latLng: {lat: position.coords.latitude, lng: position.coords.longitude}, zoom: default_zoom};
			callback(location);
		}, function(error){
			if(error.code){
				location = {latLng: map_center, zoom: default_zoom};
				callback(location);
			}
		});
	}
	else{
		location = {latLng: map_center, zoom: default_zoom};
		callback(location);
	}
}

function kboard_first_real_estate_add_marker(map, map_center, results){
	if(markers.length){
		for(var index in markers){
			if(!markers.hasOwnProperty(index)) continue;

			markerClusterer.removeMarker(markers[index]);
			markers[index].setMap(null);
		}
		markers.length = 0;
	}
	
	if(results.length){
		var options = {
			styles:[{
				url: first_real_estate.skin_path + '/images/marker.png',
				width: 64,
				height:64,
				textSize:15,
				textColor: 'white'
			}]
		}
		markerClusterer = new MarkerClusterer(map, [], options);
		
		var infowindow = new google.maps.InfoWindow();
		
		var start = 0;
		var end = parseInt(first_real_estate.rpp);
		var pageid = parseInt(first_real_estate.pageid);
		
		if(pageid > 1){
			start = (pageid-1)*end;
			end = pageid*end;
		}
		
		for(var key in results){
			if(!results.hasOwnProperty(key)) continue;
			
			var template = results[key].template;
			
			if(key >= start && key < end){
				first_real_estate.pageid = 1;
				jQuery('#kboard-first-real-estate-wrap .kboard-list').append(template);
			}
			
			var position = {lat:parseFloat(results[key].lat), lng:parseFloat(results[key].lng)};
			
			if(first_real_estate.kboard_mod == 'document' && results[key].lat == map_center.lat && results[key].lng == map_center.lng){
				var marker = new google.maps.Marker({
					map: map,
					position: position,
					title: results[key].title,
					url: results[key].urls,
					template: '<div class="kboard-first-real-estate-info-windows">'+results[key].template+'</div>',
					icon: first_real_estate.skin_path + '/images/hover-marker.png',
					label: {text: '1', color: "white"}
				});
			}
			else{
				var marker = new google.maps.Marker({
					map: map,
					position: position,
					title: results[key].title,
					url: results[key].urls,
					template: '<div class="kboard-first-real-estate-info-windows">'+results[key].template+'</div>',
					icon: first_real_estate.skin_path + '/images/marker.png',
					label: {text: '1', color: "white"}
				});
			}
			
			markers.push(marker);
			markerClusterer.addMarker(marker);
			
			google.maps.event.addListener(marker, 'click', function() {
				window.open(this.url, '_blank');
			});
			
			google.maps.event.addListener(marker, 'mouseover', function(){
				infowindow.close();
				infowindow.setContent(this.template);
			    infowindow.open(map, this);
			});
			
			/*
			google.maps.event.addListener(marker, 'mouseout', function(){
			    infowindow.close();
			});
			*/
		}
	}
}

function kboard_first_real_estate_google_maps_autocomplete(map, pageid, from){
	var keyword = jQuery('input[name="keyword"]', '#kboard-first-real-estate-list')[0];
	var autocomplete = new google.maps.places.Autocomplete(keyword);
	
	autocomplete.bindTo('bounds', map);
	
	autocomplete.addListener('place_changed', function(){
		var place = autocomplete.getPlace();
		
		if(typeof place.geometry !== 'undefined'){
			if(place.geometry.viewport){
				map.fitBounds(place.geometry.viewport);
			}
			else{
				map.setCenter(place.geometry.location);
				map.setZoom(13);
			}
		}
		else if(place.name){
			var service = new google.maps.places.PlacesService(map);
			service.textSearch({query: place.name}, function(results, status){
				if(status == google.maps.places.PlacesServiceStatus.OK){
					var location = {lat:results[0].geometry.location.lat(), lng:results[0].geometry.location.lng()}
					map.setCenter(location);
					map.setZoom(13);
				}
			});
		}
		
		jQuery('form', '.kboard-first-real-estate-search').submit();
	});
}