<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\EventLog;
use App\Models\VisitorMaster;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventCollectController extends Controller
{
    public function collect(Request $request)
    {
        $visitorId = $request->input('visitor_id');
        if (empty($visitorId)) {
            $visitorId = $request->cookie('visitor_id');
        }

        if (empty($visitorId) || !Str::isUuid($visitorId)) {
            return response()->json(['message' => 'Invalid visitor_id'], 422);
        }

        $events = $request->input('events', []);
        if (!is_array($events)) {
            return response()->json(['message' => 'Invalid events payload'], 422);
        }

        if (count($events) > 50) {
            return response()->json(['message' => 'Too many events'], 422);
        }

        $visitor = VisitorMaster::where('visitor_id', $visitorId)->first();
        if ($visitor && (int) $visitor->status === 0) {
            abort(403, '403 Forbidden');
        }

        if (!$visitor) {
            $visitor = VisitorMaster::create([
                'visitor_id' => $visitorId,
                'ip' => (string) $request->getClientIp(),
                'user_agent' => $request->userAgent(),
                'status' => 1,
            ]);
        }

        $allowedEventNames = [
            'PageView',
            'AddToCart',
            'BeginCheckout',
            'Purchase',
            'FakeOrderAttempt',
        ];

        $now = now();
        $rows = [];

        foreach ($events as $event) {
            if (!is_array($event)) {
                continue;
            }

            $name = $event['name'] ?? null;
            if (!$name || !in_array($name, $allowedEventNames, true)) {
                continue;
            }

            $url = $event['url'] ?? null;
            $ts = $event['ts'] ?? null;
            $eventTime = null;

            if (!empty($ts)) {
                try {
                    $eventTime = Carbon::parse($ts);
                } catch (\Throwable $e) {
                    $eventTime = null;
                }
            }

            $rows[] = [
                'visitor_id' => $visitorId,
                'event_name' => $name,
                'url' => is_string($url) ? $url : null,
                'event_time' => $eventTime,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (count($rows) === 0) {
            return response()->json(['message' => 'No valid events'], 200);
        }

        EventLog::insert($rows);

        return response()->json([
            'message' => 'OK',
            'saved' => count($rows),
        ]);
    }
}
