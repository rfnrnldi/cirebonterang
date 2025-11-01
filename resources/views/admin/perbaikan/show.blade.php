{{-- resources/views/admin/perbaikan/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail Perbaikan')
@section('page-title', 'Detail Data Perbaikan')

@push('styles')
    <style>
        .detail-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .detail-section {
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .detail-section:last-child {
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

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #6c757d;
            min-width: 120px;
        }

        .detail-value {
            color: #495057;
            font-weight: 500;
        }

        .km-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }

        .km-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .km-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .action-buttons {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }

        .btn-action-primary {
            margin: 0 5px;
            min-width: 120px;
        }

        .info-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .info-success {
            background: #d4edda;
            color: #155724;
        }

        .info-warning {
            background: #fff3cd;
            color: #856404;
        }

        .info-danger {
            background: #f8d7da;
            color: #721c24;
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
                    <li class="breadcrumb-item active">Detail Perbaikan</li>
                </ol>
            </nav>

            <!-- Informasi Utama -->
            <div class="detail-card">
                <div class="detail-section">
                    <div class="section-title">
                        <i class="fas fa-info-circle"></i>
                        Informasi Perbaikan
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Tanggal:</span>
                        <span class="detail-value">
                            {{ $perbaikan->tanggal->format('d F Y') }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Teknisi:</span>
                        <span class="detail-value">
                            <strong>{{ $perbaikan->nama_teknisi }}</strong>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Lokasi:</span>
                        <span class="detail-value">{{ $perbaikan->lokasi }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Dibuat:</span>
                        <span class="detail-value">
                            {{ $perbaikan->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Terakhir Update:</span>
                        <span class="detail-value">
                            {{ $perbaikan->updated_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                </div>

                <!-- Data Kilometer -->
                <div class="detail-section">
                    <div class="section-title">
                        <i class="fas fa-road"></i>
                        Data Kilometer Kendaraan
                    </div>

                    @if ($perbaikan->km_awal && $perbaikan->km_akhir)
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="text-center p-3 border rounded">
                                    <div class="h4 text-info mb-1">{{ number_format($perbaikan->km_awal, 0) }}</div>
                                    <small class="text-muted">KM Awal</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 border rounded">
                                    <div class="h4 text-primary mb-1">{{ number_format($perbaikan->km_akhir, 0) }}</div>
                                    <small class="text-muted">KM Akhir</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="km-summary">
                                    <div class="km-number">{{ number_format($perbaikan->total_km, 0) }}</div>
                                    <div class="km-label">Total KM</div>
                                </div>
                            </div>
                        </div>

                        @if ($perbaikan->total_km > 100)
                            <div class="alert alert-warning" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Perjalanan cukup jauh ({{ number_format($perbaikan->total_km, 0) }} km)
                            </div>
                        @elseif($perbaikan->total_km > 0)
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                Total perjalanan {{ number_format($perbaikan->total_km, 0) }} km
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            Data kilometer tidak tersedia
                        </div>
                    @endif
                </div>

                <!-- Deskripsi Perbaikan -->
                <div class="detail-section">
                    <div class="section-title">
                        <i class="fas fa-clipboard-list"></i>
                        Deskripsi Perbaikan
                    </div>

                    <div class="p-3 bg-light rounded">
                        <p class="mb-0">{{ $perbaikan->deskripsi }}</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('admin.perbaikan.index') }}"
                            class="btn btn-outline-secondary btn-action-primary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>

                        <a href="{{ route('admin.perbaikan.edit', $perbaikan) }}"
                            class="btn btn-warning btn-action-primary">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>

                        <button type="button" class="btn btn-danger btn-action-primary" onclick="confirmDelete()">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </button>

                        <button type="button" class="btn btn-info btn-action-primary" onclick="window.print()">
                            <i class="fas fa-print me-1"></i>Print
                        </button>
                    </div>
                </div>
            </div>

            <!-- Form untuk delete -->
            <form id="deleteForm" action="{{ route('admin.perbaikan.destroy', $perbaikan) }}" method="POST"
                style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function confirmDelete() {
            if (confirm('Yakin ingin menghapus data perbaikan ini?\n\nData yang sudah dihapus tidak dapat dikembalikan.')) {
                document.getElementById('deleteForm').submit();
            }
        }

        // Print styles
        window.addEventListener('beforeprint', function() {
            // Hide action buttons when printing
            document.querySelector('.action-buttons').style.display = 'none';
        });

        window.addEventListener('afterprint', function() {
            // Show action buttons after printing
            document.querySelector('.action-buttons').style.display = 'block';
        });
    </script>

    <style media="print">
        /* Print styles */
        .breadcrumb,
        .action-buttons {
            display: none !important;
        }

        .detail-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        .km-summary {
            background: #f8f9fa !important;
            color: #333 !important;
            border: 2px solid #667eea !important;
        }

        body {
            font-size: 12px !important;
        }

        .section-title {
            font-size: 14px !important;
            font-weight: bold !important;
        }
    </style>
@endpush
