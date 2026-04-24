<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TransJakarta - Peta Rute</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            overflow: hidden;
        }

        #container {
            display: flex;
            height: 100vh;
            position: relative;
        }

        /* Sidebar Kiri */
        #sidebar {
            width: 350px;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
            border-right: 2px solid #ddd;
            z-index: 1000;
        }

        #sidebar-header {
            padding: 15px;
            background: #2c3e50;
            color: white;
        }

        #sidebar-header h2 {
            margin-bottom: 5px;
            font-size: 1.2rem;
        }

        .stats {
            display: flex;
            gap: 15px;
            margin-top: 10px;
            font-size: 0.9rem;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            color: white;
            transition: 0.2s;
        }

        .btn-primary {
            background: #3498db;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-danger {
            background: #e74c3c;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        /* Search Section */
        .search-section {
            background: white;
            padding: 15px;
            border-bottom: 2px solid #ddd;
        }

        .search-group {
            margin-bottom: 10px;
            position: relative;
        }

        .search-label {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 3px;
            display: block;
        }

        .search-box {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.95rem;
        }

        .search-box:focus {
            outline: none;
            border-color: #3498db;
        }

        .autocomplete-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 2000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .autocomplete-item {
            padding: 10px 12px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .autocomplete-item:hover {
            background: #f8f9fa;
        }

        .autocomplete-item .stop-number {
            background: #2c3e50;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .autocomplete-item .stop-name {
            flex: 1;
        }

        .autocomplete-item .stop-route {
            font-size: 0.7rem;
            color: #666;
        }

        .selected-stops {
            display: flex;
            gap: 10px;
            margin: 10px 0;
            padding: 10px;
            background: #fff3e0;
            border-radius: 8px;
            border-left: 4px solid #e67e22;
        }

        .selected-stop-item {
            flex: 1;
            font-size: 0.85rem;
        }

        .selected-stop-item .label {
            color: #666;
            font-size: 0.7rem;
        }

        .selected-stop-item .value {
            font-weight: bold;
            color: #2c3e50;
        }

        .route-button-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-clear {
            flex: 1;
            padding: 12px;
            background: #95a5a6;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-clear:hover:not(:disabled) {
            background: #7f8c8d;
        }

        .btn-route {
            flex: 2;
            padding: 12px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-route:hover:not(:disabled) {
            background: #d35400;
        }

        .btn-route:disabled,
        .btn-clear:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Filter Koridor */
        .koridor-search {
            padding: 15px;
            background: white;
            border-bottom: 2px solid #ddd;
        }

        /* Daftar Koridor */
        #koridor-list {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
        }

        .route-item {
            padding: 12px;
            margin: 8px 0;
            background: white;
            border-radius: 6px;
            border-left: 5px solid;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: 0.2s;
        }

        .route-item:hover {
            transform: translateX(3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .route-item.active {
            background: #e3f2fd;
            border-width: 8px;
        }

        .route-item.hidden {
            display: none;
        }

        .route-item .route-name {
            font-weight: bold;
            margin-bottom: 4px;
        }

        .route-item .route-desc {
            font-size: 0.8rem;
            color: #666;
        }

        .route-item .stops-count {
            font-size: 0.7rem;
            color: #3498db;
            margin-top: 5px;
        }

        /* Main Content Tengah */
        #main-content {
            width: 400px;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
            border-right: 2px solid #ddd;
            overflow-y: auto;
        }

        .content-section {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            border-bottom: 2px solid #ddd;
        }

        .content-section:last-child {
            border-bottom: none;
        }

        .section-header {
            padding: 12px 15px;
            background: #e9ecef;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            flex-shrink: 0;
        }

        .section-content {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }

        /* Koridor Terpilih */
        #stop-list-container {
            background: white;
            border-radius: 8px;
            border: 1px solid #3498db;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        #stop-list-header {
            padding: 12px 15px;
            background: #3498db;
            color: white;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #stop-list-header button {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 4px;
        }

        #stop-list-header button:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        #stop-items {
            padding: 10px;
            overflow-y: auto;
            flex: 1;
        }

        .stop-item {
            padding: 8px 12px;
            margin: 4px 0;
            background: #f8f9fa;
            border-radius: 4px;
            border-left: 3px solid #3498db;
            font-size: 0.9rem;
            cursor: pointer;
            transition: 0.2s;
        }

        .stop-item:hover {
            background: #e9ecef;
            transform: translateX(3px);
        }

        .stop-item .stop-sequence {
            display: inline-block;
            width: 24px;
            height: 24px;
            background: #3498db;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 24px;
            font-size: 0.8rem;
            margin-right: 10px;
        }

        /* Route Info Panel */
        .route-info-panel {
            background: #e8f4fd;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            padding: 15px;
            height: 100%;
            overflow-y: auto;
        }

        .route-info-panel.empty {
            background: #f8f9fa;
            border-left-color: #95a5a6;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .route-info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 5px 0;
            padding: 8px;
            background: white;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .route-color-box {
            width: 16px;
            height: 16px;
            border-radius: 4px;
        }

        /* Stops List */
        .stops-list-container {
            background: white;
            border-radius: 8px;
            border: 1px solid #27ae60;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .stops-list-container.empty {
            border-color: #95a5a6;
        }

        .stops-list-header {
            padding: 12px 15px;
            background: #27ae60;
            color: white;
            font-weight: bold;
        }

        .stops-list-container.empty .stops-list-header {
            background: #95a5a6;
        }

        .stops-list-items {
            padding: 10px;
            overflow-y: auto;
            flex: 1;
        }

        .stops-list-item {
            padding: 10px 12px;
            margin: 6px 0;
            background: #f8f9fa;
            border-radius: 6px;
            border-left: 4px solid #27ae60;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .stops-list-item:hover {
            background: #e9ecef;
            transform: translateX(3px);
        }

        .stops-list-item .stop-number {
            width: 28px;
            height: 28px;
            background: #27ae60;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .stops-list-item .stop-name {
            flex: 1;
            font-weight: 500;
        }

        .stops-list-item .stop-route {
            font-size: 0.75rem;
            color: white;
            background: #3498db;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        /* Map Container */
        #map-container {
            flex: 1;
            height: 100vh;
            position: relative;
        }

        #map {
            width: 100%;
            height: 100%;
        }

        /* Map Footer */
        .map-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: #0a1a2f;
            color: white;
            font-size: 8px;
            padding: 2px 8px;
            text-align: right;
            z-index: 1000;
            opacity: 0.9;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
        }

        .map-footer a {
            color: #aaccff;
            text-decoration: none;
        }

        .empty-message {
            padding: 20px;
            text-align: center;
            color: #666;
            font-style: italic;
            background: #f8f9fa;
            border-radius: 4px;
        }

        .no-results {
            padding: 15px;
            text-align: center;
            color: #666;
            font-style: italic;
        }

        .leaflet-control-attribution {
            display: none !important;
        }
    </style>
</head>

<body>
    <div id="container">
        <!-- Sidebar Kiri -->
        <div id="sidebar">
            <div id="sidebar-header">
                <h2>🚍 TransJakarta</h2>
                <div class="stats">
                    <div>📊 <span id="total-routes">{{ count($routes) }}</span> Koridor</div>
                    <div>📍 <span id="total-stops">{{ $totalHalte }}</span> Halte</div>
                    <div>👁️ <span id="visible-stops">0</span> Tampil</div>
                </div>

                <div class="button-group">
                    <button class="btn btn-primary" onclick="showAllRoutes()">Tampilkan Semua</button>
                    <button class="btn btn-danger" onclick="hideAllRoutes()">Sembunyikan Semua</button>
                </div>
            </div>

            <!-- Search Section -->
            <div class="search-section">
                <div class="search-group">
                    <span class="search-label">📍 Lokasi Awal</span>
                    <input type="text" class="search-box" id="startSearch" placeholder="Cari halte awal..." autocomplete="off">
                    <div id="startResults" class="autocomplete-results"></div>
                </div>

                <div class="search-group">
                    <span class="search-label">🏁 Tujuan</span>
                    <input type="text" class="search-box" id="endSearch" placeholder="Cari halte tujuan..." autocomplete="off">
                    <div id="endResults" class="autocomplete-results"></div>
                </div>

                <div id="selectedStopsInfo" class="selected-stops" style="display: none;">
                    <div class="selected-stop-item">
                        <div class="label">Dari</div>
                        <div class="value" id="startStopInfo"></div>
                    </div>
                    <div class="selected-stop-item">
                        <div class="label">Ke</div>
                        <div class="value" id="endStopInfo"></div>
                    </div>
                </div>

                <div class="route-button-group">
                    <button class="btn-clear" id="clearBtn" onclick="clearRoute()" disabled>🧹 Reset</button>
                    <button class="btn-route" id="routeBtn" onclick="calculateRoute()" disabled>🚍 Cari Rute</button>
                </div>
            </div>

            <!-- Filter Koridor -->
            <div class="koridor-search">
                <span class="search-label">🔍 Filter Koridor & Halte</span>
                <input type="text" class="search-box" id="koridorSearch" placeholder="Cari nama koridor atau halte..." autocomplete="off">
            </div>

            <!-- Daftar Koridor -->
            <div id="koridor-list">
                @foreach($routes as $route)
                <div class="route-item"
                    style="border-left-color: {{ $route['color'] }}"
                    onclick="selectRoute('{{ $route['id'] }}')"
                    id="route-{{ $route['id'] }}"
                    data-short-name="Koridor {{ $route['short_name'] }}"
                    data-long-name="{{ $route['long_name'] }}"
                    data-stops="{{ json_encode(array_column($route['stops'], 'name')) }}">
                    <div class="route-name">Koridor {{ $route['short_name'] }} {{ str_contains($route['long_name'], '(A)') ? '→' : '←' }}</div>
                    <div class="route-desc">{{ $route['long_name'] }}</div>
                    <div class="stops-count">🚏 {{ count($route['stops']) }} halte</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Main Content Tengah -->
        <div id="main-content">
            <!-- Section 1: Koridor Terpilih -->
            <div class="content-section">
                <div class="section-header">📍 Koridor Terpilih</div>
                <div class="section-content">
                    <div id="stop-list-container">
                        <div id="stop-list-header">
                            <span id="selected-route-name">Pilih koridor</span>
                            <button onclick="hideStopList()">✕</button>
                        </div>
                        <div id="stop-items">
                            <div class="empty-message">👈 Klik koridor di sidebar</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Detail Rute -->
            <div class="content-section">
                <div class="section-header">🚍 Detail Rute</div>
                <div class="section-content">
                    <div id="routeInfoPanel" class="route-info-panel empty">
                        <div>Belum ada rute yang dipilih</div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Halte yang Dilewati -->
            <div class="content-section">
                <div class="section-header">🚏 Halte yang Dilewati</div>
                <div class="section-content">
                    <div id="routeStopsList" class="stops-list-container empty">
                        <div class="stops-list-header">Urutan Perjalanan</div>
                        <div id="routeStopsItems" class="stops-list-items">
                            <div class="empty-message">Cari rute untuk melihat daftar halte</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Container -->
        <div id="map-container">
            <div id="map"></div>
            <div class="map-footer">
                <span>Leaflet</span> | <span>© OpenStreetMap</span> | <span>TransJakarta</span> | <a href="#" onclick="alert('Terima kasih telah menggunakan layanan TransJakarta')">Tentang</a>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // ==================== DATA DARI CONTROLLER ====================
        const routes = @json($routes);

        // ==================== INISIALISASI PETA ====================
        const jakartaBounds = L.latLngBounds(
            L.latLng(-6.4, 106.6),
            L.latLng(-6.0, 107.0)
        );

        const map = L.map('map', {
            center: [-6.2088, 106.8456],
            zoom: 12,
            minZoom: 11,
            maxZoom: 18,
            maxBounds: jakartaBounds,
            maxBoundsViscosity: 1.0,
            attributionControl: false
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: ''
        }).addTo(map);

        // ==================== VARIABEL GLOBAL ====================
        const routeLayers = {};
        let activeRoutes = new Set();
        let selectedRouteId = null;

        let stopMarkers = {};
        let stopsVisible = false;

        let selectedStartStop = null;
        let selectedEndStop = null;

        let routeLayers_temp = {};
        let currentRouteMarkers = [];

        // Cache semua stops dengan informasi rute
        const allStopsWithRoutes = [];

        routes.forEach(route => {
            route.stops.forEach((stop, index) => {
                allStopsWithRoutes.push({
                    ...stop,
                    routeId: route.id,
                    routeName: `Koridor ${route.short_name}`,
                    routeColor: route.color,
                    stopNumber: index + 1,
                    searchText: `${stop.name} ${route.short_name} ${route.long_name}`.toLowerCase()
                });
            });
        });

        // ==================== FUNGSI UTILITAS ====================
        function haversineDistance(lat1, lon1, lat2, lon2) {
            const R = 6371e3;
            const φ1 = lat1 * Math.PI / 180;
            const φ2 = lat2 * Math.PI / 180;
            const Δφ = (lat2 - lat1) * Math.PI / 180;
            const Δλ = (lon2 - lon1) * Math.PI / 180;

            const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
                Math.cos(φ1) * Math.cos(φ2) *
                Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

            return R * c;
        }

        // ==================== GAMBAR SEMUA RUTE ====================
        function drawAllRoutes() {
            routes.forEach(route => {
                if (route.shape && route.shape.length > 0) {
                    const polyline = L.polyline(route.shape, {
                        color: route.color,
                        weight: 3,
                        opacity: 0.6
                    }).addTo(map);

                    polyline.bindTooltip(`<b>Koridor ${route.short_name}</b><br>${route.long_name}`, {
                        sticky: true
                    });

                    routeLayers[route.id] = polyline;
                    activeRoutes.add(route.id);

                    const el = document.getElementById(`route-${route.id}`);
                    if (el) el.classList.add('active');
                }
            });

            if (Object.keys(routeLayers).length > 0) {
                const group = L.featureGroup(Object.values(routeLayers));
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        // ==================== FUNGSI SELECT RUTE ====================
        function selectRoute(routeId) {
            const route = routes.find(r => r.id == routeId);
            if (!route) return;

            selectedRouteId = routeId;

            document.getElementById('selected-route-name').textContent =
                `Koridor ${route.short_name} - ${route.long_name}`;

            const stopItems = document.getElementById('stop-items');
            stopItems.innerHTML = route.stops.map((stop, index) => `
            <div class="stop-item" onclick="focusStop(${stop.lat}, ${stop.lng}, '${stop.name}')">
                <span class="stop-sequence">${index + 1}</span>
                ${stop.name}
            </div>
        `).join('');

            toggleRoute(routeId);
        }

        function hideStopList() {
            document.getElementById('stop-items').innerHTML = `
            <div class="empty-message">👈 Klik koridor di sidebar</div>
        `;
            document.getElementById('selected-route-name').textContent = 'Pilih koridor';
            selectedRouteId = null;

            document.querySelectorAll('.route-item').forEach(el => {
                el.classList.remove('active');
            });
        }

        function focusStop(lat, lng, name) {
            map.setView([lat, lng], 16);
            L.popup().setLatLng([lat, lng]).setContent(`<b>${name}</b>`).openOn(map);
        }

        // ==================== FUNGSI TOGGLE RUTE ====================
        function toggleRoute(routeId) {
            if (activeRoutes.has(routeId)) {
                if (routeLayers[routeId]) {
                    map.removeLayer(routeLayers[routeId]);
                    delete routeLayers[routeId];
                }
                activeRoutes.delete(routeId);
                document.getElementById(`route-${routeId}`).classList.remove('active');
            } else {
                const route = routes.find(r => r.id == routeId);
                if (route && route.shape && route.shape.length > 0) {
                    const polyline = L.polyline(route.shape, {
                        color: route.color,
                        weight: 3,
                        opacity: 0.6
                    }).addTo(map);

                    routeLayers[routeId] = polyline;
                    activeRoutes.add(routeId);
                    document.getElementById(`route-${routeId}`).classList.add('active');

                    map.fitBounds(polyline.getBounds().pad(0.1));
                }
            }
        }

        function showAllRoutes() {
            Object.keys(routeLayers).forEach(id => {
                map.removeLayer(routeLayers[id]);
                delete routeLayers[id];
            });
            activeRoutes.clear();

            document.querySelectorAll('.route-item').forEach(el => {
                el.classList.remove('active');
            });

            drawAllRoutes();
        }

        function hideAllRoutes() {
            Object.keys(routeLayers).forEach(id => {
                map.removeLayer(routeLayers[id]);
                delete routeLayers[id];
            });
            activeRoutes.clear();

            document.querySelectorAll('.route-item').forEach(el => {
                el.classList.remove('active');
            });

            map.setView([-6.2088, 106.8456], 12);
            hideStopList();
        }

        // ==================== FUNGSI SEARCH ====================
        function setupSearch() {
            const startInput = document.getElementById('startSearch');
            const endInput = document.getElementById('endSearch');
            const startResults = document.getElementById('startResults');
            const endResults = document.getElementById('endResults');

            function filterStops(query) {
                if (!query || query.length < 2) return [];

                const q = query.toLowerCase();
                return allStopsWithRoutes
                    .filter(stop => stop.searchText.includes(q))
                    .slice(0, 10);
            }

            function renderResults(results, targetResults, isStart) {
                if (results.length === 0) {
                    targetResults.innerHTML = '<div class="autocomplete-item">Tidak ditemukan</div>';
                    targetResults.style.display = 'block';
                    return;
                }

                targetResults.innerHTML = results.map(stop => `
                <div class="autocomplete-item" onclick="selectStop(${JSON.stringify(stop).replace(/"/g, '&quot;')}, ${isStart})">
                    <span class="stop-number" style="background: ${stop.routeColor}">${stop.stopNumber}</span>
                    <div style="flex: 1">
                        <div class="stop-name">${stop.name}</div>
                        <div class="stop-route">${stop.routeName}</div>
                    </div>
                </div>
            `).join('');
                targetResults.style.display = 'block';
            }

            startInput.addEventListener('input', (e) => {
                const results = filterStops(e.target.value);
                renderResults(results, startResults, true);
            });

            endInput.addEventListener('input', (e) => {
                const results = filterStops(e.target.value);
                renderResults(results, endResults, false);
            });

            document.addEventListener('click', (e) => {
                if (!startInput.contains(e.target) && !startResults.contains(e.target)) {
                    startResults.style.display = 'none';
                }
                if (!endInput.contains(e.target) && !endResults.contains(e.target)) {
                    endResults.style.display = 'none';
                }
            });
        }

        window.selectStop = function(stop, isStart) {
            if (isStart) {
                selectedStartStop = stop;
                document.getElementById('startSearch').value = stop.name;
                document.getElementById('startResults').style.display = 'none';
            } else {
                selectedEndStop = stop;
                document.getElementById('endSearch').value = stop.name;
                document.getElementById('endResults').style.display = 'none';
            }
            updateSelectedStopsInfo();
        }

        function updateSelectedStopsInfo() {
            const infoDiv = document.getElementById('selectedStopsInfo');
            const routeBtn = document.getElementById('routeBtn');
            const clearBtn = document.getElementById('clearBtn');

            if (selectedStartStop && selectedEndStop) {
                document.getElementById('startStopInfo').innerHTML =
                    `${selectedStartStop.name} <small style="color:#666;">(#${selectedStartStop.stopNumber} • ${selectedStartStop.routeName})</small>`;
                document.getElementById('endStopInfo').innerHTML =
                    `${selectedEndStop.name} <small style="color:#666;">(#${selectedEndStop.stopNumber} • ${selectedEndStop.routeName})</small>`;
                infoDiv.style.display = 'flex';
                routeBtn.disabled = false;
                clearBtn.disabled = false;
            } else if (selectedStartStop || selectedEndStop) {
                if (selectedStartStop) {
                    document.getElementById('startStopInfo').innerHTML =
                        `${selectedStartStop.name} <small style="color:#666;">(#${selectedStartStop.stopNumber} • ${selectedStartStop.routeName})</small>`;
                    document.getElementById('endStopInfo').innerHTML = 'Pilih tujuan';
                }
                if (selectedEndStop) {
                    document.getElementById('startStopInfo').innerHTML = 'Pilih awal';
                    document.getElementById('endStopInfo').innerHTML =
                        `${selectedEndStop.name} <small style="color:#666;">(#${selectedEndStop.stopNumber} • ${selectedEndStop.routeName})</small>`;
                }
                infoDiv.style.display = 'flex';
                routeBtn.disabled = true;
                clearBtn.disabled = false;
            } else {
                infoDiv.style.display = 'none';
                routeBtn.disabled = true;
                clearBtn.disabled = true;
            }
        }

        function clearRoute() {
            selectedStartStop = null;
            selectedEndStop = null;
            document.getElementById('startSearch').value = '';
            document.getElementById('endSearch').value = '';
            document.getElementById('selectedStopsInfo').style.display = 'none';

            document.getElementById('routeInfoPanel').innerHTML = '<div>Belum ada rute yang dipilih</div>';
            document.getElementById('routeInfoPanel').classList.add('empty');

            document.getElementById('routeStopsItems').innerHTML = '<div class="empty-message">Cari rute untuk melihat daftar halte</div>';
            document.getElementById('routeStopsList').classList.add('empty');

            // Hapus layer sementara
            Object.values(routeLayers_temp).forEach(layer => {
                if (layer && layer.remove) map.removeLayer(layer);
            });
            currentRouteMarkers.forEach(marker => {
                if (marker && marker.remove) map.removeLayer(marker);
            });

            routeLayers_temp = {};
            currentRouteMarkers = [];

            document.getElementById('routeBtn').disabled = true;
            document.getElementById('clearBtn').disabled = true;
        }

        // ==================== FUNGSI FILTER KORIDOR ====================
        function setupKoridorFilter() {
            const searchInput = document.getElementById('koridorSearch');
            const routeItems = document.querySelectorAll('.route-item');

            searchInput.addEventListener('input', function(e) {
                const query = e.target.value.toLowerCase().trim();

                routeItems.forEach(item => {
                    const shortName = item.dataset.shortName.toLowerCase();
                    const longName = item.dataset.longName.toLowerCase();
                    const stops = JSON.parse(item.dataset.stops);

                    const matchesRoute = shortName.includes(query) || longName.includes(query);
                    const matchesStop = stops.some(stop => stop.toLowerCase().includes(query));

                    if (query === '' || matchesRoute || matchesStop) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                });

                const visibleItems = document.querySelectorAll('.route-item:not(.hidden)');
                const koridorList = document.getElementById('koridor-list');

                const existingNoResults = document.querySelector('.no-results');
                if (existingNoResults) existingNoResults.remove();

                if (visibleItems.length === 0) {
                    const noResults = document.createElement('div');
                    noResults.className = 'no-results';
                    noResults.textContent = 'Tidak ada koridor atau halte yang ditemukan';
                    koridorList.appendChild(noResults);
                }
            });
        }

        // ==================== FUNGSI MENCARI RUTE LENGKAP (DARI PROJEK 3) ====================
        // Ganti fungsi findCompleteRoute dengan versi yang lebih akurat

        function findCompleteRoute(startStop, endStop) {
            console.log('🔍 Mencari rute terintegrasi...');

            // Bangun graf
            const graph = {};
            const TRANSFER_PENALTY = 300; // Kurangi penalty agar lebih realistis
            const MAX_WALKING_DISTANCE = 200; // Maksimal jalan kaki 200 meter

            // Inisialisasi semua node
            allStopsWithRoutes.forEach(stop => {
                if (!graph[stop.id]) {
                    graph[stop.id] = {
                        id: stop.id,
                        name: stop.name,
                        lat: stop.lat,
                        lng: stop.lng,
                        connections: []
                    };
                }
            });

            // PENTING: Buat koneksi berdasarkan urutan dalam setiap trip
            // Kita perlu mengelompokkan stops berdasarkan trip_id
            // Tapi karena data trip tidak ada di frontend, kita buat pendekatan berbeda

            // Pendekatan: Buat koneksi berdasarkan urutan dalam route (seperti Projek 3)
            routes.forEach(route => {
                // Buat koneksi dua arah dalam satu koridor
                for (let i = 0; i < route.stops.length - 1; i++) {
                    const stopA = route.stops[i];
                    const stopB = route.stops[i + 1];

                    // Hitung jarak real
                    const jarak = haversineDistance(stopA.lat, stopA.lng, stopB.lat, stopB.lng);

                    // Koneksi maju
                    if (graph[stopA.id]) {
                        graph[stopA.id].connections.push({
                            stopId: stopB.id,
                            routeId: route.id,
                            routeName: `Koridor ${route.short_name}`,
                            distance: jarak,
                            type: 'bus'
                        });
                    }

                    // Koneksi mundur (penting untuk rute dua arah)
                    if (graph[stopB.id]) {
                        graph[stopB.id].connections.push({
                            stopId: stopA.id,
                            routeId: route.id,
                            routeName: `Koridor ${route.short_name}`,
                            distance: jarak,
                            type: 'bus'
                        });
                    }
                }
            });

            // Tambahkan koneksi jalan kaki (halte berdekatan)
            const stopIds = Object.keys(graph);
            for (let i = 0; i < stopIds.length; i++) {
                for (let j = i + 1; j < stopIds.length; j++) {
                    const s1 = graph[stopIds[i]];
                    const s2 = graph[stopIds[j]];

                    // Hitung jarak antar halte yang berbeda
                    const dist = haversineDistance(s1.lat, s1.lng, s2.lat, s2.lng);

                    // Jika jarak <= MAX_WALKING_DISTANCE, bisa jalan kaki
                    if (dist <= MAX_WALKING_DISTANCE) {
                        // Bobot jalan kaki lebih kecil dari bus untuk jarak dekat
                        const walkingWeight = dist * 2; // 2x jarak fisik (lebih lambat dari bus)

                        graph[s1.id].connections.push({
                            stopId: s2.id,
                            routeId: 'WALK',
                            routeName: 'Jalan Kaki',
                            distance: walkingWeight,
                            type: 'walk'
                        });

                        graph[s2.id].connections.push({
                            stopId: s1.id,
                            routeId: 'WALK',
                            routeName: 'Jalan Kaki',
                            distance: walkingWeight,
                            type: 'walk'
                        });
                    }
                }
            }

            // Dijkstra's algorithm
            const distances = {};
            const previous = {};
            const prevRouteInfo = {};
            const unvisited = new Set();

            Object.keys(graph).forEach(id => {
                distances[id] = Infinity;
                previous[id] = null;
                unvisited.add(id);
            });
            distances[startStop.id] = 0;

            while (unvisited.size > 0) {
                let current = null;
                let minDistance = Infinity;

                unvisited.forEach(id => {
                    if (distances[id] < minDistance) {
                        minDistance = distances[id];
                        current = id;
                    }
                });

                if (current === null || current === endStop.id) break;
                unvisited.delete(current);

                if (graph[current] && graph[current].connections) {
                    graph[current].connections.forEach(conn => {
                        if (unvisited.has(conn.stopId)) {
                            let weight = conn.distance;

                            // Penalty ganti koridor (tapi tidak terlalu besar)
                            const lastRoute = prevRouteInfo[current];
                            if (lastRoute && lastRoute.routeId !== conn.routeId && conn.type !== 'walk') {
                                weight += TRANSFER_PENALTY;
                            }

                            // Bus lebih cepat dari jalan kaki
                            if (conn.type === 'bus') {
                                // Bus lebih cepat, jadi bobotnya lebih ringan dari jarak fisik
                                weight = weight * 0.8; // 20% lebih cepat
                            }

                            const newDist = distances[current] + weight;
                            if (newDist < distances[conn.stopId]) {
                                distances[conn.stopId] = newDist;
                                previous[conn.stopId] = current;
                                prevRouteInfo[conn.stopId] = conn;
                            }
                        }
                    });
                }
            }

            // Rekonstruksi jalur
            const path = [];
            let currId = endStop.id;

            if (previous[currId] === null && currId !== startStop.id) {
                return {
                    stops: [],
                    koridors: []
                };
            }

            while (currId !== null) {
                const stopData = graph[currId];
                const info = prevRouteInfo[currId];
                path.unshift({
                    ...stopData,
                    routeName: info ? info.routeName : 'Titik Awal',
                    routeId: info ? info.routeId : null,
                    isWalk: info ? info.type === 'walk' : false
                });
                currId = previous[currId];
            }

            // Kumpulkan koridor unik yang dilewati
            const uniqueRoutes = [];
            const seenRoutes = new Set();

            path.forEach(p => {
                if (p.routeName !== 'Titik Awal' && p.routeName !== 'Jalan Kaki' && !seenRoutes.has(p.routeName)) {
                    const routeDetail = routes.find(r => `Koridor ${r.short_name}` === p.routeName);
                    if (routeDetail) {
                        uniqueRoutes.push(routeDetail);
                        seenRoutes.add(p.routeName);
                    }
                }
            });

            return {
                stops: path,
                koridors: uniqueRoutes
            };
        }

        // ==================== FUNGSI CALCULATE RUTE (MENGGUNAKAN ALGORITMA DIJKSTRA) ====================
        function calculateRoute() {
            if (!selectedStartStop || !selectedEndStop) {
                alert('Pilih lokasi awal dan tujuan');
                return;
            }

            // Hapus layer sebelumnya
            Object.values(routeLayers_temp).forEach(layer => {
                if (layer && layer.remove) map.removeLayer(layer);
            });
            currentRouteMarkers.forEach(marker => {
                if (marker && marker.remove) map.removeLayer(marker);
            });

            routeLayers_temp = {};
            currentRouteMarkers = [];

            // Cari rute LENGKAP dari awal ke akhir (bisa antar koridor!)
            const integratedRoute = findCompleteRoute(selectedStartStop, selectedEndStop);

            if (integratedRoute.stops.length === 0) {
                alert('Tidak ditemukan rute yang menghubungkan kedua halte');
                return;
            }

            // 1. Tampilkan semua koridor yang dilewati dengan warna MERAH
            integratedRoute.koridors.forEach((koridor, index) => {
                if (koridor && koridor.shape) {
                    const polyline = L.polyline(koridor.shape, {
                        color: '#e74c3c', // MERAH
                        weight: 6,
                        opacity: 0.9
                    }).addTo(map);

                    polyline.bindTooltip(`<b>Rute: Koridor ${koridor.short_name}</b>`);
                    routeLayers_temp[`route_${koridor.id}_${index}`] = polyline;
                }
            });

            // 2. Tampilkan LINE yang menghubungkan halte-halte dalam rute
            const routePoints = [];
            integratedRoute.stops.forEach(stop => {
                if (!stop.isWalk) { // Jangan tampilkan titik jalan kaki sebagai garis
                    routePoints.push([stop.lat, stop.lng]);
                }
            });

            if (routePoints.length > 1) {
                const routeLine = L.polyline(routePoints, {
                    color: '#f39c12', // ORANGE
                    weight: 5,
                    opacity: 0.8
                }).addTo(map);
                routeLayers_temp.routeLine = routeLine;
            }

            // 3. Tampilkan marker untuk setiap halte yang dilewati
            integratedRoute.stops.forEach((stop, index) => {
                if (stop.lat && stop.lng) {
                    let markerSize = '12px';
                    let markerColor = '#3498db';
                    let borderWidth = '3px';
                    let popupText = stop.name;

                    if (index === 0) {
                        markerSize = '24px';
                        markerColor = '#27ae60'; // Hijau untuk awal
                        borderWidth = '4px';
                        popupText = '⚡ ' + stop.name;
                    } else if (index === integratedRoute.stops.length - 1) {
                        markerSize = '24px';
                        markerColor = '#e74c3c'; // Merah untuk tujuan
                        borderWidth = '4px';
                        popupText = '🏁 ' + stop.name;
                    } else if (stop.isWalk) {
                        markerColor = '#95a5a6'; // Abu-abu untuk jalan kaki
                        markerSize = '10px';
                    }

                    const marker = L.marker([stop.lat, stop.lng], {
                        icon: L.divIcon({
                            html: `<div style="background: ${markerColor}; width: ${markerSize}; height: ${markerSize}; border-radius: 50%; border: ${borderWidth} solid white; box-shadow: 0 0 10px ${markerColor};"></div>`,
                            iconSize: [parseInt(markerSize) + 8, parseInt(markerSize) + 8],
                            iconAnchor: [(parseInt(markerSize) + 8) / 2, (parseInt(markerSize) + 8) / 2]
                        })
                    }).bindPopup(`
                    <b>${popupText}</b><br>
                    ${stop.routeName}<br>
                    <small>Urutan #${index + 1} perjalanan</small>
                `);

                    if (index === 0) marker.openPopup();

                    marker.addTo(map);
                    currentRouteMarkers.push(marker);
                }
            });

            // 4. Update route info panel
            let routeInfoHTML = '';
            let totalJarakNyata = 0;

            // Hitung jarak total (abaikan jalan kaki untuk jarak tempuh)
            for (let i = 0; i < integratedRoute.stops.length - 1; i++) {
                if (!integratedRoute.stops[i].isWalk && !integratedRoute.stops[i + 1].isWalk) {
                    totalJarakNyata += haversineDistance(
                        integratedRoute.stops[i].lat, integratedRoute.stops[i].lng,
                        integratedRoute.stops[i + 1].lat, integratedRoute.stops[i + 1].lng
                    );
                }
            }

            // Tampilkan koridor yang dilewati
            integratedRoute.koridors.forEach(koridor => {
                routeInfoHTML += `
                <div class="route-info-item">
                    <div class="route-color-box" style="background: ${koridor.color};"></div>
                    <span><b>Koridor ${koridor.short_name}</b> - ${koridor.long_name}</span>
                </div>
            `;
            });

            // Tampilkan jalan kaki jika ada
            const hasWalking = integratedRoute.stops.some(s => s.isWalk);
            if (hasWalking) {
                routeInfoHTML += `
                <div class="route-info-item">
                    <div class="route-color-box" style="background: #95a5a6;"></div>
                    <span><b>Jalan Kaki</b> - Transfer antar halte</span>
                </div>
            `;
            }

            // Hitung jumlah transfer
            let transferCount = 0;
            for (let i = 1; i < integratedRoute.stops.length; i++) {
                if (integratedRoute.stops[i].routeId !== integratedRoute.stops[i - 1].routeId &&
                    integratedRoute.stops[i].routeId !== 'WALK' &&
                    integratedRoute.stops[i - 1].routeId !== 'WALK') {
                    transferCount++;
                }
            }

            routeInfoHTML += `
            <div style="margin-top: 15px; padding-top: 10px; border-top: 1px dashed #ccc;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                    <div><small>🚏 Halte dilewati</small><br><b>${integratedRoute.stops.length}</b></div>
                    <div><small>🔄 Transfer</small><br><b>${transferCount} kali</b></div>
                    <div><small>📏 Jarak tempuh</small><br><b>${(totalJarakNyata/1000).toFixed(2)} km</b></div>
                    <div><small>⏱️ Estimasi</small><br><b>${Math.round((totalJarakNyata/1000) * 4) + (transferCount * 5)} menit</b></div>
                </div>
            </div>
        `;

            document.getElementById('routeInfoPanel').innerHTML = routeInfoHTML;
            document.getElementById('routeInfoPanel').classList.remove('empty');

            // 5. Update stops list
            const stopsListHTML = integratedRoute.stops.map((stop, index) => {
                let statusIcon = '';
                if (index === 0) statusIcon = '⚡ ';
                else if (index === integratedRoute.stops.length - 1) statusIcon = '🏁 ';

                let routeDisplay = stop.routeName;
                if (stop.isWalk) routeDisplay = '🚶 Jalan Kaki';

                return `
                <div class="stops-list-item" onclick="focusStop(${stop.lat}, ${stop.lng}, '${stop.name}')" style="${stop.isWalk ? 'border-left-color: #95a5a6;' : ''}">
                    <span class="stop-number" style="background: ${stop.isWalk ? '#95a5a6' : '#27ae60'};">${index + 1}</span>
                    <span class="stop-name">${statusIcon}${stop.name}</span>
                    <span class="stop-route" style="background: ${stop.isWalk ? '#95a5a6' : '#3498db'};">${routeDisplay}</span>
                </div>
            `;
            }).join('');

            document.getElementById('routeStopsItems').innerHTML = stopsListHTML;
            document.getElementById('routeStopsList').classList.remove('empty');

            // 6. Zoom ke semua route
            const allLayers = Object.values(routeLayers_temp);
            if (allLayers.length > 0) {
                const group = L.featureGroup(allLayers);
                map.fitBounds(group.getBounds().pad(0.1));
            }

            console.log('🎯 RUTE DITEMUKAN:', integratedRoute.stops.map(s => s.name).join(' → '));
        }

        // ==================== FUNGSI UNTUK HALTE ====================
        function drawAllStops() {
            if (stopsVisible) return;

            const allStops = new Map();
            routes.forEach(route => {
                route.stops.forEach(stop => {
                    if (!allStops.has(stop.id)) {
                        allStops.set(stop.id, stop);
                    }
                });
            });

            allStops.forEach(stop => {
                if (stop.lat && stop.lng) {
                    const marker = L.marker([stop.lat, stop.lng], {
                        icon: L.divIcon({
                            html: '<div style="background: #27ae60; width: 8px; height: 8px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 5px rgba(0,0,0,0.3);"></div>',
                            iconSize: [12, 12],
                            iconAnchor: [6, 6]
                        })
                    }).bindPopup(`<b>${stop.name}</b>`);

                    marker.addTo(map);
                    stopMarkers[stop.id] = marker;
                }
            });

            stopsVisible = true;
            updateVisibleStopsCount();
        }

        function removeAllStops() {
            Object.values(stopMarkers).forEach(marker => map.removeLayer(marker));
            stopMarkers = {};
            stopsVisible = false;
            updateVisibleStopsCount();
        }

        function toggleAllStops() {
            stopsVisible ? removeAllStops() : drawAllStops();
        }

        function updateVisibleStopsCount() {
            document.getElementById('visible-stops').textContent = stopsVisible ? Object.keys(stopMarkers).length : 0;
        }

        // ==================== EXPOSE FUNCTIONS ====================
        window.selectRoute = selectRoute;
        window.hideStopList = hideStopList;
        window.focusStop = focusStop;
        window.showAllRoutes = showAllRoutes;
        window.hideAllRoutes = hideAllRoutes;
        window.toggleRoute = toggleRoute;
        window.toggleAllStops = toggleAllStops;
        window.removeAllStops = removeAllStops;
        window.calculateRoute = calculateRoute;
        window.clearRoute = clearRoute;

        // ==================== INITIALIZE ====================
        document.addEventListener('DOMContentLoaded', function() {
            drawAllRoutes();
            setupSearch();
            setupKoridorFilter();

            // Tambahkan data stops ke route items untuk filter
            setTimeout(() => {
                document.querySelectorAll('.route-item').forEach(item => {
                    const routeId = item.id.replace('route-', '');
                    const route = routes.find(r => r.id == routeId);
                    if (route) {
                        const stopNames = route.stops.map(s => s.name);
                        item.dataset.stops = JSON.stringify(stopNames);
                    }
                });
            }, 500);
        });
    </script>
</body>

</html>