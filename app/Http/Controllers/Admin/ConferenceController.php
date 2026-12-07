<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;

class ConferenceController extends Controller
{
    public function index()
    {
        $conferences = Conference::orderBy('date')->orderBy('time')
            ->get()->keyBy('id')->all();

        return view('admin.conferences.index', [
            'conferences' => $conferences,
            'currentTime' => now()->format('Y-m-d H:i'),
        ]);
    }

    public function create()
    {
        return view('admin.conferences.create');
    }

    public function store(ConferenceRequest $request)
    {
        Conference::create($request->validated());

        return redirect()->route('admin.conferences.index')
            ->with('success', __('management.created'));
    }

    public function edit(int $id)
    {
        $conference = Conference::findOrFail($id)->toArray();
        $conference['time'] = substr($conference['time'], 0, 5);

        return view('admin.conferences.edit', [
            'id' => $id,
            'conference' => $conference,
        ]);
    }

    public function update(ConferenceRequest $request, int $id)
    {
        $conference = Conference::findOrFail($id);
        $conference->update($request->validated());

        return redirect()->route('admin.conferences.index')
            ->with('success', __('admin.saved'));
    }

    public function destroy(int $id)
    {
        $conference = Conference::findOrFail($id);
        $startsAt = $conference->date . ' ' . substr($conference->time, 0, 5);

        if ($startsAt < now()->format('Y-m-d H:i')) {
            return redirect()->route('admin.conferences.index')
                ->with('error', __('management.past'));
        }

        $conference->delete();

        return redirect()->route('admin.conferences.index')
            ->with('success', __('management.deleted'));
    }
}