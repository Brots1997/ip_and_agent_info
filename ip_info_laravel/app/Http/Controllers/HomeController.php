<?php

namespace App\Http\Controllers;

use App\Models\IpInfo;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // ── Cards de resumo ──────────────────────────────────
        $totalVisits    = IpInfo::count();
        $uniqueIps      = IpInfo::whereNotNull('ip')->distinct('ip')->count();
        $totalCountries = IpInfo::whereNotNull('country')->distinct('country')->count();

        $topVendor = IpInfo::whereNotNull('vendor_id')
            ->join('vendors', 'ip_infos.vendor_id', '=', 'vendors.id')
            ->selectRaw('vendors.name, COUNT(*) as total')
            ->groupBy('vendors.id', 'vendors.name')
            ->orderByDesc('total')
            ->first();

        // ── Visitas por país (top 10) ─────────────────────────
        $byCountry = IpInfo::whereNotNull('country')
            ->selectRaw('country, COUNT(*) as total')
            ->groupBy('country')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'country');

        // ── Vendors mais visitados ────────────────────────────
        $byVendor = IpInfo::whereNotNull('vendor_id')
            ->join('vendors', 'ip_infos.vendor_id', '=', 'vendors.id')
            ->selectRaw('vendors.name, COUNT(*) as total')
            ->groupBy('vendors.id', 'vendors.name')
            ->orderByDesc('total')
            ->pluck('total', 'name');

        // ── Commodity types mais acessados ────────────────────
        $byCommodityType = IpInfo::whereNotNull('commodity_type_id')
            ->join('commodity_types', 'ip_infos.commodity_type_id', '=', 'commodity_types.id')
            ->selectRaw('commodity_types.type, COUNT(*) as total')
            ->groupBy('commodity_types.id', 'commodity_types.type')
            ->orderByDesc('total')
            ->pluck('total', 'type');

        // ── Dispositivos ──────────────────────────────────────
        $byDevice = [
            'Desktop' => IpInfo::where('is_desktop', true)->count(),
            'Mobile'  => IpInfo::where('is_mobile',  true)->count(),
            'Tablet'  => IpInfo::where('is_tablet',  true)->count(),
        ];

        // ── Browsers (top 8) ─────────────────────────────────
        $byBrowser = IpInfo::whereNotNull('browser')
            ->selectRaw('browser, COUNT(*) as total')
            ->groupBy('browser')
            ->orderByDesc('total')
            ->limit(8)
            ->pluck('total', 'browser');

        // ── Linha do tempo — últimos 30 dias ──────────────────
        $raw = IpInfo::where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $timeline = collect();
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $timeline[$date] = $raw[$date] ?? 0;
        }

        // ── Top ASNs ──────────────────────────────────────────
        $topAsns = IpInfo::whereNotNull('as_name')
            ->selectRaw('as_name, asn, COUNT(*) as total')
            ->groupBy('as_name', 'asn')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return view('home', compact(
            'totalVisits', 'uniqueIps', 'totalCountries', 'topVendor',
            'byCountry', 'byVendor', 'byCommodityType',
            'byDevice', 'byBrowser', 'timeline', 'topAsns'
        ));
    }
}
