/**
 * BahariGIS — Client Script (Leaflet Map, Per-Point Mapping, Filter, Search, Details)
 * WebGIS Wisata Bahari Kabupaten Pamekasan, Madura
 * Menangani kebutuhan KF-01, KF-02, KF-03, KF-04, KF-05, KF-06
 */

document.addEventListener('DOMContentLoaded', function () {
    let map = null;
    let markersLayer = null;
    let currentData = [];
    let activeCategory = 0;
    let activeZone = 'all';
    let baseLayers = {};
    let markerInstances = {}; // Menyimpan referensi marker berdasarkan id_wisata
    let userLocationMarker = null;
    let routePolylineLayer = null;
    let routeWaypointMarkers = null;
    let currentUserCoords = null; // [lat, lng]

    // Titik pusat Kabupaten Pamekasan & Arek Lancor (Pusat Kota Pamekasan)
    const PAMEKASAN_CENTER = [-7.1550, 113.5200];
    const PAMEKASAN_DEFAULT_ZOOM = 11;
    const AREK_LANCOR_COORDS = [-7.1607, 113.4816]; // Monumen Arek Lancor Pamekasan

    // 1. Inisialisasi Peta Leaflet (KF-01, KF-05)
    function initMap() {
        const mapContainer = document.getElementById('mapWisata');
        if (!mapContainer) return;

        map = L.map('mapWisata', {
            center: PAMEKASAN_CENTER,
            zoom: PAMEKASAN_DEFAULT_ZOOM,
            zoomControl: false,
            minZoom: 9,
            maxZoom: 19
        });

        // Kontrol Zoom di sudut kanan bawah
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        // Tile Provider 1: Google Satellite Hybrid (Citra Satelit Resolusi Tinggi + Label Jalan)
        const satelliteHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Citra Satelit Google Maps'
        });

        // Tile Provider 2: Esri World Imagery (Foto Satelit Alami)
        const esriSatellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            maxNativeZoom: 18,
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar'
        });

        // Tile Provider 3: OpenStreetMap Standard (Peta Vektor / Jalan)
        const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        });

        // DEFAULT: Tampilkan Peta Satelit Langsung Saat Website Dibuka
        satelliteHybrid.addTo(map);

        baseLayers = {
            "Peta Satelit (Hybrid)": satelliteHybrid,
            "Peta Satelit (Esri)": esriSatellite,
            "Peta Standar (OSM)": osmStandard
        };

        // Polygon Delimitasi Wilayah Pesisir Kabupaten Pamekasan Madura
        addPamekasanCoastalPolygons();

        // Layer Group untuk Marker Wisata
        markersLayer = L.layerGroup().addTo(map);

        // Setup Event Tombol Kontrol Peta
        setupMapControls();

        // Setup Event Per-Titik Navigator Dropdown
        setupPointNavigator();

        // Muat Data Wisata dari API / Fallback Static
        loadWisataData();
    }

    // 2. Delimitasi Wilayah Pesisir Pamekasan (Selatan, Timur, Pantura)
    function addPamekasanCoastalPolygons() {
        if (!map) return;

        // Zona Pesisir Selatan (Pademawu, Tlanakan, Padelegan, Jumiang)
        const southCoast = L.polygon([
            [-7.2000, 113.4300],
            [-7.2250, 113.4380],
            [-7.2350, 113.5100],
            [-7.2420, 113.5350],
            [-7.2380, 113.5550],
            [-7.2280, 113.5550],
            [-7.2100, 113.5150],
            [-7.1950, 113.4600]
        ], {
            color: '#0284c7',
            weight: 2,
            dashArray: '6, 6',
            fillColor: '#38bdf8',
            fillOpacity: 0.12
        }).addTo(map);
        southCoast.bindTooltip('<b>Zona Pesisir Selatan Pamekasan</b><br><small>Kec. Pademawu & Tlanakan (Pantai Jumiang, The Legend, Branta)</small>', { sticky: true });

        // Zona Pesisir Timur (Larangan, Galis, Lembung, Talang Siring)
        const eastCoast = L.polygon([
            [-7.1250, 113.5750],
            [-7.1400, 113.5950],
            [-7.1750, 113.5850],
            [-7.1900, 113.5450],
            [-7.1650, 113.5450],
            [-7.1400, 113.5650]
        ], {
            color: '#059669',
            weight: 2,
            dashArray: '6, 6',
            fillColor: '#34d399',
            fillOpacity: 0.12
        }).addTo(map);
        eastCoast.bindTooltip('<b>Zona Pesisir Timur Pamekasan</b><br><small>Kec. Larangan & Galis (Pantai Talang Siring, Mangrove Lembung)</small>', { sticky: true });

        // Zona Pesisir Utara / Pantura (Pasean, Batu Kerbuy)
        const northCoast = L.polygon([
            [-6.8900, 113.5800],
            [-6.8950, 113.6200],
            [-6.9200, 113.6200],
            [-6.9150, 113.5750]
        ], {
            color: '#7c3aed',
            weight: 2,
            dashArray: '6, 6',
            fillColor: '#a78bfa',
            fillOpacity: 0.12
        }).addTo(map);
        northCoast.bindTooltip('<b>Zona Pesisir Utara (Pantura) Pamekasan</b><br><small>Kec. Pasean (Pantai Batu Kerbuy & Laut Jawa)</small>', { sticky: true });
    }

    // 3. Setup Tombol Kontrol Peta
    function setupMapControls() {
        const btnLayerSat = document.getElementById('btnLayerSatellite');
        const btnLayerStr = document.getElementById('btnLayerStreet');
        const btnTileLegacy = document.getElementById('btnToggleSatellite');
        const statusText = document.getElementById('mapStatusText');

        let currentLayer = 'satellite';

        function switchLayer(layerType) {
            if (layerType === 'satellite') {
                if (map.hasLayer(baseLayers["Peta Standar (OSM)"])) {
                    map.removeLayer(baseLayers["Peta Standar (OSM)"]);
                }
                if (!map.hasLayer(baseLayers["Peta Satelit (Hybrid)"])) {
                    baseLayers["Peta Satelit (Hybrid)"].addTo(map);
                }
                if (btnLayerSat) btnLayerSat.classList.add('active');
                if (btnLayerStr) btnLayerStr.classList.remove('active');
                if (statusText) statusText.textContent = 'Mode Citra Satelit Aktif — Wisata Bahari Kab. Pamekasan';
                currentLayer = 'satellite';
            } else {
                if (map.hasLayer(baseLayers["Peta Satelit (Hybrid)"])) {
                    map.removeLayer(baseLayers["Peta Satelit (Hybrid)"]);
                }
                if (!map.hasLayer(baseLayers["Peta Standar (OSM)"])) {
                    baseLayers["Peta Standar (OSM)"].addTo(map);
                }
                if (btnLayerSat) btnLayerSat.classList.remove('active');
                if (btnLayerStr) btnLayerStr.classList.add('active');
                if (statusText) statusText.textContent = 'Mode Peta Jalan Standar — Wisata Bahari Kab. Pamekasan';
                currentLayer = 'street';
            }
        }

        if (btnLayerSat) btnLayerSat.addEventListener('click', () => switchLayer('satellite'));
        if (btnLayerStr) btnLayerStr.addEventListener('click', () => switchLayer('street'));
        if (btnTileLegacy) btnTileLegacy.addEventListener('click', () => switchLayer(currentLayer === 'satellite' ? 'street' : 'satellite'));

        // Deteksi Lokasi Pengguna & Hitung Titik Terdekat
        const btnLocate = document.getElementById('btnLocateUser');
        if (btnLocate) {
            btnLocate.addEventListener('click', function () {
                locateUserAndFindNearest();
            });
        }

        // Reset Tampilan Peta Kabupaten Pamekasan
        const btnResetMap = document.getElementById('btnResetMap');
        if (btnResetMap) {
            btnResetMap.addEventListener('click', function () {
                resetMapView();
            });
        }
    }

    // 4. Per-Titik Navigator Dropdown Setup & Route Module Init
    function setupPointNavigator() {
        const selectTitik = document.getElementById('selectTitikLokasi');
        if (!selectTitik) return;

        selectTitik.addEventListener('change', function () {
            const selectedId = parseInt(this.value);
            if (selectedId > 0) {
                window.focusWisataPoint(selectedId);
            } else {
                resetMapView();
            }
        });

        // Tombol Siklus Titik Sebelumnya / Berikutnya
        const btnPrev = document.getElementById('btnPrevSpot');
        const btnNext = document.getElementById('btnNextSpot');
        if (btnPrev) {
            btnPrev.addEventListener('click', function () {
                cycleWisataSpot(-1);
            });
        }
        if (btnNext) {
            btnNext.addEventListener('click', function () {
                cycleWisataSpot(1);
            });
        }

        // Zone filter buttons (Peta)
        document.querySelectorAll('.zone-pill-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.zone-pill-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeZone = this.getAttribute('data-zone') || 'all';
                activeCategory = 0; // Reset kategori per wilayah agar semua spot pada zona tersebut tampil
                document.querySelectorAll('.category-pill').forEach(p => {
                    p.classList.toggle('active', (parseInt(p.getAttribute('data-category')) || 0) === 0);
                });
                filterDataByZoneAndCategory();
            });
        });

        // Inisialisasi Navigasi Tab Zonasi Wilayah di Katalog Kartu
        setupCatalogZoneNav();

        // Inisialisasi Modul Rute Jalan Raya
        setupRouteNavigationModule();
    }

    function cycleWisataSpot(step) {
        const selectTitik = document.getElementById('selectTitikLokasi');
        if (!selectTitik) return;

        const options = Array.from(selectTitik.querySelectorAll('option')).filter(o => parseInt(o.value) > 0);
        if (options.length === 0) return;

        const currentVal = parseInt(selectTitik.value) || 0;
        let currentIndex = options.findIndex(o => parseInt(o.value) === currentVal);

        if (currentIndex === -1) {
            currentIndex = step > 0 ? 0 : options.length - 1;
        } else {
            currentIndex = (currentIndex + step + options.length) % options.length;
        }

        const targetId = parseInt(options[currentIndex].value);
        selectTitik.value = targetId;
        window.focusWisataPoint(targetId);
    }

    function populatePointDropdown(items) {
        const selectTitik = document.getElementById('selectTitikLokasi');
        if (!selectTitik) return;

        let html = '<option value="0">📍 Pilih Titik Lokasi Wisata Bahari Pamekasan (' + items.length + ' Spot)...</option>';

        // Kelompokkan berdasarkan zona wilayah
        const groups = {
            '🌊 Pesisir Selatan — Pademawu & Tlanakan': [],
            '🌿 Pesisir Timur — Larangan & Galis': [],
            '🪨 Pantura — Pasean': []
        };

        items.forEach(item => {
            const wil = (item.wilayah || '').toLowerCase();
            const alamat = (item.alamat || '').toLowerCase();
            if (wil.includes('pantura') || alamat.includes('pasean') || item.id_kategori == 3) {
                groups['🪨 Pantura — Pasean'].push(item);
            } else if (wil.includes('timur') || alamat.includes('larangan') || alamat.includes('galis')) {
                groups['🌿 Pesisir Timur — Larangan & Galis'].push(item);
            } else {
                groups['🌊 Pesisir Selatan — Pademawu & Tlanakan'].push(item);
            }
        });

        let counter = 1;
        for (const [zoneName, spotList] of Object.entries(groups)) {
            if (spotList.length > 0) {
                html += `<optgroup label="${zoneName} (${spotList.length} Titik)">`;
                spotList.forEach(spot => {
                    html += `<option value="${spot.id_wisata}">${counter++}. ${spot.nama_wisata}</option>`;
                });
                html += `</optgroup>`;
            }
        }

        selectTitik.innerHTML = html;

        // Isi juga daftar destinasi pada panel panduan rute
        populateRouteSelectors(items);
    }

    // -------------------------------------------------------------
    // MODUL PANDUAN RUTE JALAN RAYA WISATA BAHARI PAMEKASAN
    // -------------------------------------------------------------
    function setupRouteNavigationModule() {
        const btnToggleRoute = document.getElementById('btnToggleRoutePanel');
        const btnCloseRoute = document.getElementById('btnCloseRoutePanel');
        const routeOverlay = document.getElementById('routeNavOverlay');
        const btnCalculate = document.getElementById('btnCalculateRoute');
        const btnClear = document.getElementById('btnClearRoute');

        if (btnToggleRoute && routeOverlay) {
            btnToggleRoute.addEventListener('click', function () {
                routeOverlay.classList.toggle('d-none');
            });
        }

        if (btnCloseRoute && routeOverlay) {
            btnCloseRoute.addEventListener('click', function () {
                routeOverlay.classList.add('d-none');
            });
        }

        if (btnCalculate) {
            btnCalculate.addEventListener('click', function () {
                executeSelectedRoute();
            });
        }

        if (btnClear) {
            btnClear.addEventListener('click', function () {
                clearRouteLayer();
            });
        }
    }

    function populateRouteSelectors(items) {
        const destSelect = document.getElementById('selectRouteDestination');
        const originSelect = document.getElementById('selectRouteOrigin');
        if (!destSelect) return;

        let destHtml = '<option value="">-- Pilih Destinasi Wisata Bahari --</option>';
        items.forEach(w => {
            destHtml += `<option value="${w.id_wisata}">${w.nama_wisata} (${w.wilayah || 'Pamekasan'})</option>`;
        });
        destSelect.innerHTML = destHtml;

        if (originSelect) {
            let optGroup = originSelect.querySelector('optgroup');
            if (!optGroup) {
                optGroup = document.createElement('optgroup');
                optGroup.label = 'Atau Berangkat dari Titik Wisata Bahari:';
                originSelect.appendChild(optGroup);
            }
            let originSpotsHtml = '';
            items.forEach(w => {
                originSpotsHtml += `<option value="spot_${w.id_wisata}">${w.nama_wisata}</option>`;
            });
            optGroup.innerHTML = originSpotsHtml;
        }
    }

    function executeSelectedRoute() {
        const originSelect = document.getElementById('selectRouteOrigin');
        const destSelect = document.getElementById('selectRouteDestination');
        if (!originSelect || !destSelect) return;

        const destId = parseInt(destSelect.value);
        if (!destId) {
            alert('Silakan pilih destinasi tujuan wisata bahari terlebih dahulu.');
            return;
        }

        const allItems = window.masterWisataData || currentData || [];
        const destItem = allItems.find(w => w.id_wisata == destId);
        if (!destItem || !destItem.latitude || !destItem.longitude) {
            alert('Koordinat destinasi tidak valid.');
            return;
        }

        const originVal = originSelect.value;
        if (originVal === 'gps') {
            if (currentUserCoords) {
                drawRoadRouteBetweenPoints(
                    currentUserCoords[0], currentUserCoords[1],
                    destItem.latitude, destItem.longitude,
                    'Lokasi Anda Saat Ini (GPS)', destItem.nama_wisata
                );
            } else if (navigator.geolocation) {
                const btnCalc = document.getElementById('btnCalculateRoute');
                if (btnCalc) btnCalc.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mendeteksi GPS...';
                navigator.geolocation.getCurrentPosition(
                    function (pos) {
                        currentUserCoords = [pos.coords.latitude, pos.coords.longitude];
                        drawRoadRouteBetweenPoints(
                            currentUserCoords[0], currentUserCoords[1],
                            destItem.latitude, destItem.longitude,
                            'Lokasi Anda Saat Ini (GPS)', destItem.nama_wisata
                        );
                    },
                    function () {
                        // Fallback ke Arek Lancor jika GPS ditolak/gagal
                        alert('Akses GPS tidak tersedia. Rute diarahkan dari Pusat Kota Pamekasan (Arek Lancor).');
                        drawRoadRouteBetweenPoints(
                            AREK_LANCOR_COORDS[0], AREK_LANCOR_COORDS[1],
                            destItem.latitude, destItem.longitude,
                            'Pusat Kota Pamekasan (Arek Lancor)', destItem.nama_wisata
                        );
                    },
                    { enableHighAccuracy: true, timeout: 6000 }
                );
            } else {
                drawRoadRouteBetweenPoints(
                    AREK_LANCOR_COORDS[0], AREK_LANCOR_COORDS[1],
                    destItem.latitude, destItem.longitude,
                    'Pusat Kota Pamekasan (Arek Lancor)', destItem.nama_wisata
                );
            }
        } else if (originVal.startsWith('spot_')) {
            const originSpotId = parseInt(originVal.replace('spot_', ''));
            const originItem = allItems.find(w => w.id_wisata == originSpotId);
            if (!originItem) {
                alert('Titik asal wisata tidak ditemukan.');
                return;
            }
            drawRoadRouteBetweenPoints(
                originItem.latitude, originItem.longitude,
                destItem.latitude, destItem.longitude,
                originItem.nama_wisata, destItem.nama_wisata
            );
        } else {
            // Default: Arek Lancor / Alun-alun
            drawRoadRouteBetweenPoints(
                AREK_LANCOR_COORDS[0], AREK_LANCOR_COORDS[1],
                destItem.latitude, destItem.longitude,
                'Pusat Kota Pamekasan (Arek Lancor)', destItem.nama_wisata
            );
        }
    }

    function clearRouteLayer() {
        if (routePolylineLayer && map) {
            map.removeLayer(routePolylineLayer);
            routePolylineLayer = null;
        }
        if (routeWaypointMarkers && map) {
            map.removeLayer(routeWaypointMarkers);
            routeWaypointMarkers = null;
        }
        const resultBox = document.getElementById('routeResultBox');
        if (resultBox) resultBox.classList.add('d-none');
    }

    function drawRoadRouteBetweenPoints(startLat, startLng, destLat, destLng, startLabel, destLabel) {
        clearRouteLayer();

        const btnCalc = document.getElementById('btnCalculateRoute');
        if (btnCalc) btnCalc.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengkalkulasi Rute...';

        // Panggil OSRM API Driving Service (Jalan Raya)
        const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${startLng},${startLat};${destLng},${destLat}?overview=full&geometries=geojson`;

        fetch(osrmUrl)
            .then(res => res.json())
            .then(data => {
                if (btnCalc) btnCalc.innerHTML = '<i class="bi bi-play-circle-fill me-1"></i> Tampilkan Rute Jalan';

                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    const route = data.routes[0];
                    renderGeoJsonRoute(route.geometry.coordinates, route.distance, route.duration, startLat, startLng, destLat, destLng, startLabel, destLabel);
                } else {
                    renderFallbackRoute(startLat, startLng, destLat, destLng, startLabel, destLabel);
                }
            })
            .catch(err => {
                console.warn('OSRM routing API fallback:', err);
                if (btnCalc) btnCalc.innerHTML = '<i class="bi bi-play-circle-fill me-1"></i> Tampilkan Rute Jalan';
                renderFallbackRoute(startLat, startLng, destLat, destLng, startLabel, destLabel);
            });
    }

    function renderGeoJsonRoute(coords, distanceMeters, durationSecs, startLat, startLng, destLat, destLng, startLabel, destLabel) {
        if (!map) return;

        // Ubah urutan [lng, lat] GeoJSON ke [lat, lng] Leaflet
        const latlngs = coords.map(c => [c[1], c[0]]);

        const outerGlow = L.polyline(latlngs, {
            color: '#0369a1',
            weight: 7,
            opacity: 0.75,
            lineCap: 'round',
            lineJoin: 'round'
        });

        const innerLine = L.polyline(latlngs, {
            color: '#38bdf8',
            weight: 3.5,
            opacity: 1,
            lineCap: 'round',
            lineJoin: 'round'
        });

        routePolylineLayer = L.featureGroup([outerGlow, innerLine]).addTo(map);

        addWaypointMarkers(startLat, startLng, destLat, destLng, startLabel, destLabel);

        const distKm = (distanceMeters / 1000).toFixed(1);
        const durMin = Math.max(1, Math.round(durationSecs / 60));

        showRouteResultInfo(distKm, durMin, startLat, startLng, destLat, destLng, startLabel, destLabel);

        map.fitBounds(routePolylineLayer.getBounds().pad(0.18), { maxZoom: 15 });
    }

    function renderFallbackRoute(startLat, startLng, destLat, destLng, startLabel, destLabel) {
        if (!map) return;

        const distKm = calculateDistance(startLat, startLng, destLat, destLng);
        // Estimasi kecepatan berkendara rata-rata 40 km/jam di jalur pantai
        const durMin = Math.max(1, Math.round((distKm / 40) * 60));

        const polyline = L.polyline([
            [startLat, startLng],
            [destLat, destLng]
        ], {
            color: '#0284c7',
            weight: 4,
            dashArray: '8, 8',
            opacity: 0.9
        });

        routePolylineLayer = L.featureGroup([polyline]).addTo(map);

        addWaypointMarkers(startLat, startLng, destLat, destLng, startLabel, destLabel);

        showRouteResultInfo(distKm.toFixed(1), durMin, startLat, startLng, destLat, destLng, startLabel, destLabel);

        map.fitBounds(routePolylineLayer.getBounds().pad(0.2), { maxZoom: 15 });
    }

    function addWaypointMarkers(startLat, startLng, destLat, destLng, startLabel, destLabel) {
        if (!map) return;

        const startPinHtml = `
            <div style="background: #10b981; color: white; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white; box-shadow: 0 3px 8px rgba(0,0,0,0.3); font-size: 13px;">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
        `;
        const destPinHtml = `
            <div style="background: #ef4444; color: white; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white; box-shadow: 0 3px 8px rgba(0,0,0,0.3); font-size: 14px;">
                <i class="bi bi-flag-fill"></i>
            </div>
        `;

        const startMarker = L.marker([startLat, startLng], {
            icon: L.divIcon({ html: startPinHtml, className: 'start-route-pin', iconSize: [28, 28], iconAnchor: [14, 28] })
        }).bindPopup(`<b>Titik Awal:</b><br>${startLabel}`);

        const destMarker = L.marker([destLat, destLng], {
            icon: L.divIcon({ html: destPinHtml, className: 'dest-route-pin', iconSize: [30, 30], iconAnchor: [15, 30] })
        }).bindPopup(`<b>Destinasi Tujuan:</b><br>${destLabel}`);

        routeWaypointMarkers = L.featureGroup([startMarker, destMarker]).addTo(map);
    }

    function showRouteResultInfo(distKm, durMin, startLat, startLng, destLat, destLng, startLabel, destLabel) {
        const resultBox = document.getElementById('routeResultBox');
        const distBadge = document.getElementById('routeDistanceBadge');
        const durBadge = document.getElementById('routeDurationBadge');
        const summaryText = document.getElementById('routeSummaryText');
        const btnGmaps = document.getElementById('btnExternalGmapsRoute');

        if (distBadge) distBadge.innerHTML = `<i class="bi bi-speedometer2 me-1"></i>${distKm} km`;
        if (durBadge) durBadge.innerHTML = `<i class="bi bi-clock-history me-1"></i>${durMin} Menit (Mobil/Motor)`;
        if (summaryText) summaryText.innerHTML = `Rute dari <strong>${startLabel}</strong> menuju <strong>${destLabel}</strong>`;

        if (btnGmaps) {
            btnGmaps.href = `https://www.google.com/maps/dir/?api=1&origin=${startLat},${startLng}&destination=${destLat},${destLng}&travelmode=driving`;
        }

        if (resultBox) resultBox.classList.remove('d-none');
    }

    // 1-Klik Rute Langsung dari Popup Marker
    window.calculateDirectRouteTo = function (idWisata) {
        const allItems = window.masterWisataData || currentData || [];
        const item = allItems.find(w => w.id_wisata == idWisata);
        if (!item || !item.latitude || !item.longitude) return;

        // Buka panel rute
        const routeOverlay = document.getElementById('routeNavOverlay');
        if (routeOverlay) routeOverlay.classList.remove('d-none');

        // Pilih destinasi di select
        const destSelect = document.getElementById('selectRouteDestination');
        if (destSelect) destSelect.value = idWisata;

        // Hitung rute langsung
        executeSelectedRoute();
    };

    // 1-Klik Preset Tur Wisata Bahari Pamekasan
    window.loadPresetTourRoute = function (zone) {
        clearRouteLayer();
        const allItems = window.masterWisataData || currentData || [];

        let waypoints = [];
        let tourTitle = '';

        if (zone === 'selatan') {
            tourTitle = 'Jelajah Pesisir Selatan Pamekasan';
            waypoints = [
                { name: 'Pusat Kota Pamekasan (Arek Lancor)', lat: AREK_LANCOR_COORDS[0], lng: AREK_LANCOR_COORDS[1] },
                { name: 'Pantai & Dermaga Branta', lat: -7.2172680, lng: 113.4378290 },
                { name: 'Eduwisata Garam Bunder', lat: -7.2052000, lng: 113.5186000 },
                { name: 'Pantai The Legend Padelegan', lat: -7.2389322, lng: 113.5307488 },
                { name: 'Pantai Jumiang', lat: -7.2335225, lng: 113.5492742 }
            ];
        } else if (zone === 'timur') {
            tourTitle = 'Jelajah Pesisir Timur Pamekasan';
            waypoints = [
                { name: 'Pusat Kota Pamekasan (Arek Lancor)', lat: AREK_LANCOR_COORDS[0], lng: AREK_LANCOR_COORDS[1] },
                { name: 'Ekowisata Mangrove Lembung', lat: -7.1650476, lng: 113.5737476 },
                { name: 'Pantai Talang Siring', lat: -7.1384095, lng: 113.5894057 }
            ];
        } else if (zone === 'pantura') {
            tourTitle = 'Ekspedisi Pantura Madura';
            waypoints = [
                { name: 'Pusat Kota Pamekasan (Arek Lancor)', lat: AREK_LANCOR_COORDS[0], lng: AREK_LANCOR_COORDS[1] },
                { name: 'Pantai Batu Kerbuy Pantura', lat: -6.9005700, lng: 113.5995100 }
            ];
        }

        // Buka panel rute
        const routeOverlay = document.getElementById('routeNavOverlay');
        if (routeOverlay) routeOverlay.classList.remove('d-none');

        // Bentuk koordinat OSRM
        const coordsStr = waypoints.map(w => `${w.lng},${w.lat}`).join(';');
        const osrmTourUrl = `https://router.project-osrm.org/route/v1/driving/${coordsStr}?overview=full&geometries=geojson`;

        fetch(osrmTourUrl)
            .then(res => res.json())
            .then(data => {
                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    const route = data.routes[0];
                    const latlngs = route.geometry.coordinates.map(c => [c[1], c[0]]);
                    
                    const outerGlow = L.polyline(latlngs, { color: '#0369a1', weight: 8, opacity: 0.75, lineCap: 'round', lineJoin: 'round' });
                    const innerLine = L.polyline(latlngs, { color: '#38bdf8', weight: 4, opacity: 1, lineCap: 'round', lineJoin: 'round' });
                    routePolylineLayer = L.featureGroup([outerGlow, innerLine]).addTo(map);

                    // Beri penanda untuk setiap perhentian tur
                    const markers = [];
                    waypoints.forEach((wp, idx) => {
                        const mHtml = `
                            <div style="background: ${idx === 0 ? '#10b981' : (idx === waypoints.length-1 ? '#ef4444' : '#0284c7')}; color: white; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white; box-shadow: 0 3px 8px rgba(0,0,0,0.3); font-size: 12px;">
                                ${idx + 1}
                            </div>
                        `;
                        const m = L.marker([wp.lat, wp.lng], {
                            icon: L.divIcon({ html: mHtml, className: 'tour-stop-pin', iconSize: [28, 28], iconAnchor: [14, 14] })
                        }).bindPopup(`<b>Stop ${idx + 1}:</b><br>${wp.name}`);
                        markers.push(m);
                    });
                    routeWaypointMarkers = L.featureGroup(markers).addTo(map);

                    const distKm = (route.distance / 1000).toFixed(1);
                    const durMin = Math.round(route.duration / 60);

                    showRouteResultInfo(distKm, durMin, waypoints[0].lat, waypoints[0].lng, waypoints[waypoints.length-1].lat, waypoints[waypoints.length-1].lng, waypoints[0].name, `${tourTitle} (${waypoints.length} Titik)`);
                    map.fitBounds(routePolylineLayer.getBounds().pad(0.18));
                }
            })
            .catch(() => {
                // Fallback jika offline
                const latlngs = waypoints.map(w => [w.lat, w.lng]);
                const poly = L.polyline(latlngs, { color: '#0284c7', weight: 4, dashArray: '6, 6' });
                routePolylineLayer = L.featureGroup([poly]).addTo(map);
                map.fitBounds(routePolylineLayer.getBounds().pad(0.2));
            });
    };

    function resetMapView() {
        if (!map) return;
        if (markersLayer && markersLayer.getLayers().length > 0) {
            const group = L.featureGroup(markersLayer.getLayers());
            map.fitBounds(group.getBounds().pad(0.12), { maxZoom: 14 });
        } else {
            map.flyTo(PAMEKASAN_CENTER, PAMEKASAN_DEFAULT_ZOOM, { duration: 1.2 });
        }

        const selectTitik = document.getElementById('selectTitikLokasi');
        if (selectTitik) selectTitik.value = '0';
    }

    // 5. Fungsi Fokus Per-Titik Wisata
    window.focusWisataPoint = function (id) {
        if (!map) return;

        const allItems = window.masterWisataData || currentData || [];
        const item = allItems.find(w => w.id_wisata == id);
        if (!item || !item.latitude || !item.longitude) return;

        // FlyTo langsung ke koordinat titik presisi
        map.flyTo([item.latitude, item.longitude], 16, {
            duration: 1.4,
            easeLinearity: 0.25
        });

        // Buka popup marker yang sesuai
        const marker = markerInstances[item.id_wisata];
        if (marker) {
            setTimeout(() => {
                marker.openPopup();
            }, 600);
        }

        // Update dropdown bila belum terpilih
        const selectTitik = document.getElementById('selectTitikLokasi');
        if (selectTitik && selectTitik.value != id) {
            selectTitik.value = id;
        }

        // Update status text
        const statusText = document.getElementById('mapStatusText');
        if (statusText) {
            statusText.innerHTML = `Fokus Titik: <strong>${item.nama_wisata}</strong> (${item.latitude}, ${item.longitude})`;
        }
    };

    window.focusWisataOnMap = function (lat, lng) {
        if (!map) return;
        map.flyTo([lat, lng], 16, { duration: 1.2 });
        const mapEl = document.getElementById('mapWisata');
        if (mapEl) {
            mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    };

    // 6. Deteksi Lokasi Pengguna & Titik Wisata Terdekat (Haversine Formula)
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Radius Bumi dalam km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = 
            Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
            Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c; // Jarak dalam kilometer
    }

    function locateUserAndFindNearest() {
        const btnLocate = document.getElementById('btnLocateUser');
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung layanan Geolocation.');
            return;
        }

        if (btnLocate) btnLocate.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mencari...';

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                if (btnLocate) btnLocate.innerHTML = '<i class="bi bi-crosshair"></i> Lokasi Saya';
                const userLat = pos.coords.latitude;
                const userLng = pos.coords.longitude;

                if (userLocationMarker) {
                    map.removeLayer(userLocationMarker);
                }

                userLocationMarker = L.circleMarker([userLat, userLng], {
                    radius: 11,
                    fillColor: '#0284c7',
                    color: '#ffffff',
                    weight: 3.5,
                    opacity: 1,
                    fillOpacity: 0.95
                }).addTo(map);
                userLocationMarker.bindPopup('<b>Lokasi Anda Saat Ini</b><br><small>Lat: ' + userLat.toFixed(5) + ', Long: ' + userLng.toFixed(5) + '</small>').openPopup();

                // Cari titik wisata terdekat
                const items = window.masterWisataData || currentData || [];
                if (items.length === 0) return;

                let closestSpot = null;
                let minDistance = Infinity;

                items.forEach(spot => {
                    if (spot.latitude && spot.longitude) {
                        const dist = calculateDistance(userLat, userLng, spot.latitude, spot.longitude);
                        if (dist < minDistance) {
                            minDistance = dist;
                            closestSpot = spot;
                        }
                    }
                });

                if (closestSpot) {
                    const distText = minDistance < 1 ? Math.round(minDistance * 1000) + ' meter' : minDistance.toFixed(1) + ' km';
                    showClosestBanner(closestSpot, distText);
                    
                    // Fit bounds antara user dan spot terdekat
                    map.fitBounds([
                        [userLat, userLng],
                        [closestSpot.latitude, closestSpot.longitude]
                    ], { padding: [60, 60], maxZoom: 15 });
                }
            },
            function (err) {
                if (btnLocate) btnLocate.innerHTML = '<i class="bi bi-crosshair"></i> Lokasi Saya';
                alert('Tidak dapat mendeteksi lokasi: ' + err.message);
            },
            { enableHighAccuracy: true, timeout: 8000 }
        );
    }

    function showClosestBanner(spot, distText) {
        let banner = document.getElementById('closestSpotBanner');
        if (!banner) {
            banner = document.createElement('div');
            banner.id = 'closestSpotBanner';
            banner.className = 'closest-spot-banner';
            const navBox = document.querySelector('.point-navigator-box') || document.querySelector('.map-wrapper');
            if (navBox && navBox.parentNode) {
                navBox.parentNode.insertBefore(banner, navBox.nextSibling);
            }
        }

        banner.innerHTML = `
            <div>
                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                Titik Wisata Bahari Terdekat: <strong>${spot.nama_wisata}</strong> 
                <span class="badge bg-primary ms-2">${distText} dari posisi Anda</span>
            </div>
            <button class="btn btn-sm btn-primary rounded-pill px-3 ms-2" onclick="window.focusWisataPoint(${spot.id_wisata})">
                <i class="bi bi-crosshair2 me-1"></i> Fokuskan Titik
            </button>
        `;
    }

    // 7. Muat Data Wisata dari Backend atau Fallback Static JSON
    const isStaticEnv = window.location.hostname.includes('github.io') || 
                        window.location.protocol === 'file:' || 
                        window.location.pathname.endsWith('.html');
    window.masterWisataData = null;

    function filterDataByZoneAndCategory() {
        if (!window.masterWisataData) return;
        const searchInput = document.getElementById('searchWisataInput');
        const keyword = (searchInput ? searchInput.value : '').toLowerCase().trim();

        let filtered = window.masterWisataData;

        // Filter Keyword
        if (keyword) {
            filtered = filtered.filter(item => 
                (item.nama_wisata && item.nama_wisata.toLowerCase().includes(keyword)) ||
                (item.alamat && item.alamat.toLowerCase().includes(keyword)) ||
                (item.deskripsi && item.deskripsi.toLowerCase().includes(keyword))
            );
        }

        // Filter Kategori
        if (activeCategory > 0) {
            filtered = filtered.filter(item => item.id_kategori == activeCategory);
        }

        // Filter Zona Wilayah Pesisir
        if (activeZone !== 'all') {
            filtered = filtered.filter(item => {
                const alamat = (item.alamat || '').toLowerCase();
                if (activeZone === 'pantura') {
                    return alamat.includes('pasean') || item.id_kategori == 3;
                } else if (activeZone === 'timur') {
                    return alamat.includes('larangan') || alamat.includes('galis');
                } else if (activeZone === 'selatan') {
                    return alamat.includes('pademawu') || alamat.includes('tlanakan');
                }
                return true;
            });
        }

        currentData = filtered;
        renderMarkers(currentData);
        renderDestinationCards(currentData);
        updateStats(filtered.length, isStaticEnv ? 'GitHub Pages (Static)' : 'SQLite/MySQL');
        updateCatalogZoneAndCategoryNav();
    }

    function setupCatalogZoneNav() {
        document.querySelectorAll('.catalog-zone-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                activeZone = this.getAttribute('data-zone') || 'all';
                activeCategory = 0; // reset kategori ketika wilayah berganti

                // Sinkronkan tombol zona di peta
                document.querySelectorAll('.zone-pill-btn').forEach(b => {
                    b.classList.toggle('active', (b.getAttribute('data-zone') || 'all') === activeZone);
                });

                // Sinkronkan tombol zona di katalog
                document.querySelectorAll('.catalog-zone-btn').forEach(b => {
                    b.classList.toggle('active', (b.getAttribute('data-zone') || 'all') === activeZone);
                });

                // Sinkronkan pill kategori atas
                document.querySelectorAll('.category-pill').forEach(p => {
                    p.classList.toggle('active', (parseInt(p.getAttribute('data-category')) || 0) === 0);
                });

                filterDataByZoneAndCategory();

                // Fokuskan view peta ke wilayah yang dipilih
                if (map) {
                    if (activeZone === 'pantura') {
                        map.flyTo([-6.9005, 113.5995], 13, { duration: 1.2 });
                    } else if (activeZone === 'timur') {
                        map.flyTo([-7.1517, 113.5815], 13, { duration: 1.2 });
                    } else if (activeZone === 'selatan') {
                        map.flyTo([-7.2285, 113.5412], 13, { duration: 1.2 });
                    } else {
                        resetMapView();
                    }
                }
            });
        });
    }

    function updateCatalogZoneAndCategoryNav() {
        const zoneNav = document.getElementById('catalogZoneNav');
        const subpillsContainer = document.getElementById('catalogCategorySubpills');
        const summaryText = document.getElementById('catalogZoneSummary');
        if (!subpillsContainer || !window.masterWisataData) return;

        // Sinkronkan status active tombol zona katalog
        if (zoneNav) {
            zoneNav.querySelectorAll('.catalog-zone-btn').forEach(btn => {
                const z = btn.getAttribute('data-zone') || 'all';
                btn.classList.toggle('active', z === activeZone);
            });
        }

        // Ambil data yang termasuk dalam zona aktif
        const allItems = window.masterWisataData;
        const zoneItems = allItems.filter(item => {
            if (activeZone === 'all') return true;
            const alamat = (item.alamat || '').toLowerCase();
            const w = (item.wilayah || '').toLowerCase();
            if (activeZone === 'pantura') return alamat.includes('pasean') || w.includes('pantura') || item.id_kategori == 3;
            if (activeZone === 'timur') return alamat.includes('larangan') || alamat.includes('galis') || w.includes('timur');
            if (activeZone === 'selatan') return alamat.includes('pademawu') || alamat.includes('tlanakan') || w.includes('selatan');
            return true;
        });

        // Rekapitulasi kategori nyata pada zona tersebut
        const catMap = {};
        zoneItems.forEach(item => {
            const catId = item.id_kategori;
            if (!catMap[catId]) {
                catMap[catId] = {
                    id: catId,
                    name: item.nama_kategori,
                    count: 0
                };
            }
            catMap[catId].count++;
        });

        const catList = Object.values(catMap);

        if (summaryText) {
            let zoneLabel = 'Semua Wilayah';
            if (activeZone === 'selatan') zoneLabel = 'Pesisir Selatan (Pademawu & Tlanakan)';
            else if (activeZone === 'timur') zoneLabel = 'Pesisir Timur (Galis & Larangan)';
            else if (activeZone === 'pantura') zoneLabel = 'Pantura (Pasean - Laut Jawa)';
            summaryText.innerHTML = `<strong>${zoneLabel}</strong>: ${zoneItems.length} Spot (${catList.length} Kategori Bahari Riil)`;
        }

        let pillsHtml = `
            <span class="small fw-bold text-muted me-1"><i class="bi bi-tags-fill me-1"></i>Kategori di Wilayah Ini:</span>
            <button type="button" class="subpill-item ${activeCategory === 0 ? 'active' : ''}" data-sub-category="0">
                Semua Kategori (${zoneItems.length})
            </button>
        `;

        catList.forEach(c => {
            pillsHtml += `
                <button type="button" class="subpill-item ${activeCategory === c.id ? 'active' : ''}" data-sub-category="${c.id}">
                    ${c.name} (${c.count})
                </button>
            `;
        });

        subpillsContainer.innerHTML = pillsHtml;

        // Pasang event listener klik pada subpill kategori
        subpillsContainer.querySelectorAll('.subpill-item').forEach(btn => {
            btn.addEventListener('click', function () {
                activeCategory = parseInt(this.getAttribute('data-sub-category')) || 0;
                
                // Sinkronkan pill kategori di hero atas
                document.querySelectorAll('.category-pill').forEach(p => {
                    const cId = parseInt(p.getAttribute('data-category')) || 0;
                    p.classList.toggle('active', cId === activeCategory);
                });

                filterDataByZoneAndCategory();
            });
        });
    }

    window.loadWisataData = function (keyword = '', kategoriId = 0) {
        const loadingBadge = document.getElementById('mapLoadingIndicator');
        if (loadingBadge) loadingBadge.style.display = 'inline-block';

        const fallbackToStatic = () => {
            if (window.masterWisataData) {
                if (loadingBadge) loadingBadge.style.display = 'none';
                populatePointDropdown(window.masterWisataData);
                filterDataByZoneAndCategory();
                return;
            }
            fetch('data/wisata.json')
                .then(res => res.json())
                .then(res => {
                    if (loadingBadge) loadingBadge.style.display = 'none';
                    window.masterWisataData = res.data;
                    populatePointDropdown(res.data);
                    filterDataByZoneAndCategory();
                })
                .catch(err => {
                    if (loadingBadge) loadingBadge.style.display = 'none';
                    console.error('Error load static data/wisata.json:', err);
                });
        };

        if (isStaticEnv) {
            fallbackToStatic();
            return;
        }

        let url = 'api/wisata.php?status=aktif';
        if (keyword) url += '&search=' + encodeURIComponent(keyword);
        if (kategoriId > 0) url += '&kategori=' + kategoriId;

        fetch(url)
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(res => {
                if (loadingBadge) loadingBadge.style.display = 'none';
                if (!res.status) {
                    fallbackToStatic();
                    return;
                }

                if (!window.masterWisataData && !keyword && kategoriId === 0) {
                    window.masterWisataData = res.data;
                    populatePointDropdown(res.data);
                }

                currentData = res.data;
                renderMarkers(currentData);
                renderDestinationCards(currentData);
                updateStats(res.total, res.database_driver);
            })
            .catch(err => {
                console.warn('API backend fallback to static:', err);
                fallbackToStatic();
            });
    };

    // 8. Render Markers di Peta (KF-01, KF-05) dengan Kategori Kustom
    function getCategoryIconClass(idKat) {
        switch (parseInt(idKat)) {
            case 1: return 'bi-water'; // Pantai Pasir
            case 2: return 'bi-sunset-fill'; // Tebing Karang
            case 3: return 'bi-gem'; // Karang Pantura
            case 4: return 'bi-tree-fill'; // Mangrove
            case 5: return 'bi-anchor'; // Dermaga & Nelayan
            case 6: return 'bi-stars'; // Tambak Garam
            default: return 'bi-geo-alt-fill';
        }
    }

    function renderMarkers(items) {
        if (!markersLayer) return;
        markersLayer.clearLayers();
        markerInstances = {};

        if (items.length === 0) return;

        items.forEach(item => {
            if (!item.latitude || !item.longitude) return;

            const catClass = 'cat-' + (item.id_kategori || 1);
            const iconSymbol = getCategoryIconClass(item.id_kategori);

            // Icon kustom bahari dengan warna per-kategori
            const iconHtml = `
                <div class="custom-ocean-pin ${catClass}" id="markerPin-${item.id_wisata}" title="${item.nama_wisata}">
                    <div class="custom-ocean-pin-inner">
                        <i class="bi ${iconSymbol}"></i>
                    </div>
                </div>
            `;

            const customIcon = L.divIcon({
                className: 'custom-ocean-pin-container',
                html: iconHtml,
                iconSize: [38, 38],
                iconAnchor: [19, 38],
                popupAnchor: [0, -34]
            });

            const rawWilayah = (item.wilayah || '').trim();
            const alamatLower = (item.alamat || '').toLowerCase();
            let wilayahDisplay = 'Pesisir Selatan';
            let zoneClass = 'badge-zone-selatan';
            let kecDisplay = 'Kec. Pademawu';

            if (rawWilayah.toLowerCase().includes('pantura') || alamatLower.includes('pasean')) {
                wilayahDisplay = 'Pantura';
                zoneClass = 'badge-zone-pantura';
                kecDisplay = 'Kec. Pasean';
            } else if (rawWilayah.toLowerCase().includes('timur') || alamatLower.includes('galis') || alamatLower.includes('larangan')) {
                wilayahDisplay = 'Pesisir Timur';
                zoneClass = 'badge-zone-timur';
                kecDisplay = alamatLower.includes('galis') ? 'Kec. Galis' : 'Kec. Larangan';
            } else {
                wilayahDisplay = 'Pesisir Selatan';
                zoneClass = 'badge-zone-selatan';
                kecDisplay = alamatLower.includes('tlanakan') ? 'Kec. Tlanakan' : 'Kec. Pademawu';
            }

            // Template Popup Interaktif Lengkap
            const popupHtml = `
                <div class="popup-card">
                    <div class="popup-card-header">
                        <img src="${item.foto_utama}" class="popup-card-img" alt="${item.nama_wisata}" onerror="this.src='assets/img/pantai_jumiang_hero.jpg'">
                        <span class="popup-card-badge">${item.nama_kategori}</span>
                        <span class="popup-card-price">${item.harga_tiket_format || 'Rp 5.000'}</span>
                    </div>
                    <div class="popup-card-body">
                        <div class="d-flex align-items-center gap-1 mb-1 flex-wrap">
                            <span class="badge-zone-tag ${zoneClass}" style="font-size: 0.65rem; padding: 2px 7px;">
                                <i class="bi bi-geo-alt-fill me-1"></i>${wilayahDisplay}
                            </span>
                            <span class="badge-subdistrict-tag" style="font-size: 0.65rem; padding: 2px 6px;">
                                ${kecDisplay}
                            </span>
                            <span class="badge-real-verified" style="font-size: 0.6rem; padding: 2px 6px;">
                                <i class="bi bi-patch-check-fill me-1"></i>Non-Fiktif
                            </span>
                        </div>
                        <h6 class="popup-title">${item.nama_wisata}</h6>
                        <p class="popup-address mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i>${item.alamat}</p>
                        <div class="d-flex justify-content-between small text-muted mb-2">
                            <span><i class="bi bi-clock me-1"></i>${item.jam_operasional || '06:00 - 17:30 WIB'}</span>
                            <code>${parseFloat(item.latitude).toFixed(4)}, ${parseFloat(item.longitude).toFixed(4)}</code>
                        </div>
                        <div class="popup-actions d-flex gap-1 align-items-center">
                            <button onclick="window.viewDetailWisata(${item.id_wisata})" class="btn-popup-detail flex-grow-1">
                                <i class="bi bi-info-circle me-1"></i> Detail
                            </button>
                            <button onclick="window.calculateDirectRouteTo(${item.id_wisata})" class="btn-popup-route flex-grow-1" title="Panduan Rute Jalan Raya WebGIS">
                                <i class="bi bi-sign-turn-right-fill text-warning me-1"></i> Rute
                            </button>
                            <a href="${item.google_maps_url}" target="_blank" rel="noopener" class="btn-popup-direction" title="Buka Petunjuk Arah Google Maps">
                                <i class="bi bi-map-fill text-primary"></i>
                            </a>
                        </div>
                    </div>
                </div>
            `;

            const marker = L.marker([item.latitude, item.longitude], { icon: customIcon });
            marker.bindPopup(popupHtml);
            markersLayer.addLayer(marker);
            markerInstances[item.id_wisata] = marker;
        });

        // Zoom fit
        resetMapView();
    }

    // 9. Render Kartu Destinasi di Bawah Peta (KF-04)
    function renderDestinationCards(items) {
        const container = document.getElementById('destinationCardsContainer');
        if (!container) return;

        if (items.length === 0) {
            container.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 border">
                        <i class="bi bi-compass text-muted" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 font-serif">Tidak Ada Wisata Bahari Ditemukan</h5>
                        <p class="text-muted">Coba ubah kata kunci pencarian atau pilih filter zona/kategori lainnya.</p>
                        <button class="btn btn-outline-primary rounded-pill px-4" onclick="window.resetAllFilters()">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                        </button>
                    </div>
                </div>
            `;
            return;
        }

        let html = '';
        items.forEach(item => {
            const rawWilayah = (item.wilayah || '').trim();
            const alamatLower = (item.alamat || '').toLowerCase();
            let wilayahDisplay = 'Pesisir Selatan';
            let zoneClass = 'badge-zone-selatan';
            let kecDisplay = 'Kec. Pademawu';

            if (rawWilayah.toLowerCase().includes('pantura') || alamatLower.includes('pasean')) {
                wilayahDisplay = 'Pantura (Laut Jawa)';
                zoneClass = 'badge-zone-pantura';
                kecDisplay = 'Kec. Pasean';
            } else if (rawWilayah.toLowerCase().includes('timur') || alamatLower.includes('galis') || alamatLower.includes('larangan')) {
                wilayahDisplay = 'Pesisir Timur';
                zoneClass = 'badge-zone-timur';
                kecDisplay = alamatLower.includes('galis') ? 'Kec. Galis' : 'Kec. Larangan';
            } else {
                wilayahDisplay = 'Pesisir Selatan';
                zoneClass = 'badge-zone-selatan';
                kecDisplay = alamatLower.includes('tlanakan') ? 'Kec. Tlanakan' : 'Kec. Pademawu';
            }

            html += `
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card-wisata">
                        <div class="card-wisata-img-wrapper">
                            <img src="${item.foto_utama}" class="card-wisata-img" alt="${item.nama_wisata}" loading="lazy" onerror="this.src='assets/img/pantai_jumiang_hero.jpg'">
                            <span class="card-wisata-category">${item.nama_kategori}</span>
                            <span class="card-wisata-price">${item.harga_tiket_format || 'Rp 5.000'}</span>
                        </div>
                        <div class="card-wisata-body">
                            <!-- Header Wilayah & Kategori Non-Fiktif -->
                            <div class="d-flex align-items-center gap-1 mb-2 flex-wrap">
                                <span class="badge-zone-tag ${zoneClass}">
                                    <i class="bi bi-geo-alt-fill me-1"></i>${wilayahDisplay}
                                </span>
                                <span class="badge-subdistrict-tag">
                                    <i class="bi bi-pin-map me-1 text-primary"></i>${kecDisplay}
                                </span>
                                <span class="badge-real-verified" title="Data Geografis Riil Resmi Kabupaten Pamekasan">
                                    <i class="bi bi-patch-check-fill me-1"></i>Non-Fiktif
                                </span>
                            </div>
                            <h5 class="card-wisata-title">${item.nama_wisata}</h5>
                            <div class="card-wisata-location">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                                <span>${item.alamat.length > 55 ? item.alamat.substring(0, 55) + '...' : item.alamat}</span>
                            </div>
                            <p class="card-wisata-desc">${item.deskripsi}</p>
                            <div class="card-wisata-footer">
                                <button onclick="window.viewDetailWisata(${item.id_wisata})" class="btn-card-detail">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </button>
                                <button onclick="window.focusWisataPoint(${item.id_wisata})" class="btn-card-map" title="Fokuskan Titik di Peta">
                                    <i class="bi bi-pin-map-fill"></i>
                                </button>
                                <button onclick="window.calculateDirectRouteTo(${item.id_wisata})" class="btn-card-map text-warning" title="Buka Panduan Rute WebGIS">
                                    <i class="bi bi-sign-turn-right-fill"></i>
                                </button>
                                <a href="${item.google_maps_url}" target="_blank" rel="noopener" class="btn-card-map text-success" title="Petunjuk Arah Google Maps">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    // 10. Update Stats & Badge
    function updateStats(total, driver) {
        const countBadge = document.getElementById('totalWisataBadge');
        if (countBadge) countBadge.textContent = total + ' Titik Lokasi';

        const dbBadge = document.getElementById('dbDriverBadge');
        if (dbBadge && driver) {
            dbBadge.textContent = 'DB: ' + driver.toUpperCase();
        }
    }

    window.resetAllFilters = function () {
        activeCategory = 0;
        activeZone = 'all';

        const searchInput = document.getElementById('searchWisataInput');
        if (searchInput) searchInput.value = '';

        const selectTitik = document.getElementById('selectTitikLokasi');
        if (selectTitik) selectTitik.value = '0';

        document.querySelectorAll('.category-pill').forEach(pill => pill.classList.remove('active'));
        const allPill = document.querySelector('.category-pill[data-category="0"]');
        if (allPill) allPill.classList.add('active');

        document.querySelectorAll('.zone-pill-btn').forEach(btn => btn.classList.remove('active'));
        const allZoneBtn = document.querySelector('.zone-pill-btn[data-zone="all"]');
        if (allZoneBtn) allZoneBtn.classList.add('active');

        filterDataByZoneAndCategory();
        resetMapView();
    };

    // 11. Modal Detail Wisata (KF-04, KF-06)
    window.viewDetailWisata = function (id) {
        const modalEl = document.getElementById('detailWisataModal');
        if (!modalEl) return;

        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        const contentEl = document.getElementById('detailWisataContent');
        contentEl.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2 text-muted">Memuat informasi titik wisata bahari...</p>
            </div>
        `;

        const renderModalHtml = (w) => {
            let carouselItems = '';
            if (w.foto && w.foto.length > 0) {
                w.foto.forEach((f, idx) => {
                    carouselItems += `
                        <div class="carousel-item ${idx === 0 ? 'active' : ''} gallery-carousel-item">
                            <img src="${f.nama_file}" alt="${f.keterangan || w.nama_wisata}" onerror="this.src='assets/img/pantai_jumiang_hero.jpg'">
                            ${f.keterangan ? `<div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded px-3 py-1"><small>${f.keterangan}</small></div>` : ''}
                        </div>
                    `;
                });
            } else {
                carouselItems = `
                    <div class="carousel-item active gallery-carousel-item">
                        <img src="assets/img/pantai_jumiang_hero.jpg" alt="${w.nama_wisata}">
                    </div>
                `;
            }

            let fasilitasBadges = '';
            if (w.fasilitas && w.fasilitas.length > 0) {
                w.fasilitas.forEach(fas => {
                    fasilitasBadges += `
                        <span class="badge-fasilitas" title="${fas.keterangan || fas.deskripsi}">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>${fas.nama_fasilitas}</span>
                        </span>
                    `;
                });
            } else {
                fasilitasBadges = '<p class="text-muted small">Informasi fasilitas belum dicatat.</p>';
            }

            contentEl.innerHTML = `
                <div id="wisataGalleryCarousel" class="carousel slide mb-4 rounded-4 overflow-hidden shadow-sm" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        ${carouselItems}
                    </div>
                    ${w.foto && w.foto.length > 1 ? `
                        <button class="carousel-control-prev" type="button" data-bs-target="#wisataGalleryCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#wisataGalleryCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    ` : ''}
                </div>

                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <span class="badge bg-primary px-3 py-2 fs-6 rounded-pill">${w.nama_kategori}</span>
                    <h4 class="text-success fw-bold mb-0">${w.harga_tiket_format || 'Rp 5.000'}</h4>
                </div>

                <h3 class="font-serif fw-bold text-dark mb-2">${w.nama_wisata}</h3>
                <p class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i> ${w.alamat}</p>

                <div class="mb-4">
                    <h6 class="fw-bold text-ocean-primary"><i class="bi bi-card-text me-2"></i>Deskripsi Objek Wisata</h6>
                    <p class="text-secondary" style="line-height: 1.8;">${w.deskripsi}</p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-ocean-primary"><i class="bi bi-box-seam me-2"></i>Fasilitas Pendukung</h6>
                    <div class="mt-2">
                        ${fasilitasBadges}
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-ocean-primary"><i class="bi bi-info-circle me-2"></i>Informasi & Atribut Geografis</h6>
                    <table class="info-attr-table">
                        <tr>
                            <td>Jam Operasional</td>
                            <td><strong>${w.jam_operasional || '06:00 - 17:30 WIB'}</strong></td>
                        </tr>
                        <tr>
                            <td>Koordinat Latitude</td>
                            <td><code>${w.latitude}</code></td>
                        </tr>
                        <tr>
                            <td>Koordinat Longitude</td>
                            <td><code>${w.longitude}</code></td>
                        </tr>
                        <tr>
                            <td>Zonasi Wilayah Pesisir</td>
                            <td><strong class="text-ocean-primary"><i class="bi bi-geo-alt-fill me-1"></i>${w.wilayah || 'Pesisir Selatan'}</strong></td>
                        </tr>
                        <tr>
                            <td>Status Data Geografis</td>
                            <td><span class="badge-real-verified"><i class="bi bi-patch-check-fill me-1"></i>Data Riil Terverifikasi (Non-Fiktif)</span></td>
                        </tr>
                        <tr>
                            <td>Wilayah Administratif</td>
                            <td>Kabupaten Pamekasan, Madura</td>
                        </tr>
                        <tr>
                            <td>Pengelola Kawasan</td>
                            <td>${w.nama_pengelola || 'Disporapar & Pokdarwis Pamekasan'}</td>
                        </tr>
                    </table>
                </div>

                <div class="d-flex gap-2 mt-4 pt-3 border-top flex-wrap">
                    <button type="button" class="btn btn-warning rounded-pill px-4 text-dark fw-bold" onclick="bootstrap.Modal.getInstance(document.getElementById('detailWisataModal')).hide(); window.focusWisataPoint(${w.id_wisata});">
                        <i class="bi bi-pin-map-fill me-1"></i> Titik di Peta
                    </button>
                    <button type="button" class="btn btn-ocean-primary rounded-pill px-4 text-white" onclick="bootstrap.Modal.getInstance(document.getElementById('detailWisataModal')).hide(); window.calculateDirectRouteTo(${w.id_wisata});">
                        <i class="bi bi-sign-turn-right-fill text-warning me-1"></i> Rute WebGIS
                    </button>
                    <a href="${w.google_maps_url || 'https://www.google.com/maps/dir/?api=1&destination=' + w.latitude + ',' + w.longitude}" target="_blank" rel="noopener" class="btn btn-outline-primary rounded-pill px-3 flex-grow-1">
                        <i class="bi bi-geo-alt me-1"></i> Google Maps
                    </a>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            `;
        };

        const localList = window.masterWisataData || currentData || [];
        const localItem = localList.find(item => item.id_wisata == id);

        if (isStaticEnv && localItem) {
            renderModalHtml(localItem);
            return;
        }

        fetch('api/wisata.php?id=' + id)
            .then(res => res.json())
            .then(res => {
                if (res.status) {
                    renderModalHtml(res.data);
                } else if (localItem) {
                    renderModalHtml(localItem);
                } else {
                    contentEl.innerHTML = `<div class="alert alert-danger">${res.message}</div>`;
                }
            })
            .catch(() => {
                if (localItem) renderModalHtml(localItem);
            });
    };

    // 12. Search & Category Filter Listeners
    const searchInput = document.getElementById('searchWisataInput');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                filterDataByZoneAndCategory();
            }, 250);
        });
    }

    document.querySelectorAll('.category-pill').forEach(pill => {
        pill.addEventListener('click', function () {
            document.querySelectorAll('.category-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            activeCategory = parseInt(this.getAttribute('data-category')) || 0;
            filterDataByZoneAndCategory();
        });
    });

    // Jalankan inisialisasi peta
    initMap();
});
