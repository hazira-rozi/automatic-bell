<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BellEvent;
use Illuminate\Support\Facades\Http;

class BellEventController extends Controller
{
    public function index()
    {
        $events = BellEvent::orderBy('time', 'asc')->get();
        return view('bell.index', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string',
            'time' => 'required',
            'sound' => 'required|string'
        ]);

        BellEvent::create($validated);
        return redirect()->back()->with('success', 'Event added!');
    }

    public function destroy($id)
    {
        BellEvent::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Event deleted!');
    }

    public function updateAzan()
    {
        $response = Http::get('https://api.aladhan.com/v1/timingsByCity', [
            'city' => 'Solok',
            'country' => 'Indonesia',
            'method' => 20
        ]);

        if ($response->successful()) {
            $data = $response->json()['data']['timings'];
            $azanTime = date("H:i", strtotime($data['Dhuhr']));

            BellEvent::updateOrCreate(
                ['label' => 'Azan Dhuhur'],
                ['time' => $azanTime, 'sound' => 'azan.mp3']
            );
        }

        return redirect()->back()->with('success', 'Azan updated automatically!');
    }
}
