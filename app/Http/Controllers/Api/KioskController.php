<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BellEvent;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KioskController extends Controller
{
    public function todayEvents()
    {
        $today = Carbon::today()->toDateString();
        $dow = Carbon::now()->dayOfWeek; // 0..6

        // First: date_override events for today
        $overrides = BellEvent::whereDate('date_override', $today)
            ->where('enabled', true)
            ->get();

        // Second: recurring weekly events for this weekday (exclude those with date_override)
        $recurring = BellEvent::whereNull('date_override')
            ->where('day_of_week', $dow)
            ->where('enabled', true)
            ->get();

        $events = $overrides->concat($recurring)->sortBy('time')->values();

        $payload = $events->map(function($e) {
            return [
                'id' => $e->id,
                'label' => $e->label,
                'time' => substr($e->time, 0, 5), // HH:MM
                'audio_url' => $e->audio_path ? asset('storage/'.$e->audio_path) : null,
            ];
        });

        return response()->json($payload);
    }
}
