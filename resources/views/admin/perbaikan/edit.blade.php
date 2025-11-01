{{-- resources/views/admin/perbaikan/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Edit Perbaikan')
@section('page-title', 'Edit Data Perbaikan')

@push('styles')
    <style>
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .form-section {
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 8px;
            color: #667eea;
        }

        .form-floating>.form-control,
        .form-floating>.form-select {
            border-radius: 10px;
        }

        .km-calculator {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
            display: none;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
        }

        .help-text {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 5px;
        }
    </style>
@endpush

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.perbaikan.index') }}">Data Perbaikan</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Perbaikan</li>
                </ol>
            </nav>

            <form action="{{ route('admin.perbaikan.update', $perbaikan) }}" method="POST" id="perbaikanForm">
                @csrf
                @method('PUT')

                <!-- Data Utama Perbaikan -->
                <div class="form-card">
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-info-circle"></i>
                            Informasi Perbaikan
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                                        id="tanggal" name="tanggal"
                                        value="{{ old('tanggal', $perbaikan->tanggal->format('Y-m-d')) }}" required>
                                    <label for="tanggal" class="required-field">Tanggal Perbaikan</label>
                                    @error('tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('nama_teknisi') is-invalid @enderror"
                                        id="nama_teknisi" name="nama_teknisi"
                                        value="{{ old('nama_teknisi', $perbaikan->nama_teknisi) }}"
                                        placeholder="Nama Teknisi" required>
                                    <label for="nama_teknisi" class="required-field">Nama Teknisi</label>
                                    @error('nama_teknisi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kilometer Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-road"></i>
                            Data Kilometer Kendaraan
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control @error('km_awal') is-invalid @enderror"
                                        id="km_awal" name="km_awal" value="{{ old('km_awal', $perbaikan->km_awal) }}"
                                        placeholder="KM Awal" step="0.01" min="0">
                                    <label for="km_awal">Kilometer Awal</label>
                                    @error('km_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control @error('km_akhir') is-invalid @enderror"
                                        id="km_akhir" name="km_akhir" value="{{ old('km_akhir', $perbaikan->km_akhir) }}"
                                        placeholder="KM Akhir" step="0.01" min="0">
                                    <label for="km_akhir">Kilometer Akhir</label>
                                    @error('km_akhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="km-calculator" id="kmCalculator">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Total Jarak Tempuh:</span>
                                <span class="fw-bold text-primary" id="totalKm">0 km</span>
                            </div>
                        </div>
                    </div>

                    <!-- Lokasi & Deskripsi Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-map-marker-alt"></i>
                            Lokasi & Deskripsi Perbaikan
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('lokasi') is-invalid @enderror"
                                        id="lokasi" name="lokasi" value="{{ old('lokasi', $perbaikan->lokasi) }}"
                                        placeholder="Lokasi Perbaikan" required>
                                    <label for="lokasi" class="required-field">Lokasi Perbaikan</label>
                                    @error('lokasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi"
                                        placeholder="Deskripsi Perbaikan" style="height: 120px" required>{{ old('deskripsi', $perbaikan->deskripsi) }}</textarea>
                                    <label for="deskripsi" class="required-field">Deskripsi Perbaikan</label>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="help-text">Jelaskan detail perbaikan yang dilakukan</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.perbaikan.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-outline-warning">
                                <i class="fas fa-undo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Calculate total KM when inputs change
            $('#km_awal, #km_akhir').on('input', function() {
                calculateTotalKm();
            });

            // Initial calculation
            calculateTotalKm();

            // Form validation
            $('#perbaikanForm').on('submit', function(e) {
                const kmAwal = parseFloat($('#km_awal').val()) || 0;
                const kmAkhir = parseFloat($('#km_akhir').val()) || 0;

                if (kmAwal > 0 && kmAkhir > 0 && kmAkhir < kmAwal) {
                    e.preventDefault();
                    alert('Kilometer akhir tidak boleh kurang dari kilometer awal');
                    $('#km_akhir').focus();
                    return false;
                }
            });
        });

        function calculateTotalKm() {
            const kmAwal = parseFloat($('#km_awal').val()) || 0;
            const kmAkhir = parseFloat($('#km_akhir').val()) || 0;

            if (kmAwal > 0 && kmAkhir > 0) {
                const total = kmAkhir - kmAwal;
                if (total >= 0) {
                    $('#totalKm').text(total.toFixed(0) + ' km');
                    $('#kmCalculator').show();
                } else {
                    $('#totalKm').text('Invalid');
                    $('#kmCalculator').show();
                }
            } else {
                $('#kmCalculator').hide();
            }
        }
    </script>
@endpush
