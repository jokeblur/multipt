<div class="row">
    <div class="col-xl-9">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Periksa kembali data aktivitas.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ $isEditing
                        ? route('projects.timelines.update', [$project, $timeline])
                        : route('projects.timelines.store', $project) }}"
                    method="POST" data-modal-source-form
                >
                    @csrf
                    @if ($isEditing)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="activity_name" class="form-label fw-semibold">Nama aktivitas <span class="text-danger">*</span></label>
                        <input
                            id="activity_name"
                            name="activity_name"
                            type="text"
                            class="form-control @error('activity_name') is-invalid @enderror"
                            value="{{ old('activity_name', $timeline->activity_name ?? '') }}"
                            maxlength="255"
                            required
                        >
                        @error('activity_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="start_date" class="form-label fw-semibold">Tanggal mulai <span class="text-danger">*</span></label>
                            <input
                                id="start_date"
                                name="start_date"
                                type="date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', $timeline->start_date?->format('Y-m-d')) }}"
                                required
                            >
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="end_date" class="form-label fw-semibold">Tanggal selesai <span class="text-danger">*</span></label>
                            <input
                                id="end_date"
                                name="end_date"
                                type="date"
                                class="form-control @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date', $timeline->end_date?->format('Y-m-d')) }}"
                                required
                            >
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select
                                id="status"
                                name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required
                            >
                                @foreach (\App\Models\ProjectTimeline::STATUSES as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        @selected(old('status', $timeline->status ?? 'belum_dimulai') === $value)
                                    >
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Deskripsi (opsional)</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            maxlength="2000"
                            class="form-control @error('description') is-invalid @enderror"
                        >{{ old('description', $timeline->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('projects.timelines.index', $project) }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Aktivitas' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body">
                <h5 class="card-title fw-bold"><i class="fas fa-lightbulb text-warning me-2"></i>Catatan</h5>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">Tanggal selesai harus sama atau setelah tanggal mulai.</li>
                    <li>Status dapat diubah menjadi berjalan, selesai, atau tertunda.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
