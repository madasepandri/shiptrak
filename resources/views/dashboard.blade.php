<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ShipTrak - Boat Tracking System</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0ea5e9;
            --primary-dark: #0284c7;
            --secondary-color: #6366f1;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --success-color: #22c55e;
            --dark-bg: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.95);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --glass-bg: rgba(15, 23, 42, 0.85);
            --glass-border: rgba(148, 163, 184, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            overflow: hidden;
        }

        #map {
            width: 100vw;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stats {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .theme-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 1rem;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        .theme-icon {
            font-size: 1.25rem;
            display: block;
        }

        /* Boat Popup Styles */
        .boat-popup {
            min-width: 320px;
        }

        .popup-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .popup-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .popup-title {
            flex: 1;
        }

        .popup-title h3 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .popup-title span {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        .popup-section {
            margin-bottom: 1rem;
        }

        .popup-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .popup-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.5rem;
        }

        .popup-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
        }

        .popup-item-label {
            font-size: 0.625rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            margin-bottom: 0.125rem;
        }

        .popup-item-value {
            font-size: 0.875rem;
            font-weight: 500;
        }

        .weather-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(99, 102, 241, 0.1));
            padding: 0.75rem;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .weather-icon {
            width: 48px;
            height: 48px;
        }

        .weather-details h4 {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .weather-details span {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        .tilt-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .tilt-safe {
            background: rgba(34, 197, 94, 0.2);
            color: var(--success-color);
        }

        .tilt-warning {
            background: rgba(245, 158, 11, 0.2);
            color: var(--warning-color);
        }

        .tilt-danger {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger-color);
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.6;
            }
        }

        .btn-3d-view {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-3d-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(14, 165, 233, 0.3);
        }

        /* 3D Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .modal-overlay.active {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            background: var(--card-bg);
            border-radius: 20px;
            width: 95%;
            max-width: 1400px;
            max-height: 90vh;
            overflow: hidden;
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .modal-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 1.25rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .modal-body {
            padding: 1.5rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        #canvas-container {
            width: 100%;
            height: 400px;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .tilt-data-display {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .tilt-data-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 1rem;
            border-radius: 12px;
            text-align: center;
        }

        .tilt-data-label {
            font-size: 0.75rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .tilt-data-value {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .tilt-data-unit {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        /* Stability Calculator Styles */
        .stability-panel {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .stability-section {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 1rem;
        }

        .stability-section-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stability-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .form-field {
            display: flex;
            flex-direction: column;
        }

        .form-field.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-bottom: 0.375rem;
            font-weight: 500;
        }

        .form-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            padding: 0.625rem 0.75rem;
            color: var(--text-primary);
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: rgba(255, 255, 255, 0.08);
        }

        .btn-calculate {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 0.5rem;
        }

        .btn-calculate:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(14, 165, 233, 0.3);
        }

        .stability-results {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.5rem;
        }

        .result-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 0.625rem;
            border-radius: 8px;
            border: 1px solid var(--glass-border);
        }

        .result-label {
            font-size: 0.625rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            margin-bottom: 0.25rem;
            display: block;
        }

        .result-value {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .result-unit {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-left: 0.25rem;
        }

        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--dark-bg);
            z-index: 3000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s;
        }

        .loading-overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid var(--glass-border);
            border-top-color: var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1.5rem;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Custom Leaflet popup styling */
        .leaflet-popup-content-wrapper {
            background: var(--card-bg) !important;
            color: var(--text-primary) !important;
            border-radius: 16px !important;
            border: 1px solid var(--glass-border) !important;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4) !important;
        }

        .leaflet-popup-content {
            margin: 1rem !important;
        }

        .leaflet-popup-tip {
            background: var(--card-bg) !important;
        }

        .leaflet-popup-close-button {
            top: 12px !important;
            right: 12px !important;
            width: 28px !important;
            height: 28px !important;
            color: var(--text-secondary) !important;
            font-size: 18px !important;
            padding: 0 !important;
            border-radius: 50%;
            display: flex !important;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .leaflet-popup-close-button:hover {
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Legend */
        .legend {
            position: fixed;
            bottom: 2rem;
            left: 2rem;
            z-index: 1000;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 1rem;
        }

        .legend-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.75rem;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .legend-dot.safe {
            background: var(--success-color);
        }

        .legend-dot.warning {
            background: var(--warning-color);
        }

        .legend-dot.danger {
            background: var(--danger-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stats-bar {
                display: none;
            }

            .legend {
                bottom: 1rem;
                left: 1rem;
            }

            .modal-content {
                width: 95%;
                margin: 1rem;
            }

            .modal-body {
                grid-template-columns: 1fr;
                max-height: calc(90vh - 80px);
                overflow-y: auto;
            }

            .tilt-data-display {
                grid-template-columns: 1fr;
            }

            #canvas-container {
                height: 300px;
            }

            .stability-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loading">
        <div class="loading-spinner"></div>
        <div class="logo-text">ShipTrak</div>
        <p style="color: var(--text-secondary); margin-top: 0.5rem;">Loading map...</p>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="logo">
            <div class="logo-icon">🚢</div>
            <span class="logo-text">ShipTrak</span>
        </div>
        <div class="stats">
            <div class="stat-item">
                <div class="stat-value" id="total-boats">0</div>
                <div class="stat-label">Active Boats</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" id="online-boats">0</div>
                <div class="stat-label">Online</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" id="alerts-count">0</div>
                <div class="stat-label">Alerts</div>
            </div>
            <button class="theme-toggle" id="theme-toggle" title="Toggle Dark/Light Mode">
                <span class="theme-icon">🌙</span>
            </button>
        </div>
    </header>

    <!-- Map Container -->
    <div id="map"></div>

    <!-- Legend -->
    <div class="legend">
        <div class="legend-title">Boat Status</div>
        <div class="legend-item">
            <div class="legend-dot safe"></div>
            <span>Safe (0° - 15°)</span>
        </div>
        <div class="legend-item">
            <div class="legend-dot warning"></div>
            <span>Warning (15° - 30°)</span>
        </div>
        <div class="legend-item">
            <div class="legend-dot danger"></div>
            <span>Danger (> 30°)</span>
        </div>
    </div>

    <!-- 3D Tilt Modal -->
    <div class="modal-overlay" id="tilt-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🚢 <span id="modal-boat-name">Boat Tilt Visualization</span></h2>
                <button class="modal-close" onclick="closeModal()">×</button>
            </div>
            <div class="modal-body">
                <!-- Left Column: 3D Animation -->
                <div class="tilt-animation-panel">
                    <div id="canvas-container"></div>
                    <div class="tilt-data-display">
                        <div class="tilt-data-item">
                            <div class="tilt-data-label">Roll (Left/Right)</div>
                            <div class="tilt-data-value" id="modal-roll">0°</div>
                        </div>
                        <div class="tilt-data-item">
                            <div class="tilt-data-label">Pitch (Front/Back)</div>
                            <div class="tilt-data-value" id="modal-pitch">0°</div>
                        </div>
                        <div class="tilt-data-item">
                            <div class="tilt-data-label">Yaw (Rotation)</div>
                            <div class="tilt-data-value" id="modal-yaw">0°</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Stability Calculator -->
                <div class="stability-panel">
                    <!-- Input Section -->
                    <div class="stability-section">
                        <div class="stability-section-title">
                            📊 Ship Parameters
                        </div>
                        <div class="stability-form">
                            <div class="form-field">
                                <label class="form-label">Draft Kapal (T)</label>
                                <input type="number" id="input-draft" class="form-input" placeholder="0.00" step="0.01"
                                    value="3.5" oninput="calculateStability()">
                                <span class="form-label" style="margin-top: 0.25rem; font-size: 0.625rem;">meter</span>
                            </div>
                            <div class="form-field">
                                <label class="form-label">Lebar Kapal (B)</label>
                                <input type="number" id="input-width" class="form-input" placeholder="0.00" step="0.01"
                                    value="8.0" oninput="calculateStability()">
                                <span class="form-label" style="margin-top: 0.25rem; font-size: 0.625rem;">meter</span>
                            </div>
                            <div class="form-field">
                                <label class="form-label">Displasemen Kapal</label>
                                <input type="number" id="input-displacement" class="form-input" placeholder="0"
                                    step="100" value="50000" oninput="calculateStability()">
                                <span class="form-label"
                                    style="margin-top: 0.25rem; font-size: 0.625rem;">kilogram</span>
                            </div>
                            <div class="form-field">
                                <label class="form-label">Berat Beban (w)</label>
                                <input type="number" id="input-load" class="form-input" placeholder="0" step="100"
                                    value="5000" oninput="calculateStability()">
                                <span class="form-label"
                                    style="margin-top: 0.25rem; font-size: 0.625rem;">kilogram</span>
                            </div>
                        </div>
                    </div>

                    <!-- Results Section -->
                    <div class="stability-section">
                        <div class="stability-section-title">
                            📈 Stability Parameters
                        </div>
                        <div class="stability-results">
                            <div class="result-item">
                                <span class="result-label">KB - Tinggi Titik Apung</span>
                                <div class="result-value" id="result-kb">0.000<span class="result-unit">m</span></div>
                            </div>
                            <div class="result-item">
                                <span class="result-label">BM - Jari-jari Metasentris</span>
                                <div class="result-value" id="result-bm">0.000<span class="result-unit">m</span></div>
                            </div>
                            <div class="result-item">
                                <span class="result-label">KM - Garis KM</span>
                                <div class="result-value" id="result-km">0.000<span class="result-unit">m</span></div>
                            </div>
                            <div class="result-item">
                                <span class="result-label">GZ - Lengan Penegak</span>
                                <div class="result-value" id="result-gz">0.000<span class="result-unit">m</span></div>
                            </div>
                            <div class="result-item">
                                <span class="result-label">GM - Tinggi Metasentris</span>
                                <div class="result-value" id="result-gm">0.000<span class="result-unit">m</span></div>
                            </div>
                            <div class="result-item">
                                <span class="result-label">KG - Garis KG</span>
                                <div class="result-value" id="result-kg">0.000<span class="result-unit">m</span></div>
                            </div>
                            <div class="result-item">
                                <span class="result-label">RM - Momen Penegak</span>
                                <div class="result-value" id="result-rm">0.000<span class="result-unit">kN·m</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Three.js -->
    <script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>

    <script>
        // Global variables
        let map;
        let boatMarkers = {};
        let currentBoatData = null;
        let scene, camera, renderer, boatMesh;
        let animationFrameId;
        let darkTileLayer, lightTileLayer;
        let currentTheme = 'dark';

        // Initialize the application
        document.addEventListener('DOMContentLoaded', initApp);

        async function initApp() {
            initMap();
            await loadBoats();
            hideLoading();

            // Refresh boat data every 5 seconds
            setInterval(loadBoats, 5000);
        }

        function initMap() {
            // Initialize Leaflet map centered on Bengkalis, Riau
            map = L.map('map', {
                center: [1.5000, 102.2500],
                zoom: 10,
                zoomControl: false
            });

            // Create dark tile layer
            darkTileLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                maxZoom: 19
            });

            // Create light tile layer
            lightTileLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                maxZoom: 19
            });

            // Load saved theme preference or default to dark
            currentTheme = localStorage.getItem('mapTheme') || 'dark';

            // Apply the appropriate tile layer
            if (currentTheme === 'light') {
                lightTileLayer.addTo(map);
                updateThemeIcon('light');
            } else {
                darkTileLayer.addTo(map);
                updateThemeIcon('dark');
            }

            // Add zoom control to bottom right
            L.control.zoom({ position: 'bottomright' }).addTo(map);

            // Setup theme toggle button
            setupThemeToggle();
        }

        function setupThemeToggle() {
            const toggleBtn = document.getElementById('theme-toggle');
            if (toggleBtn) {
                toggleBtn.addEventListener('click', toggleTheme);
            }
        }

        function toggleTheme() {
            if (currentTheme === 'dark') {
                // Switch to light
                map.removeLayer(darkTileLayer);
                map.addLayer(lightTileLayer);
                currentTheme = 'light';
            } else {
                // Switch to dark
                map.removeLayer(lightTileLayer);
                map.addLayer(darkTileLayer);
                currentTheme = 'dark';
            }

            // Save preference
            localStorage.setItem('mapTheme', currentTheme);

            // Update icon
            updateThemeIcon(currentTheme);
        }

        function updateThemeIcon(theme) {
            const icon = document.querySelector('.theme-icon');
            if (icon) {
                icon.textContent = theme === 'dark' ? '🌙' : '☀️';
            }
        }

        async function loadBoats() {
            try {
                const response = await fetch('/api/boats');
                const result = await response.json();

                if (result.success && result.data) {
                    updateBoatMarkers(result.data);
                    updateStats(result.data);
                }
            } catch (error) {
                console.error('Failed to load boats:', error);
            }
        }

        function updateBoatMarkers(boats) {
            boats.forEach(boat => {
                if (!boat.position) return;

                const lat = boat.position.latitude;
                const lon = boat.position.longitude;
                const severity = boat.tilt?.severity || 0;
                const heading = boat.position.heading || 0;

                // Create custom boat icon
                const boatIcon = createBoatIcon(severity, heading);

                if (boatMarkers[boat.id]) {
                    // Update existing marker position and icon
                    const marker = boatMarkers[boat.id];
                    marker.setLatLng([lat, lon]);
                    marker.setIcon(boatIcon);
                    marker.boatData = boat; // Update stored data

                    // If popup is open for this boat, update its content
                    if (marker.isPopupOpen()) {
                        updatePopupContent(marker, boat);
                    }

                    // If 3D modal is open for this boat, update the current data
                    if (currentBoatData && currentBoatData.id === boat.id) {
                        currentBoatData = boat;
                        updateTiltDisplay();
                    }
                } else {
                    // Create new marker
                    const marker = L.marker([lat, lon], { icon: boatIcon })
                        .addTo(map)
                        .on('click', () => showBoatPopup(boat));

                    marker.boatData = boat;
                    boatMarkers[boat.id] = marker;
                }
            });
        }

        function updatePopupContent(marker, boat) {
            // Re-generate popup content with new data but keep weather (async)
            // Ideally we should separate data updates from HTML generation, but for now we'll just update text
            // A simpler approach is to rebuild the HTML string and setContent

            // We need to preserve the weather info if possible, or reload it
            // For simplicity and robustness, let's just trigger a content update without re-fetching weather immediately
            // Or better, let's just update the DOM elements inside the popup if they exist

            const popup = marker.getPopup();
            const content = popup.getContent();

            // Since getContent might return a string or an element, handling it can be tricky.
            // Let's re-render the popup content entirely.
            // Note: This might cause flickering or reset weather loading. 
            // Optimization: Update specific fields using DOM selectors if popup is open.

            const popupNode = popup.getElement();
            if (popupNode) {
                // Update text content directly
                const latEl = popupNode.querySelector('.popup-item:nth-child(1) .popup-item-value');
                if (latEl) latEl.textContent = `${boat.position.latitude.toFixed(6)}°`;

                const lonEl = popupNode.querySelector('.popup-item:nth-child(2) .popup-item-value');
                if (lonEl) lonEl.textContent = `${boat.position.longitude.toFixed(6)}°`;

                const speedEl = popupNode.querySelector('.popup-item:nth-child(3) .popup-item-value');
                if (speedEl) speedEl.textContent = `${boat.position.speed?.toFixed(1) || '0'} kn`;

                const headingEl = popupNode.querySelector('.popup-item:nth-child(4) .popup-item-value');
                if (headingEl) headingEl.textContent = `${boat.position.heading?.toFixed(0) || '0'}°`;

                const rollEl = popupNode.querySelector('.popup-grid:nth-of-type(2) .popup-item:nth-child(1) .popup-item-value');
                // The selector above is tricky because there are multiple .popup-grid. 
                // Let's be more specific based on structure or classes if we update `showBoatPopup`

                // Let's modify showBoatPopup to give unique IDs or classes to value elements for easier updating
                // But for now, let's just re-call showBoatPopup logic to get the HTML string 
                // BUT we want to avoid flickering.

                // Let's try simple DOM manipulation based on known values
                // Actually, re-rendering the whole popup content via setContent is the standard Leaflet way for updates
                // To avoid flashing, we can just update specific parts if we had references.

                // Let's implement helper to update values by finding elements by label text? No, too brittle.
                // Let's just update the DOM elements by querySelector, assuming fixed order.

                const positionGrid = popupNode.querySelectorAll('.popup-grid')[0];
                if (positionGrid) {
                    positionGrid.children[0].querySelector('.popup-item-value').textContent = `${boat.position.latitude.toFixed(6)}°`;
                    positionGrid.children[1].querySelector('.popup-item-value').textContent = `${boat.position.longitude.toFixed(6)}°`;
                    positionGrid.children[2].querySelector('.popup-item-value').textContent = `${boat.position.speed?.toFixed(1) || '0'} kn`;
                    positionGrid.children[3].querySelector('.popup-item-value').textContent = `${boat.position.heading?.toFixed(0) || '0'}°`;
                }

                const tiltGrid = popupNode.querySelectorAll('.popup-grid')[1];
                if (tiltGrid) {
                    tiltGrid.children[0].querySelector('.popup-item-value').textContent = `${boat.tilt?.roll?.toFixed(1) || '0'}°`;
                    tiltGrid.children[1].querySelector('.popup-item-value').textContent = `${boat.tilt?.pitch?.toFixed(1) || '0'}°`;
                }

                const tiltIndicator = popupNode.querySelector('.tilt-indicator');
                if (tiltIndicator) {
                    tiltIndicator.className = `tilt-indicator ${getTiltClass(boat.tilt?.severity || 0)}`;
                    tiltIndicator.textContent = getTiltText(boat.tilt?.severity || 0);
                    tiltIndicator.style.marginTop = '0.5rem'; // Re-apply inline style if needed
                }
            }
        }

        function createBoatIcon(severity, heading) {
            let color;
            switch (severity) {
                case 1: color = '#f59e0b'; break; // warning
                case 2: color = '#ef4444'; break; // danger
                default: color = '#22c55e'; // safe
            }

            const svgIcon = `
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g transform="rotate(${heading}, 20, 20)">
                        <circle cx="20" cy="20" r="18" fill="${color}" fill-opacity="0.2" stroke="${color}" stroke-width="2"/>
                        <path d="M20 8 L28 28 L20 24 L12 28 Z" fill="${color}"/>
                    </g>
                </svg>
            `;

            return L.divIcon({
                className: 'boat-marker',
                html: svgIcon,
                iconSize: [40, 40],
                iconAnchor: [20, 20],
                popupAnchor: [0, -20]
            });
        }

        async function showBoatPopup(boat) {
            currentBoatData = boat;

            // Fetch weather data
            let weatherHtml = '<div class="weather-info"><span>Loading weather...</span></div>';

            try {
                const weatherResponse = await fetch(`/api/weather?lat=${boat.position.latitude}&lon=${boat.position.longitude}`);
                const weatherResult = await weatherResponse.json();

                if (weatherResult.success && weatherResult.data) {
                    const w = weatherResult.data;
                    weatherHtml = `
                        <div class="weather-info">
                            <img src="${w.icon_url}" alt="${w.description}" class="weather-icon">
                            <div class="weather-details">
                                <h4>${w.temperature}°C</h4>
                                <span>${w.description} • Wind: ${w.wind_speed} m/s</span>
                            </div>
                        </div>
                    `;
                }
            } catch (error) {
                weatherHtml = '<div class="weather-info"><span>Weather unavailable</span></div>';
            }

            const tiltClass = getTiltClass(boat.tilt?.severity || 0);
            const tiltText = getTiltText(boat.tilt?.severity || 0);

            const popupContent = `
                <div class="boat-popup">
                    <div class="popup-header">
                        <div class="popup-icon">🚢</div>
                        <div class="popup-title">
                            <h3>${boat.name}</h3>
                            <span>${boat.device_id}</span>
                        </div>
                    </div>
                    
                    <div class="popup-section">
                        <div class="popup-section-title">Weather</div>
                        ${weatherHtml}
                    </div>
                    
                    <div class="popup-section">
                        <div class="popup-section-title">Position</div>
                        <div class="popup-grid">
                            <div class="popup-item">
                                <div class="popup-item-label">Latitude</div>
                                <div class="popup-item-value">${boat.position.latitude.toFixed(6)}°</div>
                            </div>
                            <div class="popup-item">
                                <div class="popup-item-label">Longitude</div>
                                <div class="popup-item-value">${boat.position.longitude.toFixed(6)}°</div>
                            </div>
                            <div class="popup-item">
                                <div class="popup-item-label">Speed</div>
                                <div class="popup-item-value">${boat.position.speed?.toFixed(1) || '0'} kn</div>
                            </div>
                            <div class="popup-item">
                                <div class="popup-item-label">Heading</div>
                                <div class="popup-item-value">${boat.position.heading?.toFixed(0) || '0'}°</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="popup-section">
                        <div class="popup-section-title">Tilt</div>
                        <div class="popup-grid">
                            <div class="popup-item">
                                <div class="popup-item-label">Roll</div>
                                <div class="popup-item-value">${boat.tilt?.roll?.toFixed(1) || '0'}°</div>
                            </div>
                            <div class="popup-item">
                                <div class="popup-item-label">Pitch</div>
                                <div class="popup-item-value">${boat.tilt?.pitch?.toFixed(1) || '0'}°</div>
                            </div>
                        </div>
                        <div class="tilt-indicator ${tiltClass}" style="margin-top: 0.5rem;">
                            ${tiltText}
                        </div>
                    </div>
                    
                    <button class="btn-3d-view" onclick="openTiltModal()">
                        <span>📐</span> View 3D Tilt Animation
                    </button>
                </div>
            `;

            const marker = boatMarkers[boat.id];
            if (marker) {
                marker.bindPopup(popupContent, { maxWidth: 400 }).openPopup();
            }
        }

        function getTiltClass(severity) {
            switch (severity) {
                case 1: return 'tilt-warning';
                case 2: return 'tilt-danger';
                default: return 'tilt-safe';
            }
        }

        function getTiltText(severity) {
            switch (severity) {
                case 1: return '⚠️ Warning - Moderate tilt detected';
                case 2: return '🚨 Danger - Severe tilt!';
                default: return '✅ Safe - Normal operation';
            }
        }

        function updateStats(boats) {
            const total = boats.length;
            const online = boats.filter(b => b.position).length;
            const alerts = boats.filter(b => b.tilt?.severity >= 1).length;

            document.getElementById('total-boats').textContent = total;
            document.getElementById('online-boats').textContent = online;
            document.getElementById('alerts-count').textContent = alerts;
        }

        function hideLoading() {
            document.getElementById('loading').classList.add('hidden');
        }

        // 3D Tilt Modal Functions
        function openTiltModal() {
            if (!currentBoatData) return;

            document.getElementById('modal-boat-name').textContent = currentBoatData.name;
            document.getElementById('tilt-modal').classList.add('active');

            updateTiltDisplay();
            init3DScene();
        }

        function closeModal() {
            document.getElementById('tilt-modal').classList.remove('active');

            if (animationFrameId) {
                cancelAnimationFrame(animationFrameId);
            }

            const container = document.getElementById('canvas-container');
            container.innerHTML = '';
        }

        function updateTiltDisplay() {
            if (!currentBoatData?.tilt) return;

            document.getElementById('modal-roll').textContent = `${currentBoatData.tilt.roll?.toFixed(1) || 0}°`;
            document.getElementById('modal-pitch').textContent = `${currentBoatData.tilt.pitch?.toFixed(1) || 0}°`;
            document.getElementById('modal-yaw').textContent = `${currentBoatData.tilt.yaw?.toFixed(1) || 0}°`;
        }

        function init3DScene() {
            const container = document.getElementById('canvas-container');
            const width = container.clientWidth;
            const height = container.clientHeight;

            // Create scene
            scene = new THREE.Scene();
            scene.background = new THREE.Color(0x1a1a2e);

            // Create camera
            camera = new THREE.PerspectiveCamera(50, width / height, 0.1, 1000);
            camera.position.set(5, 3, 5);
            camera.lookAt(0, 0, 0);

            // Create renderer
            renderer = new THREE.WebGLRenderer({ antialias: true });
            renderer.setSize(width, height);
            renderer.setPixelRatio(window.devicePixelRatio);
            container.appendChild(renderer.domElement);

            // Add lights
            const ambientLight = new THREE.AmbientLight(0x404040, 0.5);
            scene.add(ambientLight);

            const directionalLight = new THREE.DirectionalLight(0xffffff, 1);
            directionalLight.position.set(5, 10, 5);
            scene.add(directionalLight);

            // Create grid
            const gridHelper = new THREE.GridHelper(10, 10, 0x444444, 0x222222);
            scene.add(gridHelper);

            // Create axes helper
            const axesHelper = new THREE.AxesHelper(3);
            scene.add(axesHelper);

            // Create boat model (simple hull shape)
            // Create realistic boat model
            const boatGeometry = new THREE.Group();

            // 1. Hull (Lambung Kapal)
            const hullShape = new THREE.Shape();
            // Start from back (stern)
            hullShape.moveTo(-1.2, -0.6);
            hullShape.lineTo(0.5, -0.7); // Slightly wider middle
            hullShape.quadraticCurveTo(1.8, -0.2, 2.0, 0); // Bow (front) curve right
            hullShape.quadraticCurveTo(1.8, 0.2, 0.5, 0.7); // Bow (front) curve left
            hullShape.lineTo(-1.2, 0.6); // Stern left
            hullShape.lineTo(-1.2, -0.6); // Close shape

            const hullSettings = {
                depth: 0.8,
                bevelEnabled: true,
                bevelThickness: 0.1,
                bevelSize: 0.1,
                bevelSegments: 3
            };
            const hullGeo = new THREE.ExtrudeGeometry(hullShape, hullSettings);
            const hullMat = new THREE.MeshPhongMaterial({
                color: 0x3b82f6, // Blue hull
                shininess: 30
            });
            const hull = new THREE.Mesh(hullGeo, hullMat);
            hull.rotation.x = -Math.PI / 2;
            hull.position.y = 0.4;
            hull.castShadow = true;
            hull.receiveShadow = true;
            boatGeometry.add(hull);

            // 2. Deck (Lantai Atas)
            const deckGeo = new THREE.BoxGeometry(3.0, 0.1, 1.3);
            const deckMat = new THREE.MeshPhongMaterial({ color: 0xa8a29e }); // Wood/Grey
            const deck = new THREE.Mesh(deckGeo, deckMat);
            deck.position.set(0.3, 0.8, 0);
            deck.castShadow = true;
            deck.receiveShadow = true;
            // Slightly smaller than hull bounds approx, handled by placement
            // Actually let's just use the hull top as deck, but adding a separate piece adds detail

            // 3. Cabin (Ruang Kemudi)
            const cabinGeo = new THREE.BoxGeometry(1.0, 0.8, 0.9);
            const cabinMat = new THREE.MeshPhongMaterial({ color: 0xffffff }); // White
            const cabin = new THREE.Mesh(cabinGeo, cabinMat);
            cabin.position.set(-0.2, 1.2, 0);
            cabin.castShadow = true;
            cabin.receiveShadow = true;
            boatGeometry.add(cabin);

            // 4. Cabin Roof (Atap)
            const roofGeo = new THREE.BoxGeometry(1.2, 0.1, 1.1);
            const roofMat = new THREE.MeshPhongMaterial({ color: 0xea580c }); // Orange/Red Roof
            const roof = new THREE.Mesh(roofGeo, roofMat);
            roof.position.set(-0.2, 1.65, 0);
            roof.castShadow = true;
            boatGeometry.add(roof);

            // 5. Windows (Jendela - visual only, black boxes)
            const windowGeo = new THREE.BoxGeometry(0.85, 0.3, 0.95);
            const windowMat = new THREE.MeshPhongMaterial({ color: 0x1e293b }); // Dark
            const windows = new THREE.Mesh(windowGeo, windowMat);
            windows.position.set(-0.2, 1.3, 0);
            boatGeometry.add(windows);

            // 6. Mast/Exhaust (Tiang)
            const mastGeo = new THREE.CylinderGeometry(0.05, 0.05, 1.5);
            const mastMat = new THREE.MeshPhongMaterial({ color: 0x64748b });
            const mast = new THREE.Mesh(mastGeo, mastMat);
            mast.position.set(0.1, 2.0, 0);
            mast.castShadow = true;
            boatGeometry.add(mast);

            boatMesh = boatGeometry;
            // Center the boat visually
            boatMesh.position.x = -0.5;
            scene.add(boatMesh);

            // Create water plane with wave effect
            const waterGeometry = new THREE.PlaneGeometry(20, 20, 50, 50);
            const waterMaterial = new THREE.MeshPhongMaterial({
                color: 0x0066aa,
                transparent: true,
                opacity: 0.6,
                flatShading: true
            });
            const water = new THREE.Mesh(waterGeometry, waterMaterial);
            water.rotation.x = -Math.PI / 2;
            water.position.y = -0.1;
            scene.add(water);

            // Animation
            animate();
        }

        function animate() {
            animationFrameId = requestAnimationFrame(animate);

            if (boatMesh && currentBoatData?.tilt) {
                // Convert degrees to radians
                const targetRoll = THREE.MathUtils.degToRad(currentBoatData.tilt.roll || 0);
                const targetPitch = THREE.MathUtils.degToRad(currentBoatData.tilt.pitch || 0);
                const targetYaw = THREE.MathUtils.degToRad(currentBoatData.tilt.yaw || 0);

                // Smooth interpolation
                boatMesh.rotation.z = THREE.MathUtils.lerp(boatMesh.rotation.z, targetRoll, 0.05);
                boatMesh.rotation.x = THREE.MathUtils.lerp(boatMesh.rotation.x, targetPitch, 0.05);
                boatMesh.rotation.y = THREE.MathUtils.lerp(boatMesh.rotation.y, targetYaw, 0.05);

                // Add subtle floating animation
                boatMesh.position.y = Math.sin(Date.now() * 0.002) * 0.1;
            }

            renderer.render(scene, camera);
        }

        // Handle window resize
        window.addEventListener('resize', () => {
            if (map) {
                map.invalidateSize();
            }

            if (renderer) {
                const container = document.getElementById('canvas-container');
                const width = container.clientWidth;
                const height = container.clientHeight;

                camera.aspect = width / height;
                camera.updateProjectionMatrix();
                renderer.setSize(width, height);
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Close modal on overlay click
        document.getElementById('tilt-modal').addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-overlay')) {
                closeModal();
            }
        });

        // Stability Calculator Functions
        function calculateStability() {
            // Get input values
            const draft = parseFloat(document.getElementById('input-draft').value) || 0;
            const width = parseFloat(document.getElementById('input-width').value) || 0;
            const displacement = parseFloat(document.getElementById('input-displacement').value) || 0;
            const load = parseFloat(document.getElementById('input-load').value) || 0;

            // Get current roll angle (sudut X) from tilt data
            const rollAngle = currentBoatData?.tilt?.roll || 0;

            // Calculate stability parameters
            // KB = Tinggi titik apung dari lunas (53% dari draft)
            const KB = draft * 0.53;

            // BM = Jari-jari metasentris
            const BM = draft > 0 ? (width * width) / (10 * draft) : 0;

            // KM = Tinggi metasentrum dari lunas
            const KM = KB + BM;

            // GZ = Lengan penegak (righting arm)
            const GZ = displacement > 0 ? (load * draft) / displacement : 0;

            // GM = Tinggi metasentris (metacentric height)
            // GM = GZ / tan(roll angle in radians)
            const rollRad = rollAngle * Math.PI / 180;
            const GM = Math.abs(rollRad) > 0.001 ? GZ / Math.tan(rollRad) : 0;

            // KG = Tinggi titik berat dari lunas
            const KG = KM - GM;

            // RM = Momen penegak (righting moment)
            const RM = load * draft;

            // Update display
            document.getElementById('result-kb').innerHTML = `${KB.toFixed(3)}<span class="result-unit">m</span>`;
            document.getElementById('result-bm').innerHTML = `${BM.toFixed(3)}<span class="result-unit">m</span>`;
            document.getElementById('result-km').innerHTML = `${KM.toFixed(3)}<span class="result-unit">m</span>`;
            document.getElementById('result-gz').innerHTML = `${GZ.toFixed(3)}<span class="result-unit">m</span>`;
            document.getElementById('result-gm').innerHTML = `${GM.toFixed(3)}<span class="result-unit">m</span>`;
            document.getElementById('result-kg').innerHTML = `${KG.toFixed(3)}<span class="result-unit">m</span>`;
            document.getElementById('result-rm').innerHTML = `${RM.toFixed(3)}<span class="result-unit">kN·m</span>`;
        }

        // Auto-calculate when modal opens
        const originalOpenTiltModal = openTiltModal;
        openTiltModal = function () {
            originalOpenTiltModal();
            // Trigger initial calculation after a short delay to ensure DOM is ready
            setTimeout(() => {
                calculateStability();
            }, 100);
        };

        // Auto-recalculate when tilt data updates
        const originalUpdateTiltDisplay = updateTiltDisplay;
        updateTiltDisplay = function () {
            originalUpdateTiltDisplay();
            // Auto-recalculate stability with new tilt angle
            if (document.getElementById('tilt-modal').classList.contains('active')) {
                calculateStability();
            }
        };
    </script>
</body>

</html>