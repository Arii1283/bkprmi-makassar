@extends('dashboard.layouts.app')

@section('title', 'Kelola Berita')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Berita</h1>
        <a href="{{ route('news.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Berita
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Berita</h6>
        </div>
        <div class="card-body">
            @if($news->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Gambar</th>
                                <th width="25%">Judul</th>
                                <th width="15%">Status</th>
                                <th width="15%">Penulis</th>
                                <th width="15%">Tanggal</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($news as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" 
                                                 alt="{{ $item->title }}" 
                                                 class="img-thumbnail" 
                                                 style="max-width: 80px; max-height: 80px;">
                                        @else
                                            <div class="bg-light text-center p-2 rounded" style="width: 80px; height: 80px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $item->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($item->excerpt, 100) }}</small>
                                    </td>
                                    <td>
                                        @if($item->status === 'published')
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-warning">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->user->name }}</td>
                                    <td>
                                        @if($item->published_at)
                                            <div class="published-date">
                                                <i class="fas fa-calendar-check text-success me-1"></i>
                                                {{ $item->published_at->format('d M Y') }}
                                            </div>
                                            <small class="text-muted">{{ $item->published_at->format('H:i') }}</small>
                                        @else
                                            <div class="draft-date">
                                                <i class="fas fa-clock text-warning me-1"></i>
                                                {{ $item->created_at->format('d M Y') }}
                                            </div>
                                            <small class="text-muted">Draft</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <div class="btn-group-vertical" role="group">
                                                <a href="{{ route('news.show', $item) }}" 
                                                   class="btn btn-sm btn-outline-info mb-1" 
                                                   title="Lihat Detail">
                                                    <i class="fas fa-eye me-1"></i>Lihat
                                                </a>
                                                <a href="{{ route('news.edit', $item) }}" 
                                                   class="btn btn-sm btn-outline-warning mb-1" 
                                                   title="Edit Berita">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form action="{{ route('news.toggle-status', $item) }}" 
                                                      method="POST" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-secondary mb-1 w-100" 
                                                            title="{{ $item->status === 'published' ? 'Ubah ke Draft' : 'Publish' }}"
                                                            onclick="return confirm('Yakin ingin mengubah status berita ini?')">
                                                        @if($item->status === 'published')
                                                            <i class="fas fa-eye-slash me-1"></i>Draft
                                                        @else
                                                            <i class="fas fa-eye me-1"></i>Publish
                                                        @endif
                                                    </button>
                                                </form>
                                                <form action="{{ route('news.force-delete', $item) }}" 
                                                      method="POST" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger w-100" 
                                                            title="Hapus Permanen"
                                                            onclick="return confirm('PERHATIAN! Berita ini akan dihapus PERMANEN dari database dan tidak dapat dikembalikan. Yakin ingin melanjutkan?')">
                                                        <i class="fas fa-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $news->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum Ada Berita</h5>
                    <p class="text-muted">Mulai dengan menambahkan berita pertama Anda.</p>
                    <a href="{{ route('news.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Berita Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .published-date {
        color: #198754;
        font-weight: 500;
    }
    
    .draft-date {
        color: #fd7e14;
        font-weight: 500;
    }
    
    .action-buttons .btn-group-vertical {
        width: 100%;
    }
    
    .action-buttons .btn {
        font-size: 0.8rem;
    }
</style>
@endsection 