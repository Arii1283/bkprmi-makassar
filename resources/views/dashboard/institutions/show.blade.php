@extends('dashboard.layouts.app')

@section('title', 'Detail Lembaga')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Lembaga</h1>
        <div>
            <a href="{{ route('institutions.edit', $institution) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('institutions.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Lembaga Content -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Lembaga</h6>
                </div>
                <div class="card-body">
                    <h2 class="mb-3">{{ $institution->name }}</h2>
                    
                    @if($institution->image)
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/' . $institution->image) }}" 
                                 alt="{{ $institution->name }}" 
                                 class="img-fluid rounded" 
                                 style="max-height: 400px;">
                        </div>
                    @endif
                    
                    <div class="institution-content">
                        <p class="lead">{{ $institution->description }}</p>
                    </div>
                </div>
            </div>

            <!-- Alamat -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Alamat</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-map-marker-alt fa-2x text-primary me-3 mt-1"></i>
                        <div>
                            <h6 class="mb-2">Lokasi Lembaga</h6>
                            <p class="mb-0">{{ $institution->address }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Logo & Status -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Logo & Status</h6>
                </div>
                <div class="card-body text-center">
                    @if($institution->logo)
                        <img src="{{ asset('storage/' . $institution->logo) }}" 
                             alt="{{ $institution->name }}" 
                             class="img-fluid rounded mb-3" 
                             style="max-height: 150px;">
                    @else
                        <div class="bg-light rounded p-4 mb-3">
                            <i class="fas fa-building fa-3x text-muted"></i>
                            <p class="text-muted mt-2">Tidak ada logo</p>
                        </div>
                    @endif
                    
                    <div class="mb-3">
                        @if($institution->status === 'active')
                            <span class="badge bg-success fs-6">Aktif</span>
                        @else
                            <span class="badge bg-warning fs-6">Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Kontak -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Kontak</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <strong>Telepon</strong>
                        </div>
                        <p class="mb-0 ms-4">{{ $institution->phone }}</p>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <strong>Email</strong>
                        </div>
                        <p class="mb-0 ms-4">{{ $institution->email }}</p>
                    </div>

                    @if($institution->website)
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-globe text-primary me-2"></i>
                                <strong>Website</strong>
                            </div>
                            <p class="mb-0 ms-4">
                                <a href="{{ $institution->website }}" target="_blank" class="text-decoration-none">
                                    {{ $institution->website }}
                                </a>
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informasi Sistem -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Sistem</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Dibuat oleh:</strong>
                        <span class="ms-2">{{ $institution->user->name }}</span>
                    </div>

                    <div class="mb-3">
                        <strong>Dibuat:</strong>
                        <span class="ms-2">{{ $institution->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="mb-3">
                        <strong>Diupdate:</strong>
                        <span class="ms-2">{{ $institution->updated_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="mb-3">
                        <strong>Slug:</strong>
                        <span class="ms-2 text-muted">{{ $institution->slug }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('institutions.edit', $institution) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Lembaga
                        </a>
                        
                        <form action="{{ route('institutions.toggle-status', $institution) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-secondary w-100">
                                @if($institution->status === 'active')
                                    <i class="fas fa-ban me-2"></i>Nonaktifkan
                                @else
                                    <i class="fas fa-check me-2"></i>Aktifkan
                                @endif
                            </button>
                        </form>
                        
                        <form action="{{ route('institutions.destroy', $institution) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus lembaga ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Lembaga
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.institution-content {
    line-height: 1.8;
    font-size: 1.1rem;
}

.institution-content p {
    margin-bottom: 1rem;
}
</style>
@endsection 