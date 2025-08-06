<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Package;
use App\Models\Trainer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $activities = Activity::where('is_active', true)->take(4)->get();
        $packages = Package::where('is_active', true)->get();
        $trainers = Trainer::where('is_active', true)->take(3)->get();

        return view('home', compact('activities', 'packages', 'trainers'));
    }
}
