@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- ── Cards de resumo ── --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:48px;height:48px;">
                    <i class="bi bi-eye-fill text-primary fs-5"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ number_format($totalVisits) }}</div>
                    <div class="text-muted small">Total de visitas</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:48px;height:48px;">
                    <i class="bi bi-person-fill text-success fs-5"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ number_format($uniqueIps) }}</div>
                    <div class="text-muted small">IPs únicos</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:48px;height:48px;">
                    <i class="bi bi-globe text-warning fs-5"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ number_format($totalCountries) }}</div>
                    <div class="text-muted small">Países</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:48px;height:48px;">
                    <i class="bi bi-building text-info fs-5"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold text-truncate" style="max-width:120px;">
                        {{ $topVendor?->name ?? '—' }}
                    </div>
                    <div class="text-muted small">Vendor mais visitado</div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Linha do tempo (largura total) ── --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-graph-up me-2 text-primary"></i>Visitas nos últimos 30 dias
            </div>
            <div class="card-body">
                <canvas id="chartTimeline" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ── País + Vendor ── --}}
<div class="row g-3 mb-4">

    <div class="col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-flag me-2 text-primary"></i>Visitas por país (top 10)
            </div>
            <div class="card-body">
                <canvas id="chartCountry"></canvas>
            </div>
        </div>
    </div>

    <div class="col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-building me-2 text-primary"></i>Vendors mais visitados
            </div>
            <div class="card-body">
                <canvas id="chartVendor"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- ── Commodity types + Dispositivos ── --}}
<div class="row g-3 mb-4">

    <div class="col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-tags me-2 text-primary"></i>Categorias mais acessadas
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="chartCommodityType" style="max-height:280px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-display me-2 text-primary"></i>Dispositivos
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="chartDevice" style="max-height:280px;"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- ── Browsers + Top ASNs ── --}}
<div class="row g-3 mb-4">

    <div class="col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-browser-chrome me-2 text-primary"></i>Browsers
            </div>
            <div class="card-body">
                <canvas id="chartBrowser"></canvas>
            </div>
        </div>
    </div>

    <div class="col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-hdd-network me-2 text-primary"></i>Top provedores (ASN)
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Provedor</th>
                            <th>ASN</th>
                            <th class="text-end pe-3">Visitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topAsns as $asn)
                            <tr>
                                <td class="ps-3">{{ $asn->as_name }}</td>
                                <td class="text-muted">{{ $asn->asn }}</td>
                                <td class="text-end pe-3 fw-semibold">{{ number_format($asn->total) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Sem dados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const COLORS = [
        '#4e79a7','#f28e2b','#e15759','#76b7b2',
        '#59a14f','#edc948','#b07aa1','#ff9da7',
        '#9c755f','#bab0ac'
    ];

    Chart.defaults.font.family = "'Segoe UI', system-ui, sans-serif";
    Chart.defaults.font.size   = 12;

    // ── Linha do tempo ──────────────────────────────────────────────
    new Chart(document.getElementById('chartTimeline'), {
        type: 'line',
        data: {
            labels: @json($timeline->keys()),
            datasets: [{
                label: 'Visitas',
                data: @json($timeline->values()),
                borderColor: '#4e79a7',
                backgroundColor: 'rgba(78,121,167,0.12)',
                fill: true,
                tension: 0.3,
                pointRadius: 3,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // ── País ────────────────────────────────────────────────────────
    new Chart(document.getElementById('chartCountry'), {
        type: 'bar',
        data: {
            labels: @json($byCountry->keys()),
            datasets: [{
                label: 'Visitas',
                data: @json($byCountry->values()),
                backgroundColor: COLORS,
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // ── Vendor ──────────────────────────────────────────────────────
    new Chart(document.getElementById('chartVendor'), {
        type: 'bar',
        data: {
            labels: @json($byVendor->keys()),
            datasets: [{
                label: 'Visitas',
                data: @json($byVendor->values()),
                backgroundColor: COLORS,
                borderRadius: 4,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // ── Commodity types ─────────────────────────────────────────────
    new Chart(document.getElementById('chartCommodityType'), {
        type: 'doughnut',
        data: {
            labels: @json($byCommodityType->keys()),
            datasets: [{
                data: @json($byCommodityType->values()),
                backgroundColor: COLORS,
                hoverOffset: 6,
            }]
        },
        options: {
            plugins: { legend: { position: 'right' } },
            cutout: '60%',
        }
    });

    // ── Dispositivos ────────────────────────────────────────────────
    new Chart(document.getElementById('chartDevice'), {
        type: 'doughnut',
        data: {
            labels: @json(array_keys($byDevice)),
            datasets: [{
                data: @json(array_values($byDevice)),
                backgroundColor: ['#4e79a7','#f28e2b','#e15759'],
                hoverOffset: 6,
            }]
        },
        options: {
            plugins: { legend: { position: 'right' } },
            cutout: '60%',
        }
    });

    // ── Browsers ────────────────────────────────────────────────────
    new Chart(document.getElementById('chartBrowser'), {
        type: 'bar',
        data: {
            labels: @json($byBrowser->keys()),
            datasets: [{
                label: 'Visitas',
                data: @json($byBrowser->values()),
                backgroundColor: COLORS,
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
@endpush
