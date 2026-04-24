<!DOCTYPE html>
<html lang="en">

<head>
    {{-- Set Metadata on this website --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TransJakarta - Peta Rute V2</title>

    {{-- Bootstrap CSS 5.3.8 --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

    {{-- FontAwesome CSS 6.7.2 --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/fontawesome-6.7.2/css/all.min.css') }}">

    {{-- Leaflet CSS --}}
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
        #content-left {
            width: 350px;
            background-color: #f5f5f5;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            border-right: 2px solid #ddd;
            z-index: 1001;
        }

        /* Dashboard */
        #dashboard {
            background-color: #304558;
            width: 100%;
            flex-shrink: 0;
            padding: 25px 20px 20px 20px;
        }

        #dashboard-header {
            text-align: center;
            margin-bottom: 20px;
        }

        #dashboard-header h1 {
            color: #f5fdfe;
            font-size: 28px;
            font-weight: 700;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0 0 5px 0;
        }

        #dashboard-header span {
            color: #f5fdfe;
            font-size: 1rem;
            font-weight: 100;
            opacity: 0.9;
        }

        /* Stat Cards */
        .stats-container {
            margin-top: 10px;
        }

        .stat-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 10px;
        }

        .stat-card {
            background-color: #2a3b4c;
            border-radius: 10px;
            padding: 12px 15px;
            color: #f5fdfe;
            border-left: 3px solid #4a9eff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            flex: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-info {
            flex: 1;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            color: #a0b8cc;
        }

        .stat-toggle {
            margin-left: 8px;
        }

        .toggle-btn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .toggle-btn.active {
            background: #4a9eff;
            border-color: #4a9eff;
        }

        /* Search Section */
        #form {
            background-color: #f8f9fb;
            width: 100%;
            flex-shrink: 0;
            padding: 15px;
        }

        .search-group {
            margin-bottom: 12px;
            position: relative;
        }

        .search-label {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 3px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            outline: none;
            border-color: #4a9eff;
            box-shadow: 0 0 0 3px rgba(74, 158, 255, 0.1);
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
            flex-shrink: 0;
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
            margin: 15px 0 5px;
        }

        .btn-clear {
            flex: 1;
            padding: 12px;
            background: #95a5a6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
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
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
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
            padding: 15px 15px 5px 15px;
            background: white;
            border-top: 2px solid #ddd;
        }

        .koridor-search .search-label {
            margin-bottom: 5px;
        }

        /* Accordion Koridor */
        /* Dropdown Koridor */
        #corridor {
            background-color: #ecf6ff;
            width: 100%;
            flex: 1;
            overflow-y: auto;
            padding: 15px 20px;
        }

        /* Style untuk setiap koridor */
        .koridor-dropdown {
            margin-bottom: 8px;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Header koridor (yang bisa diklik) */
        .koridor-header {
            background: white;
            padding: 12px 15px;
            font-weight: bold;
            border-left: 5px solid;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.2s;
        }

        .koridor-header:hover {
            background: #e3f2fd;
        }

        .koridor-header .koridor-info {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .koridor-header .koridor-name {
            font-weight: bold;
        }

        .koridor-header .koridor-desc {
            font-size: 0.8rem;
            color: #666;
            font-weight: normal;
        }

        .koridor-header .arrow {
            font-size: 0.9rem;
            color: #666;
            transition: transform 0.3s;
        }

        .koridor-header.open .arrow {
            transform: rotate(180deg);
        }

        /* Body dropdown (daftar halte) */
        .koridor-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background: white;
            border-top: 1px solid #eee;
        }

        .koridor-body.open {
            max-height: 300px;
            /* Cukup untuk menampung banyak halte */
            overflow-y: auto;
        }

        .halte-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .halte-item {
            padding: 10px 15px 10px 25px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }

        .halte-item:hover {
            background: #f8f9fa;
        }

        .halte-item .badge {
            background-color: #3498db !important;
            color: white;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
        }

        .halte-item:last-child {
            border-bottom: none;
        }

        .accordion-item {
            margin-bottom: 8px;
            border: none;
            border-radius: 6px !important;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .accordion-header {
            background: white;
        }

        .accordion-button {
            padding: 12px 15px;
            font-weight: bold;
            border-left: 5px solid;
            border-radius: 0 !important;
            background: white;
            color: #333;
        }

        .accordion-button:not(.collapsed) {
            background: #e3f2fd;
            color: #333;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 0, 0, 0.125);
        }

        .accordion-button .route-desc {
            font-size: 0.8rem;
            font-weight: normal;
            color: #666;
            margin-left: 8px;
        }

        .accordion-body {
            padding: 0;
            max-height: 300px;
            overflow-y: auto;
        }

        .list-group-item {
            padding: 10px 15px 10px 25px;
            border: none;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }

        .list-group-item:hover {
            background: #f8f9fa;
        }

        .badge {
            background-color: #3498db !important;
        }

        .no-results {
            padding: 15px;
            text-align: center;
            color: #666;
            font-style: italic;
            background: white;
            border-radius: 6px;
        }

        /* Map Container */
        #content-right {
            flex: 1;
            height: 100vh;
            position: relative;
            padding: 0 !important;
        }

        #map {
            width: 100%;
            height: 100%;
        }

        /* Floating Accordion */
        /* Floating Accordion - HORIZONTAL */
        .floating-accordion-container {
            position: absolute;
            top: 20px;
            right: 30px;
            width: auto;
            max-width: 800px;
            z-index: 1000;
            pointer-events: none;
            display: flex;
            gap: 15px;
        }

        .floating-accordion {
            background: white;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            pointer-events: auto;
            border: 1px solid rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            background: rgba(255, 255, 255, 0.98);
            width: 350px;
            /* Lebar tetap untuk setiap accordion */
        }

        .floating-accordion .accordion-item {
            margin-bottom: 0;
            border-radius: 0 !important;
            border: none;
            border-bottom: 1px solid #dee2e6;
            box-shadow: none;
        }

        .floating-accordion .accordion-item:last-child {
            border-bottom: none;
        }

        .floating-accordion .accordion-header {
            background: #f8f9fa;
        }

        .floating-accordion .accordion-button {
            padding: 12px 20px;
            font-weight: 600;
            color: #2c3e50;
            background: #f8f9fa;
            border-left: none;
            font-size: 0.95rem;
        }

        .floating-accordion .accordion-button:not(.collapsed) {
            background: #e8f4fd;
            color: #2c3e50;
        }

        .floating-accordion .accordion-button:focus {
            box-shadow: none;
        }

        .floating-accordion .accordion-body {
            padding: 15px 20px;
            max-height: 300px;
            overflow-y: auto;
            background: white;
            font-size: 0.9rem;
        }

        .floating-accordion .empty-message {
            padding: 15px;
            text-align: center;
            color: #999;
            font-style: italic;
            font-size: 0.9rem;
        }

        .floating-accordion.disabled {
            opacity: 0.8;
        }

        .floating-accordion.disabled .accordion-button {
            cursor: not-allowed;
            background: #f8f9fa;
            color: #999;
        }

        .floating-accordion.disabled .accordion-button::after {
            opacity: 0.5;
        }

        /* Route Info Items */
        .route-info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 8px 0;
            padding: 8px 10px;
            background: #f8f9fa;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .route-color-box {
            width: 16px;
            height: 16px;
            border-radius: 4px;
        }

        .stops-list-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            margin: 4px 0;
            background: #f8f9fa;
            border-radius: 6px;
            border-left: 4px solid #27ae60;
            cursor: pointer;
            transition: all 0.2s;
        }

        .stops-list-item:hover {
            background: #e9ecef;
            transform: translateX(3px);
        }

        .stops-list-item .stop-number {
            width: 26px;
            height: 26px;
            background: #27ae60;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .stops-list-item .stop-name {
            flex: 1;
        }

        .stops-list-item .stop-route {
            font-size: 0.7rem;
            color: white;
            background: #3498db;
            padding: 3px 8px;
            border-radius: 20px;
            white-space: nowrap;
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

        .leaflet-control-attribution {
            display: none !important;
        }

        /* Style untuk dropdown yang aktif (koridor tampil di map karena klik manual) */
        .koridor-dropdown.active .koridor-header {
            background: #e3f2fd;
            border-left-width: 8px;
        }

        .koridor-dropdown.active .koridor-header .koridor-name {
            font-weight: bold;
        }




        /* Custom Accordion (Manual) */
        .custom-accordion {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            width: 100%;
        }

        .custom-accordion-header {
            padding: 12px 20px;
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dee2e6;
            transition: background 0.2s;
        }

        .custom-accordion-header:hover {
            background: #e8f4fd;
        }

        .accordion-arrow {
            transition: transform 0.3s ease;
        }

        .accordion-arrow.open {
            transform: rotate(180deg);
        }

        .custom-accordion-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background: white;
        }

        .custom-accordion-body.open {
            max-height: 300px;
            overflow-y: auto;
        }

        .floating-accordion.disabled .custom-accordion-header {
            opacity: 0.6;
            cursor: not-allowed;
            background: #f8f9fa;
            color: #999;
        }

        .floating-accordion.disabled .custom-accordion-header:hover {
            background: #f8f9fa;
        }
    </style>
</head>

<body>
    <div id="container">
        <!-- Sidebar Kiri -->
        <div id="content-left">
            <!-- Dashboard -->
            <div id="dashboard">
                <!-- Dashboard Header dengan link modal -->
                <div id="dashboard-header">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 5px;">
                        <h1><i class="fa-solid fa-bus me-2"></i>TRANSJAKARTA</h1>

                    </div>
                    <span id="openDataModal"
                        style="color: #4a9eff; cursor: pointer; font-size: 1rem; font-style: italic; margin-right: 8px;">
                        Dataset
                    </span>
                    <span>Peta Rute Interaktif</span>
                </div>

                <!-- Stat Cards dengan Toggle -->
                <div class="stats-container">
                    <!-- Baris 1: Total Halte & Total Koridor (TANPA TOMBOL) -->
                    <div class="stat-row">
                        <div class="stat-card" style="border-left-color: #4a9eff;">
                            <div class="stat-info">
                                <div class="stat-value" id="total-stops">{{ $totalHalte }}</div>
                                <div class="stat-label">Total Halte</div>
                            </div>
                            <div class="stat-toggle">
                                <div class="toggle-btn" id="toggleActiveHalteBtn" onclick="toggleAllStops()">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card" style="border-left-color: #4a9eff;">
                            <div class="stat-info">
                                <div class="stat-value" id="total-routes">{{ count($routes) }}</div>
                                <div class="stat-label">Total Koridor</div>
                            </div>
                            <div class="stat-toggle">
                                <div class="toggle-btn" id="toggleActiveKoridorBtn" onclick="showAllRoutes()">
                                    <i class="fa-solid fa-eye"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 2: Koridor Aktif & Halte Aktif (DENGAN TOMBOL) -->
                    <div class="stat-row">
                        <div class="stat-card" style="border-left-color: #f39c12;">
                            <div class="stat-info">
                                <div class="stat-value" id="active-routes">0</div>
                                <div class="stat-label">Koridor Aktif</div>
                            </div>

                        </div>

                        <div class="stat-card" style="border-left-color: #27ae60;">
                            <div class="stat-info">
                                <div class="stat-value" id="visible-stops">0</div>
                                <div class="stat-label">Halte Aktif</div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Section -->
            <div id="form">
                <div class="search-group">
                    <span class="search-label">📍 Lokasi Awal</span>
                    <input type="text" class="form-control" id="startSearch" placeholder="Cari halte awal..." autocomplete="off">
                    <div id="startResults" class="autocomplete-results"></div>
                </div>

                <div class="search-group">
                    <span class="search-label">🏁 Tujuan</span>
                    <input type="text" class="form-control" id="endSearch" placeholder="Cari halte tujuan..." autocomplete="off">
                    <div id="endResults" class="autocomplete-results"></div>
                </div>

                <!-- Selected Stops Info -->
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

                <!-- Button Group -->
                <div class="route-button-group">
                    <button class="btn-clear" id="clearBtn" onclick="clearRoute()" disabled>🧹 Reset</button>
                    <button class="btn-route" id="routeBtn" onclick="calculateRoute()" disabled>🚍 Cari Rute</button>
                </div>
            </div>

            <!-- Filter Koridor -->
            <div class="koridor-search">
                <span class="search-label">🔍 Filter Koridor & Halte</span>
                <input type="text" class="form-control" id="koridorSearch" placeholder="Cari nama koridor atau halte..." autocomplete="off">
            </div>

            <!-- Accordion Koridor -->
            <!-- Dropdown Koridor (lebih hemat tempat) -->
            <div id="corridor">
                @foreach($routes as $index => $route)
                <div class="koridor-dropdown" data-route-id="{{ $route['id'] }}"
                    data-short-name="Koridor {{ $route['short_name'] }}"
                    data-long-name="{{ $route['long_name'] }}"
                    data-stops="{{ json_encode(array_column($route['stops'], 'name')) }}">

                    <!-- Header yang bisa diklik -->
                    <div class="koridor-header" style="border-left-color: {{ $route['color'] }}" onclick="toggleDropdown(this)">
                        <div class="koridor-info">
                            <span class="koridor-name">Koridor {{ $route['short_name'] }} {{ str_contains($route['long_name'], '(A)') ? '→' : '←' }}</span>
                            <span class="koridor-desc">{{ $route['long_name'] }}</span>
                        </div>
                        <span class="arrow">▼</span>
                    </div>

                    <!-- Body berisi daftar halte (tersembunyi awalnya) -->
                    <div class="koridor-body">
                        <ul class="halte-list">
                            @foreach($route['stops'] as $stopIdx => $stop)
                            <li class="halte-item" onclick="focusStop({{ $stop['lat'] }}, {{ $stop['lng'] }}, '{{ $stop['name'] }}')">
                                {{ $stop['name'] }}
                                <span class="badge">{{ $stopIdx + 1 }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Peta Kanan -->
        <div id="content-right">
            <div id="map"></div>

            <!-- Floating Accordion (HORIZONTAL - Sampingan) -->
            <!-- Floating Accordion (HORIZONTAL - Sampingan) -->
            <div class="floating-accordion-container">
                <!-- Accordion Kiri: Detail Rute Perjalanan -->
                <div class="floating-accordion disabled" id="floatingAccordionLeft">
                    <div class="custom-accordion">
                        <div class="custom-accordion-header" onclick="toggleCustomAccordion('left')">
                            <span>🚍 Detail Rute</span>
                            <span class="accordion-arrow" id="arrow-left">▼</span>
                        </div>
                        <div class="custom-accordion-body" id="body-left">
                            <div id="routeInfoPanel">
                                <div class="empty-message">Cari rute dahulu</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Accordion Kanan: Halte yang Dilewati -->
                <div class="floating-accordion disabled" id="floatingAccordionRight">
                    <div class="custom-accordion">
                        <div class="custom-accordion-header" onclick="toggleCustomAccordion('right')">
                            <span>🚏 Halte Dilewati</span>
                            <span class="accordion-arrow" id="arrow-right">▼</span>
                        </div>
                        <div class="custom-accordion-body" id="body-right">
                            <div id="routeStopsItems">
                                <div class="empty-message">Cari rute dahulu</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map Footer -->
            <div class="map-footer">
                <span>Leaflet</span> | <span>© OpenStreetMap</span> | <span>TransJakarta</span> | <a href="#" onclick="alert('Terima kasih telah menggunakan layanan TransJakarta')">Tentang</a>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="{{ asset('bootstrap/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('fontawesome/fontawesome-6.7.2/js/all.min.js') }}"></script>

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
            bounceAtZoomLimits: false,
            attributionControl: false
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: ''
        }).addTo(map);

        L.rectangle(jakartaBounds, {
            color: "#ff4444",
            weight: 2,
            opacity: 0.2,
            fillOpacity: 0,
            dashArray: "5, 5"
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

        // ==================== FUNGSI CLEAR RUTE ====================
        // Update fungsi clearRoute
        function clearRoute() {
            selectedStartStop = null;
            selectedEndStop = null;

            document.getElementById('startSearch').value = '';
            document.getElementById('endSearch').value = '';

            document.getElementById('selectedStopsInfo').style.display = 'none';

            document.getElementById('routeInfoPanel').innerHTML = '<div class="empty-message">Cari rute dahulu</div>';
            document.getElementById('routeStopsItems').innerHTML = '<div class="empty-message">Cari rute dahulu</div>';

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

            // Disable kedua floating accordion
            document.getElementById('floatingAccordionLeft').classList.add('disabled');
            document.getElementById('floatingAccordionRight').classList.add('disabled');

            // Tutup accordion
            closeAccordions();

            console.log('🧹 Rute telah dibersihkan');
        }

        // Di dalam fungsi calculateRoute, setelah berhasil mendapatkan rute:
        // Enable kedua floating accordion
        document.getElementById('floatingAccordionLeft').classList.remove('disabled');
        document.getElementById('floatingAccordionRight').classList.remove('disabled');

        // ==================== FUNGSI FILTER KORIDOR ====================
        function setupKoridorFilter() {
            const searchInput = document.getElementById('koridorSearch');
            if (!searchInput) return;

            searchInput.addEventListener('input', function(e) {
                const query = e.target.value.toLowerCase().trim();
                // SESUAIKAN: Pakai .koridor-dropdown sesuai baris 152 di file Anda 
                const routeItems = document.querySelectorAll('.koridor-dropdown');

                routeItems.forEach(item => {
                    const shortName = item.dataset.shortName?.toLowerCase() || '';
                    const longName = item.dataset.longName?.toLowerCase() || '';

                    // Gunakan Try-Catch agar jika data stops bermasalah, Map tidak hilang [cite: 196]
                    let stops = [];
                    try {
                        stops = item.dataset.stops ? JSON.parse(item.dataset.stops) : [];
                    } catch (err) {
                        stops = [];
                    }

                    const matchesRoute = shortName.includes(query) || longName.includes(query);
                    const matchesStop = stops.some(stop => stop.toLowerCase().includes(query));

                    if (query === '' || matchesRoute || matchesStop) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Cek hasil untuk pesan "Tidak ditemukan" [cite: 198, 199]
                const visibleItems = document.querySelectorAll('.koridor-dropdown:not([style*="display: none"])');
                const koridorList = document.getElementById('corridor');
                const existingNoResults = document.querySelector('.no-results');

                if (existingNoResults) existingNoResults.remove();

                if (visibleItems.length === 0) {
                    const noResults = document.createElement('div');
                    noResults.className = 'no-results';
                    noResults.style.padding = "15px"; // Styling langsung agar terlihat
                    noResults.textContent = 'Tidak ada koridor atau halte yang ditemukan';
                    koridorList.appendChild(noResults);
                }
            });
        }

        // ==================== FUNGSI SEARCH ====================
        function setupSearch() {
            console.log('--- Memulai Validasi Data Rute ---');
            routes.forEach(r => {
                r.stops.forEach((s, i) => {
                    if (i > 0) {
                        let d = haversineDistance(r.stops[i - 1].lat, r.stops[i - 1].lng, s.lat, s.lng);
                        if (d > 5000) {
                            console.error(`🚨 Data Salah di Koridor ${r.short_name}: Halte "${s.name}" melompat sejauh ${(d/1000).toFixed(2)} km!`);
                        }
                    }
                });
            });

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
                        <span class="route-badge">#${stop.stopNumber}</span>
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

            startInput.addEventListener('focus', () => {
                if (startInput.value.length >= 2) {
                    const results = filterStops(startInput.value);
                    renderResults(results, startResults, true);
                }
            });

            endInput.addEventListener('focus', () => {
                if (endInput.value.length >= 2) {
                    const results = filterStops(endInput.value);
                    renderResults(results, endResults, false);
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

        // ==================== FUNGSI CALCULATE RUTE ====================
        function calculateRoute() {
            if (!selectedStartStop || !selectedEndStop) {
                alert('Pilih lokasi awal dan tujuan');
                return;
            }

            if (window.routeLayers_temp) {
                Object.values(window.routeLayers_temp).forEach(layer => {
                    if (layer && layer.remove) {
                        map.removeLayer(layer);
                    }
                });
            }

            currentRouteMarkers.forEach(marker => {
                if (marker && marker.remove) {
                    map.removeLayer(marker);
                }
            });
            currentRouteMarkers = [];

            routeLayers_temp = {};

            const integratedRoute = findCompleteRoute(selectedStartStop, selectedEndStop);

            if (integratedRoute.stops.length === 0) {
                alert('Tidak ditemukan rute yang menghubungkan kedua halte');
                return;
            }

            integratedRoute.koridors.forEach((koridor, index) => {
                if (koridor && koridor.shape) {
                    const polyline = L.polyline(koridor.shape, {
                        color: '#e74c3c',
                        weight: 6,
                        opacity: 0.9,
                        className: 'route-integrated'
                    }).addTo(map);

                    polyline.bindTooltip(`<b>Rute Perjalanan: Koridor ${koridor.short_name}</b>`, {
                        sticky: true,
                        direction: "top"
                    });

                    routeLayers_temp[`route_${koridor.id}_${index}`] = polyline;
                }
            });

            const routePoints = [];
            integratedRoute.stops.forEach(stop => {
                routePoints.push([stop.lat, stop.lng]);
            });

            if (routePoints.length > 1) {
                const routeLine = L.polyline(routePoints, {
                    color: '#f39c12',
                    weight: 5,
                    opacity: 0.8,
                    dashArray: null
                }).addTo(map);
                routeLayers_temp.routeLine = routeLine;
            }

            integratedRoute.stops.forEach((stop, index) => {
                if (stop.lat && stop.lng) {
                    let markerSize = '10px';
                    let markerColor = '#e74c3c';
                    let borderWidth = '2px';

                    if (index === 0) {
                        markerSize = '20px';
                        markerColor = '#27ae60';
                        borderWidth = '4px';
                    } else if (index === integratedRoute.stops.length - 1) {
                        markerSize = '20px';
                        markerColor = '#e74c3c';
                        borderWidth = '4px';
                    }

                    const marker = L.marker([stop.lat, stop.lng], {
                        icon: L.divIcon({
                            html: `<div style="background: ${markerColor}; width: ${markerSize}; height: ${markerSize}; border-radius: 50%; border: ${borderWidth} solid white; box-shadow: 0 0 10px ${markerColor};"></div>`,
                            iconSize: [parseInt(markerSize) + 8, parseInt(markerSize) + 8],
                            iconAnchor: [(parseInt(markerSize) + 8) / 2, (parseInt(markerSize) + 8) / 2]
                        })
                    }).bindPopup(`
                        <b>${stop.name}</b><br>
                        ${stop.routeName}<br>
                        <small>Urutan #${index + 1} perjalanan</small>
                        ${index === 0 ? '<br><b>⚡ HALTE AWAL</b>' : ''}
                        ${index === integratedRoute.stops.length - 1 ? '<br><b>🏁 HALTE AKHIR</b>' : ''}
                    `);

                    if (index === 0) marker.openPopup();

                    marker.addTo(map);
                    currentRouteMarkers.push(marker);
                }
            });

            const directLine = L.polyline([
                [selectedStartStop.lat, selectedStartStop.lng],
                [selectedEndStop.lat, selectedEndStop.lng]
            ], {
                color: '#95a5a6',
                weight: 2,
                opacity: 0.2,
                dashArray: '5, 5',
                className: 'direct-connection'
            }).addTo(map);
            routeLayers_temp.directLine = directLine;

            let routeInfoHTML = '';
            let totalJarakNyata = 0;
            for (let i = 0; i < integratedRoute.stops.length - 1; i++) {
                totalJarakNyata += haversineDistance(
                    integratedRoute.stops[i].lat, integratedRoute.stops[i].lng,
                    integratedRoute.stops[i + 1].lat, integratedRoute.stops[i + 1].lng
                );
            }

            integratedRoute.koridors.forEach(koridor => {
                routeInfoHTML += `
                    <div class="route-info-item">
                        <div class="route-color-box" style="background: ${koridor.color};"></div>
                        <span><b>Koridor ${koridor.short_name}</b> - ${koridor.long_name}</span>
                    </div>
                `;
            });

            const totalJarak = haversineDistance(
                selectedStartStop.lat, selectedStartStop.lng,
                selectedEndStop.lat, selectedEndStop.lng
            );

            routeInfoHTML += `
                <div style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed #ccc;">
                    <small>🚏 ${integratedRoute.stops.length} halte dilewati</small><br>
                    <small>📏 Jarak tempuh: ${(totalJarakNyata/1000).toFixed(2)} km</small><br>
                    <small>⏱️ Estimasi: ~${Math.round((totalJarakNyata/1000) * 4) + (integratedRoute.koridors.length * 5)} Menit</small>
                </div>
            `;

            const routeInfoPanel = document.getElementById('routeInfoPanel');
            routeInfoPanel.innerHTML = routeInfoHTML;
            routeInfoPanel.classList.remove('empty');

            const stopsListHTML = integratedRoute.stops.map((stop, index) => {
                let statusIcon = '';
                if (index === 0) statusIcon = '⚡ ';
                else if (index === integratedRoute.stops.length - 1) statusIcon = '🏁 ';

                return `
                    <div class="stops-list-item" onclick="focusStop(${stop.lat}, ${stop.lng}, '${stop.name}')">
                        <span class="stop-number">${index + 1}</span>
                        <span class="stop-name">${statusIcon}${stop.name}</span>
                        <span class="stop-route">${stop.routeName}</span>
                    </div>
                `;
            }).join('');

            document.getElementById('routeStopsItems').innerHTML = stopsListHTML;
            document.getElementById('routeStopsList').classList.remove('empty');

            const allLayers = [];
            integratedRoute.koridors.forEach(k => {
                if (routeLayers_temp[`route_${k.id}_0`]) {
                    allLayers.push(routeLayers_temp[`route_${k.id}_0`]);
                }
            });

            if (routeLayers_temp.routeLine) {
                allLayers.push(routeLayers_temp.routeLine);
            }

            if (allLayers.length > 0) {
                const group = L.featureGroup(allLayers);
                map.fitBounds(group.getBounds().pad(0.1));
            }

            window.routeLayers_temp = routeLayers_temp;

            // Enable floating accordion
            document.getElementById('floatingAccordionLeft').classList.remove('disabled');
            document.getElementById('floatingAccordionRight').classList.remove('disabled');

            // Buka accordion
            openAccordions();

            console.log('🎯 RUTE LENGKAP:', integratedRoute.stops.map(s => s.name).join(' → '));
        }

        // ==================== FUNGSI MENCARI RUTE LENGKAP ====================
        function findCompleteRoute(startStop, endStop) {
            console.log('🔍 Mencari rute dengan fitur Jalan Kaki...');

            const graph = {};
            const TRANSFER_PENALTY = 2500;
            const MAX_WALKING_DISTANCE = 300;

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

            routes.forEach(route => {
                for (let i = 0; i < route.stops.length - 1; i++) {
                    const stopA = route.stops[i];
                    const stopB = route.stops[i + 1];
                    const jarak = haversineDistance(stopA.lat, stopA.lng, stopB.lat, stopB.lng);

                    graph[stopA.id].connections.push({
                        stopId: stopB.id,
                        routeId: route.id,
                        routeName: `Koridor ${route.short_name}`,
                        distance: jarak,
                        type: 'bus'
                    });
                }
            });

            const stopIds = Object.keys(graph);
            for (let i = 0; i < stopIds.length; i++) {
                for (let j = i + 1; j < stopIds.length; j++) {
                    const s1 = graph[stopIds[i]];
                    const s2 = graph[stopIds[j]];
                    const dist = haversineDistance(s1.lat, s1.lng, s2.lat, s2.lng);

                    if (dist <= MAX_WALKING_DISTANCE) {
                        const walkingMultiplier = dist < 100 ? 5 : 50;
                        const walkingConnection = {
                            stopId: s2.id,
                            routeId: 'WALK',
                            routeName: 'Jalan Kaki',
                            distance: dist * walkingMultiplier,
                            type: 'walk'
                        };
                        graph[s1.id].connections.push(walkingConnection);
                        graph[s2.id].connections.push({
                            ...walkingConnection,
                            stopId: s1.id
                        });
                    }
                }
            }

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

                graph[current].connections.forEach(conn => {
                    if (unvisited.has(conn.stopId)) {
                        let weight = conn.distance;

                        const lastRoute = prevRouteInfo[current];
                        if (lastRoute && lastRoute.routeId !== conn.routeId) {
                            weight += TRANSFER_PENALTY;
                        }

                        if (conn.type === 'bus') {
                            weight += 800;
                            if (conn.distance > 4000) {
                                weight += 100000;
                            }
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

            const path = [];
            let currId = endStop.id;
            if (previous[currId] === null && currId !== startStop.id) return {
                stops: [],
                koridors: []
            };

            while (currId !== null) {
                const stopData = graph[currId];
                const info = prevRouteInfo[currId];
                path.unshift({
                    ...stopData,
                    routeName: info ? info.routeName : 'Titik Awal',
                    isWalk: info ? info.type === 'walk' : false
                });
                currId = previous[currId];
            }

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

        // ==================== GAMBAR SEMUA RUTE ====================
        function drawAllRoutes() {
            routes.forEach(route => {
                if (route.shape && route.shape.length > 0 && !routeLayers[route.id]) {
                    const polyline = L.polyline(route.shape, {
                        color: route.color,
                        weight: 3,
                        opacity: 0.7
                    }).addTo(map);

                    polyline.bindTooltip(`<b>Koridor ${route.short_name}</b><br>${route.long_name}`, {
                        sticky: true
                    });

                    routeLayers[route.id] = polyline;
                    activeRoutes.add(route.id);

                    // Perbaikan: Tambahkan class active ke elemen dropdown agar UI sinkron [cite: 307]
                    const dropdown = document.querySelector(`.koridor-dropdown[data-route-id="${route.id}"]`);
                    if (dropdown) {
                        dropdown.classList.add('active');
                    }
                }
            });

            // Buka semua body dropdown dan putar panahnya [cite: 357, 360]
            document.querySelectorAll('.koridor-body').forEach(body => body.classList.add('open'));
            document.querySelectorAll('.koridor-header').forEach(header => header.classList.add('open'));

            updateActiveRoutesCount();
            updateToggleButtonState();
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

            // Update toggle button
            const toggleBtn = document.getElementById('toggleActiveHalteBtn');
            if (toggleBtn) {
                toggleBtn.innerHTML = '<i class="fa-solid fa-eye"></i>';
                toggleBtn.classList.add('active');
            }
        }

        function removeAllStops() {
            Object.values(stopMarkers).forEach(marker => {
                map.removeLayer(marker);
            });
            stopMarkers = {};
            stopsVisible = false;
            updateVisibleStopsCount();

            // Update toggle button
            const toggleBtn = document.getElementById('toggleActiveHalteBtn');
            if (toggleBtn) {
                toggleBtn.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
                toggleBtn.classList.remove('active');
            }
        }

        function toggleAllStops() {
            if (stopsVisible) {
                removeAllStops();
            } else {
                drawAllStops();
            }
        }

        // ==================== FUNGSI MENGHITUNG HALTE AKTIF ====================
        // Menghitung total halte unik yang saat ini muncul di peta
        function updateActiveStopsCount() {
            // Gunakan Set untuk menyimpan ID halte UNIK
            const uniqueStopIds = new Set();

            // Loop semua koridor yang aktif
            activeRoutes.forEach(routeId => {
                const route = routes.find(r => r.id == routeId);
                if (route && route.stops) {
                    route.stops.forEach(stop => {
                        // Tambahkan stop.id (bukan routeId-stop.id-index)
                        // Ini akan otomatis menghilangkan duplikat
                        uniqueStopIds.add(stop.id);
                    });
                }
            });

            // Update tampilan dengan jumlah halte unik
            document.getElementById('visible-stops').textContent = uniqueStopIds.size;
        }

        // Pastikan fungsi pendukung memanggil penghitung yang baru
        function updateVisibleStopsCount() {
            updateActiveStopsCount();
        }

        function updateActiveRoutesCount() {
            document.getElementById('active-routes').textContent = activeRoutes.size;
            updateActiveStopsCount(); // Panggil untuk update halte aktif
        }

        // ==================== FUNGSI SELECT RUTE ====================
        // Update fungsi selectRoute untuk membuka dropdown koridor yang dipilih
        function selectRoute(routeId) {
            const route = routes.find(r => r.id == routeId);
            if (!route) return;

            selectedRouteId = routeId;

            // Buka dropdown koridor yang dipilih
            openDropdownByRouteId(routeId);

            toggleRoute(routeId);
        }

        function focusStop(lat, lng, name) {
            map.setView([lat, lng], 16);
            L.popup()
                .setLatLng([lat, lng])
                .setContent(`<b>${name}</b>`)
                .openOn(map);
        }

        // ==================== FUNGSI TOGGLE RUTE ====================
        function toggleRoute(routeId) {
            if (activeRoutes.has(routeId)) {
                // Matikan koridor
                if (routeLayers[routeId]) {
                    map.removeLayer(routeLayers[routeId]);
                    delete routeLayers[routeId];
                }
                activeRoutes.delete(routeId);

                // ✅ HAPUS class active dari dropdown (karena klik manual)
                const dropdown = document.querySelector(`.koridor-dropdown[data-route-id="${routeId}"]`);
                if (dropdown) {
                    dropdown.classList.remove('active');
                }
            } else {
                // Hidupkan koridor
                const route = routes.find(r => r.id == routeId);
                if (route && route.shape && route.shape.length > 0) {
                    const polyline = L.polyline(route.shape, {
                        color: route.color,
                        weight: 3,
                        opacity: 0.7
                    }).addTo(map);

                    routeLayers[routeId] = polyline;
                    activeRoutes.add(routeId);

                    // ✅ TAMBAH class active ke dropdown (karena klik manual)
                    const dropdown = document.querySelector(`.koridor-dropdown[data-route-id="${routeId}"]`);
                    if (dropdown) {
                        dropdown.classList.add('active');
                    }
                }
            }

            // Update counter
            updateActiveRoutesCount();
        }

        // Fungsi baru untuk update status toggle button
        function updateToggleButtonState() {
            const toggleBtn = document.getElementById('toggleActiveKoridorBtn');
            if (toggleBtn) {
                if (activeRoutes.size > 0) {
                    toggleBtn.innerHTML = '<i class="fa-solid fa-eye"></i>';
                    toggleBtn.classList.add('active');
                } else {
                    toggleBtn.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
                    toggleBtn.classList.remove('active');
                }
            }
        }

        function showAllRoutes() {
            if (activeRoutes.size > 0) {
                // Jika ada yang aktif, maka fungsinya menjadi "Matikan Semua"
                Object.keys(routeLayers).forEach(id => {
                    map.removeLayer(routeLayers[id]);
                    delete routeLayers[id];
                });
                activeRoutes.clear();

                // Sembunyikan semua layer dan tutup semua dropdown [cite: 346, 359]
                document.querySelectorAll('.koridor-dropdown').forEach(d => d.classList.remove('active'));
                document.querySelectorAll('.koridor-body').forEach(b => b.classList.remove('open'));
                document.querySelectorAll('.koridor-header').forEach(h => h.classList.remove('open'));
            } else {
                // Jika kosong, hidupkan semua dan buka semua dropdown
                drawAllRoutes();
            }

            updateActiveRoutesCount();
            updateToggleButtonState();
        }

        function hideAllRoutes() {
            Object.keys(routeLayers).forEach(id => {
                map.removeLayer(routeLayers[id]);
            });
            Object.keys(routeLayers).forEach(key => delete routeLayers[key]);
            activeRoutes.clear();

            // Tutup semua elemen UI [cite: 350, 351]
            document.querySelectorAll('.koridor-dropdown').forEach(d => d.classList.remove('active'));
            document.querySelectorAll('.koridor-body').forEach(b => b.classList.remove('open'));
            document.querySelectorAll('.koridor-header').forEach(h => h.classList.remove('open'));

            updateActiveRoutesCount();
            updateToggleButtonState();
        }

        // ==================== FUNGSI DROPDOWN KORIDOR ====================
        function toggleDropdown(header) {
            const dropdown = header.closest('.koridor-dropdown');
            const routeId = dropdown.dataset.routeId;
            const body = header.nextElementSibling;

            // Toggle status rute di peta
            toggleRoute(routeId);

            // Cukup toggle elemen yang diklik saja
            header.classList.toggle('open');
            body.classList.toggle('open');

            // Pastikan angka di dashboard terupdate
            updateActiveStopsCount();
        }

        // Fungsi untuk membuka dropdown berdasarkan routeId
        function openDropdownByRouteId(routeId) {
            const dropdown = document.querySelector(`.koridor-dropdown[data-route-id="${routeId}"]`);
            if (dropdown) {
                const header = dropdown.querySelector('.koridor-header');
                const body = dropdown.querySelector('.koridor-body');

                // Tutup yang lain
                document.querySelectorAll('.koridor-body.open').forEach(b => b.classList.remove('open'));
                document.querySelectorAll('.koridor-header.open').forEach(h => h.classList.remove('open'));

                // Buka yang ini
                header.classList.add('open');
                body.classList.add('open');
            }
        }

        // ==================== CUSTOM ACCORDION TOGGLE ====================
        function toggleCustomAccordion(side) {
            // Cek apakah accordion disabled
            const accordionLeft = document.getElementById('floatingAccordionLeft');
            const accordionRight = document.getElementById('floatingAccordionRight');

            if (side === 'left' && accordionLeft.classList.contains('disabled')) {
                return; // Jangan buka jika disabled
            }
            if (side === 'right' && accordionRight.classList.contains('disabled')) {
                return; // Jangan buka jika disabled
            }

            const body = document.getElementById(`body-${side}`);
            const arrow = document.getElementById(`arrow-${side}`);

            // Toggle class open
            body.classList.toggle('open');
            arrow.classList.toggle('open');
        }

        // Fungsi untuk membuka accordion dari calculateRoute
        function openAccordions() {
            document.getElementById('body-left').classList.add('open');
            document.getElementById('arrow-left').classList.add('open');
            document.getElementById('body-right').classList.add('open');
            document.getElementById('arrow-right').classList.add('open');
        }

        // Fungsi untuk menutup accordion dari clearRoute
        function closeAccordions() {
            document.getElementById('body-left').classList.remove('open');
            document.getElementById('arrow-left').classList.remove('open');
            document.getElementById('body-right').classList.remove('open');
            document.getElementById('arrow-right').classList.remove('open');
        }

        // ==================== EXPOSE FUNCTIONS ====================
        window.selectRoute = selectRoute;
        window.focusStop = focusStop;
        window.showAllRoutes = showAllRoutes;
        window.hideAllRoutes = hideAllRoutes;
        window.toggleRoute = toggleRoute;
        window.toggleAllStops = toggleAllStops;
        window.removeAllStops = removeAllStops;
        window.calculateRoute = calculateRoute;
        window.clearRoute = clearRoute;

        // ==================== MULAI ====================
        document.addEventListener('DOMContentLoaded', function() {
            // ========== INISIALISASI PETA DAN FITUR UTAMA ==========
            drawAllRoutes();
            setupSearch();
            setupKoridorFilter();

            // Inisialisasi Bootstrap Collapse dengan benar
            const collapseLeftEl = document.getElementById('collapseLeft');
            const collapseRightEl = document.getElementById('collapseRight');

            if (collapseLeftEl) {
                new bootstrap.Collapse(collapseLeftEl, {
                    toggle: false
                });
            }
            if (collapseRightEl) {
                new bootstrap.Collapse(collapseRightEl, {
                    toggle: false
                });
            }

            // Update toggle button initial state
            const koridorBtn = document.getElementById('toggleActiveKoridorBtn');
            if (koridorBtn) {
                koridorBtn.innerHTML = '<i class="fa-solid fa-eye"></i>';
                koridorBtn.classList.add('active');
            }

            const halteBtn = document.getElementById('toggleActiveHalteBtn');
            if (halteBtn) {
                halteBtn.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
                halteBtn.classList.remove('active');
            }

            // Set initial values
            updateActiveRoutesCount();

            // Tambahkan data stops ke dropdown items untuk filter
            setTimeout(() => {
                document.querySelectorAll('.koridor-dropdown').forEach(item => {
                    const routeId = item.dataset.routeId;
                    const route = routes.find(r => r.id == routeId);
                    if (route) {
                        const stopNames = route.stops.map(s => s.name);
                        item.dataset.stops = JSON.stringify(stopNames);
                    }
                });
            }, 500);

            // ========== MODAL DATA ==========
            const modal = document.getElementById("gtfsDataModal");
            const btnLihat = document.getElementById("openDataModal");
            const spanClose = document.getElementById("closeDataModal");
            const filterSelect = document.getElementById("dataLimitFilter");

            // Dropdown JSON dan tombol
            const jsonTypeFilter = document.getElementById("jsonTypeFilter");
            const jsonViewBtn = document.getElementById("jsonViewBtn");

            function renderModalData(limit) {
                const routeBody = document.getElementById("modalRouteTableBody");
                const stopBody = document.getElementById("modalStopTableBody");

                let displayRoutes = (limit === 'all') ? routes : routes.slice(0, parseInt(limit));

                routeBody.innerHTML = displayRoutes.map(route => `
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 8px;">${route.id}</td>
                <td style="padding: 8px;">${route.short_name}</td>
                <td style="padding: 8px;">${route.long_name}</td>
            </tr>
        `).join('');

                // Kumpulkan semua halte unik
                let allStops = [];
                routes.forEach(r => {
                    r.stops.forEach(s => {
                        if (!allStops.some(existing => existing.id === s.id)) {
                            allStops.push(s);
                        }
                    });
                });

                let displayStops = (limit === 'all') ? allStops : allStops.slice(0, parseInt(limit));

                stopBody.innerHTML = displayStops.map(stop => `
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 8px;">${stop.id}</td>
                <td style="padding: 8px;">${stop.name}</td>
                <td style="padding: 8px;">${stop.lat}</td>
                <td style="padding: 8px;">${stop.lng}</td>
            </tr>
        `).join('');
            }

            // Event listener untuk filter data di modal
            if (filterSelect) {
                filterSelect.onchange = function() {
                    renderModalData(this.value);
                };
            }

            // Event listener untuk membuka modal
            if (btnLihat) {
                btnLihat.onclick = function() {
                    modal.style.display = "block";
                    renderModalData(filterSelect ? filterSelect.value : '10');
                };
            }

            // Event listener untuk menutup modal (tombol X)
            if (spanClose) {
                spanClose.onclick = function() {
                    modal.style.display = "none";
                };
            }

            // Event listener untuk menutup modal (klik di luar modal)
            window.onclick = function(e) {
                if (e.target == modal) {
                    modal.style.display = "none";
                }
            };

            // ========== HANDLER UNTUK DROPDOWN JSON ==========
            if (jsonViewBtn && jsonTypeFilter) {
                jsonViewBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const selectedType = jsonTypeFilter.value;
                    let url = '';

                    switch (selectedType) {
                        case 'halte':
                            url = "{{ url('/api/json/halte') }}";
                            break;
                        case 'shape':
                            url = "{{ url('/api/json/shape') }}";
                            break;
                        case 'rute':
                            url = "{{ url('/api/json/rute') }}";
                            break;
                        case 'warna':
                            url = "{{ url('/api/json/warna') }}";
                            break;
                        default: // 'semua'
                            url = "{{ url('/routes-json') }}";
                    }

                    window.open(url, '_blank');
                });
            }

            // Optional: Tambahkan efek hover pada tombol JSON
            if (jsonViewBtn) {
                jsonViewBtn.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = '#f0f0f0';
                });
                jsonViewBtn.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = 'white';
                });
            }
        });
    </script>
    <!-- Modal Data (dari Projek 3) -->
    <div id="gtfsDataModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
        <div style="background-color: white; margin: 5% auto; padding: 20px; border-radius: 8px; width: 80%; max-height: 80vh; overflow-y: auto; position: relative;">
            <span id="closeDataModal" style="position: absolute; right: 20px; top: 10px; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>

            <h3>📊 Data Mentah Transjakarta (GTFS)</h3>
            <hr>

            <div style="margin: 15px 0; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label>Tampilkan:</label>
                    <select id="dataLimitFilter" style="padding: 5px; border-radius: 4px; border: 1px solid #ddd;">
                        <option value="10">10 Data</option>
                        <option value="50">50 Data</option>
                        <option value="100">100 Data</option>
                        <option value="500">500 Data</option>
                        <option value="all">Semua Data</option>
                    </select>
                </div>

                <!-- Dropdown untuk pilih jenis JSON -->
                <div style="display: flex; align-items: center; gap: 10px; margin-left: auto;">
                    <label style="white-space: nowrap;">Tampilkan JSON :</label>
                    <select id="jsonTypeFilter" style="padding: 5px; border-radius: 4px; border: 1px solid #ddd; background: white; min-width: 120px;">
                        <option value="semua">Semua</option>
                        <option value="halte">Halte</option>
                        <option value="shape">Shape</option>
                        <option value="rute">Rute</option>
                        <option value="warna">Warna</option>
                    </select>
                    <a href="#" id="jsonViewBtn" target="_blank"
                        style="padding: 6px 15px; background: white; border: 1px solid #333; border-radius: 4px; color: #333; text-decoration: none; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-code"></i> Lihat JSON
                    </a>
                </div>
            </div>

            <h4>Daftar Rute</h4>
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead style="background: #f2f2f2;">
                    <tr>
                        <th style="padding: 8px; text-align: left;">ID</th>
                        <th style="padding: 8px; text-align: left;">Nama Singkat</th>
                        <th style="padding: 8px; text-align: left;">Nama Panjang</th>
                    </tr>
                </thead>
                <tbody id="modalRouteTableBody"></tbody>
            </table>

            <h4>Daftar Halte (Seluruh Koridor)</h4>
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f2f2f2;">
                    <tr>
                        <th style="padding: 8px; text-align: left;">ID</th>
                        <th style="padding: 8px; text-align: left;">Nama Halte</th>
                        <th style="padding: 8px; text-align: left;">Lat</th>
                        <th style="padding: 8px; text-align: left;">Lon</th>
                    </tr>
                </thead>
                <tbody id="modalStopTableBody"></tbody>
            </table>
        </div>
    </div>
</body>

</html>