{{-- resources/views/admin/pju/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah PJU')
@section('page-title', 'Tambah PJU Baru')

@push('styles')
    <style>
        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .form-card-header {
            padding: 20px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .form-section {
            padding: 25px;
            border-bottom: 1px solid #e9ecef;
        }

        .form-section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e9ecef;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .invalid-feedback {
            display: block;
        }

        .data-source-selector {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .data-source-option {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .data-source-option:hover {
            border-color: #667eea;
        }

        .data-source-option.active {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }

        .coordinates-helper {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }

        .map-preview {
            height: 300px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            margin-top: 15px;
        }

        .btn-map {
            background: #28a745;
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .btn-map:hover {
            background: #218838;
            color: white;
        }

        .legacy-fields,
        .new-fields {
            display: none;
        }

        .legacy-fields.active,
        .new-fields.active {
            display: block;
        }

        .kwh-selector {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }

        .kwh-option {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .kwh-option:hover {
            border-color: #667eea;
        }

        .kwh-option.selected {
            border-color: #28a745;
            background: rgba(40, 167, 69, 0.05);
        }

        @media (max-width: 768px) {
            .form-section {
                padding: 20px;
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
                        <li class="breadcrumb-item active">Tambah Baru</li>
                    </ol>
                </nav>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-lightbulb me-2"></i>
                            Tambah PJU Baru
                        </h5>
                        <small class="opacity-75">Isi semua informasi yang diperlukan untuk menambah PJU</small>
                    </div>

                    <form action="{{ route('admin.pju.store') }}" method="POST" id="pjuForm">
                        @csrf

                        <!-- Data Source Selection -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-database me-2"></i>Jenis Data PJU
                            </h6>
                            <div class="data-source-selector">
                                <p class="mb-3 text-muted">Pilih jenis data PJU yang akan ditambahkan:</p>

                                <div class="data-source-option" onclick="selectDataSource('legacy')">
                                    <div class="d-flex align-items-center">
                                        <input type="radio" class="form-check-input me-3" name="data_source"
                                            value="legacy" id="legacy"
                                            {{ old('data_source') == 'legacy' ? 'checked' : '' }}>
                                        <div>
                                            <strong>Data Legacy (Lama)</strong>
                                            <br>
                                            <small class="text-muted">PJU dari data existing dengan koneksi KWh
                                                meter</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="data-source-option" onclick="selectDataSource('new')">
                                    <div class="d-flex align-items-center">
                                        <input type="radio" class="form-check-input me-3" name="data_source"
                                            value="new" id="new"
                                            {{ old('data_source') == 'new' ? 'checked' : '' }}>
                                        <div>
                                            <strong>Data Baru</strong>
                                            <br>
                                            <small class="text-muted">PJU baru dengan informasi lengkap dan spesifikasi
                                                detail</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @error('data_source')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Legacy Fields -->
                        <div class="form-section legacy-fields">
                            <h6 class="section-title">
                                <i class="fas fa-info-circle me-2"></i>Informasi PJU Legacy
                            </h6>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="lokasi_pju" class="form-label">
                                            Lokasi PJU <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('lokasi_pju') is-invalid @enderror"
                                            id="lokasi_pju" name="lokasi_pju" value="{{ old('lokasi_pju') }}"
                                            placeholder="Contoh: Jl. Merdeka No. 123, depan Bank ABC">
                                        @error('lokasi_pju')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- KWh Meter Connection -->
                            <div class="mb-3">
                                <label class="form-label">Koneksi KWh Meter</label>
                                <div class="kwh-selector">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">Pilih KWh meter yang terhubung (opsional):</small>
                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                            onclick="refreshKwhList()">
                                            <i class="fas fa-sync-alt me-1"></i>Refresh
                                        </button>
                                    </div>
                                    <div id="kwhList">
                                        @foreach ($kwhMeters as $kwh)
                                            <div class="kwh-option" onclick="selectKwh('{{ $kwh->idpel_kwh }}')">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $kwh->idpel_kwh }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $kwh->tempat_kwh }}</small>
                                                    </div>
                                                    <span
                                                        class="badge bg-{{ $kwh->status == 'active' ? 'success' : 'secondary' }}">
                                                        {{ ucfirst($kwh->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <input type="hidden" name="idpel_kwh_id" id="selectedKwh"
                                        value="{{ old('idpel_kwh_id') }}">
                                </div>
                            </div>
                        </div>

                        <!-- New Fields -->
                        <div class="form-section new-fields">
                            <h6 class="section-title">
                                <i class="fas fa-plus-circle me-2"></i>Informasi PJU Baru
                            </h6>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="uraian" class="form-label">
                                            Uraian/Deskripsi Lokasi <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('uraian') is-invalid @enderror"
                                            id="uraian" name="uraian" value="{{ old('uraian') }}"
                                            placeholder="Contoh: PJU Jl. Sudirman depan Kantor Walikota">
                                        @error('uraian')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="jenis_sarana" class="form-label">
                                            Jenis Sarana <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('jenis_sarana') is-invalid @enderror"
                                            id="jenis_sarana" name="jenis_sarana">
                                            <option value="">Pilih Jenis</option>
                                            <option value="PJU" {{ old('jenis_sarana') == 'PJU' ? 'selected' : '' }}>
                                                PJU</option>
                                            <option value="Lampu Taman"
                                                {{ old('jenis_sarana') == 'Lampu Taman' ? 'selected' : '' }}>Lampu Taman
                                            </option>
                                            <option value="Lampu Hias"
                                                {{ old('jenis_sarana') == 'Lampu Hias' ? 'selected' : '' }}>Lampu Hias
                                            </option>
                                        </select>
                                        @error('jenis_sarana')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="tahun_pengadaan" class="form-label">Tahun Pengadaan</label>
                                        <input type="number"
                                            class="form-control @error('tahun_pengadaan') is-invalid @enderror"
                                            id="tahun_pengadaan" name="tahun_pengadaan"
                                            value="{{ old('tahun_pengadaan') }}" min="1900"
                                            max="{{ date('Y') }}" placeholder="{{ date('Y') }}">
                                        @error('tahun_pengadaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="sumber_dana" class="form-label">Sumber Dana</label>
                                        <input type="text"
                                            class="form-control @error('sumber_dana') is-invalid @enderror"
                                            id="sumber_dana" name="sumber_dana" value="{{ old('sumber_dana') }}"
                                            placeholder="Contoh: APBD, APBN, CSR">
                                        @error('sumber_dana')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="mb-3">
                                        <label for="nomor_inv" class="form-label">Nomor Inventaris</label>
                                        <input type="text"
                                            class="form-control @error('nomor_inv') is-invalid @enderror" id="nomor_inv"
                                            name="nomor_inv" value="{{ old('nomor_inv') }}"
                                            placeholder="Contoh: INV/PJU/2024/001">
                                        @error('nomor_inv')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Spesifikasi Teknis -->
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="f1" class="form-label">Jenis Tiang</label>
                                        <input type="text" class="form-control @error('f1') is-invalid @enderror"
                                            id="f1" name="f1" value="{{ old('f1') }}"
                                            placeholder="Contoh: Besi, Beton, Galvanis">
                                        @error('f1')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="f10" class="form-label">Jenis Lampu/Watt</label>
                                        <input type="text" class="form-control @error('f10') is-invalid @enderror"
                                            id="f10" name="f10" value="{{ old('f10') }}"
                                            placeholder="Contoh: LED 50W, Mercury 125W">
                                        @error('f10')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="ukuran" class="form-label">Tinggi Tiang</label>
                                        <input type="text" class="form-control @error('ukuran') is-invalid @enderror"
                                            id="ukuran" name="ukuran" value="{{ old('ukuran') }}"
                                            placeholder="Contoh: 6m, 8m, 10m">
                                        @error('ukuran')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="url_foto" class="form-label">URL Foto</label>
                                <input type="url" class="form-control @error('url_foto') is-invalid @enderror"
                                    id="url_foto" name="url_foto" value="{{ old('url_foto') }}"
                                    placeholder="https://example.com/foto-pju.jpg">
                                @error('url_foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">URL gambar foto PJU (opsional)</small>
                            </div>
                        </div>

                        <!-- Status dan Kondisi (Common) -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-cog me-2"></i>Status dan Kondisi
                            </h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">
                                            Status Operasional <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('status') is-invalid @enderror" id="status"
                                            name="status">
                                            <option value="">Pilih Status</option>
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif
                                            </option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                                Tidak Aktif</option>
                                            <option value="maintenance"
                                                {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="kondisi" class="form-label">
                                            Kondisi Fisik <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi"
                                            name="kondisi">
                                            <option value="">Pilih Kondisi</option>
                                            <option value="baik" {{ old('kondisi') == 'baik' ? 'selected' : '' }}>Baik
                                            </option>
                                            <option value="rusak" {{ old('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak
                                            </option>
                                            <option value="perbaikan"
                                                {{ old('kondisi') == 'perbaikan' ? 'selected' : '' }}>Sedang Perbaikan
                                            </option>
                                        </select>
                                        @error('kondisi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="kode_kecamatan_id" class="form-label">
                                            Kecamatan <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('kode_kecamatan_id') is-invalid @enderror"
                                            id="kode_kecamatan_id" name="kode_kecamatan_id">
                                            <option value="">Pilih Kecamatan</option>
                                            @foreach ($kecamatans as $kecamatan)
                                                <option value="{{ $kecamatan->kode_kecamatan }}"
                                                    {{ old('kode_kecamatan_id') == $kecamatan->kode_kecamatan ? 'selected' : '' }}>
                                                    {{ $kecamatan->nama_kecamatan }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kode_kecamatan_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi Tambahan</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                    rows="3" placeholder="Deskripsi tambahan tentang PJU ini...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Koordinat -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-map-pin me-2"></i>Koordinat Lokasi
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="latitude" class="form-label">
                                            Latitude <span class="text-danger coordinate-required">*</span>
                                        </label>
                                        <input type="number" step="any"
                                            class="form-control @error('latitude') is-invalid @enderror" id="latitude"
                                            name="latitude" value="{{ old('latitude') }}" placeholder="Contoh: -6.2088">
                                        @error('latitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="longitude" class="form-label">
                                            Longitude <span class="text-danger coordinate-required">*</span>
                                        </label>
                                        <input type="number" step="any"
                                            class="form-control @error('longitude') is-invalid @enderror" id="longitude"
                                            name="longitude" value="{{ old('longitude') }}"
                                            placeholder="Contoh: 106.8456">
                                        @error('longitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Coordinates Helper -->
                            <div class="coordinates-helper">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>Bantuan Koordinat</strong>
                                    <button type="button" class="btn btn-map btn-sm" onclick="openLocationPicker()">
                                        <i class="fas fa-map-marker-alt me-1"></i>Pilih di Peta
                                    </button>
                                </div>
                                <small class="text-muted">
                                    • <strong>Data Legacy:</strong> Koordinat opsional (bisa diisi nanti)<br>
                                    • <strong>Data Baru:</strong> Koordinat wajib diisi dengan akurat<br>
                                    • Klik "Pilih di Peta" untuk memilih lokasi secara visual
                                </small>
                            </div>

                            <!-- Map Preview -->
                            <div id="mapPreview" class="map-preview" style="display: none;">
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <div class="text-center">
                                        <i class="fas fa-map text-muted" style="font-size: 3rem;"></i>
                                        <p class="text-muted mt-2">Peta akan ditampilkan setelah koordinat diisi</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-section">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('admin.pju.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-primary" onclick="validateForm()">
                                        <i class="fas fa-check me-2"></i>Validasi Data
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Simpan PJU
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Location Picker Modal -->
    <div class="modal fade" id="locationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-map-marker-alt me-2"></i>Pilih Lokasi di Peta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="mapPicker" style="height: 400px; border-radius: 8px;"></div>
                    <div class="mt-3">
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label">Latitude</label>
                                <input type="text" class="form-control" id="modalLatitude" readonly>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Longitude</label>
                                <input type="text" class="form-control" id="modalLongitude" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="useSelectedLocation()">
                        <i class="fas fa-check me-1"></i>Gunakan Lokasi Ini
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let selectedLat = null;
        let selectedLng = null;
        let currentDataSource = 'legacy';

        function selectDataSource(source) {
            currentDataSource = source;

            // Update radio button
            document.getElementById(source).checked = true;

            // Update visual selection
            document.querySelectorAll('.data-source-option').forEach(el => {
                el.classList.remove('active');
            });
            event.currentTarget.classList.add('active');

            // Show/hide relevant fields
            document.querySelectorAll('.legacy-fields, .new-fields').forEach(el => {
                el.classList.remove('active');
            });
            document.querySelector(`.${source}-fields`).classList.add('active');

            // Update coordinate requirements
            updateCoordinateRequirements(source);
        }

        function updateCoordinateRequirements(source) {
            const requiredElements = document.querySelectorAll('.coordinate-required');

            if (source === 'new') {
                requiredElements.forEach(el => {
                    el.style.display = 'inline';
                });
                document.getElementById('latitude').required = true;
                document.getElementById('longitude').required = true;
            } else {
                requiredElements.forEach(el => {
                    el.style.display = 'none';
                });
                document.getElementById('latitude').required = false;
                document.getElementById('longitude').required = false;
            }
        }

        function selectKwh(idpel) {
            // Clear previous selection
            document.querySelectorAll('.kwh-option').forEach(el => {
                el.classList.remove('selected');
            });

            // Select new option
            event.currentTarget.classList.add('selected');
            document.getElementById('selectedKwh').value = idpel;
        }

        function refreshKwhList() {
            // In real implementation, this would fetch updated KWh list via AJAX
            alert('Daftar KWh meter telah diperbarui');
        }

        function openLocationPicker() {
            const modal = new bootstrap.Modal(document.getElementById('locationModal'));
            modal.show();

            // Initialize map when modal is shown
            setTimeout(() => {
                initLocationPicker();
            }, 500);
        }

        function initLocationPicker() {
            // Simple implementation - replace with actual map library
            const mapContainer = document.getElementById('mapPicker');
            mapContainer.innerHTML = `
                <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                    <div class="text-center">
                        <i class="fas fa-map text-primary" style="font-size: 4rem;"></i>
                        <p class="mt-3">Klik pada peta untuk memilih lokasi</p>
                        <button type="button" class="btn btn-outline-primary" onclick="simulateMapClick()">
                            Simulasi Pilih Lokasi
                        </button>
                    </div>
                </div>
            `;
        }

        function simulateMapClick() {
            // Simulate map click - replace with actual map implementation
            selectedLat = -6.2088 + (Math.random() - 0.5) * 0.1;
            selectedLng = 106.8456 + (Math.random() - 0.5) * 0.1;

            document.getElementById('modalLatitude').value = selectedLat.toFixed(6);
            document.getElementById('modalLongitude').value = selectedLng.toFixed(6);
        }

        function useSelectedLocation() {
            if (selectedLat && selectedLng) {
                document.getElementById('latitude').value = selectedLat;
                document.getElementById('longitude').value = selectedLng;

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('locationModal'));
                modal.hide();

                // Show map preview
                showMapPreview();

                // Validate coordinates
                validateCoordinates();
            } else {
                alert('Silakan pilih lokasi di peta terlebih dahulu');
            }
        }

        function showMapPreview() {
            const mapPreview = document.getElementById('mapPreview');
            const lat = document.getElementById('latitude').value;
            const lng = document.getElementById('longitude').value;

            if (lat && lng) {
                mapPreview.style.display = 'block';
                mapPreview.innerHTML = `
                    <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                        <div class="text-center">
                            <i class="fas fa-map-marker-alt text-success" style="font-size: 3rem;"></i>
                            <p class="mt-2 mb-1"><strong>Lokasi Terpilih</strong></p>
                            <small class="text-muted">Lat: ${lat}, Lng: ${lng}</small>
                        </div>
                    </div>
                `;
            }
        }

        function validateForm() {
            const form = document.getElementById('pjuForm');
            const formData = new FormData(form);

            let isValid = true;
            let messages = [];

            // Check data source selection
            if (!formData.get('data_source')) {
                isValid = false;
                messages.push('Jenis data PJU harus dipilih');
            }

            const dataSource = formData.get('data_source');

            // Validate based on data source
            if (dataSource === 'legacy') {
                if (!formData.get('lokasi_pju')) {
                    isValid = false;
                    messages.push('Lokasi PJU harus diisi untuk data legacy');
                }
            } else if (dataSource === 'new') {
                if (!formData.get('uraian')) {
                    isValid = false;
                    messages.push('Uraian lokasi harus diisi untuk data baru');
                }
                if (!formData.get('jenis_sarana')) {
                    isValid = false;
                    messages.push('Jenis sarana harus dipilih untuk data baru');
                }
                if (!formData.get('latitude') || !formData.get('longitude')) {
                    isValid = false;
                    messages.push('Koordinat wajib diisi untuk data baru');
                }
            }

            // Common validations
            if (!formData.get('status')) {
                isValid = false;
                messages.push('Status operasional harus dipilih');
            }

            if (!formData.get('kondisi')) {
                isValid = false;
                messages.push('Kondisi fisik harus dipilih');
            }

            if (!formData.get('kode_kecamatan_id')) {
                isValid = false;
                messages.push('Kecamatan harus dipilih');
            }

            // Show validation result
            if (isValid) {
                alert('✅ Validasi berhasil! Data sudah lengkap dan dapat disimpan.');
            } else {
                alert('❌ Validasi gagal!\n\n' + messages.join('\n'));
            }
        }

        function validateCoordinates() {
            const lat = parseFloat(document.getElementById('latitude').value);
            const lng = parseFloat(document.getElementById('longitude').value);

            if (lat && lng) {
                if (lat < -11 || lat > 6 || lng < 95 || lng > 141) {
                    alert('⚠️ Peringatan: Koordinat berada di luar wilayah Indonesia');
                }
            }
        }

        // Auto-validate coordinates when changed
        document.getElementById('latitude').addEventListener('change', function() {
            if (this.value && document.getElementById('longitude').value) {
                showMapPreview();
                validateCoordinates();
            }
        });

        document.getElementById('longitude').addEventListener('change', function() {
            if (this.value && document.getElementById('latitude').value) {
                showMapPreview();
                validateCoordinates();
            }
        });

        // Form submission validation
        document.getElementById('pjuForm').addEventListener('submit', function(e) {
            const dataSource = document.querySelector('input[name="data_source"]:checked')?.value;

            if (!dataSource) {
                e.preventDefault();
                alert('Pilih jenis data PJU terlebih dahulu');
                return false;
            }

            // Validate coordinates for new data
            if (dataSource === 'new') {
                const lat = document.getElementById('latitude').value;
                const lng = document.getElementById('longitude').value;

                if (!lat || !lng) {
                    e.preventDefault();
                    alert('Koordinat wajib diisi untuk data PJU baru');
                    return false;
                }
            }

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
            submitBtn.disabled = true;

            // Reset button after 5 seconds if form doesn't submit
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set default data source if old value exists
            const oldDataSource = '{{ old('data_source') }}';
            if (oldDataSource) {
                selectDataSource(oldDataSource);
            }

            // Set selected KWh if old value exists
            const oldKwh = '{{ old('idpel_kwh_id') }}';
            if (oldKwh) {
                const kwhOption = document.querySelector(`[onclick="selectKwh('${oldKwh}')"]`);
                if (kwhOption) {
                    kwhOption.classList.add('selected');
                }
            }

            // Show map preview if coordinates exist
            if (document.getElementById('latitude').value && document.getElementById('longitude').value) {
                showMapPreview();
            }
        });

        // Pre-fill coordinates from KWh selection
        document.querySelectorAll('.kwh-option').forEach(option => {
            option.addEventListener('click', function() {
                // In real implementation, you could auto-fill nearby coordinates
                // based on the selected KWh meter location
            });
        });

        // Auto-fill form based on data source
        document.querySelectorAll('input[name="data_source"]').forEach(radio => {
            radio.addEventListener('change', function() {
                selectDataSource(this.value);
            });
        });

        // Smart defaults for new PJU
        document.getElementById('jenis_sarana')?.addEventListener('change', function() {
            if (this.value === 'PJU' && !document.getElementById('f10').value) {
                document.getElementById('f10').value = 'LED 50W';
            }
        });

        // Year validation
        document.getElementById('tahun_pengadaan')?.addEventListener('change', function() {
            const year = parseInt(this.value);
            const currentYear = new Date().getFullYear();

            if (year > currentYear) {
                alert('Tahun pengadaan tidak boleh lebih dari tahun sekarang');
                this.value = currentYear;
            }
        });
    </script>
@endpush
