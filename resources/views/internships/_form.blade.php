{{-- Partial form lowongan magang yang dipakai ulang oleh halaman create dan edit --}}
@if (Auth::user()->role === 'admin')
    <div class="mb-3">
        <label for="company_id" class="form-label">Perusahaan <span class="text-danger">*</span></label>
        <select id="company_id"
                name="company_id"
                class="form-select @error('company_id') is-invalid @enderror"
                required>
            <option value="">-- Pilih Perusahaan --</option>
            @foreach ($companies as $company)
                <option value="{{ $company->id }}"
                    {{ old('company_id', $internship->company_id ?? '') == $company->id ? 'selected' : '' }}>
                    {{ $company->name }}
                </option>
            @endforeach
        </select>
        @error('company_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

<div class="mb-3">
    <label for="title" class="form-label">Judul Lowongan <span class="text-danger">*</span></label>
    <input type="text"
           id="title"
           name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $internship->title ?? '') }}"
           maxlength="150"
           placeholder="Contoh: Backend Developer Intern (Laravel)"
           required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
        <select id="category_id"
                name="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
                required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $internship->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
        <input type="text"
               id="location"
               name="location"
               class="form-control @error('location') is-invalid @enderror"
               value="{{ old('location', $internship->location ?? '') }}"
               placeholder="Contoh: Jakarta Selatan (Hybrid)"
               required>
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="quota" class="form-label">Kuota Peserta <span class="text-danger">*</span></label>
        <input type="number"
               id="quota"
               name="quota"
               class="form-control @error('quota') is-invalid @enderror"
               value="{{ old('quota', $internship->quota ?? 1) }}"
               min="1"
               required>
        @error('quota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="deadline" class="form-label">Batas Pendaftaran <span class="text-danger">*</span></label>
        <input type="date"
               id="deadline"
               name="deadline"
               class="form-control @error('deadline') is-invalid @enderror"
               value="{{ old('deadline', isset($internship) && $internship->deadline ? $internship->deadline->format('Y-m-d') : '') }}"
               required>
        @error('deadline')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select id="status"
                name="status"
                class="form-select @error('status') is-invalid @enderror"
                required>
            <option value="open" {{ old('status', $internship->status ?? 'open') === 'open' ? 'selected' : '' }}>
                Open
            </option>
            <option value="closed" {{ old('status', $internship->status ?? 'open') === 'closed' ? 'selected' : '' }}>
                Closed
            </option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4">
    <label for="description" class="form-label">Deskripsi Lowongan <span class="text-danger">*</span></label>
    <textarea id="description"
              name="description"
              rows="5"
              class="form-control @error('description') is-invalid @enderror"
              minlength="20"
              required>{{ old('description', $internship->description ?? '') }}</textarea>
    <div class="form-text">Minimal 20 karakter.</div>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        {{ $submitLabel ?? 'Simpan' }}
    </button>
    <a href="{{ route('internships.index') }}" class="btn btn-secondary">
        Batal
    </a>
</div>
