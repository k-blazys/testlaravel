<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    private function upcomingConferences()
    {
        $now = now();
        $today = $now->toDateString();
        $time = $now->format('H:i');

        return Conference::where('date', '>=', $today)
            ->where(function ($query) use ($today, $time) {
                $query->where('date', '>', $today)
                    ->orWhere('time', '>=', $time);
            });
    }

    public function index(Request $request)
    {
        $conferences = $this->upcomingConferences()
            ->orderBy('date')->orderBy('time')->get()->keyBy('id')->all();

        return view('client.index', [
            'conferences' => $conferences,
            'registeredIds' => $request->user()->conferences()->pluck('conferences.id')->all(),
        ]);
    }

    public function show(Request $request, int $id)
    {
        $conference = $this->upcomingConferences()->findOrFail($id);

        return view('client.show', [
            'id' => $id,
            'conference' => $conference,
            'registeredIds' => $request->user()->conferences()->pluck('conferences.id')->all(),
        ]);
    }

    public function register(Request $request, int $id)
    {
        $conference = $this->upcomingConferences()->findOrFail($id);

        DB::table('conference_user')->insertOrIgnore([
            'conference_id' => $conference->id,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('client.show', $conference->id);
    }
}