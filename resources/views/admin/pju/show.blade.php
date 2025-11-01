{{-- resources/views/admin/pju/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail PJU')
@section('page-title', 'Detail PJU')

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

        .kondisi-baik {
            background: #d1ecf1;
            color: #0c5460;
        }

        .kondisi-rusak {
            background: #fff3cd;
            color: #856404;
        }

        .kondisi-perbaikan {
            background: #f8d7da;
            color: #721c24;
        }

        .data-source-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .source-legacy {
            background: #e9ecef;
            color: #495057;
        }

        .source-new {
            background: #d4edda;
            color: #155724;
        }

        .coordinates-display {
            background: #e3f2fd;
            color: #1976d2;
            padding: 8px 12px;
            border-radius: 8px;
            font-family: monospace;
            font-weight: 600;
        }

        .kwh-connection-card {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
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

        .photo-container {
            max-height: 300px;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #e9ecef;
        }

        .photo-container img {
            width: 100%;
            height: auto;
            object-fit: cover;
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

        .maintenance-history {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .timeline-item {
            position: relative;
            padding-left: 30px;
            margin-bottom: 15px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 5px;
            width: 8px;
            height: 8px;
            background: #667eea;
            border-radius: 50%;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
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
                            <a href="{{ route('admin.pju.index') }}">PJU</a>
                        </li>
                        <li class="breadcrumb-item active">
                            {{ $pju->data_source == 'legacy' ? $pju->lokasi_pju : $pju->uraian }}</li>
                    </ol>
                </nav>

                <!-- Header Card -->
                <div class="detail-card">
                    <div class="detail-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1">
                                    <i class="fas fa-lightbulb me-2"></i>
                                    {{ $pju->data_source == 'legacy' ? $pju->lokasi_pju : $pju->uraian }}
                                </h4>
                                <p class="mb-0 opacity-75">
                                    PJU ID: {{ $pju->id }} |
                                    {{ $pju->kecamatan->nama_kecamatan ?? 'Kecamatan tidak diketahui' }}
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                @if ($pju->latitude && $pju->longitude)
                                    <button class="btn btn-light btn-sm" onclick="showOnMap()">
                                        <i class="fas fa-map-marker-alt me-1"></i>Lihat di Peta
                                    </button>
                                @endif
                                <a href="{{ route('admin.pju.edit', $pju) }}" class="btn btn-warning btn-sm">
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
                                    <span class="info-label">ID PJU</span>
                                    <span class="info-value">
                                        <code class="bg-light px-2 py-1 rounded">{{ $pju->id }}</code>
                                    </span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Jenis Data</span>
                                    <span class="info-value">
                                        <span class="data-source-badge source-{{ $pju->data_source }}">
                                            {{ $pju->data_source == 'legacy' ? 'Data Legacy' : 'Data Baru' }}
                                        </span>
                                    </span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Lokasi</span>
                                    <span
                                        class="info-value">{{ $pju->data_source == 'legacy' ? $pju->lokasi_pju : $pju->uraian }}</span>
                                </div>

                                @if ($pju->data_source == 'new')
                                    <div class="info-row">
                                        <span class="info-label">Jenis Sarana</span>
                                        <span class="info-value">{{ $pju->jenis_sarana ?: '-' }}</span>
                                    </div>
                                @endif

                                <div class="info-row">
                                    <span class="info-label">Status Operasional</span>
                                    <span class="info-value">
                                        <span class="status-badge status-{{ $pju->status }}">
                                            {{ ucfirst($pju->status) }}
                                        </span>
                                    </span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Kondisi Fisik</span>
                                    <span class="info-value">
                                        <span class="status-badge kondisi-{{ $pju->kondisi }}">
                                            {{ ucfirst($pju->kondisi) }}
                                        </span>
                                    </span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Kecamatan</span>
                                    <span class="info-value">
                                        @if ($pju->kecamatan)
                                            <a href="{{ route('admin.kecamatan.show', $pju->kecamatan) }}"
                                                class="text-primary">
                                                {{ $pju->kecamatan->nama_kecamatan }}
                                            </a>
                                        @else
                                            <span class="text-muted">Tidak ada</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Koordinat</span>
                                    <span class="info-value">
                                        @if ($pju->latitude && $pju->longitude)
                                            <span class="coordinates-display">
                                                {{ $pju->latitude }}, {{ $pju->longitude }}
                                            </span>
                                        @else
                                            <span class="text-muted">Tidak tersedia</span>
                                        @endif
                                    </span>
                                </div>

                                @if ($pju->description)
                                    <div class="info-row">
                                        <span class="info-label">Deskripsi</span>
                                        <span class="info-value">{{ $pju->description }}</span>
                                    </div>
                                @endif

                                <div class="info-row">
                                    <span class="info-label">Dibuat</span>
                                    <span class="info-value">{{ $pju->created_at->format('d/m/Y H:i') }}</span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Terakhir Diperbarui</span>
                                    <span class="info-value">{{ $pju->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Spesifikasi Teknis (untuk data baru) -->
                        @if ($pju->data_source == 'new')
                            <div class="detail-card">
                                <div class="detail-section">
                                    <h6 class="section-title">
                                        <i class="fas fa-cog me-2"></i>Spesifikasi Teknis
                                    </h6>

                                    <div class="info-row">
                                        <span class="info-label">Tahun Pengadaan</span>
                                        <span class="info-value">{{ $pju->tahun_pengadaan ?: '-' }}</span>
                                    </div>

                                    <div class="info-row">
                                        <span class="info-label">Sumber Dana</span>
                                        <span class="info-value">{{ $pju->sumber_dana ?: '-' }}</span>
                                    </div>

                                    <div class="info-row">
                                        <span class="info-label">Nomor Inventaris</span>
                                        <span class="info-value">
                                            @if ($pju->nomor_inv)
                                                <code class="bg-light px-2 py-1 rounded">{{ $pju->nomor_inv }}</code>
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>

                                    <div class="info-row">
                                        <span class="info-label">Jenis Tiang</span>
                                        <span class="info-value">{{ $pju->f1 ?: '-' }}</span>
                                    </div>

                                    <div class="info-row">
                                        <span class="info-label">Jenis Lampu/Watt</span>
                                        <span class="info-value">{{ $pju->f10 ?: '-' }}</span>
                                    </div>

                                    <div class="info-row">
                                        <span class="info-label">Tinggi Tiang</span>
                                        <span class="info-value">{{ $pju->ukuran ?: '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Koneksi KWh Meter -->
                        <div class="detail-card">
                            <div class="detail-section">
                                <h6 class="section-title">
                                    <i class="fas fa-bolt me-2"></i>Koneksi KWh Meter
                                </h6>

                                @if ($pju->kwhMeter)
                                    <div class="kwh-connection-card">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0">
                                                <i class="fas fa-bolt text-success me-2"></i>
                                                Terhubung dengan KWh Meter
                                            </h6>
                                            <span
                                                class="badge bg-{{ $pju->kwhMeter->status == 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($pju->kwhMeter->status) }}
                                            </span>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong>ID Pelanggan:</strong> {{ $pju->kwhMeter->idpel_kwh }}<br>
                                                <strong>Lokasi:</strong> {{ $pju->kwhMeter->tempat_kwh }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Gardu:</strong> {{ $pju->kwhMeter->nama_gardu ?: '-' }}<br>
                                                <strong>Kecamatan:</strong>
                                                {{ $pju->kwhMeter->kecamatan->nama_kecamatan ?? '-' }}
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <a href="{{ route('admin.kwh.show', $pju->kwhMeter) }}"
                                                class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-eye me-1"></i>Detail KWh Meter
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-bolt text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                                        <p class="text-muted mt-2">PJU ini belum terhubung dengan KWh meter</p>
                                        @if ($pju->data_source == 'legacy')
                                            <a href="{{ route('admin.pju.edit', $pju) }}"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-link me-1"></i>Hubungkan dengan KWh Meter
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Maintenance History -->
                        @if ($pju->last_maintenance || $pju->kondisi != 'baik')
                            <div class="detail-card">
                                <div class="detail-section">
                                    <h6 class="section-title">
                                        <i class="fas fa-wrench me-2"></i>Riwayat Maintenance
                                    </h6>

                                    <div class="maintenance-history">
                                        @if ($pju->last_maintenance)
                                            <div class="timeline-item">
                                                <strong>{{ $pju->last_maintenance->format('d/m/Y') }}</strong>
                                                <br>
                                                <small class="text-muted">Maintenance terakhir - Status:
                                                    {{ ucfirst($pju->kondisi) }}</small>
                                            </div>
                                        @endif

                                        <div class="timeline-item">
                                            <strong>{{ $pju->created_at->format('d/m/Y') }}</strong>
                                            <br>
                                            <small class="text-muted">PJU ditambahkan ke sistem</small>
                                        </div>
                                    </div>

                                    @if ($pju->kondisi == 'rusak')
                                        <div class="alert alert-warning mt-3">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Perhatian:</strong> PJU ini dalam kondisi rusak dan memerlukan
                                            perbaikan.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Sidebar Info -->
                    <div class="col-lg-4">
                        <!-- Foto PJU -->
                        @if ($pju->data_source == 'new' && $pju->url_foto)
                            <div class="detail-card">
                                <div class="detail-section">
                                    <h6 class="section-title">
                                        <i class="fas fa-camera me-2"></i>Foto PJU
                                    </h6>

                                    <div class="photo-container">
                                        <img src="{{ $pju->url_foto }}" alt="Foto PJU"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                        <div style="display: none;"
                                            class="d-flex align-items-center justify-content-center h-100 bg-light">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-image" style="font-size: 3rem;"></i>
                                                <p class="mt-2">Foto tidak dapat dimuat</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-2">
                                        <a href="{{ $pju->url_foto }}" target="_blank"
                                            class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-external-link-alt me-1"></i>Lihat Foto Asli
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Peta Lokasi -->
                        @if ($pju->latitude && $pju->longitude)
                            <div class="detail-card">
                                <div class="detail-section">
                                    <h6 class="section-title">
                                        <i class="fas fa-map me-2"></i>Lokasi di Peta
                                    </h6>

                                    <div class="map-container">
                                        <div class="text-center">
                                            <i class="fas fa-map-marker-alt text-primary" style="font-size: 3rem;"></i>
                                            <p class="mt-2 mb-2">
                                                <strong>{{ $pju->data_source == 'legacy' ? $pju->lokasi_pju : $pju->uraian }}</strong>
                                            </p>
                                            <small class="text-muted">{{ $pju->latitude }}, {{ $pju->longitude }}</small>
                                            <br>
                                            <button class="btn btn-primary btn-sm mt-2" onclick="showOnMap()">
                                                <i class="fas fa-external-link-alt me-1"></i>Buka di Peta
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- PJU Terdekat -->
                        @if (isset($nearbyPjus) && $nearbyPjus->count() > 0)
                            <div class="detail-card">
                                <div class="detail-section">
                                    <h6 class="section-title">
                                        <i class="fas fa-compass me-2"></i>PJU Terdekat
                                    </h6>

                                    @foreach ($nearbyPjus as $nearby)
                                        <div class="nearby-item">
                                            <div>
                                                <strong>{{ $nearby->data_source == 'legacy' ? $nearby->lokasi_pju : $nearby->uraian }}</strong>
                                                <br>
                                                <small class="text-muted">ID: {{ $nearby->id }}</small>
                                            </div>
                                            <span class="distance-badge">
                                                {{ number_format($nearby->distance, 2) }} km
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="detail-card">
                            <div class="detail-section">
                                <h6 class="section-title">
                                    <i class="fas fa-cogs me-2"></i>Aksi
                                </h6>

                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.pju.edit', $pju) }}" class="btn btn-warning">
                                        <i class="fas fa-edit me-2"></i>Edit PJU
                                    </a>

                                    <button class="btn btn-outline-primary" onclick="toggleStatus()">
                                        <i class="fas fa-power-off me-2"></i>
                                        {{ $pju->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>

                                    <button class="btn btn-outline-info" onclick="toggleKondisi()">
                                        <i class="fas fa-wrench me-2"></i>
                                        Ubah Kondisi ({{ ucfirst($pju->kondisi) }})
                                    </button>

                                    @if ($pju->latitude && $pju->longitude)
                                        <button class="btn btn-outline-success" onclick="showOnMap()">
                                            <i class="fas fa-map-marker-alt me-2"></i>Lihat di Peta
                                        </button>
                                    @endif

                                    @if ($pju->data_source == 'legacy' && !$pju->kwhMeter)
                                        <a href="{{ route('admin.kwh.create') }}?pju={{ $pju->id }}"
                                            class="btn btn-outline-secondary">
                                            <i class="fas fa-plus me-2"></i>Tambah KWh Terhubung
                                        </a>
                                    @endif

                                    <hr>

                                    <button class="btn btn-outline-danger" onclick="confirmDelete()">
                                        <i class="fas fa-trash me-2"></i>Hapus PJU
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
                    <p>Apakah Anda yakin ingin menghapus PJU
                        <strong>{{ $pju->data_source == 'legacy' ? $pju->lokasi_pju : $pju->uraian }}</strong>?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong>
                        @if ($pju->kwhMeter)
                            PJU ini terhubung dengan KWh meter {{ $pju->kwhMeter->idpel_kwh }}.
                            Menghapus PJU akan memutus koneksi tersebut.
                        @else
                            Tindakan ini tidak dapat dibatalkan.
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.pju.destroy', $pju) }}" method="POST" style="display: inline;">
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
            const lat = {{ $pju->latitude ?? 'null' }};
            const lng = {{ $pju->longitude ?? 'null' }};

            if (lat && lng) {
                // Option 1: Open in admin map
                const adminMapUrl =
                    `{{ route('admin.map.index') }}?lat=${lat}&lng=${lng}&zoom=18&marker={{ urlencode($pju->data_source == 'legacy' ? $pju->lokasi_pju : $pju->uraian) }}`;

                // Option 2: Open in Google Maps
                const googleMapUrl = `https://www.google.com/maps?q=${lat},${lng}&z=18`;

                // Ask user preference
                if (confirm('Pilih peta yang akan dibuka:\nOK = Peta Admin SIG\nCancel = Google Maps')) {
                    window.open(adminMapUrl, '_blank');
                } else {
                    window.open(googleMapUrl, '_blank');
                }
            } else {
                alert('Koordinat tidak tersedia untuk PJU ini');
            }
        }

        function toggleStatus() {
            const currentStatus = '{{ $pju->status }}';
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

            let confirmMessage = `Apakah Anda yakin ingin mengubah status PJU menjadi ${newStatus}?`;

            if (confirm(confirmMessage)) {
                // Make AJAX request to toggle status
                fetch(`{{ route('admin.pju.toggle-status', $pju) }}`, {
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

        function toggleKondisi() {
            const currentKondisi = '{{ $pju->kondisi }}';
            let newKondisi = 'baik';

            if (currentKondisi === 'baik') {
                newKondisi = 'rusak';
            } else if (currentKondisi === 'rusak') {
                newKondisi = 'perbaikan';
            } else {
                newKondisi = 'baik';
            }

            let confirmMessage = `Apakah Anda yakin ingin mengubah kondisi PJU menjadi ${newKondisi}?`;

            if (confirm(confirmMessage)) {
                // Make AJAX request to toggle kondisi
                fetch(`{{ route('admin.pju.toggle-kondisi', $pju) }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Refresh page to show updated kondisi
                            location.reload();
                        } else {
                            alert('Gagal mengubah kondisi: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat mengubah kondisi');
                    });
            }
        }

        function confirmDelete() {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        // Initialize tooltips and interactions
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

            // Auto-refresh page every 5 minutes if status is maintenance
            const status = '{{ $pju->status }}';
            if (status === 'maintenance') {
                setInterval(() => {
                    if (!document.hidden) {
                        fetch(window.location.href, {
                                method: 'GET',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => {
                                if (response.ok) {
                                    // Check if status changed
                                    return response.text();
                                }
                            })
                            .catch(error => {
                                console.log('Auto-refresh failed:', error);
                            });
                    }
                }, 300000); // 5 minutes
            }

            // Add loading states to action buttons
            document.querySelectorAll('button[onclick], a.btn').forEach(btn => {
                if (btn.getAttribute('onclick') || btn.href) {
                    btn.addEventListener('click', function() {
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
                window.location.href = '{{ route('admin.pju.edit', $pju) }}';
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
    </script>
@endpush
