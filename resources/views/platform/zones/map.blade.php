<div class="mb-3">
    <label class="form-label">Геометрия зоны (GeoJSON Polygon)</label>
    <div id="map" style="width: 100%; height: 500px; margin-bottom: 15px;"></div>
    <textarea
            id="geojson-input"
            name="geojson"
            class="form-control"
            rows="5"
            placeholder='{"type":"Polygon","coordinates":[[[lng,lat],[lng,lat],...]]}'
            style="font-family: monospace; font-size: 12px;"
    >@if(isset($geojson) && $geojson)
            {{ json_encode($geojson, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
        @endif</textarea>
    <small class="form-text text-muted">
        Нарисуйте полигон на карте или вставьте GeoJSON вручную.
        Формат: {"type":"Polygon","coordinates":[[[lng,lat],[lng,lat],...]]}
    </small>
</div>

<script src="https://api-maps.yandex.ru/2.1/?apikey={{ config('services.yandex_maps.api_key', env('YANDEX_MAPS_API_KEY')) }}&lang=ru_RU"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('geojson-input');
        let map, polygon;

        const POLY_STYLE = {
            fillColor: '#6699ff',
            fillOpacity: 0.3,
            strokeColor: '#0066ff',
            strokeWidth: 2
        };

        const toLngLat = coords => coords.map(([lng, lat]) => [lat, lng]);
        const toGeoJSON = coords => ({
            type: 'Polygon',
            coordinates: [coords.map(([lat, lng]) => [lng, lat])]
        });

        const syncTextarea = () => {
            if (!polygon) return;
            const coords = polygon.geometry.getCoordinates()[0];
            input.value = JSON.stringify(toGeoJSON(coords), null, 2);
        };

        const createPolygon = coords => {
            if (polygon) map.geoObjects.remove(polygon);

            polygon = new ymaps.Polygon([coords], POLY_STYLE);
            map.geoObjects.add(polygon);

            polygon.editor.startEditing();
            polygon.editor.events.add('geometrychange', syncTextarea);

            map.setBounds(polygon.geometry.getBounds());
            syncTextarea();
        };

        const parseGeoJSON = value => {
            const json = JSON.parse(value);
            if (json.type !== 'Polygon' || !json.coordinates?.[0]) {
                throw new Error('Невалидный Polygon');
            }
            return toLngLat(json.coordinates[0]);
        };

        ymaps.ready(() => {
            map = new ymaps.Map('map', {
                center: [55.751574, 37.573856],
                zoom: 6,
                controls: ['zoomControl', 'fullscreenControl']
            });

            if (input.value.trim()) {
                try {
                    createPolygon(parseGeoJSON(input.value));
                    return;
                } catch (e) {
                    console.error(e);
                }
            }

            polygon = new ymaps.Polygon([[]], POLY_STYLE);
            map.geoObjects.add(polygon);
            polygon.editor.startDrawing();

            polygon.editor.events.add('drawingstop', () => {
                polygon.editor.stopDrawing();
                polygon.editor.startEditing();
                polygon.editor.events.add('geometrychange', syncTextarea);
                syncTextarea();
            });
        });

        input.addEventListener('input', () => {
            try {
                createPolygon(parseGeoJSON(input.value));
            } catch (_) { }
        });

        document.querySelector('form')?.addEventListener('submit', () => {
            polygon?.editor.stopEditing();
            syncTextarea();
        });
    });
</script>


