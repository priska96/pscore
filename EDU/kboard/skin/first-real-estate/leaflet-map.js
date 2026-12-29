(function ($) {
	'use strict';

	var map;
	var markerCluster;
	var lastKeyword = '';
	var localArea = null;
	var fitArea = false;
	var lookup;

	// Match the same city, district and neighborhood names as the Area dropdown.
	function findArea(query) {
		var places = first_real_estate.places;
		var tree = $('.kboard-first-real-estate-search select#region_name1').data('areas') || {};
		function normalize(text) {
			return text.toLowerCase().replace(/서울특별시/g, '서울').replace(/광역시/g, '').replace(/[\s,-]+/g, '');
		}
		var key = normalize(query);
		if (!key) return null;
		var result;
		function visit(branch, depth, prefixes) {
			if (depth > 3) return;
			Object.keys(branch).some(function (name) {
				var en = places[name] || name;
				var names = [name, en, en.replace(/-(gu|si|dong|do|gun|eup)$/i, '')];
				if (depth === 2) names.push(name.replace(/[구시군]$/, ''));
				var paths = [];
				prefixes.forEach(function (prefix) {
					names.forEach(function (alias) {
						var suffix = normalize(alias);
						var path = {text: prefix.text + suffix, reverse: suffix + prefix.reverse, fields: Object.assign({}, prefix.fields)};
						path.fields['region_name' + depth] = name;
						if (key === path.text || key === path.reverse) result = path.fields;
						paths.push(path);
					});
				});
				if (!result) visit(branch[name], depth + 1, [{text:'', reverse:'', fields:{}}].concat(paths));
				return !!result;
			});
		}
		visit(tree, 1, [{text:'', reverse:'', fields:{}}]);
		return result;
	}
	var pendingSearch;

	function number(value, fallback) {
		value = parseFloat(value);
		return Number.isFinite(value) ? value : fallback;
	}

	function createMap(center) {
		map = L.map('kboard-first-real-estate-canvas', {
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
		$('[data-name]:enabled', '.kboard-first-real-estate-search').each(function () {
			var field = $(this);
			var name = field.attr('name');
			if (field.is(':checkbox,:radio') && !field.is(':checked')) return;
			if (!$.trim(field.val()) || (field.is(':checkbox') && field.val() === '무관')) return;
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
			lang: first_real_estate.lang,
			security: first_real_estate.geocode_security
		});
	}

	function updateResultList(results) {
		var pageid = results.pageid;
		var page = results.page || pageid;

		if (String(first_real_estate.board_id) === '1') {
			$('#kboard-first-real-estate-wrap .kboard-total-count').text(first_real_estate_list_lang.number_of_teachers_matching + results.total + first_real_estate_list_lang.people);
		} else if (String(first_real_estate.board_id) === '6') {
			$('#kboard-first-real-estate-wrap .kboard-total-count').text(first_real_estate_list_lang.number_of_students_matching + results.total + first_real_estate_list_lang.people);
		}

		$('#kboard-first-real-estate-wrap .kboard-page').text(first_real_estate_list_lang.page + pageid + '/' + page);
		$('#kboard-first-real-estate-wrap .kboard-pagination-pages').html(results.paging);
		$('#kboard-first-real-estate-wrap .kboard-list').html(results.template);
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
		if (!map) {
			return;
		}
		if (pendingSearch) pendingSearch.abort();
		var center = map.getCenter();
		var southWest = map.getBounds().getSouthWest();

		var filters = Object.assign({}, searchOptions);
		Object.keys(localArea || {}).forEach(function (name) {
			var value = localArea[name];
			if (filters[name] && filters[name][0].value !== value) value = '__no_match__';
			filters[name] = [{value:value}];
		});
		pendingSearch = $.ajax({
			url: first_real_estate.request_uri,
			method: 'POST',
			dataType: 'json',
			data: {
			action: first_real_estate.gps_action || 'kboard_first_real_estate_get_gps_list',
			lang: first_real_estate.lang,
			board_id: first_real_estate.board_id,
			search_option: filters,
			all_locations: lastKeyword ? 0 : 1,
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
			if (fitArea) {
				fitArea = false;
				var bounds = markerCluster.getBounds();
				if (bounds.isValid()) map.fitBounds(bounds, {padding:[30,30], maxZoom:13, animate:false});
			}
		}).fail(function (xhr, status, error) {
			if (status !== 'abort') console.error('Could not load map markers:', status, error);
		}).always(function () {
			pendingSearch = null;
		});
	}

	window.kboard_first_real_estate_init_map = function () {
		if (!window.L || !document.getElementById('kboard-first-real-estate-canvas')) {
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
		$('#kboard-first-real-estate-wrap').addClass('active');

		if (first_real_estate.kboard_mod === 'list') {
			var searchForm = $('form', '.kboard-first-real-estate-search');
			searchForm.on('submit', function (event) {
				event.preventDefault();
				var keyword = $.trim($('input[name="keyword"]', this).val());
				first_real_estate.pageid = 1;
				var options = collectSearchOptions();
				if (lookup) lookup.abort();
				localArea = findArea(keyword);
				fitArea = !!localArea || (!keyword && (!!lastKeyword || !!options.region_name1));
				if (!keyword || localArea) {
					lastKeyword = '';
					loadMarkers(options);
					return;
				}
				if (keyword && keyword !== lastKeyword) {
					lookup = geocodeAddress(keyword).done(function (response) {
						if (response.result === 'success' && response.data[0]) {
							lastKeyword = keyword;
							map.setView([response.data[0].lat, response.data[0].lng], 13);
							loadMarkers(options);
						} else {
							window.alert(first_real_estate.address_not_found);
						}
					}).fail(function (xhr,status) {
						if (status === 'abort') return;
						var en = first_real_estate.lang === 'en';
						var message = en ? 'Address search is temporarily unavailable. Try again or select an area.' : '주소 검색을 일시적으로 사용할 수 없습니다. 다시 시도하거나 지역을 선택해 주세요.';
						if (xhr.status === 404) message = first_real_estate.address_not_found;
						if (xhr.status === 429) message = en ? 'Please wait a moment before searching again.' : '잠시 후 다시 검색해 주세요.';
						window.alert(message);
					});
				} else {
					loadMarkers(options);
				}
			});
			map.on('moveend', function () { if (lastKeyword) loadMarkers(collectSearchOptions()); });
			if ($.trim($('input[name="keyword"]', searchForm).val())) {
				searchForm.trigger('submit');
				return;
			}
		}

		const profile = new URLSearchParams(window.location.search).get('edu_profile');
		if (profile && /^[1-9][0-9]*$/.test(profile)) {
			fitArea = true;
			loadMarkers({edu_profile: [{value: profile}]});
		} else {
			loadMarkers({});
		}
	};

	$(window.kboard_first_real_estate_init_map);
})(jQuery);
