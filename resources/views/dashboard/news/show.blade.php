@extends('dashboard.layouts.app')

@section('title', 'Detail Berita')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Berita</h1>
        <div>
            <a href="{{ route('news.edit', $news) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('news.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Berita Content -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Konten Berita</h6>
                </div>
                <div class="card-body">
                    <h2 class="mb-3">{{ $news->title }}</h2>
                    
                    @if($news->image)
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/' . $news->image) }}" 
                                 alt="{{ $news->title }}" 
                                 class="img-fluid rounded" 
                                 style="max-height: 400px;">
                        </div>
                    @endif
                    
                    <div class="news-content">
                        {!! nl2br(e($news->content)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Berita Info -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Berita</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Status:</strong>
                        @if($news->status === 'published')
                            <span class="badge bg-success ms-2">Published</span>
                        @else
                            <span class="badge bg-warning ms-2">Draft</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>Penulis:</strong>
                        <span class="ms-2">{{ $news->user->name }}</span>
                    </div>

                    <div class="mb-3">
                        <strong>Dibuat:</strong>
                        <span class="ms-2">{{ $news->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="mb-3">
                        <strong>Diupdate:</strong>
                        <span class="ms-2">{{ $news->updated_at->format('d/m/Y H:i') }}</span>
                    </div>

                    @if($news->published_at)
                        <div class="mb-3">
                            <strong>Dipublikasikan:</strong>
                            <span class="ms-2">{{ $news->published_at->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif

                    <div class="mb-3">
                        <strong>Slug:</strong>
                        <span class="ms-2 text-muted">{{ $news->slug }}</span>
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
                        <a href="{{ route('news.edit', $news) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Berita
                        </a>
                        
                        <form action="{{ route('news.toggle-status', $news) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-secondary w-100">
                                @if($news->status === 'published')
                                    <i class="fas fa-eye-slash me-2"></i>Ubah ke Draft
                                @else
                                    <i class="fas fa-eye me-2"></i>Publish Berita
                                @endif
                            </button>
                        </form>
                        
                        <form action="{{ route('news.destroy', $news) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Berita
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.news-content {
    line-height: 1.8;
    font-size: 1.1rem;
}

.news-content p {
    margin-bottom: 1rem;
}
</style>
@endsection 