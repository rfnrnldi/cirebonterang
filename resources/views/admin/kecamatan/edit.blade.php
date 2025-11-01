{{-- resources/views/admin/kecamatan/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Edit Kecamatan')
@section('page-title', 'Edit Kecamatan')

@push('styles')
    <style>
        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
        }

        .form-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-control:disabled {
            background-color: #f8f9fa;
            opacity: 0.8;
        }

        .breadcrumb-card {
            background: white;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .info-card {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .stat-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid #667eea;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }

        .btn-action {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .danger-zone {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
        }

        .kode-display {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            font-family: 'Courier New', monospace;
            font-size: 1.1rem;
            font-weight: bold;
            color: #495057;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .kode-display .lock-icon {
            color: #6c757d;
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .form-body {
                padding: 20px;
            }

            .btn-action {
                width: 100%;
                margin-bottom: 10px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
@endpush

@section('content')
    <!-- Breadcrumb -->
    <div class="breadcrumb-card">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home me-1"></i>Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.kecamatan.index') }}">Kecamatan</a>
                </li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="form-header">
                    <h4 class="mb-2">
                        <i class="fas fa-edit me-2"></i>
                        Edit Kecamatan
                    </h4>
                    <p class="mb-0 opacity-75">Perbarui informasi kecamatan {{ $kecamatan->nama_kecamatan }}</p>
                </div>

                <div class="form-body">
                    <!-- Info tentang kode yang tidak bisa diubah -->
                    <div class="info-card">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            <div>
                                <strong>Informasi:</strong> Kode kecamatan tidak dapat diubah untuk menjaga konsistensi data
                                sistem dan relasi dengan KWh Meter serta PJU.
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.kecamatan.update', $kecamatan) }}" method="POST" id="editKecamatanForm">
                        @csrf
                        @method('PUT')

                        <!-- Kode Kecamatan (Readonly) -->
                        <div class="form-group">
                            <label for="kode_kecamatan" class="form-label">
                                <i class="fas fa-barcode me-1"></i>
                                Kode Kecamatan
                            </label>
                            <div class="kode-display">
                                <span>{{ $kecamatan->kode_kecamatan }}</span>
                                <i class="fas fa-lock lock-icon" title="Kode tidak dapat diubah"></i>
                            </div>
                            <div class="form-text">
                                <i class="fas fa-lock me-1"></i>
                                Kode kecamatan tidak dapat diubah setelah data dibuat untuk menjaga integritas relasi data
                            </div>
                        </div>

                        <!-- Nama Kecamatan -->
                        <div class="form-group">
                            <label for="nama_kecamatan" class="form-label">
                                <i class="fas fa-map-marked me-1"></i>
                                Nama Kecamatan
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama_kecamatan') is-invalid @enderror"
                                id="nama_kecamatan" name="nama_kecamatan"
                                value="{{ old('nama_kecamatan', $kecamatan->nama_kecamatan) }}"
                                placeholder="Masukkan nama kecamatan" maxlength="255" required>
                            @error('nama_kecamatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Nama lengkap kecamatan sesuai dengan data administratif resmi
                            </div>
                        </div>

                        <!-- Preview perubahan -->
                        <div class="alert alert-light d-none" id="changePreview">
                            <h6 class="alert-heading">
                                <i class="fas fa-eye me-2"></i>Preview Perubahan
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Nama Lama:</strong><br>
                                    <span class="text-muted" id="oldName">{{ $kecamatan->nama_kecamatan }}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Nama Baru:</strong><br>
                                    <span class="text-primary fw-bold" id="newName"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="{{ route('admin.kecamatan.index') }}" class="btn btn-outline-secondary btn-action">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>

                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.kecamatan.show', $kecamatan) }}"
                                    class="btn btn-outline-info btn-action">
                                    <i class="fas fa-eye me-2"></i>Detail
                                </a>
                                <button type="submit" class="btn btn-primary btn-action" id="submitBtn" disabled>
                                    <i class="fas fa-save me-2"></i>
                                    <span id="submitText">Tidak Ada Perubahan</span>
                                    <span class="spinner-border spinner-border-sm ms-2 d-none" id="submitSpinner"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="danger-zone">
                <h6 class="text-danger mb-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Danger Zone
                </h6>
                <p class="text-muted mb-3">
                    Tindakan di bawah ini bersifat permanen dan tidak dapat dibatalkan.
                </p>
                <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()"
                    {{ ($kecamatan->kwh_meters_count ?? 0) > 0 || ($kecamatan->pjus_count ?? 0) > 0 ? 'disabled' : '' }}>
                    <i class="fas fa-trash me-2"></i>
                    Hapus Kecamatan
                </button>
                @if (($kecamatan->kwh_meters_count ?? 0) > 0 || ($kecamatan->pjus_count ?? 0) > 0)
                    <div class="text-muted mt-2 small">
                        <i class="fas fa-info-circle me-1"></i>
                        Kecamatan tidak dapat dihapus karena masih memiliki
                        {{ ($kecamatan->kwh_meters_count ?? 0) + ($kecamatan->pjus_count ?? 0) }} data terkait
                    </div>
                @endif
            </div>
        </div>

        <!-- Statistics Sidebar -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Statistik Data Terkait
                    </h6>
                </div>
                <div class="card-body">
                    <div class="stats-grid">
                        <div class="stat-item" style="border-left-color: #28a745;">
                            <div class="stat-number" style="color: #28a745;">{{ $kecamatan->kwh_meters_count ?? 0 }}</div>
                            <div class="text-muted small">KWh Meter</div>
                        </div>
                        <div class="stat-item" style="border-left-color: #ffc107;">
                            <div class="stat-number" style="color: #ffc107;">{{ $kecamatan->pjus_count ?? 0 }}</div>
                            <div class="text-muted small">PJU</div>
                        </div>
                        <div class="stat-item" style="border-left-color: #17a2b8;">
                            <div class="stat-number" style="color: #17a2b8;">
                                {{ ($kecamatan->kwh_meters_count ?? 0) + ($kecamatan->pjus_count ?? 0) }}</div>
                            <div class="text-muted small">Total Asset</div>
                        </div>
                        <div class="stat-item" style="border-left-color: #6f42c1;">
                            <div class="stat-number" style="color: #6f42c1;">
                                @if ($kecamatan->boundary ?? false)
                                    <i class="fas fa-check-circle"></i>
                                @else
                                    <i class="fas fa-times-circle"></i>
                                @endif
                            </div>
                            <div class="text-muted small">Boundary</div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.kwh.index', ['kecamatan_id' => $kecamatan->kode_kecamatan]) }}"
                            class="btn btn-outline-success btn-sm">
                            <i class="fas fa-bolt me-1"></i>
                            Lihat KWh Meter ({{ $kecamatan->kwh_meters_count ?? 0 }})
                        </a>
                        <a href="{{ route('admin.pju.index', ['kecamatan_id' => $kecamatan->kode_kecamatan]) }}"
                            class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-lightbulb me-1"></i>
                            Lihat PJU ({{ $kecamatan->pjus_count ?? 0 }})
                        </a>
                        <a href="{{ route('admin.map.index', ['kecamatan' => $kecamatan->kode_kecamatan]) }}"
                            class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-map me-1"></i>
                            Lihat di Peta
                        </a>
                        @if (!($kecamatan->boundary ?? false))
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="generateBoundary()">
                                <i class="fas fa-magic me-1"></i>
                                Generate Boundary
                            </button>
                        @else
                            <a href="{{ route('admin.settings.boundaries.index') }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-map-marked me-1"></i>
                                Kelola Boundary
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>
                        Informasi Data
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small text-muted">
                        <div class="mb-2">
                            <strong>Kode Kecamatan:</strong><br>
                            <span class="font-monospace text-primary">{{ $kecamatan->kode_kecamatan }}</span>
                        </div>
                        <div class="mb-2">
                            <strong>Dibuat:</strong><br>
                            {{ $kecamatan->created_at ? $kecamatan->created_at->format('d M Y H:i') : '-' }}
                        </div>
                        <div>
                            <strong>Terakhir diupdate:</strong><br>
                            {{ $kecamatan->updated_at ? $kecamatan->updated_at->format('d M Y H:i') : '-' }}
                        </div>
                    </div>

                    @if ($kecamatan->updated_at && $kecamatan->created_at && $kecamatan->updated_at->gt($kecamatan->created_at))
                        <div class="mt-3 p-2 bg-light rounded">
                            <small class="text-info">
                                <i class="fas fa-info-circle me-1"></i>
                                Data ini pernah diperbarui
                            </small>
                        </div>
                    @endif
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
                        <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                        Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus kecamatan <strong>{{ $kecamatan->nama_kecamatan }}</strong>?</p>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data
                        terkait termasuk boundary.
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmDelete">
                        <label class="form-check-label" for="confirmDelete">
                            Saya memahami konsekuensi dari tindakan ini
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.kecamatan.destroy', $kecamatan) }}" method="POST"
                        style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" id="deleteBtn" disabled>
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
                        <i class="fas fa-magic text-primary me-2"></i>
                        Generate Boundary
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Generate boundary otomatis untuk kecamatan <strong>{{ $kecamatan->nama_kecamatan }}</strong>?</p>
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
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editKecamatanForm');
            const namaInput = document.getElementById('nama_kecamatan');
            const submitBtn = document.getElementById('submitBtn');
            const submitSpinner = document.getElementById('submitSpinner');
            const submitText = document.getElementById('submitText');
            const changePreview = document.getElementById('changePreview');
            const newNameSpan = document.getElementById('newName');
            const deleteBtn = document.getElementById('deleteBtn');
            const confirmDeleteCheckbox = document.getElementById('confirmDelete');

            // Original values
            const originalName = '{{ $kecamatan->nama_kecamatan }}';

            // Capitalize nama kecamatan
            namaInput.addEventListener('input', function() {
                this.value = this.value.replace(/\b\w/g, l => l.toUpperCase());
                checkForChanges();
            });

            // Check for changes
            function checkForChanges() {
                const currentName = namaInput.value.trim();
                const hasChanges = currentName !== originalName;

                if (hasChanges && currentName) {
                    submitBtn.disabled = false;
                    submitText.textContent = 'Update Data';
                    submitBtn.className = 'btn btn-warning btn-action';

                    // Show preview
                    newNameSpan.textContent = currentName;
                    changePreview.classList.remove('d-none');
                } else {
                    submitBtn.disabled = true;
                    submitText.textContent = hasChanges ? 'Nama Tidak Boleh Kosong' : 'Tidak Ada Perubahan';
                    submitBtn.className = 'btn btn-secondary btn-action';

                    // Hide preview
                    changePreview.classList.add('d-none');
                }
            }

            // Initial check
            checkForChanges();

            // Form submission
            form.addEventListener('submit', function(e) {
                const currentName = namaInput.value.trim();

                if (!currentName || currentName === originalName) {
                    e.preventDefault();
                    return false;
                }

                submitBtn.disabled = true;
                submitSpinner.classList.remove('d-none');
                submitText.textContent = 'Memperbarui...';

                // Re-enable after 3 seconds to prevent permanent disable
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitSpinner.classList.add('d-none');
                    checkForChanges();
                }, 3000);
            });

            // Delete confirmation checkbox
            if (confirmDeleteCheckbox) {
                confirmDeleteCheckbox.addEventListener('change', function() {
                    deleteBtn.disabled = !this.checked;
                });
            }
        });

        function confirmDelete() {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        function generateBoundary() {
            const modal = new bootstrap.Modal(document.getElementById('generateBoundaryModal'));
            modal.show();
        }


        // Warn before leaving if there are unsaved changes
        window.addEventListener('beforeunload', function(e) {
            const namaInput = document.getElementById('nama_kecamatan');
            const originalValue = '{{ $kecamatan->nama_kecamatan }}';

            if (namaInput.value.trim() !== originalValue) {
                e.preventDefault();
                e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Yakin ingin keluar?';
            }
        });

        // Remove warning when form is submitted
        document.getElementById('editKecamatanForm').addEventListener('submit', function() {
            window.removeEventListener('beforeunload', arguments.callee);
        });

        // Add CSRF token if not exists
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }
    </script>
@endpush
