<?php

namespace App\Http\Controllers;

class ClientController extends Controller
{
    private function upcomingConferences()
    {
        $conferences = session('conferences', config('conferences'));

        return array_filter($conferences, function ($conference) {
            return $conference['date'].' '.$conference['time'] >= now()->format('Y-m-d H:i');
        });
    }

    public function index()
    {
        return view('client.index', [
            'conferences' => $this->upcomingConferences(),
        ]);
    }

    public function show(int $id)
    {
        $conferences = $this->upcomingConferences();
        abort_unless(isset($conferences[$id]), 404);

        return view('client.show', [
            'id' => $id,
            'conference' => $conferences[$id],
        ]);
    }

    public function register(int $id)
    {
        $conferences = $this->upcomingConferences();
        abort_unless(isset($conferences[$id]), 404);

        session()->put("registrations.$id.1", __('site.student'));

        return redirect()->route('client.show', $id);
    }
}