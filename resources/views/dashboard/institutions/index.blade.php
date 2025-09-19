@extends('dashboard.layouts.app')

@section('title', 'Kelola Lembaga')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Lembaga</h1>
        <a href="{{ route('institutions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Lembaga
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
            <h6 class="m-0 font-weight-bold text-primary">Daftar Lembaga</h6>
        </div>
        <div class="card-body">
            @if($institutions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Logo</th>
                                <th width="20%">Nama Lembaga</th>
                                <th width="15%">Status</th>
                                <th width="15%">Kontak</th>
                                <th width="15%">Alamat</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($institutions as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($item->logo)
                                            <img src="{{ asset('storage/' . $item->logo) }}" 
                                                 alt="{{ $item->name }}" 
                                                 class="img-thumbnail" 
                                                 style="max-width: 80px; max-height: 80px;">
                                        @else
                                            <div class="bg-light text-center p-2 rounded" style="width: 80px; height: 80px;">
                                                <i class="fas fa-building text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $item->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($item->description, 100) }}</small>
                                    </td>
                                    <td>
                                        @if($item->status === 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-warning">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><i class="fas fa-phone me-1"></i>{{ $item->phone }}</div>
                                            <div><i class="fas fa-envelope me-1"></i>{{ $item->email }}</div>
                                            @if($item->website)
                                                <div><i class="fas fa-globe me-1"></i>{{ $item->website }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ Str::limit($item->address, 80) }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('institutions.show', $item) }}" 
                                               class="btn btn-sm btn-info" 
                                               title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('institutions.edit', $item) }}" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('institutions.toggle-status', $item) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-secondary" 
                                                        title="{{ $item->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                        onclick="return confirm('Yakin ingin mengubah status lembaga ini?')">
                                                    @if($item->status === 'active')
                                                        <i class="fas fa-ban"></i>
                                                    @else
                                                        <i class="fas fa-check"></i>
                                                    @endif
                                                </button>
                                            </form>
                                            <form action="{{ route('institutions.destroy', $item) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="Hapus"
                                                        onclick="return confirm('Yakin ingin menghapus lembaga ini?')">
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

                <div class="d-flex justify-content-center">
                    {{ $institutions->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum Ada Lembaga</h5>
                    <p class="text-muted">Mulai dengan menambahkan lembaga pertama Anda.</p>
                    <a href="{{ route('institutions.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Lembaga Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 