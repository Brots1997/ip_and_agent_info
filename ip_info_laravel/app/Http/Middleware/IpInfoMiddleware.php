<?php

namespace App\Http\Middleware;

use App\Models\IpInfo;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Jenssegers\Agent\Agent;
use Symfony\Component\HttpFoundation\Response;

class IpInfoMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     * @throws \Throwable
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!config('services.ipinfo.ip_info_token') || !config('services.ipinfo.ip_info_lite_url')) {
            return $next($request);
        }

        $result = Http::withoutVerifying()
            ->timeout(5)
            ->withHeaders(['Host' => 'ipinfo.io'])
            ->get(config('services.ipinfo.ip_info_lite_url') . '/' . $request->ip(), [
                'token' => config('services.ipinfo.ip_info_token'),
            ]);

        if ($result->successful()) {
            $data = $result->json();

            $agent = new Agent();

            $ipInfo = IpInfo::create([
                'user_id' => $request->user()?->id,
                'ip' => $data['ip'] ?? null,
                'asn' => $data['asn'] ?? null,
                'as_name' => $data['as_name'] ?? null,
                'as_domain' => $data['as_domain'] ?? null,
                'country_code' => $data['country_code'] ?? null,
                'country' => $data['country'] ?? null,
                'continent_code' => $data['continent_code'] ?? null,
                'continent' => $data['continent'] ?? null,
                'platform' => $agent->platform() ?? null,
                'browser' => $agent->browser() ?? null,
                'device' => $agent->device() ?? null,
                'is_mobile' => $agent->isMobile(),
                'is_tablet' => $agent->isTablet(),
                'is_desktop' => $agent->isDesktop(),
                'is_robot' => $agent->isRobot(),
                'robot_name' => $agent->robot() ?? null,
            ]);

            session(['last_ip_info_id' => $ipInfo->id]);
        }

        return $next($request);
    }
}
