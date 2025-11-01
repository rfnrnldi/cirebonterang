{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Overview')

@push('styles')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 140px;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stats-card.kecamatan::before {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stats-card.kwh::before {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stats-card.pju::before {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stats-card.active::before {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stats-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 100%;
        }

        .stats-info {
            flex: 1;
        }

        .stats-number {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
            line-height: 1;
        }

        .stats-card.kecamatan .stats-number {
            color: #667eea;
        }

        .stats-card.kwh .stats-number {
            color: #f5576c;
        }

        .stats-card.pju .stats-number {
            color: #00f2fe;
        }

        .stats-card.active .stats-number {
            color: #43e97b;
        }

        .stats-label {
            color: #6c757d;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .stats-desc {
            color: #9ca3af;
            font-size: 0.75rem;
        }

        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
            opacity: 0.9;
        }

        .stats-card.kecamatan .stats-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stats-card.kwh .stats-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stats-card.pju .stats-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stats-card.active .stats-icon {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            height: 400px;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .quick-action-btn {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 20px 15px;
            text-align: center;
            text-decoration: none;
            color: #495057;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100px;
        }

        .quick-action-btn:hover {
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
            text-decoration: none;
        }

        .quick-action-icon {
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        .quick-action-title {
            font-weight: 600;
            font-size: 0.85rem;
            line-height: 1.2;
        }

        .data-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .data-card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
        }

        .data-card-title {
            font-weight: 600;
            margin: 0;
            color: #495057;
        }

        .table-responsive {
            max-height: 300px;
        }

        .table th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            padding: 12px 15px;
            color: #495057;
            font-size: 0.8rem;
            text-transform: uppercase;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table td {
            border: none;
            padding: 10px 15px;
            vertical-align: middle;
            font-size: 0.85rem;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .status-badge {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .status-maintenance {
            background: #fff3cd;
            color: #856404;
        }

        .kondisi-baik {
            background: #d4edda;
            color: #155724;
        }

        .kondisi-rusak {
            background: #f8d7da;
            color: #721c24;
        }

        .kondisi-perbaikan {
            background: #fff3cd;
            color: #856404;
        }

        .system-info {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-top: 20px;
        }

        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #667eea;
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

        @media (max-width: 768px) {
            .stats-number {
                font-size: 1.8rem;
            }

            .chart-card {
                height: 350px;
            }

            .chart-container {
                height: 250px;
            }

            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-card {
                height: 120px;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stats-card kecamatan">
                <div class="stats-content">
                    <div class="stats-info">
                        <div class="stats-number" id="totalKecamatan">{{ $stats['overview']['total_kecamatan'] ?? 0 }}</div>
                        <div class="stats-label">Total Kecamatan</div>
                        <div class="stats-desc">Area administratif</div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card kwh">
                <div class="stats-content">
                    <div class="stats-info">
                        <div class="stats-number" id="totalKwh">{{ $stats['overview']['total_kwh'] ?? 0 }}</div>
                        <div class="stats-label">KWh Meter</div>
                        <div class="stats-desc">Total meter listrik</div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card pju">
                <div class="stats-content">
                    <div class="stats-info">
                        <div class="stats-number" id="totalPju">{{ $stats['overview']['total_pju'] ?? 0 }}</div>
                        <div class="stats-label">Total PJU</div>
                        <div class="stats-desc">Penerangan jalan</div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card active">
                <div class="stats-content">
                    <div class="stats-info">
                        <div class="stats-number" id="totalActive">{{ $stats['overview']['total_active'] ?? 0 }}</div>
                        <div class="stats-label">Total Aktif</div>
                        <div class="stats-desc">Fasilitas berfungsi</div>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="chart-card">
                <h6 class="mb-3">
                    <i class="fas fa-chart-pie me-2"></i>Status Fasilitas
                </h6>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-card">
                <h6 class="mb-3">
                    <i class="fas fa-chart-bar me-2"></i>Kondisi PJU
                </h6>
                <div class="chart-container">
                    <canvas id="kondisiChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Tables -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="data-card">
                <div class="data-card-header">
                    <h6 class="data-card-title">
                        <i class="fas fa-bolt me-2"></i>KWh Meter Terbaru
                    </h6>
                    <a href="{{ route('admin.kwh.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Lokasi</th>
                                <th>Kecamatan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="recentKwhTable">
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <div class="loading-spinner me-2"></div>
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="data-card">
                <div class="data-card-header">
                    <h6 class="data-card-title">
                        <i class="fas fa-lightbulb me-2"></i>PJU Terbaru
                    </h6>
                    <a href="{{ route('admin.pju.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Lokasi</th>
                                <th>Kondisi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="recentPjuTable">
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <div class="loading-spinner me-2"></div>
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            loadDashboardData();

            // Auto refresh every 5 minutes
            setInterval(loadDashboardData, 300000);
        });

        function loadDashboardData() {
            $.get('{{ route('admin.ajax.dashboard-stats') }}')
                .done(function(data) {
                    updateStatistics(data);
                    updateCharts(data);
                    updateRecentData();
                    $('#lastDataUpdate').text(new Date().toLocaleString('id-ID'));
                })
                .fail(function() {
                    console.error('Failed to load dashboard data');
                });
        }

        function updateStatistics(data) {
            $('#totalKecamatan').text(data.overview.total_kecamatan);
            $('#totalKwh').text(data.overview.total_kwh);
            $('#totalPju').text(data.overview.total_pju);
            $('#totalActive').text(data.overview.total_active);
        }

        function updateCharts(data) {
            // Status Chart (Doughnut)
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['KWh Aktif', 'KWh Tidak Aktif', 'PJU Aktif', 'PJU Tidak Aktif'],
                    datasets: [{
                        data: [
                            data.status_breakdown.kwh.active,
                            data.status_breakdown.kwh.inactive,
                            data.status_breakdown.pju.active,
                            data.status_breakdown.pju.inactive
                        ],
                        backgroundColor: [
                            '#f5576c',
                            '#6c757d',
                            '#00f2fe',
                            '#ffc107'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });

            // Kondisi Chart (Bar)
            const kondisiCtx = document.getElementById('kondisiChart').getContext('2d');
            new Chart(kondisiCtx, {
                type: 'bar',
                data: {
                    labels: ['PJU Baik', 'PJU Rusak'],
                    datasets: [{
                        label: 'Jumlah',
                        data: [data.kondisi_pju.baik, data.kondisi_pju.rusak],
                        backgroundColor: ['#43e97b', '#f5576c'],
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f1f1'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        function updateRecentData() {
            // Simulated recent data - replace with actual API calls
            setTimeout(() => {
                $('#recentKwhTable').html(`
            <tr>
                <td><small>Gardu Induk Kesambi</small></td>
                <td><small>Kesambi</small></td>
                <td><span class="status-badge status-active">Active</span></td>
            </tr>
            <tr>
                <td><small>GD Lemahwungkuk</small></td>
                <td><small>Lemah Wungkuk</small></td>
                <td><span class="status-badge status-active">Active</span></td>
            </tr>
            <tr>
                <td><small>Trafo Kejaksan</small></td>
                <td><small>Kejaksan</small></td>
                <td><span class="status-badge status-maintenance">Maintenance</span></td>
            </tr>
        `);

                $('#recentPjuTable').html(`
            <tr>
                <td><small>Jl. Siliwangi</small></td>
                <td><span class="status-badge kondisi-baik">Baik</span></td>
                <td><span class="status-badge status-active">Active</span></td>
            </tr>
            <tr>
                <td><small>Jl. Tuparev</small></td>
                <td><span class="status-badge kondisi-rusak">Rusak</span></td>
                <td><span class="status-badge status-inactive">Inactive</span></td>
            </tr>
            <tr>
                <td><small>Jl. Brigjen Dharsono</small></td>
                <td><span class="status-badge kondisi-baik">Baik</span></td>
                <td><span class="status-badge status-active">Active</span></td>
            </tr>
        `);
            }, 1000);
        }

        function refreshDashboard() {
            const btn = event.target;
            const originalContent = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Refreshing...';
            btn.disabled = true;

            loadDashboardData();

            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.disabled = false;
            }, 2000);
        }
    </script>
@endpush
