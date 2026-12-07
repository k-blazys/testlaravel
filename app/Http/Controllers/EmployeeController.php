<?php

namespace App\Http\Controllers;

use App\Models\Conference;

class EmployeeController extends Controller
{
    public function index()
    {
        $conferences = Conference::orderBy('date')->orderBy('time')
            ->get()->keyBy('id')->all();

        return view('employee.index', ['conferences' => $conferences]);
    }

    public function show(int $id)
    {
        $conference = Conference::findOrFail($id);

        $participants = $conference->participants()
            ->orderBy('last_name')->orderBy('name')->get()
            ->map(fn ($user) => $user->name . ' ' . $user->last_name)
            ->all();

        return view('employee.show', [
            'conference' => $conference,
            'participants' => $participants,
        ]);
    }
}