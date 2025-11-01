{{-- resources/views/admin/kwh/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah KWh Meter')
@section('page-title', 'Tambah KWh Meter Baru')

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
                            <a href="{{ route('admin.kwh.index') }}">KWh Meter</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah Baru</li>
                    </ol>
                </nav>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>
                            Tambah KWh Meter Baru
                        </h5>
                        <small class="opacity-75">Isi semua informasi yang diperlukan untuk menambah KWh meter</small>
                    </div>

                    <form action="{{ route('admin.kwh.store') }}" method="POST" id="kwhForm">
                        @csrf

                        <!-- Informasi Dasar -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-info-circle me-2"></i>Informasi Dasar
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="idpel_kwh" class="form-label">
                                            ID Pelanggan KWh <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('idpel_kwh') is-invalid @enderror"
                                            id="idpel_kwh" name="idpel_kwh" value="{{ old('idpel_kwh') }}"
                                            placeholder="Contoh: 123456789012">
                                        @error('idpel_kwh')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">ID unik pelanggan listrik</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">
                                            Status <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('status') is-invalid @enderror" id="status"
                                            name="status">
                                            <option value="">Pilih Status</option>
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                                                Aktif</option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                                Tidak Aktif</option>
                                            <option value="maintenance"
                                                {{ old('status') == 'maintenance' ? 'selected' : '' }}>
                                                Maintenance</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="tempat_kwh" class="form-label">
                                            Tempat/Lokasi KWh <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('tempat_kwh') is-invalid @enderror"
                                            id="tempat_kwh" name="tempat_kwh" value="{{ old('tempat_kwh') }}"
                                            placeholder="Contoh: Jl. Merdeka No. 123, Kelurahan ABC">
                                        @error('tempat_kwh')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="nama_gardu" class="form-label">Nama Gardu</label>
                                        <input type="text" class="form-control @error('nama_gardu') is-invalid @enderror"
                                            id="nama_gardu" name="nama_gardu" value="{{ old('nama_gardu') }}"
                                            placeholder="Contoh: Gardu ABC">
                                        @error('nama_gardu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                    rows="3" placeholder="Deskripsi tambahan tentang KWh meter ini...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Lokasi dan Wilayah -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-map-marked-alt me-2"></i>Lokasi dan Wilayah
                            </h6>
                            <div class="row">
                                <div class="col-md-12">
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
                                            Latitude <span class="text-danger">*</span>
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
                                            Longitude <span class="text-danger">*</span>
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
                                    • Klik "Pilih di Peta" untuk memilih lokasi secara visual<br>
                                    • Atau masukkan koordinat manual (format: -6.2088, 106.8456)<br>
                                    • Koordinat untuk wilayah Indonesia: Latitude (-11 s/d 6), Longitude (95 s/d 141)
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
                                <a href="{{ route('admin.kwh.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-primary" onclick="validateForm()">
                                        <i class="fas fa-check me-2"></i>Validasi Data
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Simpan KWh Meter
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

        function openLocationPicker() {
            const modal = new bootstrap.Modal(document.getElementById('locationModal'));
            modal.show();

            // Initialize map when modal is shown
            setTimeout(() => {
                initLocationPicker();
            }, 500);
        }

        function initLocationPicker() {
            // Simple implementation - replace with actual map library (Leaflet, Google Maps, etc.)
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
            const form = document.getElementById('kwhForm');
            const formData = new FormData(form);

            let isValid = true;
            let messages = [];

            // Validate required fields
            if (!formData.get('idpel_kwh')) {
                isValid = false;
                messages.push('ID Pelanggan KWh harus diisi');
            }

            if (!formData.get('tempat_kwh')) {
                isValid = false;
                messages.push('Tempat/Lokasi KWh harus diisi');
            }

            if (!formData.get('latitude') || !formData.get('longitude')) {
                isValid = false;
                messages.push('Koordinat latitude dan longitude harus diisi');
            }

            if (!formData.get('kode_kecamatan_id')) {
                isValid = false;
                messages.push('Kecamatan harus dipilih');
            }

            if (!formData.get('status')) {
                isValid = false;
                messages.push('Status harus dipilih');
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
        document.getElementById('kwhForm').addEventListener('submit', function(e) {
            const lat = document.getElementById('latitude').value;
            const lng = document.getElementById('longitude').value;

            if (!lat || !lng) {
                e.preventDefault();
                alert('Koordinat latitude dan longitude harus diisi');
                return false;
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

        // Auto-fill coordinates helper
        document.getElementById('tempat_kwh').addEventListener('blur', function() {
            if (this.value && !document.getElementById('latitude').value) {
                // Could integrate with geocoding service here
                console.log('Could geocode address:', this.value);
            }
        });
    </script>
@endpush
