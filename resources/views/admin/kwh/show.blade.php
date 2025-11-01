{{-- resources/views/admin/kwh/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail KWh Meter')
@section('page-title', 'Detail KWh Meter')

@push('styles')
    <style>
        .detail-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 25px;
        }

        .detail-card-header {
            padding: 20px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .detail-section {
            padding: 25px;
            border-bottom: 1px solid #e9ecef;
        }

        .detail-section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 20px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e9ecef;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #6c757d;
            min-width: 150px;
        }

        .info-value {
            color: #495057;
            flex: 1;
            text-align: right;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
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

        .coordinates-display {
            background: #e3f2fd;
            color: #1976d2;
            padding: 8px 12px;
            border-radius: 8px;
            font-family: monospace;
            font-weight: 600;
        }

        .pju-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .pju-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
        }

        .pju-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 10px;
        }

        .pju-title {
            font-weight: 600;
            color: #495057;
            margin: 0;
        }

        .pju-badges {
            display: flex;
            gap: 5px;
        }

        .map-container {
            height: 300px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .nearby-item {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .distance-badge {
            background: #17a2b8;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .detail-section {
                padding: 20px;
            }

            .info-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .info-value {
                text-align: left;
                margin-top: 5px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.kwh.index') }}">KWh Meter</a>
                        </li>
                        <li class="breadcrumb-item active">{{ $kwh->idpel_kwh }}</li>
                    </ol>
                </nav>

                <!-- Header Card -->
                <div class="detail-card">
                    <div class="detail-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1">
                                    <i class="fas fa-bolt me-2"></i>
                                    KWh Meter: {{ $kwh->idpel_kwh }}
                                </h4>
                                <p class="mb-0 opacity-75">{{ $kwh->tempat_kwh }}</p>
                            </div>
                            <div class="d-flex gap-2">
                                @if ($kwh->latitude && $kwh->longitude)
                                    <button class="btn btn-light btn-sm" onclick="showOnMap()">
                                        <i class="fas fa-map-marker-alt me-1"></i>Lihat di Peta
                                    </button>
                                @endif
                                <a href="{{ route('admin.kwh.edit', $kwh) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Informasi Utama -->
                    <div class="col-lg-8">
                        <div class="detail-card">
                            <div class="detail-section">
                                <h6 class="section-title">
                                    <i class="fas fa-info-circle me-2"></i>Informasi Utama
                                </h6>

                                <div class="info-row">
                                    <span class="info-label">ID Pelanggan</span>
                                    <span class="info-value">
                                        <code class="bg-light px-2 py-1 rounded">{{ $kwh->idpel_kwh }}</code>
                                    </span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Tempat/Lokasi</span>
                                    <span class="info-value">{{ $kwh->tempat_kwh }}</span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Nama Gardu</span>
                                    <span class="info-value">{{ $kwh->nama_gardu ?: '-' }}</span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Status</span>
                                    <span class="info-value">
                                        <span class="status-badge status-{{ $kwh->status }}">
                                            {{ ucfirst($kwh->status) }}
                                        </span>
                                    </span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Kecamatan</span>
                                    <span class="info-value">
                                        <a href="{{ route('admin.kecamatan.show', $kwh->kecamatan) }}"
                                            class="text-primary">
                                            {{ $kwh->kecamatan->nama_kecamatan ?? '-' }}
                                        </a>
                                    </span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Koordinat</span>
                                    <span class="info-value">
                                        @if ($kwh->latitude && $kwh->longitude)
                                            <span class="coordinates-display">
                                                {{ $kwh->latitude }}, {{ $kwh->longitude }}
                                            </span>
                                        @else
                                            <span class="text-muted">Tidak tersedia</span>
                                        @endif
                                    </span>
                                </div>

                                @if ($kwh->description)
                                    <div class="info-row">
                                        <span class="info-label">Deskripsi</span>
                                        <span class="info-value">{{ $kwh->description }}</span>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Info -->
                    <div class="col-lg-4">
                        <!-- Statistik -->
                        <div class="detail-card">
                            <div class="detail-section">
                                <h6 class="section-title">
                                    <i class="fas fa-cogs me-2"></i>Aksi
                                </h6>

                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.kwh.edit', $kwh) }}" class="btn btn-warning">
                                        <i class="fas fa-edit me-2"></i>Edit KWh Meter
                                    </a>

                                    <button class="btn btn-outline-primary" onclick="toggleStatus()">
                                        <i class="fas fa-power-off me-2"></i>
                                        {{ $kwh->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>

                                    @if ($kwh->latitude && $kwh->longitude)
                                        <button class="btn btn-outline-success" onclick="showOnMap()">
                                            <i class="fas fa-map-marker-alt me-2"></i>Lihat di Peta
                                        </button>
                                    @endif

                                    <a href="{{ route('admin.pju.create') }}?kwh={{ $kwh->idpel_kwh }}"
                                        class="btn btn-outline-info">
                                        <i class="fas fa-plus me-2"></i>Tambah PJU Terhubung
                                    </a>

                                    <hr>

                                    <button class="btn btn-outline-danger" onclick="confirmDelete()">
                                        <i class="fas fa-trash me-2"></i>Hapus KWh Meter
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                        Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus KWh meter <strong>{{ $kwh->idpel_kwh }}</strong>?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong>
                        @if ($kwh->pjus->count() > 0)
                            KWh meter ini terhubung dengan {{ $kwh->pjus->count() }} PJU.
                            Menghapus KWh meter akan memutus koneksi dengan semua PJU yang terhubung.
                        @else
                            Tindakan ini tidak dapat dibatalkan.
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.kwh.destroy', $kwh) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function showOnMap() {
            const lat = {{ $kwh->latitude ?? 'null' }};
            const lng = {{ $kwh->longitude ?? 'null' }};

            if (lat && lng) {
                // Option 1: Open in admin map
                const adminMapUrl =
                    `{{ route('admin.map.index') }}?lat=${lat}&lng=${lng}&zoom=18&marker={{ urlencode($kwh->tempat_kwh) }}`;

                // Option 2: Open in Google Maps
                const googleMapUrl = `https://www.google.com/maps?q=${lat},${lng}&z=18`;

                // Ask user preference
                if (confirm('Pilih peta yang akan dibuka:\nOK = Peta Admin SIG\nCancel = Google Maps')) {
                    window.open(adminMapUrl, '_blank');
                } else {
                    window.open(googleMapUrl, '_blank');
                }
            } else {
                alert('Koordinat tidak tersedia untuk KWh meter ini');
            }
        }

        function toggleStatus() {
            const currentStatus = '{{ $kwh->status }}';
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            const pjuCount = {{ $kwh->pjus->count() }};

            let confirmMessage = `Apakah Anda yakin ingin mengubah status KWh meter menjadi ${newStatus}?`;

            if (newStatus === 'inactive' && pjuCount > 0) {
                confirmMessage +=
                    `\n\nPeringatan: KWh meter ini terhubung dengan ${pjuCount} PJU. Menonaktifkan KWh meter dapat mempengaruhi status PJU yang terhubung.`;
            }

            if (confirm(confirmMessage)) {
                // Make AJAX request to toggle status
                fetch(`{{ route('admin.kwh.toggle-status', $kwh) }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Refresh page to show updated status
                            location.reload();
                        } else {
                            alert('Gagal mengubah status: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat mengubah status');
                    });
            }
        }

        function confirmDelete() {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            // Add tooltip for coordinates
            const coordElements = document.querySelectorAll('.coordinates-display');
            coordElements.forEach(el => {
                el.title = 'Klik untuk copy koordinat';
                el.style.cursor = 'pointer';
                el.addEventListener('click', function() {
                    navigator.clipboard.writeText(this.textContent.trim()).then(() => {
                        // Show temporary feedback
                        const originalText = this.textContent;
                        this.textContent = 'Copied!';
                        setTimeout(() => {
                            this.textContent = originalText;
                        }, 1000);
                    });
                });
            });

            // Auto-refresh page every 30 seconds if status is maintenance
            const status = '{{ $kwh->status }}';
            if (status === 'maintenance') {
                setInterval(() => {
                    // Check if page is still visible
                    if (!document.hidden) {
                        fetch(window.location.href, {
                                method: 'GET',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => {
                                if (response.ok) {
                                    // Optionally refresh if status changed
                                    return response.text();
                                }
                            })
                            .catch(error => {
                                console.log('Auto-refresh failed:', error);
                            });
                    }
                }, 30000); // 30 seconds
            }

            // Add smooth scroll for internal links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add loading states to action buttons
            document.querySelectorAll('button[onclick], a.btn').forEach(btn => {
                if (btn.getAttribute('onclick') || btn.href) {
                    btn.addEventListener('click', function() {
                        // Add loading state for external links and certain actions
                        if (this.href && this.target === '_blank') {
                            const originalText = this.innerHTML;
                            this.innerHTML = this.innerHTML.replace('fa-external-link-alt',
                                'fa-spinner fa-spin');
                            setTimeout(() => {
                                this.innerHTML = originalText;
                            }, 2000);
                        }
                    });
                }
            });
        });

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + E untuk edit
            if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
                e.preventDefault();
                window.location.href = '{{ route('admin.kwh.edit', $kwh) }}';
            }

            // Ctrl/Cmd + M untuk map
            if ((e.ctrlKey || e.metaKey) && e.key === 'm') {
                e.preventDefault();
                showOnMap();
            }

            // Ctrl/Cmd + Backspace untuk delete
            if ((e.ctrlKey || e.metaKey) && e.key === 'Backspace') {
                e.preventDefault();
                confirmDelete();
            }
        });

        // Add CSRF token to meta if not exists
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }

        // Performance monitoring
        if ('performance' in window) {
            window.addEventListener('load', function() {
                setTimeout(() => {
                    const perfData = performance.getEntriesByType('navigation')[0];
                    if (perfData && perfData.loadEventEnd > 3000) {
                        console.warn('Page load time is slow:', perfData.loadEventEnd + 'ms');
                    }
                }, 0);
            });
        }
    </script>
@endpush
