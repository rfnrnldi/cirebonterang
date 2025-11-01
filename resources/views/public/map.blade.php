{{-- resources/views/public/map.blade.php --}}
@extends('layouts.app')

@section('title', 'Peta Sebaran PJU & KWh Meter')

@push('styles')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.css"
        rel="stylesheet">

    <style>
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .control-panel {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }

        .filter-section {
            margin-bottom: 1rem;
        }

        .filter-section .form-label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #495057;
        }

        .map-container {
            height: 600px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 2px solid #e9ecef;
            position: relative;
        }

        .map-loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            border-radius: 15px;
        }

        .loading-spinner-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #007bff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loading-message {
            color: #666;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
        }

        .loading-progress {
            width: 200px;
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 10px;
        }

        .loading-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #007bff, #0056b3);
            border-radius: 2px;
            animation: progress 2s ease-in-out infinite;
        }

        /* Enhanced Popup Styling */
        .popup-content {
            min-width: 280px;
            max-width: 320px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .popup-header {
            background: linear-gradient(135deg, #28a745, #20a037);
            color: white;
            padding: 12px 15px;
            margin: -9px -9px 15px -9px;
            border-radius: 8px 8px 0 0;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .popup-header h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .info-row {
            display: flex;
            margin-bottom: 10px;
            align-items: flex-start;
            padding: 0 8px;
        }

        .info-label {
            width: 85px;
            font-weight: 600;
            color: #495057;
            font-size: 12px;
            flex-shrink: 0;
            margin-right: 10px;
        }

        .info-value {
            flex: 1;
            font-size: 12px;
            line-height: 1.4;
            color: #212529;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 10px;
            border-radius: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .coordinates-text {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            color: #6c757d;
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 4px;
        }

        .detail-button {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .detail-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }

        /* TAMBAHKAN CSS INI di bagian <style> map.blade.php */

        /* Override default Leaflet popup styling */
        .leaflet-popup-content-wrapper {
            border-radius: 12px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15) !important;
            border: none !important;
            padding: 0 !important;
            overflow: hidden !important;
        }

        .leaflet-popup-content {
            margin: 0 !important;
            padding: 0 !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
            line-height: 1.4 !important;
        }

        .leaflet-popup-close-button {
            color: white !important;
            font-size: 18px !important;
            padding: 8px !important;
            z-index: 1000 !important;
            background: rgba(0, 0, 0, 0.2) !important;
            border-radius: 50% !important;
            width: 28px !important;
            height: 28px !important;
            text-align: center !important;
            line-height: 12px !important;
            right: 8px !important;
            top: 8px !important;
        }

        .leaflet-popup-close-button:hover {
            background: rgba(0, 0, 0, 0.4) !important;
        }

        /* Enhanced popup content styling */
        .popup-content {
            min-width: 280px !important;
            max-width: 320px !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
            background: white !important;
            border-radius: 12px !important;
            overflow: hidden !important;
        }

        .popup-header {
            background: linear-gradient(135deg, #28a745, #20a037) !important;
            color: white !important;
            padding: 16px 20px !important;
            margin: 0 !important;
            text-align: center !important;
            position: relative !important;
        }

        .popup-header h6 {
            margin: 0 !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1) !important;
        }

        .popup-body {
            padding: 16px 20px 20px 20px !important;
            background: white !important;
        }

        .info-row {
            display: flex !important;
            margin-bottom: 12px !important;
            align-items: flex-start !important;
            gap: 8px !important;
        }

        .info-row:last-of-type {
            margin-bottom: 16px !important;
        }

        .info-label {
            min-width: 80px !important;
            font-weight: 600 !important;
            color: #495057 !important;
            font-size: 12px !important;
            flex-shrink: 0 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }

        .info-value {
            flex: 1 !important;
            font-size: 13px !important;
            line-height: 1.4 !important;
            color: #212529 !important;
            word-wrap: break-word !important;
        }

        .status-badge {
            display: inline-block !important;
            padding: 4px 10px !important;
            font-size: 10px !important;
            border-radius: 20px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            text-align: center !important;
            min-width: 60px !important;
        }

        .status-active {
            background: linear-gradient(135deg, #28a745, #20a037) !important;
            color: white !important;
            box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3) !important;
        }

        .status-inactive {
            background: linear-gradient(135deg, #6c757d, #5a6268) !important;
            color: white !important;
            box-shadow: 0 2px 4px rgba(108, 117, 125, 0.3) !important;
        }

        .status-baik {
            background: linear-gradient(135deg, #28a745, #20a037) !important;
            color: white !important;
            box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3) !important;
        }

        .status-rusak {
            background: linear-gradient(135deg, #dc3545, #c82333) !important;
            color: white !important;
            box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3) !important;
        }

        .coordinates-text {
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace !important;
            font-size: 11px !important;
            color: #6c757d !important;
            background: #f8f9fa !important;
            padding: 4px 8px !important;
            border-radius: 6px !important;
            border: 1px solid #e9ecef !important;
            display: inline-block !important;
        }

        .detail-button {
            background: linear-gradient(135deg, #007bff, #0056b3) !important;
            border: none !important;
            color: white !important;
            padding: 12px 16px !important;
            border-radius: 8px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            width: 100% !important;
            margin-top: 8px !important;
            transition: all 0.3s ease !important;
            cursor: pointer !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.2) !important;
        }

        .detail-button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 16px rgba(0, 123, 255, 0.3) !important;
            background: linear-gradient(135deg, #0056b3, #004494) !important;
        }

        .detail-button:active {
            transform: translateY(0) !important;
            box-shadow: 0 2px 4px rgba(0, 123, 255, 0.2) !important;
        }

        /* Popup tip (arrow) styling */
        .leaflet-popup-tip {
            background: white !important;
            border: none !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
        }

        /* Animation for popup */
        .leaflet-popup {
            animation: popupFadeIn 0.3s ease-out !important;
        }

        @keyframes popupFadeIn {
            0% {
                opacity: 0;
                transform: scale(0.8) translateY(-10px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /* Responsive design for mobile */
        @media (max-width: 768px) {
            .popup-content {
                min-width: 260px !important;
                max-width: 280px !important;
            }

            .popup-header {
                padding: 14px 16px !important;
            }

            .popup-body {
                padding: 14px 16px 16px 16px !important;
            }

            .info-label {
                min-width: 70px !important;
                font-size: 11px !important;
            }

            .info-value {
                font-size: 12px !important;
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes progress {
            0% {
                transform: translateX(-100%);
            }

            50% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        /* Button states */
        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }

        .btn-loading {
            position: relative;
            overflow: hidden;
        }

        .btn-loading::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        /* Status indicators */
        .status-indicator {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            padding: 8px 12px;
            border-radius: 6px;
            color: white;
            font-size: 12px;
            font-weight: 500;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
        }

        .status-indicator.show {
            opacity: 1;
            transform: translateX(0);
        }

        .status-indicator.loading {
            background: #17a2b8;
        }

        .status-indicator.success {
            background: #28a745;
        }

        .status-indicator.error {
            background: #dc3545;
        }

        /* Filter UI improvements */
        .filter-section {
            position: relative;
        }

        .filter-loading {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #007bff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        /* Responsive loading */
        @media (max-width: 768px) {
            .loading-spinner-container {
                gap: 10px;
            }

            .spinner {
                width: 30px;
                height: 30px;
                border-width: 3px;
            }

            .loading-message {
                font-size: 12px;
            }

            .loading-progress {
                width: 150px;
            }
        }

        /* Tooltip sederhana saat hover */
        .simple-tooltip {
            background: rgba(0, 0, 0, 0.8) !important;
            color: white !important;
            border: none !important;
            border-radius: 6px !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            padding: 6px 10px !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
        }

        .simple-tooltip:before {
            border-top-color: rgba(0, 0, 0, 0.8) !important;
        }

        /* Custom popup styling yang sudah ada tetap dipertahankan */
        .custom-popup .leaflet-popup-content-wrapper {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .custom-popup .leaflet-popup-content {
            margin: 0;
            padding: 0;
        }

        /* Hover effect untuk marker icons */
        .custom-kwh-icon:hover div,
        .custom-pju-baik-icon:hover div,
        .custom-pju-rusak-icon:hover div {
            transform: scale(1.1) !important;
            transition: transform 0.2s ease !important;
        }

        #map {
            height: 100%;
            width: 100%;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 15px;
        }

        .stat-item {
            text-align: center;
            padding: 10px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .legend {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .legend-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 10px;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .kwh-icon {
            background-color: #dc3545;
        }

        .pju-icon {
            background-color: #28a745;
        }

        .pju-rusak-icon {
            background-color: #ffc107;
        }

        .boundary-icon {
            background-color: transparent;
            border: 3px solid #007bff;
            border-radius: 4px;
            width: 20px;
            height: 15px;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25em 0.6em;
            font-size: 0.75em;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
            text-transform: uppercase;
        }

        .status-active {
            color: #fff;
            background-color: #28a745;
        }

        .status-inactive {
            color: #fff;
            background-color: #6c757d;
        }

        .status-baik {
            color: #fff;
            background-color: #28a745;
        }

        .status-rusak {
            color: #fff;
            background-color: #dc3545;
        }

        .popup-content {
            min-width: 250px;
        }

        .popup-content table {
            margin-bottom: 0;
            font-size: 0.875rem;
        }

        .popup-content table td {
            padding: 0.25rem 0.5rem;
            border: none;
        }

        .popup-content table td:first-child {
            font-weight: 600;
            width: 35%;
        }

        #kelurahanFilter.loading {
            background-image: url("data:image/svg+xml,%3csvg width='20' height='20' xmlns='http://www.w3.org/2000/svg'%3e%3cg fill='none' fill-rule='evenodd'%3e%3cg transform='translate(1 1)' stroke='%23007bff' stroke-width='2'%3e%3ccircle stroke-opacity='.5' cx='9' cy='9' r='9'/%3e%3cpath d='m18 9a9 9 0 0 1-9 9'%3e%3canimateTransform attributeName='transform' type='rotate' from='0 9 9' to='360 9 9' dur='1s' repeatCount='indefinite'/%3e%3c/path%3e%3c/g%3e%3c/g%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px 16px;
            padding-right: 40px;
        }

        .map-loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            border-radius: 15px;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #007bff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .notification {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            max-width: 300px;
            padding: 12px 16px;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateX(400px);
            transition: transform 0.3s ease-in-out;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background-color: #28a745;
        }

        .notification.error {
            background-color: #dc3545;
        }

        .notification.info {
            background-color: #17a2b8;
        }

        /* Boundary Toggle Switch */
        .boundary-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding: 0.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #007bff;
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }

        /* Kecamatan Info Badge */
        .kecamatan-info {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border: 1px solid #2196f3;
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 1rem;
            display: none;
        }

        .kecamatan-info.show {
            display: block;
        }

        .kecamatan-name {
            font-weight: 600;
            color: #1976d2;
            margin-bottom: 0.25rem;
        }

        .kecamatan-stats {
            font-size: 0.85rem;
            color: #1565c0;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .map-container {
                height: 400px;
            }

            .control-panel {
                padding: 15px;
            }

            .notification {
                top: 60px;
                right: 10px;
                max-width: calc(100vw - 20px);
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-3">
        <div class="row">
            <!-- Control Panel -->
            <div class="col-md-3">
                <!-- Statistics Cards -->
                <div class="stats-card">
                    <h5><i class="fas fa-chart-bar me-2"></i>Statistik Data</h5>
                    <div id="statistics">
                        <div class="loading">
                            <i class="fas fa-spinner fa-spin"></i> Memuat statistik...
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="control-panel">
                    <h5><i class="fas fa-filter me-2"></i>Filter Data</h5>

                    <!-- Type Filter -->
                    <div class="filter-section">
                        <label class="form-label"><strong>Jenis Data:</strong></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="typeFilter" id="type-all" value="all" checked>
                            <label class="btn btn-outline-primary btn-sm" for="type-all">
                                <i class="fas fa-globe me-1"></i>Semua
                            </label>

                            <input type="radio" class="btn-check" name="typeFilter" id="type-pju" value="pju">
                            <label class="btn btn-outline-success btn-sm" for="type-pju">
                                <i class="fas fa-lightbulb me-1"></i>PJU
                            </label>

                            <input type="radio" class="btn-check" name="typeFilter" id="type-kwh" value="kwh">
                            <label class="btn btn-outline-danger btn-sm" for="type-kwh">
                                <i class="fas fa-bolt me-1"></i>KWh
                            </label>
                        </div>
                    </div>

                    <!-- Boundary Toggle -->
                    <div class="boundary-toggle">
                        <label for="boundaryToggle"><strong>Tampilkan Batas Kecamatan:</strong></label>
                        <label class="switch">
                            <input type="checkbox" id="boundaryToggle" checked>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="filter-section">
                        <label for="kecamatanFilter" class="form-label"><strong>Kecamatan:</strong></label>
                        <select class="form-select" id="kecamatanFilter">
                            <option value="all">Semua Kecamatan</option>
                            @php
                                $uniqueKecamatans = collect($kecamatans)->unique('kode_kecamatan');
                            @endphp
                            @foreach ($uniqueKecamatans as $kecamatan)
                                <option value="{{ $kecamatan->kode_kecamatan }}">
                                    {{ $kecamatan->nama_kecamatan }}
                                    @if ($kecamatan->kwh_meters_count || $kecamatan->pjus_count)
                                        ({{ $kecamatan->kwh_meters_count + $kecamatan->pjus_count }} fasilitas)
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        <!-- Kecamatan Info -->
                        <div id="kecamatanInfo" class="kecamatan-info">
                            <div class="kecamatan-name" id="selectedKecamatanName"></div>
                            <div class="kecamatan-stats" id="selectedKecamatanStats"></div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" onclick="applyFilters()">
                            <i class="fas fa-search me-2"></i>Terapkan Filter
                        </button>
                        <button class="btn btn-secondary" onclick="resetFilters()">
                            <i class="fas fa-undo me-2"></i>Reset Filter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Map Container -->
            <div class="col-md-9">
                <div class="control-panel">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                        <h4><i class="fas fa-map me-2"></i>Peta Sebaran PJU & KWh Meter</h4>
                    </div>

                    <!-- Map -->
                    <div class="map-container">
                        <div id="map"></div>

                        <!-- Enhanced Loading Overlay -->
                        <div id="mapLoading" class="map-loading-overlay" style="display: none;">
                            <div class="loading-spinner-container">
                                <div class="spinner"></div>
                                <div class="loading-message" id="loadingMessage">Memuat data peta...</div>
                                <div class="loading-progress">
                                    <div class="loading-progress-bar"></div>
                                </div>
                                <small style="color: #888; margin-top: 10px;">
                                    <i class="fas fa-info-circle"></i>
                                    Anda bisa menerapkan filter baru meskipun masih loading
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModalLabel">
                        <i class="fas fa-info-circle me-2"></i>Detail Informasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detailModalBody">
                    <div class="loading">
                        <i class="fas fa-spinner fa-spin"></i> Memuat detail...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Tutup
                    </button>
                    <button type="button" class="btn btn-primary" onclick="shareLocation()" id="shareBtn"
                        style="display: none;">
                        <i class="fas fa-share-alt me-1"></i>Bagikan Lokasi
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>

    <script>
        // Global variables
        let map;
        let markersLayer = L.layerGroup();
        let polylines = [];
        let boundaryLayer = null; // Layer untuk boundary kecamatan
        let showConnections = true;
        let showBoundary = true;
        let currentData = {};
        let currentDetailData = null;
        let currentSelectedKecamatan = null;
        let markerTimeouts = [];
        let currentMapRequest = null; // Track request yang sedang berjalan
        let currentStatsRequest = null;
        let isMapLoading = false;
        let filterChanged = false;

        // Konfigurasi API dengan Laravel routes
        window.SIGConfig = {
            apiEndpoints: {
                public: {
                    statistics: '{{ route('public.statistics') }}',
                    mapData: '{{ route('public.data') }}',
                    boundary: '{{ route('public.boundary') }}', // Endpoint untuk boundary kecamatan
                    search: '{{ route('public.search') }}'
                }
            }
        };

        // Map configuration
        const mapConfig = {
            center: [-6.7063, 108.5572],
            zoom: 12,
            minZoom: 10,
            maxZoom: 18
        };

        // Custom icons dengan ukuran yang lebih besar
        const kwhIcon = L.divIcon({
            className: 'custom-kwh-icon',
            html: `<div style='
            background-color: #dc3545;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 3px 6px rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        ' onmouseover='this.style.transform="scale(1.2)"' onmouseout='this.style.transform="scale(1)"'>
                    <i class='fas fa-bolt' style='color: white; font-size: 12px;'></i>
                </div>`,
            iconSize: [24, 24],
            iconAnchor: [12, 12],
            popupAnchor: [0, -12]
        });

        const pjuBaikIcon = L.divIcon({
            className: 'custom-pju-baik-icon',
            html: `<div style='
            background-color: #28a745;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 3px 6px rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        ' onmouseover='this.style.transform="scale(1.2)"' onmouseout='this.style.transform="scale(1)"'>
                    <i class='fas fa-lightbulb' style='color: white; font-size: 12px;'></i>
                </div>`,
            iconSize: [24, 24],
            iconAnchor: [12, 12],
            popupAnchor: [0, -12]
        });

        const pjuRusakIcon = L.divIcon({
            className: 'custom-pju-rusak-icon',
            html: `<div style='
            background-color: #ffc107;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 3px 6px rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        ' onmouseover='this.style.transform="scale(1.2)"' onmouseout='this.style.transform="scale(1)"'>
                    <i class='fas fa-exclamation-triangle' style='color: white; font-size: 10px;'></i>
                </div>`,
            iconSize: [24, 24],
            iconAnchor: [12, 12],
            popupAnchor: [0, -12]
        });

        // Initialize map
        function initMap() {
            console.log('Initializing map...');

            try {
                map = L.map('map').setView(mapConfig.center, mapConfig.zoom);

                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    minZoom: mapConfig.minZoom,
                    maxZoom: mapConfig.maxZoom
                }).addTo(map);

                // Add markers layer
                map.addLayer(markersLayer);

                console.log('Map initialized successfully');
                return true;
            } catch (error) {
                console.error('Map initialization failed:', error);
                return false;
            }
        }

        // IMPROVED: Utility functions dengan disable/enable buttons
        function showLoading() {
            $('#mapLoading').show();
            $('#lastUpdate').text('Loading...');

            // Disable tombol saat loading untuk mencegah spam click
            $('button[onclick="applyFilters()"]').prop('disabled', true).html(
                '<i class="fas fa-spinner fa-spin me-2"></i>Memuat...'
            );
        }

        function hideLoading() {
            $('#mapLoading').hide();
            isMapLoading = false;

            // Enable kembali tombol
            $('button[onclick="applyFilters()"]').prop('disabled', false).html(
                '<i class="fas fa-search me-2"></i>Terapkan Filter'
            );
        }

        function showNotification(message, type = 'info', duration = 3000) {
            const notification = $(`
                    <div class="notification ${type}">
                        <i class="fas fa-info-circle me-2"></i>${message}
                    </div>
                `);

            $('body').append(notification);
            setTimeout(() => notification.addClass('show'), 100);
            setTimeout(() => {
                notification.removeClass('show');
                setTimeout(() => notification.remove(), 300);
            }, duration);
        }

        function clearMap() {
            // Clear semua marker
            markersLayer.clearLayers();

            // Clear semua polylines
            polylines.forEach(line => {
                if (map.hasLayer(line)) {
                    map.removeLayer(line);
                }
            });
            polylines = [];

            // Clear timeout yang masih pending untuk marker
            clearAllMarkerTimeouts();

            console.log('Map completely cleared');
        }

        function clearBoundary() {
            if (boundaryLayer) {
                map.removeLayer(boundaryLayer);
                boundaryLayer = null;
            }
        }

        function clearAllMarkerTimeouts() {
            markerTimeouts.forEach(timeout => clearTimeout(timeout));
            markerTimeouts = [];
        }

        // Fungsi untuk load boundary kecamatan
        function loadKecamatanBoundary(kecamatanId) {
            if (!showBoundary || kecamatanId === 'all') {
                clearBoundary();
                return;
            }

            console.log('Loading boundary for kecamatan:', kecamatanId);

            $.get(window.SIGConfig.apiEndpoints.public.boundary, {
                    kecamatan: kecamatanId
                })
                .done(function(response) {
                    console.log('Boundary data received:', response);

                    clearBoundary();

                    if (response && response.boundary && response.boundary.length > 0) {
                        // Jika data boundary dalam format GeoJSON atau array koordinat
                        const coordinates = response.boundary;
                        const color = response.color || '#007bff';

                        // Buat polygon boundary
                        boundaryLayer = L.polygon(coordinates, {
                            color: color,
                            weight: 3,
                            opacity: 0.8,
                            fillColor: color,
                            fillOpacity: 0.1,
                            dashArray: '10, 5'
                        }).addTo(map);

                        // Tambahkan tooltip
                        boundaryLayer.bindTooltip(`Batas ${response.kecamatan}`, {
                            permanent: false,
                            direction: 'center',
                            className: 'boundary-tooltip'
                        });

                        // Fit map ke boundary
                        setTimeout(() => {
                            map.fitBounds(boundaryLayer.getBounds(), {
                                padding: [20, 20]
                            });
                        }, 500);

                        // Update info kecamatan
                        updateKecamatanInfo(response.kecamatan, kecamatanId);

                        showNotification(`Batas kecamatan ${response.kecamatan} ditampilkan`, 'success', 2000);
                    } else {
                        // Jika tidak ada data boundary, buat boundary default berdasarkan titik-titik yang ada
                        createDefaultBoundary(kecamatanId);
                    }
                })
                .fail(function(xhr) {
                    console.warn('Failed to load boundary data:', xhr);
                    // Fallback: buat boundary berdasarkan data yang ada
                    createDefaultBoundary(kecamatanId);
                });
        }

        // Fungsi untuk membuat boundary default dari titik-titik yang ada
        function createDefaultBoundary(kecamatanId) {
            const points = [];

            // Kumpulkan semua titik dalam kecamatan
            if (currentData.kwh_meters) {
                currentData.kwh_meters.forEach(kwh => {
                    if (kwh.kecamatan === getKecamatanName(kecamatanId)) {
                        points.push([parseFloat(kwh.latitude), parseFloat(kwh.longitude)]);
                    }
                });
            }

            if (currentData.pjus) {
                currentData.pjus.forEach(pju => {
                    if (pju.kecamatan === getKecamatanName(kecamatanId)) {
                        points.push([parseFloat(pju.latitude), parseFloat(pju.longitude)]);
                    }
                });
            }

            if (points.length >= 3) {
                // Buat convex hull sebagai boundary approksimasi
                const hull = createConvexHull(points);

                boundaryLayer = L.polygon(hull, {
                    color: '#007bff',
                    weight: 3,
                    opacity: 0.6,
                    fillColor: '#007bff',
                    fillOpacity: 0.1,
                    dashArray: '10, 5'
                }).addTo(map);

                boundaryLayer.bindTooltip(`Batas perkiraan ${getKecamatanName(kecamatanId)}`, {
                    permanent: false,
                    direction: 'center',
                    className: 'boundary-tooltip'
                });

                // Update info kecamatan
                updateKecamatanInfo(getKecamatanName(kecamatanId), kecamatanId);
                showNotification(`Batas perkiraan kecamatan ditampilkan`, 'info', 2000);
            }
        }

        // Fungsi untuk membuat convex hull sederhana
        function createConvexHull(points) {
            if (points.length < 3) return points;

            // Algoritma sederhana untuk convex hull
            // Cari titik paling kiri
            let leftmost = points[0];
            let leftmostIndex = 0;
            for (let i = 1; i < points.length; i++) {
                if (points[i][1] < leftmost[1] || (points[i][1] === leftmost[1] && points[i][0] < leftmost[0])) {
                    leftmost = points[i];
                    leftmostIndex = i;
                }
            }

            const hull = [];
            let current = leftmostIndex;

            do {
                hull.push(points[current]);
                let next = (current + 1) % points.length;

                for (let i = 0; i < points.length; i++) {
                    if (orientation(points[current], points[i], points[next]) === 2) {
                        next = i;
                    }
                }

                current = next;
            } while (current !== leftmostIndex);

            return hull;
        }

        function orientation(p, q, r) {
            const val = (q[0] - p[0]) * (r[1] - p[1]) - (q[1] - p[1]) * (r[0] - p[0]);
            if (val === 0) return 0;
            return (val > 0) ? 1 : 2;
        }

        function getKecamatanName(kodeKecamatan) {
            const option = $(`#kecamatanFilter option[value="${kodeKecamatan}"]`);
            return option.text().split(' (')[0];
        }

        function updateKecamatanInfo(namaKecamatan, kodeKecamatan) {
            $('#selectedKecamatanName').text(namaKecamatan);

            // Hitung statistik untuk kecamatan ini
            let kwhCount = 0,
                pjuCount = 0,
                pjuBaik = 0,
                pjuRusak = 0;

            if (currentData.kwh_meters) {
                kwhCount = currentData.kwh_meters.filter(kwh => kwh.kecamatan === namaKecamatan).length;
            }

            if (currentData.pjus) {
                const pjusInKec = currentData.pjus.filter(pju => pju.kecamatan === namaKecamatan);
                pjuCount = pjusInKec.length;
                pjuBaik = pjusInKec.filter(pju => pju.kondisi === 'baik').length;
                pjuRusak = pjusInKec.filter(pju => pju.kondisi === 'rusak').length;
            }

            $('#selectedKecamatanStats').html(`
                        <i class="fas fa-bolt"></i> ${kwhCount} KWh Meter |
                        <i class="fas fa-lightbulb"></i> ${pjuCount} PJU
                        (${pjuBaik} baik, ${pjuRusak} rusak)
                    `);

            $('#kecamatanInfo').addClass('show');
        }

        // FIXED: Fungsi preview kecamatan - sekarang global
        function updateKecamatanPreview(namaKecamatan, kodeKecamatan) {
            $('#selectedKecamatanName').text(`${namaKecamatan} (Preview)`);

            // Hitung statistik dari data yang sedang dimuat (currentData)
            let kwhCount = 0,
                pjuCount = 0,
                pjuBaik = 0,
                pjuRusak = 0;

            if (currentData.kwh_meters) {
                kwhCount = currentData.kwh_meters.filter(kwh => kwh.kecamatan === namaKecamatan).length;
            }

            if (currentData.pjus) {
                const pjusInKec = currentData.pjus.filter(pju => pju.kecamatan === namaKecamatan);
                pjuCount = pjusInKec.length;
                pjuBaik = pjusInKec.filter(pju => pju.kondisi === 'baik').length;
                pjuRusak = pjusInKec.filter(pju => pju.kondisi === 'rusak').length;
            }

            $('#selectedKecamatanStats').html(`
                        <small>
                            <i class="fas fa-bolt"></i> ${kwhCount} KWh Meter |
                            <i class="fas fa-lightbulb"></i> ${pjuCount} PJU
                            (${pjuBaik} baik, ${pjuRusak} rusak)
                            <br><em style="color: #6c757d;">Klik "Terapkan Filter" untuk menampilkan</em>
                        </small>
                    `);

            $('#kecamatanInfo').addClass('show');
        }

        function addPolyline(coords, options) {
            const polyline = L.polyline(coords, {
                ...options,
                interactive: true,
                className: 'connection-line'
            }).addTo(map);

            polyline.bindTooltip('Koneksi PJU-KWh', {
                permanent: false,
                direction: 'center',
                className: 'connection-tooltip'
            });

            polylines.push(polyline);
        }

        function getPjuIcon(kondisi) {
            return kondisi === 'baik' ? pjuBaikIcon : pjuRusakIcon;
        }

        // IMPROVED: Data loading functions dengan cancel system
        function loadStatistics() {
            console.log('Loading statistics...');

            // Cancel previous stats request
            if (currentStatsRequest && currentStatsRequest.readyState !== 4) {
                console.log('Cancelling previous stats request...');
                currentStatsRequest.abort();
            }

            currentStatsRequest = $.get(window.SIGConfig.apiEndpoints.public.statistics)
                .done(function(stats) {
                    console.log('Statistics loaded:', stats);
                    $('#statistics').html(`
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-number">${stats.total_kecamatan}</div>
                                    <div class="stat-label">Kecamatan</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">${stats.kwh_active}</div>
                                    <div class="stat-label">KWh</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">${stats.pju_active}</div>
                                    <div class="stat-label">PJU</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">${stats.pju_with_kwh_relation}</div>
                                    <div class="stat-label">Terhubung</div>
                                </div>
                            </div>
                            <hr>
                        `);
                })
                .fail(function(xhr) {
                    if (xhr.statusText !== 'abort') {
                        console.error('Failed to load statistics:', xhr);
                        $('#statistics').html(
                            '<div class="text-danger text-center"><i class="fas fa-exclamation-triangle"></i><br>Gagal memuat statistik</div>'
                        );
                    }
                })
                .always(function() {
                    if (currentStatsRequest && currentStatsRequest.readyState === 4) {
                        currentStatsRequest = null;
                    }
                });

            return currentStatsRequest;
        }

        // IMPROVED: loadMapData dengan cancel system
        function loadMapData() {
            const filters = {
                kecamatan: $('#kecamatanFilter').val(),
                type: $('input[name="typeFilter"]:checked').val()
            };

            console.log('Loading map data with filters:', filters);

            // CANCEL request yang sedang berjalan
            if (currentMapRequest && currentMapRequest.readyState !== 4) {
                console.log('Cancelling previous map request...');
                currentMapRequest.abort();
            }

            // LANGSUNG CLEAR MAP saat mulai loading baru (ini yang penting!)
            clearMap();
            clearBoundary();
            $('#kecamatanInfo').removeClass('show');

            // Set loading state
            isMapLoading = true;
            showLoading();

            // Buat request baru
            currentMapRequest = $.get(window.SIGConfig.apiEndpoints.public.mapData, filters)
                .done(function(data) {
                    console.log('Map data loaded:', data);
                    currentData = data;
                    updateMap(data);
                    updateCounts(data);
                    $('#lastUpdate').text(new Date().toLocaleTimeString());

                    // Load boundary jika kecamatan dipilih
                    if (filters.kecamatan !== 'all') {
                        loadKecamatanBoundary(filters.kecamatan);
                    } else {
                        clearBoundary();
                        $('#kecamatanInfo').removeClass('show');
                    }

                    hideLoading();

                    const totalItems = (data.kwh_meters?.length || 0) + (data.pjus?.length || 0);
                    showNotification(`Memuat ${totalItems} titik fasilitas`, 'success', 2000);
                })
                .fail(function(xhr) {
                    // Jangan tampilkan error jika request di-abort
                    if (xhr.statusText !== 'abort') {
                        console.error('Failed to load map data:', xhr);
                        hideLoading();
                        showNotification('Gagal memuat data peta. Silakan coba lagi.', 'error');
                    }
                })
                .always(function() {
                    // Reset current request reference
                    if (currentMapRequest && currentMapRequest.readyState === 4) {
                        currentMapRequest = null;
                    }
                });

            return currentMapRequest;
        }

        function updateMap(data) {
            console.log('Updating map with data:', data);

            // Clear timeout yang masih pending
            clearAllMarkerTimeouts();

            // Clear map sekali lagi untuk memastikan
            clearMap();

            let totalPoints = 0;

            // Add KWh markers dengan jeda untuk animasi
            if (data.kwh_meters && data.kwh_meters.length > 0) {
                data.kwh_meters.forEach((kwh, index) => {
                    const timeout = setTimeout(() => {
                        // Cek apakah request masih valid (belum di-cancel)
                        if (currentMapRequest === null || currentMapRequest.readyState === 4) {
                            const popupContent = createKwhPopup(kwh);
                            const tooltipText = `${kwh.name || 'KWh Meter'} - ${kwh.status}`;

                            addIndividualMarkerNoHover(
                                parseFloat(kwh.latitude),
                                parseFloat(kwh.longitude),
                                kwhIcon,
                                popupContent,
                                tooltipText,
                                `kwh_${kwh.id}`,
                                'kwh'
                            );
                        }
                    }, index * 50);

                    markerTimeouts.push(timeout);
                    totalPoints++;
                });
            }

            // Add PJU markers dengan jeda untuk animasi
            if (data.pjus && data.pjus.length > 0) {
                data.pjus.forEach((pju, index) => {
                    const timeout = setTimeout(() => {
                        // Cek apakah request masih valid (belum di-cancel)
                        if (currentMapRequest === null || currentMapRequest.readyState === 4) {
                            const icon = getPjuIcon(pju.kondisi);
                            const popupContent = createPjuPopup(pju);
                            const tooltipText = `${pju.location || 'PJU'} - ${pju.kondisi}`;

                            addIndividualMarkerNoHover(
                                parseFloat(pju.latitude),
                                parseFloat(pju.longitude),
                                icon,
                                popupContent,
                                tooltipText,
                                `pju_${pju.id}`,
                                'pju'
                            );
                        }
                    }, (data.kwh_meters?.length || 0) * 50 + index * 50);

                    markerTimeouts.push(timeout);
                    totalPoints++;
                });
            }

            // Add connections dengan delay
            if (data.relations && showConnections && data.relations.length > 0) {
                const connectionsTimeout = setTimeout(() => {
                    // Cek apakah request masih valid
                    if (currentMapRequest === null || currentMapRequest.readyState === 4) {
                        data.relations.forEach((relation, index) => {
                            const lineTimeout = setTimeout(() => {
                                if (currentMapRequest === null || currentMapRequest.readyState ===
                                    4) {
                                    addPolyline([
                                        [parseFloat(relation.pju_coords[0]), parseFloat(
                                            relation.pju_coords[1])],
                                        [parseFloat(relation.kwh_coords[0]), parseFloat(
                                            relation.kwh_coords[1])]
                                    ], {
                                        color: '#007bff',
                                        weight: 3,
                                        opacity: 0.7,
                                        dashArray: '8, 8',
                                        className: 'connection-line'
                                    });
                                }
                            }, index * 100);
                            markerTimeouts.push(lineTimeout);
                        });
                    }
                }, 1000);
                markerTimeouts.push(connectionsTimeout);
            }

            // Auto fit bounds jika ada data dan tidak ada kecamatan yang dipilih
            if (totalPoints > 0 && $('#kecamatanFilter').val() === 'all') {
                const fitTimeout = setTimeout(() => {
                    if (currentMapRequest === null || currentMapRequest.readyState === 4) {
                        fitMapToData();
                    }
                }, 2000);
                markerTimeouts.push(fitTimeout);
            }

            console.log(`Map updated with ${totalPoints} individual points`);
        }

        function addIndividualMarkerNoHover(lat, lng, icon, popupContent, tooltipText, markerId, type) {
            const marker = L.marker([lat, lng], {
                    icon: icon
                })
                .bindPopup(popupContent, {
                    maxWidth: 300,
                    className: 'custom-popup'
                })
                .bindTooltip(tooltipText, {
                    permanent: false,
                    direction: 'top',
                    offset: [0, -25],
                    className: 'simple-tooltip'
                });

            // Popup HANYA muncul saat diklik
            marker.on('click', function() {
                this.openPopup();
            });

            markersLayer.addLayer(marker);
            return marker;
        }

        function fitMapToData() {
            const allLayers = markersLayer.getLayers();
            if (allLayers.length > 0) {
                const group = new L.featureGroup(allLayers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        function createKwhPopup(kwh) {
            return `
        <div class="popup-content">
            <div class="popup-header" style="background: linear-gradient(135deg, #dc3545, #c82333);">
                <h6><i class="fas fa-bolt me-2"></i>KWh Meter</h6>
            </div>

            <div class="info-row">
                <div class="info-label">Lokasi:</div>
                <div class="info-value">${kwh.name || 'N/A'}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Gardu:</div>
                <div class="info-value">${kwh.gardu || 'N/A'}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="status-badge status-${kwh.status}">${kwh.status}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Kecamatan:</div>
                <div class="info-value">${kwh.kecamatan || 'N/A'}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Koordinat:</div>
                <div class="info-value">
                    <span class="coordinates-text">${kwh.latitude}, ${kwh.longitude}</span>
                </div>
            </div>

            <button class="detail-button" onclick="showDetail('kwh', '${kwh.id}')">
                <i class="fas fa-info-circle me-1"></i>Detail Lengkap
            </button>
        </div>
    `;
        }

        function createPjuPopup(pju) {
            const headerColor = pju.kondisi === 'baik' ? '#28a745' : '#ffc107';
            const headerIcon = pju.kondisi === 'baik' ? 'fas fa-lightbulb' : 'fas fa-exclamation-triangle';
            const kondisiText = pju.kondisi === 'baik' ? 'BAIK' : 'RUSAK';

            return `
        <div class="popup-content">
            <div class="popup-header" style="background: linear-gradient(135deg, ${headerColor}, ${headerColor}dd);">
                <h6><i class="${headerIcon} me-2"></i>PJU - ${kondisiText}</h6>
            </div>

            <div class="info-row">
                <div class="info-label">Lokasi:</div>
                <div class="info-value">${pju.location || 'N/A'}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="status-badge status-${pju.status}">${pju.status}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Kondisi:</div>
                <div class="info-value">
                    <span class="status-badge status-${pju.kondisi}">${pju.kondisi}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Kecamatan:</div>
                <div class="info-value">${pju.kecamatan || 'N/A'}</div>
            </div>

            ${pju.kwh_name ? `
                                <div class="info-row">
                                    <div class="info-label">KWh:</div>
                                    <div class="info-value">${pju.kwh_name}</div>
                                </div>
                                ` : ''}

            <div class="info-row">
                <div class="info-label">Koordinat:</div>
                <div class="info-value">
                    <span class="coordinates-text">${pju.latitude}, ${pju.longitude}</span>
                </div>
            </div>

            <button class="detail-button" onclick="showDetail('pju', '${pju.id}')">
                <i class="fas fa-info-circle me-1"></i>Detail Lengkap
            </button>
        </div>
    `;
        }

        function updateCounts(data) {
            const kwhCount = data.kwh_meters ? data.kwh_meters.length : 0;
            const pjuCount = data.pjus ? data.pjus.length : 0;
            const connectionCount = data.relations ? data.relations.length : 0;

            $('#visibleCount').text(kwhCount + pjuCount);
            $('#connectionCount').text(connectionCount);
        }

        // FIXED: Event handlers and control functions - sekarang global
        function applyFilters() {
            console.log('Applying filters...');

            const kecamatanId = $('#kecamatanFilter').val();
            const typeFilter = $('input[name="typeFilter"]:checked').val();
            const kecamatanName = $('#kecamatanFilter').find('option:selected').text().split(' (')[0];

            // Reset flag
            filterChanged = false;

            // LANGSUNG clear map untuk feedback visual cepat
            console.log('Clearing map for immediate visual feedback...');
            clearMap();
            clearBoundary();
            $('#kecamatanInfo').removeClass('show');

            // Update UI counts ke 0 untuk feedback langsung
            $('#visibleCount').text('0');
            $('#connectionCount').text('0');

            // LANGSUNG apply filter - akan cancel request sebelumnya dan clear map lagi
            console.log('Starting new filtered data load...');
            loadMapData();

            // Update info message
            let filterMessage = `Filter diterapkan`;
            if (kecamatanId !== 'all') {
                filterMessage += ` untuk ${kecamatanName}`;
            }
            if (typeFilter !== 'all') {
                filterMessage += ` (${typeFilter.toUpperCase()})`;
            }

            showNotification(filterMessage, 'success', 2000);
        }

        function resetFilters() {
            console.log('Resetting filters...');

            // Reset semua filter
            $('#kecamatanFilter').val('all');
            $('input[name="typeFilter"][value="all"]').prop('checked', true);
            $('#boundaryToggle').prop('checked', true);

            // Reset state
            showBoundary = true;
            clearBoundary();
            $('#kecamatanInfo').removeClass('show');
            filterChanged = false;

            // Load data
            loadMapData();

            showNotification('Filter direset', 'info', 2000);
        }

        function toggleConnections() {
            showConnections = !showConnections;
            updateMap(currentData);
            showNotification(
                showConnections ? 'Koneksi ditampilkan' : 'Koneksi disembunyikan',
                'info',
                2000
            );
        }

        function toggleBoundary() {
            showBoundary = $('#boundaryToggle').is(':checked');

            if (!showBoundary) {
                clearBoundary();
                showNotification('Batas kecamatan disembunyikan', 'info', 2000);
            } else {
                const selectedKecamatan = $('#kecamatanFilter').val();
                if (selectedKecamatan !== 'all') {
                    loadKecamatanBoundary(selectedKecamatan);
                    showNotification('Batas kecamatan ditampilkan', 'info', 2000);
                }
            }
        }

        function fitMapBounds() {
            if (boundaryLayer) {
                // Fit ke boundary jika ada
                map.fitBounds(boundaryLayer.getBounds(), {
                    padding: [20, 20]
                });
            } else {
                // Fit ke semua marker
                fitMapToData();
            }
            showNotification('Tampilan disesuaikan', 'info', 2000);
        }

        function centerMap() {
            map.setView(mapConfig.center, mapConfig.zoom);
            showNotification('Peta dikembalikan ke posisi awal', 'info', 2000);
        }

        function refreshMap() {
            console.log('Refreshing map...');

            // Cancel semua request yang sedang berjalan
            if (currentMapRequest) currentMapRequest.abort();
            if (currentStatsRequest) currentStatsRequest.abort();

            // Load ulang
            loadStatistics();
            loadMapData();

            showNotification('Data diperbarui', 'success', 2000);
        }

        function showDetail(type, id) {
            $('#detailModal').modal('show');
            $('#detailModalBody').html(
                '<div class="loading"><i class="fas fa-spinner fa-spin"></i> Memuat detail...</div>');
            $('#shareBtn').hide();

            const item = type === 'kwh' ?
                currentData.kwh_meters?.find(kwh => kwh.id == id) :
                currentData.pjus?.find(pju => pju.id == id);

            if (item) {
                currentDetailData = item;
                displayDetailContent(type, item);
                $('#shareBtn').show();
            } else {
                $('#detailModalBody').html('<div class="text-danger">Data tidak ditemukan</div>');
            }
        }

        function displayDetailContent(type, detail) {
            let content = '';

            if (type === 'kwh') {
                content = `
                        <div class="detail-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-bolt text-danger"></i> Detail KWh Meter</h6>
                                    <table class="table table-borderless">
                                        <tr><td><strong>ID</strong></td><td>${detail.id}</td></tr>
                                        <tr><td><strong>Lokasi</strong></td><td>${detail.name || 'N/A'}</td></tr>
                                        <tr><td><strong>Gardu</strong></td><td>${detail.gardu || 'N/A'}</td></tr>
                                        <tr><td><strong>Status</strong></td><td><span class="status-badge status-${detail.status}">${detail.status}</span></td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-map-marker-alt"></i> Informasi Lokasi</h6>
                                    <table class="table table-borderless">
                                        <tr><td><strong>Koordinat</strong></td><td>${detail.latitude}, ${detail.longitude}</td></tr>
                                        <tr><td><strong>Kecamatan</strong></td><td>${detail.kecamatan || 'N/A'}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
            } else {
                content = `
                        <div class="detail-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-lightbulb text-success"></i> Detail PJU</h6>
                                    <table class="table table-borderless">
                                        <tr><td><strong>ID</strong></td><td>${detail.id}</td></tr>
                                        <tr><td><strong>Lokasi</strong></td><td>${detail.location || 'N/A'}</td></tr>
                                        <tr><td><strong>Status</strong></td><td><span class="status-badge status-${detail.status}">${detail.status}</span></td></tr>
                                        <tr><td><strong>Kondisi</strong></td><td><span class="status-badge status-${detail.kondisi}">${detail.kondisi}</span></td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-map-marker-alt"></i> Informasi Lokasi</h6>
                                    <table class="table table-borderless">
                                        <tr><td><strong>Koordinat</strong></td><td>${detail.latitude}, ${detail.longitude}</td></tr>
                                        <tr><td><strong>Kecamatan</strong></td><td>${detail.kecamatan || 'N/A'}</td></tr>
                                        ${detail.kwh_name ? `<tr><td><strong>KWh Terhubung</strong></td><td>${detail.kwh_name}</td></tr>` : '<tr><td><strong>KWh Terhubung</strong></td><td>Tidak ada</td></tr>'}
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
            }

            $('#detailModalBody').html(content);
        }

        function shareLocation() {
            if (!currentDetailData) return;

            const shareData = {
                title: `${currentDetailData.type === 'kwh' ? 'KWh Meter' : 'PJU'} - ${currentDetailData.name || currentDetailData.location}`,
                text: `Lokasi ${currentDetailData.type === 'kwh' ? 'KWh Meter' : 'PJU'} di ${currentDetailData.kecamatan}`,
                url: `${window.location.origin}${window.location.pathname}?lat=${currentDetailData.latitude}&lng=${currentDetailData.longitude}&zoom=16`
            };

            if (navigator.share) {
                navigator.share(shareData);
            } else {
                const shareText = `${shareData.title}\n${shareData.text}\n${shareData.url}`;
                navigator.clipboard.writeText(shareText).then(() => {
                    showNotification('Link lokasi disalin ke clipboard', 'success');
                });
            }
        }

        // Initialize everything when document is ready
        $(document).ready(function() {
            console.log('Document ready, initializing SIG application...');

            if (initMap()) {
                console.log('Map initialization successful');

                loadStatistics();
                loadMapData();

                // Event handler untuk dropdown kecamatan - TIDAK auto apply filter
                $('#kecamatanFilter').off('change').on('change', function() {
                    const kecamatanId = $(this).val();
                    const kecamatanName = $(this).find('option:selected').text().split(' (')[0];

                    // Tandai bahwa filter telah berubah
                    filterChanged = true;

                    // Hanya update info visual, TIDAK apply filter
                    if (kecamatanId === 'all') {
                        $('#kecamatanInfo').removeClass('show');
                    } else {
                        // Tampilkan preview info kecamatan yang dipilih
                        updateKecamatanPreview(kecamatanName, kecamatanId);
                    }
                });

                // Event handler untuk type filter - juga tidak auto apply
                $('input[name="typeFilter"]').off('change').on('change', function() {
                    // Tandai bahwa filter telah berubah
                    filterChanged = true;

                    const selectedType = $(this).val();
                    console.log('Type filter changed to:', selectedType);
                    // Bisa tambahkan visual indicator jika diperlukan
                });

                // Boundary toggle handler - tetap langsung apply karena ini toggle visual
                $('#boundaryToggle').on('change', toggleBoundary);

                // Auto refresh every 10 minutes
                setInterval(function() {
                    if (document.visibilityState === 'visible') {
                        loadStatistics();
                        if ($('#visibleCount').text() !== '0') {
                            loadMapData();
                        }
                    }
                }, 600000);

                showNotification('Sistem SIG berhasil dimuat!', 'success', 3000);
            } else {
                showNotification('Gagal memuat peta. Silakan refresh halaman.', 'error', 5000);
            }
        });

        // Make functions globally accessible
        window.applyFilters = applyFilters;
        window.resetFilters = resetFilters;
        window.toggleConnections = toggleConnections;
        window.fitMapBounds = fitMapBounds;
        window.centerMap = centerMap;
        window.refreshMap = refreshMap;
        window.showDetail = showDetail;
        window.shareLocation = shareLocation;
        window.updateKecamatanPreview = updateKecamatanPreview;
    </script>
@endpush
