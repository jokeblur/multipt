<div class="row">
    <div class="{{ ($isModal ?? false) ? 'col-12' : 'col-xl-9' }}">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-clipboard-list text-primary me-2"></i> Informasi Proyek
                </h5>
            </div>
            <div class="card-body">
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

                <form action="{{ $isEditing ? route('projects.update', $project) : route('projects.store') }}"
                    method="POST" data-modal-source-form>
                    @csrf
                    @if ($isModal ?? false)
                        <input type="hidden" name="_creation_modal" value="project">
                    @endif
                    @if ($isEditing)
                        @method('PUT')
                    @endif

                    @if (auth()->user()->hasRole('super_admin'))
                        <div class="alert alert-info">PT ditunjuk dari daftar pengajuan setelah proyek dipublikasikan.</div>
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="project_code" class="form-label fw-semibold">Kode Proyek <span class="text-danger">*</span></label>
                            <input id="project_code" name="project_code" type="text"
                                class="form-control @error('project_code') is-invalid @enderror"
                                value="{{ old('project_code', $project->project_code ?? '') }}" maxlength="50" required>
                            @error('project_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="project_name" class="form-label fw-semibold">Nama Proyek <span class="text-danger">*</span></label>
                            <input id="project_name" name="project_name" type="text"
                                class="form-control @error('project_name') is-invalid @enderror"
                                value="{{ old('project_name', $project->project_name ?? '') }}" maxlength="255" required>
                            @error('project_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="project_location" class="form-label fw-semibold">Lokasi</label>
                            <input id="project_location" name="project_location" type="text"
                                class="form-control @error('project_location') is-invalid @enderror"
                                value="{{ old('project_location', $project->project_location ?? '') }}" maxlength="255">
                            @error('project_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="contract_number" class="form-label fw-semibold">Nomor Kontrak</label>
                            <input id="contract_number" name="contract_number" type="text"
                                class="form-control @error('contract_number') is-invalid @enderror"
                                value="{{ old('contract_number', $project->contract_number ?? '') }}" maxlength="255">
                            @error('contract_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="contract_value" class="form-label fw-semibold">Nilai Kontrak (Rp) <span class="text-danger">*</span></label>
                            <input id="contract_value" name="contract_value" type="number" min="0" step="0.01"
                                class="form-control @error('contract_value') is-invalid @enderror"
                                value="{{ old('contract_value', $project->contract_value ?? '0') }}" required>
                            @error('contract_value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="start_date" class="form-label fw-semibold">Tanggal Mulai</label>
                            <input id="start_date" name="start_date" type="date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', isset($project) && $project->start_date ? $project->start_date->format('Y-m-d') : '') }}">
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="end_date" class="form-label fw-semibold">Tanggal Selesai</label>
                            <input id="end_date" name="end_date" type="date"
                                class="form-control @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date', isset($project) && $project->end_date ? $project->end_date->format('Y-m-d') : '') }}">
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach ([
                                    'draft' => 'Draft',
                                    'persiapan' => 'Persiapan',
                                    'berjalan' => 'Berjalan',
                                    'tertunda' => 'Tertunda',
                                    'selesai' => 'Selesai',
                                    'dibatalkan' => 'Dibatalkan',
                                ] as $value => $label)
                                    <option value="{{ $value }}"
                                        @selected(old('status', $project->status ?? 'draft') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="progress_percentage" class="form-label fw-semibold">Progres (%) <span class="text-danger">*</span></label>
                            <input id="progress_percentage" name="progress_percentage" type="number" min="0" max="100" step="1"
                                class="form-control @error('progress_percentage') is-invalid @enderror"
                                value="{{ old('progress_percentage', $project->progress_percentage ?? 0) }}" required>
                            @error('progress_percentage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Deskripsi</label>
                        <textarea id="description" name="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror">{{ old('description', $project->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if (auth()->user()->hasRole('super_admin'))
                        @php
                            $publicFields = old('is_public') !== null
                                ? old('public_fields', [])
                                : ($project->public_fields ?? []);
                            $publicFields = is_array($publicFields) ? $publicFields : [];
                        @endphp
                        <fieldset class="border rounded p-3 mb-4">
                            <legend class="float-none w-auto px-2 fs-6 fw-bold">Publikasi di Halaman Awal</legend>
                            <div class="form-check form-switch mb-3">
                                <input type="hidden" name="is_public" value="0">
                                <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1"
                                    @checked((bool) old('is_public', $project->is_public ?? false))>
                                <label class="form-check-label fw-semibold" for="is_public">Tampilkan proyek di halaman publik</label>
                            </div>
                            <p class="small text-muted mb-2">Pilih informasi yang boleh dilihat semua pengunjung. Informasi publik diperbarui saat Super Admin menyimpan proyek; perubahan oleh Admin PT tidak langsung ditampilkan.</p>
                            @foreach (\App\Models\Project::PUBLIC_FIELDS as $field => $label)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="public_{{ $field }}"
                                        name="public_fields[]" value="{{ $field }}"
                                        @checked(in_array($field, $publicFields, true))>
                                    <label class="form-check-label" for="public_{{ $field }}">{{ $label }}</label>
                                </div>
                            @endforeach
                            @error('public_fields')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </fieldset>
                    @endif

                    <div class="d-flex justify-content-end gap-2">
                        @if ($isModal ?? false)
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        @else
                            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Batal</a>
                        @endif
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Proyek' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @unless ($isModal ?? false)
    <div class="col-xl-3">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body">
                <h5 class="card-title fw-bold"><i class="fas fa-lightbulb text-warning me-2"></i>Catatan</h5>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">Kode proyek harus unik.</li>
                    <li class="mb-2">Tanggal selesai tidak boleh sebelum tanggal mulai.</li>
                    <li>Progres harus bernilai antara 0% dan 100%.</li>
                </ul>
            </div>
            @endunless
        </div>
    </div>
</div>
