(function ($) {
	'use strict';

	var map;
	var markerCluster;
	var lastKeyword = '';
	var loading = false;

	function number(value, fallback) {
		value = parseFloat(value);
		return Number.isFinite(value) ? value : fallback;
	}

	function createMap(center) {
		map = L.map('kboard-first-real-estate-admin-canvas', {
			center: center,
			zoom: parseInt(first_real_estate.default_zoom, 10) || 12,
			maxZoom: 19,
			scrollWheelZoom: false
		});

		L.tileLayer(first_real_estate.tile_url, {
			maxZoom: 19,
			attribution: first_real_estate.tile_attribution
		}).addTo(map);

		markerCluster = L.markerClusterGroup({
			showCoverageOnHover: false,
			spiderfyOnMaxZoom: true,
			iconCreateFunction: function (cluster) {
				return L.divIcon({
					html: '<span>' + cluster.getChildCount() + '</span>',
					className: 'kboard-leaflet-cluster',
					iconSize: L.point(48, 48)
				});
			}
		}).addTo(map);

		return map;
	}

	function collectSearchOptions() {
		var options = {};
		$('.active-search', '.kboard-first-real-estate-admin-search').each(function () {
			var field = $(this);
			var name = field.attr('name');
			if (!options[name]) {
				options[name] = [];
			}
			options[name].push({
				name: field.data('name'),
				value: field.val(),
				compare: field.data('compare'),
				type: field.data('type')
			});
		});
		return options;
	}

	function geocodeAddress(address) {
		return $.get(first_real_estate.geocode_url, {
			action: first_real_estate.geocode_action || 'kboard_first_real_estate_geocode',
			board_id: first_real_estate.board_id,
			address: address,
			security: first_real_estate.geocode_security
		});
	}

	function updateResultList(results) {
		var pageid = results.pageid;
		var page = results.page || pageid;

		if (String(first_real_estate.board_id) === '1') {
			$('#kboard-first-real-estate-admin-wrap .kboard-total-count').text(first_real_estate_list_lang.number_of_teachers_matching + results.total_all + first_real_estate_list_lang.people);
		} else if (String(first_real_estate.board_id) === '6') {
			$('#kboard-first-real-estate-admin-wrap .kboard-total-count').text(first_real_estate_list_lang.number_of_students_matching + results.total_all + first_real_estate_list_lang.people);
		}

		$('#kboard-first-real-estate-admin-wrap .kboard-page').text(first_real_estate_list_lang.page + pageid + '/' + page);
		$('#kboard-first-real-estate-admin-wrap .kboard-pagination-pages').html(results.paging);
		$('#kboard-first-real-estate-admin-wrap .kboard-list').html(results.template);
		$('li', '.kboard-pagination-pages').on('click', function () {
			var target = $(this).find('a').data('pageid');
			if (pageid !== target) {
				first_real_estate.pageid = target;
				loadMarkers(collectSearchOptions());
			}
		});
	}

	function districtName(item) {
		var value = item.option && item.option.region_name2 ? item.option.region_name2 : '';
		var parts = String(value).trim().split(/\s+/);
		return parts.length ? parts[parts.length - 1] : '';
	}

	function addMarkers(groups) {
		markerCluster.clearLayers();
		if (!groups) {
			return;
		}

		Object.keys(groups).forEach(function (groupKey) {
			var group = groups[groupKey];
			Object.keys(group).forEach(function (key) {
				if (key === 'color' || !group[key] || !group[key].uid) {
					return;
				}
				var item = group[key];
				var lat = number(item.lat, NaN);
				var lng = number(item.lng, NaN);
				if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
					return;
				}

				var matched = item.status === 'success';
				var label = districtName(item);
				var icon = L.divIcon({
					className: 'kboard-leaflet-marker-wrap',
					html: '<span class="kboard-leaflet-marker ' + (matched ? 'is-matched' : '') + '">1</span>' + (label ? '<span class="kboard-leaflet-marker-label"></span>' : ''),
					iconSize: [label ? 128 : 48, 48],
					iconAnchor: [24, 24]
				});
				var marker = L.marker([lat, lng], { icon: icon, title: item.title || '' });
				if (label) {
					marker.on('add', function () {
						var element = marker.getElement();
						var labelElement = element ? element.querySelector('.kboard-leaflet-marker-label') : null;
						if (labelElement) {
							labelElement.textContent = label;
						}
					});
				}
				marker.on('click', function () {
					map.setView([lat, lng], 17);
					loadMarkers(collectSearchOptions());
				});
				markerCluster.addLayer(marker);
			});
		});
	}

	function loadMarkers(searchOptions) {
		if (loading || !map) {
			return;
		}
		loading = true;
		var center = map.getCenter();
		var southWest = map.getBounds().getSouthWest();

		$.ajax({
			url: first_real_estate.request_uri,
			method: 'POST',
			dataType: 'json',
			data: {
			action: first_real_estate.gps_action || 'kboard_first_real_estate_get_gps_list',
			board_id: first_real_estate.board_id,
			search_option: searchOptions || {},
			lat: center.lat,
			lng: center.lng,
			south_east_lat: southWest.lat,
			south_east_lng: southWest.lng,
			rpp: first_real_estate.rpp,
			pageid: first_real_estate.pageid || 1,
			security: first_real_estate.security
			}
		}).done(function (results) {
			if (first_real_estate.kboard_mod === 'list') {
				updateResultList(results);
			}
			addMarkers(results.list);
		}).fail(function (xhr, status, error) {
			console.error('Could not load map markers:', status, error, xhr.responseText);
		}).always(function () {
			loading = false;
		});
	}

	window.kboard_first_real_estate_init_map = function () {
		if (!window.L || !document.getElementById('kboard-first-real-estate-admin-canvas')) {
			return;
		}
		var center;
		if (first_real_estate.kboard_mod === 'document') {
			center = [number(first_real_estate.map_location_lat, 37.53039), number(first_real_estate.map_location_lng, 126.98207)];
		} else {
			var defaults = String(first_real_estate.default_location).split(',');
			center = [number(defaults[0], 37.53039), number(defaults[1], 126.98207)];
		}

		createMap(center);
		$('#kboard-first-real-estate-admin-wrap').addClass('active');

		if (first_real_estate.kboard_mod === 'list') {
			var searchForm = $('form', '.kboard-first-real-estate-admin-search');
			searchForm.on('submit', function (event) {
				event.preventDefault();
				var keyword = $.trim($('input[name="keyword"]', this).val());
				var options = collectSearchOptions();
				if (keyword && keyword !== lastKeyword) {
					geocodeAddress(keyword).done(function (response) {
						if (response.result === 'success' && response.data[0]) {
							lastKeyword = keyword;
							map.setView([response.data[0].lat, response.data[0].lng], 13);
							loadMarkers(options);
						} else {
							window.alert(first_real_estate.address_not_found);
						}
					}).fail(function () {
						window.alert(first_real_estate.address_not_found);
					});
				} else {
					loadMarkers(options);
				}
			});
			map.on('moveend', function () { loadMarkers(collectSearchOptions()); });
			if ($.trim($('input[name="keyword"]', searchForm).val())) {
				searchForm.trigger('submit');
				return;
			}
		}

		loadMarkers({});
	};

	$(window.kboard_first_real_estate_init_map);
})(jQuery);
