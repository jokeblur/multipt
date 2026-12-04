<h3 class="h5 fw-bold">{{ $publicInfo['project_name'] ?? 'Proyek tersedia' }}</h3>
@if (array_key_exists('project_location', $publicInfo))
    <p class="small text-muted mb-2"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $publicInfo['project_location'] ?: 'Lokasi belum ditentukan' }}</p>
@endif
@if (! empty($publicInfo['description']))
    <p class="small text-muted mb-2" style="white-space: pre-line; overflow-wrap: anywhere;">{{ $publicInfo['description'] }}</p>
@endif
@if (array_key_exists('contract_value', $publicInfo))
    <p class="small text-muted mb-2"><strong>Nilai kontrak:</strong> Rp {{ number_format((float) $publicInfo['contract_value'], 2, ',', '.') }}</p>
@endif
@if (isset($publicInfo['project_dates']))
    <p class="small text-muted mb-2"><strong>Periode:</strong> {{ $publicInfo['project_dates']['start'] ?? 'Belum ditentukan' }} &ndash; {{ $publicInfo['project_dates']['end'] ?? 'Belum ditentukan' }}</p>
@endif
