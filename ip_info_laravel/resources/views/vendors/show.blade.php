@extends('layouts.app')

@section('title', $vendor->name)

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
         style="width:48px;height:48px;">
        <i class="bi bi-building text-primary fs-5"></i>
    </div>
    <div>
        <h2 class="mb-0 fw-bold">{{ $vendor->name }}</h2>
        <span class="text-muted small">
            {{ $commoditiesByType->sum(fn($items) => $items->count()) }} produto(s) em
            {{ $commoditiesByType->count() }} categori{{ $commoditiesByType->count() === 1 ? 'a' : 'as' }}
        </span>
    </div>
</div>

@if ($commoditiesByType->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            Nenhum produto cadastrado para este vendor.
        </div>
    </div>
@else

    {{-- ── Abas ── --}}
    <ul class="nav nav-tabs mb-0" id="vendorTabs" role="tablist">
        @foreach ($commoditiesByType as $typeName => $items)
            @php
                $tabId          = Str::slug($typeName);
                $firstItem      = $items->first();
                $commodityTypeId = $firstItem->commodity_type_id;
            @endphp
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                        id="tab-{{ $tabId }}"
                        data-bs-toggle="tab"
                        data-bs-target="#pane-{{ $tabId }}"
                        type="button" role="tab"
                        aria-controls="pane-{{ $tabId }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        data-vendor-id="{{ $vendor->id }}"
                        data-commodity-type-id="{{ $commodityTypeId }}">
                    {{ $typeName }}
                    <span class="badge bg-secondary ms-1">{{ $items->count() }}</span>
                </button>
            </li>
        @endforeach
    </ul>

    {{-- ── Conteúdo das abas ── --}}
    <div class="tab-content border border-top-0 rounded-bottom bg-white shadow-sm" id="vendorTabsContent">
        @foreach ($commoditiesByType as $typeName => $items)
            @php $tabId = Str::slug($typeName); @endphp
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }} p-3"
                 id="pane-{{ $tabId }}"
                 role="tabpanel"
                 aria-labelledby="tab-{{ $tabId }}">

                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Modelo</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $commodity)
                            <tr>
                                <td class="text-muted small">{{ $commodity->id }}</td>
                                <td class="fw-medium">{{ $commodity->model }}</td>
                                <td>
                                    @if ($commodity->value)
                                        <span class="text-success fw-semibold">
                                            R$ {{ number_format($commodity->value, 2, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        @endforeach
    </div>

@endif

@endsection

@push('scripts')
<script>
    const TRACK_URL  = "{{ route('visits.tab') }}";
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

    function trackTab(vendorId, commodityTypeId) {
        fetch(TRACK_URL, {
            method: 'PATCH',
            headers: {
                'Content-Type':  'application/json',
                'X-CSRF-TOKEN':  CSRF_TOKEN,
                'Accept':        'application/json',
            },
            body: JSON.stringify({
                vendor_id:         vendorId,
                commodity_type_id: commodityTypeId,
            }),
        }).catch(() => {});
    }

    // Registra a aba ativa ao carregar a página
    document.addEventListener('DOMContentLoaded', () => {
        const activeTab = document.querySelector('#vendorTabs .nav-link.active');
        if (activeTab) {
            trackTab(activeTab.dataset.vendorId, activeTab.dataset.commodityTypeId);
        }

        // Registra cada troca de aba
        document.querySelectorAll('#vendorTabs .nav-link').forEach(btn => {
            btn.addEventListener('shown.bs.tab', e => {
                trackTab(e.target.dataset.vendorId, e.target.dataset.commodityTypeId);
            });
        });
    });
</script>
@endpush
