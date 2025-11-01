{{-- resources/views/admin/pju/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola PJU')
@section('page-title', 'Manajemen PJU (Penerangan Jalan Umum)')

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

        .coordinates-badge {
            background: #e3f2fd;
            color: #1976d2;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 0.6rem;
            font-weight: 500;
        }

        .kwh-connection {
            background: #f8f9fa;
            padding: 5px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
            border-left: 3px solid #28a745;
        }

        .no-connection {
            color: #6c757d;
            font-style: italic;
            font-size: 0.8rem;
        }

        .data-source-badge {
            padding: 3px 6px;
            border-radius: 8px;
            font-size: 0.6rem;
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

        .filter-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 2px solid transparent;
            border-radius: 20px;
            background: #f8f9fa;
            color: #495057;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            background: #e9ecef;
            color: #495057;
            text-decoration: none;
        }

        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        /* Simple pagination wrapper styling */
        .pagination-wrapper {
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            /* FIX INI! */
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pagination-info {
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 500;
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

            .filter-buttons {
                justify-content: center;
            }

            .pagination-wrapper {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .pagination-info {
                font-size: 0.85rem;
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
                    <i class="fas fa-lightbulb me-2 text-primary"></i>
                    Manajemen PJU
                </h4>
                <p class="text-muted mb-0">Kelola data Penerangan Jalan Umum (PJU) di sistem SIG</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="d-flex gap-2 justify-content-md-end">
                    <a href="{{ route('admin.pju.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah PJU
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="stats-overview">
        <div class="stat-card">
            <div class="stat-number">{{ $statistics['total_pju'] ?? $pjus->total() }}</div>
            <div class="text-muted">Total PJU</div>
        </div>
        <div class="stat-card" style="border-left-color: #28a745;">
            <div class="stat-number" style="color: #28a745;">
                {{ $statistics['active_pju'] ?? $pjus->where('status', 'active')->count() }}
            </div>
            <div class="text-muted">PJU Aktif</div>
        </div>
        <div class="stat-card" style="border-left-color: #17a2b8;">
            <div class="stat-number" style="color: #17a2b8;">
                {{ $statistics['pju_baik'] ?? $pjus->where('kondisi', 'baik')->count() }}
            </div>
            <div class="text-muted">Kondisi Baik</div>
        </div>
        <div class="stat-card" style="border-left-color: #ffc107;">
            <div class="stat-number" style="color: #ffc107;">
                {{ $statistics['pju_with_kwh'] ?? $pjus->whereNotNull('idpel_kwh_id')->count() }}
            </div>
            <div class="text-muted">Terhubung KWh</div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="search-filters">
        <!-- Filter Jenis Data -->
        <div class="filter-buttons">
            <a href="{{ route('admin.pju.index', array_merge(request()->all(), ['data_source' => 'all'])) }}"
                class="filter-btn {{ request('data_source', 'all') == 'all' ? 'active' : '' }}">
                <i class="fas fa-eye me-1"></i>Semua Data
            </a>
            <a href="{{ route('admin.pju.index', array_merge(request()->all(), ['data_source' => 'legacy'])) }}"
                class="filter-btn {{ request('data_source') == 'legacy' ? 'active' : '' }}">
                <i class="fas fa-database me-1"></i>Data Lama
            </a>
            <a href="{{ route('admin.pju.index', array_merge(request()->all(), ['data_source' => 'new'])) }}"
                class="filter-btn {{ request('data_source') == 'new' ? 'active' : '' }}">
                <i class="fas fa-plus-circle me-1"></i>Data Baru
            </a>
        </div>

        <form method="GET" action="{{ route('admin.pju.index') }}" class="row g-3">
            <!-- Preserve filters -->
            <input type="hidden" name="data_source" value="{{ request('data_source', 'all') }}">

            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" name="search" placeholder="Cari lokasi PJU..."
                        value="{{ request('search') }}">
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
                <select class="form-select" name="kondisi">
                    <option value="all">Semua Kondisi</option>
                    <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ request('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="perbaikan" {{ request('kondisi') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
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
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-fill">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                    @if (request()->hasAny(['search', 'status', 'kondisi', 'kecamatan_id']))
                        <a href="{{ route('admin.pju.index', request()->only(['data_source'])) }}"
                            class="btn btn-outline-secondary">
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
                Data PJU
                @if (request()->hasAny(['search', 'status', 'kondisi', 'kecamatan_id', 'data_source']))
                    <small>({{ $pjus->total() }} hasil untuk pencarian)</small>
                @endif
            </h6>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.import.pju.form') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-upload me-1"></i>Import
                </a>
                <button class="btn btn-light btn-sm" onclick="refreshData()">
                    <i class="fas fa-sync-alt me-1"></i>Refresh
                </button>
            </div>
        </div>

        @if ($pjus->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Lokasi</th>
                            <th width="15%">Kecamatan</th>
                            <th width="10%">Koordinat</th>
                            <th width="15%">Koneksi KWh</th>
                            <th width="8%">Status</th>
                            <th width="8%">Kondisi</th>
                            <th width="7%">Sumber</th>
                            <th width="17%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pjus as $index => $pju)
                            <tr>
                                <td>{{ $pjus->firstItem() + $index }}</td>
                                <td>
                                    <div>
                                        <div class="fw-medium">
                                            <i class="fas fa-lightbulb text-warning me-1"></i>
                                            @if (!empty($pju->lokasi_pju))
                                                {{ $pju->lokasi_pju }}
                                            @elseif(!empty($pju->uraian))
                                                {{ $pju->uraian }}
                                            @else
                                                PJU ID-{{ $pju->id }}
                                            @endif
                                        </div>
                                        <div>
                                            <small class="text-muted">
                                                <strong>ID:</strong> {{ $pju->id }} |
                                                <strong>Jenis:</strong>
                                                {{ $pju->data_source == 'legacy' ? 'Legacy' : 'Baru' }}
                                                @if ($pju->data_source == 'new' && $pju->jenis_sarana)
                                                    | <strong>Sarana:</strong> {{ $pju->jenis_sarana }}
                                                @endif
                                            </small>
                                        </div>
                                        @if ($pju->description)
                                            <small
                                                class="text-muted d-block mt-1">{{ Str::limit($pju->description, 50) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <small class="text-primary">{{ $pju->kecamatan->nama_kecamatan ?? '-' }}</small>
                                </td>
                                <td>
                                    @if ($pju->latitude && $pju->longitude)
                                        <span class="coordinates-badge"
                                            title="Lat: {{ $pju->latitude }}, Lng: {{ $pju->longitude }}">
                                            <i class="fas fa-map-pin"></i> Ada
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($pju->kwhMeter)
                                        <div class="kwh-connection">
                                            <i class="fas fa-bolt me-1"></i>
                                            <div class="fw-semibold">{{ $pju->kwhMeter->idpel_kwh }}</div>
                                            <small>{{ Str::limit($pju->kwhMeter->tempat_kwh, 20) }}</small>
                                        </div>
                                    @else
                                        <span class="no-connection">Tidak terhubung</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $pju->status }}">
                                        {{ ucfirst($pju->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge kondisi-{{ $pju->kondisi }}">
                                        {{ ucfirst($pju->kondisi) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="data-source-badge source-{{ $pju->data_source }}">
                                        {{ $pju->data_source == 'legacy' ? 'Lama' : 'Baru' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.pju.show', $pju) }}" class="btn btn-info btn-action"
                                            title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.pju.edit', $pju) }}" class="btn btn-warning btn-action"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-action" title="Hapus"
                                            onclick="confirmDelete('{{ $pju->id }}', '{{ addslashes($pju->data_source == 'legacy' ? $pju->lokasi_pju : $pju->uraian) }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION - SIMPLE & CLEAN -->
            @if ($pjus->hasPages())
                <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light">
                    <small class="text-muted">
                        Showing {{ $pjus->firstItem() }} to {{ $pjus->lastItem() }} of {{ $pjus->total() }} results
                    </small>

                    <div>
                        {{ $pjus->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-lightbulb"></i>
                <h5>Belum Ada Data PJU</h5>
                <p class="text-muted">
                    @if (request()->hasAny(['search', 'status', 'kondisi', 'kecamatan_id', 'data_source']))
                        Tidak ditemukan PJU dengan kriteria yang dipilih
                        <br>
                        <a href="{{ route('admin.pju.index') }}" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="fas fa-arrow-left me-1"></i>Lihat Semua Data
                        </a>
                    @else
                        Mulai dengan menambahkan PJU pertama
                        <br>
                        <a href="{{ route('admin.pju.create') }}" class="btn btn-primary btn-sm mt-2">
                            <i class="fas fa-plus me-1"></i>Tambah PJU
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
                    <p>Apakah Anda yakin ingin menghapus PJU <strong id="deleteName"></strong>?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan.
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
            document.getElementById('deleteForm').action = `{{ route('admin.pju.index') }}/${id}`;

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        function showMapView() {
            const dataSource = new URLSearchParams(window.location.search).get('data_source') || 'all';
            const kecamatan = new URLSearchParams(window.location.search).get('kecamatan_id') || '';

            let mapUrl = '{{ route('admin.map.index') }}?type=pju';
            if (dataSource !== 'all') mapUrl += `&data_source=${dataSource}`;
            if (kecamatan) mapUrl += `&kecamatan_id=${kecamatan}`;

            window.open(mapUrl, '_blank');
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

        function showConnectionLines() {
            const mapUrl = '{{ route('admin.map.index') }}?type=all&show_connections=true';
            window.open(mapUrl, '_blank');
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

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && e.key === 'm') {
                    e.preventDefault();
                    showMapView();
                }
                if (e.ctrlKey && e.key === 'r') {
                    e.preventDefault();
                    refreshData();
                }
            });
        });
    </script>
@endpush
