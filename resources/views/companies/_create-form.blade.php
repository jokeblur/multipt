@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali data yang dimasukkan.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('companies.store') }}" method="POST">
    @csrf
    @if ($isModal)
        <input type="hidden" name="_creation_modal" value="company">
    @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="company_code" class="form-label fw-bold">Kode Perusahaan <span class="text-danger">*</span></label>
            <input type="text" id="company_code" name="company_code" value="{{ old('company_code') }}"
                class="form-control @error('company_code') is-invalid @enderror" placeholder="Misal: PT001" maxlength="20" required>
            @error('company_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="company_name" class="form-label fw-bold">Nama Perusahaan <span class="text-danger">*</span></label>
            <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                class="form-control @error('company_name') is-invalid @enderror" placeholder="Nama perusahaan lengkap" maxlength="100" required>
            @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="email" class="form-label fw-bold">Email Perusahaan <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror" placeholder="email@perusahaan.com" maxlength="100" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="phone" class="form-label fw-bold">Nomor Telepon</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                class="form-control @error('phone') is-invalid @enderror" placeholder="Misal: 02112345678" maxlength="20">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="npwp" class="form-label fw-bold">NPWP</label>
            <input type="text" id="npwp" name="npwp" value="{{ old('npwp') }}"
                class="form-control @error('npwp') is-invalid @enderror" maxlength="15">
            @error('npwp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="director_name" class="form-label fw-bold">Nama Direktur</label>
            <input type="text" id="director_name" name="director_name" value="{{ old('director_name') }}"
                class="form-control @error('director_name') is-invalid @enderror" maxlength="100">
            @error('director_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="address" class="form-label fw-bold">Alamat Perusahaan</label>
        <textarea id="address" name="address" rows="3" maxlength="255"
            class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="">-- Pilih Status --</option>
            <option value="active" @selected(old('status') === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status') === 'inactive')>Nonaktif</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="d-flex justify-content-end gap-2">
        @if ($isModal)
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        @else
            <a href="{{ route('companies.index') }}" class="btn btn-secondary">Batal</a>
        @endif
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan</button>
    </div>
</form>
