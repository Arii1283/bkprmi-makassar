@extends('dashboard.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
        <!-- Stats Cards -->
        <div class="row">
            <div class="col">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <div class="stats-icon primary d-inline-flex align-items-center justify-content-center mb-3">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stats-number h2 text-primary mb-1">{{ $totalCount }}</div>
                    <div class="stats-label text-muted">Total Berita</div>
                </div>
                </div>
            </div>
            
            <div class="col">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <div class="stats-icon success d-inline-flex align-items-center justify-content-center mb-3">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stats-number h2 text-success mb-1">{{ $publishedCount }}</div>
                    <div class="stats-label text-muted">Berita Published</div>
                </div>
                </div>
            </div>
            
            <div class="col">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <div class="stats-icon warning d-inline-flex align-items-center justify-content-center mb-3">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="stats-number h2 text-warning mb-1">{{ $draftCount }}</div>
                    <div class="stats-label text-muted">Berita Draft</div>
                </div>
                </div>
            </div>
            
            <!-- <div class="col-lg-3 col-md-6">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <div class="stats-icon info d-inline-flex align-items-center justify-content-center mb-3">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="stats-number h2 text-info mb-1">{{ auth()->user()->name }}</div>
                    <div class="stats-label text-muted">Admin</div>
                </div>
                </div>
            </div> -->
        </div>
        <br>

        <!-- Berita Section -->
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-newspaper me-2"></i>Berita Terbaru</h5>
                <a href="{{ route('news.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah Berita
                </a>
            </div>
            
        <div class="card-body">
            @if($news->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Penulis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($news as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" 
                                                     class="rounded me-3" 
                                                     alt="{{ $item->title }}"
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="fas fa-newspaper text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ Str::limit($item->title, 50) }}</strong>
                                                <br>
                                                <small class="text-muted">{{ Str::limit($item->excerpt, 80) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->status === 'published')
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-warning">Draft</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->published_at)
                                            {{ $item->published_at->format('d/m/Y H:i') }}
                                        @else
                                            {{ $item->created_at->format('d/m/Y H:i') }}
                                        @endif
                                    </td>
                                    <td>{{ $item->user->name }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('news.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('news.edit', $item) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('news.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-3">
                    {{ $news->links() }}
                </div>
                
                <div class="text-center mt-3">
                    <a href="{{ route('news.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i>Lihat Semua Berita
                    </a>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                    <h5 class="mb-3">Belum Ada Berita</h5>
                    <p class="text-muted mb-4">
                        Saat ini belum ada berita yang tersedia. 
                        Silakan tambahkan berita baru untuk memulai.
                    </p>
                    <a href="{{ route('news.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Berita Pertama
                    </a>
                </div>
            @endif
        </div>
        </div>

        <!-- Quick Actions -->
    <div class="card shadow">
        <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
            </div>
            
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-primary mb-3">Buat Berita Baru</h6>
                    <p class="text-muted">Buat berita baru dengan konten yang menarik untuk pengunjung website.</p>
                    <a href="{{ route('news.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Berita
                    </a>
                </div>
                
                <div class="col-md-6">
                    <h6 class="text-primary mb-3">Kelola Berita</h6>
                    <p class="text-muted">Lihat dan kelola semua berita yang sudah ada dalam sistem.</p>
                    <a href="{{ route('news.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i>Kelola Berita
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        font-size: 1.5rem;
        color: white;
    }
    
    .stats-icon.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .stats-icon.success {
        background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    }
    
    .stats-icon.warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .stats-icon.info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .stats-number {
        font-weight: 700;
    }
    
    .card {
        border-radius: 15px;
        transition: transform 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection 