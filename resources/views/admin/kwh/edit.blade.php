{{-- resources/views/admin/kwh/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Edit KWh Meter')
@section('page-title', 'Edit KWh Meter')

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

        .readonly-field {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        .info-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .pju-connection {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
        }

        .coordinates-helper {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }

        .map-preview {
            height: 250px;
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
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.kwh.show', $kwh) }}">{{ $kwh->idpel_kwh }}</a>
                        </li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Edit KWh Meter: {{ $kwh->idpel_kwh }}
                        </h5>
                        <small class="opacity-75">Perbarui informasi KWh meter</small>
                    </div>

                    <!-- Current Info -->
                    <div class="form-section">
                        <h6 class="section-title">
                            <i class="fas fa-info-circle me-2"></i>Informasi Saat Ini
                        </h6>
                        <div class="info-card">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>ID Pelanggan:</strong> {{ $kwh->idpel_kwh }}<br>
                                    <strong>Lokasi:</strong> {{ $kwh->tempat_kwh }}<br>
                                    <strong>Status:</strong>
                                    <span
                                        class="badge bg-{{ $kwh->status == 'active' ? 'success' : ($kwh->status == 'maintenance' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($kwh->status) }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Kecamatan:</strong> {{ $kwh->kecamatan->nama_kecamatan ?? '-' }}<br>
                                    <strong>Koordinat:</strong> {{ $kwh->latitude }}, {{ $kwh->longitude }}<br>
                                    <strong>Terakhir diupdate:</strong>
                                    {{ $kwh->updated_at ? $kwh->updated_at->format('d/m/Y H:i') : '-' }}
                                </div>
                            </div>
                        </div>

                        <!-- PJU Connections -->
                        @if ($kwh->pjus->count() > 0)
                            <div class="mb-3">
                                <strong>PJU yang Terhubung ({{ $kwh->pjus->count() }}):</strong>
                                @foreach ($kwh->pjus as $pju)
                                    <div class="pju-connection">
                                        <i class="fas fa-lightbulb me-2"></i>
                                        <strong>{{ $pju->lokasi_pju ?? $pju->uraian }}</strong>
                                        <span
                                            class="badge bg-{{ $pju->status == 'active' ? 'success' : 'secondary' }} ms-2">
                                            {{ ucfirst($pju->status) }}
                                        </span>
                                        <span class="badge bg-{{ $pju->kondisi == 'baik' ? 'info' : 'warning' }} ms-1">
                                            {{ ucfirst($pju->kondisi) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('admin.kwh.update', $kwh) }}" method="POST" id="kwhEditForm">
                        @csrf
                        @method('PUT')

                        <!-- Informasi Dasar -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-edit me-2"></i>Edit Informasi Dasar
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="idpel_kwh" class="form-label">
                                            ID Pelanggan KWh
                                        </label>
                                        <input type="text" class="form-control readonly-field" id="idpel_kwh"
                                            value="{{ $kwh->idpel_kwh }}" readonly>
                                        <small class="text-muted">ID Pelanggan tidak dapat diubah</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">
                                            Status <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('status') is-invalid @enderror" id="status"
                                            name="status">
                                            <option value="active"
                                                {{ old('status', $kwh->status) == 'active' ? 'selected' : '' }}>
                                                Aktif</option>
                                            <option value="inactive"
                                                {{ old('status', $kwh->status) == 'inactive' ? 'selected' : '' }}>
                                                Tidak Aktif</option>
                                            <option value="maintenance"
                                                {{ old('status', $kwh->status) == 'maintenance' ? 'selected' : '' }}>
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
                                            id="tempat_kwh" name="tempat_kwh"
                                            value="{{ old('tempat_kwh', $kwh->tempat_kwh) }}"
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
                                            id="nama_gardu" name="nama_gardu"
                                            value="{{ old('nama_gardu', $kwh->nama_gardu) }}"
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
                                    rows="3" placeholder="Deskripsi tambahan tentang KWh meter ini...">{{ old('description', $kwh->description) }}</textarea>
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
                                                    {{ old('kode_kecamatan_id', $kwh->kode_kecamatan_id) == $kecamatan->kode_kecamatan ? 'selected' : '' }}>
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
                                            name="latitude" value="{{ old('latitude', $kwh->latitude) }}"
                                            placeholder="Contoh: -6.2088">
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
                                            name="longitude" value="{{ old('longitude', $kwh->longitude) }}"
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
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-map btn-sm" onclick="openLocationPicker()">
                                            <i class="fas fa-map-marker-alt me-1"></i>Pilih di Peta
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-sm"
                                            onclick="showCurrentLocation()">
                                            <i class="fas fa-eye me-1"></i>Lihat Lokasi Saat Ini
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted">
                                    • Klik "Pilih di Peta" untuk memilih lokasi baru secara visual<br>
                                    • Klik "Lihat Lokasi Saat Ini" untuk melihat posisi koordinat yang ada<br>
                                    • Atau edit koordinat manual (format: -6.2088, 106.8456)
                                </small>
                            </div>

                            <!-- Map Preview -->
                            <div id="mapPreview" class="map-preview">
                                <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                    <div class="text-center">
                                        <i class="fas fa-map-marker-alt text-success" style="font-size: 3rem;"></i>
                                        <p class="mt-2 mb-1"><strong>Lokasi Saat Ini</strong></p>
                                        <small class="text-muted">Lat: {{ $kwh->latitude }}, Lng:
                                            {{ $kwh->longitude }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-section">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.kwh.show', $kwh) }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail
                                    </a>
                                    <a href="{{ route('admin.kwh.index') }}" class="btn btn-outline-info">
                                        <i class="fas fa-list me-2"></i>Daftar KWh
                                    </a>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-primary" onclick="validateForm()">
                                        <i class="fas fa-check me-2"></i>Validasi Data
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Simpan Perubahan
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
            // Get current coordinates
            const currentLat = parseFloat(document.getElementById('latitude').value) || {{ $kwh->latitude }};
            const currentLng = parseFloat(document.getElementById('longitude').value) || {{ $kwh->longitude }};

            // Simple implementation - replace with actual map library
            const mapContainer = document.getElementById('mapPicker');
            mapContainer.innerHTML = `
                <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                    <div class="text-center">
                        <i class="fas fa-map text-primary" style="font-size: 4rem;"></i>
                        <p class="mt-3">Lokasi saat ini: ${currentLat.toFixed(6)}, ${currentLng.toFixed(6)}</p>
                        <p>Klik pada peta untuk memilih lokasi baru</p>
                        <button type="button" class="btn btn-outline-primary" onclick="simulateMapClick()">
                            Simulasi Pilih Lokasi Baru
                        </button>
                    </div>
                </div>
            `;
        }

        function simulateMapClick() {
            // Simulate map click - replace with actual map implementation
            selectedLat = {{ $kwh->latitude }} + (Math.random() - 0.5) * 0.01;
            selectedLng = {{ $kwh->longitude }} + (Math.random() - 0.5) * 0.01;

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

                // Update map preview
                updateMapPreview();

                // Validate coordinates
                validateCoordinates();
            } else {
                alert('Silakan pilih lokasi di peta terlebih dahulu');
            }
        }

        function showCurrentLocation() {
            const lat = {{ $kwh->latitude }};
            const lng = {{ $kwh->longitude }};

            // Open in external map service
            const mapUrl = `https://www.google.com/maps?q=${lat},${lng}&z=18`;
            window.open(mapUrl, '_blank');
        }

        function updateMapPreview() {
            const mapPreview = document.getElementById('mapPreview');
            const lat = document.getElementById('latitude').value;
            const lng = document.getElementById('longitude').value;

            if (lat && lng) {
                mapPreview.innerHTML = `
                    <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                        <div class="text-center">
                            <i class="fas fa-map-marker-alt text-success" style="font-size: 3rem;"></i>
                            <p class="mt-2 mb-1"><strong>Lokasi Diperbarui</strong></p>
                            <small class="text-muted">Lat: ${lat}, Lng: ${lng}</small>
                        </div>
                    </div>
                `;
            }
        }

        function validateForm() {
            const form = document.getElementById('kwhEditForm');
            const formData = new FormData(form);

            let isValid = true;
            let messages = [];

            // Validate required fields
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

            // Check if coordinates changed
            const currentLat = parseFloat(formData.get('latitude'));
            const currentLng = parseFloat(formData.get('longitude'));
            const originalLat = {{ $kwh->latitude }};
            const originalLng = {{ $kwh->longitude }};

            if (Math.abs(currentLat - originalLat) > 0.0001 || Math.abs(currentLng - originalLng) > 0.0001) {
                messages.push('⚠️ Koordinat telah diubah dari lokasi asli');
            }

            // Show validation result
            if (isValid) {
                alert('✅ Validasi berhasil! Data sudah lengkap dan dapat disimpan.\n\n' + messages.join('\n'));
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
                updateMapPreview();
                validateCoordinates();
            }
        });

        document.getElementById('longitude').addEventListener('change', function() {
            if (this.value && document.getElementById('latitude').value) {
                updateMapPreview();
                validateCoordinates();
            }
        });

        // Form submission validation
        document.getElementById('kwhEditForm').addEventListener('submit', function(e) {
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

        // Status change handler
        document.getElementById('status').addEventListener('change', function() {
            const status = this.value;
            const pjuCount = {{ $kwh->pjus->count() }};

            if (status === 'inactive' && pjuCount > 0) {
                alert(
                    `⚠️ Peringatan: KWh meter ini terhubung dengan ${pjuCount} PJU. Menonaktifkan KWh meter dapat mempengaruhi status PJU yang terhubung.`
                );
            }
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Show current location on map preview
            updateMapPreview();
        });
    </script>
@endpush
