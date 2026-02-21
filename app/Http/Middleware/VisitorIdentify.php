<?php

namespace App\Http\Middleware;

use App\Models\VisitorMaster;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Stevebauman\Location\Facades\Location;

class VisitorIdentify
{
    public function handle(Request $request, Closure $next)
    {
        $visitorId = $request->cookie('visitor_id');

        if (empty($visitorId) || !Str::isUuid($visitorId)) {
            $visitorId = (string) Str::uuid();
            Cookie::queue(cookie('visitor_id', $visitorId, 60 * 24 * 365));
        }

        $ip = (string) $request->getClientIp();
        $userAgent = $request->userAgent();

        $visitor = VisitorMaster::where('visitor_id', $visitorId)->first();

        $position = null;
        try {
            $position = Location::get($ip);
        } catch (\Throwable $e) {
            $position = null;
        }

        $country = null;
        $city = null;
        $isp = null;

        if ($position) {
            $country = $position->countryName ?? $position->country ?? null;
            $city = $position->cityName ?? $position->city ?? null;
            $isp = $position->isp ?? $position->org ?? $position->organization ?? null;
        }

        if (!$visitor) {
            $visitor = VisitorMaster::create([
                'visitor_id' => $visitorId,
                'ip' => $ip,
                'user_agent' => $userAgent,
                'country' => $country,
                'city' => $city,
                'isp' => $isp,
                'status' => 1,
            ]);
        } else {
            $dirty = false;

            if ($visitor->ip !== $ip) {
                $visitor->ip = $ip;
                $dirty = true;
            }

            if ($userAgent && $visitor->user_agent !== $userAgent) {
                $visitor->user_agent = $userAgent;
                $dirty = true;
            }

            if (empty($visitor->country) && !empty($country)) {
                $visitor->country = $country;
                $dirty = true;
            }

            if (empty($visitor->city) && !empty($city)) {
                $visitor->city = $city;
                $dirty = true;
            }

            if (empty($visitor->isp) && !empty($isp)) {
                $visitor->isp = $isp;
                $dirty = true;
            }

            if ($dirty) {
                $visitor->save();
            }
        }

        if ((int) $visitor->status === 0) {
            abort(403, '403 Forbidden');
        }

        $request->attributes->set('visitor_id', $visitorId);

        return $next($request);
    }
}
