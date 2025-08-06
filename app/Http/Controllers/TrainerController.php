<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    public function index()
    {
        $trainers = Trainer::where('is_active', true)->get();
        return view('trainers', compact('trainers'));
    }
}
