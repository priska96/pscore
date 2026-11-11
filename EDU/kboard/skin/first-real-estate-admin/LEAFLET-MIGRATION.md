# Leaflet and OpenStreetMap migration

The `first-real-estate` KBoard skin no longer requires Google Maps, Places, or Geocoding API keys.

## Components

- Leaflet 1.9.4 is stored locally in `vendor/leaflet/`.
- Leaflet.markercluster 1.5.3 is stored locally in `vendor/leaflet-markercluster/`.
- Interactive tiles use `https://tile.openstreetmap.org/{z}/{x}/{y}.png` with visible attribution.
- Explicit address searches use the public Nominatim endpoint through WordPress.
- Korean registration addresses continue to use Kakao Postcode from `t1.kakaocdn.net`.
- Matching continues to use the existing `map_location_lat` and `map_location_lng` KBoard options and the existing server-side distance query.

## Privacy and service protection

- There is no address autocomplete. Geocoding happens only after an explicit search or Postcode selection.
- Registration geocodes only district/neighbourhood information, not the exact street address.
- Identical geocoding results are cached for one month.
- Uncached Nominatim requests are limited to one per second for the whole site.
- Map tiles are loaded only for the visible browser viewport; no prefetch or offline download is implemented.

## Changing providers

The tile URL and Nominatim endpoint can be changed without editing the skin:

```php
add_filter('kboard_first_real_estate_tile_url', function () {
    return 'https://your-tile-provider.example/{z}/{x}/{y}.png';
});

add_filter('kboard_first_real_estate_nominatim_endpoint', function () {
    return 'https://your-nominatim.example/search';
});
```

When changing the tile provider, also update the attribution passed into `first_real_estate` and `first_real_estate_editor` in the templates.
