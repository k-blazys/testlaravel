<?php

namespace App\Http\Controllers;

class EmployeeController extends Controller
{
    public function index()
    {
        $conferences = session('conferences', config('conferences'));

        return view('employee.index', ['conferences' => $conferences]);
    }

    public function show(int $id)
    {
        $conferences = session('conferences', config('conferences'));
        abort_unless(isset($conferences[$id]), 404);

        return view('employee.show', [
            'conference' => $conferences[$id],
            'participants' => session("registrations.$id", []),
        ]);
    }
}