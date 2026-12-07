<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;

class ConferenceController extends Controller
{
    private function conferences(): array
    {
        return session('conferences', config('conferences'));
    }

    public function index()
    {
        return view('admin.conferences.index', [
            'conferences' => $this->conferences(),
            'currentTime' => now()->format('Y-m-d H:i'),
        ]);
    }

    public function create()
    {
        return view('admin.conferences.create');
    }

    public function store(ConferenceRequest $request)
    {
        $conferences = $this->conferences();
        $id = max(array_keys($conferences) ?: [0]) + 1;
        $conferences[$id] = $request->validated();
        session(['conferences' => $conferences]);

        return redirect()->route('admin.conferences.index')->with('success', __('management.created'));
    }

    public function edit(int $id)
    {
        $conferences = $this->conferences();
        abort_unless(isset($conferences[$id]), 404);

        return view('admin.conferences.edit', ['id' => $id, 'conference' => $conferences[$id]]);
    }

    public function update(ConferenceRequest $request, int $id)
    {
        $conferences = $this->conferences();
        abort_unless(isset($conferences[$id]), 404);

        $conferences[$id] = $request->validated();
        session(['conferences' => $conferences]);

        return redirect()->route('admin.conferences.index')->with('success', __('admin.saved'));
    }

    public function destroy(int $id)
    {
        $conferences = $this->conferences();
        abort_unless(isset($conferences[$id]), 404);

        $conference = $conferences[$id];
        if ($conference['date'].' '.$conference['time'] < now()->format('Y-m-d H:i')) {
            return redirect()->route('admin.conferences.index')->with('error', __('management.past'));
        }

        unset($conferences[$id]);
        session(['conferences' => $conferences]);
        session()->forget("registrations.$id");

        return redirect()->route('admin.conferences.index')->with('success', __('management.deleted'));
    }
}