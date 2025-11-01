{{-- resources/views/admin/kecamatan/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Kecamatan')
@section('page-title', 'Manajemen Kecamatan')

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

        .boundary-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 5px;
        }

        .has-boundary {
            background-color: #28a745;
        }

        .no-boundary {
            background-color: #dc3545;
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

            .table-responsive {
                font-size: 0.9rem;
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
                    <i class="fas fa-map-marked me-2 text-primary"></i>
                    Manajemen Kecamatan
                </h4>
                <p class="text-muted mb-0">Kelola data kecamatan di sistem SIG PJU & KWh Meter</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="d-flex gap-2 justify-content-md-end">
                    {{-- <a href="{{ route('admin.settings.boundaries.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-map me-1"></i>Kelola Boundary
                    </a> --}}
                    <a href="{{ route('admin.kecamatan.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Kecamatan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="stats-overview">
        <div class="stat-card">
            <div class="stat-number">{{ $statistics['total_kecamatan'] ?? $kecamatans->total() }}</div>
            <div class="text-muted">Total Kecamatan</div>
        </div>
        <div class="stat-card" style="border-left-color: #ffc107;">
            <div class="stat-number" style="color: #ffc107;">
                {{ $statistics['total_kwh'] ?? $kecamatans->sum('kwh_meters_count') }}
            </div>
            <div class="text-muted">Total KWh Meter</div>
        </div>
        <div class="stat-card" style="border-left-color: #17a2b8;">
            <div class="stat-number" style="color: #17a2b8;">
                {{ $statistics['total_pju'] ?? $kecamatans->sum('pjus_count') }}
            </div>
            <div class="text-muted">Total PJU</div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="search-filters">
        <form method="GET" action="{{ route('admin.kecamatan.index') }}" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" name="search" placeholder="Cari kecamatan..."
                        value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="boundary_status">
                    <option value="all">Semua Boundary</option>
                    <option value="with_boundary" {{ request('boundary_status') == 'with_boundary' ? 'selected' : '' }}>
                        Dengan Boundary</option>
                    <option value="without_boundary"
                        {{ request('boundary_status') == 'without_boundary' ? 'selected' : '' }}>
                        Tanpa Boundary</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="data_status">
                    <option value="all">Semua Data</option>
                    <option value="with_data" {{ request('data_status') == 'with_data' ? 'selected' : '' }}>
                        Ada Data</option>
                    <option value="without_data" {{ request('data_status') == 'without_data' ? 'selected' : '' }}>
                        Kosong</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-fill">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                    @if (request()->hasAny(['search', 'boundary_status', 'data_status']))
                        <a href="{{ route('admin.kecamatan.index') }}" class="btn btn-outline-secondary">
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
                Data Kecamatan
                @if (request()->hasAny(['search', 'boundary_status', 'data_status']))
                    <small>({{ $kecamatans->total() }} hasil untuk pencarian)</small>
                @endif
            </h6>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.import.kecamatan.form') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-upload me-1"></i>Import
                </a>
                <button class="btn btn-light btn-sm" onclick="refreshData()">
                    <i class="fas fa-sync-alt me-1"></i>Refresh
                </button>
            </div>
        </div>

        @if ($kecamatans->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="10%">No</th>
                            <th width="15%">Kode</th>
                            <th width="25%">Nama Kecamatan</th>
                            <th width="10%">KWh</th>
                            <th width="10%">PJU</th>
                            <th width="10%">Total Asset</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kecamatans as $index => $kecamatan)
                            <tr>
                                <td>{{ $kecamatans->firstItem() + $index }}</td>
                                <td>
                                    <code class="bg-light px-2 py-1 rounded">{{ $kecamatan->kode_kecamatan }}</code>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $kecamatan->nama_kecamatan }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-warning">{{ $kecamatan->kwh_meters_count ?? 0 }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $kecamatan->pjus_count ?? 0 }}</span>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-primary">{{ ($kecamatan->kwh_meters_count ?? 0) + ($kecamatan->pjus_count ?? 0) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.kecamatan.show', $kecamatan) }}"
                                            class="btn btn-info btn-action" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.kecamatan.edit', $kecamatan) }}"
                                            class="btn btn-warning btn-action" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-action" title="Hapus"
                                            onclick="confirmDelete('{{ $kecamatan->id }}', '{{ $kecamatan->nama_kecamatan }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($kecamatans->hasPages())
                <div class="d-flex justify-content-between align-items-center p-3 border-top">
                    <div class="text-muted">
                        Menampilkan {{ $kecamatans->firstItem() }} sampai {{ $kecamatans->lastItem() }}
                        dari {{ $kecamatans->total() }} data
                    </div>
                    {{ $kecamatans->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-map-marked-alt"></i>
                <h5>Belum Ada Data Kecamatan</h5>
                <p class="text-muted">
                    @if (request()->hasAny(['search', 'boundary_status', 'data_status']))
                        Tidak ditemukan kecamatan dengan kriteria yang dipilih
                        <br>
                        <a href="{{ route('admin.kecamatan.index') }}" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="fas fa-arrow-left me-1"></i>Lihat Semua Data
                        </a>
                    @else
                        Mulai dengan menambahkan kecamatan pertama
                        <br>
                        <a href="{{ route('admin.kecamatan.create') }}" class="btn btn-primary btn-sm mt-2">
                            <i class="fas fa-plus me-1"></i>Tambah Kecamatan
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
                    <p>Apakah Anda yakin ingin menghapus kecamatan <strong id="deleteName"></strong>?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan.
                        Pastikan tidak ada KWh meter atau PJU yang masih terkait.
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

    <!-- Generate Boundary Modal -->
    <div class="modal fade" id="generateBoundaryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-map text-primary me-2"></i>
                        Generate Boundary
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Generate boundary otomatis untuk kecamatan <strong id="boundaryKecamatanName"></strong>?</p>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Info:</strong> Boundary akan dibuat berdasarkan titik koordinat KWh dan PJU yang ada di
                        kecamatan ini.
                    </div>
                    <div class="mb-3">
                        <label for="boundaryColor" class="form-label">Warna Boundary</label>
                        <input type="color" class="form-control form-control-color" id="boundaryColor"
                            value="#007bff">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="doGenerateBoundary()">
                        <i class="fas fa-magic me-1"></i>Generate
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let selectedKecamatanId = null;

        function confirmDelete(id, name) {
            document.getElementById('deleteName').textContent = name;
            document.getElementById('deleteForm').action = `/admin/kecamatan/${id}`;

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        function generateBoundary(kecamatanId) {
            selectedKecamatanId = kecamatanId;

            // Find kecamatan name
            const kecamatanName = document.querySelector(`code:contains(${kecamatanId})`);
            document.getElementById('boundaryKecamatanName').textContent = kecamatanId;

            const modal = new bootstrap.Modal(document.getElementById('generateBoundaryModal'));
            modal.show();
        }


        function refreshData() {
            window.location.reload();
        }

        // Auto-submit search form on Enter
        document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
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
