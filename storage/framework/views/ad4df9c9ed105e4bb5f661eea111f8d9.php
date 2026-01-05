<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>River Garbage Monitor - Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1e40af;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --card-shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .dashboard-header {
            background: var(--bg-gradient);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .dashboard-subtitle {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-top: 0.5rem;
        }

        .modern-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            border: none;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .modern-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-hover);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 1rem 1.5rem;
            border: none;
        }

        #map {
            height: 450px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .map-instructions {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0e7ff 100%);
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid var(--primary-color);
            margin-top: 1rem;
        }

        .map-instructions strong {
            color: var(--primary-color);
        }

        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
        }

        .form-label-modern {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control-modern {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control-modern:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        .btn-modern {
            background: var(--bg-gradient);
            border: none;
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-modern:active {
            transform: translateY(0);
        }

        .summary-card {
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--card-shadow);
            border: none;
        }

        .summary-card h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .summary-card .badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 2px solid var(--success-color);
            color: #065f46;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 2px solid var(--warning-color);
            color: #92400e;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border: 2px solid var(--danger-color);
            color: #991b1b;
        }

        .chart-container-custom {
            padding: 1.5rem;
            background: white;
        }

        canvas {
            max-height: 350px;
        }

        .loading-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 768px) {
            .dashboard-title {
                font-size: 2rem;
            }

            #map {
                height: 350px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <h1 class="dashboard-title">🌊 River Garbage Monitor</h1>
            <p class="dashboard-subtitle">Real-time water quality and debris tracking system</p>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Map Section -->
        <div class="modern-card mb-4">
            <div class="card-header-custom">
                <i class="bi bi-map"></i> Interactive Station Map
            </div>
            <div class="card-body p-4">
                <div id="map"></div>
                <div class="map-instructions">
                    <p class="mb-1"><strong>📍 Blue markers:</strong> Click to view garbage index for any station</p>
                    <p class="mb-0"><strong>🗺️ Click map:</strong> Find the nearest river monitoring station</p>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-container mb-4">
            <form id="garbageForm" method="POST">
                <?php echo csrf_field(); ?>
                <label class="form-label-modern">USGS Site ID</label>
                <input type="text" id="site_id" name="site_id" class="form-control form-control-modern"
                    value="<?php echo e($site_id ?? ''); ?>" placeholder="Enter station ID" required>
                <button type="button" id="analyzeBtn" class="btn btn-modern btn-primary mt-3 w-100">
                    Analyze Garbage Level
                </button>
            </form>
        </div>



        <?php if(isset($garbage_index)): ?>
            <!-- Summary -->
            <div id="summaryContainer"
                class="summary-card alert
            <?php if($garbage_level === 'LOW'): ?> alert-success
            <?php elseif($garbage_level === 'MEDIUM'): ?> alert-warning
            <?php else: ?> alert-danger <?php endif; ?>">
                <strong>Garbage Level:</strong> <?php echo e($garbage_level); ?>

                (Index: <?php echo e($garbage_index); ?>)
            </div>

            <!-- Chart -->
            <div class="modern-card mb-4" id="chartContainer">
                <div class="card-header-custom">
                    <i class="bi bi-bar-chart"></i> Garbage Indicators Analysis
                </div>
                <div class="card-body chart-container-custom">
                    <canvas id="garbageChart"></canvas>
                </div>
            </div>
        <?php else: ?>
            <!-- Summary -->
            <div id="summaryContainer" class="summary-card" style="display: none;"></div>

            <!-- Chart -->
            <div class="modern-card mb-4" id="chartContainer" style="display: none;">
                <div class="card-header-custom">
                    <i class="bi bi-bar-chart"></i> Garbage Indicators Analysis
                </div>
                <div class="card-body chart-container-custom">
                    <canvas id="garbageChart"></canvas>
                </div>
            </div>
        <?php endif; ?>

        <!-- Loading Overlay -->
        <div id="loadingOverlay"
            style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
            <div class="spinner-border text-light" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- Leaflet -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        // Map init
        const map = L.map('map').setView([37.8, -96], 4);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let stationMarkers = [];

        // Custom icon for stations
        const stationIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        // Load stations on map move/zoom
        function loadStations() {
            const bounds = map.getBounds();
            const southwest = bounds.getSouthWest();
            const northeast = bounds.getNorthEast();

            const params = new URLSearchParams({
                minLat: southwest.lat,
                maxLat: northeast.lat,
                minLng: southwest.lng,
                maxLng: northeast.lng
            });

            console.log('Loading stations for bounds:', bounds.toBBoxString());

            fetch(`/stations?${params}`)
                .then(res => res.json())
                .then(data => {
                    console.log('Stations loaded:', data.stations ? data.stations.length : 0);

                    // Clear existing markers
                    stationMarkers.forEach(marker => map.removeLayer(marker));
                    stationMarkers = [];

                    // Add new markers
                    if (data.stations && data.stations.length > 0) {
                        data.stations.forEach(station => {
                            if (station.lat && station.lng) {
                                const marker = L.marker([station.lat, station.lng], {
                                        icon: stationIcon
                                    })
                                    .addTo(map)
                                    .bindPopup(
                                        `<b>${station.name}</b><br>Site ID: ${station.site_id}<br><em>Click marker to fetch garbage index...</em>`
                                    );

                                // Add click event to fetch garbage index
                                marker.on('click', function() {
                                    fetchGarbageIndex(station.site_id, marker, station.name);
                                });

                                stationMarkers.push(marker);
                            }
                        });
                    } else {
                        console.warn('No stations found in current view');
                    }
                })
                .catch(err => console.error('Error loading stations:', err));
        }

        // Fetch garbage index for a station
        let garbageChartInstance = null; // Store chart instance globally

        function fetchGarbageIndex(siteId, marker, stationName) {
            // Hide old data first
            document.getElementById('chartContainer').style.display = 'none';
            document.getElementById('summaryContainer').style.display = 'none';

            // Show loading overlay
            const loadingOverlay = document.getElementById('loadingOverlay');
            loadingOverlay.style.display = 'flex';

            // Update popup with loading state
            marker.setPopupContent(
                `<b>${stationName}</b><br>Site ID: ${siteId}<br><div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading garbage data...`
            );
            marker.openPopup();

            // Fill the form input
            document.getElementById('site_id').value = siteId;

            fetch(`/garbage-index?site_id=${siteId}`)
                .then(res => res.json())
                .then(data => {
                    // Hide loading overlay
                    loadingOverlay.style.display = 'none';

                    if (data.error) {
                        marker.setPopupContent(
                            `<b>${stationName}</b><br>Site ID: ${siteId}<br><span class="text-danger">Error: ${data.error}</span>`
                        );
                    } else {
                        // Determine color based on level
                        let levelColor = 'success';
                        if (data.garbage_level === 'MEDIUM') levelColor = 'warning';
                        if (data.garbage_level === 'HIGH') levelColor = 'danger';

                        const popupContent = `
                            <div style="min-width: 200px;">
                                <h6><b>${stationName}</b></h6>
                                <p class="mb-2"><small>Site ID: ${siteId}</small></p>
                                <div class="alert alert-${levelColor} py-1 px-2 mb-2">
                                    <strong>Level:</strong> ${data.garbage_level}<br>
                                    <strong>Index:</strong> ${data.garbage_index}
                                </div>
                                <small>
                                    <strong>Discharge:</strong> ${data.inputs.discharge ?? 'N/A'}<br>
                                    <strong>Turbidity:</strong> ${data.inputs.turbidity ?? 'N/A'}<br>
                                    <strong>Gage:</strong> ${data.inputs.gage ?? 'N/A'}<br>
                                    <strong>Rain:</strong> ${data.inputs.rain ?? 'N/A'}
                                </small>
                            </div>
                        `;

                        marker.setPopupContent(popupContent);

                        // Display chart and summary on the page
                        displayGarbageAnalysis(data, stationName, siteId);
                    }
                })
                .catch(err => {
                    // Hide loading overlay on error
                    loadingOverlay.style.display = 'none';

                    console.error('Error fetching garbage index:', err);
                    marker.setPopupContent(
                        `<b>${stationName}</b><br>Site ID: ${siteId}<br><span class="text-danger">Error loading data</span>`
                    );
                });
        }

        // Display garbage analysis on the page
        function displayGarbageAnalysis(data, stationName = null, siteId = null) {
            // Show containers
            document.getElementById('chartContainer').style.display = 'block';
            document.getElementById('summaryContainer').style.display = 'block';

            // Update summary
            let levelClass = 'alert-success';
            if (data.garbage_level === 'MEDIUM') levelClass = 'alert-warning';
            if (data.garbage_level === 'HIGH') levelClass = 'alert-danger';

            const summaryContainer = document.getElementById('summaryContainer');
            summaryContainer.className = `alert ${levelClass}`;

            // Build summary HTML with station name if available
            let summaryHTML = '';
            if (stationName) {
                summaryHTML += `<h5 class="mb-2">${stationName}</h5>`;
            }
            if (siteId) {
                summaryHTML += `<p class="mb-2"><small>Site ID: ${siteId}</small></p>`;
            }
            summaryHTML += `
                <strong>Garbage Level:</strong> ${data.garbage_level}
                (Index: ${data.garbage_index})
            `;

            summaryContainer.innerHTML = summaryHTML;

            // Destroy existing chart instance if it exists
            if (garbageChartInstance) {
                garbageChartInstance.destroy();
            }

            // Create new chart
            const ctx = document.getElementById('garbageChart').getContext('2d');
            garbageChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Discharge', 'Turbidity', 'Gage Height', 'Rainfall'],
                    datasets: [{
                        label: 'Garbage Contributors',
                        data: [
                            data.inputs.discharge ?? 0,
                            data.inputs.turbidity ?? 0,
                            data.inputs.gage ?? 0,
                            data.inputs.rain ?? 0,
                        ],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(255, 206, 86, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(153, 102, 255, 0.5)',
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Scroll to the chart
            document.getElementById('chartContainer').scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }

        // Debounce timer for loadStations
        let loadStationsTimer = null;

        // Debounced version of loadStations
        function debouncedLoadStations() {
            // Clear existing timer
            if (loadStationsTimer) {
                clearTimeout(loadStationsTimer);
            }

            // Set new timer - only call after 500ms of no movement
            loadStationsTimer = setTimeout(function() {
                loadStations();
            }, 500);
        }

        // Load stations initially and on map move (with debounce)
        map.on('moveend', debouncedLoadStations);
        loadStations(); // Initial load without debounce

        // Handle form submission via AJAX
        document.getElementById('analyzeBtn').addEventListener('click', function() {
            const siteId = document.getElementById('site_id').value.trim();

            if (!siteId) {
                alert('Please enter a USGS Site ID');
                return;
            }

            // Show loading state
            const btn = this;
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML =
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Analyzing...';

            // Fetch garbage index
            fetch(`/garbage-index?site_id=${siteId}`)
                .then(res => res.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;

                    if (data.error) {
                        alert('Error: ' + data.error);
                    } else {
                        // Display results with station name from API response
                        displayGarbageAnalysis(data, data.station_name, data.site_id);
                    }
                })
                .catch(err => {
                    console.error('Error analyzing garbage:', err);
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                    alert('Error loading data. Please try again.');
                });
        });

        // Keep the old click-to-find-nearest functionality
        map.on('click', function(e) {
            fetch(`/nearest-river?lat=${e.latlng.lat}&lng=${e.latlng.lng}`)
                .then(res => res.json())
                .then(data => {
                    if (data.site_id) {
                        document.getElementById('site_id').value = data.site_id;
                        alert(`Nearest River Found:\n${data.name}\nSite ID: ${data.site_id}`);
                    }
                });
        });

        <?php if(isset($garbage_index)): ?>
            // Display initial garbage data using the same function as AJAX
            displayGarbageAnalysis({
                garbage_level: '<?php echo e($garbage_level); ?>',
                garbage_index: <?php echo e($garbage_index); ?>,
                inputs: {
                    discharge: <?php echo e($inputs['discharge'] ?? 0); ?>,
                    turbidity: <?php echo e($inputs['turbidity'] ?? 0); ?>,
                    gage: <?php echo e($inputs['gage'] ?? 0); ?>,
                    rain: <?php echo e($inputs['rain'] ?? 0); ?>

                }
            }, null, '<?php echo e($site_id ?? ''); ?>');
        <?php endif; ?>
    </script>

</body>

</html>
<?php /**PATH /Users/faisalnafees/Herd/river-garbage/resources/views/river-garbage.blade.php ENDPATH**/ ?>