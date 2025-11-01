{{-- resources/views/admin/kecamatan/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah Kecamatan')
@section('page-title', 'Tambah Kecamatan Baru')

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

        .form-text {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .btn-action {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .breadcrumb-card {
            background: white;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .breadcrumb {
            margin: 0;
            background: none;
            padding: 0;
        }

        .breadcrumb-item a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            text-decoration: underline;
        }

        .help-block {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 0 10px 10px 0;
            margin-top: 20px;
        }

        .preview-card {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-top: 20px;
        }

        .kode-format-info {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 12px;
            margin-top: 8px;
        }

        .format-example {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            margin: 2px;
        }

        @media (max-width: 768px) {
            .form-body {
                padding: 20px;
            }

            .btn-action {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Breadcrumb -->
    <div class="breadcrumb-card">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home me-1"></i>Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.kecamatan.index') }}">Kecamatan</a>
                </li>
                <li class="breadcrumb-item active">Tambah Baru</li>
            </ol>
        </nav>
    </div>

    <!-- Form Card -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="form-header">
                    <h4 class="mb-2">
                        <i class="fas fa-plus-circle me-2"></i>
                        Tambah Kecamatan Baru
                    </h4>
                    <p class="mb-0 opacity-75">Lengkapi informasi kecamatan yang akan ditambahkan ke sistem</p>
                </div>

                <div class="form-body">
                    <form action="{{ route('admin.kecamatan.store') }}" method="POST" id="kecamatanForm">
                        @csrf

                        <!-- Kode Kecamatan -->
                        <div class="form-group">
                            <label for="kode_kecamatan" class="form-label">
                                <i class="fas fa-barcode me-1"></i>
                                Kode Kecamatan
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('kode_kecamatan') is-invalid @enderror"
                                id="kode_kecamatan" name="kode_kecamatan" value="{{ old('kode_kecamatan') }}"
                                placeholder="Contoh: 320901" maxlength="20" required>
                            @error('kode_kecamatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Format: Hanya angka tanpa titik atau spasi
                            </div>

                            <!-- Format Info -->
                            <div class="kode-format-info">
                                <div class="small">
                                    <strong>Contoh format yang benar:</strong><br>
                                    <span class="format-example">3209</span> - Kode Kabupaten<br>
                                    <span class="format-example">320901</span> - Kode Kecamatan 6 digit<br>
                                    <span class="format-example">327403</span> - Kode BPS Kecamatan<br>
                                    <div class="text-danger mt-2">
                                        <i class="fas fa-times-circle me-1"></i>
                                        Jangan gunakan: 32.09.01, 32-09-01, atau spasi
                                    </div>
                                </div>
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
                                id="nama_kecamatan" name="nama_kecamatan" value="{{ old('nama_kecamatan') }}"
                                placeholder="Masukkan nama kecamatan" maxlength="255" required>
                            @error('nama_kecamatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Nama lengkap kecamatan sesuai dengan data administratif resmi
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="preview-card" id="previewCard" style="display: none;">
                            <h6 class="text-muted mb-3">
                                <i class="fas fa-eye me-1"></i>Preview Data
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Kode:</strong>
                                    <div id="previewKode" class="text-primary fs-5 fw-bold font-monospace"></div>
                                </div>
                                <div class="col-md-6">
                                    <strong>Nama:</strong>
                                    <div id="previewNama" class="text-primary fs-5 fw-bold"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Help Block -->
                        <div class="help-block">
                            <h6 class="mb-2">
                                <i class="fas fa-lightbulb me-1"></i>
                                Panduan Pengisian
                            </h6>
                            <ul class="mb-0 small">
                                <li>Kode kecamatan harus unik dan menggunakan format angka saja (contoh: 327403)</li>
                                <li>Tidak boleh menggunakan titik, strip, atau spasi dalam kode</li>
                                <li>Nama kecamatan harus sesuai dengan data resmi pemerintah</li>
                                <li>Pastikan data yang dimasukkan benar karena akan mempengaruhi data KWh dan PJU</li>
                                <li>Kecamatan yang sudah disimpan tidak dapat dihapus jika masih memiliki data terkait</li>
                            </ul>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="{{ route('admin.kecamatan.index') }}" class="btn btn-outline-secondary btn-action">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>

                            <div class="d-flex gap-2">
                                <button type="reset" class="btn btn-outline-warning btn-action">
                                    <i class="fas fa-undo me-2"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-action" id="submitBtn">
                                    <i class="fas fa-save me-2"></i>Simpan
                                    <span class="spinner-border spinner-border-sm ms-2 d-none" id="submitSpinner"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Form validation and preview
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('kecamatanForm');
            const kodeInput = document.getElementById('kode_kecamatan');
            const namaInput = document.getElementById('nama_kecamatan');
            const previewCard = document.getElementById('previewCard');
            const previewKode = document.getElementById('previewKode');
            const previewNama = document.getElementById('previewNama');
            const submitBtn = document.getElementById('submitBtn');
            const submitSpinner = document.getElementById('submitSpinner');

            // Real-time preview
            function updatePreview() {
                const kode = kodeInput.value.trim();
                const nama = namaInput.value.trim();

                if (kode || nama) {
                    previewKode.textContent = kode || '-';
                    previewNama.textContent = nama || '-';
                    previewCard.style.display = 'block';
                } else {
                    previewCard.style.display = 'none';
                }
            }

            kodeInput.addEventListener('input', updatePreview);
            namaInput.addEventListener('input', updatePreview);

            // Format kode kecamatan - hanya angka
            kodeInput.addEventListener('input', function() {
                let value = this.value.replace(/[^0-9]/g, ''); // Only numbers
                this.value = value;

                // Real-time validation
                validateKodeFormat();
            });

            // Capitalize nama kecamatan
            namaInput.addEventListener('input', function() {
                this.value = this.value.replace(/\b\w/g, l => l.toUpperCase());
            });

            // Validate kode format
            function validateKodeFormat() {
                const value = kodeInput.value.trim();
                const isValid = value && /^\d+$/.test(value) && value.length >= 4 && value.length <= 10;

                if (value && !isValid) {
                    kodeInput.classList.add('is-invalid');
                    let feedback = kodeInput.parentNode.querySelector('.format-error');
                    if (!feedback) {
                        feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback format-error';
                        kodeInput.parentNode.appendChild(feedback);
                    }

                    if (!/^\d+$/.test(value)) {
                        feedback.textContent = 'Kode harus berupa angka saja (tanpa titik, strip, atau spasi)';
                    } else if (value.length < 4) {
                        feedback.textContent = 'Kode minimal 4 digit';
                    } else if (value.length > 10) {
                        feedback.textContent = 'Kode maksimal 10 digit';
                    }
                } else {
                    kodeInput.classList.remove('is-invalid');
                    const feedback = kodeInput.parentNode.querySelector('.format-error');
                    if (feedback) {
                        feedback.remove();
                    }
                }
            }

            kodeInput.addEventListener('blur', validateKodeFormat);

            // Form submission
            form.addEventListener('submit', function(e) {
                // Final validation
                const kode = kodeInput.value.trim();
                if (!kode || !/^\d+$/.test(kode) || kode.length < 4 || kode.length > 10) {
                    e.preventDefault();
                    kodeInput.focus();
                    validateKodeFormat();
                    return false;
                }

                submitBtn.disabled = true;
                submitSpinner.classList.remove('d-none');

                // Re-enable after 3 seconds to prevent permanent disable
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitSpinner.classList.add('d-none');
                }, 3000);
            });

            // Reset form
            form.addEventListener('reset', function() {
                setTimeout(() => {
                    previewCard.style.display = 'none';
                    // Clear any validation classes
                    document.querySelectorAll('.is-invalid').forEach(el => {
                        el.classList.remove('is-invalid');
                    });
                    document.querySelectorAll('.format-error').forEach(el => {
                        el.remove();
                    });
                }, 10);
            });

            // Check for duplicate kode (optional - via AJAX)
            let checkTimeout;
            kodeInput.addEventListener('input', function() {
                clearTimeout(checkTimeout);
                const kode = this.value.trim();

                if (kode && /^\d+$/.test(kode) && kode.length >= 4) {
                    checkTimeout = setTimeout(() => {
                        checkDuplicateKode(kode);
                    }, 500);
                }
            });

            function checkDuplicateKode(kode) {
                // Optional: Check if kode already exists
                fetch(`{{ route('admin.ajax.validate.kecamatan') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ||
                                '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            kode_kecamatan: kode
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.valid && data.errors?.kode_kecamatan) {
                            kodeInput.classList.add('is-invalid');
                            let feedback = kodeInput.parentNode.querySelector('.duplicate-error');
                            if (!feedback) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback duplicate-error';
                                kodeInput.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = data.errors.kode_kecamatan[0];
                        } else {
                            kodeInput.classList.remove('is-invalid');
                            const feedback = kodeInput.parentNode.querySelector('.duplicate-error');
                            if (feedback) {
                                feedback.remove();
                            }
                        }
                    })
                    .catch(error => {
                        console.log('Validation check failed:', error);
                    });
            }
        });

        // Auto-save to localStorage (draft)
        function saveDraft() {
            const formData = {
                kode_kecamatan: document.getElementById('kode_kecamatan').value,
                nama_kecamatan: document.getElementById('nama_kecamatan').value,
                timestamp: new Date().toISOString()
            };
            localStorage.setItem('kecamatan_draft', JSON.stringify(formData));
        }

        function loadDraft() {
            const draft = localStorage.getItem('kecamatan_draft');
            if (draft) {
                const data = JSON.parse(draft);
                const draftTime = new Date(data.timestamp);
                const now = new Date();

                // Load draft if less than 1 hour old
                if ((now - draftTime) < 3600000) {
                    if (confirm('Ditemukan draft yang belum disimpan. Muat draft tersebut?')) {
                        document.getElementById('kode_kecamatan').value = data.kode_kecamatan || '';
                        document.getElementById('nama_kecamatan').value = data.nama_kecamatan || '';
                        // Trigger events
                        document.getElementById('kode_kecamatan').dispatchEvent(new Event('input'));
                        document.getElementById('nama_kecamatan').dispatchEvent(new Event('input'));
                    }
                }
                localStorage.removeItem('kecamatan_draft');
            }
        }

        // Save draft on input
        document.getElementById('kode_kecamatan').addEventListener('input', saveDraft);
        document.getElementById('nama_kecamatan').addEventListener('input', saveDraft);

        // Load draft on page load
        document.addEventListener('DOMContentLoaded', loadDraft);

        // Clear draft on successful submit
        document.getElementById('kecamatanForm').addEventListener('submit', function() {
            localStorage.removeItem('kecamatan_draft');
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
