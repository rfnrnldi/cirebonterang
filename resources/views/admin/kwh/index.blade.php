{{-- resources/views/admin/kwh/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola KWh Meter')
@section('page-title', 'Manajemen KWh Meter')

@push('styles')
    <style>
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            border-left: 4px solid #667eea;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }

        .data-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .data-card-header {
            padding: 20px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-filters {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .table th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            padding: 15px;
            color: #495057;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .table td {
            border: none;
            padding: 15px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }

        .btn-action {
            padding: 5px 10px;
            margin: 0 2px;
            border-radius: 6px;
            font-size: 0.8rem;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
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

        .coordinates-badge {
            background: #e3f2fd;
            color: #1976d2;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 0.6rem;
            font-weight: 500;
        }

        .pju-connection {
            background: #f8f9fa;
            padding: 5px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
            border-left: 3px solid #28a745;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        @media (max-width: 768px) {
            .stats-overview {
                grid-template-columns: repeat(2, 1fr);
            }

            .data-card-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-2">
                    <i class="fas fa-bolt me-2 text-primary"></i>
                    Manajemen KWh Meter
                </h4>
                <p class="text-muted mb-0">Kelola data KWh meter di sistem SIG PJU & KWh Meter</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="d-flex gap-2 justify-content-md-end">
                    <a href="{{ route('admin.kwh.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah KWh Meter
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="stats-overview">
        <div class="stat-card">
            <div class="stat-number">{{ $statistics['total_kwh'] ?? $kwhMeters->total() }}</div>
            <div class="text-muted">Total KWh Meter</div>
        </div>
        <div class="stat-card" style="border-left-color: #28a745;">
            <div class="stat-number" style="color: #28a745;">
                {{ $statistics['active_kwh'] ?? $kwhMeters->where('status', 'active')->count() }}
            </div>
            <div class="text-muted">Status Aktif</div>
        </div>
        <div class="stat-card" style="border-left-color: #17a2b8;">
            <div class="stat-number" style="color: #17a2b8;">
                {{ $statistics['kwh_with_pju'] ?? 0 }}
            </div>
            <div class="text-muted">Terhubung PJU</div>
        </div>
        <div class="stat-card" style="border-left-color: #ffc107;">
            <div class="stat-number" style="color: #ffc107;">
                {{ $statistics['kwh_with_coordinates'] ?? 0 }}
            </div>
            <div class="text-muted">Dengan Koordinat</div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="search-filters">
        <form method="GET" action="{{ route('admin.kwh.index') }}" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" name="search"
                        placeholder="Cari ID Pelanggan, tempat, atau gardu..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="status">
                    <option value="all">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance
                    </option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="kecamatan_id">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($kecamatans ?? [] as $kecamatan)
                        <option value="{{ $kecamatan->kode_kecamatan }}"
                            {{ request('kecamatan_id') == $kecamatan->kode_kecamatan ? 'selected' : '' }}>
                            {{ $kecamatan->nama_kecamatan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="coordinates">
                    <option value="all">Semua Koordinat</option>
                    <option value="with_coordinates" {{ request('coordinates') == 'with_coordinates' ? 'selected' : '' }}>
                        Dengan Koordinat</option>
                    <option value="without_coordinates"
                        {{ request('coordinates') == 'without_coordinates' ? 'selected' : '' }}>
                        Tanpa Koordinat</option>
                </select>
            </div>
            <div class="col-md-1">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-fill">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                    @if (request()->hasAny(['search', 'status', 'kecamatan_id', 'coordinates']))
                        <a href="{{ route('admin.kwh.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="data-card">
        <div class="data-card-header">
            <h6 class="mb-0">
                <i class="fas fa-table me-2"></i>
                Data KWh Meter
                @if (request()->hasAny(['search', 'status', 'kecamatan_id', 'coordinates']))
                    <small>({{ $kwhMeters->total() }} hasil untuk pencarian)</small>
                @endif
            </h6>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.import.kwh.form') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-upload me-1"></i>Import
                </a>
                <button class="btn btn-light btn-sm" onclick="refreshData()">
                    <i class="fas fa-sync-alt me-1"></i>Refresh
                </button>
            </div>
        </div>

        @if ($kwhMeters->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="10%">No</th>
                            <th width="15%">ID Pelanggan</th>
                            <th width="20%">Tempat/Lokasi</th>
                            <th width="15%">Nama Gardu</th>
                            <th width="15%">Kecamatan</th>
                            <th width="10%">Koordinat</th>
                            <th width="10%">Status</th>
                            <th width="5%">PJU</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kwhMeters as $index => $kwh)
                            <tr>
                                <td>{{ $kwhMeters->firstItem() + $index }}</td>
                                <td>
                                    <code class="bg-light px-2 py-1 rounded">{{ $kwh->idpel_kwh }}</code>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $kwh->tempat_kwh }}</div>
                                    @if ($kwh->description)
                                        <small class="text-muted">{{ Str::limit($kwh->description, 30) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">{{ $kwh->nama_gardu ?: '-' }}</span>
                                </td>
                                <td>
                                    <small class="text-primary">{{ $kwh->kecamatan->nama_kecamatan ?? '-' }}</small>
                                </td>
                                <td>
                                    @if ($kwh->latitude && $kwh->longitude)
                                        <span class="coordinates-badge"
                                            title="Lat: {{ $kwh->latitude }}, Lng: {{ $kwh->longitude }}">
                                            <i class="fas fa-map-pin"></i> Ada
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $kwh->status }}">
                                        {{ ucfirst($kwh->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $kwh->pjus_count ?? $kwh->pjus->count() }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.kwh.show', $kwh) }}" class="btn btn-info btn-action"
                                            title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.kwh.edit', $kwh) }}" class="btn btn-warning btn-action"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-action" title="Hapus"
                                            onclick="confirmDelete('{{ $kwh->idpel_kwh }}', '{{ addslashes($kwh->tempat_kwh) }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION FIXED -->
            @if ($kwhMeters->hasPages())
                <div
                    style="background: #f8f9fa; border-top: 1px solid #e9ecef; padding: 20px 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <div style="color: #6c757d; font-size: 0.9rem; font-weight: 500;">
                        Menampilkan {{ $kwhMeters->firstItem() }} sampai {{ $kwhMeters->lastItem() }}
                        dari {{ number_format($kwhMeters->total()) }} data
                    </div>

                    <div>
                        {{ $kwhMeters->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-bolt"></i>
                <h5>Belum Ada Data KWh Meter</h5>
                <p class="text-muted">
                    @if (request()->hasAny(['search', 'status', 'kecamatan_id', 'coordinates']))
                        Tidak ditemukan KWh meter dengan kriteria yang dipilih
                        <br>
                        <a href="{{ route('admin.kwh.index') }}" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="fas fa-arrow-left me-1"></i>Lihat Semua Data
                        </a>
                    @else
                        Mulai dengan menambahkan KWh meter pertama
                        <br>
                        <a href="{{ route('admin.kwh.create') }}" class="btn btn-primary btn-sm mt-2">
                            <i class="fas fa-plus me-1"></i>Tambah KWh Meter
                        </a>
                    @endif
                </p>
            </div>
        @endif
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
                    <p>Apakah Anda yakin ingin menghapus KWh meter <strong id="deleteName"></strong>?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong> Tindakan ini akan memutus koneksi dengan PJU yang terkait.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function confirmDelete(id, name) {
            document.getElementById('deleteName').textContent = name;
            // Gunakan URL langsung jika route tidak ada
            document.getElementById('deleteForm').action = `/admin/kwh/${id}`;

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        function showMapView() {
            window.open('{{ route('admin.map.index') }}?type=kwh', '_blank');
        }

        function showOnMap(lat, lng, name) {
            if (lat && lng) {
                const mapUrl =
                    `{{ route('admin.map.index') }}?lat=${lat}&lng=${lng}&zoom=18&marker=${encodeURIComponent(name)}`;
                window.open(mapUrl, '_blank');
            } else {
                alert('Koordinat tidak tersedia untuk lokasi ini');
            }
        }

        function refreshData() {
            window.location.reload();
        }

        // Search on enter key
        document.querySelector('input[name="search"]')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });

        // Add CSRF token to meta for AJAX requests
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }
    </script>
@endpush
