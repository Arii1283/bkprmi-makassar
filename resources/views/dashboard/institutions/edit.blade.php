@extends('dashboard.layouts.app')

@section('title', 'Edit Lembaga')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Lembaga</h1>
        <a href="{{ route('institutions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Lembaga</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('institutions.update', $institution) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lembaga <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $institution->name) }}" 
                                   placeholder="Masukkan nama lembaga"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="5" 
                                      placeholder="Deskripsikan lembaga ini..."
                                      required>{{ old('description', $institution->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone', $institution->phone) }}" 
                                           placeholder="Contoh: +62 811 1234 5678"
                                           required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $institution->email) }}" 
                                           placeholder="contoh@lembaga.id"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" 
                                   class="form-control @error('website') is-invalid @enderror" 
                                   id="website" 
                                   name="website" 
                                   value="{{ old('website', $institution->website) }}" 
                                   placeholder="https://www.lembaga.id">
                            @error('website')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      rows="3" 
                                      placeholder="Masukkan alamat lengkap lembaga"
                                      required>{{ old('address', $institution->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Pilih Status</option>
                                <option value="active" {{ old('status', $institution->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status', $institution->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="logo" class="form-label">Logo Lembaga</label>
                            <input type="file" 
                                   class="form-control @error('logo') is-invalid @enderror" 
                                   id="logo" 
                                   name="logo" 
                                   accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah logo.</div>
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar Lembaga</label>
                            <input type="file" 
                                   class="form-control @error('image') is-invalid @enderror" 
                                   id="image" 
                                   name="image" 
                                   accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah gambar.</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Logo Saat Ini</h6>
                                <div id="current_logo" class="text-center">
                                    @if($institution->logo)
                                        <img src="{{ asset('storage/' . $institution->logo) }}" 
                                             alt="{{ $institution->name }}" 
                                             class="img-fluid rounded" 
                                             style="max-height: 150px;">
                                        <p class="text-muted mt-2">{{ basename($institution->logo) }}</p>
                                    @else
                                        <i class="fas fa-building fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">Tidak ada logo</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="card bg-light mt-3">
                            <div class="card-body">
                                <h6 class="card-title">Gambar Saat Ini</h6>
                                <div id="current_image" class="text-center">
                                    @if($institution->image)
                                        <img src="{{ asset('storage/' . $institution->image) }}" 
                                             alt="{{ $institution->name }}" 
                                             class="img-fluid rounded" 
                                             style="max-height: 150px;">
                                        <p class="text-muted mt-2">{{ basename($institution->image) }}</p>
                                    @else
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">Tidak ada gambar</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="card bg-light mt-3">
                            <div class="card-body">
                                <h6 class="card-title">Preview Logo Baru</h6>
                                <div id="logo_preview" class="text-center">
                                    <i class="fas fa-building fa-3x text-muted"></i>
                                    <p class="text-muted mt-2">Belum ada logo baru</p>
                                </div>
                            </div>
                        </div>

                        <div class="card bg-light mt-3">
                            <div class="card-body">
                                <h6 class="card-title">Preview Gambar Baru</h6>
                                <div id="image_preview" class="text-center">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                    <p class="text-muted mt-2">Belum ada gambar baru</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('institutions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Lembaga
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const logoInput = document.getElementById('logo');
    const imageInput = document.getElementById('image');
    const logoPreview = document.getElementById('logo_preview');
    const imagePreview = document.getElementById('image_preview');

    // Logo preview
    logoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                logoPreview.innerHTML = `
                    <img src="${e.target.result}" class="img-fluid rounded" style="max-height: 150px;">
                    <p class="text-muted mt-2">${file.name}</p>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            logoPreview.innerHTML = `
                <i class="fas fa-building fa-3x text-muted"></i>
                <p class="text-muted mt-2">Belum ada logo baru</p>
            `;
        }
    });

    // Image preview
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `
                    <img src="${e.target.result}" class="img-fluid rounded" style="max-height: 150px;">
                    <p class="text-muted mt-2">${file.name}</p>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = `
                <i class="fas fa-image fa-3x text-muted"></i>
                <p class="text-muted mt-2">Belum ada gambar baru</p>
            `;
        }
    });
});
</script>
@endpush 