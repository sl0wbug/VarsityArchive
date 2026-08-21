<?php

namespace App\Http\Controllers;

use App\Models\Program;

class RaceController extends Controller
{
    public function index()
    {
        $programs = Program::all();
        return view('race.index', compact('programs'));
    }

    public function show(Program $program)
    {
        return view('race.show', compact('program'));
    }
}