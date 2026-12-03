{{-- Partial form kategori yang dipakai ulang oleh halaman create dan edit --}}
<div class="mb-4">
    <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
    <input type="text"
           id="name"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $category->name ?? '') }}"
           maxlength="100"
           placeholder="Contoh: Software Development"
           required
           autofocus>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        {{ $submitLabel ?? 'Simpan' }}
    </button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        Batal
    </a>
</div>
