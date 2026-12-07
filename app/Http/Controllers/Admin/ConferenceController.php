<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ConferenceController extends Controller
{
    public function index()
    {
        $conferences = session('conferences', config('conferences'));

        return view('admin.conferences.index', ['conferences' => $conferences]);
    }
}