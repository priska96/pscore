/**
 * @author https://www.cosmosfarm.com/
 */

var markers = [];
var markerClusterer;
var overlay_list = [];
var click_check = true;

function kboard_first_real_estate_init_map(){
	var kboard_mod = first_real_estate.kboard_mod;
	var lat;
	var lng;
	var keyword = jQuery('input[name="keyword"]', '#kboard-first-real-estate-list').val();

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
//            position: google.maps.ControlPosition.LEFT_BOTTOM
		},
		fullscreenControl : true,
		fullscreenControlOptions: {
            position: google.maps.ControlPosition.RIGHT_BOTTOM
		},
//		scrollwheel : true,
//		gestureHandling : 'greedy'
		gestureHandling : 'cooperative'
	};

	var marker;

	map_div = jQuery('#kboard-first-real-estate-canvas')[0];
	jQuery('#kboard-first-real-estate-wrap').addClass('active');

	map = new google.maps.Map(map_div, map_option);

	kboard_first_real_estate_overlay_view_protypey();

	google.maps.event.addListenerOnce(map, 'idle', function(){
		if(kboard_mod == 'document'){
			kboard_first_real_estate_get_marker_list(map, map_center, '1', []);
		}
		else{
			kboard_first_real_estate_get_current_location(map, map_center, keyword, function(location){
				map.setCenter(location.latLng);
				kboard_first_real_estate_get_marker_list(map, map_center, '1', []);
			});

			kboard_first_real_estate_google_maps_autocomplete(map, first_real_estate.pageid, '');
		}

		google.maps.event.addListener(map, 'zoom_changed', function(){
			if(click_check){
				jQuery('form', '.kboard-first-real-estate-search').submit();
			}
			click_check = true;
//			if(map.getZoom() > 8 && map.getZoom() <= 19){
//				if(kboard_mod == 'list'){
//					jQuery('form', '.kboard-first-real-estate-search').submit();
//				}
//				else{
//					kboard_first_real_estate_get_marker_list(map, map_center, '1', []);
//				}
//			}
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
		jQuery('form', '.kboard-first-real-estate-search').submit();
//		if(map.getZoom() > 8 && map.getZoom() < 19){
//			if(kboard_mod == 'list'){
//				jQuery('form', '.kboard-first-real-estate-search').submit();
//			}
//			else{
//				kboard_first_real_estate_get_marker_list(map, map_center, '1', []);
//			}
//		}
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

				var total_all = results.total_all;
				var total = results.total;
				var pageid = results.pageid;
				var page = results.page ? results.page : pageid;

				if(kboard_current.board_id == '1'){
					jQuery('#kboard-first-real-estate-wrap .kboard-total-count').text(first_real_estate_list_lang.number_of_teachers_matching + total_all + first_real_estate_list_lang.people);
				}
				else if(kboard_current.board_id == '6'){
					jQuery('#kboard-first-real-estate-wrap .kboard-total-count').text(first_real_estate_list_lang.number_of_students_matching + total_all + first_real_estate_list_lang.people);
				}

				jQuery('#kboard-first-real-estate-wrap .kboard-page').text(first_real_estate_list_lang.page  + pageid + '/' + page );
				jQuery('#kboard-first-real-estate-wrap .kboard-pagination-pages').html(results.paging);
				jQuery('#kboard-first-real-estate-wrap .kboard-list').html(results.template);

				jQuery('li', '.kboard-pagination-pages').on('click', function(){
					if(pageid != jQuery(this).find('a').data('pageid')){
						first_real_estate.pageid = jQuery(this).find('a').data('pageid');
						jQuery('form', '.kboard-first-real-estate-search').submit();
					}
				});

				var list = [];

//				jQuery('#kboard-first-real-estate-wrap .kboard-list').html('');
				if(typeof content_list !== 'undefined'){
					for(var key in content_list){
						if(!content_list.hasOwnProperty(key)) continue;

						var lat = parseFloat(content_list[key].lat);
						var lng = parseFloat(content_list[key].lng);
						list.push(content_list[key]);
					}
				}

				kboard_first_real_estate_add_marker(map, map_center, list, bounds);
//				kboard_first_real_estate_list_item_hover();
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

//			var marker = new google.maps.Marker({
//				map: map,
//				position: {lat:parseFloat(lat), lng:parseFloat(lng)},
//				icon: icon,
//			});
//
//			markers.push(marker);
		}
		else if(event.type == 'mouseleave'){
			markers[markers.length-1].setMap(null);
		}
	});
}

function kboard_first_real_estate_get_current_location(map, map_center, keyword, callback){
	var location;
	var default_zoom = first_real_estate.default_zoom;

	if(keyword){
		var service = new google.maps.places.PlacesService(map);
		service.textSearch({query: keyword}, function(results, status){
			if(status == google.maps.places.PlacesServiceStatus.OK){
				var location = {lat:results[0].geometry.location.lat(), lng:results[0].geometry.location.lng()}
				location = {latLng: location, zoom: default_zoom};
				callback(location);
			}
			else{
				location = {latLng: map_center, zoom: default_zoom};
				callback(location);
			}
		});
	}
	else{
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
}

var positions = [];
function kboard_first_real_estate_add_marker(map, map_center, results, bounds){
//	if(markers.length){
//		for(var index in markers){
//			if(!markers.hasOwnProperty(index)) continue;
//			markers[index].setMap(null);
//			markerClusterer.removeMarker(markers[index]);
//		}
//		markers.length = 0;
//	}

	if(results.length){
		for(var key in results){
			var options = {
				styles:[{
					url: first_real_estate.skin_path + '/images/marker.png',
					width: 48,
					height:48,
					textSize:15,
					textColor: results[key]['color'],
					anchor: ''
				}],
//				gridSize: 10000
			}

			markerClusterer = new MarkerClusterer(map, [], options);

			var item = results[key];
			var start = 0;
			var end = parseInt(first_real_estate.rpp);
			var pageid = parseInt(first_real_estate.pageid);

			if(pageid > 1){
				start = (pageid-1)*end;
				end = pageid*end;
			}

			for(var index in item){
				if(index == 'color'){
					continue;
				}

				var sigungu = '';
				var status = item[index]['status'];
				var lat = parseFloat(item[index].lat);
				var lng = parseFloat(item[index].lng);
				var template = item[index].template;

				if(index >= start && index < end){
					console.log('add:'+index);
					first_real_estate.pageid = 1;
//					jQuery('#kboard-first-real-estate-wrap .kboard-list').append(template);
				}

				if(jQuery.inArray(item[index]['uid'], positions) < 0){
					if(item[index]['option'] && item[index]['option']['region_name2']){
						sigungu = item[index]['option']['region_name2'];
					}
					var position = {lat:lat, lng:lng};

					sigungu = sigungu.split(' ');
					sigungu = sigungu[sigungu.length-1];

					if(first_real_estate.kboard_mod == 'document' && item[index].lat == map_center.lat && item[index].lng == map_center.lng){
						var marker = new google.maps.Marker({
							map: map,
							position: position,
							title: item[index].title,
							url: item[index].urls,
//							template: '<div class="kboard-first-real-estate-info-windows">'+item[index].template+'</div>',
							icon: first_real_estate.skin_path + '/images/hover-marker.png',
							label: {text: '1', color: "white"},
							sigungu: sigungu,
							status: status,
							uid: item[index].uid
						});
					}
					else{
						if(status == 'success'){
							var marker = new google.maps.Marker({
								map: map,
								position: position,
								title: item[index].option.user_login,
								url: item[index].urls,
//								template: '<div class="kboard-first-real-estate-info-windows">'+item[index].template+'</div>',
								icon: first_real_estate.skin_path + '/images/hover-marker.png',
								label: {text: '1', color: "white"},
								sigungu: sigungu,
								status: status,
								uid: item[index].uid
							});
						}
						else{
							var marker = new google.maps.Marker({
								map: map,
								position: position,
								title: item[index].option.user_login,
								url: item[index].urls,
//								template: '<div class="kboard-first-real-estate-info-windows">'+item[index].template+'</div>',
								icon: first_real_estate.skin_path + '/images/marker.png',
								label: {text: '1', color: "white"},
								sigungu: sigungu,
								status: status,
								uid: item[index].uid
							});
						}

//						if(item[index].uid){
//							var latlng = new google.maps.LatLng(parseFloat(item[index].lat), parseFloat(item[index].lng));
//							var overlay = new CustomMarker(latlng, map, {uid:item[index].uid, sigungu:sigungu, status:status});
//						}
					}

					markers.push(marker);
					positions.push(item[index]['uid']);
					markerClusterer.addMarker(marker);
					if(item[index].uid){
						overlay_list.push(item[index].uid);
					}

					markerClusterer.setCalculator(function(markers, numStyles){
						var index = 0, count = markers.length, total = count;

						for(var i in markers){
							var markers_index = jQuery.inArray(markers[i].uid, overlay_list);
							if(markers_index >= 0){
								delete overlay_list[markers_index];
							}
						}

						while(total !== 0){
							total = parseInt(total / 5, 10);
							index++;
						}

						index = Math.min(index, numStyles);

						if(markers[0]['status'] == 'success'){
							return{
								text: '<div style="position: absolute; z-index: 2; width: 48px; background: #000000; border-radius: 50%;">' + count + '</div>' + '<div style="position: relative; z-index: 1; top: 8px; left: 40px; padding: 0px; min-width: 80px; height: 30px; line-height: 30px; border: 1px solid #b9b9b9; border-radius: 0 19px 19px 0; background: white; color: #333;">'+ markers[0]['sigungu'] + '</div>',
								index: index
							};
						}
						else{
							return{
								text: '<div style="position: absolute; z-index: 2; width: 48px; background: #5a7cdd; border-radius: 50%;">' + count + '</div>' + '<div style="position: relative; z-index: 1; top: 8px; left: 40px; padding: 0px; min-width: 80px; height: 30px; line-height: 30px; border: 1px solid #b9b9b9; border-radius: 0 19px 19px 0; background: white; color: #333;">'+ markers[0]['sigungu'] + '</div>',
								index: index
							};
						}
					});

					google.maps.event.addListener(marker, 'click', function(){
						click_check = false;

						map.setZoom(19);
						map.setCenter(this.position);

						jQuery('form', '.kboard-first-real-estate-search').submit();
					});

//					var infowindow = new google.maps.InfoWindow();
//					google.maps.event.addListener(marker, 'mouseover', function(){
//						infowindow.close();
//						infowindow.setContent(this.template);
//					    infowindow.open(map, this);
//					});

//					google.maps.event.addListener(marker, 'mouseout', function(){
//					    infowindow.close();
//					});
				}
			}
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
				map.setZoom(12);
			}
		}
		else if(place.name){
			var service = new google.maps.places.PlacesService(map);
			service.textSearch({query: place.name}, function(results, status){
				if(status == google.maps.places.PlacesServiceStatus.OK){
					var location = {lat:results[0].geometry.location.lat(), lng:results[0].geometry.location.lng()}
					map.setCenter(location);
					map.setZoom(12);
				}
			});
		}

//		jQuery('form', '.kboard-first-real-estate-search').submit();
	});
}

function CustomMarker(latlng, map, args){
	this.latlng = latlng;
	this.args = args;
	this.setMap(map);
}

function kboard_first_real_estate_overlay_view_protypey(){
	CustomMarker.prototype = new google.maps.OverlayView();

	CustomMarker.prototype.draw = function() {
		var self = this;
		var div = this.div;
		var uid = this.args.uid;
		var sigungu = this.args.sigungu;
		var status = this.args.status;

		var check = jQuery.inArray(uid, overlay_list);

		if (!div && check >= 0) {
			div = this.div = document.createElement('div');
			div.className = 'marker-wrap';

			div.style['position'] = 'absolute';
			div.style['cursor'] = 'pointer';
			div.style['top'] = 0;
			div.style['left'] = 0;

			if (typeof(self.args.marker_id) !== 'undefined') {
				div.dataset.marker_id = self.args.marker_id;
			}

			var circle = document.createElement('div');
			circle.className = 'marker';

			circle.innerHTML = '1';
			circle.style['position'] = 'absolute';
			circle.style['z-index'] = '2';
			circle.style['cursor'] = 'pointer';
			circle.style['top'] = 0;
			circle.style['left'] = 0;
			circle.style['width'] = '48px';
			circle.style['height'] = '48px';
			circle.style['line-height'] = '48px';
			circle.style['border-radius'] = '50%';
			if(status == 'success'){
				circle.style['background'] = 'black';
				circle.style['color'] = '#5a7cdd';
			}
			else{
				circle.style['background'] = '#5a7cdd';
				circle.style['color'] = 'white';
			}
			circle.style['font-size'] = '15px';
			circle.style['font-family'] = 'Arial, sans-serif';
			circle.style['font-weight'] = 'bold';
			circle.style['text-align'] = 'center';

			div.appendChild(circle);

			var text_div = document.createElement('div');
			text_div.innerHTML = sigungu;

			text_div.style['position'] = 'relative';
			text_div.style['z-index'] = '1';
			text_div.style['top'] = '8px';
			text_div.style['left'] = '40px';
			text_div.style['padding'] = '0px';
			text_div.style['min-width'] = '80px';
			text_div.style['height'] = '30px';
			text_div.style['line-height'] = '30px';
			text_div.style['border'] = '1px solid #b9b9b9';
			text_div.style['border-radius'] = '0 19px 19px 0';
			text_div.style['background'] = 'white';
			text_div.style['color'] = '#333';
			text_div.style['font-size'] = '15px';
			text_div.style['font-family'] = 'Arial, sans-serif';
			text_div.style['font-weight'] = 'bold';
			text_div.style['text-align'] = 'center';
			text_div.style['cursor'] = 'pointer';

			div.appendChild(text_div);

//			google.maps.event.addDomListener(div, "click", function(event) {
//				google.maps.event.trigger(self, "click");
//			});

			var panes = this.getPanes();
			panes.overlayImage.appendChild(div);

			var point = this.getProjection().fromLatLngToDivPixel(this.latlng);
			if (point && check >= 0) {
				div.style.left = (point.x - 10) + 'px';
				div.style.top = (point.y - 35) + 'px';
			}
		}
	};

	CustomMarker.prototype.remove = function() {
		if (this.div) {
			this.div.parentNode.removeChild(this.div);
			this.div = null;
		}
	};

	CustomMarker.prototype.getPosition = function() {
		return this.latlng;
	};
}
