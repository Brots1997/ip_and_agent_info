<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'App') }} &mdash; @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1a1d23;
            --sidebar-text: #adb5bd;
            --sidebar-text-hover: #fff;
            --sidebar-active-bg: #2c3038;
            --sidebar-active-text: #fff;
            --sidebar-section-color: #6c757d;
            --topbar-height: 56px;
        }

        body {
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        /* ── Sidebar ── */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1050;
            transition: transform 0.25s ease;
            overflow-y: auto;
        }

        #sidebar .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 1rem 1.25rem;
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            min-height: var(--topbar-height);
            text-decoration: none;
        }

        #sidebar .sidebar-brand i {
            font-size: 1.25rem;
            color: #6ea8fe;
        }

        #sidebar .sidebar-section {
            display: block;
            padding: 1.1rem 1.25rem 0.35rem;
            font-size: 0.67rem;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--sidebar-section-color);
        }

        #sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.48rem 1.25rem;
            color: var(--sidebar-text);
            font-size: 0.875rem;
            border-left: 3px solid transparent;
            transition: background 0.15s, color 0.15s;
            border-radius: 0;
        }

        #sidebar .nav-link:hover {
            background-color: var(--sidebar-active-bg);
            color: var(--sidebar-text-hover);
        }

        #sidebar .nav-link.active {
            background-color: var(--sidebar-active-bg);
            color: var(--sidebar-active-text);
            border-left-color: #6ea8fe;
        }

        #sidebar .nav-link i {
            width: 1.1rem;
            font-size: 1rem;
            flex-shrink: 0;
        }

        #sidebar .vendor-link {
            padding-left: 2.8rem;
            font-size: 0.825rem;
        }

        /* ── Top bar ── */
        #topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            gap: 1rem;
            z-index: 1040;
            transition: left 0.25s ease;
        }

        #topbar .page-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #343a40;
            margin: 0;
        }

        #topbar .sidebar-toggle-btn {
            background: none;
            border: none;
            color: #6c757d;
            font-size: 1.3rem;
            padding: 0;
            cursor: pointer;
            display: none;
            line-height: 1;
        }

        /* ── Content ── */
        #page-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            min-height: 100vh;
            transition: margin-left 0.25s ease;
        }

        .content-inner {
            padding: 1.75rem;
        }

        /* ── Mobile ── */
        @media (max-width: 991.98px) {
            #sidebar               { transform: translateX(-100%); }
            #sidebar.show          { transform: translateX(0); }
            #topbar                { left: 0; }
            #topbar .sidebar-toggle-btn { display: block; }
            #page-content          { margin-left: 0; }
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1049;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ══════════════════════════════
     SIDEBAR
══════════════════════════════ --}}
<div id="sidebar">

    <a href="{{ route('home') }}" class="sidebar-brand">
        <i class="bi bi-cpu-fill"></i>
        {{ config('app.name', 'App') }}
    </a>

    <nav class="mt-2 flex-grow-1">

        @auth
        <span class="sidebar-section">Geral</span>

        <a href="{{ route('home') }}"
           class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        @endauth

        <span class="sidebar-section">Vendors</span>

        @php
            $sidebarVendors  = \App\Models\Vendor::orderBy('name')->get();
            $activeVendorId  = request()->route('vendor')?->id ?? null;
        @endphp

        @foreach ($sidebarVendors as $vendor)
            <a href="{{ route('vendors.show', $vendor) }}"
               class="nav-link vendor-link {{ $activeVendorId === $vendor->id ? 'active' : '' }}">
                <i class="bi bi-building"></i> {{ $vendor->name }}
            </a>
        @endforeach

    </nav>

    @auth
    <div class="border-top p-3" style="border-color: rgba(255,255,255,0.08) !important;">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:32px;height:32px;">
                <i class="bi bi-person-fill text-white" style="font-size:0.85rem;"></i>
            </div>
            <div style="overflow:hidden;min-width:0;">
                <div class="text-white small fw-semibold text-truncate">{{ Auth::user()->name }}</div>
                <div class="text-truncate" style="color:var(--sidebar-section-color);font-size:0.72rem;">
                    {{ Auth::user()->email }}
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="ms-auto flex-shrink-0">
                @csrf
                <button type="submit" class="btn btn-link p-0 text-secondary" title="Sair"
                        style="font-size:1.1rem;">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
    @endauth

</div>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

{{-- ══════════════════════════════
     TOP BAR
══════════════════════════════ --}}
<nav id="topbar">
    <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Abrir menu">
        <i class="bi bi-list"></i>
    </button>

    <h1 class="page-title">@yield('title', 'Dashboard')</h1>

    <div class="ms-auto d-flex align-items-center gap-2">
        @guest
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary">Login</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Registrar</a>
            @endif
        @else
            <span class="text-muted small d-none d-sm-inline">{{ Auth::user()->name }}</span>
        @endguest
    </div>
</nav>

{{-- ══════════════════════════════
     CONTEÚDO
══════════════════════════════ --}}
<div id="page-content">
    <div class="content-inner">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Verifique os campos:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const sidebar   = document.getElementById('sidebar');
    const backdrop  = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggle');

    const open  = () => { sidebar.classList.add('show');    backdrop.style.display = 'block'; };
    const close = () => { sidebar.classList.remove('show'); backdrop.style.display = 'none';  };

    toggleBtn?.addEventListener('click', () => sidebar.classList.contains('show') ? close() : open());
    backdrop?.addEventListener('click', close);
</script>

@stack('scripts')
</body>
</html>
