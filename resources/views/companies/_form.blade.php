{{-- Partial form perusahaan yang dipakai ulang oleh halaman create dan edit --}}
@if (Auth::user()->role === 'admin' && ! isset($company))
    <div class="mb-3">
        <label for="user_id" class="form-label">Akun Pemilik Perusahaan <span class="text-danger">*</span></label>
        <select id="user_id"
                name="user_id"
                class="form-select @error('user_id') is-invalid @enderror"
                required>
            <option value="">-- Pilih Akun Perusahaan --</option>
            @foreach ($companyUsers as $companyUser)
                <option value="{{ $companyUser->id }}" {{ old('user_id') == $companyUser->id ? 'selected' : '' }}>
                    {{ $companyUser->name }} ({{ $companyUser->email }})
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

<div class="mb-3">
    <label for="name" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
    <input type="text"
           id="name"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $company->name ?? '') }}"
           maxlength="150"
           placeholder="Contoh: PT Nusantara Teknologi Digital"
           required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
    <input type="text"
           id="address"
           name="address"
           class="form-control @error('address') is-invalid @enderror"
           value="{{ old('address', $company->address ?? '') }}"
           placeholder="Jl. Sudirman No. 45, Jakarta Selatan"
           required>
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="phone" class="form-label">Telepon <span class="text-danger">*</span></label>
        <input type="text"
               id="phone"
               name="phone"
               class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $company->phone ?? '') }}"
               maxlength="20"
               placeholder="Contoh: 021-5550101"
               required>
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="website" class="form-label">Website (Opsional)</label>
        <input type="url"
               id="website"
               name="website"
               class="form-control @error('website') is-invalid @enderror"
               value="{{ old('website', $company->website ?? '') }}"
               placeholder="https://contoh.com">
        @error('website')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4">
    <label for="description" class="form-label">Deskripsi Perusahaan <span class="text-danger">*</span></label>
    <textarea id="description"
              name="description"
              rows="4"
              class="form-control @error('description') is-invalid @enderror"
              minlength="20"
              required>{{ old('description', $company->description ?? '') }}</textarea>
    <div class="form-text">Minimal 20 karakter.</div>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        {{ $submitLabel ?? 'Simpan' }}
    </button>
    <a href="{{ route('companies.index') }}" class="btn btn-secondary">
        Batal
    </a>
</div>
