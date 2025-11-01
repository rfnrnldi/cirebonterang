{{-- resources/views/admin/perbaikan/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Data Perbaikan')
@section('page-title', 'Manajemen Data Perbaikan')

@push('styles')
    <style>
        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .stats-mini {
            background: white;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }

        .stats-mini:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .stats-number {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stats-label {
            font-size: 0.8rem;
            color: #6c757d;
            font-weight: 600;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .table-header {
            background: #f8f9fa;
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-action {
            padding: 4px 8px;
            font-size: 0.75rem;
            margin: 1px;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }

        .bulk-actions {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: none;
        }

        .bulk-actions.show {
            display: block;
        }

        .photo-preview {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .photo-preview:hover {
            transform: scale(1.5);
        }

        .status-badge {
            cursor: pointer;
            transition: all 0.2s;
        }

        .status-badge:hover {
            opacity: 0.8;
        }
    </style>
@endpush

@section('content')
    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stats-mini">
                <div class="stats-number text-primary">{{ $stats['total'] }}</div>
                <div class="stats-label">Total Perbaikan</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-mini">
                <div class="stats-number text-success">{{ $stats['bulan_ini'] }}</div>
                <div class="stats-label">Bulan Ini</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-mini">
                <div class="stats-number text-info">{{ $stats['minggu_ini'] }}</div>
                <div class="stats-label">Minggu Ini</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-mini">
                <div class="stats-number text-warning">{{ $stats['hari_ini'] }}</div>
                <div class="stats-label">Hari Ini</div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.perbaikan.index') }}" id="filterForm">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Teknisi</label>
                    <select name="teknisi" class="form-select form-select-sm">
                        <option value="">Semua Teknisi</option>
                        @foreach ($teknisiList as $teknisi)
                            <option value="{{ $teknisi }}" {{ request('teknisi') == $teknisi ? 'selected' : '' }}>
                                {{ $teknisi }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                        placeholder="Cari lokasi, teknisi, deskripsi..." value="{{ request('search') }}">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="{{ route('admin.perbaikan.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Main Table Card -->
    <div class="table-card">
        <div class="table-header">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h6 class="mb-0">
                    <i class="fas fa-tools me-2"></i>Data Perbaikan
                    <small class="text-muted">({{ $perbaikan->total() }} total)</small>
                </h6>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" onclick="toggleBulkActions()">
                        <i class="fas fa-check-square me-1"></i>Pilih Multiple
                    </button>
                    <a href="{{ route('admin.perbaikan.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Tambah Perbaikan
                    </a>
                </div>
            </div>
        </div>

        <!-- Bulk Actions -->
        <div class="bulk-actions" id="bulkActions">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span id="selectedCount">0</span> item dipilih
                </div>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="bulkStatus" style="width: 120px;">
                        <option value="">Pilih Status</option>
                        <option value="pending">Pending</option>
                        <option value="progress">Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <button class="btn btn-success btn-sm" onclick="bulkUpdateStatus()">
                        <i class="fas fa-sync me-1"></i>Update Status
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="bulkDelete()">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                    <button class="btn btn-secondary btn-sm" onclick="toggleBulkActions()">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="40">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th>Tanggal</th>
                        <th>Teknisi</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perbaikan as $item)
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input item-checkbox" value="{{ $item->id }}">
                            </td>
                            <td>
                                <small class="fw-bold">{{ $item->tanggal->format('d/m/Y') }}</small><br>
                                <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <span class="fw-bold">{{ $item->nama_teknisi }}</span>
                            </td>
                            <td>
                                <span title="{{ $item->lokasi }}">
                                    {{ Str::limit($item->lokasi, 30) }}
                                </span>
                            </td>
                            <td>
                                <span title="{{ $item->deskripsi }}">
                                    {{ Str::limit($item->deskripsi, 40) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.perbaikan.show', $item) }}"
                                        class="btn btn-outline-info btn-action" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.perbaikan.edit', $item) }}"
                                        class="btn btn-outline-warning btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-outline-danger btn-action"
                                        onclick="deleteItem({{ $item->id }})" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                    <p>Tidak ada data perbaikan</p>
                                    <a href="{{ route('admin.perbaikan.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i>Tambah Perbaikan Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($perbaikan->hasPages())
            <div class="p-3 border-top">
                {{ $perbaikan->links() }}
            </div>
        @endif
    </div>

    <!-- Photo Modal -->
    <div class="modal fade" id="photoModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="photoModalTitle">Foto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="photoModalImage" src="" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Auto submit filter form on change
            $('#filterForm select, #filterForm input[type="date"]').on('change', function() {
                $('#filterForm').submit();
            });

            // Search with delay
            let searchTimeout;
            $('#filterForm input[name="search"]').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    $('#filterForm').submit();
                }, 500);
            });

            // Select all checkbox
            $('#selectAll').on('change', function() {
                $('.item-checkbox').prop('checked', this.checked);
                updateSelectedCount();
            });

            $('.item-checkbox').on('change', function() {
                updateSelectedCount();

                const totalCheckboxes = $('.item-checkbox').length;
                const checkedCheckboxes = $('.item-checkbox:checked').length;

                $('#selectAll').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes <
                    totalCheckboxes);
                $('#selectAll').prop('checked', checkedCheckboxes === totalCheckboxes);
            });
        });

        function updateSelectedCount() {
            const count = $('.item-checkbox:checked').length;
            $('#selectedCount').text(count);

            if (count > 0) {
                $('#bulkActions').addClass('show');
            } else {
                $('#bulkActions').removeClass('show');
            }
        }

        function toggleBulkActions() {
            const isVisible = $('#bulkActions').hasClass('show');
            if (isVisible) {
                $('.item-checkbox, #selectAll').prop('checked', false);
                $('#bulkActions').removeClass('show');
            } else {
                $('#bulkActions').addClass('show');
            }
        }

        function showPhotoModal(src, title) {
            $('#photoModalImage').attr('src', src);
            $('#photoModalTitle').text(title);
            $('#photoModal').modal('show');
        }

        function toggleStatus(id, currentStatus) {
            const statusOptions = {
                'pending': 'progress',
                'progress': 'completed',
                'completed': 'pending',
                'cancelled': 'pending'
            };

            const newStatus = statusOptions[currentStatus] || 'pending';

            if (confirm('Ubah status perbaikan?')) {
                showLoading();

                $.post(`{{ route('admin.perbaikan.index') }}/${id}/toggle-status`, {
                        status: newStatus,
                        _token: '{{ csrf_token() }}'
                    })
                    .done(function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert('Gagal mengubah status: ' + response.message);
                        }
                    })
                    .fail(function() {
                        alert('Terjadi kesalahan');
                    })
                    .always(function() {
                        hideLoading();
                    });
            }
        }

        function deleteItem(id) {
            if (confirm('Yakin ingin menghapus data perbaikan ini?')) {
                showLoading();

                const form = $('<form>', {
                    method: 'POST',
                    action: `{{ route('admin.perbaikan.index') }}/${id}`
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_method',
                    value: 'DELETE'
                }));

                $('body').append(form);
                form.submit();
            }
        }

        function bulkUpdateStatus() {
            const selectedIds = $('.item-checkbox:checked').map(function() {
                return this.value;
            }).get();

            const status = $('#bulkStatus').val();

            if (selectedIds.length === 0) {
                alert('Pilih minimal satu item');
                return;
            }

            if (!status) {
                alert('Pilih status yang akan diubah');
                return;
            }

            if (confirm(`Ubah status ${selectedIds.length} item ke "${status}"?`)) {
                showLoading();

                $.post('{{ route('admin.perbaikan.bulk-action') }}', {
                        action: 'update_status',
                        ids: selectedIds,
                        status: status,
                        _token: '{{ csrf_token() }}'
                    })
                    .done(function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert('Gagal: ' + response.message);
                        }
                    })
                    .fail(function() {
                        alert('Terjadi kesalahan');
                    })
                    .always(function() {
                        hideLoading();
                    });
            }
        }

        function bulkDelete() {
            const selectedIds = $('.item-checkbox:checked').map(function() {
                return this.value;
            }).get();

            if (selectedIds.length === 0) {
                alert('Pilih minimal satu item');
                return;
            }

            if (confirm(`Yakin ingin menghapus ${selectedIds.length} item?`)) {
                showLoading();

                $.post('{{ route('admin.perbaikan.bulk-action') }}', {
                        action: 'delete',
                        ids: selectedIds,
                        _token: '{{ csrf_token() }}'
                    })
                    .done(function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert('Gagal: ' + response.message);
                        }
                    })
                    .fail(function() {
                        alert('Terjadi kesalahan');
                    })
                    .always(function() {
                        hideLoading();
                    });
            }
        }

        function showLoading() {
            $('#loadingOverlay').show();
        }

        function hideLoading() {
            $('#loadingOverlay').hide();
        }
    </script>
@endpush
